<?php
date_default_timezone_set('Asia/Kolkata');
require __DIR__ . '/api/login/check_auth.php';
require __DIR__ . '/api/login/auth.php';

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");
$claims = require_auth(['admin', 'accountant', 'student']);
$role = $claims['role'];
$role_id = $claims['role_id'];
$student_reg = $conn->prepare("SELECT reg_no FROM registration WHERE reg_no = ?");
$student_reg->bind_param('s', $role_id);
$student_reg->execute();
$student_regId = $student_reg->get_result()->fetch_assoc();
$reg_no = $student_regId['reg_no'] ?? null;

include 'sql/config.php';
include 'include/header.php';
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$current_date = date('Y-m-d');
if (in_array($role, ['admin', 'accountant'], true)) {
    $query = $conn->prepare(
        "
        SELECT r.reg_no, r.name, r.fname,r.mobile, r.class, r.section, r.roll, r.session,
                     p.invoice_no,p.date_and_time, p.month_year, p.total_amount, p.paid_amount, p.paid_by
              FROM registration r
              INNER JOIN tbl_payments p ON r.reg_no = p.reg_no AND r.session = p.session WHERE DATE(p.date_and_time) = ?"
    );
    $query->bind_param('s', $current_date);
}elseif($role === 'student'){
    $query = $conn->prepare(
        "
        SELECT r.reg_no, r.name, r.fname,r.mobile, r.class, r.section, r.roll, r.session,
                     p.invoice_no,p.date_and_time, p.month_year, p.total_amount, p.paid_amount, p.paid_by
              FROM registration r
              INNER JOIN tbl_payments p ON r.reg_no = p.reg_no AND r.session = p.session WHERE DATE(p.date_and_time) = ? AND p.reg_no = ?"
    );
    $query->bind_param('ss', $current_date,$reg_no);
}

$query->execute();
$result = $query->get_result();
$data = [];
$total_paid = 0;
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
        $total_paid += $row['paid_amount'];
    }
}
?>

<header>
    <?php include 'include/navbar.php'; ?>
</header>

<main>
    <section>
        <div class="container-fluid mt-3">
            <div class="row">
                <div class="col-12">
                    <div class="home-title">
                        <a href="" style="font-size: 25px; border-right: 0.1px solid #313131; padding-right: 20px;">Dashboard</a>
                        <a href="javascript:void(0)" style="margin-left: 20px; font-family: 'Exo 2';"><i class="fas fa-chart-bar" style="padding-right: 5px;"></i> Payment Reports Panel</a>
                        <span style="margin-left: 7px; margin-right: 7px; font-weight: 200; font-family: 'Exo 2';"><i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></span><span> Today's Collections Reports</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 whole-section">
                    <div class="student-view">
                        <p>Total Paid Amount - <span><b><?= date('d-m-Y'); ?></b></span> : <b><span style="color: #4300ff;">[ <?= number_format($total_paid, 2); ?> ]</span></b></p>
                        <div class="title-area-collection">
                            <div class="table-responsive">
                                <table id="example" class="display table-responsive nowrap table-bordered" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Invoice</th>
                                            <th>Reg. No.</th>
                                            <th>Name</th>
                                            <th>Father</th>
                                            <th>Mobile</th>
                                            <th>Class</th>
                                            <th>Session</th>
                                            <th>Date & Time</th>
                                            <th>Total Amount</th>
                                            <th>Paid</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        foreach ($data as $row) {
                                        ?>
                                            <tr>
                                                <td><?php echo $row['invoice_no']; ?></td>
                                                <td><?php echo $row['reg_no']; ?></td>
                                                <td><?php echo $row['name']; ?></td>
                                                <td><?php echo $row['fname']; ?></td>
                                                <td>
                                                    <?php
                                                    if (empty($row['mobile']) || $row['mobile'] == '0') {
                                                        echo "<span class='badge badge-outline-warning'>Not Mentioned</span>";
                                                    } else {
                                                        echo $row['mobile'];
                                                    }
                                                    ?>
                                                </td>
                                                <td><span style="text-transform: uppercase;"><?php echo $row['class']; ?></span></td>
                                                <td><?php echo $row['session']; ?></td>
                                                <td><?php
                                                    $date = $row['date_and_time'];
                                                    $org_date = date('d-m-Y H:i:s A', strtotime($date));
                                                    echo $org_date;
                                                    ?>
                                                </td>
                                                <td><?php echo number_format($row['total_amount'], 2); ?></td>
                                                <td><?php echo number_format($row['paid_amount'], 2); ?></td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
include 'include/footer.php';
?>