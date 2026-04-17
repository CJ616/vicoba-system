# VICOBA Management System

A robust Laravel 11-based financial management platform designed for Village Community Banking (VICOBA) groups. This system automates share contributions, flat-rate loan tracking, and multi-signature governance to ensure financial transparency.

## 🚀 Key Features
* **"The Big Three" Governance**: A multi-signature loan approval workflow requiring digital signatures from the Chairperson, Secretary, and Treasurer.
* **Flexible Shares Engine**: Allows members to purchase flexible amounts of shares rather than fixed-value contributions.
* **Flat-Rate Loan Engine**: Automatically calculates total payable amounts (Principal + Interest) based on a dynamically configured interest rate.
* **Audit Trail**: Every critical transaction is logged with performer details and IP addresses for absolute accountability.
* **Punitive Revenue (Fines)**: A dedicated module to track and manage fines for late meetings or missed contributions.

## 🛠 Tech Stack
* **Framework**: Laravel 11
* **Database**: MySQL (Optimized for MAMP environments)
* **UI/UX**: Custom Blade Templates with a sleek dark-themed "Financial Ecosystem" aesthetic.

## ⚙️ Installation & Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/CJ616/vicoba-system.git
   cd vicoba-system
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Environment Configuration**
   * Copy the example file: `cp .env.example .env`
   * Update the `.env` file with your MAMP MySQL credentials (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
   * Generate the application key: `php artisan key:generate`

4. **Initialize Database**
   This creates the tables and seeds the demo data (including roles and the admin user).
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Launch**
   ```bash
   php artisan serve
   ```

## 🔐 Default Admin Credentials
* **Email**: `admin@vicoba.local`
* **Password**: `password123`

## 📄 Project Documentation
For more detailed information, see the documents in the `/docs` folder:
* [Admin User Guide](docs/Admin_User_Guide.md)
* [Technical Specifications](docs/Technical_Spec.md)