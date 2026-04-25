<?php
date_default_timezone_set('Asia/Kolkata');
include '../../sql/config.php';
session_start();
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode([
            'success' => false,
            'message' => 'Only POST is Allowed'
        ]);
        exit;
    }
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid Tokens'
        ]);
        exit;
    }
    $term = $_POST['term'] ?? '';
    $date = date('Y-m-d H:i:s');
    $name = trim($_POST['name'] ?? '');
    $role = trim($_POST['role'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $status = 1;
    $identifier = trim($_POST['mobile'] ?? $_POST['reg_no'] ?? '');

    if (empty($name) || empty($username) || empty($password) || empty($role) || empty($identifier)) {
        echo json_encode(['success' => false, 'message' => 'all fields are required']);
        exit;
    }
    if (!filter_var($username, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid Email Formate']);
        exit;
    }
    if (strlen($password) < 8) {
        echo json_encode([
            'success' => false,
            'message' => 'Password must be at least 8 characters long.'
        ]);
        exit;
    }
    if (empty($term)) {
        echo json_encode([
            'success' => false,
            'message' => 'Check term & condition'
        ]);
        exit;
    }
    $sql = $conn->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
    $sql->bind_param('s', $username);
    $sql->execute();
    $sql->store_result();
    if ($sql->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'User already Added !']);
        exit;
    }

    function getIdByMobile($conn, $table, $mobile, $column = 'id')
    {
        $mobilecheck = $conn->prepare("SELECT $column FROM $table WHERE mobile = ? LIMIT 1");
        $mobilecheck->bind_param("s", $mobile);
        $mobilecheck->execute();
        $res = $mobilecheck->get_result();
        return $res->num_rows > 0 ? $res->fetch_assoc()[$column] : null;
    }
    function getStudentByRegNo($conn, $reg_no)
    {
        // suspended
        $check = $conn->prepare("
            SELECT id FROM registration
            WHERE reg_no = ? AND status != 1
            LIMIT 1
        ");
        $check->bind_param("s", $reg_no);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            return 'SUSPENDED';
        }
        // active
        $stmt = $conn->prepare("
            SELECT reg_no FROM registration
            WHERE reg_no = ? AND status = 1
            LIMIT 1
        ");
        $stmt->bind_param("s", $reg_no);
        $stmt->execute();
        $res = $stmt->get_result();

        return $res->num_rows ? $res->fetch_assoc()['reg_no'] : null;
    }

    $role_id = null;
    if ($role === 'admin') {
        $role_id = '0';
    } elseif (in_array($role, [
        'admission executive',
        'examination executive',
        'accountant'
    ])) {
        $role_id = getIdByMobile($conn, 'tbl_staff', $identifier, 'emp_id');
        if (!$role_id) {
            echo json_encode([
                'success' => false,
                'message' => 'Staff not found with this mobile number'
            ]);
            exit;
        }
    } elseif ($role === 'teacher') {
        $role_id = getIdByMobile($conn, 'tbl_teacher', $identifier, 'emp_id');
        if (!$role_id) {
            echo json_encode([
                'success' => false,
                'message' => 'Teacher not found with this mobile number'
            ]);
            exit;
        }
    } elseif ($role === 'student') {
        $role_id = getStudentByRegNo($conn, $identifier);
        if ($role_id === 'SUSPENDED') {
            echo json_encode([
                'success' => false,
                'message' => 'Student is suspended.'
            ]);
            exit;
        }
        if (!$role_id) {
            echo json_encode([
                'success' => false,
                'message' => 'Student not found or inactive for this reg_no'
            ]);
            exit;
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid role selected'
        ]);
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    $insert = $conn->prepare('INSERT INTO users(name,role_id,username,pass,created_at,role, status)VALUES(?, ?, ?, ?, ?, ?, ?)');
    $insert->bind_param('ssssssi', $name, $role_id, $username, $hashed_password, $date, $role, $status);
    if ($insert->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'User added successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed'
        ]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error' . $e->getMessage()
    ]);
}
