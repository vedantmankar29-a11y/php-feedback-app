# Feedback Management System

A dynamic, database-driven web application built with PHP and MySQL to securely collect, display, and manage user feedback. 

## Features
* **Server-Side Validation:** Ensures all required fields are filled and strictly validates email formats before interacting with the database.
* **CRUD Operations:** Users can submit (Create) feedback, view all entries (Read) in a responsive table, and remove specific records (Delete).
* **Responsive UI:** A clean, modern, and accessible interface styled with CSS.
* **Security Measures:** Uses string escaping (`real_escape_string`) to prevent basic SQL injection attacks.

## Technologies Used
* **Frontend:** HTML5, CSS3
* **Backend:** PHP
* **Database:** MySQL

## Prerequisites
To run this project locally, you will need:
* A local server environment like [XAMPP](https://www.apachefriends.org/index.html) or WAMP.
* MySQL Server (either bundled with XAMPP or a standalone instance like MySQL Workbench).

## Installation & Setup

1. **Clone the repository:**
   ```bash
   git clone [https://github.com/yourusername/php-feedback-app.git](https://github.com/yourusername/php-feedback-app.git)