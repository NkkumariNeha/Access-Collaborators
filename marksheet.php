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
include 'include/header.php';
$month = date('n');
$year = date('Y');
if ($month >= 4) {
    $current_session = $year . '-' . substr($year + 1, -2);
} else {
    $current_session = ($year - 1) . '-' . substr($year, -2);
}
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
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
                        <span style="margin-left: 7px; margin-right: 7px; font-weight: 200; font-family: 'Exo 2';"><i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></span><span> Marksheet</span>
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
                        <div class="row">
                            <div class="col-12">
                                <div style="display: block; float: right;">
                                    <a href="all-marksheet">
                                        <button type="button" class="btn btn-primary" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem; letter-spacing: 0.7px;">
                                            All Marksheet
                                        </button>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="title-area-exam">
                            <div class="pt-2">
                                <h5><i class="fas fa-scroll" style="padding-right: 8px;"></i> Marksheet Download</h5>
                                <hr>
                            </div>
                            <form action="" method="POST">
                                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                <div class="row">
                                    <div class="col-lg-3 col-md-3 col-sm-12">
                                        <div class="mb-3">
                                            <?php $selectedClass = $_SESSION['class_selected'] ?? ''; ?>
                                            <select class="form-select" name="class" required>
                                                <option disabled value>--Select Class <sup>*</sup>--</option>
                                                <?php
                                                $classArray = ["nursery", "KG 1", "KG 2", "Play", "lkg", "ukg", "1", "2", "3", "4", "5", "6", "7", "8", "9", "10", "11", "12"];
                                                foreach ($classArray as $class) {
                                                    $sel = ($class == $selectedClass) ? 'selected' : '';
                                                    echo "<option value=\"$class\" $sel style='text-transform:uppercase'>$class</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-12">
                                        <div class="mb-3">
                                            <?php $selectedSection = $_SESSION['section_selected'] ?? ''; ?>
                                            <select class="form-select" name="section" required>
                                                <option disabled value>--Select Section <sub>*</sub>--</option>
                                                <?php
                                                $sectionArray = ["all", "A", "B", "C", "D", "E"];
                                                foreach ($sectionArray as $section) {
                                                    $sel = ($section == $selectedSection) ? 'selected' : '';
                                                    echo "<option value=\"$section\" $sel>$section</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-12">
                                        <div class="mb-3">
                                            <?php $selectedSession = $_SESSION['session_selected'] ?? ''; ?>
                                            <select class="form-select" name="session" id="sessionSelect" required>
                                                <option disabled value>--Select Session <sup>*</sup>--</option>
                                                <?php
                                                $startYears = 2025;
                                                $currentMonth = date('n');
                                                $currentYear = date('Y');
                                                if ($currentMonth >= 4) {
                                                    $sessionStartYear = $currentYear;
                                                } else {
                                                    $sessionStartYear = $currentYear - 1;
                                                }
                                                $endYears = $sessionStartYear;
                                                for ($year = $startYears; $year <= $endYears; $year++) {
                                                    $final = substr($year + 1, -2);
                                                    $session = $year . '-' . $final;
                                                    $sel = ($session == $selectedSession) ? 'selected' : '';
                                                    echo "<option value='{$session}' {$sel}>{$session}</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-12">
                                        <div class="mb-3">
                                            <?php $selectedExamType = $_SESSION['exam_type_selected'] ?? ''; ?>
                                            <select class="form-select" name="exam_type" id="examTypeSelect" required>
                                                <option disabled value>--Select Exam Type--</option>
                                                <!-- Option ko AJAX se load karte waqt selected check karna hoga -->
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12">
                                        <div style="display: block; float: right;">
                                            <button type="submit" class="w-100">Proceed <i class="fas fa-arrow-right" style="font-size: 13px; padding-left: 7px;"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <?php
                        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['exam_type'])) {
                            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                                die("CSRF validation failed!");
                            }
                            $_SESSION['class_selected'] = $_POST['class'] ?? '';
                            $_SESSION['section_selected'] = $_POST['section'] ?? '';
                            $_SESSION['session_selected'] = $_POST['session'] ?? '';
                            $_SESSION['exam_type_selected'] = $_POST['exam_type'] ?? '';

                            $class = $_SESSION['class_selected'];
                            $section = $_SESSION['section_selected'];
                            $session = $_SESSION['session_selected'];
                            $exam_type = $_SESSION['exam_type_selected'];

                            $table_name = strtolower(str_replace(' ', '_', $exam_type));
                            $stmt = $conn->prepare("SELECT id FROM exam_type WHERE session=? AND exam_type=?");
                            $stmt->bind_param('ss', $session, $exam_type);
                            $stmt->execute();
                            $res = $stmt->get_result();
                            $examTypeRow = $res->fetch_assoc();
                            $exam_type_id = $examTypeRow['id'] ?? 0;
                            if (strtolower($section) === 'all') {
                                $stmt2 = $conn->prepare("
                                            SELECT COUNT(*) as total
                                            FROM registration r
                                            JOIN `$table_name` s
                                            ON r.reg_no = s.reg_no
                                            WHERE r.class=? AND r.session=? AND s.session=? AND s.exam_id =?
                                        ");
                                $stmt2->bind_param("sssi", $class, $session, $session, $exam_type_id);
                            } else {
                                $stmt2 = $conn->prepare("
                                            SELECT COUNT(*) as total
                                            FROM registration r
                                            JOIN `$table_name` s
                                            ON r.reg_no = s.reg_no
                                            WHERE r.class=? AND r.section=? AND r.session=? AND s.session=? AND s.exam_id =?
                                        ");
                                $stmt2->bind_param("ssssi", $class, $section, $session, $session, $exam_type_id);
                            }
                            $stmt2->execute();
                            $res2 = $stmt2->get_result();
                            $totalStudents = $res2->fetch_assoc()['total'] ?? 0;
                        }
                        ?>
                        <div class="title-area-exam">
                            <div class="table-responsive">
                                <table class="table table-bordered w-100">
                                    <thead>
                                        <tr>
                                            <th>Class</th>
                                            <th>Section</th>
                                            <th>Session</th>
                                            <th>Exam Type</th>
                                            <th>Total Students</th>
                                            <th style="width: 150px!important;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($totalStudents) && $totalStudents > 0) {
                                        ?>
                                            <tr>
                                                <td><span style="text-transform: uppercase;">
                                                        <?= htmlspecialchars($_SESSION['class_selected'] ?? ''); ?>
                                                    </span></td>

                                                <td><span style="text-transform: uppercase;">
                                                        <?= htmlspecialchars($_SESSION['section_selected'] ?? ''); ?>
                                                    </span></td>
                                                <td>
                                                    <?= htmlspecialchars($_SESSION['session_selected'] ?? ''); ?>
                                                </td>
                                                <td><span style="text-transform: uppercase;">
                                                        <?= htmlspecialchars($_SESSION['exam_type_selected'] ?? ''); ?>
                                                    </span></td>
                                                <td>
                                                    <?= htmlspecialchars($totalStudents ?? 0); ?>
                                                </td>
                                                <td><a href="download_marksheet?class=<?= urlencode($_SESSION['class_selected']) ?>&section=<?= urlencode($_SESSION['section_selected']) ?>&session=<?= urlencode($_SESSION['session_selected']) ?>&exam_type=<?= urlencode($_SESSION['exam_type_selected']) ?>" target="_blank">
                                                        <button class="btn btn-sm btn-glow" onclick="return confirm('Please confirm if you want to download the marksheet.')">
                                                            <i class="bi bi-download me-1"></i> Download
                                                        </button>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php
                                        } else {
                                        ?>
                                            <tr>
                                                <td colspan="6"><span style="color: red;">Date not found.</span></td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <!-- <div class="row" style="margin-top: -20px!important;">
                                    <div class=" col-lg-10 col-md-10 col-sm-12">
                                        <div class="class-form">
                                            <div class="mb-3">
                                                <select class="form-select">
                                                    <option disabled selected value>--How many marksheets do you want to download? <sup>*</sup>--</option>
                                                    <option value="all">All</option>
                                                    <?php
                                                    // $noofmarksheet = [
                                                    //         'marksheet' => [1,10,20,30,40,50,60,70,80,90,100]
                                                    // ];
                                                    // foreach($noofmarksheet['marksheet'] as $noofmarksheet){
                                                    //     echo "<option value=\"$noofmarksheet\">$noofmarksheet</option>";
                                                    // }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-12">
                                        <div class="edit-marks-btn">
                                            <button type="submit" class="w-100"><i class="fas fa-file-pdf" style="padding-right: 7px;"></i> Download</button>
                                        </div>
                                    </div>
                               </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<!--get exam type -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sessionSelect = document.getElementById('sessionSelect');
        const examTypeSelect = document.getElementById('examTypeSelect');

        function loadExamTypes(session) {
            if (!session) return;

            fetch('api/exam/getedit_exam_types.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: 'session=' + encodeURIComponent(session)
                })
                .then(response => response.text())
                .then(data => {
                    examTypeSelect.innerHTML = data;
                })
                .catch(error => {
                    console.error('AJAX Error:', error);
                    examTypeSelect.innerHTML = '<option disabled selected>Error loading exam types</option>';
                });
        }
        if (sessionSelect.value) {
            loadExamTypes(sessionSelect.value);
        }
        sessionSelect.addEventListener('change', function() {
            loadExamTypes(this.value);
        });
    });
</script>

<?php
include 'include/footer.php';
?>