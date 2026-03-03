<?php
// api.php  —  REST-style CRUD endpoint
// ============================================
// Usage:
//   GET    api.php              → list all employees
//   GET    api.php?id=1         → get one employee
//   POST   api.php              → create employee
//   PUT    api.php?id=1         → update employee
//   DELETE api.php?id=1         → delete employee
//   GET    api.php?dropdowns=1  → fetch dropdown options
// ============================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

require_once __DIR__ . '/includes/Employee.php';

$employee = new Employee();
$method   = $_SERVER['REQUEST_METHOD'];
$id       = isset($_GET['id']) ? (int) $_GET['id'] : null;

try {
    switch ($method) {

        // ── GET ──────────────────────────────────────────────────────
        case 'GET':
            if (isset($_GET['dropdowns'])) {
                echo json_encode(['success' => true, 'data' => $employee->getDropdowns()]);
            } elseif ($id) {
                $row = $employee->getById($id);
                if (!$row) { http_response_code(404); echo json_encode(['error' => 'Employee not found']); break; }
                echo json_encode(['success' => true, 'data' => $row]);
            } else {
                echo json_encode(['success' => true, 'data' => $employee->getAll()]);
            }
            break;

        // ── POST (Create) ────────────────────────────────────────────
        case 'POST':
            $body = json_decode(file_get_contents('php://input'), true) ?? $_POST;
            $newId = $employee->create($body);
            http_response_code(201);
            echo json_encode(['success' => true, 'id' => $newId, 'message' => 'Employee created']);
            break;

        // ── PUT (Update) ─────────────────────────────────────────────
        case 'PUT':
            if (!$id) { http_response_code(400); echo json_encode(['error' => 'ID required']); break; }
            $body = json_decode(file_get_contents('php://input'), true);
            $employee->update($id, $body);
            echo json_encode(['success' => true, 'message' => 'Employee updated']);
            break;

        // ── DELETE ───────────────────────────────────────────────────
        case 'DELETE':
            if (!$id) { http_response_code(400); echo json_encode(['error' => 'ID required']); break; }
            $employee->delete($id);
            echo json_encode(['success' => true, 'message' => 'Employee deleted']);
            break;

        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
    }
} catch (InvalidArgumentException $e) {
    http_response_code(422);
    echo json_encode(['error' => $e->getMessage()]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}