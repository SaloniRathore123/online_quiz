# Online Quiz

A web-based quiz application built with PHP and MySQL. Users register, log in, and take a timed Web Development quiz made up of randomly selected multiple-choice questions, then see their results. The project also includes an admin area for managing the quiz.

## Features

- **User registration and login** with session-based access
- **Timed quiz:** a 10-minute countdown that turns to a warning color in the last minute and auto-submits when time runs out
- **Random questions:** 10 questions drawn at random from the database on each attempt
- **Multiple choice:** four options (A–D) per question, with every question required before submitting
- **Results page** that scores the submitted answers
- **User dashboard**
- **Admin panel** (`admin/` folder)
- **Responsive UI** built with Bootstrap 5
- **Output escaping** with `htmlspecialchars()` to prevent XSS in displayed questions and options

## Tech Stack

| Layer     | Technology                           |
| --------- | ------------------------------------ |
| Backend   | PHP                                  |
| Database  | MySQL (via MySQLi)                   |
| Frontend  | HTML, CSS, JavaScript, Bootstrap 5.3 |
| Local dev | XAMPP                                |

## Project Structure

```
online_quiz/
├── admin/                  # Admin panel
├── css/                    # Custom stylesheets
├── database_export_file/   # SQL export for setting up the database
├── config.php              # Database connection and session setup
├── index.php               # Login page
├── registration.php        # New user registration
├── dashboard.php           # User dashboard
├── quiz.php                # Quiz page (timer + random questions)
├── result.php              # Score calculation and results
└── logout.php              # Ends the session
```

## Getting Started (XAMPP Development Setup)

This project is developed and run locally using **XAMPP**, which bundles Apache, PHP, and MySQL (MariaDB).

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) with PHP 7.4 or higher
- A web browser
- Git (optional, for cloning)

### Installation

1. **Install and start XAMPP**
   - Open the XAMPP Control Panel.
   - Click **Start** next to **Apache** and **MySQL**. Both should turn green.

2. **Clone the project into `htdocs`**
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/SaloniRathore123/online_quiz.git
   ```
   On macOS or Linux, the folder is usually `/Applications/XAMPP/htdocs` or `/opt/lampp/htdocs`.

3. **Create the database**
   - Open phpMyAdmin at `http://localhost/phpmyadmin`.
   - Click **New** and create a database (use the name that `config.php` expects).
   - Select the database, go to the **Import** tab, and choose the SQL file from the `database_export_file/` folder.
   - Click **Import**.

4. **Configure the connection**

   Open `config.php` and make sure the settings match XAMPP's defaults:
   ```php
   $host = "localhost";
   $user = "root";
   $pass = "";            // XAMPP's default MySQL password is empty
   $db   = "your_database_name";
   ```

5. **Run the app**

   Visit `http://localhost/online_quiz/` in your browser.

### Troubleshooting

| Problem | Fix |
| ------- | --- |
| Apache won't start (port 80 in use) | Stop Skype/IIS/other web servers, or change Apache's port in XAMPP's `httpd.conf` and use `http://localhost:PORT/online_quiz/` |
| MySQL won't start (port 3306 in use) | Stop any other MySQL service, or change the port in `my.ini` and update `config.php` |
| "Access denied for user 'root'" | Check the username and password in `config.php` match your MySQL setup |
| "Unknown database" | Create the database first and confirm its name matches `config.php` |
| Blank page or PHP errors | Check `xampp/apache/logs/error.log`, and make sure the project is inside `htdocs` |

## Usage

1. Register a new account on the registration page.
2. Log in and go to the dashboard.
3. Start the quiz. You have **10 minutes** to answer **10 questions**.
4. Click **Finish and Submit**, or wait for the timer to run out, and your answers are submitted automatically.
5. View your score on the results page.
6. Log out when you're done.

## How It Works

- `quiz.php` redirects anyone who isn't logged in back to `index.php`.
- Questions are fetched with `SELECT * FROM questions ORDER BY RAND() LIMIT 10`, so each attempt is different.
- Each question's ID is submitted along with the chosen option, and `result.php` checks the answers against the correct ones stored in the database.
- The countdown timer is handled client-side in JavaScript and submits the form automatically at 00:00.
