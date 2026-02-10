# Project Folder Structure

## Backend Laravel Application

```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── AuthenticatedSessionController.php
│   │   │   │   ├── RegisteredUserController.php
│   │   │   │   ├── PasswordResetLinkController.php
│   │   │   │   └── NewPasswordController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── UserController.php
│   │   │   ├── SettingsController.php
│   │   │   ├── ReportController.php
│   │   │   ├── LogController.php
│   │   │   └── SetupController.php
│   │   ├── Middleware/
│   │   │   ├── CheckInstallation.php
│   │   │   ├── Authenticate.php
│   │   │   ├── RedirectIfAuthenticated.php
│   │   │   ├── EncryptCookies.php
│   │   │   ├── TrimStrings.php
│   │   │   └── VerifyCsrfToken.php
│   │   └── Kernel.php
│   ├── Models/
│   │   └── User.php
│   └── Providers/
│       └── RouteServiceProvider.php
├── bootstrap/
│   └── app.php
├── config/
│   ├── app.php
│   ├── database.php
│   ├── mail.php
│   ├── services.php
│   └── ...
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000000_create_users_table.php
│   │   ├── 2024_01_01_000001_create_password_reset_tokens_table.php
│   │   ├── 2024_01_01_000002_create_sessions_table.php
│   │   └── 2024_01_01_000003_create_settings_table.php
│   ├── seeders/
│   │   ├── DatabaseSeeder.php
│   │   └── SettingsSeeder.php
│   └── database.sqlite
├── public/
│   └── index.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── auth/
│       │   ├── login.blade.php
│       │   ├── register.blade.php
│       │   ├── forgot-password.blade.php
│       │   └── reset-password.blade.php
│       ├── setup/
│       │   └── welcome.blade.php
│       ├── dashboard/
│       │   └── index.blade.php
│       ├── users/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   └── show.blade.php
│       ├── settings/
│       │   └── index.blade.php
│       ├── reports/
│       │   └── index.blade.php
│       ├── logs/
│       │   └── index.blade.php
│       ├── errors/
│       │   ├── 403.blade.php
│       │   ├── 404.blade.php
│       │   └── 500.blade.php
│       └── welcome.blade.php
├── routes/
│   └── web.php
├── storage/
│   ├── framework/
│   ├── logs/
│   └── installed.lock (created after setup)
├── vendor/
│   └── (composer dependencies)
├── .env
├── .env.example
├── artisan
├── composer.json
└── Dockerfile
```

## Frontend Next.js Application

```
frontend/
├── src/
│   ├── app/
│   │   ├── layout.tsx
│   │   ├── page.tsx
│   │   ├── globals.css
│   │   └── loading.tsx
│   ├── components/
│   │   ├── ui/
│   │   │   ├── button.tsx
│   │   │   ├── input.tsx
│   │   │   ├── card.tsx
│   │   │   ├── modal.tsx
│   │   │   └── index.ts
│   │   ├── layout/
│   │   │   ├── header.tsx
│   │   │   ├── sidebar.tsx
│   │   │   └── footer.tsx
│   │   ├── setup/
│   │   │   ├── step1-requirements.tsx
│   │   │   ├── step2-application.tsx
│   │   │   ├── step3-database.tsx
│   │   │   ├── step4-admin.tsx
│   │   │   └── step5-complete.tsx
│   │   └── common/
│   │       ├── loading-spinner.tsx
│   │       ├── error-message.tsx
│   │       └── progress-bar.tsx
│   ├── lib/
│   │   ├── api.ts
│   │   ├── auth.ts
│   │   ├── utils.ts
│   │   └── validations.ts
│   ├── hooks/
│   │   ├── use-api.ts
│   │   ├── use-auth.ts
│   │   └── use-setup.ts
│   ├── types/
│   │   ├── api.ts
│   │   ├── auth.ts
│   │   └── setup.ts
│   └── styles/
│       └── globals.css
├── public/
│   └── (static assets)
├── package.json
├── next.config.js
├── tailwind.config.js
└── tsconfig.json
```

## Docker Configuration

```
docker-compose.yml
backend/
├── Dockerfile
frontend/
├── Dockerfile
└── nginx/
    └── nginx.conf
```

## Installation Flow

1. **First Visit**: User redirected to `/setup`
2. **Step 1**: Check system requirements
3. **Step 2**: Configure application settings
4. **Step 3**: Setup database connection
5. **Step 4**: Create admin account
6. **Step 5**: Complete installation
7. **Lock File**: `storage/installed.lock` created
8. **Redirect**: User sent to `/login`

## Security Features

- Installation lock file prevents re-installation
- CSRF protection on all forms
- Input validation and sanitization
- Password hashing with bcrypt
- SQL injection prevention
- XSS protection
- Role-based access control
- Session-based authentication

## API Endpoints

### Setup API
```
GET  /setup/requirements     - Check system requirements
POST /setup/application     - Save application config
POST /setup/database        - Test DB and run migrations
POST /setup/admin           - Create admin user
POST /setup/finish           - Complete installation
```

### Application API
```
POST /api/login              - User authentication
GET  /api/user              - Get current user
POST /api/logout             - User logout
GET  /api/users             - List users
POST /api/users             - Create user
PUT  /api/users/{id}        - Update user
DELETE /api/users/{id}      - Delete user
```

## Database Schema

### Users Table
```sql
- id (bigint, primary)
- name (string, 255)
- email (string, 255, unique)
- email_verified_at (timestamp, nullable)
- password (string, 255)
- role (string, 50, default: 'user')
- is_active (boolean, default: true)
- remember_token (string, 100, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

### Settings Table
```sql
- id (bigint, primary)
- key (string, 255, unique)
- value (text, nullable)
- type (string, 50, default: 'text')
- description (text, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

### Sessions Table
```sql
- id (string, primary)
- user_id (bigint, nullable, foreign key)
- ip_address (string, 45, nullable)
- user_agent (text, nullable)
- payload (longtext)
- last_activity (integer, indexed)
```

## Environment Configuration

### Required Variables
```env
APP_NAME="Application Name"
APP_URL="http://localhost"
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=app_name
DB_USERNAME=username
DB_PASSWORD=password
```

### Optional Variables
```env
APP_DEBUG=false
APP_TIMEZONE=UTC
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
```

## Production Deployment

### Docker Commands
```bash
# Build and start all services
docker-compose up -d

# View logs
docker-compose logs -f

# Stop services
docker-compose down

# Rebuild containers
docker-compose up -d --build
```

### Manual Deployment
```bash
# Install dependencies
composer install --no-dev --optimize-autoloader

# Set permissions
chmod -R 755 storage
chmod -R 755 bootstrap/cache

# Optimize application
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations
php artisan migrate --force

# Start application
php artisan serve --host=0.0.0.0 --port=8000
```
