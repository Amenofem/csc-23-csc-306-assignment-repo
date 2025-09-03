

# CSC PRACTICAL LAB II – Student Registration System

A simple **Student Registration System** built with **Laravel 12**, **Laravel Breeze (Authentication scaffolding)**, and **Bootstrap 5** for styling.

This project is for **CSC 200L Practical Assignment 1**.
Developed By:
NAME: OFEM, AMEN ANTHONY
MATRIC NUMBER: 23/CSC/306
COURSE CODE:CSC282
ASSIGNMENT TITLE: STUDENT REGITRATION SYSTEM 

---

INSTRUCTIONS ON HOW TO SET UP STUDENT REGITRATION SYSTEM 

---

## Requirements

* PHP 8.2+
* Composer
* MySQL / MariaDB
* Node.js & NPM
* Laravel 12

---

## Installation

1. **Clone the repository**

```bash
git clone https://github.com/your-username/student-registration-system.git
cd student-registration-system
```

2. **Install dependencies**

```bash
composer install
npm install && npm run build
```

3. **Set up environment file**

```bash
cp .env.example .env
php artisan key:generate
```

Update your `.env` with database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=student_db
DB_USERNAME=root
DB_PASSWORD=
```

4. **Run migrations**

```bash
php artisan migrate
```

5. **Serve the application**

```bash
php artisan serve
```

Now open [http://localhost:8000](http://localhost:8000) in your browser.

---

## Usage

* Visit `/register` to create a new user account.
* After login, you’ll land on the **Dashboard**.
* From Dashboard:

  * Go to **Add Student** (`student.create`)
  * View **All Students** (`student.index`)
* Delete students using the **Delete button** on the student table.

---

## Database Structure

**Table: `student_records`**

| Column         | Type        | Notes            |
| -------------- | ----------- | ---------------- |
| id             | BIGINT (PK) | Auto Increment   |
| full\_name     | VARCHAR     | Required         |
| email          | VARCHAR     | Unique, Required |
| department     | VARCHAR     | Required         |
| matric\_number | VARCHAR     | Required, Unique |
| created\_at    | TIMESTAMP   |                  |
| updated\_at    | TIMESTAMP   |                  |

---

##  Custom Styling

* Bootstrap 5 for layout
* `public/css/custom.css` for login/register theme
* Responsive and mobile-friendly




