# Smart Placement Management System

A comprehensive, multi-role PHP web application designed to streamline campus placements for universities.

## Requirements

Before you begin, ensure you have the following installed on your new PC:
- **XAMPP** (or any server with PHP 8.0+ and MySQL)
- **Composer** (PHP dependency manager)
- **Git**

## Setup Guide

Follow these step-by-step instructions to get the project running locally:

### 1. Clone the Repository
Open your terminal (or Command Prompt/Git Bash) and navigate to your XAMPP `htdocs` directory:
```bash
cd C:\xampp\htdocs
git clone https://github.com/AntKss07/placement-management-system.git placement
cd placement
```

### 2. Install PHP Dependencies
The project uses external libraries (like PHPMailer, PhpSpreadsheet, TCPDF, etc.). Install them by running Composer inside the `placement` folder:
```bash
composer install
```

### 3. Setup the Database
1. Open the **XAMPP Control Panel** and start **Apache** and **MySQL**.
2. Open your web browser and navigate to `http://localhost/phpmyadmin/`.
3. Click on **New** in the left sidebar to create a new database.
4. Name the database exactly **`placement_db`** and click Create.
5. Select the newly created `placement_db` database on the left.
6. Click the **Import** tab at the top.
7. Click "Choose File" and upload `sql/schema.sql` (located inside the project folder). Click **Import** at the bottom to create the tables.
8. Once successful, repeat the process: go back to the **Import** tab, choose `sql/seed.sql`, and click **Import**. This will populate the necessary default configurations, test admin accounts, and dummy data.

### 4. Run the Application
Everything is now fully set up!
Open your web browser and visit:
👉 **[http://localhost/placement/](http://localhost/placement/)**

---

## Default Login Credentials
You can use the following default credentials to test the system (as defined in `seed.sql`):

- **Super Admin:**
  - Email: `admin@placement.com`
  - Password: `Admin@123`

- **Student Example:**
  - Email: `arjun@student.com`
  - Password: `Admin@123`

- **Company HR Example:**
  - Email: `hr@techsoft.com`
  - Password: `Admin@123`
