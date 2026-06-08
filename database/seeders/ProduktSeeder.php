<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produkt;

class ProduktSeeder extends Seeder
{
    public function run(): void
    {
        $produkty = [
            ['nazwa' => 'Laptop Dell XPS 15', 'cena' => 5999.99, 'opis' => 'Wydajny laptop z procesorem Intel Core i7 i ekranem 4K.'],
            ['nazwa' => 'Mysz Logitech MX Master 3', 'cena' => 349.00, 'opis' => 'Bezprzewodowa mysz ergonomiczna z precyzyjnym scrollem.'],
            ['nazwa' => 'Klawiatura Keychron K2', 'cena' => 459.00, 'opis' => 'Mechaniczna klawiatura kompaktowa z podświetleniem RGB.'],
            ['nazwa' => 'Monitor LG 27"', 'cena' => 1299.00, 'opis' => 'Monitor IPS 4K 27 cali z technologią HDR.'],
            ['nazwa' => 'Słuchawki Sony WH-1000XM5', 'cena' => 1599.00, 'opis' => 'Bezprzewodowe słuchawki z aktywną redukcją szumów.'],
            ['nazwa' => 'Dysk SSD Samsung 1TB', 'cena' => 399.00, 'opis' => 'Szybki dysk SSD NVMe o pojemności 1TB.'],
            ['nazwa' => 'Kamera Logitech C920', 'cena' => 299.00, 'opis' => 'Kamera internetowa Full HD 1080p do wideokonferencji.'],
            ['nazwa' => 'Pad Xbox Series X', 'cena' => 249.00, 'opis' => 'Kontroler bezprzewodowy do Xbox i PC z Bluetooth.'],
            ['nazwa' => 'Hub USB-C 7w1', 'cena' => 189.00, 'opis' => 'Koncentrator USB-C z HDMI, USB 3.0 i czytnikiem kart.'],
            ['nazwa' => 'Podkładka Steelseries XL', 'cena' => 129.00, 'opis' => 'Duża podkładka pod mysz i klawiaturę 900x400mm.'],
        ];

        foreach ($produkty as $produkt) {
            Produkt::create($produkt);
        }
    }
}
