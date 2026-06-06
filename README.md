<p align="center">
    <h1 align="center">🏠 Real Estate Management System</h1>
    <p align="center">A complete web-based Real Estate Management System built with Laravel</p>
</p>

<p align="center">
    <img src="https://img.shields.io/badge/Laravel-12.x-red" alt="Laravel">
    <img src="https://img.shields.io/badge/PHP-8.4+-blue" alt="PHP">
    <img src="https://img.shields.io/badge/Bootstrap-5-purple" alt="Bootstrap 5">
    <img src="https://img.shields.io/badge/MySQL-8.0-orange" alt="MySQL">
    <img src="https://img.shields.io/badge/License-MIT-green" alt="License">
</p>

---

## 📋 Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Technology Stack](#technology-stack)
- [System Requirements](#system-requirements)
- [Installation Guide](#installation-guide)
- [Database Setup](#database-setup)
- [Running the Project](#running-the-project)
- [Default Credentials](#default-credentials)
- [User Manual](#user-manual)
- [Admin Manual](#admin-manual)
- [Folder Structure](#folder-structure)
- [API Routes](#api-routes)
- [Testing](#testing)
- [Security](#security)
- [Deployment Guide](#deployment-guide)
- [Troubleshooting](#troubleshooting)

---

## 🎯 Overview

The **Real Estate Management System** is a comprehensive web application designed for real estate agencies. It streamlines property listings, client management, transaction tracking, and reporting — solving common challenges like disorganized property records, difficulty matching clients with properties, lack of sales tracking, data duplication, and poor reporting.

Built for a real estate agency located in **Gasabo District, Kigali, Rwanda**.

---

## ✨ Features

### 🔐 Authentication & Authorization
- User registration and login
- Password reset functionality
- Role-based access (Admin & Agent)
- Profile management

### 📊 Dashboard
- Real-time statistics (total properties, clients, sales, rentals, revenue)
- Monthly sales and rental charts
- Revenue trend visualization
- Properties by type (doughnut chart)
- Recent transactions and activities

### 🏘️ Property Management
- Full CRUD operations
- Property image upload
- Search and advanced filtering
- Filter by type, status, price range
- Auto-generated property codes (PROP-XXXXXXXX)

### 👥 Client Management
- Full CRUD operations
- Client search
- Preferred property type tracking
- Budget tracking
- Transaction history per client

### 💰 Transaction Management
- Full CRUD operations
- Sale and rental transactions
- Business rules: property becomes Sold/Rented after transaction
- Prevents duplicate transactions for sold properties
- Advanced search and filtering
- Filter by date range, type, payment status

### 📈 Reports & Analytics
- **Property Reports**: Available, Sold, Rented properties
- **Client Reports**: Registered and active clients
- **Sales Reports**: Daily, Monthly, Annual
- **Rental Reports**: Daily, Monthly, Annual
- **Revenue Reports**: Monthly and yearly revenue
- **PDF Export**: Download reports as PDF
- **Print**: Print reports directly

### 🔍 Global Search
- AJAX-powered search for properties, clients, and transactions
- Real-time filtering

### 📱 Responsive Design
- Bootstrap 5 UI
- Mobile-friendly sidebar navigation
- Clean, professional interface

---

## 🛠️ Technology Stack

| Technology | Purpose |
|------------|---------|
| **Laravel 12.x** | PHP Framework |
| **PHP 8.4+** | Server-side language |
| **MySQL / SQLite** | Database |
| **Bootstrap 5.3** | Frontend framework |
| **Blade Templates** | Templating engine |
| **Chart.js** | Charts and graphs |
| **DataTables** | Advanced tables |
| **Bootstrap Icons** | Icon library |
| **Laravel Breeze** | Authentication scaffolding |
| **DomPDF** | PDF export |
| **Eloquent ORM** | Database ORM |

---

## 💻 System Requirements

- **PHP** >= 8.2
- **Composer** >= 2.x
- **Node.js** >= 16.x (for asset compilation)
- **NPM** >= 8.x
- **Database**: MySQL 8.0+ or SQLite
- **Web Server**: Apache, Nginx, or Laravel Artisan serve

**Required PHP Extensions:**
- BCMath
- Ctype
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PDO
- Tokenizer
- XML
- GD (for image processing)

---

## 📦 Installation Guide

### Step 1: Clone the Repository

```bash
git clone <repository-url> real-estate-system
cd real-estate-system
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

### Step 3: Install Node.js Dependencies

```bash
npm install
```

### Step 4: Configure Environment

```bash
cp .env.example .env
php artisan key:generate
```

### Step 5: Compile Assets

```bash
npm run build
```

---

## 🗄️ Database Setup

### Option 1: MySQL (Recommended for Production)

1. Create a MySQL database:
```sql
CREATE DATABASE realestate_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Update `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=realestate_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Option 2: SQLite (For Development/Testing)

Update `.env` file:
```env
DB_CONNECTION=sqlite
```

Then create the database file:
```bash
touch database/database.sqlite
```

### Run Migrations and Seeders

```bash
php artisan migrate:fresh --seed
```

This will:
- Create all database tables
- Create 10 users (1 admin + 9 agents)
- Create 50 properties
- Create 100 clients
- Create 200 transactions

---

## 🚀 Running the Project

### Development Server

```bash
php artisan serve
```

Visit: `http://localhost:8000`

### Create Storage Link

```bash
php artisan storage:link
```

---

## 🔑 Default Credentials

### Admin Access
| Field | Value |
|-------|-------|
| **Email** | `admin@realestate.com` |
| **Password** | `password` |

### Agent Access
| Field | Value |
|-------|-------|
| **Email** | `john@realestate.com` |
| **Password** | `password` |

---

## 📖 User Manual

### Getting Started

1. **Login**: Navigate to `/login` and enter your credentials
2. **Dashboard**: View real-time statistics and charts
3. **Navigation**: Use the sidebar to access different modules

### Managing Properties

#### Add a Property
1. Click **Properties** in the sidebar
2. Click **Add Property**
3. Fill in the required fields:
   - Title, Type, Price, Location
   - Bedrooms, Bathrooms, Size (optional)
   - Description (optional)
   - Image (optional)
4. Click **Create Property**

#### Search & Filter Properties
- Use the search box to find by title, code, or location
- Filter by type, status, or price range
- Results update instantly

#### View Property Details
- Click on a property title to view full details
- See transaction history for the property
- Edit or delete from the detail page

### Managing Clients

#### Add a Client
1. Click **Clients** in the sidebar
2. Click **Add Client**
3. Fill in name, email, phone, and optional fields
4. Click **Create Client**

#### View Client History
- Click on a client name to view their profile
- See all transactions associated with the client
- View their preferred property type and budget

### Creating Transactions

1. Click **Transactions** in the sidebar
2. Click **New Transaction**
3. Select a client and property
4. Choose transaction type (Sale or Rental)
5. Enter amount, date, and payment status
6. Click **Create Transaction**

**Important**: Creating a Sale marks the property as "Sold", and a Rental marks it as "Rented".

---

## 🛡️ Admin Manual

### Role Management

The system has two roles:

#### Admin
- Full system access
- Can manage users
- Access all modules and reports

#### Agent
- Can manage properties, clients, and transactions
- Cannot manage users or system settings

### Reports

Access reports from the sidebar **Reports** menu.

#### Available Reports:
1. **Property Reports** - Filter by status and type
2. **Client Reports** - View all clients with transaction counts
3. **Sales Reports** - Daily, Monthly, Annual views
4. **Rental Reports** - Daily, Monthly, Annual views
5. **Revenue Reports** - Monthly breakdown with charts

#### Export Options
- **PDF Export**: Download reports as PDF files
- **Print**: Print reports directly from the browser

### Modifying Sample Data

To reset the database with fresh sample data:
```bash
php artisan migrate:fresh --seed
```

---

## 📁 Folder Structure

```
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/           # Authentication controllers
│   │   │   ├── DashboardController.php
│   │   │   ├── PropertyController.php
│   │   │   ├── ClientController.php
│   │   │   ├── TransactionController.php
│   │   │   ├── ReportController.php
│   │   │   └── ProfileController.php
│   │   └── Middleware/
│   │       └── RoleMiddleware.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Property.php
│   │   ├── Client.php
│   │   └── Transaction.php
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
├── resources/
│   └── views/
│       ├── layouts/
│       ├── properties/
│       ├── clients/
│       ├── transactions/
│       ├── reports/
│       │   └── pdf/
│       ├── profile/
│       └── auth/
├── routes/
│   ├── web.php
│   └── auth.php
└── tests/
    └── Feature/
```

---

## 🧪 Testing

### Run All Tests

```bash
php artisan test
```

### Run Specific Test Suites

```bash
# Authentication tests
php artisan test --filter=Authentication

# Property management tests
php artisan test --filter=PropertyManagement

# Transaction management tests
php artisan test --filter=TransactionManagement
```

---

## 🔒 Security

The system implements:
- ✅ **CSRF Protection** - All forms include CSRF tokens
- ✅ **Password Hashing** - Passwords hashed using bcrypt
- ✅ **SQL Injection Prevention** - Eloquent ORM with parameter binding
- ✅ **XSS Prevention** - Blade's `{{ }}` syntax escapes output
- ✅ **Input Validation** - Server-side validation on all forms
- ✅ **Authorization Policies** - Role-based middleware
- ✅ **Session Security** - Secure session management
- ✅ **File Upload Validation** - Image type and size validation

---

## 🚀 Deployment Guide

### Production Deployment Steps

1. **Set up a production server** (e.g., Ubuntu 22.04 with LEMP stack)

2. **Configure PHP**:
```ini
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 300
```

3. **Configure Web Server**:

**Nginx Example:**
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/real-estate/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

4. **Environment Setup**:
```bash
cp .env.example .env
# Update .env with production settings
php artisan key:generate
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

5. **Set Permissions**:
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## ❗ Troubleshooting

### Common Issues

**Problem**: `SQLSTATE[HY000] [1045] Access denied for user`
- **Solution**: Check database credentials in `.env` file

**Problem**: `Target class [X] does not exist`
- **Solution**: Run `composer dump-autoload`

**Problem**: White screen/500 error
- **Solution**: Check Laravel logs in `storage/logs/laravel.log`

**Problem**: Images not displaying
- **Solution**: Run `php artisan storage:link`

**Problem**: Vite manifest not found
- **Solution**: Run `npm install && npm run build`

---

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

<p align="center">
    Built with ❤️ for Gasabo District Real Estate Agency
</p>
