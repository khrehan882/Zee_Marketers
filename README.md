# Zee Marketers

A comprehensive Laravel-based marketplace and order management platform designed to manage products, customer orders, commissions, reviews, refunds, and administrative workflows.

---

## Table of Contents

* [Overview](#overview)
* [Features](#features)
* [Technology Stack](#technology-stack)
* [System Requirements](#system-requirements)
* [Installation](#installation)
* [Configuration](#configuration)
* [Database Setup](#database-setup)
* [Storage Setup](#storage-setup)
* [Running the Application](#running-the-application)
* [Application Structure](#application-structure)
* [User Roles](#user-roles)
* [Product Management](#product-management)
* [Order Management](#order-management)
* [File Uploads](#file-uploads)
* [Security Considerations](#security-considerations)
* [Troubleshooting](#troubleshooting)
* [Future Improvements](#future-improvements)
* [Contributing](#contributing)
* [License](#license)

---

# Overview

Zee Marketers is a web-based management system built with Laravel that enables administrators to manage products, orders, commissions, customer reviews, refunds, and user activities through a centralized dashboard.

The platform streamlines marketplace operations by providing tools for product listing management, order tracking, status updates, commission monitoring, and document/image verification workflows.

---

# Features

## Authentication & Authorization

* User authentication
* Secure login and registration
* Role-based access control
* Admin-only dashboard functionality
* Protected administrative routes

## Product Management

* Create products
* Edit existing products
* Enable/disable products
* Soft delete products
* Restore deleted products
* Upload product images
* Product filtering and search
* Product status management

## Order Management

* Create and manage orders
* Order tracking
* Order status updates
* Review submission tracking
* Refund processing management
* Commission management
* Soft delete support
* Permanent deletion support

## Order Status Tracking

Supported statuses include:

* Ordered
* Reviewed
* Refunded
* Completed
* Cancelled
* On Hold
* Deleted

## Media Management

* Product image uploads
* Order proof uploads
* Review screenshot uploads
* Refund screenshot uploads
* File management through Laravel storage

---

# Technology Stack

| Component      | Technology      |
| -------------- | --------------- |
| Backend        | Laravel 12      |
| Language       | PHP 8.2+        |
| Frontend       | Blade Templates |
| Styling        | Tailwind CSS    |
| JavaScript     | Alpine.js       |
| Authentication | Laravel Breeze  |
| Database       | MySQL           |
| Asset Bundling | Vite            |

---

# System Requirements

* PHP 8.2 or higher
* Composer
* MySQL 8.0+
* Node.js 18+
* NPM
* Git

---

# Installation

## 1. Clone the Repository

```bash
git clone <repository-url>
cd Zee_Marketers
```

## 2. Install PHP Dependencies

```bash
composer install
```

## 3. Install Frontend Dependencies

```bash
npm install
```

## 4. Create Environment File

```bash
cp .env.example .env
```

## 5. Generate Application Key

```bash
php artisan key:generate
```

---

# Configuration

Update the `.env` file with your database credentials:

```env
APP_NAME="Zee Marketers"
APP_ENV=local
APP_DEBUG=true

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=zee_marketers
DB_USERNAME=root
DB_PASSWORD=
```

Configure additional services as required.

---

# Database Setup

Run the migrations:

```bash
php artisan migrate
```

If seeders are available:

```bash
php artisan db:seed
```

Or:

```bash
php artisan migrate --seed
```

---

# Storage Setup

Create the storage symlink:

```bash
php artisan storage:link
```

This enables uploaded files and images to be publicly accessible.

---

# Running the Application

## Development Server

```bash
php artisan serve
```

## Production URL

The application is available at:

https://zeemarketers.com

## Frontend Development

```bash
npm run dev
```

## Production Build

```bash
npm run build
```

---

# Application Structure

```text
app/
├── Http/
│   ├── Controllers/
│   ├── Middleware/
│   └── Requests/
│
├── Models/
│   ├── Product.php
│   ├── Order.php
│   └── User.php
│
database/
├── migrations/
├── seeders/

resources/
├── views/
├── js/
└── css/

routes/
├── web.php

storage/
public/
```

---

# User Roles

## Administrator

Administrators can:

* Manage products
* Manage orders
* View reports
* Update order statuses
* Process refunds
* Restore deleted records
* Manage uploaded files

## Users

Users can:

* View available products
* Submit orders
* Upload required screenshots
* Track order progress

---

# Product Management

Products contain information such as:

* Keyword
* Brand Name
* Seller
* Product Price
* Commission
* Marketplace
* Daily Limits
* Refund Conditions
* Instructions
* Product Image
* Product Status

---

# Order Management

Orders include:

* Order Number
* Buyer Information
* Order Date
* Marketplace
* Status
* Remarks
* Commission Status
* Review Evidence
* Refund Evidence

Administrators can update order statuses throughout the order lifecycle.

---

# File Uploads

The platform supports uploading:

* Product images
* Order screenshots
* Review screenshots
* Refund screenshots

Uploaded files are stored within Laravel storage directories and displayed through public storage links.

---

# Security Considerations

Before deploying to production:

### Disable Debug Mode

```env
APP_DEBUG=false
```

### Use Strong Credentials

* Strong database passwords
* Secure administrator passwords
* HTTPS-enabled hosting

### Review Public Routes

Ensure any maintenance or utility routes are properly secured or removed before production deployment.

### Validate Uploads

Implement:

* MIME type validation
* File size restrictions
* Malware scanning (recommended)

---

# Troubleshooting

## Storage Images Not Displaying

Run:

```bash
php artisan storage:link
```

## Migration Errors

Refresh database:

```bash
php artisan migrate:fresh
```

## Frontend Assets Missing

Rebuild assets:

```bash
npm install
npm run build
```

## Permission Issues

Linux servers:

```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

---

# Future Improvements

Potential enhancements:

* Reporting dashboard
* Commission analytics
* Email notifications
* Audit logs
* API integration
* Multi-role permissions
* Advanced search filters
* Export to Excel/PDF
* Activity tracking

---

# Contributing

Contributions are welcome.

1. Fork the repository
2. Create a feature branch

```bash
git checkout -b feature/new-feature
```

3. Commit changes

```bash
git commit -m "Add new feature"
```

4. Push changes

```bash
git push origin feature/new-feature
```

5. Submit a pull request

---

# License

This project is proprietary software unless otherwise specified by the project owner.

Please contact the project owner before redistribution or commercial use.
