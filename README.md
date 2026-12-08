# Portofolio Muhammad Favian Gunawan (LokaKala Network)

Web portofolio resmi milik **Muhammad Favian Gunawan**, pemilik dan pengelola server **LokaKala Network** (`lokakalanetwork.my.id`), dibangun menggunakan Laravel 13, Tailwind CSS v4, dan Vite dengan gaya visual gelap khas LokaKala Network (obsidian surface, tipografi `Inter`, `JetBrains Mono`, serta aksen GUI Minecraft `MinecraftTen` / `MinecraftRegular`).

## Fitur Utama

- **Identitas Pemilik Server (`#tentang`)**: Menampilkan peran pengelola server `lokakalanetwork.my.id` beserta tautan resmi Web Store, Discord, Saweria, dan email `codevall@lokakalanetwork.my.id`.
- **Status Live Server Minecraft (`/api/server-status`)**: Kartu status server Java (`25565`) dan Bedrock (`19132`) dengan tombol salin IP/Port, state loading, daftar pemain aktif, dan tombol muat ulang saat endpoint tidak terjangkau.
- **Katalog & Halaman Detail Proyek (`/proyek/{slug}`)**: Filter kategori interaktif (`Semua Karya`, `Server & Infrastruktur`, `Web & Pembayaran`, `Plugin & Resource Pack`) serta halaman detail lengkap untuk:
  1. LokaKala Network (Multi-Mode Server)
  2. LokaKala Web Store & QRIS Auto-Fulfillment
  3. LokakalaProxyBridge (Velocity & Paper)
  4. SegaraWaterGuard & Custom Fish Pack Pipeline
  5. LokakalaNightVision Crossplay
  6. Edge VPS & Disaster Recovery Automation
- **Eksplorer Arsitektur Teknis (`#arsitektur`)**: Tab interaktif untuk meninjau alur jaringan crossplay Velocity, alur checkout QRIS ke LuckPerms, dan pipeline build resource pack.
- **Formulir Kontak Tervalidasi (`POST /kontak`)**: Validasi sisi server Laravel (`StoreInquiryRequest`) dengan mode penyimpanan file JSON (`storage/app/private/inquiries.json`) atau MySQL (`database/migrations/2026_12_08_000001_create_inquiries_table.php`).

## Prasyarat & Instalasi Lokal

1. Pastikan PHP 8.2+, Composer, dan Node.js 20+ sudah terpasang.
2. Masuk ke direktori proyek dan pasang dependensi:

```bash
composer install
npm install
```

3. Salin konfigurasi lingkungan jika belum tersedia lalu buat key aplikasi:

```bash
cp .env.example .env
php artisan key:generate
```

4. Bangun aset frontend dengan Vite:

```bash
npm run build
```

5. Jalankan server pengembangan lokal:

```bash
php artisan serve
```

## Opsi Penyimpanan Database MySQL

Secara bawaan `.env` menggunakan `PORTFOLIO_STORAGE_DRIVER=file`, `SESSION_DRIVER=file`, dan `CACHE_STORE=file` agar langsung berjalan tanpa setup database. Jika ingin menyimpan pesan kontak ke MySQL:

1. Siapkan database `lokakala_portfolio` di MySQL dan isi `DB_USERNAME` serta `DB_PASSWORD` di `.env`.
2. Ubah `PORTFOLIO_STORAGE_DRIVER=database` di `.env`.
3. Jalankan migrasi:

```bash
php artisan migrate
```

## Pengujian

Jalankan rangkaian pengujian PHPUnit:

```bash
php artisan test
```
