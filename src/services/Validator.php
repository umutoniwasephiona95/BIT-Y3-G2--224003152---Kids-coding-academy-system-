<?php
namespace App\Services;

/** Server-side validation. Pure functions: take an input array, return field-keyed errors. */
final class Validator
{
    public const AGE_GROUPS = ['5-7', '8-10', '11-13', '14-17'];
    public const ROLES      = ['admin', 'instructor'];

    private static function s(array $in, string $k): string
    {
        return isset($in[$k]) && is_string($in[$k]) ? trim($in[$k]) : '';
    }

    private static function len(string $v): int
    {
        return mb_strlen($v, 'UTF-8');
    }

    public static function password(string $pw): ?string
    {
        if (strlen($pw) < 8) return 'Password must be at least 8 characters.';
        if (!preg_match('/[A-Za-z]/', $pw) || !preg_match('/\d/', $pw)) return 'Password must contain a letter and a digit.';
        if (strlen($pw) > 72) return 'Password must be at most 72 characters.';
        return null;
    }

    private static function identity(array $in, array &$e): void
    {
        $u = self::s($in, 'username');
        if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $u)) $e['username'] = 'Username must be 3-30 letters, digits or underscores.';
        $m = self::s($in, 'email');
        if (!filter_var($m, FILTER_VALIDATE_EMAIL) || self::len($m) > 120) $e['email'] = 'Enter a valid email address.';
    }

    public static function login(array $in): array
    {
        $e = [];
        if (self::s($in, 'username') === '') $e['username'] = 'Username or email is required.';
        if (($in['password'] ?? '') === '')  $e['password'] = 'Password is required.';
        return $e;
    }

    public static function register(array $in): array
    {
        $e = [];
        self::identity($in, $e);
        if ($msg = self::password((string) ($in['password'] ?? ''))) $e['password'] = $msg;
        elseif (($in['password'] ?? '') !== ($in['password_confirm'] ?? null)) $e['password_confirm'] = 'Passwords do not match.';
        return $e;
    }

    public static function user(array $in, bool $isNew): array
    {
        $e = [];
        self::identity($in, $e);
        if (!in_array($in['role'] ?? '', self::ROLES, true)) $e['role'] = 'Choose a valid role.';
        $pw = (string) ($in['password'] ?? '');
        if ($isNew || $pw !== '') {
            if ($msg = self::password($pw)) $e['password'] = $msg;
        }
        return $e;
    }

    public static function course(array $in): array
    {
        $e = [];
        $t = self::s($in, 'title');
        if (self::len($t) < 3 || self::len($t) > 120) $e['title'] = 'Title must be 3-120 characters.';
        if (!in_array($in['age_group'] ?? '', self::AGE_GROUPS, true)) $e['age_group'] = 'Choose a valid age group.';
        $d = self::s($in, 'description');
        if (self::len($d) < 10 || self::len($d) > 1000) $e['description'] = 'Description must be 10-1000 characters.';
        if (!ctype_digit((string) ($in['instructor_id'] ?? '')) || (int) $in['instructor_id'] < 1) $e['instructor_id'] = 'Choose an instructor.';
        return $e;
    }

    public static function normalizePhone(string $p): string
    {
        return preg_replace('/[\s\-()]/', '', $p);
    }

    public static function age(string $dob, ?\DateTimeImmutable $today = null): int
    {
        $today ??= new \DateTimeImmutable('today');
        return (int) (new \DateTimeImmutable($dob))->diff($today)->y;
    }

    public static function student(array $in): array
    {
        $e = [];
        $n = self::s($in, 'full_name');
        if (self::len($n) < 2 || self::len($n) > 100 || !preg_match("/^[\p{L}][\p{L}\s'.\-]*$/u", $n)) {
            $e['full_name'] = 'Enter a full name (2-100 letters).';
        }
        $dob = self::s($in, 'dob');
        $dt = \DateTimeImmutable::createFromFormat('!Y-m-d', $dob);
        if (!$dt || $dt->format('Y-m-d') !== $dob) {
            $e['dob'] = 'Enter a valid date of birth.';
        } elseif ($dt > new \DateTimeImmutable('today')) {
            $e['dob'] = 'Date of birth cannot be in the future.';
        } elseif (($a = self::age($dob)) < 4 || $a > 17) {
            $e['dob'] = 'Students must be aged 4 to 17.';
        }
        if (!preg_match('/^\+?\d{9,15}$/', self::normalizePhone(self::s($in, 'parent_phone')))) {
            $e['parent_phone'] = 'Enter a valid phone number (9-15 digits, optional +).';
        }
        return $e;
    }

    public static function progress($v): ?string
    {
        if (!is_scalar($v) || !preg_match('/^\d{1,3}$/', (string) $v) || (int) $v > 100) return 'Progress must be a whole number from 0 to 100.';
        return null;
    }

    public static function enrolment(array $in, bool $isNew): array
    {
        $e = [];
        if ($isNew) {
            foreach (['course_id' => 'Choose a course.', 'student_id' => 'Choose a student.'] as $k => $m) {
                if (!ctype_digit((string) ($in[$k] ?? '')) || (int) $in[$k] < 1) $e[$k] = $m;
            }
        }
        if ($msg = self::progress($in['progress_pct'] ?? 0)) $e['progress_pct'] = $msg;
        return $e;
    }

    /** Does the student's current age fall inside the course age group (e.g. "8-10")? */
    public static function ageFits(string $dob, string $ageGroup, ?\DateTimeImmutable $today = null): bool
    {
        [$min, $max] = array_map('intval', explode('-', $ageGroup));
        $a = self::age($dob, $today);
        return $a >= $min && $a <= $max;
    }
}