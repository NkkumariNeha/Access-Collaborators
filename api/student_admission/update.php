<?php
    session_start();
    date_default_timezone_set('Asia/Kolkata');
    require '../../phpMail/registrationMail.php';
    include '../../sql/config.php';
    header("Access-Control-Allow-Origin: *");
    header("Content-Type: application/json");
    header("Access-Control-Allow-Methods: POST");
    header("Access-Control-Allow-Headers: Content-Type");

    try {
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            echo json_encode([
                'success' => false,
                'message' => 'Only POST Method allowed !'
            ]);
            exit;
        }
        if(!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']){
            echo json_encode([
                'success' => false,
                'message' => 'Invalid Tokens !'
            ]);
            exit;
        }
        $id = $_POST['id'] ?? '';
        $name = $_POST['name'] ?? '';
        $fname = $_POST['fname'] ?? '';
        $mname = $_POST['mname'] ?? '';
        $dob = $_POST['dob'] ?? '';
        $mobile = $_POST['mobile'] ?? '';
        $altmobile = $_POST['altmobile'] ?? '';
        $email = $_POST['email'] ?? '';
        $bgroup = $_POST['bgroup'] ?? '';
        $adhar = trim(preg_replace('/\s+/', '', $_POST['adhar'] ?? ''));
        $gender = $_POST['gender'] ?? '';
        $religion = $_POST['religion'] ?? '';
        $category = $_POST['category'] ?? '';
        $parmanent_address = $_POST['parmanent_address'] ?? '';
        $present_address = $_POST['check'] ?? '';
        $class = $_POST['class'] ?? '';
        $section = $_POST['section'] ?? '';
        $time = date("H:i:s");
        $admission_date = $_POST['admission_date'] ?? '';
        if(!empty($admission_date)){
            $admission_date = $admission_date.' '.$time;
        }
        $roll = $_POST['roll'] ?? '';
        $registration_date = $_POST['registration_date'] ?? '';
        if(!empty($registration_date)){
            $registration_date = $registration_date.' '.$time;
        }
        $registration_fee = $_POST['registration_fee'] ?? '';
        $session = $_POST['session'] ?? '';
        $imageFileName = null;
        $imageUpdate = '';

        $params = [
            $name,
            $fname,
            $mname,
            $dob,
            $mobile,
            $altmobile,
            $email,
            $bgroup,
            $adhar,
            $gender,
            $religion,
            $category,
            $parmanent_address,
            $present_address,
            $class,
            $section,
            $roll,
            $registration_date,
            $admission_date,
            $registration_fee,
            $session
        ];
        if(isset($_FILES['image']) && $_FILES['image']['error'] === 0){
            $filePath = $_FILES['image']['tmp_name'];
            $filename = $_FILES['image']['name'];
            $fileExtension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'png', 'jpeg'];
            if(!in_array($fileExtension, $allowed)){
                echo json_encode(['success' => false, 'message' => 'Invalid Image Type']);
                exit;
            }
            $uploadDir = '../../sql/students';
            if(!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $newFileName = uniqid(). '_' . basename($filename);
                $destpath = $uploadDir . '/' . $newFileName;
            if(!move_uploaded_file($filePath, $destpath)){
                echo json_encode(['success' => false, 'message' => 'Error While File Uploading']);
                exit;
            }
            $imageFileName = $newFileName;
            $imageUpdate = ", image = ?";
            $params[] = $imageFileName;
        }
        $params[] = $id;
        $sql = "UPDATE registration 
            SET name = ?, fname = ?, mname = ?, dob = ?, mobile = ?, altmobile = ?, email = ?, bgroup = ?, adhar = ?, gender = ?, religion = ?, category = ?, parmanent_address = ?, present_address = ?, class = ?, section = ?, roll = ?, registration_date = ?, admission_date = ?, registration_fee = ?, session = ? $imageUpdate
            WHERE id = ?";
        $update = $conn->prepare($sql);
        $types = 'ssssssssssssssssissss'; 
        if($imageFileName) $types .= 's';
        $types .= 'i';
        $update->bind_param($types, ...$params);
        if($update->execute()){
            echo json_encode([
                'success' => true, 
                'message' => 'Student Admission Details Updated',
                'redirect' => 'student'
            ]);
            exit;
        }else {
            echo json_encode(['success' => false, 'message' => 'Update Failed: '.$update->error]);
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