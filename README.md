
# SkillSwap – Online Skill Exchange Platform

SkillSwap is a web-based skill exchange platform that enables
users to connect with others based on the skills they want
to teach and learn.

Developed as part of my Bachelor of Computer Applications
(BCA) academic curriculum, this project demonstrates
full-stack web development, relational database management,
user authentication, and AJAX-based messaging.

## Features

### User Module

- User registration and authentication
- Secure password hashing
- User profile management
- Password change functionality
- Teaching and learning skills management
- Skill-based user matching
- Connection requests (Accept/Reject)
- AJAX-based chat with automatic message refresh
- Session-based authentication

### Admin Module

- Admin authentication
- Dashboard with platform statistics
- Registered user management
- Skill management
- User deletion



## Project Screenshots

### Home Page
![Home Page](screenshots/home.png)

### Login Page
![Login Page](screenshots/login.png)

### User Dashboard
![User Dashboard](screenshots/dashboard.png)

### Skills Management
![Skills Management](screenshots/skills.png)

### Skill Matching
![Skill Matching](screenshots/matches.png)

### Chat Interface
![Chat Interface](screenshots/chat.png)

### Admin Dashboard
![Admin Dashboard](screenshots/admin.png)



## Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Web page structure |
| CSS3 | User interface and styling |
| JavaScript | Client-side functionality |
| PHP | Backend development |
| MySQL / MariaDB | Database management |
| AJAX | Dynamic message updates |
| XAMPP | Local development environment |
| Git & GitHub | Version control |

## Project Structure

```text
SkillSwap/
├── admin/
├── auth/
├── config/
│   └── database.example.php
├── user/
├── database.sql
├── index.php
├── style.css
├── .gitignore
└── README.md
```

## Database Structure

The application uses five relational database tables:

| Table | Description |
|---|---|
| users | User accounts and profiles |
| skills | Available skills |
| user_skills | Teaching and learning preferences |
| connection_requests | User connection requests |
| messages | Chat messages |

The database uses primary keys, foreign keys,
unique constraints, and auto-increment IDs.

## Installation and Setup

### Prerequisites

- XAMPP
- PHP
- MySQL or MariaDB
- Web browser

### 1. Clone the Repository

```bash
git clone https://github.com/kharwar-Nikhil/SkillSwap.git
```

Alternatively, download the repository as a ZIP file.

### 2. Configure the Local Server

- Move the project folder into the XAMPP htdocs directory.
- Rename the project folder to skillswap if necessary.
- Start Apache and MySQL from the XAMPP Control Panel.

### 3. Set Up the Database

- Open http://localhost/phpmyadmin/
- Create a new database named skillswap.
- Select the database.
- Import the database.sql file.

### 4. Configure the Database Connection

Open the config directory.

Create a copy of database.example.php and name it:

```text
database.php
```

Update the database credentials according to your
local environment.

Default XAMPP configuration:

```php
$host = "localhost";
$username = "root";
$password = "";
$database = "skillswap";
```

### 5. Run the Application

Open the following URL in your browser:

```text
http://localhost/skillswap/
```

Register a new account to start using the application.

## Admin Account Setup

For local demonstration purposes:

1. Register a new user account.
2. Open phpMyAdmin.
3. Select the skillswap database.
4. Execute the following SQL query:

```sql
UPDATE users
SET role = 'admin'
WHERE email = 'your-email@example.com';
```

Replace the example email with your registered email.

Log out and log in again to access the admin dashboard.

## Security and Privacy

- Password hashing and verification
- Session-based authentication
- Prepared statements in selected database operations
- Admin session verification
- Connection verification for fetching chat messages
- Private database configuration excluded from Git
- Personal user records excluded from the SQL distribution

## Known Limitations

This is an academic portfolio project intended for
local development and demonstration.

Some database operations require additional SQL injection
protection. CSRF protection, stronger password validation,
and further security testing are needed before production
deployment.

The application is not intended for public production hosting
in its current state.

## Learning Outcomes

Through this project, I gained practical experience in:

- Full-stack web development using PHP and MySQL
- Relational database design
- CRUD operations
- User authentication and session management
- AJAX-based communication
- Database security fundamentals
- Debugging and application testing
- Git and GitHub version control

## Developer

**Nikhil Kharwar**

Final Year Bachelor of Computer Applications (BCA) Student

- LinkedIn: https://www.linkedin.com/in/nikhil-kharwar/
- GitHub: https://github.com/kharwar-Nikhil

## Project Status

Academic Portfolio Project

Developed for educational, learning, and demonstration purposes.
