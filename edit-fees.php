<?php
    date_default_timezone_set('Asia/Kolkata');
    require __DIR__ . '/api/login/check_auth.php';
    require __DIR__ . '/api/login/auth.php';

    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Cache-Control: post-check=0, pre-check=0", false);
    header("Pragma: no-cache");
    header("Expires: 0");
    $claims = require_auth(['admin']);   
    
    include 'sql/config.php';
    include 'include/header.php';
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    if(isset($_GET['reg_id']) && isset($_GET['session'])){
        $reg_no = $_GET['reg_id'];
        $session = $_GET['session'];
    }

    $sql = $conn->prepare("
        SELECT f.*,r.name,r.fname,r.mobile,r.class,r.section,r.roll
        FROM tbl_fees f
        INNER JOIN registration r ON f.reg_no = r.reg_no AND f.session = r.session
        WHERE f.reg_no = ? AND f.session = ?
    ");
    $sql->bind_param('ss', $reg_no,$session);
    $sql->execute();
    $result = $sql->get_result();
    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
    }

    $sql_payment = $conn->prepare("SELECT * FROM tbl_demand WHERE reg_no = ? AND session = ?");
    $sql_payment->bind_param('ss', $reg_no, $session);
    $sql_payment->execute();
    $result_payment = $sql_payment->get_result();
    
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
                        <a href="student" style="margin-left: 20px; font-family: 'Exo 2';"><i class="fas fa-user" style="padding-right: 5px;"></i> Student Panel</a>
                        <span style="margin-left: 7px; margin-right: 7px; font-weight: 200; font-family: 'Exo 2';"><i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></span><span> Edit Fees</span>
                    </div>
                </div> 
            </div>
        </div>
    </section>
    <section>
        <div id="toast1" class="toast1 hidden"></div>
        <div class="container-fluid">
                <div class="row">
                    <div class="col-12 whole-section">
                        <div class="student-edit">
                        <span>Edit Student Fees</span><hr>  
                            <form id="editFees" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="reg_no" value="<?= $row['reg_no']; ?>">
                                <input type="hidden" name="session" value="<?= $row['session']; ?>">
                                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                <div class="personal-details">
                                    <div class="table table-responsive">
                                        <table class="table table-bordered w-100">
                                            <thead>
                                                <tr>
                                                    <th>Reg. No.</th>
                                                    <th>Name</th>
                                                    <th>Father</th>
                                                    <th>Mobile</th>
                                                    <th>Class</th>
                                                    <th>Section</th>
                                                    <th>Roll</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td><span style="text-transform: uppercase;"><?= $row['reg_no']; ?></span></td>
                                                    <td><span style="text-transform: capitalize;"><?= $row['name']; ?></span></td>
                                                    <td><span style="text-transform: capitalize;"><?= $row['fname']; ?></span></td>
                                                    <td><span style="text-transform: capitalize;"><?= $row['mobile']; ?></span></td>
                                                    <td><span style="text-transform: uppercase;"><?= $row['class']; ?></span></td>
                                                    <td><span style="text-transform: uppercase;"><?= $row['section']; ?></span></td>
                                                    <td><span><?= $row['roll']; ?></span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="row">
                                        <!-- <div class="col-12">
                                            <span>Fees Details ( शुल्क विवरण ) ---</span><hr>
                                        </div> -->
                                        <div class="col-12">
                                            <div class="table-responsive" id="personal-fee">
                                                <table class="table table-bordered w-100">
                                                   <thead>
                                                        <tr>
                                                            <th>School Fee</th>
                                                            <th>Transport & Other Fee</th>
                                                            <th>Back Dues</th>
                                                            <th>Total</th>
                                                            <th>Month Years</th>
                                                        </tr>
                                                   </thead>
                                                   <tbody>
                                                        <tr>
                                                            <td>
                                                                <div class="input-group">
                                                                    <input type="text" name="tution_fee" value="<?= $row['tution_fee']; ?>" class="form-control" id="tution_fee" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="Enter Tution Fee">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="input-group">
                                                                    <input type="text" name="transport_and_other_fee" value="<?= $row['transport_and_other_fee']; ?>" class="form-control" id="tranport_fee" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="Enter Transport & Other Fee">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="input-group">
                                                                    <input type="text" name="back_dues" value="<?= $row['back_dues']; ?>" class="form-control" id="back_dues" onchange="Bill()" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="Back Dues">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="input-group">
                                                                    <input type="text" name="total" value="<?= $row['total']; ?>" class="form-control" id="total" readonly>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                 <?php
                                                                        if($result_payment->num_rows > 0){
                                                                            $payment_row = $result_payment->fetch_assoc();
                                                                    ?>
                                                                        <div class="input-group">
                                                                            <input type="text" name="month_years" value="<?= $row['month_year']; ?>" class="form-control" readonly>
                                                                        </div> 
                                                                    <?php
                                                                        }else{
                                                                    ?>
                                                                        <div class="input-group">
                                                                            <?php
                                                                                $start = new DateTime('2000-01');
                                                                                $end = new DateTime();
                                                                                echo '<select class="form-select" id="month_years" name="month_years">';
                                                                                while($start < $end){
                                                                                    $value = $start->format('F Y');
                                                                                    $selected = ($value == date('F Y')) ? 'selected' : '';
                                                                                    echo "<option value=\"$value\" $selected>$value</option>";
                                                                                    $start->modify('+1 month');
                                                                                }
                                                                                echo '</select>';
                                                                            ?>  
                                                                        </div>
                                                                    <?php
                                                                        }
                                                                    ?>
                                                            </td>
                                                        </tr>
                                                   </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        </div> 
                                        <div class="row student-btn">
                                            <div class="col-12">
                                                <div style="display: block; float: right;">
                                                    <input type="submit" name="ok" onclick="return confirm('Are you sure want to update ?');" value="Update">
                                                </div>
                                            </div>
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
    // Function to calculate total
    function calculateTotal() {
        const tution = parseFloat(document.getElementById('tution_fee').value) || 0;
        const transport = parseFloat(document.getElementById('tranport_fee').value) || 0;
        const backDues = parseFloat(document.getElementById('back_dues').value) || 0;

        const total = tution + transport + backDues;
        document.getElementById('total').value = total;
    }

    // Add event listeners
    document.getElementById('tution_fee').addEventListener('input', calculateTotal);
    document.getElementById('tranport_fee').addEventListener('input', calculateTotal);
    document.getElementById('back_dues').addEventListener('input', calculateTotal);

    // Optional: call on page load if values exist
    window.addEventListener('load', calculateTotal);
</script>

<script>
    const editFees = document.getElementById('editFees');
    editFees.addEventListener('submit', async function(e){
        e.preventDefault();
        const formData = new FormData(editFees);
        try {
            const response = await fetch('api/student_admission/edit-fees.php', {
                method:'POST',
                body:formData
            });
            const res = await response.json();
            if(res.success && res.redirect){
                Toastify({
                    text: res.message || "Fees Updated Successfully ✅",
                    duration: 3000,
                    close: true,
                    gravity: "top", // top or bottom
                    position: "right", // left, center, right
                    style: {
                        background: "#ffffff",
                        color: "#28a745",  // green text
                        borderLeft: "4px solid #28a745",
                        boxShadow: "0 4px 6px rgba(0,0,0,0.1)"
                    }
                }).showToast();
                setTimeout(() => {
                    window.location.href = res.redirect;
                }, 3000);
            }else{
                Toastify({
                    text: res.message || "Update Failed ❌",
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    style: {
                        background: "#ffffff",
                        color: "#dc3545",  // red text
                        borderLeft: "4px solid #dc3545",
                        borderRadius: "8px",
                        boxShadow: "0 4px 6px rgba(0,0,0,0.1)"
                    }
                }).showToast();
            }
        } catch (error) {
            Toastify({
                text: "Something went wrong ❌",
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                style: {
                    background: "#ffffff",
                    color: "#ffc107",  // yellow text
                    borderLeft: "4px solid #ffc107",
                    borderRadius: "8px",
                    boxShadow: "0 4px 6px rgba(0,0,0,0.1)"
                }
            }).showToast();
            console.error(error);
        }
    });
</script>

<?php
    include 'include/footer.php';
?>