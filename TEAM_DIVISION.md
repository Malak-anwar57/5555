# Four-student team division

All team members should review the four-table relationship overview in [DATABASE_EXPLANATION.md](DATABASE_EXPLANATION.md) before integrating their work. Keep shared helper names and role values consistent (`student`, `company`, `admin`).

## Student 1 — Front-end and shared layout

**Primary files:** `index.php`, `includes/header.php`, `includes/footer.php`, `assets/css/style.css`, `assets/js/validation.js`.

Owns the homepage, navigation, footer, shared visual theme, responsive styling, internship card presentation, browser-side form checks, and delete confirmation prompts. Coordinate form field names and page links with the other module owners.

## Student 2 — Authentication and student module

**Primary files:** `auth/login.php`, `auth/register.php`, `auth/logout.php`, `student/index.php`, `student/apply.php`.

Owns account creation and login, password hashing/verification, PHP sessions, role-aware student pages, browsing/search/filtering, internship details, applying, and application-status display. Shared permission and input helpers live in `includes/functions.php`.

## Student 3 — Company module

**Primary files:** `company/index.php`, `company/internship_form.php`, `company/save_internship.php`, `company/delete_internship.php`, `company/applications.php`, `company/update_application.php`.

Owns company listings and CRUD, the company ownership checks, application review, and accepted/rejected/pending status updates. Listings use the logged-in company's `users.id` as `company_id`.

## Student 4 — Admin and database integration

**Primary files:** `admin/`, `config/database.php`, `database/internship_finder.sql`, `includes/functions.php`.

Owns the PDO connection, schema/sample data, administrator dashboard, user/listing/application review, and category CRUD. Also leads integration and checks that foreign keys and role permissions match the other modules.

## Shared integration checklist

- Import the SQL file before testing PHP pages.
- Keep prepared statements for SQL that includes user input.
- Protect each role's pages with `require_role()`.
- Escape values shown in HTML with `e()`.
- Use POST plus a CSRF token for create/update/delete actions.
- Re-test all three roles after schema or shared-helper changes.

The division follows responsibilities rather than artificial line counts; do not add filler code to reach a target number of lines.
