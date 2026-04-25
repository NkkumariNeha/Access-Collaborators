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
                'success' =>false,
                'message' => 'Only POST Method Allowed !'
            ]);
            exit;
       }
       if(!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']){
            echo json_encode([
                'success' =>false,
                'message' => 'Invalid Tokens ?'
            ]);
            exit;
       }
       $reg_no = $_POST['reg_no'] ?? '';
       $session = $_POST['session'] ?? '';
       $tution_fee = $_POST['tution_fee'] ?? '';
       $transport_and_other_fee = $_POST['transport_and_other_fee'] ?? '';
       $back_dues = $_POST['back_dues'] ?? '';
       $total = $_POST['total'] ?? '';
       $month_years = $_POST['month_years'] ?? '';

       $updatefees = $conn->prepare("UPDATE tbl_fees SET tution_fee = ?, transport_and_other_fee = ?, back_dues = ?, total = ?, month_year = ? WHERE reg_no = ? AND session = ?");
       $updatefees->bind_param('ddddsss', $tution_fee,$transport_and_other_fee,$back_dues,$total,$month_years,$reg_no,$session);

       // update deamdn 
       $updatedemand = $conn->prepare("
            UPDATE tbl_demand 
            SET tution_fee = ?, transport_and_other_fee = ? 
            WHERE id = (
                SELECT id FROM (
                    SELECT id 
                    FROM tbl_demand 
                    WHERE reg_no = ? AND session = ? 
                    ORDER BY id DESC 
                    LIMIT 1
                ) AS sub
            )
        ");
        $updatedemand->bind_param('ddss', $tution_fee, $transport_and_other_fee, $reg_no, $session);
        if($updatefees->execute() && $updatedemand->execute()){
                echo json_encode([
                    'success' => true,
                    'message' => 'Fees Updated Successfully ✅',
                    'redirect' => 'student'
                ]);
        }else{
                echo json_encode([
                    'success' => false,
                    'message' => 'Try Again ?'
                ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            'success' =>false,
            'message' => 'Error'.$e->getMessage()
        ]);
        exit;
    }
?>