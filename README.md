# Hospital Appointment and Patient Management System

A web-based Hospital Appointment and Patient Management System built with **PHP**, **MySQL**, and **PDO** using XAMPP. This project demonstrates object-oriented programming principles (encapsulation, dependency injection) alongside eight core software design patterns.

## Features
* **Patient Management**: Register and manage patient profiles using encapsulated `Patient` models.
* **Appointment Scheduling**: Book and track appointments with strict `DateTime` validation (`Asia/Kolkata` timezone).
* **Database Security**: Uses PDO prepared statements and database transactions to prevent SQL injection and ensure data integrity.

## Project Structure
* `index.php` — Main user interface and request handling.
* `database.php` — Singleton PDO database connection setup.
* `classes.php` — Core models, encapsulation logic, and design pattern implementations.
* `style.css` — Frontend styling and layout.

## Setup & Installation
1. Install **XAMPP** and start the **Apache** and **MySQL** modules.
2. Place the project folder inside your `htdocs` directory (`C:\xampp\htdocs\hospital_project`).
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), create a database named `hospital_db`, and set up the `patients` and `appointments` tables.
4. Update database credentials in `database.php` if necessary.
5. Open your browser and navigate to `http://localhost/hospital_project`.
6.
