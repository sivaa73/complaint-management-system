# 🧊 Complaint Management System

A web-based Complaint Management System built with **PHP**, **MySQL**, **HTML**, **CSS**, and **JavaScript**, hosted locally using **XAMPP**. The system allows administrators to manage complaints raised by students, staff, and the public through a clean, interactive dashboard styled with the **Frozen Crystal** theme.

---

## 📁 Project Structure

```
complaint_system/
├── db.php                  # Database connection file
├── sidebar.php             # Shared sidebar included by all pages
├── style.css               # Shared Frozen Crystal theme styles
├── dashboard.php           # Main overview dashboard with stat cards
├── submit_complaint.php    # Form to submit a new complaint
├── manage_complaints.php   # CRUD operations for COMPLAINT table
├── manage_users.php        # CRUD operations for USER table
├── manage_departments.php  # CRUD operations for DEPARTMENT table
├── manage_actions.php      # CRUD operations for ACTION table
├── manage_feedback.php     # CRUD operations for FEEDBACK table
└── README.md               # Project documentation
```

---

## 🗄️ Database Schema

**Database Name:** `ComplaintManagementSystem`

### USER
| Column | Type | Constraint |
|---|---|---|
| user_id | INT | PRIMARY KEY, AUTO_INCREMENT |
| user_name | VARCHAR(50) | NOT NULL |
| role | VARCHAR(20) | Student / Staff / Public |
| email | VARCHAR(50) | |
| phoneno | VARCHAR(15) | |
| password | VARCHAR(100) | NOT NULL |

### DEPARTMENT
| Column | Type | Constraint |
|---|---|---|
| department_id | INT | PRIMARY KEY, AUTO_INCREMENT |
| department_name | VARCHAR(50) | NOT NULL |
| contact_email | VARCHAR(50) | |

### COMPLAINT
| Column | Type | Constraint |
|---|---|---|
| complaint_id | INT | PRIMARY KEY, AUTO_INCREMENT |
| user_id | INT | FOREIGN KEY → USER |
| department_id | INT | FOREIGN KEY → DEPARTMENT |
| complaint_date | DATE | |
| complaint_type | VARCHAR(50) | |
| description | VARCHAR(200) | |
| status | VARCHAR(20) | Open / In Progress / Resolved |

### ACTION
| Column | Type | Constraint |
|---|---|---|
| action_id | INT | PRIMARY KEY, AUTO_INCREMENT |
| complaint_id | INT | FOREIGN KEY → COMPLAINT |
| action_taken | VARCHAR(200) | |
| handled_by | VARCHAR(50) | |
| action_date | DATE | |

### FEEDBACK
| Column | Type | Constraint |
|---|---|---|
| feedback_id | INT | PRIMARY KEY, AUTO_INCREMENT |
| complaint_id | INT | FOREIGN KEY → COMPLAINT |
| rating | INT | 1 to 5 |
| comments | VARCHAR(100) | |

---

## ⚙️ Setup Instructions

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) installed on your machine
- A browser (Chrome recommended)
- [Git](https://git-scm.com/) installed

### Steps

**1. Clone the repository**
```bash
git clone https://github.com/YourUsername/complaint-management-system.git
```

**2. Move project into XAMPP folder**
```
Copy the project folder into:
C:\xampp\htdocs\complaint_system\
```

**3. Start XAMPP**
- Open XAMPP Control Panel
- Click **Start** next to **Apache**
- Click **Start** next to **MySQL**

**4. Create the database**
- Open your browser and go to `http://localhost/phpmyadmin`
- Click **New** in the left sidebar
- Name the database `ComplaintManagementSystem` and click **Create**
- Click on the database → click the **SQL** tab
- Paste and run the SQL script below

**5. Open the project**
```
http://localhost/complaint_system/dashboard.php
```

---

## 🗃️ SQL Script

```sql
CREATE DATABASE IF NOT EXISTS ComplaintManagementSystem;
USE ComplaintManagementSystem;

CREATE TABLE USER (
  user_id INT PRIMARY KEY AUTO_INCREMENT,
  user_name VARCHAR(50),
  role VARCHAR(20),
  email VARCHAR(50),
  phoneno VARCHAR(15),
  password VARCHAR(100) NOT NULL DEFAULT '1234'
);

CREATE TABLE DEPARTMENT (
  department_id INT PRIMARY KEY AUTO_INCREMENT,
  department_name VARCHAR(50),
  contact_email VARCHAR(50)
);

CREATE TABLE COMPLAINT (
  complaint_id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT,
  department_id INT,
  complaint_date DATE,
  complaint_type VARCHAR(50),
  description VARCHAR(200),
  status VARCHAR(20),
  FOREIGN KEY (user_id) REFERENCES USER(user_id),
  FOREIGN KEY (department_id) REFERENCES DEPARTMENT(department_id)
);

CREATE TABLE ACTION (
  action_id INT PRIMARY KEY AUTO_INCREMENT,
  complaint_id INT,
  action_taken VARCHAR(200),
  handled_by VARCHAR(50),
  action_date DATE,
  FOREIGN KEY (complaint_id) REFERENCES COMPLAINT(complaint_id)
);

CREATE TABLE FEEDBACK (
  feedback_id INT PRIMARY KEY AUTO_INCREMENT,
  complaint_id INT,
  rating INT,
  comments VARCHAR(100),
  FOREIGN KEY (complaint_id) REFERENCES COMPLAINT(complaint_id)
);

-- Sample Data
INSERT INTO USER VALUES
(1,'riya','Student','riya@gmail.com','9123443210','1234'),
(2,'siva','Student','siva@gmail.com','9123555789','1234'),
(3,'Doraemon','Public','doraemon@gmail.com','9000033333','1234'),
(4,'Nobita','Student','nobita@gmail.com','9000044444','1234');

INSERT INTO DEPARTMENT VALUES
(101,'IT Support','itsupport@gmail.com'),
(102,'Administration','admin@gmail.com'),
(103,'Maintenance','maintenance@gmail.com'),
(104,'Student Services','studentservices@gmail.com');

INSERT INTO COMPLAINT VALUES
(1001,1,101,'2025-02-01','Network Issue','Internet not working','Open'),
(1002,2,102,'2025-02-02','Office Issue','Printer not working','In Progress'),
(1003,3,103,'2025-02-03','Facility Issue','Light not working','Resolved'),
(1004,4,104,'2025-02-04','Academic Issue','ID card delay','Open');

INSERT INTO ACTION VALUES
(201,1001,'Router checked and reset','Jaggu','2025-02-05'),
(202,1002,'Printer serviced','Bheem','2025-02-06'),
(203,1003,'Electrician assigned','Shinso','2025-02-07'),
(204,1004,'Request forwarded','Shishimaroo','2025-02-08');

INSERT INTO FEEDBACK VALUES
(301,1001,4,'Good support by team'),
(302,1002,5,'Quick response'),
(303,1003,3,'Issue resolved'),
(304,1004,5,'Very helpful service');
```

---

## ✨ Features

### 📊 Dashboard
- Live stat cards showing total Submitted, In Progress, Resolved complaints and Average Feedback rating
- Clickable cards that filter the complaints list by status
- Complaint cards with hover animations and crystal border effects
- Filter by department and status using dropdowns

### 📝 Submit Complaint
- Select user and department from live database dropdowns
- Choose complaint type using interactive pill buttons
- Enter a detailed description and submit directly to the database

### 👤 Manage Users
- View all users in a table
- Add new users with name, role, email, phone, and password
- Edit existing user details via modal
- Delete users with confirmation popup

### 🏢 Manage Departments
- View all departments
- Add, edit, and delete department records
- Linked to complaints via foreign key

### 📋 Manage Complaints
- View all complaints with user name, department, type, status, and date
- Add new complaints directly from admin panel
- Update complaint type, department, and status
- Delete complaints with confirmation

### ⚙️ Manage Actions
- View all actions linked to complaints
- Add new action entries with action taken, handled by, and category
- Edit and delete action records

### 💬 Manage Feedback
- View all feedback with star ratings
- Add feedback for resolved complaints
- Edit ratings and comments
- Delete feedback entries

---

## 🎨 Frozen Crystal Theme

| Role | Color | Hex |
|---|---|---|
| Background | Ice White | `#f0f8ff` |
| Primary Button | Royal Blue | `#4169e1` |
| Sidebar / Header | Navy Blue | `#002366` |
| Hover / Border | Crystal Cyan | `#b2ebf2` |
| Mid Accent | Mid Blue | `#1a3a8f` |

- Smooth hover animations on all cards and buttons
- Fade-slide-up entrance animations on page load
- Crystal shimmer effect on active sidebar item
- Modal dialogs for all insert and update operations
- Delete confirmation popups to prevent accidental data loss

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Frontend | HTML5, CSS3, JavaScript |
| Backend | PHP (mysqli) |
| Database | MySQL |
| Local Server | XAMPP (Apache) |
| DB Management | phpMyAdmin |
| Version Control | Git & GitHub |
| Code Editor | Visual Studio Code |

---

## 📂 Pages Overview

| Page | URL | Purpose |
|---|---|---|
| Dashboard | `/dashboard.php` | Overview with stats and complaint list |
| Submit Complaint | `/submit_complaint.php` | File a new complaint |
| Manage Complaints | `/manage_complaints.php` | Full CRUD on COMPLAINT table |
| Manage Users | `/manage_users.php` | Full CRUD on USER table |
| Manage Departments | `/manage_departments.php` | Full CRUD on DEPARTMENT table |
| Manage Actions | `/manage_actions.php` | Full CRUD on ACTION table |
| Manage Feedback | `/manage_feedback.php` | Full CRUD on FEEDBACK table |

---

## 🔗 Relationships

```
USER ──────────────┐
                   ▼
DEPARTMENT ──► COMPLAINT ──► ACTION
                   │
                   └──────► FEEDBACK
```

- A **USER** can raise multiple **COMPLAINTS**
- A **DEPARTMENT** handles multiple **COMPLAINTS**
- Each **COMPLAINT** can have multiple **ACTIONS** logged
- Each **COMPLAINT** can receive one **FEEDBACK** entry

---

## 👩‍💻 Developed By

**[SIVASHANKARI.M]** — [24IT104]

[KPRIET]

U21AD406 – Database Management Systems Laboratory

Mini Project — Complaint Management System

---

## 📌 Notes

- Default password for all sample users is `1234`
- The project runs fully offline using XAMPP — no internet needed after setup
- All CRUD operations reflect instantly in the MySQL database
- Tested on PHP 7.x and above

  
<img width="1366" height="635" alt="dashboard" src="https://github.com/user-attachments/assets/bf3c595d-de83-4992-bca6-d97ab51655a1" />
<img width="1366" height="637" alt="feedback" src="https://github.com/user-attachments/assets/78ea90eb-21e1-44a4-895e-6c6759a817bf" />
<img width="1366" height="641" alt="actions" src="https://github.com/user-attachments/assets/8e1e0f6c-ba0c-4b17-86e4-6e88792f8c7c" />
<img width="1366" height="643" alt="users" src="https://github.com/user-attachments/assets/6c034652-67ae-4766-9187-21be1217b8d3" />
<img width="1366" height="639" alt="dept" src="https://github.com/user-attachments/assets/37b46641-e371-4d65-adc3-caaecd755ca4" />
<img width="1366" height="635" alt="complaint" src="https://github.com/user-attachments/assets/5fef9b78-b283-4d9a-8df4-e7a0a2576bd0" />
<img width="5608" height="2560" alt="ERDcomplaint" src="https://github.com/user-attachments/assets/97ec1933-5d7d-4bbc-93d3-52a0b7c102fc" />

