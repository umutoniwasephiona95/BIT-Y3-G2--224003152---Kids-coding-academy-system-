<?php
namespace App\Models;

use App\Support\Database;
use PDO;

abstract class BaseModel
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::pdo();
    }

    /** Escape LIKE wildcards; queries use ESCAPE '!'. */
    protected function like(string $q): string
    {
        return '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q) . '%';
    }
}