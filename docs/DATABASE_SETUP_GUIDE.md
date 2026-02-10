# Database Setup Guide - SQLite vs MySQL

## 🎯 **Overview**

The FlyingDarkDev Admin Panel setup wizard now supports **both SQLite and MySQL** database options, allowing users to choose their preferred database system during installation.

## 📋 **Database Options**

### Option 1: SQLite (Recommended)
**Best for:**
- Development environments
- Quick setup
- No external database server required
- Portable applications
- Testing and staging

**Requirements:**
- PDO SQLite extension enabled in PHP
- Writable storage directory
- Database file path

### Option 2: MySQL
**Best for:**
- Production environments
- High-performance applications
- Existing database infrastructure
- Enterprise applications
- Large-scale deployments

**Requirements:**
- PDO MySQL extension enabled in PHP
- MySQL server running
- Database credentials
- Network access to database server

## 🔧 **Setup Wizard Features**

### Step 1: System Requirements
The setup wizard now checks for **both database extensions**:

```
✅ PHP Version >= 8.1
✅ PDO MySQL Extension (for MySQL option)
✅ PDO SQLite Extension (for SQLite option)
✅ OpenSSL Extension
✅ Storage Writable
✅ Cache Writable
✅ Config Writable
```

**Database Support Status:**
- Shows "✓ Pass" if either PDO MySQL or PDO SQLite is available
- Allows users to proceed with either database option

### Step 2: Application Configuration
Standard application settings:
- App Name
- App URL
- Timezone
- Mail From Name
- Mail From Email

### Step 3: Database Configuration (Enhanced)
**Database Type Selection:**
- Dropdown to choose between SQLite and MySQL
- Dynamic form fields based on selection

**SQLite Configuration:**
- Database Path (e.g., `database/database.sqlite`)
- No additional credentials required
- Automatic file creation if not exists

**MySQL Configuration:**
- Database Host (e.g., `localhost`)
- Database Port (e.g., `3306`)
- Database Name (e.g., `myapp`)
- Database Username (e.g., `root`)
- Database Password

### Step 4: Admin Account Creation
Same for both database types:
- Admin Name
- Admin Email
- Admin Password
- Password Confirmation

### Step 5: Installation Complete
- Creates `storage/installed.lock`
- Runs migrations automatically
- Redirects to login page

## 🛠️ **Security Features**

### Database Security
- **SQLite**: File-based security through directory permissions
- **MySQL**: Network security through credentials and firewall
- **Both**: Encrypted connections available
- **Validation**: Input sanitization for both database types

### Installation Lock
- Prevents re-installation after setup completion
- Stored in `storage/installed.lock`
- Checked by middleware on every request

## 🚀 **Installation Commands**

### Enable SQLite Extension (Windows)

**Option 1: Edit php.ini**
1. Open `c:\php.ini` (as shown in your error)
2. Add: `extension=pdo_sqlite`
3. Restart web server

**Option 2: XAMPP/WAMP**
1. Open PHP Manager
2. Go to Extensions → pdo_sqlite
3. Enable the extension
4. Restart Apache

**Option 3: Command Line**
```bash
php -d extension=pdo_sqlite -S localhost:8000 -t public
```

### Verify Extension
```bash
php -m | grep sqlite
# Should show: PDO
#    SQLite support => enabled
```

## 📁 **Environment Configuration**

### SQLite (.env)
```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

### MySQL (.env)
```env
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=myapp
DB_USERNAME=root
DB_PASSWORD=your_password
```

## 🔄 **Migration Process**

### SQLite Migrations
- Creates `database/database.sqlite` automatically
- Runs all migration files
- Sets up tables: users, sessions, settings, etc.
- No database server required

### MySQL Migrations
- Connects to existing MySQL server
- Runs all migration files
- Creates tables in specified database
- Requires database credentials

## 🎯 **Recommendations**

### For Development
**Use SQLite** because:
- ✅ Zero configuration required
- ✅ No database server management
- ✅ Perfect for testing and staging
- ✅ Portable and easy to backup

### For Production
**Use MySQL** because:
- ✅ Better performance for high traffic
- ✅ More robust and scalable
- ✅ Better for large applications
- ✅ Professional database management tools available

## 📊 **Setup Wizard Flow**

```
Start → Requirements Check → Choose Database Type → Configure Database → Create Admin → Complete
```

1. **System Check**: Verifies PHP extensions and permissions
2. **Database Selection**: User chooses SQLite or MySQL
3. **Database Setup**: Configures selected database type
4. **Admin Creation**: Creates first admin user
5. **Installation**: Locks setup and redirects to login

## 🎉 **Complete Solution**

The FlyingDarkDev Admin Panel now provides:
- **Flexible Database Choice**: SQLite for simplicity, MySQL for power
- **Smart Requirements Check**: Validates both database options
- **Dynamic UI**: Adapts form fields based on database selection
- **Production Ready**: Secure, scalable, and professional

**Users can now choose their preferred database system during setup, making the installation process more flexible and user-friendly.**
