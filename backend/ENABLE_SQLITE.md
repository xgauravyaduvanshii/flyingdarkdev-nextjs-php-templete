# Enable SQLite Extension for Laravel

## Windows PHP Configuration

### Option 1: Edit php.ini
1. Open `c:\php.ini` (as mentioned in your error)
2. Add or uncomment this line:
   ```ini
   extension=pdo_sqlite
   ```

### Option 2: Enable in PHP Settings
1. Open PHP Manager in XAMPP/WAMP
2. Go to Extensions → pdo_sqlite
3. Check the box to enable

### Option 3: Command Line
```bash
# For XAMPP
php -d extension=pdo_sqlite -S localhost:8000 -t public

# For WAMP
# Edit wamp/bin/php/php.ini and add extension=pdo_sqlite
```

### After Enabling SQLite
1. Restart your web server
2. Clear Laravel caches:
   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   ```

### Verify Extension
```bash
php -m | grep sqlite
# Should show: PDO
#    SQLite support => enabled
```

### Alternative: Use MySQL Instead
If SQLite extension cannot be enabled, use MySQL:

1. Create database:
   ```sql
   CREATE DATABASE flyingdarkdev_admin;
   ```

2. Update .env:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_PORT=3306
   DB_DATABASE=flyingdarkdev_admin
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Run migrations:
   ```bash
   php artisan migrate
   ```

## Recommended Solution
Since SQLite is simpler for development, I recommend enabling the SQLite extension in your PHP configuration rather than switching to MySQL.
