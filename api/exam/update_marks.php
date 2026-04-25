<?php
session_start();
include '../../sql/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    // CSRF check
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        echo json_encode(['status'=>'error','message'=>'CSRF validation failed']);
        exit;
    }

    // Get POST data
    $reg_no = $_POST['reg_no'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $marks = $_POST['marks'] ?? '';
    $exam_type = $_POST['exam_type'] ?? '';
    $session_val = $_POST['session'] ?? '';
    $type = $_POST['type'] ?? ''; // theory or assignment

    $table_name = strtolower(str_replace(' ', '_', $exam_type));

    // Fetch old marks
    $stmt1 = $conn->prepare("SELECT `$subject` FROM `$table_name` WHERE reg_no=? AND session=?");
    $stmt1->bind_param("ss", $reg_no, $session_val);
    $stmt1->execute();
    $res = $stmt1->get_result();
    $old_marks = '';
    if($res && $res->num_rows > 0){
        $row = $res->fetch_assoc();
        $old_marks = $row[$subject] ?? '';
    }

    // Parse old marks
    $theory = 0;
    $assignment = 0;
    if (!empty($old_marks)) {
        preg_match('/Theory\s*([0-9.]+)/i', $old_marks, $m1);
        preg_match('/Assignment\s*([0-9.]+)/i', $old_marks, $m2);
        $theory = isset($m1[1]) ? floatval($m1[1]) : 0;
        $assignment = isset($m2[1]) ? floatval($m2[1]) : 0;
    }

    // Update values
    if ($type === 'theory') $theory = floatval($marks);
    if ($type === 'assignment') $assignment = floatval($marks);
    $final_value = "Theory {$theory}, Assignment {$assignment}";

    $stmt2 = $conn->prepare("UPDATE `$table_name` SET `$subject`=? WHERE reg_no=? AND session=?");
    $stmt2->bind_param("sss", $final_value, $reg_no, $session_val);

    $stmt2->execute();
    if($stmt2->affected_rows === 0){
        $res_check = $conn->query("SELECT * FROM `$table_name` WHERE reg_no='$reg_no' AND session='$session_val'");
        $row = $res_check->fetch_assoc();
        echo json_encode([
            'status'=>'error',
            'message'=>'No rows updated! Debug row: '.json_encode($row)
        ]);
        exit;
    }
}
?>
