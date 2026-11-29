# JobConnect — Online Job & Internship Portal

JobConnect is a full-stack campus recruitment and internship management web application built with **PHP**, **MongoDB**, and **MySQL**. It uses a polyglot persistence architecture to store relational user and application data in MySQL while leveraging MongoDB's flexible document model for heterogeneous job postings.

---

## Architecture & Technology Stack

| Layer | Technologies | Responsibility |
|---|---|---|
| **Frontend** | HTML5, CSS3, Bootstrap 5 | Responsive UI layout, modal dialogues, navigation |
| **Client Logic** | AngularJS (1.x), jQuery | Dynamic data binding, search filters, interactive UI animations |
| **Backend** | PHP 8.x (REST JSON API) | Session-based authentication, request routing, business logic |
| **Relational DB** | MySQL | User accounts (`students`, `recruiters`) and application tracking |
| **Document DB** | MongoDB | Dynamic job and internship postings (`job_postings` collection) |

---

## Why Polyglot Persistence?

- **MySQL for Relational Data**: Student and recruiter profiles, credentials (hashed with bcrypt), and application statuses (`applied`, `shortlisted`, `rejected`, `selected`) follow a strict schema and benefit from foreign key constraints.
- **MongoDB for Flexible Postings**: Job listings vary widely. An internship posting may require stipend, duration, and interview rounds; a full-time engineering role may demand specific skill sets and CGPA cutoffs; a research opening might only require academic qualifications. MongoDB stores each job posting with only the fields it requires, eliminating sparse or null-heavy relational tables.

---

## Directory Structure

```text
jobconnect/
├── api/                   # PHP REST API endpoints
│   ├── applicants.php     # Recruiter view of candidates
│   ├── apply.php          # Student application submission
│   ├── jobs.php           # Job listing and posting creation
│   ├── job_detail.php     # Single job inspection
│   ├── login.php          # Session-based authentication
│   ├── logout.php         # Session termination
│   ├── my_applications.php# Student application tracker
│   ├── my_postings.php    # Recruiter postings list
│   ├── register.php       # Account registration
│   ├── session.php        # Current session status
│   └── update_status.php  # Recruiter decision updates
├── assets/                # Stylesheets and client scripts
│   ├── css/style.css      # Custom styling
│   └── js/
│       ├── app.js         # AngularJS module & controllers
│       └── jquery-effects.js # DOM animations and interactions
├── config/
│   └── db.php             # MySQL PDO and MongoDB client configurations
├── database/
│   ├── schema.sql         # MySQL database and table definitions
│   └── mongo_setup.md     # MongoDB collection and index setup guide
├── public/                # Web entry points
│   ├── index.html         # Portal home and job feed
│   ├── login.html         # Authentication interface
│   ├── register.html      # User registration form
│   ├── post-job.html      # Recruiter posting form
│   └── my-applications.html # Student applications dashboard
├── .env.example           # Database configuration template
├── .gitignore             # Git exclusion rules
├── composer.json          # Dependency definitions
└── README.md              # Project documentation
```

---

## Getting Started

### 1. Prerequisites
- **Web Server**: Apache via XAMPP or WampServer (PHP 8.1 or higher)
- **Databases**:
  - MySQL / MariaDB (bundled with XAMPP)
  - MongoDB Community Server (running locally on port `27017`)
- **PHP MongoDB Extension**:
  - The `mongodb` PECL extension (`php_mongodb.dll` placed in your PHP `ext/` directory and enabled in `php.ini` via `extension=mongodb`).
- **Composer**: Dependency manager for PHP.

### 2. Database Initialization

#### MySQL Setup
1. Open phpMyAdmin or your MySQL CLI.
2. Execute the schema script located at `database/schema.sql`:
   ```bash
   mysql -u root -p < database/schema.sql
   ```
   *Note: This creates the `jobconnect` database and seeds a sample recruiter account:*
   - **Email:** `hr@technova.test`
   - **Password:** `password123`

#### MongoDB Setup
1. Launch the MongoDB shell (`mongosh`).
2. Run the initialization script from `database/mongo_setup.md`:
   ```javascript
   use jobconnect
   db.createCollection("job_postings")
   db.job_postings.createIndex({ status: 1 })
   db.job_postings.createIndex({ skills: 1 })
   db.job_postings.createIndex({ eligible_branches: 1 })
   ```

### 3. Application Dependencies
From the `jobconnect` project root, install the required MongoDB PHP library:
```bash
composer install
```

### 4. Running the Application
1. Place the project in your server's web directory (e.g., `C:/xampp/htdocs/jobconnect`).
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Ensure **mongod** is active.
4. Navigate to `http://localhost/jobconnect/public/index.html` in your web browser.

---

## Core Workflows

1. **Recruiter Workflow**:
   - Log in using recruiter credentials.
   - Navigate to `post-job.html` to publish a flexible opening.
   - View submitted candidates and transition candidate statuses (`applied` → `shortlisted` / `rejected` / `selected`).
2. **Student Workflow**:
   - Register a student account with branch and CGPA metrics.
   - Filter listings by key technologies, branches, or keywords.
   - Submit one-click applications and view progress in `my-applications.html`.
