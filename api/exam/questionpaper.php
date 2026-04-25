<?php
date_default_timezone_set('Asia/Kolkata');
include '../../sql/config.php';
session_start();
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode([
            'success' => false,
            'message' => 'Only POST Method is allowed'
        ]);
        exit;
    }

    if (!isset($_SESSION['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid Token'
        ]);
        exit;
    }

    $class = trim($_POST['class'] ?? '');
    $section = trim($_POST['section'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $sessionVal = trim($_POST['session'] ?? '');
    $examType = trim($_POST['examType'] ?? '');
    $fullmarks = trim($_POST['fullmarks'] ?? '');
    $examHours = trim($_POST['examHours'] ?? '');
    $doe = trim($_POST['doe'] ?? '');
    $data = $_POST['question'] ?? '';
    $dateandtime = date('Y-m-d H:i:s');
    $status = 1;

    $insert = $conn->prepare("
        INSERT INTO tbl_question_paper (
            class,
            section,
            subject,
            session,
            exam_type,
            full_marks,
            question,
            time,
            date_of_examination,
            date_and_time,
            status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $insert->bind_param(
        'sssssissssi',
        $class,
        $section,
        $subject,
        $sessionVal,
        $examType,
        $fullmarks,
        $data,
        $examHours,
        $doe,
        $dateandtime,
        $status
    );
    if ($insert->execute()) {
        $insertedId = $insert->insert_id;
        echo json_encode([
            'success' => true,
            'message' => 'Question paper has been created successfully.',
            'redirect' => 'generateQuestionpaper?id=' . $insertedId
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Database error: ' . $insert->error
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
