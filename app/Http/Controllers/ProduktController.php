<?php

namespace App\Http\Controllers;

use App\Models\Produkt;
use Illuminate\Http\Request;

class ProduktController extends Controller
{
    public function index()
    {
        $produkty = Produkt::orderBy('id')->get();
        return view('produkty.index', compact('produkty'));
    }

    public function create()
    {
        return view('produkty.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nazwa' => 'required|string|max:255',
            'cena'  => 'required|numeric|min:0',
            'opis'  => 'nullable|string',
        ]);

        Produkt::create($request->only('nazwa', 'cena', 'opis'));

        return redirect()->route('produkty.index')->with('sukces', 'Produkt dodany.');
    }

    public function edit(Produkt $produkt)
    {
        return view('produkty.edit', compact('produkt'));
    }

    public function update(Request $request, Produkt $produkt)
    {
        $request->validate([
            'nazwa' => 'required|string|max:255',
            'cena'  => 'required|numeric|min:0',
            'opis'  => 'nullable|string',
        ]);

        $produkt->update($request->only('nazwa', 'cena', 'opis'));

        return redirect()->route('produkty.index')->with('sukces', 'Produkt zaktualizowany.');
    }

    public function destroy(Produkt $produkt)
    {
        $produkt->delete();
        return redirect()->route('produkty.index')->with('sukces', 'Produkt usunięty.');
    }
}
