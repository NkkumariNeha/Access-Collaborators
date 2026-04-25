<?php
    date_default_timezone_set('Asia/Kolkata');
    include '../../sql/config.php';
    session_start();

    header("Access-Control-Allow-Origin: *");
    header("Content-Type: application/json");
    header("Access-Control-Allow-Methods: POST, PUT");
    header("Access-Control-Allow-Headers: Content-Type");

    try {
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            echo json_encode([
                'success' => false,
                'message' => 'Only POST Method allowed ?'
            ]);
            exit;
        }
        if(!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']){
            echo json_encode([
                'success' => false,
                'message' => 'Invalid Tokens'
            ]);
            exit;
        }
        $reg_no = $_POST['reg_no'] ?? '';
        $session = $_POST['session'] ?? '';
        $status = $_POST['status'] ?? '';

        $sql = $conn->prepare("UPDATE registration SET status = ? WHERE reg_no = ? AND session = ?");
        $sql1 = $conn->prepare("UPDATE tbl_fees SET status = ? WHERE reg_no = ? AND session = ?");
        $fetch = $conn->prepare("UPDATE tbl_demand SET status = ? WHERE id = (SELECT id FROM (SELECT id FROM tbl_demand WHERE reg_no = ? AND session = ? ORDER BY id DESC LIMIT 1) AS t)");
        $fetch->bind_param('iss', $status, $reg_no, $session);
        $sql->bind_param('iss',$status,$reg_no,$session);
        $sql1->bind_param('iss',$status,$reg_no,$session);

        if($sql->execute() && $sql1->execute() && $fetch->execute()){
            echo json_encode([
                'success' => true,
                'message' => 'Updated',
                'redirect' => 'student'
            ]);
            exit;
        }else{
            echo json_encode([
                'success' => false,
                'message' => 'something went wrong ?'
            ]);
            exit;
        }

    } catch (Exception $e) {
       echo json_encode([
        'success' => false,
        'message' => 'Error'.$e->getMessage()
       ]);
       exit;
    }
?>