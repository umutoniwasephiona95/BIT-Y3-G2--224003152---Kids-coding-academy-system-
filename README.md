 Online Kids Coding Academy System

Student: <UMUTONIWASE FIONA> (<224003152>) 
Course: Web Programming, BIT Year 3, Group 2

Kids enrol in coding courses and instructors track their progress.
Built with **vanilla PHP 8 (MVC), MySQL (PDO + prepared statements), HTML5, CSS3 and JavaScript (Fetch)**. No frameworks.

 1. What the system does
- **Users:** staff register and log in (passwords hashed). Roles: `admin` and `instructor`. Admins manage users.
- **Courses:** create, view, edit and delete. An instructor can change only their own courses. Admins can change all.
- **Course content:** every course has an 8-lesson plan. Each lesson page has notes, example code, practice tasks, a quick-check question and a link to read more.
  
 **Students:** create, view, edit and delete (delete is admin-only). Children are records managed by staff. They do not log in, and the table stores a parent phone number.
 **Enrolments:** any staff member can enrol a student in any course. The system blocks duplicates and checks the child's age against the course age group. Only the course's instructor or an admin can update progress or remove an enrolment. Others see "View only".
- **Progress tracking:** a 0–100% slider per enrolment. The course and student pages show "Now studying: Lesson N of 8".
- **Async (Fetch / JSON API):** live search on courses, students and enrolments, and the progress slider saves without reloading the page.

## 2. Requirements
- XAMPP (or any stack) with **PHP 8.1+**, **Apache** and **MySQL/MariaDB**
- A browser

## 3. Setup (XAMPP)
1. Copy the project folder to `C:\xampp\htdocs\KidsCodingAcademy\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin` → **Import** → choose `database/schema.sql` → Go. Then import `database/seed.sql`.
4. Open `http://localhost/KidsCodingAcademy/public/`

### Database credentials
| Setting | Value |
|---|---|
| Host | `127.0.0.1` |
| Database | `kids_academy` |
| User | `root` |
| Password | *(empty, XAMPP default)* |

If your MySQL password is different, copy `src/config/config.local.example.php` to `src/config/config.local.php` and edit the values.

### Demo logins
| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `Admin@123` |
| Instructor | `uwase` | `Password123` |
| Instructor | `habimana` | `Password123` |

## 4. Database design (3NF)
```
users(user_id PK, username UNIQUE, email UNIQUE, password_hash, role, created_at)
courses(course_id PK, title, age_group, description, instructor_id FK -> users)
students(student_id PK, full_name, dob, parent_phone)
enrolments(enrolment_id PK, course_id FK -> courses, student_id FK -> students,
           enrolled_at, progress_pct, UNIQUE(course_id, student_id))
```
- One user (instructor) has many courses. Courses and students are many-to-many through `enrolments`.
- Deleting a course or student also deletes its enrolments (`ON DELETE CASCADE`).
- A user who still owns courses cannot be deleted (`ON DELETE RESTRICT`).
- Lesson plans are stored in PHP files (`src/Support/Curriculum.php` and `Materials.php`), so the database keeps exactly the 4 required entities.

## 5. Project structure
```
public/            index.php (front controller + routes), css/style.css, js/app.js   <- web root
src/Controllers/   receive requests and choose the response
src/Models/        PDO prepared-statement queries only
src/Services/      Validator.php (server-side validation rules)
src/Support/       Auth, Csrf, Flash, View, Database, Config, Logger, Curriculum, Materials
src/Views/         HTML templates (all output escaped with e() = htmlspecialchars)
database/          schema.sql, seed.sql
storage/logs/      private error log
docs/              TEST_PLAN.md
```

## 6. Routes (`index.php?route=...`)
| Route | Method | Who | Purpose |
|---|---|---|---|
| `login`, `login-post` | GET, POST | guest | Log in |
| `register`, `register-post` | GET, POST | guest | Create an instructor account |
| `logout` | POST | user | Log out |
| `dashboard` | GET | user | Totals and recent enrolments |
| `courses`, `course-show` | GET | user | List and view courses |
| `lesson` | GET | user | One lesson's notes (`course_id`, `n`) |
| `course-form`, `course-save`, `course-delete` | GET / POST | course owner or admin | Create, edit, delete a course |
| `students`, `student-show`, `student-form` | GET | user | List, view and open the student form |
| `student-save` | POST | user | Create or update a student |
| `student-delete` | POST | admin | Delete a student |
| `enrolments`, `enrolment-form` | GET | user | List enrolments and open the form |
| `enrolment-save` | POST | user (new), course owner or admin (progress) | Enrol or update progress |
| `enrolment-delete` | POST | course owner or admin | Remove an enrolment |
| `users`, `user-form`, `user-save`, `user-delete` | GET / POST | admin | Manage users |
| `api-courses`, `api-students`, `api-enrolments` | GET `&q=` | user | JSON live search → `{"data":[...],"meta":{"count":n}}` |
| `api-progress` | POST (JSON + `X-CSRF-Token`) | course owner or admin | `{"enrolment_id":1,"progress_pct":70}` |

Error codes: 400 invalid input, 401 not logged in, 403 forbidden or bad CSRF, 404 not found, 405 wrong method, 500 generic error (details go to `storage/logs/app.log`).

## 7. Security measures
| Threat | Defence |
|---|---|
| SQL injection | Every query uses PDO prepared statements |
| XSS | All output goes through `e()` (`htmlspecialchars`); the JavaScript builds rows with `textContent` |
| CSRF | A token is stored in the session and checked on every POST, including Fetch (`X-CSRF-Token` header) |
| Weak passwords | `password_hash()` and `password_verify()`, minimum 8 characters with a letter and a digit |
| Session attacks | `session_regenerate_id()` on login, HttpOnly + SameSite cookies, 30-minute idle timeout |
| Unauthorised access | Role and ownership checks on the server, not only hidden buttons |
| Bad input | Server-side validation for every form and for the API |
| Information leaks | Errors show a generic message with a reference number; details are logged privately |
| Clickjacking / injection | `X-Frame-Options`, `Content-Security-Policy` headers |



## 8. Known limitations
- Children do not have their own logins; staff enrol them.
- No password reset and no login rate limiting.
- Lists show at most 200 rows (no pagination).
- Progress is entered by the instructor as a percentage.

## 10. Demo (2–3 minutes)
Log in as an instructor → open a course and a lesson → add a student → enrol the student (show the age check) → use live search → move the progress slider → show a blocked action (View only or a 403) → show `schema.sql` and the test plan.

## 8. Testing and evidence
The full test plan with 10 cases (happy and failure paths) 

## HAPPY PATH : "Register new student" 
<img width="1840" height="876" alt="Adds new student" src="https://github.com/user-attachments/assets/d60be85d-981a-44b7-b363-72542c7079a2" />
## HAPPY PATH : "Login sucessfull"
<img width="1541" height="878" alt="Admin login" src="https://github.com/user-attachments/assets/fa39a9de-2cce-4493-aad9-1aad59ba0d2e" />

## HAPPY PATH : "Creating new account"
<img width="1874" height="883" alt="Creating account" src="https://github.com/user-attachments/assets/25966017-ee88-4097-8491-b202e1861d18" />

## HAPPY PATH : "creating a new course sucessfull"
<img width="1871" height="882" alt="Creating new course" src="https://github.com/user-attachments/assets/c2a2423d-b7b0-4a60-9370-ccb4b73a284f" />

## HAPPY PATH :"Creating new user"
<img width="1868" height="880" alt="creating new user" src="https://github.com/user-attachments/assets/7bcc5184-ed1c-4efd-9803-7003d60ebb53" />
## HAPPY PATH: "Enroll new student successful"
<img width="1855" height="880" alt="Enroll new student successful" src="https://github.com/user-attachments/assets/68752761-5de1-4931-883b-bf94d1dbc6ba" />
## FAILURE PATH: "student already enrolled"
<img width="1864" height="887" alt="student already enrolled" src="https://github.com/user-attachments/assets/3abfab14-62e5-4034-af5b-91d29051ddb4" />
## FAILURE PATH: "Invalid age Checking the condition"  
<img width="1867" height="888" alt="Invalid age" src="https://github.com/user-attachments/assets/1692112b-78de-4a15-9edf-905661bc775e" />
## HAPPY PATH : "Admin allowed to edit and deleting courses "
<img width="825" height="430" alt="Admin allowed to deleting courses" src="https://github.com/user-attachments/assets/38fc379d-1a18-4e00-9bc2-8b673a8aab39" />

##  HAPPY PATH :"Admin can update progress for students"
<img width="651" height="399" alt="Screenshot 2026-12-09 191234" src="https://github.com/user-attachments/assets/ff36ec71-9da4-40f0-8084-79eee0201f30" />

 



