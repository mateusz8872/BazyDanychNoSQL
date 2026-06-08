@extends('layouts.app')

@section('content')
<h1>Produkty</h1>

@if(session('sukces'))
    <div class="alert">{{ session('sukces') }}</div>
@endif

<div style="margin-bottom:16px;">
    <a href="{{ route('produkty.create') }}" class="btn btn-primary">+ Dodaj produkt</a>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Nazwa</th>
            <th>Cena (PLN)</th>
            <th>Opis</th>
            <th>Akcje</th>
        </tr>
    </thead>
    <tbody>
        @forelse($produkty as $produkt)
        <tr>
            <td>{{ $produkt->id }}</td>
            <td>{{ $produkt->nazwa }}</td>
            <td>{{ number_format($produkt->cena, 2, ',', ' ') }}</td>
            <td>{{ Str::limit($produkt->opis, 60) }}</td>
            <td>
                <div class="actions">
                    <a href="{{ route('produkty.edit', $produkt) }}" class="btn btn-secondary btn-sm">Edytuj</a>
                    <form action="{{ route('produkty.destroy', $produkt) }}" method="POST" onsubmit="return confirm('Usunąć produkt?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Usuń</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="text-align:center; color:#999;">Brak produktów.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
