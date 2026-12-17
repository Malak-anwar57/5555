# Code explanation

## Shared application files

- `index.php` loads recent public listings and presents the homepage. Signed-in users are sent to the dashboard for their role.
- `config/database.php` creates one PDO connection using the XAMPP defaults. Change the connection values here if local MySQL differs.
- `includes/functions.php` starts the PHP session, provides the PDO accessor, HTML escaping (`e()`), URL building, role checks, flash messages, CSRF token checks, and form-value trimming.
- `includes/header.php` displays the shared navigation and one-time feedback message.
- `includes/footer.php` closes the shared page and displays the footer.
- `assets/css/style.css` provides the shared colors, cards, forms, tables, and mobile layouts.
- `assets/js/validation.js` performs simple browser-side password matching and delete confirmation. The server validates again because browser checks can be bypassed.

## Authentication — `auth/`

- `register.php` accepts only student/company roles, validates the fields in PHP, hashes passwords with `password_hash()`, and rejects duplicate emails.
- `login.php` looks up an account with a prepared statement, checks the submitted password with `password_verify()`, regenerates the session ID, and stores the account's role and identity.
- `logout.php` accepts POST only, verifies the CSRF token, clears the session, and sends the user to the homepage.

## Student module — `student/`

- `index.php` checks the student role, builds a prepared search/filter query, displays listing details, and shows the signed-in student's applications.
- `apply.php` checks that the listing exists and that the student has not applied already. The database unique constraint is a final safeguard against duplicate requests.

## Company module — `company/`

- `index.php` lists only the signed-in company's internships and links to their forms and applications.
- `internship_form.php` provides the create/edit form and only loads a listing owned by that company.
- `save_internship.php` validates the submitted values, then inserts or updates with the current company ID.
- `delete_internship.php` deletes only a listing owned by the current company.
- `applications.php` verifies listing ownership before showing student details.
- `update_application.php` updates a status only when the application belongs to one of the current company's listings.

## Admin module — `admin/`

- `index.php` shows simple counts and links to management pages.
- `users.php` lists accounts; `delete_user.php` removes non-admin accounts and their dependent data.
- `internships.php` lists all postings; `delete_internship.php` removes a posting and its applications.
- `applications.php` displays all submitted applications and current statuses.
- `categories.php` lists categories and provides add/rename/delete forms.
- `save_category.php` adds or renames a category; `delete_category.php` refuses to remove a category still in use.

## Database — `database/`

`internship_finder.sql` creates the database and exactly four related InnoDB tables, adds keys and useful indexes, and inserts sample users, categories, listings, and an application. The SQL comments document the local demo password.

## A typical request

1. The browser requests a PHP page from Apache.
2. PHP loads `includes/functions.php`, which starts the session and loads the database connection.
3. A protected page calls `require_role()` before reading or changing role-specific data.
4. PHP sends user input to MySQL with PDO prepared statements.
5. The page escapes database values with `e()` before inserting them into HTML.
6. A form submission is checked again by PHP, a database write is made, and the browser is redirected with a short flash message.
