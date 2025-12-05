# Sistem Manajemen Apotek - Laravel 12

Sistem manajemen apotek yang komprehensif dengan fitur admin dan kasir yang lengkap.

## 🎯 Fitur Utama

### Role & Access Control
- **Admin**: Full access ke semua modul
- **Kasir**: Akses terbatas (buat transaksi, lihat stok, laporan sendiri)

### Modul-Modul
1. **Dashboard**
   - Admin: Statistik lengkap (penjualan bulanan, stok low, pendapatan)
   - Kasir: Dashboard terbatas (penjualan hari ini, obat populer)

2. **Master Data Obat**
   - Admin: CRUD lengkap
   - Kasir: View only

3. **Penjualan/Sales**
   - Admin: Lihat semua transaksi, hapus transaksi
   - Kasir: Buat transaksi, lihat transaksi sendiri (hari ini), cetak struk

4. **Mutasi Stok**
   - Admin Only: Transfer stok antar gudang/lokasi

5. **Laporan**
   - Admin: Laporan penjualan, stok, keuangan
   - Kasir: Laporan penjualan sendiri

6. **Backup Database**
   - Admin Only: Backup, restore, download

7. **User Management**
   - Admin Only: Tambah, edit, nonaktifkan user

## 📋 Requirement

- PHP >= 8.2
- MySQL >= 5.7
- Composer
- Node.js (untuk asset compilation)

## 🚀 Instalasi

1. **Clone atau Extract Project**
```bash
cd apotek-app
```

2. **Install Dependencies**
```bash
composer install
npm install
```

3. **Setup Environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Konfigurasi Database**
Edit file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=apotek_db
DB_USERNAME=root
DB_PASSWORD=
```

5. **Run Migrations & Seeders**
```bash
php artisan migrate:fresh --seed
```

6. **Build Assets**
```bash
npm run build
```

7. **Start Development Server**
```bash
php artisan serve
```

Aplikasi akan berjalan di: `http://127.0.0.1:8000`

## 👤 User Default

Setelah menjalankan seeder, gunakan akun berikut untuk login:

### Admin
- Email: `admin@apotek.com`
- Password: `password`

### Kasir 1
- Email: `kasir1@apotek.com`
- Password: `password`

### Kasir 2
- Email: `kasir2@apotek.com`
- Password: `password`

## 📁 Struktur Database

### Users
- id, name, email, password, role, is_active

### Obat
- id, kode, nama, kategori, satuan, harga_beli, harga_jual, stok, min_stok, expiry_date

### Penjualan
- id, no_transaksi, tanggal, customer, total, user_id

### Penjualan Detail
- id, penjualan_id, obat_id, qty, harga, subtotal

### Mutasi
- id, no_mutasi, dari_gudang, ke_gudang, tanggal, keterangan, user_id

### Mutasi Detail
- id, mutasi_id, obat_id, qty, keterangan

### Activity Logs
- id, user_id, action, details, ip_address, created_at

## 🔐 Keamanan

- ✅ CSRF Protection
- ✅ XSS Protection
- ✅ SQL Injection Prevention (Eloquent ORM)
- ✅ Password Hashing (Bcrypt)
- ✅ Role-based Access Control
- ✅ Activity Logging
- ✅ Soft Delete untuk transaksi

## 📊 Fitur Tambahan

1. **Auto Generate Nomor Transaksi**: Format TRX-YYYYMMDD-XXXX
2. **Stock Alert**: Notifikasi stok rendah
3. **Expiry Date Alert**: Peringatan obat expired
4. **Print Receipt**: Struk transaksi otomatis
5. **Activity Logging**: Audit trail semua aksi penting
6. **Backup Database**: Manual backup & restore

## 🛠️ API Endpoints

### Admin Routes (prefix: /admin)
- `GET /admin/obat` - List obat
- `POST /admin/obat` - Buat obat
- `GET /admin/obat/{id}/edit` - Edit obat
- `PUT /admin/obat/{id}` - Update obat
- `DELETE /admin/obat/{id}` - Hapus obat
- `GET /admin/penjualan` - List semua penjualan
- `GET /admin/mutasi` - List mutasi
- `POST /admin/mutasi` - Buat mutasi
- `GET /admin/users` - List users
- `POST /admin/users` - Buat user
- `GET /admin/reports` - Dashboard laporan
- `GET /admin/backup` - Manage backup

### Kasir Routes (prefix: /kasir)
- `GET /kasir/penjualan` - List penjualan hari ini
- `GET /kasir/penjualan/create` - Form buat penjualan
- `POST /kasir/penjualan` - Simpan penjualan
- `GET /kasir/penjualan/{id}` - Detail penjualan
- `GET /kasir/penjualan/{id}/print` - Cetak struk
- `GET /kasir/obat` - Cek stok obat
- `GET /kasir/reports` - Laporan penjualan kasir

## 📝 Troubleshooting

### 1. Error "Column 'expiry_date' doesn't have a default value"
Jalankan migration dengan data yang sesuai atau update model.

### 2. Foreign Key Constraint Error
Pastikan migrations dijalankan dengan urutan yang benar (gunakan timestamps yang konsisten).

### 3. Database tidak bisa connect
Pastikan MySQL sudah berjalan dan kredensial di `.env` benar.

### 4. Assets tidak dimuat dengan benar
Jalankan `npm run build` dan `php artisan config:cache`

## 🚀 Deploy ke Production

1. **Setup Server**
   - Install PHP, MySQL, Nginx
   - Install Composer & Node.js

2. **Upload Files**
   ```bash
   git clone <repo-url>
   cd apotek-app
   ```

3. **Install Dependencies**
   ```bash
   composer install --optimize-autoloader --no-dev
   npm install
   npm run build
   ```

4. **Setup Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database Setup**
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Configure Nginx** (example config)
   ```nginx
   server {
       listen 80;
       server_name apotek.example.com;
       root /var/www/apotek-app/public;

       index index.php index.html;

       location / {
           try_files $uri $uri/ /index.php?$query_string;
       }

       location ~ \.php$ {
           fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
           fastcgi_index index.php;
           fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
           include fastcgi_params;
       }

       location ~ /\.ht {
           deny all;
       }
   }
   ```

7. **Set Permissions**
   ```bash
   chown -R www-data:www-data /var/www/apotek-app
   chmod -R 755 /var/www/apotek-app
   chmod -R 775 /var/www/apotek-app/storage
   chmod -R 775 /var/www/apotek-app/bootstrap/cache
   ```

8. **Enable SSL**
   ```bash
   sudo certbot --nginx -d apotek.example.com
   ```

## 📞 Support

Untuk pertanyaan atau masalah, silakan buat issue di repository ini.

## 📄 License

MIT License - Gratis untuk digunakan dalam proyek komersial maupun pribadi.

## 👨‍💻 Developer

Tim Development - Sistem Manajemen Apotek v1.0

---

**Last Updated**: December 5, 2025

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
