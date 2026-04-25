<?php
date_default_timezone_set('Asia/Kolkata');
require __DIR__ . '/api/login/check_auth.php';
require __DIR__ . '/api/login/auth.php';

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");
$claims = require_auth(['admin', 'admission executive']);
$role   = $claims['role'];
$role_id = $claims['role_id'];
$student_reg = $conn->prepare("SELECT reg_no FROM registration WHERE reg_no = ?");
$student_reg->bind_param('s', $role_id);
$student_reg->execute();
$student_regId = $student_reg->get_result()->fetch_assoc();
$reg_no = $student_regId['reg_no'] ?? null;

include 'sql/config.php';
include 'include/header.php';
$month = date('n');
$year = date('Y');
// if ($month >= 4) {
//     $current_session = $year . '-' . substr($year + 1, -2);
// } else {
//     $current_session = ($year - 1) . '-' . substr($year, -2);
// }
if (in_array($role, ['admin', 'admission executive'], true)) {
    $fetch = $conn->prepare("SELECT * FROM registration WHERE status = 2");
}elseif($role === 'student'){
    $fetch = $conn->prepare("SELECT * FROM registration WHERE status = 2 AND reg_no = ?");
    $fetch->bind_param('s',$reg_no);
}else{
    http_response_code(403);
    exit('Unauthorized role');
}

$fetch->execute();
$result = $fetch->get_result();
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
                        <a href="javascript:void(0)" style="margin-left: 20px; font-family: 'Exo 2';"><i class="fas fa-user" style="padding-right: 5px;"></i> Student Panel </a>
                        <span style="margin-left: 7px; margin-right: 7px; font-weight: 200; font-family: 'Exo 2';"><i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></span><span> Suspended Students</span>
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
                        <div class="title-area">
                            <h5>All Suspended Student's Records</h5>
                            <?php
                            $sql = $conn->prepare("SELECT COUNT(*) AS total FROM registration WHERE status = 2");
                            $sql->execute();
                            $sql->bind_result($students_total);
                            $sql->fetch();
                            $sql->close();
                            ?>
                            <span>Total Students [ <?= $students_total; ?> ]</span>
                        </div>
                        <div class="table-responsive">
                            <table id="example" class="display table-responsive nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Sno.</th>
                                        <th>Reg. No.</th>
                                        <th>Name</th>
                                        <th>Father's Name</th>
                                        <th>Address</th>
                                        <th>Class</th>
                                        <th>Section</th>
                                        <th>Roll</th>
                                        <th>Date Of Birth</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result->num_rows > 0) {
                                        $i = 1;
                                        while ($row = $result->fetch_assoc()) {
                                    ?>
                                            <tr>
                                                <td><?= $i++; ?></td>
                                                <td><?= $row['reg_no']; ?></td>
                                                <td><span style="text-transform: capitalize;"><?= $row['name']; ?></span></td>
                                                <td><span style="text-transform: capitalize;"><?= $row['fname']; ?></span></td>
                                                <td><span style="text-transform: capitalize;"><?= $row['parmanent_address']; ?></span></td>
                                                <td><span style="text-transform: uppercase;"><?= $row['class']; ?></span></td>
                                                <td><span>
                                                        <?php
                                                        if (empty($row['section']) || $row['section'] == '0') {
                                                            echo "<span class='badge badge-outline-warning'>Not Mentioned</span>";
                                                        } else {
                                                            echo $row['section'];
                                                        }
                                                        ?>
                                                    </span></td>
                                                <td><span>
                                                        <?php
                                                        if (empty($row['roll']) || $row['roll'] == 0) {
                                                            echo "<span class='badge badge-outline-warning'>Not Mentioned</span>";
                                                        } else {
                                                            echo $row['roll'];
                                                        }
                                                        ?>
                                                    </span></td>
                                                <td>
                                                    <?php
                                                    $dob = $row['dob'];
                                                    if ($dob == '0000-00-00' || empty($dob)) {
                                                        $newdob = "<span class='badge badge-outline-warning'>Not Mentioned</span>";
                                                    } else {
                                                        $newdob = date('d-m-Y', strtotime($dob));
                                                    }
                                                    ?>
                                                    <span><?= $newdob; ?></span>
                                                </td>
                                                <td>
                                                    <?php
                                                    if ($row['status'] == 1) {
                                                        echo "<span class='badge rounded-pill text-bg-success'>Success</span>";
                                                    } else if ($row['status'] == 2) {
                                                        echo "<span class='badge rounded-pill text-bg-danger'>Suspended !</span>";
                                                    } else {
                                                        echo "<span class='badge rounded-pill text-bg-success'>Admission Faild !</span>";
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <a href="edit-status?reg_id=<?= $row['reg_no']; ?>&session=<?= $row['session']; ?>" class="badge rounded-pill text-bg-primary" style="text-decoration: none;"><i class="bi bi-arrow-repeat"></i> Re-active</a>
                                                </td>
                                            </tr>
                                    <?php
                                        }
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