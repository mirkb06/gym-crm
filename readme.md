Build a **complete Gym Management System web application** using **PHP (core PHP, no frameworks), MySQL, HTML5, CSS3, JavaScript, jQuery, and Bootstrap 5**.

The goal is to generate a **fully working small production-style project**, not a demo page. The system must include a **clean folder structure, database schema, reusable components, and full CRUD operations for all modules**.

---

GENERAL REQUIREMENTS

1. Use **Core PHP with MySQLi prepared statements** for database interaction.
2. Protect the system using **secure authentication and sessions**.
3. Organize the project into logical folders.
4. Follow **modular coding practices** (reusable header, sidebar, footer).
5. Generate **clean, readable, maintainable code**.
6. Include **SQL file to create database and tables**.
7. Add **sample data for testing**.

---

PROJECT STRUCTURE

Generate a proper structure like:

/gym-management-system
/config
database.php
/includes
header.php
footer.php
sidebar.php
auth.php
/pages
dashboard.php
members.php
add_member.php
edit_member.php
attendance.php
payments.php
membership_plans.php
workouts.php
progress.php
reports.php
/auth
login.php
logout.php
/assets
css
js
images
/database
gym_management.sql

---

UI DESIGN REQUIREMENTS

The interface must be **extremely clean, minimalistic, and modern**.

Design rules:

• Color theme: **White and Blue**
• Background: **#ffffff**
• Primary color: **#2563eb (blue)**
• Secondary color: **#1e40af**

UI style:

• Use **tiny dashboard cards**
• Small clean fonts
• Minimal shadows
• Rounded corners
• Clean tables
• Simple icons
• Consistent spacing
• Fast loading layout

Typography:

• Font family: **Inter / Roboto / system-ui**
• Small font sizes (13px–15px)
• Bold titles
• Minimal text

Dashboard cards:

Small statistic cards showing:

• Total Members
• Active Members
• Expired Memberships
• Upcoming Payments
• Monthly Revenue
• Today's Attendance

Cards must be **small, clean, and horizontally aligned**.

---

MODULES TO IMPLEMENT

The system must contain the following **complete modules with CRUD functionality**.

---

1. AUTHENTICATION MODULE

Features:

• Admin login
• Password hashing
• Session management
• Logout
• Redirect unauthorized users

Database table:

users

Fields:
id
username
password
role
created_at

---

2. DASHBOARD MODULE

Dashboard must display:

• Total members
• Active members
• Expired memberships
• Upcoming payments
• Today's attendance
• Monthly revenue

Use **tiny statistic cards** and **simple tables**.

---

3. CLIENT / MEMBER MANAGEMENT MODULE

Full CRUD system.

Features:

• Add member
• Edit member
• Delete member
• View member profile
• Search members
• Filter members

Store personal details:

member_id
name
gender
age
phone
email
address
joining_date
membership_plan
trainer_name

Each member profile must display:

• attendance history
• payment history
• workout plan
• progress tracking

---

4. ATTENDANCE MANAGEMENT MODULE

Track member check-in.

Features:

• Mark attendance
• Daily attendance list
• Filter by member
• Filter by date
• Monthly attendance report

Fields:

attendance_id
member_id
checkin_date
checkin_time

---

5. MEMBERSHIP PLAN MODULE

Manage gym plans.

Features:

• Add plan
• Edit plan
• Delete plan
• Assign plan to members

Fields:

plan_id
plan_name
duration
price

---

6. PAYMENT & REMINDER MODULE

Track member payments.

Features:

• Record payment
• Payment history
• Upcoming payment alerts
• Overdue payment alerts
• Payment status

Fields:

payment_id
member_id
amount
payment_date
next_due_date
status

Highlight overdue members in **red label**.

---

7. WORKOUT PLAN MODULE

Manage workout routines.

Features:

• Create workout plan
• Assign to members
• Edit workout splits

Fields:

workout_id
member_id
day
exercise
sets
reps

Example split:

Monday – Chest
Tuesday – Back
Wednesday – Legs

---

8. PROGRESS TRACKING MODULE

Track body progress.

Fields:

progress_id
member_id
weight
bmi
body_fat
measurement_notes
record_date

Display progress in table format.

---

9. REPORTS MODULE

Generate reports:

• Monthly revenue report
• Membership expiry report
• Attendance report

Use **simple Bootstrap tables**.

---

DATABASE REQUIREMENTS

Create tables:

users
members
attendance
membership_plans
payments
workouts
member_progress

Use:

• Primary keys
• Foreign keys
• Proper indexing

---

CODE QUALITY REQUIREMENTS

• Use **prepared statements**
• Validate all forms
• Prevent SQL injection
• Comment important code sections
• Keep functions reusable

---

FINAL OUTPUT REQUIREMENTS

Generate:

1. Full project folder structure
2. Complete database schema (SQL file)
3. All PHP pages for modules
4. CRUD functionality for each module
5. Dashboard layout
6. Login system
7. Sample dummy data

The system must run locally using **XAMPP or LAMP server**.

Focus on **clarity, simplicity, and real-world usability rather than excessive design complexity**.
