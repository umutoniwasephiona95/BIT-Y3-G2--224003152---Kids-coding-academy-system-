-- Demo data. Logins: admin / Admin@123   |   uwase, habimana / Password123
USE kids_academy;

INSERT INTO users (user_id, username, email, password_hash, role) VALUES
(1, 'admin',    'admin@kidsacademy.test',    '$2y$10$Hke1vjxO2/t1ap8OqMXng.qEb9IAHXeA9hxOK7L/yHaqUp.Ha8otu', 'admin'),
(2, 'uwase',    'uwase@kidsacademy.test',    '$2y$10$JtYqiGIcUcqH7G/nmNudwuXKCAsyVNBJWgw4GeXgT0NfTs12PK.eu', 'instructor'),
(3, 'habimana', 'habimana@kidsacademy.test', '$2y$10$JtYqiGIcUcqH7G/nmNudwuXKCAsyVNBJWgw4GeXgT0NfTs12PK.eu', 'instructor');

INSERT INTO courses (course_id, title, age_group, description, instructor_id) VALUES
(1, 'Scratch Adventures', '5-7', 'Drag-and-drop blocks to build animations and tiny games. A gentle first step into coding.', 2),
(2, 'Python for Kids', '8-10', 'Learn variables, loops and functions by making quiz games and drawing with turtle graphics.', 2),
(3, 'Web Wizards - HTML and CSS', '11-13', 'Build and style a personal web page from scratch and publish it for family to see.', 3),
(4, 'Robotics with micro:bit', '11-13', 'Program the micro:bit to sense light and motion and control simple robots.', 3),
(5, 'Game Dev with JavaScript', '14-17', 'Create a playable browser game using the canvas, events and simple physics.', 3);

INSERT INTO students (student_id, full_name, dob, parent_phone) VALUES
(1, 'Aline Uwimana',     '2019-05-14', '+250788100001'),
(2, 'Eric Niyonzima',    '2018-09-02', '+250788100002'),
(3, 'Grace Mukamana',    '2016-01-20', '+250788100003'),
(4, 'David Mugisha',     '2015-07-11', '+250788100004'),
(5, 'Sandrine Ishimwe',  '2013-03-30', '+250788100005'),
(6, 'Kevin Habineza',    '2012-11-05', '+250788100006'),
(7, 'Olivia Umutoni',    '2010-08-18', '+250788100007'),
(8, 'Patrick Nshuti',    '2017-12-01', '+250788100008');

INSERT INTO enrolments (course_id, student_id, progress_pct) VALUES
(1, 1, 80),
(2, 2, 60), (2, 3, 90), (2, 8, 30),
(3, 4, 45), (3, 5, 70),
(4, 5, 20), (4, 4, 10),
(5, 6, 55), (5, 7, 95);