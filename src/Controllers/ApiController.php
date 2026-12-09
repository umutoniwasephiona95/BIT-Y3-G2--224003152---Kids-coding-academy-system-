<?php
namespace App\Controllers;

use App\Models\{Course, Enrolment, Student};
use App\Services\Validator;
use App\Support\{Auth, Csrf};

/** JSON endpoints used by public/js/app.js (Fetch). Shape: {data, meta} or {message}. */
class ApiController extends Controller
{
    private function q(): string
    {
        return mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 100);
    }

    public function courses(): void
    {
        $rows = (new Course)->search($this->q());
        foreach ($rows as &$r) {
            $r['can_edit'] = Auth::isAdmin() || (int) $r['instructor_id'] === Auth::id();
            unset($r['description']);
        }
        $this->json(['data' => $rows, 'meta' => ['count' => count($rows)]]);
    }

    public function students(): void
    {
        $rows = (new Student)->search($this->q());
        foreach ($rows as &$r) $r['can_delete'] = Auth::isAdmin();
        $this->json(['data' => $rows, 'meta' => ['count' => count($rows)]]);
    }

    public function enrolments(): void
    {
        $rows = (new Enrolment)->search($this->q());
        foreach ($rows as &$r) $r['can_manage'] = Auth::isAdmin() || (int) $r['instructor_id'] === Auth::id();
        $this->json(['data' => $rows, 'meta' => ['count' => count($rows)]]);
    }

    /** POST JSON {enrolment_id, progress_pct} with X-CSRF-Token header. */
    public function progress(): void
    {
        if (!Csrf::verify()) $this->json(['message' => 'Invalid or missing security token.'], 403);
        $body = json_decode((string) file_get_contents('php://input'), true);
        if (!is_array($body)) $this->json(['message' => 'Request body must be valid JSON.'], 400);

        $id = $body['enrolment_id'] ?? null;
        if (!is_int($id) && !(is_string($id) && ctype_digit($id))) $this->json(['message' => 'enrolment_id is required.'], 400);
        if ($msg = Validator::progress($body['progress_pct'] ?? null)) $this->json(['message' => $msg], 400);

        $enrolments = new Enrolment;
        $e = $enrolments->find((int) $id);
        if (!$e) $this->json(['message' => 'Enrolment not found.'], 404);
        if (!Auth::isAdmin() && (int) $e['instructor_id'] !== Auth::id()) $this->json(['message' => 'Not allowed.'], 403);

        $enrolments->updateProgress((int) $id, (int) $body['progress_pct']);
        $this->json(['data' => ['enrolment_id' => (int) $id, 'progress_pct' => (int) $body['progress_pct']]]);
    }
}