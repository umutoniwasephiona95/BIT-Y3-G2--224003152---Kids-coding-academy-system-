<?php
namespace App\Models;

class Student extends BaseModel
{
    public function search(string $q = '', int $limit = 200): array
    {
        $sql = 'SELECT s.student_id, s.full_name, s.dob, s.parent_phone,
                       (SELECT COUNT(*) FROM enrolments e WHERE e.student_id = s.student_id) AS enrolled
                FROM students s';
        $p = [];
        if ($q !== '') {
            $sql .= " WHERE s.full_name LIKE :q1 ESCAPE '!' OR s.parent_phone LIKE :q2 ESCAPE '!'";
            $l = $this->like($q);
            $p = [':q1' => $l, ':q2' => $l];
        }
        $s = $this->db->prepare($sql . ' ORDER BY s.full_name LIMIT ' . (int) $limit);
        $s->execute($p);
        return $s->fetchAll();
    }

    public function find(int $id): ?array
    {
        $s = $this->db->prepare('SELECT student_id, full_name, dob, parent_phone FROM students WHERE student_id = :id');
        $s->execute([':id' => $id]);
        return $s->fetch() ?: null;
    }

    public function all(): array
    {
        return $this->db->query('SELECT student_id, full_name, dob FROM students ORDER BY full_name')->fetchAll();
    }

    public function create(array $d): int
    {
        $s = $this->db->prepare('INSERT INTO students (full_name, dob, parent_phone) VALUES (:n, :d, :p)');
        $s->execute([':n' => trim($d['full_name']), ':d' => $d['dob'], ':p' => $d['parent_phone']]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $d): void
    {
        $s = $this->db->prepare('UPDATE students SET full_name=:n, dob=:d, parent_phone=:p WHERE student_id=:id');
        $s->execute([':n' => trim($d['full_name']), ':d' => $d['dob'], ':p' => $d['parent_phone'], ':id' => $id]);
    }

    public function delete(int $id): void
    {
        $s = $this->db->prepare('DELETE FROM students WHERE student_id = :id');
        $s->execute([':id' => $id]);
    }

    public function count(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM students')->fetchColumn();
    }
}