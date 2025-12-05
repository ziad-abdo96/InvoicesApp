# Invoice Management System

A complete Invoice Management System built with Laravel, providing full management for invoices, sections, products, users, attachments, payment statuses, reports, and role-based access control.

## ✅ Features

- **Invoice Management:** Create, update, delete, archive, and restore invoices.  
- **Sections & Products:** Organize invoices by sections and associated products.  
- **Invoice Details:** Track invoice payments, status (Paid, Unpaid, Partial), and history.  
- **Invoice Attachments:** Upload, view, download, and delete files related to invoices.  
- **Payment Statuses:** Mark invoices as Paid, Unpaid, or Partial.  
- **Role & Permission System:** Manage users with roles and permissions using the Laravel Spatie package.  
- **Authentication & Security:** Registration, login, logout, password reset, email verification.  
- **Notifications:** Real-time notifications when a new invoice is added.  
- **Soft Deletes & Archiving:** Archive invoices instead of permanent deletion.  
- **Print Invoice:** Generate printable versions of invoices.  
- **Reports:** Search invoices by date and payment status.  

## 🛠 Requirements

- PHP >= 8.x  
- Composer  
- MySQL (or any database supported by Laravel)  
- (Optional) Node.js & NPM / Vite — if using front-end assets  

## 🚀 Installation

```bash
git clone https://github.com/ziad-abdo96/InvoicesApp.git
cd InvoicesApp
composer install
npm install        # optional, for front-end assets
cp .env.example .env
php artisan key:generate
# Configure .env with database credentials
php artisan migrate
# Optional: seed database
php artisan db:seed
php artisan serve
