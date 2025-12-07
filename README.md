# AAROHA – NGO Website (Education & Dignity for Every Child)

AAROHA is a responsive NGO website built for an education-focused non-profit.  
The site presents programs, impact information, and includes a **volunteer registration form** connected to a **PHP + MySQL backend**. An admin page allows viewing the submitted volunteer data.

Live site: **https://aaroha.free.nf/**

---

## ✨ Features

- Responsive landing page for the AAROHA NGO
- “Explore Our Programs” section for different initiatives
- Volunteer registration form (name, email, phone, area, interest)
- Backend built with **PHP + MySQL**
- Volunteer submissions are stored in a database
- Simple **Admin view** (table/list of all volunteers)
- Hosted on **InfinityFree** free hosting

---

## 🛠 Tech Stack

- **Frontend**
  - HTML5
  - CSS3
  - Vanilla JavaScript

- **Backend**
  - PHP (procedural)
  - MySQL (via phpMyAdmin / InfinityFree)

- **Hosting**
  - InfinityFree (shared hosting)
  - phpMyAdmin for database management

---

## 📁 Project Structure

```text
htdocs/
│
├── index.html           # Main landing page (AAROHA)
├── css/                 # Stylesheets
├── js/                  # Frontend scripts
├── img/                 # Images & logos
└── php/
    ├── connect.php      # Database connection (mysqli)
    ├── save_volunteer.php   # Handles form submission (INSERT)
    └── admin.php        # Admin page to list volunteer data
