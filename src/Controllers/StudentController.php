<?php
namespace App\Controllers;

use App\Models\{Enrolment, Student};
use App\Services\Validator;
use App\Support\{Auth, Flash};

class StudentController extends Controller
{
    public function index(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $this->render('students/index', ['title' => 'Students', 'students' => (new Student)->search($q), 'q' => $q, 'isAdmin' => Auth::isAdmin()]);
    }

    public function show(): void
    {
        $student = (new Student)->find($this->id()) ?? $this->notFound();
        $this->render('students/show', [
            'title' => $student['full_name'], 'student' => $student, 'isAdmin' => Auth::isAdmin(),
            'age' => Validator::age($student['dob']),
            'enrolments' => (new Enrolment)->forStudent((int) $student['student_id']),
        ]);
    }

    public function form(): void
    {
        $id = $this->id();
        $student = $id ? ((new Student)->find($id) ?? $this->notFound()) : [];
        $this->render('students/form', ['title' => $id ? 'Edit student' : 'New student', 'input' => $student, 'errors' => [], 'id' => $id]);
    }

    public function save(): void
    {
        $this->requireCsrf();
        $id = $this->id('student_id', $_POST);
        $students = new Student;
        if ($id) $students->find($id) ?? $this->notFound();
        $in = $_POST;
        $errors = Validator::student($in);
        if ($errors) {
            $this->render('students/form', ['title' => $id ? 'Edit student' : 'New student', 'input' => $in, 'errors' => $errors, 'id' => $id], 422);
            return;
        }
        $data = ['full_name' => $in['full_name'], 'dob' => trim($in['dob']), 'parent_phone' => Validator::normalizePhone(trim($in['parent_phone']))];
        if ($id) {
            $students->update($id, $data);
            Flash::set('success', 'Student updated.');
        } else {
            $id = $students->create($data);
            Flash::set('success', 'Student registered.');
        }
        $this->redirect('student-show', ['id' => $id]);
    }

    public function delete(): void
    {
        $this->requireCsrf();
        $this->requireAdmin();
        $students = new Student;
        $student = $students->find($this->id('student_id', $_POST)) ?? $this->notFound();
        $students->delete((int) $student['student_id']);
        Flash::set('success', 'Student deleted.');
        $this->redirect('students');
    }
}