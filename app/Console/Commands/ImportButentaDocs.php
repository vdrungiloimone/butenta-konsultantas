<?php

namespace App\Console\Commands;

use App\Models\Article;
use DOMDocument;
use DOMXPath;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class ImportButentaDocs extends Command
{
    protected $signature = 'butenta:import {--limit=0 : Maksimalus instrukcijų skaičius (0 = visos)} {--delay=500 : Pauzė tarp užklausų, ms}';

    protected $description = 'Surenka Būtent instrukcijas iš butenta.lt į duomenų bazę (konsultanto žinių bazė)';

    private const BASE = 'https://butenta.lt';

    private array $disallow = [];

    public function handle(): int
    {
        $this->loadRobots();

        $queue = ['/instrukcijos/'];
        $seen = [];
        $saved = 0;
        $limit = (int) $this->option('limit');
        $delay = max(0, (int) $this->option('delay')) * 1000;

        while ($queue) {
            $path = array_shift($queue);
            if (isset($seen[$path]) || $this->isDisallowed($path)) {
                continue;
            }
            $seen[$path] = true;

            usleep($delay);
            try {
                $res = Http::withUserAgent('ButentaKonsultantasBot/1.0')->timeout(30)->get(self::BASE.$path);
            } catch (\Throwable $e) {
                $this->warn("Nepavyko: $path ({$e->getMessage()})");
                continue;
            }
            if (! $res->ok()) {
                $this->warn("HTTP {$res->status()}: $path");
                continue;
            }

            $dom = $this->parse($res->body());
            if (! $dom) {
                continue;
            }

            foreach ($this->links($dom) as $link) {
                if (! isset($seen[$link])) {
                    $queue[] = $link;
                }
            }

            if ($this->isArticle($path)) {
                $this->saveArticle($path, $dom);
                $saved++;
                $this->line("[$saved] $path");
                if ($limit && $saved >= $limit) {
                    break;
                }
            }
        }

        $this->info("Baigta. Išsaugota instrukcijų: $saved. Iš viso DB: ".Article::count());

        return self::SUCCESS;
    }

    private function loadRobots(): void
    {
        try {
            $res = Http::withUserAgent('ButentaKonsultantasBot/1.0')->timeout(15)->get(self::BASE.'/robots.txt');
        } catch (\Throwable) {
            return;
        }
        if (! $res->ok()) {
            return;
        }
        $applies = false;
        foreach (preg_split('/\R/', $res->body()) as $line) {
            $line = trim(preg_replace('/#.*/', '', $line));
            if (stripos($line, 'User-agent:') === 0) {
                $applies = trim(substr($line, 11)) === '*';
            } elseif ($applies && stripos($line, 'Disallow:') === 0) {
                $rule = trim(substr($line, 9));
                if ($rule !== '') {
                    $this->disallow[] = $rule;
                }
            }
        }
    }

    private function isDisallowed(string $path): bool
    {
        foreach ($this->disallow as $rule) {
            if (str_starts_with($path, $rule)) {
                return true;
            }
        }

        return false;
    }

    private function isArticle(string $path): bool
    {
        return str_contains($path, '/instrukcija/')
            || (bool) preg_match('#^/instrukcijos/erp-dalies-instrukcijos/[^/]+/$#', $path);
    }

    private function parse(string $html): ?DOMDocument
    {
        $dom = new DOMDocument;
        libxml_use_internal_errors(true);
        $ok = $dom->loadHTML('<?xml encoding="UTF-8">'.$html);
        libxml_clear_errors();

        return $ok ? $dom : null;
    }

    /** @return string[] */
    private function links(DOMDocument $dom): array
    {
        $out = [];
        foreach ($dom->getElementsByTagName('a') as $a) {
            $href = trim($a->getAttribute('href'));
            if ($href === '' || str_starts_with($href, '#') || preg_match('#^(mailto|tel|javascript):#i', $href)) {
                continue;
            }
            if (str_starts_with($href, self::BASE)) {
                $href = substr($href, strlen(self::BASE));
            }
            if (! str_starts_with($href, '/')) {
                continue;
            }
            $path = strtok($href, '?#');
            if (! str_ends_with($path, '/')) {
                $path .= '/';
            }
            if (str_starts_with($path, '/instrukcijos/') || str_starts_with($path, '/instrukcijos-kategorija/')) {
                $out[$path] = $path;
            }
        }

        return array_values($out);
    }

    private function saveArticle(string $path, DOMDocument $dom): void
    {
        $xp = new DOMXPath($dom);

        foreach ($xp->query('//script|//style|//noscript|//nav|//header|//footer|//aside|//form|//iframe|//svg') as $n) {
            $n->parentNode?->removeChild($n);
        }

        // Eilučių lūžiai po blokiniais elementais
        foreach ($xp->query('//br|//p|//li|//tr|//div|//h1|//h2|//h3|//h4|//h5|//h6') as $n) {
            $n->appendChild($dom->createTextNode("\n"));
        }

        $title = trim($xp->query('//h1')->item(0)?->textContent ?? '');
        if ($title === '') {
            $title = trim($xp->query('//title')->item(0)?->textContent ?? $path);
        }

        $root = $xp->query('//main')->item(0)
            ?? $xp->query('//article')->item(0)
            ?? $xp->query('//body')->item(0);

        $text = $root ? $root->textContent : '';
        $text = preg_replace('/[ \t\x{00A0}]+/u', ' ', $text);
        $text = preg_replace('/\s*\n\s*/', "\n", $text);
        $text = trim(preg_replace('/\n{3,}/', "\n\n", $text));

        $section = str_contains($path, '/erp-dalies-instrukcijos/') ? 'ERP dalis' : 'Buhalterinė dalis';
        $category = null;
        if ($section === 'Buhalterinė dalis') {
            $segments = array_values(array_filter(explode('/', $path)));
            $pos = array_search('instrukcija', $segments, true);
            if ($pos !== false && $pos > 0) {
                $category = ucfirst(str_replace('-', ' ', preg_replace('/^[\d-]+/', '', $segments[$pos - 1])));
            }
        }

        Article::updateOrCreate(
            ['url' => self::BASE.$path],
            [
                'title' => $title,
                'section' => $section,
                'category' => $category,
                'content' => $text,
                'search_text' => mb_strtolower($title."\n".$text),
                'content_hash' => sha1($text),
                'fetched_at' => now(),
            ]
        );
    }
}
