# PHP OOP Projects

A lightweight, modular PHP 8.1+ Object-Oriented MVC & Repository-Service starter project with custom PSR-4 autoloading, environment configuration, routing, layouts/views, file storage, logging, and PHPUnit tests.

Repository: <https://github.com/zabiremu/Php_OOP.git>

---

## Requirements

- PHP `>= 8.1` (with `PDO`, `pdo_mysql`, `json`, `mbstring`)
- [Composer](https://getcomposer.org/)
- Apache (e.g. XAMPP) or PHP's built-in development server

---

## Project Setup

### 1. Clone the Repository
```bash
git clone https://github.com/zabiremu/Php_OOP.git
cd Php_OOP
```

*(If initializing locally and connecting to the remote repository:)*
```bash
git remote add origin https://github.com/zabiremu/Php_OOP.git
```

### 2. Install Dependencies & Generate Autoloader
```bash
composer install
```

### 3. Configure Environment Variables
Copy `.env.example` to `.env` and update the values as needed:
```bash
cp .env.example .env
```

Default `.env` keys:
```env
APP_NAME="PHP OOP Projects"
APP_ENV=local
APP_DEBUG=true
APP_TIMEZONE=Asia/Dhaka

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=my_database
DB_USERNAME=root
DB_PASSWORD=
DB_CHARSET=utf8mb4
```

### 4. Ensure Storage Permissions (Linux/macOS)
```bash
chmod -R 775 storage
```

---

## Running the Project

### Option A: PHP Built-in Server
```bash
php -S 127.0.0.1:8000 server.php
```
Then open:
- `http://127.0.0.1:8000/`
- `http://127.0.0.1:8000/health`

### Option B: XAMPP / Apache
Place the project in `/opt/lampp/htdocs/PhpOOP` (or your `htdocs` folder) and visit:
- `http://localhost/PhpOOP/`
- `http://localhost/PhpOOP/health`

---

## Running Tests

Run the PHPUnit test suite:
```bash
./vendor/bin/phpunit
```

---

## Folder Structure

```text
PhpOOP/
├── app/
│   ├── Controllers/         # HTTP controllers (e.g. HomeController)
│   ├── Core/                # Framework core (Router, Controller, Database, Storage, Logger)
│   ├── Interfaces/          # Contracts/interfaces (e.g. RepositoryInterface)
│   ├── Models/              # Domain models (e.g. User)
│   ├── Repositories/        # Data-access repositories (e.g. UserRepository)
│   └── Service/             # Business logic services (e.g. AppService)
├── bootstrap/
│   ├── bootstrap.php        # Defines paths, loads .env, autoloader, session & config
│   └── helpers.php          # Global helpers: env(), config(), view(), partial(), url(), asset(), storage_path(), logger()
├── config/
│   └── config.php           # Application & database configuration
├── public/
│   ├── assets/              # Public CSS & JS assets
│   ├── .htaccess            # Apache rewrite rules when public/ is document root
│   └── index.php            # Front controller
├── resources/
│   ├── css/                 # Source stylesheets
│   ├── js/                  # Source scripts
│   └── views/               # Templates, layouts/, partials/, errors/
├── routes/
│   └── web.php              # Web route definitions
├── storage/
│   ├── app/                 # Application file storage
│   ├── cache/               # Cached files
│   └── logs/                # Application & PHP error logs
├── tests/
│   └── AppTest.php          # PHPUnit test suite
├── .env.example             # Environment variables template
├── .htaccess                # Root Apache routing & security rules
├── composer.json            # PSR-4 autoload & dependencies
├── phpunit.xml              # PHPUnit configuration
└── server.php               # Router script for PHP built-in server
```

---

## Quick Usage Examples

### Environment & Config
```php
$appName = env('APP_NAME', 'PHP OOP Projects');
$dbHost  = config('database.mysql.host');
```

### Routing (`routes/web.php`)
```php
$router->get('/', [HomeController::class, 'index']);
$router->get('/health', [HomeController::class, 'health']);
```

### Storage & Logging
```php
use App\Core\Storage;
use App\Core\Logger;

$storage = new Storage();
$storage->put('notes/hello.txt', 'Hello World');

logger('Application initialized', ['env' => config('app_env')]);
(new Logger())->error('Something went wrong', ['code' => 500]);
```
