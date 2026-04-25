<?php
date_default_timezone_set('Asia/Kolkata');
require __DIR__ . '/api/login/check_auth.php';
require __DIR__ . '/api/login/auth.php';

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");
$claims = require_auth(['admin', 'exam']);
include 'sql/config.php';
include 'include/header.php';

$fetch = $conn->prepare('SELECT * FROM tbl_question_paper');
$fetch->execute();
$result = $fetch->get_result();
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
                <div class="col-12">
                    <div class="home-title">
                        <a href="" style="font-size: 25px; border-right: 0.1px solid #313131; padding-right: 20px;">Dashboard</a>
                        <a href="javascript:void(0)" style="margin-left: 20px; font-family: 'Exo 2';"><i class="fas fa-clipboard-check" style="padding-right: 5px;"></i> Exam Panel</a>
                        <span style="margin-left: 7px; margin-right: 7px; font-weight: 200; font-family: 'Exo 2';"><i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></span><span> All Question Papers</span>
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
                        <div class="title-area" style="background-color:#091057!important; color: #fff!important;">
                            <h5>All Question Papers</h5>
                            <span>
                                <?php
                                $parents = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tbl_question_paper") or die(mysqli_error($conn));
                                $allparents = mysqli_fetch_assoc($parents);
                                $total = (int)$allparents['total'];
                                if ($total < 0) {
                                    $total = 0;
                                }
                                ?>
                                Total Records [ <?= $total; ?> ]
                            </span>
                        </div>
                        <div class="table-responsive">
                            <table id="example" class="display table-responsive nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Sno.</th>
                                        <th>Class</th>
                                        <th>Section</th>
                                        <th>Subject</th>
                                        <th>Exam Type</th>
                                        <th>Session</th>
                                        <th>Status</th>
                                        <th style="width: 80px; text-align:center;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($data as $question) {
                                    ?>
                                        <tr>
                                            <td><?= $i++; ?></td>
                                            <td><span style="text-transform: uppercase;"><?= $question['class']; ?></span></td>
                                            <td><span style="text-transform: uppercase;"><?= $question['section']; ?></span></td>
                                            <td><span style="text-transform: uppercase;"><?= $question['subject']; ?></span></td>
                                            <td><span style="text-transform: uppercase;"><?= $question['exam_type']; ?></span></td>
                                            <td><span style="text-transform: uppercase;"><?= $question['session']; ?></span></td>
                                            <td>
                                                <?php
                                                if ($question['status'] == 1) echo '<span class="status-badge">Created</span>';
                                                else echo '<span class="status-badge-danger" style=" background-color: #ffe9ee!important; color: #ff0055!important; border:none!important;">Not Created</span>';
                                                ?>
                                            </td>
                                            <td style="text-align: center;">
                                                <a href="javascript:void(0)" onclick="return alert('Feature Update Soon!!! Keep Patience 😊');" class="badge-edit custom-badge-exam"><i class="bi bi-pencil-square"></i></a>
                                                <a href="generateQuestionpaper?id=<?= $question['id']; ?>" class="badge-pdf custom-badge-exam"><i class="bi bi-file-earmark-pdf-fill"></i></a>
                                                <a href="javascript:void(0)"
                                                    onclick="return alert('Feature Update Soon!!! Keep Patience 😊');"
                                                    class="custom-badge-exam badge-trash"
                                                    title="Delete">
                                                    <i class="bi bi-trash3-fill"></i>
                                                </a>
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