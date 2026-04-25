<?php
date_default_timezone_set('Asia/Kolkata');

require __DIR__ . '/api/login/check_auth.php';
require __DIR__ . '/api/login/auth.php';

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

$claims = require_auth(['admin', 'examination executive']);

include 'sql/config.php';
include 'title.php';

require_once('./fpdf/fpdf.php');
require_once('./FPDI/src/autoload.php');
include './phpqrcode/qrlib.php';
use setasign\Fpdi\Fpdi;

// -----------------------
// Get URL parameters
// -----------------------
if(isset($_GET['class'], $_GET['section'], $_GET['session'], $_GET['exam_type'])){
    $class = trim($_GET['class']);
    $section = trim($_GET['section']);
    $session = trim($_GET['session']);
    $exam_type = trim($_GET['exam_type']);
} else {
    die("Missing parameters!");
}

// -----------------------
// Convert exam_type to table_name
// -----------------------
$table_name = strtolower(str_replace(' ', '_', $exam_type));

// -----------------------
// Get exam_type_id
// -----------------------
$Exam = $conn->prepare("SELECT id FROM exam_type WHERE session = ? AND exam_type = ?");
$Exam->bind_param('ss', $session, $exam_type);
$Exam->execute();
$resExam = $Exam->get_result();
$examRow = $resExam->fetch_assoc();
$exam_type_id = $examRow['id'] ?? 0;

if ($exam_type_id == 0) {
    die("Invalid Exam Type or ID not found!");
}

// -----------------------
// Build Query
// -----------------------
if (strtolower($section) === 'all') {
    $sql = "
        SELECT 
            r.reg_no, r.name, r.fname, r.mname, r.roll, r.class, r.section, r.session AS reg_session,
            s.*, 
            e.exam_type, e.session AS exam_session
        FROM registration r
        INNER JOIN `$table_name` s ON r.reg_no = s.reg_no AND r.session = s.session
        INNER JOIN exam_type e ON s.exam_id = e.id AND s.session = e.session
        WHERE r.class = ? AND r.session = ? AND s.exam_id = ?
        ORDER BY r.name ASC
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $class, $session, $exam_type_id);
} else {
    $sql = "
        SELECT 
            r.reg_no, r.name, r.fname, r.mname, r.roll, r.class, r.section, r.session AS reg_session,
            s.*, 
            e.exam_type, e.session AS exam_session
        FROM registration r
        INNER JOIN `$table_name` s ON r.reg_no = s.reg_no AND r.session = s.session
        INNER JOIN exam_type e ON s.exam_id = e.id AND s.session = e.session
        WHERE r.class = ? AND r.section = ? AND r.session = ? AND s.exam_id = ?
        ORDER BY r.name ASC
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $class, $section, $session, $exam_type_id);
}

$stmt->execute();
$result = $stmt->get_result();
$marksheet = [];

if ($result->num_rows === 0) {
    die("<h4 style='text-align:center;color:red;'>No data found for given criteria!</h4>");
} else {
    while($row = $result->fetch_assoc()){
        $marksheet[] = $row;
    }
}

// -----------------------
// FPDF + FPDI PDF Generation
// -----------------------
$pdf = new Fpdi();
$pdf->SetAutoPageBreak(false);

// Load template
$pageCount = $pdf->setSourceFile(__DIR__ . "/pdf/marksheet.pdf");
$tplId = $pdf->importPage(1);
$size = $pdf->getTemplateSize($tplId);

// Loop through all students
$i = 1;
foreach($marksheet as $student){
    $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
    $pdf->useTemplate($tplId);

    // update print status
    $updateStmt = $conn->prepare("
        UPDATE `$table_name` 
        SET print_status = ?, 
        date_of_issue = IF(
            date_of_issue IS NULL 
            OR date_of_issue = '0000-00-00 00:00:00' 
            OR date_of_issue = '0000-00-00 00:00:00.000000', 
            ?, 
            date_of_issue
        ) 
        WHERE reg_no = ? AND session = ? AND exam_id = ?
    ");
    $printedMessage = "Printed";
    $issue_date = date('Y-m-d H:i:s');
    $updateStmt->bind_param("ssssi", $printedMessage,$issue_date, $student['reg_no'], $student['session'], $exam_type_id);
    $updateStmt->execute();
    $updateStmt->close();
    // -----------------------
    // Example: place student data on PDF
    // -----------------------
    $pdf->SetFont('Times','B',11);
    $pdf->SetTextColor(0,0,0);
    $pdf->SetXY(27, 5);
    $pdf->Cell(0, 10, $i++, 0, 1);

    $pdf->SetY(5);
    $pdf->Cell(0, 10, 'U-dise code : 10140300602', 0, 1, 'R');
    $pdf->SetY(10);
    $pdf->Cell(0, 10, 'Reg. No. - 21612012024723140814', 0, 1, 'R');

    $pdf->SetFont('Arial','B',10);
    $pdf->SetY(75);
    $pdf->Cell(0, 10, strtoupper('[ '. $exam_type .' ]'), 0, 1, 'C');
    
    $X_AXIS = 52;
    $Y_AXIS = 95;
    $pdf->SetFont('Arial','B',10);
    $pdf->SetTextColor(0,0,0);
    $pdf->SetXY($X_AXIS, $Y_AXIS);
    $pdf->Cell(0, 10, strtoupper($student['reg_no']), 0, 1);

    $pdf->SetXY($X_AXIS, $Y_AXIS + 5.3);
    $pdf->Cell(0, 10, strtoupper($student['name']), 0, 1);

    $pdf->SetXY($X_AXIS, $Y_AXIS + 10.5);
    $pdf->Cell(0, 10, strtoupper($student['fname']), 0, 1);

    $pdf->SetXY($X_AXIS + 100, $Y_AXIS);
    $pdf->Cell(0, 10, strtoupper($student['roll']), 0, 1);

    $pdf->SetXY($X_AXIS + 100, $Y_AXIS + 5.3);
    $pdf->Cell(0, 10, strtoupper($student['class']), 0, 1);

    $pdf->SetXY($X_AXIS + 100, $Y_AXIS + 10.5);
    $pdf->Cell(0, 10, strtoupper($student['session']), 0, 1);

    // class
    $X_AXIS = 15;
    $Y_AXIS = 138;
    $class = strtoupper(trim($student['class']));
    $class = str_replace(' ', '', $class);
    if(in_array($class, ['NURSERY','PLAY','KG1','KG2', 'LKG','UKG'])){
        $pdf->SetXY($X_AXIS, $Y_AXIS);
        $pdf->Cell(0, 10, strtoupper("HINDI"), '', 1, 'L');

        $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
        $pdf->Cell(0, 10, strtoupper("HANDCRAFT"), 0, 1);

        $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
        $pdf->Cell(0, 10, strtoupper("GAME"), 0, 1);

        $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
        $pdf->Cell(0, 10, strtoupper("G.K"), 0, 1);

        $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
        $pdf->Cell(0, 10, strtoupper("ENGLISH"), 0, 1);

        $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
        $pdf->Cell(0, 10, strtoupper("MATHEMATICS"), 0, 1);

        $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
        $pdf->Cell(0, 10, strtoupper("DRAWING"), 0, 1);
    }else if(in_array($class, ['1','2','3','4','5'])){
        $pdf->SetXY($X_AXIS, $Y_AXIS);
        $pdf->Cell(0, 10, strtoupper("HINDI"), 0, 1);

        $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
        $pdf->Cell(0, 10, strtoupper("HANDCRAFT"), 0, 1);

        $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
        $pdf->Cell(0, 10, strtoupper("GAME"), 0, 1);

        $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
        $pdf->Cell(0, 10, strtoupper("MORAL SCIENCE & G.K"), 0, 1);

        $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
        $pdf->Cell(0, 10, strtoupper("ENGLISH"), 0, 1);

        $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
        $pdf->Cell(0, 10, strtoupper("MATHEMATICS"), 0, 1);

        $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
        $pdf->Cell(0, 10, strtoupper("EVS"), 0, 1);

        $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
        $pdf->Cell(0, 10, strtoupper("COMPUTER"), 0, 1);

        if (!function_exists('hasMarks')) {
            function hasMarks($marks){
                if(empty($marks)) return false;

                if(preg_match('/Theory\s*(\d+)/i', $marks, $m1)){
                    if((int)$m1[1] > 0) return true;
                }
                if(preg_match('/Assignment\s*(\d+)/i', $marks, $m2)){
                    if((int)$m2[1] > 0) return true;
                }

                return false;
            }
        }

        $sanskritMarks = trim($student['sanskrit'] ?? '');
        $urduMarks = trim($student['urdu'] ?? '');

        $sanskritHas = hasMarks($sanskritMarks);
        $urduHas = hasMarks($urduMarks);

        if(!$sanskritHas && !$urduHas){
            $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
            $pdf->Cell(0, 10, strtoupper("SANSKRIT"), 0, 1);

            $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
            $pdf->Cell(0, 10, strtoupper("URDU"), 0, 1);
        }
        else if($sanskritHas && !$urduHas){
            $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
            $pdf->Cell(0, 10, strtoupper("SANSKRIT"), 0, 1);
        }
        else if($urduHas && !$sanskritHas){
            $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
            $pdf->Cell(0, 10, strtoupper("URDU"), 0, 1);
        }else{
            $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
            $pdf->Cell(0, 10, strtoupper("SANSKRIT"), 0, 1);

            $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
            $pdf->Cell(0, 10, strtoupper("URDU"), 0, 1);
        }
    }else if(in_array($class, ['6'])){
        $pdf->SetXY($X_AXIS, $Y_AXIS);
        $pdf->Cell(0, 10, strtoupper("HINDI"), 0, 1);

        $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
        $pdf->Cell(0, 10, strtoupper("HANDCRAFT"), 0, 1);

        $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
        $pdf->Cell(0, 10, strtoupper("GAME"), 0, 1);

        $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
        $pdf->Cell(0, 10, strtoupper("SOCIAL SCIENCE"), 0, 1);

        $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
        $pdf->Cell(0, 10, strtoupper("SCIENCE"), 0, 1);

        $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
        $pdf->Cell(0, 10, strtoupper("ENGLISH"), 0, 1);

        $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
        $pdf->Cell(0, 10, strtoupper("MATHEMATICS"), 0, 1);

        $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
        $pdf->Cell(0, 10, strtoupper("COMPUTER"), 0, 1);

        if (!function_exists('hasMarks')) {
            function hasMarks($marks){
                if(empty($marks)) return false;

                if(preg_match('/Theory\s*(\d+)/i', $marks, $m1)){
                    if((int)$m1[1] > 0) return true;
                }
                if(preg_match('/Assignment\s*(\d+)/i', $marks, $m2)){
                    if((int)$m2[1] > 0) return true;
                }

                return false;
            }
        }

        $sanskritMarks = trim($student['sanskrit'] ?? '');
        $urduMarks = trim($student['urdu'] ?? '');

        $sanskritHas = hasMarks($sanskritMarks);
        $urduHas = hasMarks($urduMarks);

        if(!$sanskritHas && !$urduHas){
            $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
            $pdf->Cell(0, 10, strtoupper("SANSKRIT"), 0, 1);

            $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
            $pdf->Cell(0, 10, strtoupper("URDU"), 0, 1);
        }
        else if($sanskritHas && !$urduHas){
            $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
            $pdf->Cell(0, 10, strtoupper("SANSKRIT"), 0, 1);
        }
        else if($urduHas && !$sanskritHas){
            $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
            $pdf->Cell(0, 10, strtoupper("URDU"), 0, 1);
        }else{
            $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
            $pdf->Cell(0, 10, strtoupper("SANSKRIT"), 0, 1);

            $pdf->SetXY($X_AXIS, $Y_AXIS +=7);
            $pdf->Cell(0, 10, strtoupper("URDU"), 0, 1);
        }
    }

    // Marks calculation
    $X_AXIS = 89;
    $Y_AXIS = 138;
    $class = strtoupper(trim($student['class']));
    $class = str_replace(' ', '', $class);
    if(in_array($class, ['NURSERY', 'PLAY', 'KG1', 'KG2', 'LKG', 'UKG'])){
        $subjectsFullMarks = [
            'hindi' => ['theory' => 100, 'assignment' => 0],
            'handcrafted' => ['theory' => 50, 'assignment' => 0],
            'game' => ['theory' => 50, 'assignment' => 0],
            'gk' => ['theory' => 80, 'assignment' => 20],
            'english' => ['theory' => 100, 'assignment' => 0],
            'math' => ['theory' => 100, 'assignment' => 0],
            'drowing' => ['theory' => 100, 'assignment' => 0]
        ];
        $grandTotal = 0;
        $subjectCount = count($subjectsFullMarks);
        foreach($subjectsFullMarks as $subject => $fullMarks){
            $marksText = $student[$subject] ?? '';
            preg_match('/Theory\s*(\d+)/', $marksText, $theoryMatch);
            $theoryMarks = isset($theoryMatch[1]) ? $theoryMatch[1] : 0;
            preg_match('/Assignment\s*(\d+)/', $marksText, $assignmentMatch);
            $assignmentMarks = isset($assignmentMatch[1]) ? $assignmentMatch[1] : 0;
            $totalObtained = $theoryMarks + $assignmentMarks;
            $grandTotal += $totalObtained;
            $fullMarksEach = $fullMarks['theory'] + $fullMarks['assignment'];
            $percentage = ($totalObtained / $fullMarksEach) * 100;
            if($percentage >= 75 && $percentage <= 100) $grade = 'A+';
            else if($percentage >= 60 && $percentage < 75) $grade = 'B+';
            else $grade = 'C+';
            $passMarksSubject = round(( $fullMarksEach * 30 ) / 100);

            $colWidths = [7, 33, 5, 34, 2, 33, 5];
            $pdf->SetXY($X_AXIS - 15, $Y_AXIS);
            $pdf->Cell($colWidths[0], 8, $fullMarks['theory'], 0, 0, 'C');
            $pdf->Cell($colWidths[1], 8, ($fullMarks['assignment'] == 0 ? 'N.A' : $fullMarks['assignment']), 0, 0, 'C');
            $pdf->Cell($colWidths[2], 8, ($passMarksSubject == 0 ? 'N.A' : $passMarksSubject), 0, 0, 'C');
            $pdf->Cell($colWidths[3], 8, $theoryMarks, 0, 0, 'C');
            $pdf->Cell($colWidths[4], 8, ($assignmentMarks == 0 ? 'N.A' : $assignmentMarks), 0, 0, 'C');
            
            if($totalObtained < $passMarksSubject){
                $pdf->Cell($colWidths[5], 8, $totalObtained .' F', 0, 0, 'C');
            }else{
                $pdf->Cell($colWidths[5], 8, $totalObtained, 0, 0, 'C');
            }
            $pdf->Cell($colWidths[6], 8, $grade, 0, 1, 'C');
            $Y_AXIS += 7    ;
        }
        $overallFullMarks = 0;
        foreach($subjectsFullMarks as $fullMarks){
            $overallFullMarks += $fullMarks['theory'] + $fullMarks['assignment'];
        }
        $passmarks = ($overallFullMarks * 30) / 100;
        $overallPercentage = ($grandTotal / $overallFullMarks) * 100;
        if($overallPercentage >= 75 && $overallPercentage <= 100){
            $overallgrade = 'A+';
            $result = 'Pass';
        }else if($overallPercentage >= 60 && $overallPercentage < 75){
            $overallgrade = 'B+';
            $result = 'Pass';
        }else{
            $overallgrade = 'C+';
            $result = 'Pass';
        }

        $X_AXIS = 40;
        $Y_AXIS = 231.5;
        $pdf->SetXY($X_AXIS, $Y_AXIS);
        $pdf->Cell(0, 10, $overallFullMarks, 0, 1);
        $pdf->SetXY($X_AXIS + 73, $Y_AXIS);
        $pdf->Cell(0, 10, number_format($passmarks, 0), 0, 1);
        $pdf->SetXY($X_AXIS + 141, $Y_AXIS);
        $pdf->Cell(0, 10, $grandTotal, 0, 1);

        $monthYears = $student['date_time'];
        $timestamp = strtotime($monthYears);
        $monthName = date("F", $timestamp);
        $year = date("Y", $timestamp);
        $fullname = $monthName.' '.$year;
        $pdf->SetXY($X_AXIS - 10, $Y_AXIS + 22.8);
        $pdf->Cell(0, 10, $fullname, 0, 1);
        $pdf->SetXY($X_AXIS + 49, $Y_AXIS + 22.8);
        $pdf->Cell(0, 10, $result, 0, 1);
        $pdf->SetXY($X_AXIS + 76, $Y_AXIS + 22.8);
        $pdf->Cell(0, 10, number_format($overallPercentage, 2) . '%', 0, 1);
        $pdf->SetXY($X_AXIS + 140, $Y_AXIS + 22.8);
        $pdf->Cell(0, 10, $overallgrade, 0, 1);

        $pdf->SetXY($X_AXIS-8, $Y_AXIS + 50.2);
        $issue = $student['date_of_issue'];
        if (!empty($issue) && $issue !== '0000-00-00 00:00:00.000000' && $issue !== '0000-00-00 00:00:00') {
            $dateofissue = date('d-m-Y', strtotime($issue));
        } else {
            $dateofissue = ''; // leave blank if invalid
        }
        $pdf->Cell(0, 10, $dateofissue, 0, 1);
        // $sign = 'img/sign.png';
        // if(file_exists($sign)){
        //     $pdf->Image($sign, $X_AXIS + 55, $Y_AXIS + 42, 20, 15);
        // }
    }else if(in_array($class, ['1','2','3','4','5'])){
        $subjectsFullMarks = [
            'hindi' => ['theory' => 100, 'assignment' => 0],
            'handcrafted' => ['theory' => 50, 'assignment' => 0],
            'game' => ['theory' => 50, 'assignment' => 0],
            'naitik_shiksha_and_samayanye_gyan' => ['theory' => 100, 'assignment' => 0],
            'english' => ['theory' => 100, 'assignment' => 0],
            'math' => ['theory' => 100, 'assignment' => 0],
            'evs' => ['theory' => 80, 'assignment' => 20],
            'computer' => ['theory' => 80, 'assignment' => 20],
            'sanskrit' => ['theory' => 100, 'assignment' => 0],
            'urdu' => ['theory' => 100, 'assignment' => 0]
        ];
        if($sanskritHas && !$urduHas){
            unset($subjectsFullMarks['urdu']);
        }else if($urduHas && !$sanskritHas){
            unset($subjectsFullMarks['sanskrit']);
        }
        $grandTotal = 0;
        $subjectCount = count($subjectsFullMarks);
        foreach($subjectsFullMarks as $subject => $fullMarks){
            $marksText = $student[$subject] ?? '';
            preg_match('/Theory\s*(\d+)/', $marksText, $theoryMatch);
            $theoryMarks = isset($theoryMatch[1]) ? $theoryMatch[1] : 0;
            preg_match('/Assignment\s*(\d+)/', $marksText, $assignmentMatch);
            $assignmentMarks = isset($assignmentMatch[1]) ? $assignmentMatch[1] : 0;
            $totalObtained = $theoryMarks + $assignmentMarks;
            $grandTotal += $totalObtained;
            $fullMarksEach = $fullMarks['theory'] + $fullMarks['assignment'];
            $percentage = ($totalObtained / $fullMarksEach) * 100;
            if($percentage >= 75 && $percentage <= 100) $grade = 'A+';
            else if($percentage >= 60 && $percentage < 75) $grade = 'B+';
            else $grade = 'C+';

            $passMarksSubject = round(( $fullMarksEach * 30 ) / 100);
            
            $colWidths = [7, 33, 5, 33, 4, 31, 7];
            $pdf->SetXY($X_AXIS - 15, $Y_AXIS);
            $pdf->Cell($colWidths[0], 8, $fullMarks['theory'], 0, 0, 'C');
            $pdf->Cell($colWidths[1], 8, ($fullMarks['assignment'] == 0 ? 'N.A' : $fullMarks['assignment']), 0, 0, 'C');
            $pdf->Cell($colWidths[2], 8, ($passMarksSubject == 0 ? 'N.A' : $passMarksSubject), 0, 0, 'C');
            $pdf->Cell($colWidths[3], 8, $theoryMarks, 0, 0, 'C');
            $pdf->Cell($colWidths[4], 8, ($assignmentMarks == 0 ? 'N.A' : $assignmentMarks), 0, 0, 'C');
            if($totalObtained < $passMarksSubject){
                $pdf->Cell($colWidths[5], 8, $totalObtained .' F', 0, 0, 'C');
            }else{
                $pdf->Cell($colWidths[5], 8, $totalObtained, 0, 0, 'C');
            }
            $pdf->Cell($colWidths[6], 8, $grade, 0, 1, 'C');
            $Y_AXIS += 7;
        }
        $overallFullMarks = 0;
        foreach($subjectsFullMarks as $fullMarks){
            $overallFullMarks += $fullMarks['theory'] + $fullMarks['assignment'];
        }
        $passmarks = ($overallFullMarks * 30) / 100;
        $overallPercentage = ($grandTotal / $overallFullMarks) * 100;
        if($overallPercentage >= 75 && $overallPercentage <= 100){
            $overallgrade = 'A+';
            $result = 'Pass';
        }else if($overallPercentage >= 60 && $overallPercentage < 75){
            $overallgrade = 'B+';
            $result = 'Pass';
        }else{
            $overallgrade = 'C+';
            $result = 'Pass';
        }

        $X_AXIS = 40;
        $Y_AXIS = 231.5;
        $pdf->SetXY($X_AXIS, $Y_AXIS);
        $pdf->Cell(0, 10, $overallFullMarks, 0, 1);
        $pdf->SetXY($X_AXIS + 73, $Y_AXIS);
        $pdf->Cell(0, 10, number_format($passmarks, 0), 0, 1);
        $pdf->SetXY($X_AXIS + 141, $Y_AXIS);
        $pdf->Cell(0, 10, $grandTotal, 0, 1);

        $monthYears = $student['date_time'];
        $timestamp = strtotime($monthYears);
        $monthName = date("F", $timestamp);
        $year = date("Y", $timestamp);
        $fullname = $monthName.' '.$year;
        $pdf->SetXY($X_AXIS - 10, $Y_AXIS + 22.8);
        $pdf->Cell(0, 10, $fullname, 0, 1);
        $pdf->SetXY($X_AXIS + 49, $Y_AXIS + 22.8);
        $pdf->Cell(0, 10, $result, 0, 1);
        $pdf->SetXY($X_AXIS + 76, $Y_AXIS + 22.8);
        $pdf->Cell(0, 10, number_format($overallPercentage, 2) . '%', 0, 1);
        $pdf->SetXY($X_AXIS + 140, $Y_AXIS + 22.8);
        $pdf->Cell(0, 10, $overallgrade, 0, 1);

        $pdf->SetXY($X_AXIS-8, $Y_AXIS + 50.2);
        $issue = $student['date_of_issue'];
        if (!empty($issue) && $issue !== '0000-00-00 00:00:00.000000' && $issue !== '0000-00-00 00:00:00') {
            $dateofissue = date('d-m-Y', strtotime($issue));
        } else {
            $dateofissue = ''; // leave blank if invalid
        }
        $pdf->Cell(0, 10, $dateofissue, 0, 1);
        // $sign = 'img/sign.png';
        // if(file_exists($sign)){
        //     $pdf->Image($sign, $X_AXIS + 55, $Y_AXIS + 41, 20, 15);
        // }
    }else if(in_array($class, ['6'])){
        $subjectsFullMarks = [
            'hindi' => ['theory' => 100, 'assignment' => 0],
            'handcrafted' => ['theory' => 50, 'assignment' => 0],
            'game' => ['theory' => 50, 'assignment' => 0],
            'sst' => ['theory' => 80, 'assignment' => 20],
            'science' => ['theory' => 80, 'assignment' => 20],
            'english' => ['theory' => 100, 'assignment' => 0],
            'math' => ['theory' => 100, 'assignment' => 0],
            'computer' => ['theory' => 80, 'assignment' => 20],
            'sanskrit' => ['theory' => 100, 'assignment' => 0],
            'urdu' => ['theory' => 100, 'assignment' => 0]
        ];
        if($sanskritHas && !$urduHas){
            unset($subjectsFullMarks['urdu']);
        }else if($urduHas && !$sanskritHas){
            unset($subjectsFullMarks['sanskrit']);
        }
        $grandTotal = 0;
        $subjectCount = count($subjectsFullMarks);
        foreach($subjectsFullMarks as $subject => $fullMarks){
            $marksText = $student[$subject] ?? '';
            preg_match('/Theory\s*(\d+)/', $marksText, $theoryMatch);
            $theoryMarks = isset($theoryMatch[1]) ? $theoryMatch[1] : 0;
            preg_match('/Assignment\s*(\d+)/', $marksText, $assignmentMatch);
            $assignmentMarks = isset($assignmentMatch[1]) ? $assignmentMatch[1] : 0;
            $totalObtained = $theoryMarks + $assignmentMarks;
            $grandTotal += $totalObtained;
            $fullMarksEach = $fullMarks['theory'] + $fullMarks['assignment'];
            $percentage = ($totalObtained / $fullMarksEach) * 100;
            if($percentage >= 75 && $percentage <= 100) $grade = 'A+';
            else if($percentage >= 60 && $percentage < 75) $grade = 'B+';
            else $grade = 'C+';

            $passMarksSubject = round(( $fullMarksEach * 30 ) / 100);
            
            $colWidths = [7, 33, 5, 33, 4, 31, 7];
            $pdf->SetXY($X_AXIS - 15, $Y_AXIS);
            $pdf->Cell($colWidths[0], 8, $fullMarks['theory'], 0, 0, 'C');
            $pdf->Cell($colWidths[1], 8, ($fullMarks['assignment'] == 0 ? 'N.A' : $fullMarks['assignment']), 0, 0, 'C');
            $pdf->Cell($colWidths[2], 8, ($passMarksSubject == 0 ? 'N.A' : $passMarksSubject), 0, 0, 'C');
            $pdf->Cell($colWidths[3], 8, $theoryMarks, 0, 0, 'C');
            $pdf->Cell($colWidths[4], 8, ($assignmentMarks == 0 ? 'N.A' : $assignmentMarks), 0, 0, 'C');
            if($totalObtained < $passMarksSubject){
                $pdf->Cell($colWidths[5], 8, $totalObtained .' F', 0, 0, 'C');
            }else{
                $pdf->Cell($colWidths[5], 8, $totalObtained, 0, 0, 'C');
            }
            $pdf->Cell($colWidths[6], 8, $grade, 0, 1, 'C');
            $Y_AXIS += 7    ;
        }
        $overallFullMarks = 0;
        foreach($subjectsFullMarks as $fullMarks){
            $overallFullMarks += $fullMarks['theory'] + $fullMarks['assignment'];
        }
        $passmarks = ($overallFullMarks * 30) / 100;
        $overallPercentage = ($grandTotal / $overallFullMarks) * 100;
        if($overallPercentage >= 75 && $overallPercentage <= 100){
            $overallgrade = 'A+';
            $result = 'Pass';
        }else if($overallPercentage >= 60 && $overallPercentage < 75){
            $overallgrade = 'B+';
            $result = 'Pass';
        }else{
            $overallgrade = 'C+';
            $result = 'Pass';
        }

        $X_AXIS = 40;
        $Y_AXIS = 231.5;
        $pdf->SetXY($X_AXIS, $Y_AXIS);
        $pdf->Cell(0, 10, $overallFullMarks, 0, 1);
        $pdf->SetXY($X_AXIS + 73, $Y_AXIS);
        $pdf->Cell(0, 10, number_format($passmarks, 0), 0, 1);
        $pdf->SetXY($X_AXIS + 141, $Y_AXIS);
        $pdf->Cell(0, 10, $grandTotal, 0, 1);

        $monthYears = $student['date_time'];
        $timestamp = strtotime($monthYears);
        $monthName = date("F", $timestamp);
        $year = date("Y", $timestamp);
        $fullname = $monthName.' '.$year;
        $pdf->SetXY($X_AXIS - 10, $Y_AXIS + 22.8);
        $pdf->Cell(0, 10, $fullname, 0, 1);
        $pdf->SetXY($X_AXIS + 49, $Y_AXIS + 22.8);
        $pdf->Cell(0, 10, $result, 0, 1);
        $pdf->SetXY($X_AXIS + 76, $Y_AXIS + 22.8);
        $pdf->Cell(0, 10, number_format($overallPercentage, 2) . '%', 0, 1);
        $pdf->SetXY($X_AXIS + 140, $Y_AXIS + 22.8);
        $pdf->Cell(0, 10, $overallgrade, 0, 1);

        $pdf->SetXY($X_AXIS-8, $Y_AXIS + 50.2);
        $issue = $student['date_of_issue'];
        if (!empty($issue) && $issue !== '0000-00-00 00:00:00.000000' && $issue !== '0000-00-00 00:00:00') {
            $dateofissue = date('d-m-Y', strtotime($issue));
        } else {
            $dateofissue = ''; // leave blank if invalid
        }
        $pdf->Cell(0, 10, $dateofissue, 0, 1);
        // $sign = 'img/sign.png';
        // if(file_exists($sign)){
        //     $pdf->Image($sign, $X_AXIS + 55, $Y_AXIS + 41, 20, 15);
        // }
    }
}
// -----------------------
// Output PDF to browser
// -----------------------
$pdf->Output('I', 'Marksheet.pdf');

?>
