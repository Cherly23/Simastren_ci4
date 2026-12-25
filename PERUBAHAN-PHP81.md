# Perubahan agar CodeIgniter 4.7.6 berjalan di PHP 8.1

1. 12 `readonly class` (PHP 8.2) -> class biasa + `readonly` pada tiap properti.
2. Tipe return `true` / `false` mandiri (PHP 8.2) -> `bool` (PhpStreamWrapper, MockCache, ArrayHelper).
3. `ini_parse_quantity()` (PHP 8.2) -> method privat `parseIniQuantity()` di `system/HTTP/IncomingRequest.php`.
4. Batas versi: `composer.json` (php ^8.1, laminas-escaper ^2.17), `public/index.php`, `spark`, template FrankenPHP, README.

Kode aplikasi (`app/`), `.env`, dan file Anda yang lain tidak diubah.
