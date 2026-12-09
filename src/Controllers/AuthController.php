<?php
namespace App\Controllers;

use App\Models\User;
use App\Services\Validator;
use App\Support\{Auth, Flash};

class AuthController extends Controller
{
    public function loginForm(): void
    {
        $this->render('auth/login', ['title' => 'Log in', 'input' => [], 'errors' => []]);
    }

    public function login(): void
    {
        $this->requireCsrf();
        $in = $_POST;
        $errors = Validator::login($in);
        if (!$errors) {
            $user = (new User)->findForLogin(trim($in['username']));
            // One generic message for unknown user and wrong password (no account enumeration).
            if (!$user || !password_verify((string) $in['password'], $user['password_hash'])) {
                $errors['form'] = 'Invalid username or password.';
            } else {
                Auth::login($user);
                Flash::set('success', 'Welcome back, ' . $user['username'] . '!');
                $this->redirect('dashboard');
            }
        }
        $this->render('auth/login', ['title' => 'Log in', 'input' => ['username' => $in['username'] ?? ''], 'errors' => $errors], 422);
    }

    public function registerForm(): void
    {
        $this->render('auth/register', ['title' => 'Register', 'input' => [], 'errors' => []]);
    }

    public function register(): void
    {
        $this->requireCsrf();
        $in = $_POST;
        $errors = Validator::register($in);
        $users = new User;
        if (!$errors) {
            $errors = $users->conflicts(trim($in['username']), trim($in['email']));
        }
        if ($errors) {
            unset($in['password'], $in['password_confirm']);
            $this->render('auth/register', ['title' => 'Register', 'input' => $in, 'errors' => $errors], 422);
            return;
        }
        // Public sign-up always creates an instructor; admins are created by an admin.
        $users->create(trim($in['username']), trim($in['email']), $in['password'], 'instructor');
        Flash::set('success', 'Account created. Please log in.');
        $this->redirect('login');
    }

    public function logout(): void
    {
        $this->requireCsrf();
        Auth::logout();
        Auth::start();
        Flash::set('success', 'You have been logged out.');
        $this->redirect('login');
    }
}