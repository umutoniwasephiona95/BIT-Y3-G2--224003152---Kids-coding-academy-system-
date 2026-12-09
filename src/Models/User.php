<?php
namespace App\Models;

class User extends BaseModel
{
    public function find(int $id): ?array
    {
        $s = $this->db->prepare('SELECT user_id, username, email, role, created_at FROM users WHERE user_id = :id');
        $s->execute([':id' => $id]);
        return $s->fetch() ?: null;
    }

    public function findForLogin(string $login): ?array
    {
        $s = $this->db->prepare('SELECT * FROM users WHERE username = :u OR email = :e');
        $s->execute([':u' => $login, ':e' => $login]);
        return $s->fetch() ?: null;
    }

    /** Is the username/email taken by someone other than $exceptId? */
    public function conflicts(string $username, string $email, int $exceptId = 0): array
    {
        $s = $this->db->prepare('SELECT username, email FROM users WHERE (username = :u OR email = :e) AND user_id <> :id');
        $s->execute([':u' => $username, ':e' => $email, ':id' => $exceptId]);
        $out = [];
        foreach ($s->fetchAll() as $r) {
            if (strcasecmp($r['username'], $username) === 0) $out['username'] = 'That username is already taken.';
            if (strcasecmp($r['email'], $email) === 0) $out['email'] = 'That email is already registered.';
        }
        return $out;
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT u.user_id, u.username, u.email, u.role, u.created_at,
                    (SELECT COUNT(*) FROM courses c WHERE c.instructor_id = u.user_id) AS course_count
             FROM users u ORDER BY u.username'
        )->fetchAll();
    }

    public function instructors(): array
    {
        return $this->db->query("SELECT user_id, username FROM users WHERE role IN ('instructor','admin') ORDER BY username")->fetchAll();
    }

    public function create(string $username, string $email, string $password, string $role): int
    {
        $s = $this->db->prepare('INSERT INTO users (username, email, password_hash, role) VALUES (:u, :e, :p, :r)');
        $s->execute([':u' => $username, ':e' => $email, ':p' => password_hash($password, PASSWORD_DEFAULT), ':r' => $role]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $username, string $email, string $role, ?string $password): void
    {
        if ($password !== null && $password !== '') {
            $s = $this->db->prepare('UPDATE users SET username=:u, email=:e, role=:r, password_hash=:p WHERE user_id=:id');
            $s->execute([':u' => $username, ':e' => $email, ':r' => $role, ':p' => password_hash($password, PASSWORD_DEFAULT), ':id' => $id]);
        } else {
            $s = $this->db->prepare('UPDATE users SET username=:u, email=:e, role=:r WHERE user_id=:id');
            $s->execute([':u' => $username, ':e' => $email, ':r' => $role, ':id' => $id]);
        }
    }

    public function delete(int $id): void
    {
        $s = $this->db->prepare('DELETE FROM users WHERE user_id = :id');
        $s->execute([':id' => $id]);
    }

    public function countAdmins(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
    }
}