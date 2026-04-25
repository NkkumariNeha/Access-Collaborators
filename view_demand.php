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

if (isset($_GET['demand_id']) && isset($_GET['month_year'])) {
    $demand_id = $_GET['demand_id'];
    $month_year = urldecode($_GET['month_year']);
}
if (in_array($role, ['admin', 'accountant'], true)) {
    $sql = $conn->prepare("
        SELECT 
            tbl_payments.*,
            tbl_demand.session AS demand_session,
            tbl_demand.month_year AS demand_month_year
        FROM tbl_payments
        INNER JOIN tbl_demand 
            ON tbl_payments.demand_id = tbl_demand.id 
            AND tbl_payments.month_year = tbl_demand.month_year
        WHERE tbl_payments.demand_id = ? 
        AND tbl_payments.month_year = ? 
    ");
    $sql->bind_param('is', $demand_id, $month_year);
} elseif ($role === 'student') {
    $sql = $conn->prepare("
        SELECT 
            tbl_payments.*,
            tbl_demand.session AS demand_session,
            tbl_demand.month_year AS demand_month_year
        FROM tbl_payments
        INNER JOIN tbl_demand 
            ON tbl_payments.demand_id = tbl_demand.id 
            AND tbl_payments.month_year = tbl_demand.month_year
        WHERE tbl_payments.demand_id = ? 
        AND tbl_payments.month_year = ? AND tbl_payments.reg_no = ?
    ");
    $sql->bind_param('iss', $demand_id, $month_year, $reg_no);
}

$sql->execute();
$result = $sql->get_result();
$data = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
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
                <div class="col-12 col-lg-5 col-md-12">
                    <div class="home-title">
                        <a href="" style="font-size: 25px; border-right: 0.1px solid #313131; padding-right: 20px;">Dashboard</a>
                        <a href="javascript:void(0)" style="margin-left: 20px; font-family: 'Exo 2';"><i class="fas fa-rupee-sign" style="padding-right: 5px;"></i> Account Panel</a>
                        <span style="margin-left: 7px; margin-right: 7px; font-weight: 200; font-family: 'Exo 2';"><i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></span><span> Invoice and Reports</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="student-view">
                        <!-- <a href="invoice-reports"><button type="button" class="btn btn-primary" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem; background-color: #091057;">Back</button></a> -->
                        <div class="title-area">
                            <?php
                            if (in_array($role, ['admin', 'accountant'], true)) {
                                $fetch = $conn->prepare("
                                    SELECT 
                                    registration.*,
                                    tbl_demand.student_id,
                                    tbl_demand.reg_no,
                                    tbl_demand.month_year
                                    FROM tbl_demand INNER JOIN registration ON registration.id = tbl_demand.student_id AND registration.reg_no = tbl_demand.reg_no
                                    WHERE tbl_demand.id = ?
                                ");
                                $fetch->bind_param('i', $demand_id);
                            } elseif ($role === 'student') {
                                $fetch = $conn->prepare("
                                    SELECT 
                                    registration.*,
                                    tbl_demand.student_id,
                                    tbl_demand.reg_no,
                                    tbl_demand.month_year
                                    FROM tbl_demand INNER JOIN registration ON registration.id = tbl_demand.student_id AND registration.reg_no = tbl_demand.reg_no
                                    WHERE tbl_demand.id = ? AND tbl_demand.reg_no = ?
                                ");
                                $fetch->bind_param('is', $demand_id, $reg_no);
                            }

                            $fetch->execute();
                            $fetch_result = $fetch->get_result();
                            if ($fetch_result->num_rows > 0) {
                                $row_fetch = $fetch_result->fetch_assoc();
                            } else {
                                die("Unauthorized access!");
                            }
                            ?>
                            <h5 style="font-size: 17px; padding-top: 3px;">
                                Month - [ <?= $row_fetch['month_year']; ?> ]
                            </h5>
                            <span>
                                Name - <?= ucwords($row_fetch['name']); ?>
                            </span>
                            <span>
                                Reg. No. - <?= $row_fetch['reg_no']; ?>
                            </span>
                            <span>
                                Session - <?= $row_fetch['session']; ?>
                            </span>
                        </div>
                        <div class="table-responsive">
                            <table id="example" class="display table-responsive nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Sno.</th>
                                        <th>INV. No</th>
                                        <th>Date and Time</th>
                                        <th>Total</th>
                                        <th>Advance Month</th>
                                        <th>Advance Amount</th>
                                        <th>Discount</th>
                                        <th>Grand Total</th>
                                        <th>Paid</th>
                                        <th>Dues</th>
                                        <th>Paid By</th>
                                        <?php
                                        if (count($data) > 0) {
                                            $paidBy = $data[0]['paid_by'];
                                            if ($paidBy == 'online') {
                                                echo '<th>Transaction Id</th>';
                                            } elseif ($paidBy == 'cash') {
                                                echo '<th>Reference</th>';
                                            } elseif ($paidBy == 'check') {
                                                echo '<th>Check No.</th>';
                                            }
                                        }
                                        ?>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($data as $row) {
                                    ?>
                                        <tr>
                                            <td><?= $i++; ?></td>
                                            <td><?= $row['invoice_no']; ?></td>
                                            <td>
                                                <?php
                                                $date = $row['date_and_time'];
                                                $org_date = date('d-m-Y h:i:s A', strtotime($date));
                                                echo $org_date;
                                                ?>
                                            </td>
                                            <td><?= number_format($row['total_amount'], 2); ?></td>
                                            <td>
                                                <?php
                                                if (!empty($row['no_of_advance_month']) || $row['no_of_advance_month'] != 0) {
                                                    echo $row['no_of_advance_month'];
                                                } else {
                                                    echo '0';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                if (!empty($row['advance_amount']) || $row['advance_amount'] != 0) {
                                                    echo number_format($row['advance_amount'], 2);
                                                } else {
                                                    echo '0.00';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                if (!empty($row['discount_amount']) || $row['discount_amount'] != 0) {
                                                    echo number_format($row['discount_amount'], 2);
                                                } else {
                                                    echo '0.00';
                                                }
                                                ?>
                                            </td>
                                            <td><?php echo number_format($row['grant_total'], 2); ?></td>
                                            <td><?php echo number_format($row['paid_amount'], 2); ?></td>
                                            <td>
                                                <?php
                                                echo number_format($row['rest_dues'], 2);
                                                ?>
                                            </td>
                                            <td><?= $row['paid_by']; ?></td>
                                            <?php
                                            if ($row['paid_by'] == 'online') {
                                                echo '<td>' . $row['transaction_id'] . '</td>';
                                            } else if ($row['paid_by'] == 'cash') {
                                                echo '<td>' . $row['payment_by'] . '</td>';
                                            } else if ($row['paid_by'] == 'check') {
                                                echo '<td>' . $row['check_no'] . '</td>';
                                            }
                                            ?>
                                            <td>
                                                <?php if (in_array($role, ['admin', 'accountant', 'student'], true)) : ?>
                                                    <?php if (in_array($role, ['admin', 'accountant'], true)) : ?>
                                                        <a href="#?=<?php echo $row['id']; ?>"><span class="badge rounded-pill text-bg-primary"><i class="bi bi-pencil-square"></i> Edit</span></a><br>
                                                    <?php endif; ?>
                                                    <a href="print-reciept.php?invoice_no=<?php echo $row['invoice_no']; ?>"><span class="badge rounded-pill text-bg-danger"><i class="bi bi-cloud-arrow-down"></i> Download Receipt</span></a>
                                                <?php endif; ?>
                                            </td>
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
    </section>
</main>

<?php
include 'include/footer.php';
?>