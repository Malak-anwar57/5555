# Database explanation

The schema in `database/internship_finder.sql` creates exactly four application tables. The `id` columns are unsigned integer primary keys generated automatically. MySQL's InnoDB engine enforces the foreign-key relationships.

## `users`

Stores accounts for all three roles.

| Column | Meaning |
| --- | --- |
| `id` | Primary key identifying one account. |
| `name` | Student's name or company's display name. |
| `email` | Login email; unique so two accounts cannot share it. |
| `password` | PHP `password_hash()` output, never a plain-text password. |
| `role` | `student`, `company`, or `admin`; controls permissions. |

The application stores the signed-in user's `id`, `name`, `email`, and `role` in a PHP session.

## `categories`

Stores the administrator-maintained list of internship categories.

| Column | Meaning |
| --- | --- |
| `id` | Category primary key. |
| `category_name` | Unique category label, such as Software Development. |

## `internships`

Stores listings created by company accounts.

| Column | Meaning |
| --- | --- |
| `id` | Internship primary key. |
| `company_id` | Foreign key to `users.id`; the owner must be a company in application logic. |
| `category_id` | Foreign key to `categories.id`. |
| `title` | Listing title. |
| `description` | Full listing description. |
| `type` | `Paid` or `Unpaid`. |
| `location` | Location or work arrangement. |
| `created_at` | MySQL timestamp set when the listing is inserted. |

One company can create many internships. One category can be assigned to many internships. Deleting a company cascades to its internships; deleting an in-use category is restricted so listings cannot lose their category.

## `applications`

Connects a student to an internship and stores the application result.

| Column | Meaning |
| --- | --- |
| `id` | Application primary key. |
| `student_id` | Foreign key to `users.id`; application logic only lets student accounts submit. |
| `internship_id` | Foreign key to `internships.id`. |
| `status` | `Pending`, `Accepted`, or `Rejected`; defaults to Pending. |
| `applied_at` | Timestamp set when the application is inserted. |

One student can apply to many internships, and one internship can receive applications from many students. `UNIQUE (student_id, internship_id)` prevents duplicate applications even if two requests arrive close together. Deleting a student or internship cascades to related applications.

## Relationship summary

```text
users (company) 1 ---- many internships many ---- 1 categories
users (student) 1 ---- many applications many ---- 1 internships
```

The company and student roles share the `users` table. The different meaning is distinguished by `users.role`, while foreign keys preserve referential integrity.
