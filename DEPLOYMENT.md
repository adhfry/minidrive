# 🚀 Panduan Deployment MiniDrive ke VPS

Dokumen ini berisi langkah-langkah deploy MiniDrive ke VPS/Server Production.

## 📋 Prasyarat VPS

### Spesifikasi Minimum
- **OS**: Ubuntu 22.04 LTS (recommended) atau CentOS 8+
- **RAM**: Minimal 1 GB (2 GB recommended)
- **Storage**: Minimal 20 GB
- **CPU**: 1 Core (2 Core recommended)

### Software Requirements
- PHP 8.2+
- MySQL 8.0+ atau MariaDB 10.6+
- Nginx atau Apache
- Composer
- Node.js 18+ & NPM
- Git
- SSL Certificate (Let's Encrypt recommended)

---

## 🔧 Setup Server

### 1. Update System
```bash
sudo apt update && sudo apt upgrade -y
```

### 2. Install PHP 8.2
```bash
sudo apt install software-properties-common -y
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update
sudo apt install php8.2 php8.2-fpm php8.2-mysql php8.2-mbstring php8.2-xml php8.2-bcmath php8.2-curl php8.2-zip php8.2-gd -y
```

Verify:
```bash
php -v
```

### 3. Install MySQL
```bash
sudo apt install mysql-server -y
sudo mysql_secure_installation
```

### 4. Install Nginx
```bash
sudo apt install nginx -y
sudo systemctl start nginx
sudo systemctl enable nginx
```

### 5. Install Composer
```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
composer --version
```

### 6. Install Node.js & NPM
```bash
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt install nodejs -y
node -v
npm -v
```

---

## 📦 Deploy Aplikasi

### 1. Clone Repository
```bash
cd /var/www
sudo git clone https://github.com/yourusername/minidrive.git
# Atau upload manual via FTP/SFTP
```

### 2. Set Permissions
```bash
sudo chown -R www-data:www-data /var/www/minidrive
sudo chmod -R 755 /var/www/minidrive
sudo chmod -R 775 /var/www/minidrive/storage
sudo chmod -R 775 /var/www/minidrive/bootstrap/cache
```

### 3. Install Dependencies
```bash
cd /var/www/minidrive
composer install --optimize-autoloader --no-dev
npm install
npm run build
```

### 4. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```bash
sudo nano .env
```

```env
APP_NAME=MiniDrive
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=minidrive
DB_USERNAME=minidrive_user
DB_PASSWORD=your_secure_password
```

### 5. Setup Database
```bash
sudo mysql -u root -p
```

```sql
CREATE DATABASE minidrive CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'minidrive_user'@'localhost' IDENTIFIED BY 'your_secure_password';
GRANT ALL PRIVILEGES ON minidrive.* TO 'minidrive_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 6. Run Migrations
```bash
php artisan migrate --force
```

### 7. Optimize for Production
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link
```

---

## 🌐 Configure Nginx

### 1. Create Nginx Config
```bash
sudo nano /etc/nginx/sites-available/minidrive
```

Paste configuration:
```nginx
server {
    listen 80;
    listen [::]:80;
    server_name your-domain.com www.your-domain.com;
    root /var/www/minidrive/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    # Max upload size
    client_max_body_size 100M;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 2. Enable Site
```bash
sudo ln -s /etc/nginx/sites-available/minidrive /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

---

## 🔒 Setup SSL (Let's Encrypt)

### 1. Install Certbot
```bash
sudo apt install certbot python3-certbot-nginx -y
```

### 2. Get SSL Certificate
```bash
sudo certbot --nginx -d your-domain.com -d www.your-domain.com
```

Follow prompts:
- Enter email
- Agree to terms
- Choose redirect (option 2)

### 3. Auto Renewal
```bash
sudo certbot renew --dry-run
```

Certbot akan auto-renew setiap 90 hari.

---

## ⚙️ Configure PHP

Edit PHP configuration:
```bash
sudo nano /etc/php/8.2/fpm/php.ini
```

Update values:
```ini
upload_max_filesize = 100M
post_max_size = 100M
max_execution_time = 300
memory_limit = 256M
```

Restart PHP-FPM:
```bash
sudo systemctl restart php8.2-fpm
```

---

## 🔧 Configure Firewall

```bash
sudo ufw allow 'Nginx Full'
sudo ufw allow OpenSSH
sudo ufw enable
sudo ufw status
```

---

## 📊 Monitoring & Maintenance

### Setup Cron Jobs
```bash
crontab -e
```

Add:
```
* * * * * cd /var/www/minidrive && php artisan schedule:run >> /dev/null 2>&1
```

### Log Rotation
```bash
sudo nano /etc/logrotate.d/laravel
```

```
/var/www/minidrive/storage/logs/*.log {
    daily
    missingok
    rotate 14
    compress
    notifempty
    create 0640 www-data www-data
}
```

### Monitor Logs
```bash
# Laravel logs
tail -f /var/www/minidrive/storage/logs/laravel.log

# Nginx logs
tail -f /var/log/nginx/access.log
tail -f /var/log/nginx/error.log
```

---

## 🔄 Update Aplikasi

### Untuk update kode:
```bash
cd /var/www/minidrive
git pull origin main
composer install --optimize-autoloader --no-dev
npm install
npm run build
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
sudo systemctl restart php8.2-fpm
```

---

## 🗄️ Database Backup

### Manual Backup
```bash
mysqldump -u minidrive_user -p minidrive > backup_$(date +%Y%m%d_%H%M%S).sql
```

### Automated Backup Script
```bash
sudo nano /usr/local/bin/backup-minidrive.sh
```

```bash
#!/bin/bash
BACKUP_DIR="/var/backups/minidrive"
DATE=$(date +%Y%m%d_%H%M%S)
mkdir -p $BACKUP_DIR

# Database backup
mysqldump -u minidrive_user -pyour_password minidrive > $BACKUP_DIR/db_$DATE.sql

# Files backup
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/minidrive/storage/app/minidrive

# Keep only last 7 days
find $BACKUP_DIR -name "*.sql" -mtime +7 -delete
find $BACKUP_DIR -name "*.tar.gz" -mtime +7 -delete
```

```bash
sudo chmod +x /usr/local/bin/backup-minidrive.sh
```

Add to crontab:
```bash
0 2 * * * /usr/local/bin/backup-minidrive.sh
```

---

## 🚨 Troubleshooting

### 502 Bad Gateway
```bash
sudo systemctl status php8.2-fpm
sudo systemctl restart php8.2-fpm
sudo systemctl restart nginx
```

### Permission Issues
```bash
sudo chown -R www-data:www-data /var/www/minidrive
sudo chmod -R 775 /var/www/minidrive/storage
sudo chmod -R 775 /var/www/minidrive/bootstrap/cache
```

### Storage Full
```bash
# Check disk usage
df -h

# Clear Laravel caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Clear old logs
cd /var/www/minidrive/storage/logs
rm laravel-*.log
```

---

## 🔐 Security Checklist

- [ ] SSL Certificate installed
- [ ] APP_DEBUG=false in production
- [ ] Strong database password
- [ ] Firewall enabled (UFW)
- [ ] PHP version updated
- [ ] Regular backups enabled
- [ ] File permissions correct
- [ ] CSRF protection enabled
- [ ] Hide .env from public
- [ ] Disable directory listing
- [ ] Use secure session cookies

---

## 📈 Performance Optimization

### Enable OPcache
```bash
sudo nano /etc/php/8.2/fpm/php.ini
```

```ini
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=4000
opcache.revalidate_freq=60
```

### Enable Gzip
Already enabled in Nginx config.

### Database Indexing
Tables already have proper indexes from migrations.

---

## 📊 Monitoring Tools

### Install htop
```bash
sudo apt install htop -y
htop
```

### Install Netdata (Optional)
```bash
bash <(curl -Ss https://my-netdata.io/kickstart.sh)
```

Access: `http://your-ip:19999`

---

## ✅ Post-Deployment Checklist

- [ ] Domain pointing to VPS IP
- [ ] SSL certificate installed
- [ ] Database migrated
- [ ] Files storage working
- [ ] Upload file works
- [ ] Download file works
- [ ] Share link works
- [ ] Email configured (if needed)
- [ ] Backups scheduled
- [ ] Monitoring setup
- [ ] Error pages customized

---

## 📞 Support

Untuk masalah deployment:
- Ahda Firly Barori - 2302310186
- RA. Shofia Tasmin Maulida - 2302310162

---

**Good Luck with Deployment! 🎉**
