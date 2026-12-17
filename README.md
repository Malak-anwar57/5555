# Internship Finder

A small internship listing and application website for a first-year university project. It uses PHP, MySQL, HTML, CSS, and plain JavaScript and is intended to run locally with XAMPP.

## Requirements

- XAMPP with Apache, MySQL, and PHP 8 or later
- A web browser

## Install and run with XAMPP

1. Copy the complete `Internship-Finder` folder into XAMPP's `htdocs` directory. For example: `C:\xampp\htdocs\Internship-Finder`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Choose **Import**, select `database/internship_finder.sql`, and run the import. The file creates the `internship_finder` database, its four tables, and sample accounts and listings.
5. If your local MySQL account is not `root` with an empty password, update the four connection values at the top of `config/database.php`.
6. Visit `http://localhost/Internship-Finder/`.

The shared URL helper supports running the folder from another subdirectory as well.

## Sample accounts

All sample accounts use the password `password`:

| Role | Email |
| --- | --- |
| Student | `student@example.com` |
| Company | `company@example.com` |
| Admin | `admin@example.com` |

These are local demonstration credentials only. Do not use them on a public server. The project is an educational example and does not include production deployment hardening.

## Main actions to try

- Register new Student and Company accounts.
- Log in as a student, search/filter opportunities, open details, apply, and review status.
- Log in as a company, add/edit/delete a listing and update its application statuses.
- Log in as an admin, review users, internships, and applications, and manage categories.
- Try loading another role's dashboard URL; permission checks send you back to your own dashboard.

## Project and database explanations

- [DATABASE_EXPLANATION.md](DATABASE_EXPLANATION.md) explains the four tables, fields, keys, and relationships.
- [TEAM_DIVISION.md](TEAM_DIVISION.md) maps the files to four student responsibilities.
- [CODE_EXPLANATION.md](CODE_EXPLANATION.md) describes the main files and request flow.
- [VIVA_QUESTIONS.md](VIVA_QUESTIONS.md) contains study questions and short answers.

## Limitations

This project intentionally omits CV uploads, notifications, saved internships, recommendation features, email verification, password reset, and public hosting setup. It relies on XAMPP's local MySQL defaults unless `config/database.php` is edited.
