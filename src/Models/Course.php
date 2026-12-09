<?php
namespace App\Models;

class Course extends BaseModel
{
    private const BASE = 'SELECT c.course_id, c.title, c.age_group, c.description, c.instructor_id, u.username AS instructor,
                (SELECT COUNT(*) FROM enrolments e WHERE e.course_id = c.course_id) AS enrolled
         FROM courses c JOIN users u ON u.user_id = c.instructor_id';

    public function search(string $q = '', int $limit = 200): array
    {
        $sql = self::BASE;
        $p = [];
        if ($q !== '') {
            $sql .= " WHERE c.title LIKE :q1 ESCAPE '!' OR c.description LIKE :q2 ESCAPE '!'
                      OR c.age_group LIKE :q3 ESCAPE '!' OR u.username LIKE :q4 ESCAPE '!'";
            $l = $this->like($q);
            $p = [':q1' => $l, ':q2' => $l, ':q3' => $l, ':q4' => $l];
        }
        $s = $this->db->prepare($sql . ' ORDER BY c.title LIMIT ' . (int) $limit);
        $s->execute($p);
        return $s->fetchAll();
    }

    public function find(int $id): ?array
    {
        $s = $this->db->prepare(self::BASE . ' WHERE c.course_id = :id');
        $s->execute([':id' => $id]);
        return $s->fetch() ?: null;
    }

    /** Every course, for the enrolment dropdown (any staff member can enrol a student in any course). */
    public function manageable(int $userId, bool $isAdmin): array
    {
        return $this->db->query(
            'SELECT c.course_id, c.title, c.age_group, u.username AS instructor
             FROM courses c JOIN users u ON u.user_id = c.instructor_id ORDER BY c.title'
        )->fetchAll();
    }

    public function create(array $d): int
    {
        $s = $this->db->prepare('INSERT INTO courses (title, age_group, description, instructor_id) VALUES (:t, :a, :d, :i)');
        $s->execute([':t' => trim($d['title']), ':a' => $d['age_group'], ':d' => trim($d['description']), ':i' => (int) $d['instructor_id']]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $d): void
    {
        $s = $this->db->prepare('UPDATE courses SET title=:t, age_group=:a, description=:d, instructor_id=:i WHERE course_id=:id');
        $s->execute([':t' => trim($d['title']), ':a' => $d['age_group'], ':d' => trim($d['description']), ':i' => (int) $d['instructor_id'], ':id' => $id]);
    }

    public function delete(int $id): void
    {
        $s = $this->db->prepare('DELETE FROM courses WHERE course_id = :id');
        $s->execute([':id' => $id]);
    }

    public function count(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM courses')->fetchColumn();
    }
}