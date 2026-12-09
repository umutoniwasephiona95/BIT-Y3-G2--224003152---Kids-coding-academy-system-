# Test Plan: Online Kids Coding Academy

**Tester:** <fiona> · **Date:** <30> · **Browser:** <Chrome 130> · **Server:** XAMPP, PHP 8.x

Sample logins: `admin / Admin@123`, `uwase / Password123`, `habimana / Password123`.
`uwase` owns Scratch Adventures and Python for Kids. `habimana` owns Web Wizards, Robotics and Game Dev.

Fill in the **Result** column with Pass or Fail, and save the screenshot named in the last column.

## A. Authentication and access

| ID | Type | Steps | Expected result | Result | Screenshot |
|---|---|---|---|---|---|
| T01 | Happy | Open the login page. Log in as `admin` / `Admin@123`. | Dashboard opens with "Hello, admin!" and the totals. The menu shows **Users**. | | T01.png |
| T02 | Failure | Log in as `admin` with a wrong password. | Stays on the login page. Message "Invalid username or password." No account details are revealed. | | T02.png |
| T03 | Happy | Click **Register**. Create `testteacher` with email `t@test.rw` and password `Passw0rd1`. Then log in with it. | Redirected to login with "Account created". Login works and the menu has no **Users** link. | | T03.png |
| T04 | Failure | Register again with the username `testteacher` (or leave email empty, or use password `abc`). | Red messages under the fields, for example "That username is already taken." No account is created. | | T04.png |
| T05 | Security | In phpMyAdmin open `kids_academy` → `users`. Look at the `password_hash` column. | Every password is a long hash starting with `$2y$`, never plain text. | | T05.png |
| T06 | Failure | Log out. In the address bar type `.../public/index.php?route=courses`. | Redirected to the login page with "Please log in to continue." | | T06.png |

## B. Courses and lessons

| ID | Type | Steps | Expected result | Result | Screenshot |
|---|---|---|---|---|---|
| T07 | Happy | Log in as `uwase`. Courses → **+ New course**. Title `Test Course`, age group `8-10`, description of 10+ characters. Save. | "Course created." The course page opens and lists you as instructor. | | T07.png |
| T08 | Failure | Courses → **+ New course**. Enter a 2-letter title and leave the description empty. Save. | Form stays open with messages "Title must be 3-120 characters." and "Description must be..." No course is created. | | T08.png |
| T09 | Happy | Open **Game Dev with JavaScript** → open lesson 5 → **Open lesson notes**. | Lesson page shows Notes, Example code, Try it yourself, Quick check and Previous / Next buttons. | | T09.png |
| T10 | Failure | Still logged in as `uwase`, open `.../index.php?route=course-form&id=3` (a course owned by `habimana`). | 403 page: "You do not have permission to do that." | | T10.png |
| T11 | Happy | Edit `Test Course` (change the title) and save. Then **Delete** it and confirm. | "Course updated." and later "Course deleted." The course is gone from the list. | | T11.png |

## C. Students and enrolments

| ID | Type | Steps | Expected result | Result | Screenshot |
|---|---|---|---|---|---|
| T12 | Happy | Students → **+ New student**. Name `Test Kid`, date of birth `2016-03-03`, phone `+250788999000`. Save. | "Student registered." The student page opens. | | T12.png |
| T13 | Failure | Students → **+ New student**. Use a future date of birth and the phone `abc`. Save. | Errors "Date of birth cannot be in the future." and "Enter a valid phone number...". Nothing is saved. | | T13.png |
| T14 | Happy | Enrolments → **+ Enrol student**. Course `Python for Kids`, student `Test Kid`. Save. | "Student enrolled." `Test Kid` appears in the Enrolments list at 0%. | | T14.png |
| T15 | Failure | Repeat T14 with the same course and student. | Message "This student is already enrolled in that course." | | T15.png |
| T16 | Failure | Enrolments → **+ Enrol student**. Course `Python for Kids`, student `Aline Uwimana` (age 7). | Message "Student age (7) is outside the course age group 8-10." | | T16.png |
| T17 | Failure | Log in as `habimana`. Open Enrolments and find `Test Kid` in Python for Kids. | Row shows **View only**. The slider is greyed out and there are no Edit or Remove buttons. | | T17.png |
| T18 | Failure | Log in as `uwase`. Open Students. | No **Delete** button next to students (only admins have it). | | T18.png |
| T19 | Happy | Log in as `admin`. Students → **Delete** `Test Kid` and confirm. | "Student deleted." The student's enrolments disappear too. | | T19.png |

## D. Async features (Fetch / JSON)

| ID | Type | Steps | Expected result | Result | Screenshot |
|---|---|---|---|---|---|
| T20 | Happy | Courses page: type `python` in the search box slowly. | Table updates after a short pause **without reloading the page**, and "1 result" shows under the box. | | T20.png |
| T21 | Happy | Log in as `uwase`. Enrolments page: drag the slider on one of your enrolments, then press F5. | "Progress saved." appears. After reload the new value is still there. | | T21.png |
| T22 | Failure | Log out, then open `.../index.php?route=api-courses&q=python`. | JSON text `{"message":"Please log in."}` (status 401), not a page. | | T22.png |
| T23 | Happy | Log in, then open `.../index.php?route=api-courses&q=python`. | JSON like `{"data":[{...}],"meta":{"count":1}}`. | | T23.png |

## E. Security

| ID | Type | Steps | Expected result | Result | Screenshot |
|---|---|---|---|---|---|
| T24 | Security (SQL injection) | Students page: search for `' OR 1=1 --`. | "No students found." No error and no extra rows. | | T24.png |
| T25 | Security (XSS) | Create a course titled `<b>Bold</b> test` (or `<script>alert(1)</script>`). View it in the list. | The characters are shown as text. Nothing becomes bold and no alert appears. | | T25.png |
| T26 | Security (CSRF) | Open any form (for example New student). Press F12 → Elements, find `<input name="csrf">` and change its value to `abc`. Fill the form and Save. | Page "Request rejected" (403). Nothing is saved. | | T26.png |
| T27 | Access | Log in as `uwase`. Open `.../index.php?route=users`. | 403 "Administrators only." | | T27.png |

## F. Interface

| ID | Type | Steps | Expected result | Result | Screenshot |
|---|---|---|---|---|---|
| T28 | Validation (browser) | Open **New student**. Click Save with all fields empty. | Red messages appear under each field immediately, and nothing is sent to the server. | | T28.png |
| T29 | Responsive | Press F12 → device toolbar → width 375 px. Open the Courses page. | A **Menu** button replaces the menu links. The table scrolls sideways and nothing is cut off. | | T29.png |

## Summary

| Total | Passed | Failed |
|---|---|---|
| 29 | | |

For any failed test, write what happened and how you fixed it:

- T__: ______________________________