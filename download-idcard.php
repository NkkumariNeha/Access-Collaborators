<?php
require 'sql/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $class = mysqli_real_escape_string($conn, $_POST['class']);
    $section = mysqli_real_escape_string($conn, $_POST['section']);
    $session = mysqli_real_escape_string($conn, $_POST['session']);

    $sql = "SELECT r.reg_no, r.mobile, r.image FROM tbl_fees f JOIN registration r ON f.reg_no = r.reg_no WHERE f.status = 1 AND r.class = '$class' AND r.session = '$session'";

    if ($section != "all") {
        $sql .= " AND r.section = '$section'";
    }

    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {

        require('fpdf/fpdf.php');
        $pdf = new FPDF('P', 'mm', [54, 86]);
        $pdf->SetAutoPageBreak(false);

        while ($row = mysqli_fetch_assoc($result)) {

            $reg_no = $row['reg_no'];
            $check = mysqli_query($conn, "SELECT * FROM tbl_idcard WHERE reg_no='$reg_no' AND session='$session'");

            if (mysqli_num_rows($check) == 0) {
                mysqli_query($conn, "INSERT INTO tbl_idcard (reg_no, session, print_status, created_at) VALUES ('$reg_no', '$session', 1, NOW())");
            } else {
                mysqli_query($conn, "UPDATE tbl_idcard SET print_status = 1, updated_at = NOW() WHERE reg_no='$reg_no' AND session='$session'");
            }

            // ===== PDF DESIGN =====
            $pdf->AddPage();
            $pdf->Image('fpdf/id_card/ID_Card_page.jpg', 0, 0, 54, 86);

            $pdf->SetFont('Arial', 'B', 7);

            $pdf->SetXY(17, 55.7);
            $pdf->Cell(25, 4, $row['reg_no'], 0, 1, 'L');

            $pdf->SetXY(17, 59.5);
            $pdf->Cell(25, 4, $row['mobile'], 0, 1, 'L');

            $pdf->SetXY(17, 63.5);
            $pdf->Cell(25, 4, $session, 0, 1, 'L');

            $imagePath = __DIR__ . '/uploads/' . $row['image'];
            $defaultImage = __DIR__ . '/uploads/office-man.png';

            if (!empty($row['image']) && file_exists($imagePath)) {
                $pdf->Image($imagePath, 19, 19, 16, 14);
            } else {
                $pdf->Image($defaultImage, 19, 19, 16, 14);
            }
        }

        $pdf->Output("I", "ID_Cards.pdf");
        exit;

    } else {
        echo "No Data Found";
    }
}
?>