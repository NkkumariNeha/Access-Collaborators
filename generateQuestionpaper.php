<?php
require __DIR__ . '/api/login/check_auth.php';
require __DIR__ . '/api/login/auth.php';

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");
$claims = require_auth(['admin', 'examination executive']);

require __DIR__ . '/vendor/autoload.php';
include 'sql/config.php';

date_default_timezone_set('Asia/Kolkata');

// ✅ Get Question Paper Record by ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $fetch = $conn->prepare("SELECT * FROM tbl_question_paper WHERE id = ?");
    $fetch->bind_param('i', $id);
    $fetch->execute();
    $result = $fetch->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        die("Invalid Question Paper ID");
    }
} else {
    die("No Question Paper ID provided");
}

use Mpdf\Mpdf;

$mpdf = new Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'margin_top' => 10,
    'margin_bottom' => 10,
    'margin_left' => 10,
    'margin_right' => 10,
    'default_font' => 'dejavusans'
]);
$mpdf->SetHTMLHeader('
<div style="position: absolute; top: 5mm; left: 5mm; right: 5mm; bottom: 5mm; border: 3px double #000;"></div>
', 'O', true);
$html = '
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Question Paper</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600&family=Raleway:wght@500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
<style>
    @page {
        margin: 0;
    }
    body {
        font-family: DejaVu Sans, sans-serif;
        margin: 0;
        padding: 0;
    }
    .page-border {
        position: absolute;
        top: 5mm;
        left: 5mm;
        right: 5mm;
        bottom: 5mm;
        border: 3px double #000;
        padding: 20px;
        box-sizing: border-box;
    }
    .header-table {
        width: 100%;
        border-collapse: collapse;
    }
    .header-table td {
        vertical-align: top;
    }
    .school-info {
        text-align: right;
        font-family: "Poppins", sans-serif;
        line-height: 1.5;
    }
    .school-info h3 {
        margin: 0 0 10px 0;
        font-size: 20px;
        font-family: "Raleway", sans-serif;
        font-weight: bold;
        line-height: 1.2;
    }
    .school-info p {
        margin: 10px 0!important;
        font-size: 15px!important;
    }
    .school-info p:last-child {
        margin-top: 12px;
        font-weight: 600;
        color: #00a8ff;
    }
    hr {
        border: none;
        border-top: 5px solid #000;
        margin: 3px 0;
    }
    .exam-details td {
        font-size: 12px;
        padding: 3px 0;
    }
    .question-text {
        font-size: 18px!important;
        line-height: 1.6;
        font-family: DejaVu Sans, sans-serif;
    }
</style>
</head>
<body>
<div class="page-border">
    <table class="header-table">
        <tr>
            <td class="logo">
                <img src="img/logo.png" alt="Logo" style="width:90px; height:85px; object-fit:contain;">
            </td>
            <td class="school-info">
                <h3 style="text-transform: uppercase;">Model Public School</h3>
                <p>Address : Main Road Sonho Chowk, Sonho Saran</p>
                <p style="text-transform: uppercase; color: #010490; font-weight: bold;">' . htmlspecialchars($row["exam_type"]) . '</p>
            </td>
        </tr>
    </table>
    <hr><hr>
    <table class="exam-details" style="width:100%;">
        <tr>
            <td style="text-transform: uppercase;"><b>CLASS :</b> ' . htmlspecialchars($row["class"]) . '</td>
            <td style="text-align:right; text-transform: uppercase;"><b>SECTION :</b> ' . htmlspecialchars($row["section"]) . '</td>
        </tr>
        <tr>
            <td><b>Subject :</b> ' . htmlspecialchars($row["subject"]) . '</td>
            <td style="text-align:right;"><b>Full Marks :</b> ' . htmlspecialchars($row["full_marks"]) . '</td>
        </tr>
        <tr>
            <td><b>Time :</b> ' . htmlspecialchars($row["time"]) . ' Hours</td>
            <td style="text-align:right;"><b>Date of Examination :</b> ' . date("d-m-Y", strtotime($row["date_of_examination"])) . '</td>
        </tr>
    </table>
    <hr><hr>
    <p class="question-text">
        ' . $row["question"] . '
    </p>
</div>
</body>
</html>
';
$mpdf->WriteHTML($html);
$mpdf->Output('QuestionPaper.pdf', 'I');
exit;
?>
