<?php
include '../../sql/config.php';
session_start();
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'only Post Method are allowed']);
    exit;
}

if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    echo json_encode(['success' => false, 'message' => 'Invalid Tokens']);
    exit;
}

$mobile = trim($_POST['mobile'] ?? '');
$role = trim($_POST['role'] ?? '');
$reg_no = trim($_POST['reg_no'] ?? '');

if (empty($role)) {
    echo json_encode(['success' => false, 'message' => 'Role Required']);
    exit;
}

if ($role !== 'student' && empty($mobile)) {
    echo json_encode(['success' => false, 'message' => 'Mobile Required']);
    exit;
}

if ($role === 'student' && empty($reg_no)) {
    echo json_encode(['success' => false, 'message' => 'Reg No required']);
    exit;
}

function getNameByMobile($conn, $table, $mobile)
{
    $stmt = $conn->prepare("SELECT name FROM $table WHERE mobile=? LIMIT 1");
    $stmt->bind_param("s", $mobile);
    $stmt->execute();
    $res = $stmt->get_result();
    return $res->num_rows > 0 ? $res->fetch_assoc()['name'] : null;
}

function getStudentByRegNo($conn, $reg_no)
{
    $stmt = $conn->prepare("SELECT name FROM registration WHERE reg_no = ? LIMIT 1");
    $stmt->bind_param("s", $reg_no);
    $stmt->execute();
    $res = $stmt->get_result();
    return $res->num_rows ? $res->fetch_assoc()['name'] : null;
}

$name = null;

switch ($role) {
    case 'admin':
        echo json_encode(['success' => false, 'message' => 'Admin Manually Entry']);
        exit;
    case 'admission executive':
    case 'examination executive':
    case 'accountant':
        $name = getNameByMobile($conn, 'tbl_staff', $mobile);
        break;
    case 'teacher':
        $name = getNameByMobile($conn, 'tbl_teacher', $mobile);
        break;
    case 'student':
        if (empty($reg_no)) {
            echo json_encode(['success' => false, 'message' => 'Reg No required']);
            exit;
        }
        $name = getStudentByRegNo($conn, $reg_no);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid role']);
        exit;
}
if ($name) {
    echo json_encode(['success' => true, 'name' => $name]);
} else {
    echo json_encode(['success' => false, 'message' => 'No record found']);
}
