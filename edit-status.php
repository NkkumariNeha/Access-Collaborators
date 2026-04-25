<?php
    date_default_timezone_set('Asia/Kolkata');
    require __DIR__ . '/api/login/check_auth.php';
    require __DIR__ . '/api/login/auth.php';

    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Cache-Control: post-check=0, pre-check=0", false);
    header("Pragma: no-cache");
    header("Expires: 0");
    $claims = require_auth(['admin', 'admission executive']);

    // get details from the registration
    if(isset($_GET['reg_id']) && isset($_GET['session'])){
        $reg_no = $_GET['reg_id'];
        $session = $_GET['session'];
    }

    $sql = $conn->prepare("SELECT * FROM registration WHERE reg_no = ? AND session = ?");
    $sql->bind_param('ss', $reg_no,$session);
    $sql->execute();
    $result = $sql->get_result();
    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
    }

    if(!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    include 'include/header.php';
?>

<header>
    <?php include 'include/navbar.php'; ?>
</header>
<main>
    <section>
        <div class="container-fluid mt-3">
            <div class="row">
                <div class="col-12 col-md-5 col-lg-5">
                    <div class="home-title">
                        <a href="" style="font-size: 25px; border-right: 0.1px solid #313131; padding-right: 20px;">Dashboard</a>
                        <a href="registration" style="margin-left: 20px; font-family: 'Exo 2';"><i class="fas fa-user" style="padding-right: 5px;"></i> Student Registration Panel</a>
                        <span style="margin-left: 7px; margin-right: 7px; font-weight: 200; font-family: 'Exo 2';"><i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></span><span>Edit Status</span>
                    </div>
                </div> 
            </div>
        </div>
    </section>
    <section>
        <div id="loader" style="display:none;">
            <div class="overlay">
                <div class="spinner"></div>
                <div>
                <p>Please Wait...</p>
                </div>
            </div>
        </div>
        <div id="toast" class="toast hidden"></div>
        <div class="container-fluid">
            <form id="editStatus" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="reg_no" value="<?= $row['reg_no']; ?>">
                <input type="hidden" name="session" value="<?= $row['session']; ?>">
                <div class="row">
                    <div class="col-12 whole-section">
                        <div class="row">
                            <div class="col-lg-4 col-md-4 col-sm-12"></div>
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="student-view">
                                    <span>Edit Student Status</span><hr> 
                                    <!-- <div class="mb-3">
                                        <label for="exampleInputEmail1" class="form-label">Status</label>
                                        <select class="form-select" name="status" id="rclass" aria-label="Default select example">
                                            <option value="1" <?php echo ($row['status'] === 1) ? 'selected' : ''; ?>>Active</option>
                                            <option value="2" <?php echo ($row['status'] === 2 ) ? 'selected' : ''; ?>>Suspended</option>
                                        </select>
                                    </div> -->
                                    <div class="d-flex justify-content-between">
                                         <div class="form-check form-switch small-toggle">
                                            <input type="hidden" name="status" value="2">
                                            <input class="form-check-input" 
                                                type="checkbox" 
                                                role="switch" 
                                                id="statusToggle" 
                                                name="status"
                                                value="1"
                                                <?php echo ($row['status'] == 1) ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="statusToggle">
                                                <?php echo ($row['status'] == 1) ? 'Active' : 'Suspended'; ?>
                                            </label>
                                        </div> 
                                        <button type="submit" name="ok" 
                                            onclick="return confirm('Are you sure want to update this details ?')" 
                                            class="btn btn-primary active-btn-std">
                                            <i class="bi bi-pencil-square"></i> Update
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>   
        </div>
    </section>
</main>
<script>
    const toggle = document.getElementById('statusToggle');
    const label = document.querySelector('label[for="statusToggle"]');

    toggle.addEventListener('change', function () {
        if (this.checked) {
            this.value = 1; 
            label.innerText = "Active";
        } else {
            this.value = 2; 
            label.innerText = "Suspended";
        }
    });
</script>
<script>
    // insert
    let editStatus = document.getElementById('editStatus');
    editStatus.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(editStatus);
        document.getElementById('loader').style.display = 'block';

        try{
            const response = await fetch('api/student_admission/update-status.php', {
                method : 'POST',
                body:formData
            });
            const result = await response.json();
            document.getElementById('loader').style.display = 'none';

            showToast(result.message, !result.success);
            if(result.success && result.redirect){
                setTimeout(() => window.location.href = result.redirect, 2000);
                setTimeout(() => window.location.reload(), 5000);
            }else{
                showToast(result.message, true);
                setTimeout(() => {
                    window.location.reload();
                }, 5000);
            }
        }catch(error){
            document.getElementById('loader').style.display = 'none';
            alert("Something Went Wrong");
            console.error(error);
        }
    })
</script>

<?php
    include 'include/footer.php';
?>