# University discussion questions and answers

## HTML and page structure

**Q: What does HTML do in this project?**  
A: HTML describes the page structure, including forms, headings, tables, navigation, and internship cards.

**Q: Why use labels with form inputs?**  
A: Labels explain each field and improve accessibility because clicking a label focuses its input.

## CSS and responsive design

**Q: What is CSS responsible for?**  
A: CSS controls colors, spacing, typography, cards, forms, and the responsive page layout.

**Q: How does the project adapt to a phone screen?**  
A: Media queries in `assets/css/style.css` change multi-column layouts into fewer columns or a single column at smaller widths.

## JavaScript and validation

**Q: What does the JavaScript validation do?**  
A: It gives quick feedback for password matching and asks for confirmation before destructive actions.

**Q: Is JavaScript validation enough to secure a form?**  
A: No. Anyone can disable JavaScript or send a request directly, so PHP validates the submitted values again.

## PHP and request handling

**Q: What runs PHP code?**  
A: Apache passes the PHP request to the PHP interpreter, which can read form data, use the database, and create the HTML response.

**Q: What is CRUD?**  
A: Create, Read, Update, and Delete. Companies use these operations for internships; administrators manage categories and remove records.

**Q: Why escape text with `htmlspecialchars()`?**  
A: It prevents user-provided text from being interpreted as HTML or script when displayed in a page.

## Authentication and sessions

**Q: How are passwords stored?**  
A: Registration uses PHP `password_hash()` and stores the resulting hash. Login checks it with `password_verify()`.

**Q: What is a PHP session used for?**  
A: It keeps a small server-side record of the logged-in user's identity and role across page requests.

**Q: Why regenerate the session ID after login?**  
A: It reduces the risk of session-fixation attacks by replacing the old session identifier after authentication.

**Q: How does the application enforce roles?**  
A: Each protected page calls `require_role()` before showing or changing data.

## MySQL, relationships, and prepared statements

**Q: What are the four database tables?**  
A: `users`, `categories`, `internships`, and `applications`.

**Q: What is a primary key?**  
A: A column that uniquely identifies each row, such as `users.id`.

**Q: What does a foreign key do?**  
A: It requires a referenced row to exist, for example `internships.company_id` must refer to a user.

**Q: Why is applications a separate table?**  
A: It represents the many-to-many relationship between students and internships and stores extra information such as status and application date.

**Q: How are duplicate applications prevented?**  
A: A unique constraint on `(student_id, internship_id)` rejects a second application for the same listing.

**Q: What is a prepared statement?**  
A: It sends SQL structure separately from parameter values. PDO placeholders make user input data rather than executable SQL, reducing SQL injection risk.

## Front-end and back-end connection

**Q: How does a student submit an application?**  
A: The browser sends a POST form to `student/apply.php`; PHP checks the session and form token, verifies the listing, and inserts the application using PDO.

**Q: Why does the application use both client-side and server-side validation?**  
A: Client-side checks are convenient for users; server-side checks are authoritative because requests can bypass the browser interface.

**Q: How do the modules share the same visual design?**  
A: Each page includes the shared header and footer and links to the same CSS file.

## Testing discussion

**Q: What should be tested after importing the SQL file?**  
A: Log in with each sample role, verify role restrictions, register a new account, apply once as a student, manage a listing as its company, update an application, and use admin category and user tools.

**Q: What should happen if a company tries to edit another company's listing?**  
A: The edit query includes both the listing ID and the logged-in company ID, so the listing is not returned or changed.
