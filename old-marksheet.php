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

    $sql = $conn->prepare("
        SELECT r.reg_no, r.session, r.name, r.class, r.fname, r.section, r.roll, e.exam_type, s.exam_id, s.print_status
        FROM final_exam_2025 s
        INNER JOIN exam_type e ON s.exam_id = e.id
        INNER JOIN registration r ON s.reg_no = r.reg_no AND s.session = r.session
    ");
    $sql->execute();
    $result = $sql->get_result();
    $data = [];
    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            $data[] = $row;
            $exam_types[] = $row['exam_type'];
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
                        <span style="margin-left: 7px; margin-right: 7px; font-weight: 200; font-family: 'Exo 2';"><i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></span><span> Old Marksheet</span>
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
                       <div class="d-flex justify-content-between">
                            <a href="all-marksheet"><button type="button" class="btn btn-primary" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem; background-color: #091057;">Back</button></a>
                       </div>
                        <div class="title-area" style="background-color:#091057!important; color: #fff!important; border-radius: 5px 5px 0px 0px;">
                            <h5>All Marksheet [ Session - All ]</h5>
                            <span>
                                <?php
                                    $admitcards = mysqli_query($conn, "SELECT COUNT(*) AS total FROM final_exam_2025") or die(mysqli_error($conn));
                                    $all = mysqli_fetch_assoc($admitcards);
                                    $total = (int)$all['total'];
                                    if($total < 0){
                                        $total = 0;
                                    }
                                ?>
                                Total Records [ <?= $total; ?> ]
                            </span>
                        </div>
                        <div class="title-area-admit">
                            <form>
                                <div class="row">
                                    <div class="col-lg-3 col-md-6 col-sm-12">
                                        <input type="text" name="reg_no" class="form-control" placeholder="Enter Registration No.">
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-12">
                                        <input type="text" name="mobile" class="form-control" placeholder="Enter Mobile No.">
                                    </div>     
                                    <div class="col-lg-2 col-md-6 col-sm-12">
                                        <?php $selectedSession = $_SESSION['session_selected'] ?? ''; ?>
                                        <select class="form-select" name="session" id="sessionSelect" required>
                                            <option disabled value>--Select Session <sup>*</sup>--</option>
                                            <?php
                                                $startYears = 2025;
                                                $endYears = date('Y');
                                                for ($year = $startYears; $year <= $endYears; $year++) {
                                                    $final = substr($year + 1, -2);
                                                    $session = $year . '-' . $final;
                                                    $sel = ($session == $selectedSession) ? 'selected' : '';
                                                    echo "<option value='{$session}' {$sel}>{$session}</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-12">
                                        <?php $selectedExamType = $_SESSION['exam_type_selected'] ?? ''; ?>
                                        <select class="form-select" name="exam_type" id="examTypeSelect" required>
                                            <option disabled value>--Select Exam Type--</option>
                                            <!-- Option ko AJAX se load karte waqt selected check karna hoga -->
                                        </select>
                                    </div>
                                    <div class="col-lg-1 col-md-2 col-sm-12">
                                        <button type="submit" class="btn btn-primary w-100" style="padding-top: 10px; padding-bottom: 10px; background-color:#091057;">Search</button>
                                    </div>
                                    
                                </div>
                            </form>
                        </div>
                        <div class="table-responsive">
                            <table id="example" class="display table-responsive nowrap table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Sno.</th>
                                        <th>Reg. No.</th>
                                        <th>Name</th>
                                        <th>Father</th>
                                        <th>Class</th>
                                        <th>Section</th>
                                        <th>Roll</th>
                                        <th>Exam Type</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $i = 1;
                                        foreach($data as $record){
                                    ?>
                                        <tr>
                                            <td><?= $i++; ?></td>
                                            <td><?= $record['reg_no']; ?></td>
                                            <td><span style="text-transform: capitalize;"><?= $record['name']; ?></span></td>
                                            <td><span style="text-transform: capitalize;"><?= $record['fname']; ?></span></td>
                                            <td><span style="text-transform: uppercase;"><?= $record['class']; ?></span></td>
                                            <td><span style="text-transform: uppercase;"><?= $record['section']; ?></span></td>
                                            <td><span style="text-transform: uppercase;"><?= $record['roll']; ?></span></td>
                                            <td><span style="text-transform: uppercase;"><?= $record['exam_type']; ?></span></td>
                                            <td>
                                                <?php
                                                    if($record['print_status'] == 'Printed'){
                                                ?>
                                                    <span class="badge bg-success">
                                                        <i class="bi bi-printer-fill"></i> <?= $record['print_status']; ?>
                                                    </span>
                                                <?php
                                                    }else{
                                                ?>
                                                    <span class="badge bg-danger">
                                                        <i class="bi bi-x-circle-fill ms-1"></i>
                                                        Not Printed
                                                    </span>
                                                <?php
                                                    }
                                                ?>
                                            </td>
                                            <td><a href="javascript:void()" onclick="alert('This feature is under construction..')">
                                                    <span class="badge bg-primary">
                                                        <i class="bi bi-printer-fill"></i>
                                                        Re-Print
                                                    </span>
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
<!--get exam type -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sessionSelect = document.getElementById('sessionSelect');
        const examTypeSelect = document.getElementById('examTypeSelect');
        function loadExamTypes(session) {
            if(!session) return;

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
        if(sessionSelect.value) {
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