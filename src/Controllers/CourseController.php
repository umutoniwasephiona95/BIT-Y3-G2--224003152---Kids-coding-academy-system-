<?php
namespace App\Controllers;

use App\Models\{Course, Enrolment, User};
use App\Services\Validator;
use App\Support\{Auth, Flash};

class CourseController extends Controller
{
    private function canEdit(array $course): bool
    {
        return Auth::isAdmin() || (int) $course['instructor_id'] === Auth::id();
    }

    public function index(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $courses = (new Course)->search($q);
        foreach ($courses as &$c) $c['can_edit'] = $this->canEdit($c);
        $this->render('courses/index', ['title' => 'Courses', 'courses' => $courses, 'q' => $q]);
    }

    public function show(): void
    {
        $course = (new Course)->find($this->id()) ?? $this->notFound();
        $this->render('courses/show', [
            'title' => $course['title'], 'course' => $course, 'canEdit' => $this->canEdit($course),
            'enrolments' => (new Enrolment)->forCourse((int) $course['course_id']),
        ]);
    }

    public function lesson(): void
    {
        $course = (new Course)->find($this->id('course_id')) ?? $this->notFound();
        $plan = \App\Support\Curriculum::for($course);
        $n = $this->id('n');
        if ($n < 1 || $n > count($plan['lessons'])) $this->notFound();
        $this->render('courses/lesson', [
            'title' => $plan['lessons'][$n - 1][0], 'course' => $course, 'plan' => $plan, 'n' => $n,
            'material' => \App\Support\Materials::get($plan['key'], $n - 1),
        ]);
    }

    public function form(): void
    {
        $id = $this->id();
        $course = null;
        if ($id) {
            $course = (new Course)->find($id) ?? $this->notFound();
            if (!$this->canEdit($course)) $this->forbidden();
        }
        $this->renderForm($course ?? ['instructor_id' => Auth::id()], [], $id);
    }

    private function renderForm(array $input, array $errors, int $id, int $status = 200): void
    {
        $this->render('courses/form', [
            'title' => $id ? 'Edit course' : 'New course', 'input' => $input, 'errors' => $errors,
            'id' => $id, 'instructors' => Auth::isAdmin() ? (new User)->instructors() : [],
        ], $status);
    }

    public function save(): void
    {
        $this->requireCsrf();
        $id = $this->id('course_id', $_POST);
        $courses = new Course;
        if ($id) {
            $existing = $courses->find($id) ?? $this->notFound();
            if (!$this->canEdit($existing)) $this->forbidden();
        }
        $in = $_POST;
        // Instructors may only own their courses; only admins pick another instructor.
        if (!Auth::isAdmin()) $in['instructor_id'] = (string) Auth::id();
        $errors = Validator::course($in);
        if (!$errors && !(new User)->find((int) $in['instructor_id'])) $errors['instructor_id'] = 'Selected instructor does not exist.';
        if ($errors) {
            $this->renderForm($in, $errors, $id, 422);
            return;
        }
        if ($id) {
            $courses->update($id, $in);
            Flash::set('success', 'Course updated.');
        } else {
            $id = $courses->create($in);
            Flash::set('success', 'Course created.');
        }
        $this->redirect('course-show', ['id' => $id]);
    }

    public function delete(): void
    {
        $this->requireCsrf();
        $courses = new Course;
        $course = $courses->find($this->id('course_id', $_POST)) ?? $this->notFound();
        if (!$this->canEdit($course)) $this->forbidden();
        $courses->delete((int) $course['course_id']);   // enrolments cascade
        Flash::set('success', 'Course deleted.');
        $this->redirect('courses');
    }
}