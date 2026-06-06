# mvc-php

A lightweight PHP framework built from scratch using the MVC architecture pattern, featuring a custom routing class for flexible and clean URL management, along with MySQL database integration.

## Requirements

- PHP 8.0 or higher
- MySQL 5.7 or higher
- XAMPP (or any local server)

## Getting Started

```bash
git clone https://github.com/AminSanaiefar/mvc-php.git
cd mvc-php
```

## Database Setup

1. Make sure your MySQL server is running
2. Create a new database named `mvc_app_db`
3. Import the schema:

```bash
mysql -u root -p --host=127.0.0.1 --port=3306 mvc_app_db < database/DBSchema.sql
```

4. Open `config/config.php` and update the values if needed:

```php
'database' => [
    'host'     => 'localhost',
    'database' => 'mvc_app_db',
    'username' => 'root',
    'password' => '',
    'port'     => 3306,
    'charset'  => 'utf8',
],
'app' => [
    'base_url' => 'http://localhost:8000/',
    'debug'    => true,
],
```

## Run

```bash
php -S localhost:8000 -t public
```

Then open `http://localhost:8000` in your browser.
