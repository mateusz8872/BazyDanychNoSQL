# Aplikacja Produkty CRUD — Instrukcja

## Wymagania

1. PHP 8.1 lub nowszy
2. Composer (menedżer pakietów PHP)

## Uruchomienie (tylko przy pierwszym razie)

**Krok 1.** Sklonuj repozytorium:
git clone https://github.com/mateusz8872/BazyDanychNoSQL.git
cd BazyDanychNoSQL


**Krok 2.** Otwórz terminal w folderze projektu.

**Krok 3.** Zainstaluj zależności:
composer install


**Krok 4.** Uruchom serwer:
php artisan serve

**Krok 5.** Otwórz przeglądarkę i wejdź na:
http://localhost:8000

## Struktura tabeli `produkty`

| Kolumna | Typ      | Opis             |
|---------|----------|------------------|
| id      | integer  | Klucz główny     |
| nazwa   | string   | Nazwa produktu   |
| cena    | decimal  | Cena w PLN       |
| opis    | text     | Opis (opcjonalny)|
