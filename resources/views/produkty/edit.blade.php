@extends('layouts.app')

@section('content')
<h2>Edytuj produkt</h2>

<div class="card">
    <form action="{{ route('produkty.update', $produkt) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nazwa">Nazwa</label>
            <input type="text" id="nazwa" name="nazwa" value="{{ old('nazwa', $produkt->nazwa) }}" autofocus>
            @error('nazwa') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="cena">Cena (PLN)</label>
            <input type="number" id="cena" name="cena" value="{{ old('cena', $produkt->cena) }}" step="0.01" min="0">
            @error('cena') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="opis">Opis</label>
            <textarea id="opis" name="opis">{{ old('opis', $produkt->opis) }}</textarea>
            @error('opis') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Zapisz zmiany</button>
            <a href="{{ route('produkty.index') }}" class="btn btn-secondary">Anuluj</a>
        </div>
    </form>
</div>
@endsection
