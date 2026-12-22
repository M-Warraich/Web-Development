<?php
// Database connection, session start and shared helper functions.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';              // XAMPP default is an empty password
const DB_NAME = 'rx_employee_management';
const CURRENCY = '$';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset('utf8mb4');
} catch (Throwable $ex) {
    die('<h3 style="font-family:sans-serif">Database connection failed.</h3>
         <p style="font-family:sans-serif">Start MySQL in XAMPP and import <code>database.sql</code> in phpMyAdmin.</p>');
}

// Create the default admin on first run (username: admin, password: admin123).
$row = $conn->query('SELECT COUNT(*) AS c FROM admin')->fetch_assoc();
if ((int)$row['c'] === 0) {
    $u = 'admin'; $m = 'admin@rx.com';
    $h = password_hash('admin123', PASSWORD_DEFAULT);
    $st = $conn->prepare('INSERT INTO admin (username, email, password) VALUES (?, ?, ?)');
    $st->bind_param('sss', $u, $m, $h);
    $st->execute();
    $st->close();
}

/* ---------- helpers ---------- */
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function redirect(string $url): void { header('Location: ' . $url); exit; }

function require_login(): void {
    if (empty($_SESSION['admin_id'])) { redirect('login.php'); }
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf'];
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}
function csrf_check(): void {
    $ok = isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
    if (!$ok) { http_response_code(400); die('Invalid request token. Go back and try again.'); }
}

function flash(string $type, string $msg): void { $_SESSION['flash'] = [$type, $msg]; }

function get_departments(mysqli $conn): array {
    return $conn->query('SELECT id, department_name FROM departments ORDER BY department_name')->fetch_all(MYSQLI_ASSOC);
}

function fetch_employees(mysqli $conn, string $q = '', int $dept = 0, string $status = '', int $limit = 0): array {
    $sql = 'SELECT e.*, d.department_name FROM employees e
            LEFT JOIN departments d ON e.department_id = d.id WHERE 1=1';
    $types = ''; $params = [];
    if ($q !== '') {
        $sql .= ' AND (e.name LIKE ? OR e.id = ?)';
        $types .= 'si'; $params[] = '%' . $q . '%'; $params[] = (int)$q;
    }
    if ($dept > 0) { $sql .= ' AND e.department_id = ?'; $types .= 'i'; $params[] = $dept; }
    if (in_array($status, ['Active', 'Inactive'], true)) { $sql .= ' AND e.status = ?'; $types .= 's'; $params[] = $status; }
    $sql .= ' ORDER BY e.id DESC';
    if ($limit > 0) { $sql .= ' LIMIT ' . (int)$limit; }
    $st = $conn->prepare($sql);
    if ($params) { $st->bind_param($types, ...$params); }
    $st->execute();
    $rows = $st->get_result()->fetch_all(MYSQLI_ASSOC);
    $st->close();
    return $rows;
}

// Validates employee form input. Returns [cleanData, errors].
function validate_employee(mysqli $conn, array $in, int $id = 0): array {
    $d = [
        'name' => trim($in['name'] ?? ''),
        'email' => trim($in['email'] ?? ''),
        'phone' => trim($in['phone'] ?? ''),
        'salary' => trim($in['salary'] ?? ''),
        'position' => trim($in['position'] ?? ''),
        'department_id' => trim($in['department_id'] ?? ''),
        'joining_date' => trim($in['joining_date'] ?? ''),
        'status' => trim($in['status'] ?? 'Active'),
    ];
    $err = [];
    if (mb_strlen($d['name']) < 2 || mb_strlen($d['name']) > 100) $err['name'] = 'Name must be 2-100 characters.';
    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($d['email']) > 100) $err['email'] = 'Enter a valid email address.';
    if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $d['phone'])) $err['phone'] = 'Enter a valid phone number (7-20 digits).';
    if (!is_numeric($d['salary']) || $d['salary'] < 0 || $d['salary'] > 9999999999) $err['salary'] = 'Enter a valid salary (0 or more).';
    if ($d['position'] === '' || mb_strlen($d['position']) > 100) $err['position'] = 'Position is required (max 100 characters).';
    $dt = DateTime::createFromFormat('Y-m-d', $d['joining_date']);
    if (!$dt || $dt->format('Y-m-d') !== $d['joining_date']) $err['joining_date'] = 'Enter a valid joining date.';
    if (!in_array($d['status'], ['Active', 'Inactive'], true)) $err['status'] = 'Invalid status.';

    if ($d['department_id'] === '') {
        $d['department_id'] = null;
    } else {
        $did = (int)$d['department_id'];
        $st = $conn->prepare('SELECT id FROM departments WHERE id = ?');
        $st->bind_param('i', $did); $st->execute();
        if (!$st->get_result()->fetch_assoc()) $err['department_id'] = 'Select a valid department.';
        $st->close();
        $d['department_id'] = $did;
    }
    if (!isset($err['email'])) {
        $st = $conn->prepare('SELECT id FROM employees WHERE email = ? AND id <> ?');
        $st->bind_param('si', $d['email'], $id); $st->execute();
        if ($st->get_result()->fetch_assoc()) $err['email'] = 'This email is already used by another employee.';
        $st->close();
    }
    return [$d, $err];
}
