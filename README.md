# 📝 PHP Test Platform

![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=flat-square&logo=mysql&logoColor=white)
![AdminLTE](https://img.shields.io/badge/AdminLTE-3-3C8DBC?style=flat-square)
![SweetAlert2](https://img.shields.io/badge/SweetAlert2-11-7066E0?style=flat-square)
![No Composer](https://img.shields.io/badge/composer-not_needed-lightgrey?style=flat-square)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

**PHP Test Platform** is a quiz builder and online testing app written in plain **PHP** and **MySQL**. Sign up, create a topic, fill it with questions in **five formats** — multiple choice, true/false, dropdown, fill-in-the-blank and matching — and share the topic's public link. Anyone who opens the link enters their name, answers the shuffled questions and gets an instant score; every attempt is saved so you can review the results in an **AdminLTE** panel.

![Public quiz page](./screenshots/quiz.jpg)

## 📑 Table of Contents

- [Features](#-features)
- [Screenshots](#-screenshots)
- [How to Use](#-how-to-use)
- [Getting Started](#️-getting-started)
- [Project Structure](#-project-structure)
- [Technologies Used](#-technologies-used)
- [Contributing](#-contributing)
- [License](#-license)
- [Connect with Me](#-connect-with-me)

## 🚀 Features

### 🧩 Five question formats

| Format | What the participant does | How it is scored |
| --- | --- | --- |
| **Test (multiple choice)** | Picks one of any number of options | Must be the option marked *Correct* |
| **True / False** | Chooses *True* or *False* for a statement | Must match the stored value |
| **Dropdown** | Picks an answer from a list built from all dropdown answers of the topic | Must match the correct answer exactly |
| **Fill in the blank** | Types the missing word | Case-insensitive, surrounding spaces ignored |
| **Matching** | Picks the right-hand value for each left-hand term | Must be the term's own right-hand value |

### 🔗 Shareable public quizzes

- Every topic gets a URL slug made from its title, e.g. `/test.php?url=mathematics` (duplicates become `mathematics-2`, …).
- No account needed to take a quiz — the participant only types a name.
- Questions, options and dropdown/matching choices are **shuffled on every load**.
- The score (`4 out of 5 — 80.00%`) pops up in a SweetAlert2 dialog right after submitting.

### 🛠️ Admin panel (AdminLTE 3)

- **Dashboard** — your profile card plus live counts of topics, questions and quiz attempts.
- **Topics** — create, rename and delete topics; each row shows its public link.
- **Worksheet** — one page per question format to add, edit and delete the questions of the selected topic.
- **Results** — every attempt per topic with participant name, total questions, correct answers and percentage.
- **Profile** — change your name, e-mail, username and password.

### 🔐 Accounts and sessions

- Sign-up with a live username / e-mail availability check (AJAX).
- Passwords stored with `password_hash()`; HMAC hashes from earlier versions still work and are upgraded on the next login.
- CSRF tokens on the login and sign-up forms; the session ID is regenerated on login.
- "Remember me" cookies are honoured only while their session is still listed in **Active Sessions**.
- **Active Sessions** page — every device you are logged in on (device, IP, last activity); rename or revoke any of them.
- 🔒 **Owner-only data** — topics, questions and results are visible and editable only by the account that created them.
- User-generated text is escaped with `htmlspecialchars()`; queries use prepared statements or integer-cast IDs.

## 👀 Screenshots

All screenshots were taken from a fresh local install with the demo data and real quiz attempts.

### 🌐 Public pages

| Home page | Public quiz |
| :---: | :---: |
| ![Home page](./screenshots/home.jpg) | ![Public quiz](./screenshots/quiz.jpg) |
| **Instant score** | **Login** |
| ![Instant score](./screenshots/score.jpg) | ![Login](./screenshots/login.jpg) |
| **Wrong password** | **Sign-up** |
| ![Wrong password](./screenshots/login-error.jpg) | ![Sign-up](./screenshots/signup.jpg) |
| **Live "username taken" check** | **Registration successful** |
| ![Username taken](./screenshots/signup-taken.jpg) | ![Registration successful](./screenshots/signup-success.jpg) |

### 🛠️ Admin panel

| Dashboard | Profile settings |
| :---: | :---: |
| ![Dashboard](./screenshots/dashboard.jpg) | ![Profile settings](./screenshots/profile.jpg) |
| **Topics** | **Active sessions** |
| ![Topics](./screenshots/topics.jpg) | ![Active sessions](./screenshots/sessions.jpg) |
| **Multiple-choice questions** | **True / False statements** |
| ![Multiple-choice questions](./screenshots/question-test.jpg) | ![True / False statements](./screenshots/question-true-false.jpg) |
| **Dropdown questions** | **Fill-in-the-blank sentences** |
| ![Dropdown questions](./screenshots/question-dropdown.jpg) | ![Fill-in-the-blank sentences](./screenshots/question-fill-blank.jpg) |
| **Matching pairs** | **Results per topic** |
| ![Matching pairs](./screenshots/question-matching.jpg) | ![Results per topic](./screenshots/results.jpg) |
| **Attempts of one topic** | |
| ![Attempts of one topic](./screenshots/results-detail.jpg) | |

### 🔒 Owner-only data

Topics, questions and results belong to the account that created them. Another signed-in user who opens someone else's topic by id (for example `/user/test.php?lessonid=1`) is sent back to their own **Topics** page, and someone else's results come back empty; edits and deletes are limited to your own topics as well.

| Foreign topic → redirected to own Topics | Foreign results → empty |
| :---: | :---: |
| ![Foreign topic redirects to own Topics](./screenshots/owner-only-redirect.jpg) | ![Foreign results are empty](./screenshots/owner-only-results.jpg) |

### 📱 Mobile (390 px)

| Home | Quiz | Score | Login |
| :---: | :---: | :---: | :---: |
| <img src="./screenshots/mobile-home.jpg" alt="Mobile home" width="180"> | <img src="./screenshots/mobile-quiz.jpg" alt="Mobile quiz" width="180"> | <img src="./screenshots/mobile-score.jpg" alt="Mobile score" width="180"> | <img src="./screenshots/mobile-login.jpg" alt="Mobile login" width="180"> |
| **Sign-up** | **Dashboard** | **Topics** | **Questions** |
| <img src="./screenshots/mobile-signup.jpg" alt="Mobile sign-up" width="180"> | <img src="./screenshots/mobile-dashboard.jpg" alt="Mobile dashboard" width="180"> | <img src="./screenshots/mobile-topics.jpg" alt="Mobile topics" width="180"> | <img src="./screenshots/mobile-question-test.jpg" alt="Mobile question editor" width="180"> |
| **Matching** | **Results** | **Profile** | |
| <img src="./screenshots/mobile-question-matching.jpg" alt="Mobile matching editor" width="180"> | <img src="./screenshots/mobile-results.jpg" alt="Mobile results" width="180"> | <img src="./screenshots/mobile-profile.jpg" alt="Mobile profile" width="180"> | |

## 🧭 How to Use

### Create a quiz

1. Open `/signup/` and create an account (or log in with the demo account below).
2. Go to **Topics → Topics**, enter a title and a short description and click **Add Topic**.
3. Open **Worksheet** and pick a question format (Test, True False, Dropdown, Fill In The Blank, Matching).
4. Choose your topic in the topic list on that page, then add questions:
   - **Test** — type the question, add as many options as you like with **Add Option** and tick the correct one;
   - **True False** — type a statement and tick it if it is true;
   - **Dropdown / Fill in the blank** — type the question and its correct answer;
   - **Matching** — type the left-hand term and its right-hand match.
5. Back in **Topics**, copy the topic's link (`/test.php?url=your-topic`) and share it.

### Take a quiz

1. Open the shared link.
2. Type your name, answer the questions and press **Submit**.
3. Your score appears immediately; the attempt is saved for the quiz author.

### Review the results

**View Results → Results** lists the topics; **View Results** on a topic shows each participant's score and percentage.

### Demo account

The SQL dump creates one user and five sample topics (Mathematics, Physics, Computer Science, Chemistry, History) with one question of every format:

| Username | Password |
| --- | --- |
| `iqbolshoh` | `Iqbolshoh$7` |

> Change or delete this account before putting the app on a public server.

## 🛠️ Getting Started

### Requirements

- PHP **8.0+** with the `mysqli` extension
- MySQL 5.7+ or MariaDB 10.3+
- Apache, Nginx, XAMPP/WAMP/MAMP or PHP's built-in server
- Internet access for the CDN assets (Font Awesome, SweetAlert2, Google Fonts)

### 1️⃣ Clone the repository

```bash
git clone https://github.com/Iqbolshoh/php-test-platform.git
cd php-test-platform
```

### 2️⃣ Create the database

`database.sql` creates a database called `test_platform` if it does not exist yet (an existing database is never dropped), then creates the tables and the demo data:

```bash
mysql -u root -p < database.sql
```

### 3️⃣ Configure the connection

Edit the constants at the top of `config.php`:

```php
define("DB_SERVER", "localhost");
define("DB_USERNAME", "root");
define("DB_PASSWORD", "");
define("DB_NAME", "test_platform");
```

### 4️⃣ Run it

The app must be served from the **web root** (it builds links such as `/login/` and `/user/` from the host name):

```bash
php -S localhost:8000
```

Then open <http://localhost:8000>, or point a virtual host at the project folder.

## 📂 Project Structure

```
php-test-platform/
├── index.php                  # Public landing page
├── test.php                   # Public quiz page: renders, shuffles and scores a topic (?url=slug)
├── header.php / footer.php    # Navbar and footer of the public pages
├── config.php                 # DB settings, Database class (prepared-statement helpers), auth helpers
├── database.sql               # Schema + demo user and topics
├── login/index.php            # Login form, "remember me" cookies, session record
├── signup/
│   ├── index.php              # Registration form
│   └── check_availability.php # AJAX username / e-mail check
├── logout/index.php           # Removes the session record and the cookies
├── user/                      # AdminLTE panel (login required)
│   ├── auth.php               # Session guard, loads the current user
│   ├── index.php              # Dashboard with counters
│   ├── topics.php             # Topic CRUD + public links
│   ├── test.php               # Multiple-choice questions and options
│   ├── true_false.php         # True/false statements
│   ├── dropdown.php           # Dropdown questions
│   ├── fill_in_the_blank.php  # Fill-in-the-blank sentences
│   ├── matching.php           # Matching pairs
│   ├── results.php            # Attempts per topic
│   ├── user.php               # Profile settings
│   ├── active_sessions.php    # Devices you are logged in on
│   ├── includes/              # Panel <head>, navbar/sidebar, footer, scripts
│   └── src/                   # AdminLTE, Bootstrap, jQuery, SweetAlert2, Toastr
├── src/                       # CSS/JS for the login and sign-up pages, logo
├── screenshots/               # Images used in this README
└── LICENSE
```

### Database tables

| Table | Purpose |
| --- | --- |
| `users` | Accounts (name, e-mail, username, password hash, role) |
| `active_sessions` | One row per logged-in device (session token, device, IP, last activity) |
| `subjects` | Topics with title, description and public URL slug |
| `test`, `test_options` | Multiple-choice questions and their options (`is_correct`) |
| `tru_false` | True/false statements |
| `dropdown` | Dropdown questions and correct answers |
| `fill_in_the_blank` | Sentences and correct answers |
| `matching` | Left-side / right-side pairs |
| `results` | Quiz attempts: participant name, total and correct answers |

## 🖥 Technologies Used

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![jQuery](https://img.shields.io/badge/jQuery-0769AD?style=for-the-badge&logo=jquery&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![AdminLTE](https://img.shields.io/badge/AdminLTE-3C8DBC?style=for-the-badge)
![SweetAlert2](https://img.shields.io/badge/SweetAlert2-7066E0?style=for-the-badge)
![Font Awesome](https://img.shields.io/badge/Font_Awesome-528DD7?style=for-the-badge&logo=fontawesome&logoColor=white)

## 🤝 Contributing

Contributions are welcome! Some ideas:

- per-author topics, so every user sees only their own topics and results (`subjects.user_id` is already stored);
- several pairs per matching question shown as one drag-and-drop exercise;
- a time limit and a "show correct answers" step after submitting;
- CSV export of results;
- CSRF tokens on the panel forms and database settings read from environment variables.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Commit your changes: `git commit -m "Add my idea"`.
4. Push the branch and open a pull request.

## 📜 License

This project is open-source and available under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and discussing tech, business, and creative ideas. Let's connect! You can reach me on these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
