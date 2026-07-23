# Simple User Management System (PHP & MySQL)

A web application designed to collect user input via a simple form, store it in a MySQL database, and dynamically display all stored records in an HTML table below the form.

---

## Features

- One-Line Form: Accepts Name and Age inputs.
- Database Integration: Connects directly to a MySQL database to execute INSERT and SELECT queries.
- Auto-Increment ID: Automatically manages unique IDs for each newly inserted record.
- Dynamic Record Display: Instantly retrieves and renders all database records into an HTML table.

---

## Tech Stack

| Technology | Role |
| :--- | :--- |
| HTML5 | Webpage layout and input form structure |
| PHP | Server-side logic and database connectivity |
| MySQL | Relational database for storing user records |
| InfinityFree / phpMyAdmin | Web hosting and database management interface |

---

## Database Schema

Create a table named user inside your MySQL database using the following query:

\`\`\`sql
CREATE TABLE user (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  age INT NOT NULL
);
\`\`\`

---

## Setup & Installation Steps

1. Database Setup
   - Log into your InfinityFree Control Panel and open phpMyAdmin.
   - Select your database and run the SQL query above to create the user table.

2. File Configuration
   - Open the PHP script and update your database credentials:
     \`\`\`php
     $servername = "YOUR_MYSQL_HOST";
     $username   = "YOUR_MYSQL_USERNAME";
     $password   = "YOUR_MYSQL_PASSWORD";
     $dbname     = "YOUR_DATABASE_NAME";
     \`\`\`
   - Upload all project files (`f.html` and k.php`) to the `htdocs directory via File Manager or FTP.

3. Running the Application
   - Access your domain in a web browser (e.g., `http://your-domain.infinityfreeapp.com`).
   - Enter values for Name and Age, then click Submit.
   - The new record will be inserted into MySQL and displayed in the table below immediately.

---

## Project Structure

\`\`\`text
├── f.html   # HTML Form for user input
└── k.php        # PHP script for database connection, INSERT logic, and SELECT display
\`\`\`
