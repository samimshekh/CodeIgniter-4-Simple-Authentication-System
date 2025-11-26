# CodeIgniter 4 – Simple Authentication System

Register • Login • Logout • Dashboard (Auth Protected)

---

## Overview

Ye project CodeIgniter 4 par based ek **simple authentication system** provide karta hai jisme user:

* Register
* Login
* Logout
* Apna Dashboard (sirf login ke baad visible)

Kaise handle kare — iska clean implementation diya gaya hai.

---

## Features

* Username + Password based authentication
* Password hashing using `password_hash()`
* CI4 Model + Validation
* Auth Filter (login required)
* Guest Filter (only unauthenticated users allowed)
* Session-based login
* Protected routes

---

## Requirements

* PHP 8+
* MySQL / MariaDB
* Composer
* CodeIgniter 4 (latest)

---

## Installation

### Project Clone / Download

```
git clone https://github.com/samimshekh/CodeIgniter-4-Simple-Authentication-System.git
cd CodeIgniter-4-Simple-Authentication-System
```

### Dependencies Install

```
composer install
```

### Environment Setup

Copy example file:

```
cp env .env
```

Set environment:

```
CI_ENVIRONMENT = development
```

Add database config in `.env`:

```
database.default.hostname = localhost
database.default.database = ci4_auth
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
```

---

## Database Migration

### Create DB:

```sql
CREATE DATABASE ci4_auth;
```

### Run Migration:

```
php spark migrate
```

---

## Users Table Structure

Migration automatically create karta hai:

| Column     | Type         | Notes  |
| ---------- | ------------ | ------ |
| id         | INT, PK, AI  |        |
| username   | VARCHAR(255) | UNIQUE |
| password   | VARCHAR(255) | Hashed |
| created_at | DATETIME     |        |

---

## Running the App

```
php spark serve
```

Open in browser:

```
http://localhost:8080
```

---

## Route Setup (`app/Config/Routes.php`)

```php
$routes->group('', ['filter' => 'guest'], function($routes) {
    $routes->get('/', 'Auth::login');

    $routes->get('/register', 'Auth::register');
    $routes->post('/register', 'Auth::registerPost');

    $routes->get('/login', 'Auth::login');
    $routes->post('/login', 'Auth::loginPost');
});

$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('/dashboard', 'Dashboard::index');
    $routes->get('/logout', 'Auth::logout');
});
```

---

## Filters (Auth + Guest)

### `app/Filters/AuthFilter.php`

Auth filter ensure karta hai ki sirf login users hi dashboard dekhen.

### `app/Filters/GuestFilter.php`

Guest filter ensure karta hai ki login user register/login page na dekhe.

### Register Filters (app/Config/Filters.php)

```php
public array $aliases = [
    'auth'  => \App\Filters\AuthFilter::class,
    'guest' => \App\Filters\GuestFilter::class,
];
```

---

## Login System Flow

### 1. Register

* Username unique hona chahiye
* Password hashed store hota hai

### 2. Login

* Username check
* Password verify
* Session create

### 3. Dashboard

* Auth filter user ko verify karta hai
* Agar login nahi → redirect to `/login`

### 4. Logout

* Session destroy