<?php
namespace App\Controllers;

use App\Models\User;
use App\Services\Validator;
use App\Support\{Auth, Flash};

/** Admin-only user management (full CRUD on the users entity). */
class UserController extends Controller
{
    public function index(): void
    {
        $this->render('users/index', ['title' => 'Users', 'users' => (new User)->all()]);
    }

    public function form(): void
    {
        $id = $this->id();
        $user = $id ? ((new User)->find($id) ?? $this->notFound()) : ['role' => 'instructor'];
        $this->render('users/form', ['title' => $id ? 'Edit user' : 'New user', 'input' => $user, 'errors' => [], 'id' => $id]);
    }

    public function save(): void
    {
        $this->requireCsrf();
        $id = $this->id('user_id', $_POST);
        $users = new User;
        $existing = $id ? ($users->find($id) ?? $this->notFound()) : null;
        $in = $_POST;
        $errors = Validator::user($in, !$id);
        if (!$errors) $errors = $users->conflicts(trim($in['username']), trim($in['email']), $id);
        // Never leave the system without an admin.
        if (!$errors && $existing && $existing['role'] === 'admin' && $in['role'] !== 'admin' && $users->countAdmins() <= 1) {
            $errors['role'] = 'At least one administrator must remain.';
        }
        if ($errors) {
            unset($in['password']);
            $this->render('users/form', ['title' => $id ? 'Edit user' : 'New user', 'input' => $in, 'errors' => $errors, 'id' => $id], 422);
            return;
        }
        if ($id) {
            $users->update($id, trim($in['username']), trim($in['email']), $in['role'], $in['password'] ?? '');
            Flash::set('success', 'User updated.');
        } else {
            $users->create(trim($in['username']), trim($in['email']), $in['password'], $in['role']);
            Flash::set('success', 'User created.');
        }
        $this->redirect('users');
    }

    public function delete(): void
    {
        $this->requireCsrf();
        $users = new User;
        $user = $users->find($this->id('user_id', $_POST)) ?? $this->notFound();
        if ((int) $user['user_id'] === Auth::id()) {
            Flash::set('error', 'You cannot delete your own account.');
        } elseif ($user['role'] === 'admin' && $users->countAdmins() <= 1) {
            Flash::set('error', 'At least one administrator must remain.');
        } elseif ((int) (current(array_filter($users->all(), fn($u) => (int) $u['user_id'] === (int) $user['user_id']))['course_count'] ?? 0) > 0) {
            Flash::set('error', 'This user still owns courses. Reassign or delete those courses first.');
        } else {
            $users->delete((int) $user['user_id']);
            Flash::set('success', 'User deleted.');
        }
        $this->redirect('users');
    }
}