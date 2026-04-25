<?php
date_default_timezone_set('Asia/Kolkata');
require __DIR__ . '/api/login/check_auth.php';
require __DIR__ . '/api/login/auth.php';

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");
$claims = require_auth(['admin', 'teacher', 'examination executive']);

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
                        <span style="margin-left: 7px; margin-right: 7px; font-weight: 200; font-family: 'Exo 2';"><i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></span><span> Edit Marks</span>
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
                                    <a href="all-marks">
                                        <button type="button" class="btn btn-primary" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem; letter-spacing: 0.7px;">
                                            All Records
                                        </button>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <form action="" method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <div class="title-area-exam">
                                <div class="pt-2">
                                    <h5><i class="fas fa-edit" style="padding-right: 8px;"></i> Edit Marks</h5>
                                    <hr>
                                </div>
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
                                                $currentYear  = date('Y');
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
                                </div>
                                <div class="row question-btn">
                                    <div class="col-12">
                                        <div style="display: block; float: right;">
                                            <button type="submit"> Proceed <i class="fas fa-arrow-right" style="font-size: 13px; padding-left: 7px;"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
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

                            //for subject
                            $skip_columns = ['id', 'reg_no', 'exam_id', 'session', 'class', 'date_time', 'status'];
                            $stmt3 = $conn->prepare("SELECT * FROM `$table_name` WHERE session=? AND exam_id=?");
                            $stmt3->bind_param("si", $_SESSION['session_selected'], $exam_type_id);
                            $stmt3->execute();
                            $res3 = $stmt3->get_result();
                            $columns = [];
                            if ($res3->num_rows > 0) {
                                $row = $res3->fetch_assoc();
                                $columns = array_keys($row);
                                $subjects = array_diff($columns, $skip_columns);
                            }
                        }
                        ?>
                        <div class="title-area-exam">
                            <div class="table table-responsive">
                                <table class="table table-bordered w-100">
                                    <tbody>
                                        <?php
                                        if (!empty($totalStudents) && $totalStudents > 0) {
                                        ?>
                                            <tr>
                                                <td>Class : <span style="text-transform: uppercase;"><b>
                                                            <?= htmlspecialchars($_SESSION['class_selected'] ?? ''); ?>
                                                        </b></span></td>

                                                <td>Section : <span style="text-transform: uppercase;"><b>
                                                            <?= htmlspecialchars($_SESSION['section_selected'] ?? ''); ?>
                                                        </b></span></td>

                                                <td>Session : <b>
                                                        <?= htmlspecialchars($_SESSION['session_selected'] ?? ''); ?>
                                                    </b></td>

                                                <td>Exam Type : <span style="text-transform: uppercase;"><b>
                                                            <?= htmlspecialchars($_SESSION['exam_type_selected'] ?? ''); ?>
                                                        </b></span></td>

                                                <td>Total Students : <b>
                                                        <?= htmlspecialchars($totalStudents ?? 0); ?>
                                                    </b></td>
                                            </tr>
                                        <?php
                                        } else {
                                        ?>
                                            <tr>
                                                <td>Class : </span></td>
                                                <td>Section : </span></td>
                                                <td>Session : </td>
                                                <td>Exam Type : </b></span></td>
                                                <td>Total Students : </td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <form action="" method="POST">
                                <div class="row" style="margin-top: -10px!important;">
                                    <div class=" col-lg-12 col-md-12 col-sm-12">
                                        <div class="class-form">
                                            <div class="mb-3">
                                                <select class="form-select" name="subject" id="subjectSelect" <?= empty($subjects) ? 'disabled' : '' ?>>
                                                    <option disabled selected value>--Select Subject <sup>*</sup>--</option>
                                                    <?php foreach ($subjects as $subject): ?>
                                                        <option value="<?= $subject ?>"><?= ucfirst($subject) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <form>
                            <div class="title-area-exam" id="edit-marks-area">
                                <div class="table-responsive">
                                    <table id="example2" class="display table-responsive nowrap table-bordered" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Sno.</th>
                                                <th>Reg. No.</th>
                                                <th>Name</th>
                                                <th>Father's Name</th>
                                                <th>Class</th>
                                                <th>Section</th>
                                                <th>Roll No.</th>
                                                <th>Session</th>
                                                <th>Subject</th>
                                                <th>Theory</th>
                                                <th>Assignment</th>
                                            </tr>
                                        </thead>
                                        <tbody id="subjectTableBody">

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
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
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const subjectSelect = document.getElementById('subjectSelect');
        const tableBody = document.getElementById('subjectTableBody');
        const csrfToken = '<?= $_SESSION['csrf_token'] ?>';
        const subjectHeader = document.getElementById('subjectHeader');

        // Initialize DataTable
        let dataTable = new DataTable('#example2', {
            layout: {
                topStart: {
                    buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
                    pageLength: {
                        menu: [
                            [10, 20, 50, 100, -1],
                            [10, 20, 50, 100, "All"]
                        ]
                    }
                },
                topEnd: {
                    search: {
                        placeholder: 'Search...'
                    }
                },
                bottomStart: 'info',
                bottomEnd: 'paging'
            }
        });

        // When subject changes
        subjectSelect.addEventListener('change', function() {
            document.getElementById('edit-marks-area').style.display = 'block';
            const subject = this.value;
            if (!subject) return;

            fetch('api/exam/get_subject_marks.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: 'subject=' + encodeURIComponent(subject) +
                        '&class=' + encodeURIComponent('<?= $_SESSION['class_selected'] ?>') +
                        '&section=' + encodeURIComponent('<?= $_SESSION['section_selected'] ?>') +
                        '&session=' + encodeURIComponent('<?= $_SESSION['session_selected'] ?>') +
                        '&exam_type=' + encodeURIComponent('<?= $_SESSION['exam_type_selected'] ?>') +
                        '&csrf_token=' + encodeURIComponent(csrfToken)
                })
                .then(res => res.text())
                .then(html => {
                    // Clear old data and add new
                    dataTable.clear();
                    $('#subjectTableBody').html(html);
                    dataTable.rows.add($('#subjectTableBody tr')).draw();
                    document.querySelectorAll('.marks-cell').forEach(cell => {
                        if (!cell.textContent.trim()) cell.textContent = '0';
                    });
                    if (subjectHeader) subjectHeader.innerText = subject.toUpperCase();
                })
                .catch(err => {
                    console.error('AJAX error:', err);
                    tableBody.innerHTML = '<tr><td colspan="9">Error loading data</td></tr>';
                });
        });

        // ✅ Event Delegation for marks edit (works across all DataTable pages)
        document.getElementById('subjectTableBody').addEventListener('focusout', function(e) {
            const cell = e.target;
            if (!cell.classList.contains('marks-cell')) return;

            const newValue = parseFloat(cell.textContent.trim() || '0');
            const regNo = cell.getAttribute('data-regno');
            const subject = cell.getAttribute('data-subject');
            const type = cell.getAttribute('data-type');

            console.log({
                regNo,
                subject,
                type,
                marks: newValue
            }); // debug

            fetch('api/exam/update_marks.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: 'reg_no=' + encodeURIComponent(regNo) +
                        '&subject=' + encodeURIComponent(subject) +
                        '&marks=' + encodeURIComponent(newValue) +
                        '&type=' + encodeURIComponent(type) +
                        '&exam_type=' + encodeURIComponent('<?= $_SESSION['exam_type_selected'] ?>') +
                        '&session=' + encodeURIComponent('<?= $_SESSION['session_selected'] ?>') +
                        '&csrf_token=' + encodeURIComponent(csrfToken)
                })
                .then(r => r.text())
                .then(response => {
                    console.log(response); // debug
                    cell.style.transition = 'background-color 0.5s';
                    cell.style.backgroundColor = '#41A67E';
                    setTimeout(() => cell.style.backgroundColor = '', 800);
                })
                .catch(err => {
                    console.error('Update error:', err);
                    cell.style.backgroundColor = '#f8d7da';
                    setTimeout(() => cell.style.backgroundColor = '', 1000);
                });
        }, false);

    });
</script>
<?php
include 'include/footer.php';
?>