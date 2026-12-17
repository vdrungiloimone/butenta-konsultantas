<?php

namespace App\Console\Commands;

use App\Services\ConsultantAgent;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AnswerRequests extends Command
{
    protected $signature = 'requests:answer {--limit=10 : Kiek užklausų apdoroti per kartą} {--dry : Nieko nerašyti į DB, tik parodyti atsakymus}';

    protected $description = 'Paima naujas klientų užklausas iš Postgres, parengia atsakymus ir įrašo juos kaip juodraščius';

    public function handle(ConsultantAgent $agent): int
    {
        $cfg = config('butenta.requests');
        $c = $cfg['columns'];
        $s = $cfg['status'];
        $dry = (bool) $this->option('dry');

        config(['database.connections.requests' => $cfg['db']]);
        $db = DB::connection('requests');

        $rows = $db->table($cfg['table'])
            ->where($c['status'], $s['new'])
            ->orderBy($c['id'])
            ->limit((int) $this->option('limit'))
            ->get();

        if ($rows->isEmpty()) {
            $this->info('Naujų užklausų nėra.');

            return self::SUCCESS;
        }

        foreach ($rows as $row) {
            $id = $row->{$c['id']};
            $text = trim((string) $row->{$c['message']});
            $this->line("Užklausa #$id");

            if ($text === '') {
                continue;
            }

            // Pasiimame užklausą, kad dvi paleistys nedirbtų su ta pačia
            if (! $dry) {
                $claimed = $db->table($cfg['table'])
                    ->where($c['id'], $id)->where($c['status'], $s['new'])
                    ->update([$c['status'] => $s['processing']]);
                if (! $claimed) {
                    continue;
                }
            }

            try {
                $answer = $agent->answerRequest($text);
            } catch (\Throwable $e) {
                Log::error("Užklausa #$id: ".$e->getMessage());
                $this->error("  Klaida: {$e->getMessage()}");
                if (! $dry) {
                    $db->table($cfg['table'])->where($c['id'], $id)->update([$c['status'] => $s['error']]);
                }

                continue;
            }

            $needsHuman = str_starts_with($answer, '[PERŽIŪRĖTI]');

            if ($dry) {
                $this->line(($needsHuman ? '  [reikia žmogaus] ' : '  ').str_replace("\n", "\n  ", $answer));

                continue;
            }

            $update = [
                $c['answer'] => $answer,
                $c['status'] => $needsHuman ? $s['review'] : $s['draft'],
            ];
            if ($c['answered_at'] !== '') {
                $update[$c['answered_at']] = now();
            }
            $db->table($cfg['table'])->where($c['id'], $id)->update($update);

            $this->info('  Išsaugota ('.($needsHuman ? $s['review'] : $s['draft']).')');
        }

        return self::SUCCESS;
    }
}
