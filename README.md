# 🚀 SkillForge - E-Learning Capstone Portal (Task 5)

A full-stack, responsive E-Learning Portal featuring simulated Email OTP security, Role-Based Access Control (RBAC), real-time client-side search and filtering, dynamic course enrollments, interactive Chart.js analytics, and modern environment-variable architecture. Built for the ApexPlanet Full-Stack Web Development Internship.

---

## 🎨 Design & Aesthetic Theme

- **Color Palette:** Midnight Slate (`#0f172a`), Soft Frost (`#f8fafc`), and Electric Cyan (`#06b6d4`) Accents.
- **Typography:** Inter Sans-Serif font hierarchy.
- **UI Architecture:** Bootstrap 5, Bootstrap Icons, Custom CSS variables, and Chart.js.

---

## ✨ Key Features

### 1. Security & Email OTP Simulation Verification

- **Registration Flow:** Generates a 6-digit random OTP stored securely.
- **Account Activation:** Users must verify their account via `verify_otp.php` before logging in.
- **Data Validation:** Enforces minimum 8-character passwords, confirm password matching, and prevents duplicate usernames or emails.

### 2. Role-Based Access Control (RBAC)

- **Student:** Browses courses, filters categories in real time, enrolls in courses, and views personal dashboard enrollments.
- **Instructor:** Accesses course publishing tools (`add_course.php`) to add new curricula.
- **Admin:** Full platform oversight, publishes courses, manages public contact inquiries (`messages.php`), and reviews graphical analytics (`analytics.php`).

### 3. Interactive Analytics Dashboard (`analytics.php`)

- Integrated with **Chart.js**.
- Visualizes active course distribution and category shares using responsive Bar and Doughnut charts.

### 4. Real-Time Search & Filtering

- Client-side DOM filtering on course titles, instructors, and categories without page refreshes.

### 5. Secure Configuration Management

- Database credentials managed securely via local `.env` files (ignored by Git for security).

---

## 📂 Project Structure

```text
skillforge_capstone_task5/
│
├── css/
│   └── task5_style.css        # Midnight Slate & Cyan styling
├── db_config.php              # Dependency-free .env loader & MySQL connection
├── navbar.php                 # Universal responsive navigation bar
├── footer.php                 # Universal footer component
├── index.php                  # Public landing page & course catalog
├── register.php               # Split-screen registration interface
├── verify_otp.php             # OTP code verification page
├── login.php                  # Split-screen authentication portal
├── auth_process.php           # Registration, OTP validation, & login handler
├── dashboard.php              # Unified role-based workspace
├── add_course.php             # Course creation module (Admin/Instructor)
├── enroll_process.php         # Student course enrollment processor
├── analytics.php              # Admin Chart.js analytics dashboard
├── contact.php                # Public support inquiry form
├── messages.php               # Admin contact message manager
├── logout.php                 # Session destruction script
├── .env.example               # Environment variables template
├── DATABASE.md                # ER Diagram & SQL database setup scripts
└── README.md                  # Project handbook
```

---

## 🛠️ Tech Stack Used

**Frontend:** HTML5, CSS3, JavaScript (DOM & Real-time Filtering), Bootstrap 5, Bootstrap Icons, Chart.js.

**Backend:** PHP 8.2 (Session Protection, RBAC, Prepared Statements, Custom `.env` Parser).

**Database:** MySQL (Relational Schema with Foreign Key Constraints).

**Environment:** XAMPP (Apache + MySQL), Git & GitHub.

---

## 💻 How to Run the Project Locally

Follow these steps to set up and run SkillForge on your local system using XAMPP.

### Step 1: Clone or Copy Project Files

Place the project directory inside your local XAMPP `htdocs` folder:

```text
C:\xampp\htdocs\skillforge_capstone_task5
```

### Step 2: Start Local Server

1. Launch the **XAMPP Control Panel**.
2. Click **Start** for both **Apache** and **MySQL**.

### Step 3: Setup Local Database

1. Open **phpMyAdmin** in your browser:

```text
http://localhost/phpmyadmin/
```

2. Create a new database named:

```text
portfolio_db
```

3. Open the **SQL** tab.
4. Copy all queries from **DATABASE.md**.
5. Paste them into the query editor and click **Go**.

### Step 4: Configure Local Environment (`.env`)

In the root directory of `skillforge_capstone_task5`, create a file named `.env`.

Add your local MySQL credentials:

```ini
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=portfolio_db
```

### Step 5: Run the Application

Open your browser and navigate to:

```text
http://localhost/skillforge_capstone_task5/index.php
```