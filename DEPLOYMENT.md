# 🚀 PANDUAN DEPLOYMENT — Website Desa Digital Kampung Baru

Panduan komprehensif implementasi dan deployment portal **Pemerintah Desa Kampung Baru** pada server produksi Linux (Ubuntu 22.04 / 24.04 LTS).

---

## 1. Kebutuhan Sistem Minimum (Server Specs)

- **OS**: Ubuntu 22.04 LTS / Debian 12
- **Web Server**: Nginx (direkomendasikan) atau Apache 2.4
- **Bahasa**: PHP 8.2 (dengan ekstensi: `php8.2-fpm`, `php8.2-cli`, `php8.2-mysql`, `php8.2-mbstring`, `php8.2-xml`, `php8.2-curl`, `php8.2-zip`, `php8.2-fileinfo`, `php8.2-intl`)
- **Database**: MySQL 8.0 / MariaDB 10.6+
- **Node.js**: Node.js v18.x / v20.x LTS & NPM
- **Composer**: Composer 2.x
- **SSL**: Let's Encrypt Certbot (HTTPS Wajib)

---

## 2. Langkah Instalasi di Server Produksi

### A. Clone Repositori & Konfigurasi Lingkungan
```bash
cd /var/www
git clone <URL_REPOSITORY_DESA> desa-kampung-baru
cd desa-kampung-baru

# Salin konfigurasi environment
cp .env.example .env
nano .env
```

Sesuaikan parameter `.env` untuk server produksi:
```ini
APP_NAME="Website Desa Kampung Baru"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://desakampungbaru.id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=desa_kampung_baru
DB_USERNAME=desa_user
DB_PASSWORD=KatasandiSangatKuatDanAcak2026!

SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=file
```

### B. Instal Dependensi & Generate Key
```bash
# Instal dependensi PHP tanpa dev tools (optimasi kecepatan)
composer install --no-dev --optimize-autoloader

# Generate kunci enkripsi aplikasi
php artisan key:generate --force

# Jalankan migrasi database dan inisialisasi data awal
php artisan migrate --force --seed
```

### C. Build Aset Frontend (CSS & JS)
```bash
npm install
npm run build
```

### D. Konfigurasi Penyimpanan (Storage Symlink & Permission)
```bash
# Hubungkan storage publik
php artisan storage:link

# Atur kepemilikan dan hak akses berkas
sudo chown -R www-data:www-data /var/www/desa-kampung-baru
sudo find /var/www/desa-kampung-baru -type f -exec chmod 644 {} \;
sudo find /var/www/desa-kampung-baru -type d -exec chmod 755 {} \;
sudo chmod -R 775 /var/www/desa-kampung-baru/storage /var/www/desa-kampung-baru/bootstrap/cache
```

### E. Optimasi Cache Produksi Laravel
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

---

## 3. Konfigurasi Web Server (Nginx)

Buat berkas konfigurasi Nginx di `/etc/nginx/sites-available/desakampungbaru.conf`:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name desakampungbaru.id www.desakampungbaru.id;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name desakampungbaru.id www.desakampungbaru.id;

    root /var/www/desa-kampung-baru/public;
    index index.php index.html;

    # SSL Certificates (Let's Encrypt)
    ssl_certificate /etc/letsencrypt/live/desakampungbaru.id/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/desakampungbaru.id/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;

    # Batas ukuran upload (sesuai dokumen APBDes 10MB)
    client_max_body_size 12M;

    charset utf-8;

    # Logging
    access_log /var/log/nginx/desa_access.log;
    error_log /var/log/nginx/desa_error.log;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # Penanganan file statis dengan browser caching
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|webp|svg|woff2|woff)$ {
        expires 30d;
        add_header Cache-Control "public, no-transform";
        access_log off;
    }

    # PHP-FPM Handler
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    # Blokir akses ke file tersembunyi (.env, .git, dll)
    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Aktifkan konfigurasi Nginx:
```bash
sudo ln -s /etc/nginx/sites-available/desakampungbaru.conf /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

---

## 4. Instalasi Sertifikat SSL (Let's Encrypt)

```bash
sudo apt install certbot python3-certbot-nginx -y
sudo certbot --nginx -d desakampungbaru.id -d www.desakampungbaru.id
```

---

## 5. Cron Job & Otomatisasi (Laravel Scheduler)

Buka crontab user `www-data`:
```bash
sudo crontab -u www-data -e
```

Tambahkan baris berikut agar task otomatis Laravel berjalan setiap menit:
```bash
* * * * * cd /var/www/desa-kampung-baru && php artisan schedule:run >> /dev/null 2>&1
```

---

## 6. Prosedur Update Aplikasi (Deployment Script)

Saat melakukan pembaruan kode aplikasi di kemudian hari, jalankan skrip berikut:

```bash
#!/bin/bash
set -e

echo "Menjalankan pembaruan aplikasi Desa Kampung Baru..."

cd /var/www/desa-kampung-baru

# Aktifkan mode maintenance
php artisan down --render="errors::503"

# Tarik kode terbaru dari Git
git pull origin main

# Instal dependensi PHP terbaru
composer install --no-dev --optimize-autoloader

# Jalankan migrasi jika ada skema database baru
php artisan migrate --force

# Clear dan re-cache
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Build ulang aset jika ada perubahan CSS/JS
npm install
npm run build

# Matikan mode maintenance
php artisan up

echo "Pembaruan selesai dan aplikasi kembali online!"
```
