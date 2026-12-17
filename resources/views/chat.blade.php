@extends('layouts.app')
@section('title', 'Konsultantas')

@push('styles')
<style>
    .head { display: flex; align-items: center; gap: 14px; margin-bottom: 16px; }
    .avatar { width: 52px; height: 52px; border-radius: 50%; background: var(--red); color: #fff; display: grid; place-items: center; font-size: 20px; font-weight: 800; }
    .head h1 { margin: 0; font-size: 20px; }
    .head small { color: #78716c; }
    .head .reset { margin-left: auto; background: #fef2f2; color: var(--red); }
    #log { min-height: 340px; max-height: 55vh; overflow-y: auto; padding: 4px; }
    .msg a { color: var(--red-dark); }
    .msg { margin: 8px 0; padding: 10px 14px; border-radius: 12px; white-space: pre-wrap; max-width: 85%; line-height: 1.45; }
    .user { background: var(--red); color: #fff; margin-left: auto; }
    .bot { background: #f5f5f4; }
    .chips { display: flex; flex-wrap: wrap; gap: 8px; margin: 12px 0 0; }
    .chip { background: #fff; border: 1px solid #fecaca; color: var(--red); padding: 6px 12px; border-radius: 999px; cursor: pointer; font-size: 14px; }
    form { display: flex; gap: 8px; margin-top: 14px; }
    input { flex: 1; padding: 12px; border: 1px solid #d6d3d1; border-radius: 10px; font-size: 16px; }
    button { padding: 12px 18px; border: 0; border-radius: 10px; background: var(--red); color: #fff; font-size: 15px; cursor: pointer; }
    button:disabled { opacity: .5; }
</style>
@endpush

@section('content')
<div class="card">
    <div class="head">
        <div class="avatar">bū</div>
        <div>
            <h1>Būtent programos konsultantas</h1>
            <small>Atsakau pagal butenta.lt instrukcijas</small>
        </div>
        <button class="reset" id="reset" type="button">Nauja konsultacija</button>
    </div>
    <div id="log"><div class="msg bot">Sveiki! Esu Būtent programos konsultantas. Kokią sistemos dalį naudojate: ERP ar buhalterinę?</div></div>
    <div class="chips" id="chips">
        <span class="chip">Naudoju buhalterinę dalį</span>
        <span class="chip">Naudoju ERP dalį</span>
    </div>
    <form id="form">
        <input id="text" placeholder="Aprašykite, ką norite padaryti programoje..." autocomplete="off" required>
        <button id="send">Siųsti</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const log = document.getElementById('log');
    const form = document.getElementById('form');
    const text = document.getElementById('text');
    const send = document.getElementById('send');
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token };

    function render(t) {
        const esc = t.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        return esc
            .replace(/\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/g, '<a href="$2" target="_blank" rel="noopener">$1</a>')
            .replace(/(^|[\s(])(https?:\/\/[^\s)<]+)/g, '$1<a href="$2" target="_blank" rel="noopener">$2</a>')
            .replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
    }

    function add(cls, msg) {
        const d = document.createElement('div');
        d.className = 'msg ' + cls;
        d.textContent = msg;
        log.appendChild(d);
        log.scrollTop = log.scrollHeight;
        return d;
    }

    async function ask(message) {
        document.getElementById('chips').style.display = 'none';
        add('user', message);
        send.disabled = true;
        const wait = add('bot', 'Ieškau instrukcijose...');
        try {
            const res = await fetch('/chat', { method: 'POST', headers, body: JSON.stringify({ message }) });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            wait.innerHTML = render((await res.json()).reply);
        } catch (err) {
            wait.textContent = 'Klaida: ' + err.message;
        } finally {
            send.disabled = false;
            text.focus();
        }
    }

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const m = text.value.trim();
        if (m) { text.value = ''; ask(m); }
    });

    document.querySelectorAll('.chip').forEach(c => c.addEventListener('click', () => ask(c.textContent)));

    document.getElementById('reset').addEventListener('click', async () => {
        await fetch('/chat/reset', { method: 'POST', headers });
        location.reload();
    });
</script>
@endpush
