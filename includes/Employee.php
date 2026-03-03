<?php
// includes/Employee.php
// ============================================
// Employee Model - Full CRUD with 3 FK Joins
// ============================================

require_once __DIR__ . '/../config/database.php';

class Employee {
    private PDO $db;

    public function __construct() {
        $this->db = getConnection();
    }

    // ── READ ALL (with JOIN on all 3 FK tables) ──────────────────────
    public function getAll(): array {
        $sql = "SELECT 
                    e.id,
                    e.first_name,
                    e.last_name,
                    e.email,
                    e.phone,
                    e.hire_date,
                    d.id   AS department_id,
                    d.name AS department_name,
                    d.location AS department_location,
                    p.id    AS position_id,
                    p.title AS position_title,
                    p.salary_range,
                    pr.id     AS project_id,
                    pr.name   AS project_name,
                    pr.status AS project_status,
                    e.created_at,
                    e.updated_at
                FROM employees e
                JOIN departments d  ON e.department_id = d.id
                JOIN positions   p  ON e.position_id   = p.id
                JOIN projects    pr ON e.project_id    = pr.id
                ORDER BY e.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // ── READ ONE ─────────────────────────────────────────────────────
    public function getById(int $id): array|false {
        $sql = "SELECT 
                    e.*,
                    d.name   AS department_name,
                    p.title  AS position_title,
                    pr.name  AS project_name,
                    pr.status AS project_status
                FROM employees e
                JOIN departments d  ON e.department_id = d.id
                JOIN positions   p  ON e.position_id   = p.id
                JOIN projects    pr ON e.project_id    = pr.id
                WHERE e.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // ── CREATE ───────────────────────────────────────────────────────
    public function create(array $data): int|false {
        $this->validateData($data);

        $sql = "INSERT INTO employees 
                    (first_name, last_name, email, phone, department_id, position_id, project_id, hire_date)
                VALUES 
                    (:first_name, :last_name, :email, :phone, :department_id, :position_id, :project_id, :hire_date)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':first_name'    => htmlspecialchars($data['first_name']),
            ':last_name'     => htmlspecialchars($data['last_name']),
            ':email'         => filter_var($data['email'], FILTER_SANITIZE_EMAIL),
            ':phone'         => htmlspecialchars($data['phone'] ?? ''),
            ':department_id' => (int) $data['department_id'],
            ':position_id'   => (int) $data['position_id'],
            ':project_id'    => (int) $data['project_id'],
            ':hire_date'     => $data['hire_date'] ?? date('Y-m-d'),
        ]);
        return (int) $this->db->lastInsertId();
    }

    // ── UPDATE ───────────────────────────────────────────────────────
    public function update(int $id, array $data): bool {
        $this->validateData($data);

        $sql = "UPDATE employees SET
                    first_name    = :first_name,
                    last_name     = :last_name,
                    email         = :email,
                    phone         = :phone,
                    department_id = :department_id,
                    position_id   = :position_id,
                    project_id    = :project_id,
                    hire_date     = :hire_date
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':first_name'    => htmlspecialchars($data['first_name']),
            ':last_name'     => htmlspecialchars($data['last_name']),
            ':email'         => filter_var($data['email'], FILTER_SANITIZE_EMAIL),
            ':phone'         => htmlspecialchars($data['phone'] ?? ''),
            ':department_id' => (int) $data['department_id'],
            ':position_id'   => (int) $data['position_id'],
            ':project_id'    => (int) $data['project_id'],
            ':hire_date'     => $data['hire_date'],
            ':id'            => $id,
        ]);
    }

    // ── DELETE ───────────────────────────────────────────────────────
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM employees WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // ── HELPER: Fetch dropdown data for forms ────────────────────────
    public function getDropdowns(): array {
        return [
            'departments' => $this->db->query("SELECT id, name, location FROM departments ORDER BY name")->fetchAll(),
            'positions'   => $this->db->query("SELECT id, title, salary_range FROM positions ORDER BY title")->fetchAll(),
            'projects'    => $this->db->query("SELECT id, name, status FROM projects ORDER BY name")->fetchAll(),
        ];
    }

    // ── VALIDATION ───────────────────────────────────────────────────
    private function validateData(array $data): void {
        $required = ['first_name', 'last_name', 'email', 'department_id', 'position_id', 'project_id'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new InvalidArgumentException("Field '{$field}' is required.");
            }
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Invalid email address.");
        }
    }
}