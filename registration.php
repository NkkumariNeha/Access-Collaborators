<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");
date_default_timezone_set('Asia/Kolkata');
// require __DIR__ . '/api/login/check_auth.php';
require __DIR__ . '/api/login/auth.php';
$claims = require_auth(['admin', 'student', 'admission executive']);
$role = $claims['role'];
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
if ($month >= 4) {
    $current_session = $year . '-' . substr($year + 1, -2);
} else {
    $current_session = ($year - 1) . '-' . substr($year, -2);
}
if(in_array($role, ['admin', 'admission executive'], true)){
    $sql = mysqli_query($conn, "SELECT * FROM registration WHERE session = '$current_session'") or die(mysqli_error($conn));
}elseif($role === 'student'){
    $sql = mysqli_query($conn, "SELECT * FROM registration WHERE session = '$current_session' AND reg_no = '$reg_no'") or die(mysqli_error($conn));
}

?>

<header>
    <?php include 'include/navbar.php'; ?>
</header>

<main>
    <section>
        <div class="container-fluid mt-3">
            <div class="row">
                <div class="col-12 col-lg-5 col-md-10">
                    <div class="home-title">
                        <a href="" style="font-size: 25px; border-right: 0.1px solid #313131; padding-right: 20px;">Dashboard</a>
                        <nsen href="javascript:void(0)" style="margin-left: 20px; font-family: 'Exo 2';"><i class="fas fa-user" style="padding-right: 5px;"></i> Student Registration Panel</a>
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
                            <h5>All Student's Records</h5>
                            <span>
                                <?php
                                if(in_array($role, ['admin', 'admission executive'], true)){
                                    $students = mysqli_query($conn, "SELECT COUNT(*) AS total FROM registration WHERE session = '$current_session'") or die(mysqli_error($conn));
                                }elseif($role === 'student'){
                                    $students = mysqli_query($conn, "SELECT COUNT(*) AS total FROM registration WHERE session = '$current_session' AND reg_no = '$reg_no'") or die(mysqli_error($conn));
                                } 
                                $allstudents = mysqli_fetch_assoc($students);
                                $total = (int)$allstudents['total'];
                                if ($total < 0) {
                                    $total = 0;
                                }
                                ?>
                                Total Registered Students [ <?= $total; ?> ]
                            </span>
                            <?php if (in_array($role, ['admin', 'admission executive'])) : ?>
                                <a href="new-registration"><button><i class="bi bi-person-plus-fill me-2"></i> New Registration</button></a>
                            <?php endif; ?>
                        </div>
                        <div class="table-responsive">
                            <table id="example" class="display table-responsive nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Sno.</th>
                                        <th>Reg. No.</th>
                                        <th>Name</th>
                                        <th>Father's Name</th>
                                        <th>Mobile No.</th>
                                        <th>Class</th>
                                        <th>Registration Date</th>
                                        <th>Date Of Birth</th>
                                        <th>Image</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $rows = [];
                                    if (mysqli_num_rows($sql) > 0) {
                                        $i = 1;
                                        $rows = mysqli_fetch_all($sql, MYSQLI_ASSOC);
                                        foreach ($rows as $row) {
                                    ?>
                                            <tr>
                                                <td><?= $i++; ?></td>
                                                <td><?= $row['reg_no']; ?></td>
                                                <td><span style="text-transform: capitalize;"><?= $row['name']; ?></span></td>
                                                <td><span style="text-transform: capitalize;"><?= $row['fname']; ?></span></td>
                                                <td><span>
                                                        <?php
                                                        if ($row['mobile'] == 0 || empty($row['mobile'])) {
                                                            echo "<span class='badge badge-outline-warning'>Not Mentioned</span>";
                                                        } else {
                                                            echo $row['mobile'];
                                                        }
                                                        ?>
                                                    </span></td>
                                                <td><span style="text-transform: uppercase;"><?= $row['class']; ?></span></td>
                                                <td>
                                                    <?php
                                                    $date = $row['registration_date'];
                                                    $newdate = date('d-m-Y', strtotime($date));
                                                    ?>
                                                    <span><?= $newdate; ?></span>
                                                </td>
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
                                                    if (empty($row['image']) || !file_exists("sql/students/" . $row['image'])) {
                                                    ?>
                                                        <img src="img/office-man.png" alt="office" height="40px" width="40px" class="img-thumbnail">
                                                    <?php
                                                    } else {
                                                    ?>
                                                        <a href="sql/students/<?php echo $row['image']; ?>">
                                                            <img src="sql/students/<?php echo $row['image']; ?>" alt="<?php echo $row['image']; ?>" height="40px" width="40px" class="img-thumbnail">
                                                        </a>
                                                    <?php
                                                    }
                                                    ?>
                                                </td>
                                                <td style="font-size: 15px!important;">
                                                    <?php
                                                    if ($row['status'] == 0) {
                                                    ?>
                                                        <a href="addstudent"><span class="badge rounded-pill text-bg-warning"><i class="bi bi-exclamation-triangle-fill me-2"></i> Admission Pending</span><span></span></a>
                                                    <?php
                                                    } else {
                                                    ?>
                                                        <a href="#"><span class="badge rounded-pill text-bg-success"><i class="bi bi-check-circle-fill"></i> Admission Completed</span><span></span></a>
                                                    <?php
                                                    }
                                                    ?>
                                                </td>
                                                <td style="text-align: center; font-size: 15px!important;">
                                                    <a href="view_records?reg_no=<?php echo urlencode($row['reg_no']); ?>&session=<?php echo urlencode($row['session']); ?>"><span class="badge rounded-pill text-bg-primary"><i class="bi bi-eye"></i> View</span><span></span></a>
                                                    <?php if (in_array($role, ['admin', 'admission executive'], true)) : ?>
                                                        <a href="edit-registration?id=<?php echo $row['id']; ?>"><span class="badge rounded-pill text-bg-success"><i class="bi bi-pencil-square"></i> Edit</span><span></span></a><br>
                                                    <?php endif; ?>
                                                    <a href="print_reg?reg_no=<?php echo urlencode($row['reg_no']); ?>&session=<?php echo urlencode($row['session']); ?>"><span class="badge rounded-pill text-bg-danger"><i class="bi bi-printer-fill"></i> Print</span><span></span></a>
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