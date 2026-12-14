# Vaja 3 – Kontrolerji in JSON API

- [Testni podatki](database/seeders/DatabaseSeeder.php) dodajo tri avtorje in pet knjig.
- [Spletne rute](routes/web.php) povezujejo [PageController](app/Http/Controllers/PageController.php) za pozdrav in informacije ter [AuthorController](app/Http/Controllers/AuthorController.php) za prikaz avtorjev.
- [API rute](routes/api.php) povezujejo [BookController](app/Http/Controllers/Api/BookController.php) za iskanje in vnos knjig ter [AuthorController](app/Http/Controllers/Api/AuthorController.php) za prikaz avtorjev in njihovih knjig.
- Samostojna naloga vključuje filter po jeziku ter validacijo podnaslova in datuma izida.

Za lokalni zagon namesti odvisnosti z `composer install`, kopiraj `.env.example` v `.env` in nastavi ločeno MySQL bazo za vajo. Nato zaženi `php artisan key:generate`, `php artisan migrate --seed` in `php artisan serve`. Seznam knjig je na `/api/books`.
