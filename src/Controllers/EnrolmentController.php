<?php
namespace App\Controllers;

use App\Models\{Course, Enrolment, Student};
use App\Services\Validator;
use App\Support\{Auth, Flash};

class EnrolmentController extends Controller
{
    private function canManage(array $enrolment): bool
    {
        return Auth::isAdmin() || (int) $enrolment['instructor_id'] === Auth::id();
    }

    public function index(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $rows = (new Enrolment)->search($q);            // everyone sees every enrolment
        foreach ($rows as &$r) $r['can_manage'] = $this->canManage($r);   // only the owner or an admin can change it
        $this->render('enrolments/index', ['title' => 'Enrolments', 'enrolments' => $rows, 'q' => $q]);
    }

    private function formData(array $input, array $errors, int $id): array
    {
        return [
            'title' => $id ? 'Update progress' : 'New enrolment', 'input' => $input, 'errors' => $errors, 'id' => $id,
            'courses' => (new Course)->manageable(Auth::id(), Auth::isAdmin()), 'students' => (new Student)->all(),
            'enrolment' => $id ? (new Enrolment)->find($id) : null,
        ];
    }

    public function form(): void
    {
        $id = $this->id();
        if ($id) {
            $e = (new Enrolment)->find($id) ?? $this->notFound();
            if (!$this->canManage($e)) $this->forbidden();
            $this->render('enrolments/form', $this->formData($e, [], $id));
            return;
        }
        $this->render('enrolments/form', $this->formData(['course_id' => $_GET['course_id'] ?? '', 'student_id' => $_GET['student_id'] ?? '', 'progress_pct' => 0], [], 0));
    }

    public function save(): void
    {
        $this->requireCsrf();
        $id = $this->id('enrolment_id', $_POST);
        $enrolments = new Enrolment;
        $in = $_POST;

        if ($id) {                                  // update progress only
            $existing = $enrolments->find($id) ?? $this->notFound();
            if (!$this->canManage($existing)) $this->forbidden();
            $errors = Validator::enrolment($in, false);
            if ($errors) {
                $this->render('enrolments/form', $this->formData($in + $existing, $errors, $id), 422);
                return;
            }
            $enrolments->updateProgress($id, (int) $in['progress_pct']);
            Flash::set('success', 'Progress updated.');
            $this->redirect('enrolments');
        }

        $in['progress_pct'] = $in['progress_pct'] ?? 0;
        $errors = Validator::enrolment($in, true);
        if (!$errors) {
            $course = (new Course)->find((int) $in['course_id']);
            $student = (new Student)->find((int) $in['student_id']);
            if (!$course) $errors['course_id'] = 'That course does not exist.';
            if (!$student) $errors['student_id'] = 'That student does not exist.';
            if (!$errors && $enrolments->exists((int) $course['course_id'], (int) $student['student_id'])) {
                $errors['student_id'] = 'This student is already enrolled in that course.';
            }
            if (!$errors && !Validator::ageFits($student['dob'], $course['age_group'])) {
                $errors['student_id'] = 'Student age (' . Validator::age($student['dob']) . ') is outside the course age group ' . $course['age_group'] . '.';
            }
        }
        if ($errors) {
            $this->render('enrolments/form', $this->formData($in, $errors, 0), 422);
            return;
        }
        $enrolments->create((int) $in['course_id'], (int) $in['student_id'], (int) $in['progress_pct']);
        Flash::set('success', 'Student enrolled.');
        $this->redirect('enrolments');
    }

    public function delete(): void
    {
        $this->requireCsrf();
        $enrolments = new Enrolment;
        $e = $enrolments->find($this->id('enrolment_id', $_POST)) ?? $this->notFound();
        if (!$this->canManage($e)) $this->forbidden();
        $enrolments->delete((int) $e['enrolment_id']);
        Flash::set('success', 'Enrolment removed.');
        $this->redirect('enrolments');
    }
}