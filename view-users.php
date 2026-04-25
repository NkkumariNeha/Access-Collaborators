<?php
date_default_timezone_set('Asia/Kolkata');
require __DIR__ . '/api/login/check_auth.php';
require __DIR__ . '/api/login/auth.php';
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

$claims   = require_auth(['admin', 'student', 'teacher', 'accountant', 'admission executive', 'examination executive']);
$role = $claims['role'];
$role_id = $claims['role_id'];
// $student_reg = $conn->prepare("SELECT reg_no FROM registration WHERE reg_no = ?");
// $student_reg->bind_param('s', $role_id);
// $student_reg->execute();
// $student_regId = $student_reg->get_result()->fetch_assoc();
// $reg_no = $student_regId['reg_no'] ?? null;

include 'sql/config.php';
include 'include/header.php';

if ($role === 'admin') {
    $sql = $conn->prepare("
        SELECT u.*
        FROM users u
    ");
} elseif ($role === 'student') {
    $sql = $conn->prepare("
        SELECT u.*, r.*
        FROM users u
        INNER JOIN registration r 
            ON r.reg_no = u.role_id
        WHERE r.reg_no = ? LIMIT 1
    ");
    $sql->bind_param('s', $role_id);
} elseif (in_array($role, [
    'admission executive',
    'examination executive',
    'accountant'
])) {
    $sql = $conn->prepare("
        SELECT u.*, s.*
        FROM users u
        INNER JOIN tbl_staff s
            ON s.emp_id = u.role_id
        WHERE s.emp_id = ?
    ");
    $sql->bind_param('s', $role_id);
} elseif ($role === 'teacher') {
    $sql = $conn->prepare("
        SELECT u.*, t.*
        FROM users u
        INNER JOIN tbl_teacher t
            ON t.emp_id = u.role_id
        WHERE t.emp_id = ?
    ");
    $sql->bind_param('s', $role_id);
} else {
    die('Invalid role');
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
                <div class="col-12 col-lg-5 col-md-10">
                    <div class="home-title">
                        <a href="" style="font-size: 25px; border-right: 0.1px solid #313131; padding-right: 20px;">Dashboard</a>
                        <a href="javascript:void(0)" style="margin-left: 20px; font-family: 'Exo 2';"><i class="fas fa-users" style="padding-right: 5px;"></i> User Panel</a>
                        <span style="margin-left: 7px; margin-right: 7px; font-weight: 200; font-family: 'Exo 2';"><i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></span><span> View Users</span>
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
                        <?php if ($role === 'admin') : ?>
                            <div class="title-area">
                                <h5>All User's Records</h5>
                                <span>
                                    <?php
                                    $users = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users") or die(mysqli_error($conn));
                                    $allusers = mysqli_fetch_assoc($users);
                                    $total = (int)$allusers['total'];
                                    if ($total < 0) {
                                        $total = 0;
                                    }
                                    ?>
                                    Total Registered Users [ <?= $total; ?> ]
                                </span>
                            </div>
                        <?php endif; ?>
                        <div class="row">
                            <?php
                            foreach ($data as $row) {
                            ?>
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="user-card-horizontal">
                                        <div class="user-left">
                                            <?php
                                            $photo  = $row['photo'] ?? '';
                                            $base   = 'sql/';
                                            $path   = 'img/office-man.png';
                                            if ($photo) {
                                                if ($role === 'student') {
                                                    $tmp = $base . 'students/' . $photo;
                                                } elseif ($role === 'teacher') {
                                                    $tmp = $base . 'teachers/' . $photo;
                                                } else {
                                                    $tmp = $base . 'staff/' . $photo;
                                                }
                                                if (file_exists($tmp)) {
                                                    $path = $tmp;
                                                }
                                            }
                                            ?>
                                            <img src="<?= $path ?>" alt="User">
                                            <div class="user-info">
                                                <h3><?= $row['name']; ?></h3>
                                                <span class="username"><?= $row['username']; ?></span>

                                                <div class="meta">
                                                    <?php
                                                    $reg_date = $row['created_at'];
                                                    $org_date = date('d-m-Y H:i:s A', strtotime($reg_date));
                                                    ?>
                                                    <span><i class="fas fa-calendar-alt"></i> <?= $org_date; ?></span>
                                                    <span style="text-transform: capitalize;">
                                                        <i class="fas fa-user-tag"></i> <?= $row['role']; ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="user-right">
                                            <?php if ($row['status'] == 1) : ?>
                                                <span class="status-badge active">Active</span>
                                            <?php else : ?>
                                                <span class="status-badge inactive">In-active</span>
                                            <?php endif; ?>

                                            <button class="btn btn-view">
                                                <i class="fas fa-eye"></i> View Details
                                            </button>

                                            <button class="btn btn-reset">
                                                <i class="fas fa-key"></i> Forgot Password
                                            </button>
                                            <?php if ($role === 'admin') : ?>
                                                <div class="toggle">
                                                    <button class="btn btn-inactive">Inactive</button>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                        <!-- <div class="table-responsive">
                            <table id="example" class="display table-responsive nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Sno.</th>
                                        <th>Name</th>
                                        <th>Username</th>
                                        <th>Created Date</th>
                                        <th style="width: 150px!important;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   <?php
                                    $i = 1;
                                    foreach ($data as $row) {
                                    ?>
                                        <tr>
                                            <td><?= $i++; ?></td>
                                            <td><?= $row['name']; ?></td>
                                            <td><?= $row['username']; ?></td>
                                            <td>
                                                <?php
                                                $date = $row['created_at'];
                                                $orgDate = date('d-m-Y H:i:s A', strtotime($date));
                                                echo $orgDate;
                                                ?>
                                            </td>
                                            <td>
                                                <a href="#?id=<?php echo urlencode($row['id']); ?>"><span class="badge rounded-pill text-bg-primary">Edit</span><span></span></a>
                                                <a href="#?id=<?php echo urlencode($row['id']); ?>"><span class="badge rounded-pill text-bg-danger">Forget Password</span><span></span></a>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
include 'include/footer.php';
?>