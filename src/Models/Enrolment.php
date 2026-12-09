<?php
namespace App\Models;

class Enrolment extends BaseModel
{
    private const BASE = 'SELECT e.enrolment_id, e.course_id, e.student_id, e.enrolled_at, e.progress_pct,
                c.title AS course_title, c.age_group, c.instructor_id, s.full_name AS student_name, s.dob
         FROM enrolments e
         JOIN courses c ON c.course_id = e.course_id
         JOIN students s ON s.student_id = e.student_id';

    /** $instructorId > 0 limits results to that instructor's courses. */
    public function search(string $q = '', int $instructorId = 0, int $limit = 200): array
    {
        $where = [];
        $p = [];
        if ($instructorId > 0) {
            $where[] = 'c.instructor_id = :ins';
            $p[':ins'] = $instructorId;
        }
        if ($q !== '') {
            $where[] = "(s.full_name LIKE :q1 ESCAPE '!' OR c.title LIKE :q2 ESCAPE '!')";
            $l = $this->like($q);
            $p[':q1'] = $l;
            $p[':q2'] = $l;
        }
        $sql = self::BASE . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY e.enrolled_at DESC, e.enrolment_id DESC LIMIT ' . (int) $limit;
        $s = $this->db->prepare($sql);
        $s->execute($p);
        return $s->fetchAll();
    }

    public function find(int $id): ?array
    {
        $s = $this->db->prepare(self::BASE . ' WHERE e.enrolment_id = :id');
        $s->execute([':id' => $id]);
        return $s->fetch() ?: null;
    }

    public function forCourse(int $courseId): array
    {
        $s = $this->db->prepare(self::BASE . ' WHERE e.course_id = :c ORDER BY s.full_name');
        $s->execute([':c' => $courseId]);
        return $s->fetchAll();
    }

    public function forStudent(int $studentId): array
    {
        $s = $this->db->prepare(self::BASE . ' WHERE e.student_id = :s ORDER BY c.title');
        $s->execute([':s' => $studentId]);
        return $s->fetchAll();
    }

    public function exists(int $courseId, int $studentId): bool
    {
        $s = $this->db->prepare('SELECT 1 FROM enrolments WHERE course_id = :c AND student_id = :s');
        $s->execute([':c' => $courseId, ':s' => $studentId]);
        return (bool) $s->fetchColumn();
    }

    public function create(int $courseId, int $studentId, int $progress): int
    {
        $s = $this->db->prepare('INSERT INTO enrolments (course_id, student_id, progress_pct) VALUES (:c, :s, :p)');
        $s->execute([':c' => $courseId, ':s' => $studentId, ':p' => $progress]);
        return (int) $this->db->lastInsertId();
    }

    public function updateProgress(int $id, int $progress): void
    {
        $s = $this->db->prepare('UPDATE enrolments SET progress_pct = :p WHERE enrolment_id = :id');
        $s->execute([':p' => $progress, ':id' => $id]);
    }

    public function delete(int $id): void
    {
        $s = $this->db->prepare('DELETE FROM enrolments WHERE enrolment_id = :id');
        $s->execute([':id' => $id]);
    }

    public function stats(int $instructorId = 0): array
    {
        $sql = 'SELECT COUNT(*) AS total, COALESCE(AVG(e.progress_pct), 0) AS avg_progress,
                       COALESCE(SUM(CASE WHEN e.progress_pct = 100 THEN 1 ELSE 0 END), 0) AS completed
                FROM enrolments e JOIN courses c ON c.course_id = e.course_id';
        $p = [];
        if ($instructorId > 0) {
            $sql .= ' WHERE c.instructor_id = :i';
            $p[':i'] = $instructorId;
        }
        $s = $this->db->prepare($sql);
        $s->execute($p);
        return $s->fetch();
    }
}