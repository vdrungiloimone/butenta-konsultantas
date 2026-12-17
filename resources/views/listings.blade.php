@extends('layouts.app')
@section('title', 'Instrukcijos')

@push('styles')
<style>
    .filters { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; }
    .filters input, .filters select { padding: 8px 10px; border: 1px solid #d6d3d1; border-radius: 10px; font-size: 14px; }
    .filters input[name=q] { flex: 1; min-width: 200px; }
    .filters button { padding: 8px 14px; border: 0; border-radius: 10px; background: var(--red); color: #fff; cursor: pointer; }
    h2 { font-size: 16px; margin: 20px 0 6px; color: var(--ink); }
    ul { list-style: none; padding: 0; margin: 0; }
    li { padding: 6px 0; border-bottom: 1px solid #f0f0f0; }
    li a { color: var(--red); text-decoration: none; }
    li a:hover { text-decoration: underline; }
    .empty { color: #78716c; }
</style>
@endpush

@section('content')
<div class="card">
    <h1>Instrukcijos</h1>
    <form class="filters" method="get">
        <input name="q" placeholder="Ieškoti instrukcijose..." value="{{ request('q') }}">
        <select name="section">
            <option value="">Visos dalys</option>
            @foreach (['Buhalterinė dalis', 'ERP dalis'] as $s)
                <option @selected(request('section') === $s)>{{ $s }}</option>
            @endforeach
        </select>
        <button>Ieškoti</button>
    </form>

    @forelse ($groups as $name => $items)
        <h2>{{ $name }} ({{ count($items) }})</h2>
        <ul>
            @foreach ($items as $a)
                <li><a href="{{ $a->url }}" target="_blank" rel="noopener">{{ $a->title }}</a></li>
            @endforeach
        </ul>
    @empty
        <p class="empty">Instrukcijų nerasta. Jei duomenų bazė tuščia, paleiskite <code>importuoti.bat</code>.</p>
    @endforelse
</div>
@endsection
