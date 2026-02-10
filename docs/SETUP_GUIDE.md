# Installation Setup Guide

## Quick Start

### Prerequisites
- PHP 8.1 or higher
- MySQL 5.7+ or MariaDB 10.2+
- Composer
- Node.js 18+ (for frontend)
- Docker (optional)

### Installation Steps

#### 1. Backend Setup
```bash
cd backend
composer install --ignore-platform-reqs
cp .env.example .env
php artisan key:generate
```

#### 2. Run Setup Wizard
```bash
php artisan serve
```
Visit `http://localhost:8000/setup` and follow the 5-step wizard.

#### 3. Frontend Setup (Next.js)
```bash
cd frontend
npm install
npm run dev
```

## Setup Wizard Details

### Step 1: System Requirements
Automatically checks:
- ✅ PHP Version >= 8.1
- ✅ PDO MySQL Extension
- ✅ OpenSSL Extension
- ✅ Storage Writable
- ✅ Cache Writable
- ✅ Config Writable

### Step 2: Application Configuration
Collects:
- Application Name
- Application URL
- Timezone
- Mail From Name
- Mail From Email

### Step 3: Database Setup
Collects:
- Database Host
- Database Port
- Database Name
- Database Username
- Database Password

Actions:
- Test connection
- Run migrations
- Create tables

### Step 4: Admin Account Creation
Collects:
- Admin Name
- Admin Email
- Admin Password
- Password Confirmation

### Step 5: Installation Complete
- Creates `storage/installed.lock`
- Redirects to `/login`

## Environment Configuration

### Development (.env)
```env
APP_NAME="My Application"
APP_ENV=local
APP_KEY=base64:generated_key
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=myapp
DB_USERNAME=root
DB_PASSWORD=password

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_FROM_ADDRESS="noreply@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### Production (.env)
```env
APP_NAME="My Application"
APP_ENV=production
APP_KEY=base64:generated_key
APP_DEBUG=false
APP_URL=https://myapp.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=myapp_prod
DB_USERNAME=app_user
DB_PASSWORD=secure_password

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS="noreply@myapp.com"
MAIL_FROM_NAME="${APP_NAME}"
```

## Database Setup

### MySQL Setup
```sql
CREATE DATABASE myapp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'app_user'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON myapp.* TO 'app_user'@'localhost';
FLUSH PRIVILEGES;
```

### Migration Commands
```bash
# Run all migrations
php artisan migrate

# Fresh migration with seeding
php artisan migrate:fresh --seed

# Rollback last migration
php artisan migrate:rollback

# Reset all migrations
php artisan migrate:reset
```

## Docker Deployment

### docker-compose.yml
```yaml
version: '3.8'

services:
  backend:
    build: ./backend
    ports:
      - "8000:8000"
    volumes:
      - ./backend:/var/www/html
      - ./backend/storage:/var/www/html/storage
    environment:
      - DB_HOST=mysql
      - DB_DATABASE=myapp
      - DB_USERNAME=app_user
      - DB_PASSWORD=secure_password
    depends_on:
      - mysql

  frontend:
    build: ./frontend
    ports:
      - "3000:3000"
    volumes:
      - ./frontend:/app
    environment:
      - NEXT_PUBLIC_API_URL=http://localhost:8000

  mysql:
    image: mysql:8.0
    ports:
      - "3306:3306"
    environment:
      MYSQL_ROOT_PASSWORD: root_password
      MYSQL_DATABASE: myapp
      MYSQL_USER: app_user
      MYSQL_PASSWORD: secure_password
    volumes:
      - mysql_data:/var/lib/mysql

volumes:
  mysql_data:
```

### Docker Commands
```bash
# Start all services
docker-compose up -d

# Build and start
docker-compose up -d --build

# View logs
docker-compose logs -f backend
docker-compose logs -f frontend

# Stop services
docker-compose down

# Remove volumes
docker-compose down -v
```

## Troubleshooting

### Common Issues

#### Composer Installation Issues
```bash
# Ignore platform requirements
composer install --ignore-platform-reqs

# Clear composer cache
composer clear-cache

# Reinstall dependencies
rm -rf vendor/ composer.lock
composer install
```

#### Permission Issues
```bash
# Fix storage permissions
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/

# Fix ownership (Linux/macOS)
sudo chown -R www-data:www-data storage/
sudo chown -R www-data:www-data bootstrap/cache/
```

#### Database Connection Issues
```bash
# Test connection manually
php artisan tinker
>>> DB::connection()->getPdo();

# Check database exists
mysql -u root -p
SHOW DATABASES;
```

#### Cache Issues
```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimize for production
php artisan optimize
```

## Security Considerations

### Production Checklist
- [ ] Set `APP_DEBUG=false`
- [ ] Use strong `APP_KEY`
- [ ] Configure HTTPS
- [ ] Set proper file permissions
- [ ] Use environment variables for secrets
- [ ] Enable HTTPS only cookies
- [ ] Configure firewall
- [ ] Regular updates

### File Permissions
```bash
# Secure sensitive files
chmod 600 .env
chmod 600 storage/installed.lock

# Web server writable directories
chmod 755 storage/
chmod 755 bootstrap/cache/
```

## Performance Optimization

### Backend Optimization
```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer dump-autoload --optimize
```

### Frontend Optimization
```bash
# Production build
npm run build

# Start production server
npm start
```

## Monitoring

### Application Health
```bash
# Check application status
php artisan about

# View scheduled tasks
php artisan schedule:list

# Check queue status
php artisan queue:monitor
```

### Log Files
```bash
# Application logs
tail -f storage/logs/laravel.log

# PHP error logs
tail -f /var/log/php_errors.log

# Web server logs
tail -f /var/log/nginx/error.log
```

## Backup Strategy

### Database Backup
```bash
# Export database
mysqldump -u app_user -p myapp > backup_$(date +%Y%m%d).sql

# Import database
mysql -u app_user -p myapp < backup_20240101.sql
```

### Application Backup
```bash
# Backup entire application
tar -czf backup_$(date +%Y%m%d).tar.gz \
    --exclude=node_modules \
    --exclude=vendor \
    --exclude=storage/logs \
    .

# Restore from backup
tar -xzf backup_20240101.tar.gz
```

## Upgrade Process

### Backend Upgrade
```bash
# Update dependencies
composer update

# Run new migrations
php artisan migrate

# Clear caches
php artisan cache:clear
```

### Frontend Upgrade
```bash
# Update dependencies
npm update

# Build new version
npm run build
```

## Support

### Getting Help
- Check documentation: `/docs/`
- Review logs: `storage/logs/`
- Check requirements: `/setup/requirements`
- Community forums
- GitHub issues

### Contact Information
- Email: support@example.com
- Documentation: https://docs.example.com
- Status Page: https://status.example.com
