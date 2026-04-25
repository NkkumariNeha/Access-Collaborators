<?php
session_start();
include '../../sql/config.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    if(!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']){
        die("CSRF validation failed!");
    }

    $class = $_POST['class'] ?? '';
    $section = $_POST['section'] ?? '';
    $session = $_POST['session'] ?? '';
    $exam_type = $_POST['exam_type'] ?? '';
    $subject = $_POST['subject'] ?? '';

    $table_name = strtolower(str_replace(' ', '_', $exam_type));
    $skip_columns = ['id', 'reg_no', 'exam_id', 'session', 'class', 'date_time', 'status'];
    if(strtolower($section) === 'all'){
        $stmt = $conn->prepare("
            SELECT r.reg_no, r.name, r.fname, r.class, r.section, r.roll, r.session, s.* 
            FROM registration r
            JOIN `$table_name` s ON r.reg_no = s.reg_no
            WHERE r.class=? AND r.session=? AND s.session=?
        ");
    $stmt->bind_param("sss", $class, $session, $session);
    }else{
        $stmt = $conn->prepare("SELECT r.reg_no, r.name, r.fname, r.class, r.section, r.roll, r.session, s.`$subject` 
                                FROM registration r
                                JOIN `$table_name` s ON r.reg_no = s.reg_no
                                WHERE r.class=? AND r.section=? AND r.session=? AND s.session=?");
        $stmt->bind_param("ssss",$class,$section,$session,$session);
    }

    $stmt->execute();
    $res = $stmt->get_result();
    $i = 1;

    if($res->num_rows > 0){
        while($row = $res->fetch_assoc()){
            $marks = $row[$subject] ?? '';
            $theory = 0;
            $assignment = 0;

            if(!empty($marks)){
                preg_match('/Theory\s*([0-9.]+)/i', $marks, $m1);
                preg_match('/Assignment\s*([0-9.]+)/i', $marks, $m2);
                $theory = $m1[1] ?? 0;
                $assignment = $m2[1] ?? 0;
            }
            echo "<tr>
                    <td>{$i}</td>
                    <td>{$row['reg_no']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['fname']}</td>
                    <td>{$row['class']}</td>
                    <td>{$row['section']}</td>
                    <td>{$row['roll']}</td>
                    <td>{$row['session']}</td>
                    <td>" . strtoupper($subject) . "</td>
                    <td contenteditable='true' class='marks-cell theory-cell' data-regno='{$row['reg_no']}' data-subject='{$subject}' data-type='theory'>{$theory}</td>
                    <td contenteditable='true' class='marks-cell assignment-cell' data-regno='{$row['reg_no']}' data-subject='{$subject}' data-type='assignment'>{$assignment}</td>
                  </tr>";
            $i++;
        }
    }
    else{
        echo "<tr><td colspan='8'>No records found</td></tr>";
    }
}
?>

