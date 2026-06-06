# 🚗 Car Rental System (Vehicle Rental Portal)

[![PHP Version](https://img.shields.io/badge/PHP-%3E%3D%205.6-777bb4.svg?style=flat-square&logo=php)](https://www.php.net/)
[![Database](https://img.shields.io/badge/Database-MySQL-blue.svg?style=flat-square&logo=mysql)](https://www.mysql.com/)
[![Secure](https://img.shields.io/badge/Security-Protected%20with%20.env-green.svg?style=flat-square)](#-security-features)
[![Project Type](https://img.shields.io/badge/Project-College%20Academic-orange.svg?style=flat-square)](#)

A complete and feature-rich **Car Rental Management System** developed in PHP and MySQL. This application facilitates renting vehicles online. It features a public-facing portal for customers to browse, filter, and book cars, and a robust admin dashboard for managing brands, vehicles, bookings, testimonials, and contact inquiries.

---

## 🌟 Features

### 🧑 User Module
* **User Authentication**: Secure signup and login system with password updates.
* **Vehicle Directory**: Interactive listing page with search filters based on brand and fuel type.
* **Detailed View**: View comprehensive details of vehicles, including seating capacity, fuel type, model year, pricing, images, and accessories (AC, airbags, central locking, etc.).
* **Online Booking**: Logged-in users can book vehicles for specific date ranges and leave messages.
* **Booking History**: Track the status of booking requests (Pending, Approved, Rejected).
* **Testimonials**: Post reviews/feedback, which are displayed on the homepage after admin approval.
* **Contact Us**: Submit queries directly to the admin.

### 👑 Admin Module
* **Dashboard**: Statistics on total users, total bookings, brands, vehicles, queries, and testimonials.
* **Brand Management**: Add, update, and delete car manufacturing brands.
* **Vehicle Management**: Add new vehicles (with up to 5 images), update vehicle specifications, and toggle accessories.
* **Booking Panel**: Review booking requests and mark them as *Approved* or *Rejected*.
* **Testimonial Moderation**: Approve or delete testimonials before public display.
* **Query Management**: Read and mark user contact queries as *Read*.
* **Page Content Manager**: Update static page contents (About Us, Terms & Conditions, FAQs, Privacy Policy).

---

## 🛠️ Tech Stack & Requirements

* **Frontend**: HTML5, CSS3, JavaScript, Bootstrap (Responsive Design)
* **Backend**: PHP (using Object-Oriented concepts & PDO for database operations)
* **Database**: MySQL (relational database management)
* **Server**: Apache (via XAMPP, WAMP, MAMP, or Laragon)
* **Minimum Requirements**: PHP >= 5.6, MySQL >= 5.5

---

## 📁 Directory Structure

```text
vc - php/
├── admin/                 # Admin Dashboard panel
│   ├── css/, js/, img/    # Admin-specific assets
│   ├── includes/          # Admin header, config, sidebar
│   └── *.php              # Admin page controllers (dashboard, manage-vehicles, etc.)
├── assets/                # Common styles, images, and JS plugins
├── includes/              # Common UI parts (header, footer, login modals, config)
│   ├── env_loader.php     # Helper to parse and load .env file
│   └── config.php         # Main database connection file (PDO)
├── sqlfile/               # Contains SQL dump scripts for schema import
│   └── carrental.sql      # Main database structure and seed data
├── proof img/             # Storage for uploaded vehicle/documentation images
├── .env.example           # Configuration template file
├── .env                   # Secret environment file (Git ignored)
├── .gitignore             # Git ignore instructions to prevent credential leaks
└── README.md              # Project documentation (This file)
```

---

## ⚙️ Setup & Installation Guide

Follow these step-by-step instructions to set up the project locally:

### Step 1: Install XAMPP / WAMP
1. Download and install [XAMPP](https://www.apachefriends.org/) (contains Apache and MySQL).
2. Open the **XAMPP Control Panel** and start both **Apache** and **MySQL** modules.

### Step 2: Extract & Place Project
1. Download the project code.
2. Move the project folder into your local server root directory:
   * **Windows (XAMPP)**: `C:\xampp\htdocs\`
   * **macOS (XAMPP)**: `/Applications/XAMPP/xamppfiles/htdocs/`

### Step 3: Database Setup
1. Open your web browser and go to: `http://localhost/phpmyadmin/`.
2. Create a new database in phpMyAdmin (you can name it anything, e.g., `car_rental_db`).
3. Click on the newly created database, go to the **Import** tab.
4. Browse and select the SQL file from the project: `sqlfile/carrental.sql`.
5. Click **Go** to run the script. This will create all required tables and populate initial dummy data.

### Step 4: Environment Configuration (`.env`)
To protect database passwords and prevent credential leakage:
1. In the project root, look for `.env.example`.
2. Duplicate or rename `.env.example` to `.env`.
3. Open `.env` in any text editor and update your database credentials if they differ from the defaults:
   ```ini
   DB_HOST=localhost
   DB_USER=root
   DB_PASS=
   DB_NAME=your_database_name
   RAZORPAY_API_KEY=your_razorpay_api_key_here
   ```

### Step 5: Run the Project
1. Open your browser and navigate to:
   * Customer Portal: `http://localhost/vc - php/` (or the folder name you configured in htdocs).
   * Admin Portal: `http://localhost/vc - php/admin/`

---

## 🔒 Security Features (Credential Protection)

To prevent code leaks and credentials exposure:
* **Environment Variables (`.env`)**: Sensitive credentials (database host, database credentials, and Razorpay API key) are loaded into PHP environment variables dynamically using `includes/env_loader.php`.
* **Git Protection (`.gitignore`)**: The `.gitignore` file is pre-configured to ignore local environment files (`.env`) and sensitive credential logs (`ID & Password/` folder). This ensures that if the project is uploaded to Git platforms like GitHub, **no database credentials, payment keys, or secret logins are leaked**.

---

## 🔄 Application Workflow

```mermaid
graph TD
    Start[User visits home page] --> Browse[Browse Cars / Filter by Brand & Fuel]
    Browse --> ClickDetails[View Car Details]
    ClickDetails --> CheckAuth{Is User Logged In?}
    
    CheckAuth -- No --> RegisterLogin[Register / Login via Modal]
    RegisterLogin --> Book[Fill Dates & Book Car]
    CheckAuth -- Yes --> Book
    
    Book --> Pending[Booking Saved as Pending]
    Pending --> AdminReview[Admin reviews Booking in Admin Panel]
    
    AdminReview --> Approval{Approve booking?}
    Approval -- Yes --> ApprovedState[Status: Approved]
    Approval -- No --> RejectedState[Status: Rejected]
    
    ApprovedState --> UserDashboard[User views status in 'My Booking' page]
    RejectedState --> UserDashboard
```

---

## 🔑 Default Credentials

For testing and demonstration, use the following credentials:

### Customer Account
* **Email**: `test@gmail.com`
* **Password**: `Test@123` (or `test` depending on your db setup)

### Administrator Account
* **Username**: `admin`
* **Password**: `admin123`

---

## 📝 License & Disclaimer
This is an academic project developed for college evaluation. Feel free to clone, modify, and improve the project features.
