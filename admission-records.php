<?php
    date_default_timezone_set('Asia/Kolkata');
    require __DIR__ . '/api/login/check_auth.php';
    require __DIR__ . '/api/login/auth.php';

    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Cache-Control: post-check=0, pre-check=0", false);
    header("Pragma: no-cache");
    header("Expires: 0");
    $claims = require_auth();

    include 'sql/config.php';
    include 'include/header.php';
    $month = date('n');
    $year = date('Y');
    // if ($month >= 4) {
    //     $current_session = $year . '-' . substr($year + 1, -2);
    // } else {
    //     $current_session = ($year - 1) . '-' . substr($year, -2);
    // }
    $current_session = $year . '-' . substr($year + 1, -2);
    $fetch = $conn->prepare("SELECT * FROM registration WHERE status = 1 AND session = ?");
    $fetch->bind_param('s',$current_session);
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
                        <a href="javascript:void(0)" style="margin-left: 20px; font-family: 'Exo 2';"><i class="fas fa-user" style="padding-right: 5px;"></i> Student Panel</a>
                        <span style="margin-left: 7px; margin-right: 7px; font-weight: 200; font-family: 'Exo 2';"><i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></span><span> Admission Details</span>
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
                            <h5>All Student's Admission Records</h5>
                            <?php
                                $sql = $conn->prepare("SELECT COUNT(*) AS total FROM registration WHERE status = 1 AND session = ?");
                                $sql->bind_param('s', $current_session);
                                $sql->execute();
                                $sql->bind_result($students_total);
                                $sql->fetch();
                                $sql->close();
                            ?>
                            <span>Total Students [ <?= $students_total; ?> ]</span>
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