# RossTech Expense Tracker

A secure, responsive expense tracking website for **RossTech Expense Tracker**, a fictional IT services subsidiary of RossTech (cloud, data and network solutions). Staff log in to record, search and manage IT spending such as cloud subscriptions, network equipment, hardware, software licences and client project costs.

Built by **Keipher Ross** for the Web Design Final Project at T.A. Marryshow Community College.

**Live site:** [https://rosstechtracker.onrender.com](https://rosstechtracker.onrender.com)
*(The free Render plan sleeps when idle, so the first visit can take about a minute to load.)*

---

## Features

**Accounts and security**
- Registration and login backed by a MySQL database, with login required before any other page is shown
- Passwords hashed with `password_hash()` and checked with `password_verify()`
- Prepared statements (PDO) on every query to prevent SQL injection
- CSRF tokens on every form, output escaping to prevent XSS, and session ID regeneration on login
- Two roles, `staff` and `admin`, enforced on the server
- Every user can only view, edit and delete their own expenses

**Expense management (full CRUD)**
- Dashboard with total spent, this month's spending, a category breakdown and recent expenses
- Add, edit, list and delete expenses
- Live search and category filter using **jQuery and Ajax** (no page reload)
- Delete runs through Ajax and falls back to a normal form without JavaScript

**Admin tools**
- Categories page: add, rename and delete categories (a category in use cannot be deleted)
- Messages page: read messages sent through the contact form

**Contact form**
- Saves messages to the database with a topic, character counter, honeypot spam field and a "Sending..." state

**Design and user experience**
- Dark theme with a cyan accent and a light-mode toggle that is remembered between visits
- Responsive layout using Flexbox, Grid and media queries
- CSS transitions, tooltips, alt text on images, a skip link and keyboard-friendly controls
- Live clock in the footer

---

## Technologies used

| Area | Technology |
|---|---|
| Front end | HTML5, CSS3 (custom stylesheet), JavaScript, **jQuery 3.7.1** |
| Back end | PHP 8 (PDO and MySQLi) |
| Database | MySQL (XAMPP locally, Aiven MySQL online) |
| Hosting | Render (Docker web service) |
| Version control | Git and GitHub |

---

## Pages

| Page | Purpose | Access |
|---|---|---|
| `login.php` | Log in (entry point of the site) | Public |
| `register.php` | Create an account | Public |
| `index.php` | Dashboard | Logged in |
| `expenses.php` | List, live search and filter | Logged in |
| `expense-form.php` | Add and edit an expense | Logged in |
| `services.php` | Services offered | Logged in |
| `about.php` | About RossTech | Logged in |
| `contact.php` | Send a message to the administrator | Logged in |
| `categories.php` | Manage categories | Admin |
| `admin-messages.php` | Read contact messages | Admin |
| `logout.php` | End the session | Logged in |

Handlers with no page of their own: `expense-delete.php` (POST only) and `expenses-search.php` (Ajax endpoint).

---

## Project structure

```
RossTechTracker/
├── css/
│   └── style.css
├── js/
│   ├── main.js              theme toggle, clock, form helpers
│   └── expenses.js          jQuery live search and Ajax delete
├── images/                  site photos
├── includes/
│   ├── auth.php             sessions, login gate, escaping, CSRF helpers
│   ├── config.php           database settings and failover logic
│   ├── db.php               PDO connection used by the pages
│   ├── expense-table.php    builds the expenses table (page and Ajax)
│   ├── header.php           shared head and navigation
│   └── footer.php           shared footer and scripts
├── sql/
│   └── schema.sql           database structure and starter categories
├── docs/                    report, ER diagram, screenshots
├── index.php  login.php  register.php  logout.php
├── expenses.php  expense-form.php  expense-delete.php  expenses-search.php
├── categories.php  admin-messages.php
├── contact.php  about.php  services.php
├── Dockerfile  .dockerignore  .gitignore
└── README.md
```

---

## Database design

Four tables, all in third normal form:

| Table | Key fields | Relationships |
|---|---|---|
| `users` | id, name, email (unique), password_hash, role | One user has many expenses |
| `categories` | id, name (unique) | One category has many expenses |
| `expenses` | id, user_id, category_id, description, amount, expense_date | FK to `users` (cascade delete) and `categories` (restrict delete) |
| `messages` | id, name, email, topic, body, created_at | Stores contact form submissions |

---

## Run it locally (XAMPP)

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL** in the control panel.
2. Copy this project folder to `C:\xampp\htdocs\RossTechTracker\`.
3. Open `http://localhost/phpmyadmin`, go to the **Import** tab, and import `sql/schema.sql`. This creates the `rosstech_expenses` database, its tables and the starter categories.
4. Open `http://localhost/RossTechTracker/` and register an account.


On localhost the site uses the local XAMPP database. No other setup is needed.

---

## Database failover (local first, Aiven as backup)

`includes/config.php` tries the databases in order and uses the first one that answers:

1. **Local XAMPP MySQL**, only when the site is opened from `localhost`
2. **Aiven MySQL**, when the local database is down, and always on the live site

## Deployment (Render and Aiven)

1. Create an Aiven MySQL service and load `sql/schema.sql` into its database (for example with MySQL Workbench).
2. Put the Aiven host, port, user, password and database name in `includes/config.php`.
3. Push the project to a **private** GitHub repository.
4. On Render, create a new **Web Service**, connect the repository and choose **Docker** as the language. Render builds the `Dockerfile` automatically.
5. After the first deploy, enable secure cookies by uncommenting `'secure' => true` in `includes/auth.php`, then redeploy.
6. Register on the live site, promote your account to admin on Aiven, and test every page.

---

## Security summary

- SQL injection: prepared statements for every query
- Passwords: hashed, never stored or shown in plain text
- XSS: all output escaped with `htmlspecialchars()`
- CSRF: token checked on every POST request
- Session fixation: session ID regenerated at login, cookies set `HttpOnly` and `SameSite`
- Access control: login required on all pages except login and register, with admin pages checked on the server
- Data privacy: every query that touches expenses filters by the logged-in user's ID
- Spam: honeypot field and server-side validation on the contact form
- Transport: HTTPS on the live host, encrypted connection to Aiven

---

## Testing checklist

- [ ] Register, log in and log out
- [ ] Visiting any page while logged out redirects to the login page
- [ ] Add, edit and delete an expense
- [ ] Live search and category filter update without a page reload
- [ ] Ajax delete removes the row and updates the total
- [ ] A second account cannot see or open the first account's expenses
- [ ] A staff account sees "Access denied" on `categories.php` and `admin-messages.php`
- [ ] A category with expenses cannot be deleted
- [ ] Contact form saves a message that appears on the Messages page
- [ ] Layout works at phone, tablet and desktop widths in both light and dark mode
- [ ] Stopping local MySQL makes the site fall back to Aiven
- [ ] Every link and form works on the live site

---

## Image credits

Photos and illustrations used on the site:

- `images/cloud.jpg`
- `images/data.jpg`
- `images/network.jpg`
- `images/login-hero.jpg`

---

## Author

Keipher Ross, Information Technology, T.A. Marryshow Community College