<?php
declare(strict_types=1);

// ---- Bootstrap: PSR-4 style autoloader (App\Foo\Bar -> src/Foo/Bar.php), no Composer needed ----
define('ROOT', dirname(__DIR__));
spl_autoload_register(function (string $class): void {
    if (strncmp($class, 'App\\', 4) === 0) {
        $file = ROOT . '/src/' . str_replace('\\', '/', substr($class, 4)) . '.php';
        if (is_file($file)) require $file;
    }
});
require ROOT . '/src/Support/helpers.php';

use App\Controllers\{ApiController, AuthController, CourseController, DashboardController, EnrolmentController, StudentController, UserController};
use App\Support\{Auth, Logger, View};

ini_set('display_errors', '0');                 // never leak errors to the browser
error_reporting(E_ALL);
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; style-src 'self'; script-src 'self'; frame-ancestors 'none'");

// route => [controller, method, http method, access (guest|auth|admin), isApi]
$routes = [
    'login'          => [AuthController::class, 'loginForm', 'GET', 'guest'],
    'login-post'     => [AuthController::class, 'login', 'POST', 'guest'],
    'register'       => [AuthController::class, 'registerForm', 'GET', 'guest'],
    'register-post'  => [AuthController::class, 'register', 'POST', 'guest'],
    'logout'         => [AuthController::class, 'logout', 'POST', 'auth'],
    'dashboard'      => [DashboardController::class, 'index', 'GET', 'auth'],

    'courses'        => [CourseController::class, 'index', 'GET', 'auth'],
    'course-show'    => [CourseController::class, 'show', 'GET', 'auth'],
    'lesson'         => [CourseController::class, 'lesson', 'GET', 'auth'],
    'course-form'    => [CourseController::class, 'form', 'GET', 'auth'],
    'course-save'    => [CourseController::class, 'save', 'POST', 'auth'],
    'course-delete'  => [CourseController::class, 'delete', 'POST', 'auth'],

    'students'       => [StudentController::class, 'index', 'GET', 'auth'],
    'student-show'   => [StudentController::class, 'show', 'GET', 'auth'],
    'student-form'   => [StudentController::class, 'form', 'GET', 'auth'],
    'student-save'   => [StudentController::class, 'save', 'POST', 'auth'],
    'student-delete' => [StudentController::class, 'delete', 'POST', 'admin'],

    'enrolments'       => [EnrolmentController::class, 'index', 'GET', 'auth'],
    'enrolment-form'   => [EnrolmentController::class, 'form', 'GET', 'auth'],
    'enrolment-save'   => [EnrolmentController::class, 'save', 'POST', 'auth'],
    'enrolment-delete' => [EnrolmentController::class, 'delete', 'POST', 'auth'],

    'users'          => [UserController::class, 'index', 'GET', 'admin'],
    'user-form'      => [UserController::class, 'form', 'GET', 'admin'],
    'user-save'      => [UserController::class, 'save', 'POST', 'admin'],
    'user-delete'    => [UserController::class, 'delete', 'POST', 'admin'],

    'api-courses'    => [ApiController::class, 'courses', 'GET', 'auth', true],
    'api-students'   => [ApiController::class, 'students', 'GET', 'auth', true],
    'api-enrolments' => [ApiController::class, 'enrolments', 'GET', 'auth', true],
    'api-progress'   => [ApiController::class, 'progress', 'POST', 'auth', true],
];

$route = is_string($_GET['route'] ?? null) ? $_GET['route'] : '';
$isApi = isset($routes[$route][4]);

function fail_json(string $message, int $status): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['message' => $message]);
    exit;
}

try {
    Auth::start();

    if ($route === '') {
        header('Location: ' . url(Auth::check() ? 'dashboard' : 'login'));
        exit;
    }
    if (!isset($routes[$route])) {
        $isApi = str_starts_with($route, 'api-');
        if ($isApi) fail_json('Not found.', 404);
        View::render('errors/error', ['title' => 'Not found', 'code' => 404, 'message' => 'That page does not exist.'], 404);
        exit;
    }

    [$class, $method, $verb, $access] = $routes[$route];

    if ($_SERVER['REQUEST_METHOD'] !== $verb) {
        if ($isApi) fail_json('Method not allowed.', 405);
        http_response_code(405);
        header('Allow: ' . $verb);
        View::render('errors/error', ['title' => 'Method not allowed', 'code' => 405, 'message' => 'That action must be submitted from its form.'], 405);
        exit;
    }
    if ($access === 'guest' && Auth::check()) {
        header('Location: ' . url('dashboard'));
        exit;
    }
    if ($access !== 'guest' && !Auth::check()) {
        if ($isApi) fail_json('Please log in.', 401);
        \App\Support\Flash::set('warning', 'Please log in to continue.');
        header('Location: ' . url('login'));
        exit;
    }
    if ($access === 'admin' && !Auth::isAdmin()) {
        if ($isApi) fail_json('Not allowed.', 403);
        View::render('errors/error', ['title' => 'Forbidden', 'code' => 403, 'message' => 'Administrators only.'], 403);
        exit;
    }

    (new $class)->$method();
} catch (Throwable $e) {
    $ref = Logger::error($e, $route);
    if (headers_sent() === false) {
        if ($isApi) fail_json("Something went wrong on our side. Reference $ref.", 500);
        if (ob_get_level()) ob_end_clean();
        try {
            View::render('errors/error', ['title' => 'Server error', 'code' => 500, 'message' => "Something went wrong on our side. Reference: $ref."], 500);
        } catch (Throwable) {
            echo 'Server error.';
        }
    }
}