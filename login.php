<?php
if (isset($_COOKIE['school_erp_token'])) {
    header("Location: index");
    exit;
}
session_start();
$error = $_GET['error'] ?? '';
$msg = '';
$type = 'error';

if ($error === 'required') {
    $msg = '⚠ Username and Password and Role required';
} elseif ($error === 'invalid') {
    $msg = '❌ Invalid username or password or role';
} elseif ($error === 'method') {
    $msg = '⚠ Invalid request method';
} elseif ($error === 'unauthorized') {
    $msg = '🚫 Unauthorized access. You do not have permission to access this page.';
} elseif ($error === 'logout') {
    $msg = '✅ You have been logged out';
    $type = 'success';
}
?>
<?php include 'include/header.php'; ?>
<style>
    body {
        background: linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.55)),
            url("img/school-buiding.jpg") no-repeat center center fixed;
        background-size: cover;
    }
    main {
        padding-top: 10% !important;
        margin-top: 0 !important;
    }
    .instruction-panel {
        background: rgba(0, 0, 0, 0.25);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.15);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
        color: #ffffff;
    }
</style>
<main>
    <section>
        <div class="top-login">
            <h1 class="erp-title">
                Welcome to <span style="text-transform: uppercase;">Model Public School</span>
            </h1>
            <div class="erp-badge">
                <i class="fas fa-school"></i>
                ERP School Software
            </div>
        </div>
    </section>
    <section class="login-whole">
        <div class="container">
            <form action="api/login/login.php" method="POST">
                <div class="row mt-2">
                    <div class="col-lg-9 col-md-10 col-sm-12 d-flex justify-content-center align-items-center">
                        <div class="instruction-panel p-4 rounded-4 shadow-lg">
                            <h3>Welcome to Model Public School ERP System</h3>
                            <p>Streamline your school's daily operations with ease. Follow these instructions to login successfully:</p>
                            <ul>
                                <li><b>Select your Role:</b> Choose the correct role (Admin, Teacher, Student, Accountant, Exam).</li>
                                <li><b>Enter your Username:</b> Use the registered email or username provided by the school.</li>
                                <li><b>Enter your Password:</b> Ensure your password is correct. Case-sensitive.</li>
                                <li><b>Forgot Password:</b> Click on "Forgot Password?" to reset your password securely.</li>
                            </ul>
                            <p class="highlight">Ensure your credentials are correct to access all features securely. For support, contact the administration office.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-8 col-sm-12">
                        <div class="login-form p-3">
                            <div class="login-img">
                                <img src="img/account-protection.png" alt="account-protection" height="80px" width="80px">
                                <p><b>Account Login</b></p>
                            </div>
                            <div class="form-group erp-input">
                                <i class="fas fa-users"></i>
                                <select class="form-control" name="role" id="usertype">
                                    <option value="">Select User Type</option>
                                    <option value="admin">Admin</option>
                                    <option value="admission executive">Admission Executive</option>
                                    <option value="examination executive">Examination Executive</option>
                                    <option value="teacher">Teacher</option>
                                    <option value="student">Student</option>
                                    <option value="accountant">Accountant</option>
                                </select>
                            </div>
                            <div class="form-group erp-input mt-2">
                                <i class="fas fa-user"></i>
                                <input type="email" name="username" class="form-control" id="username" placeholder="Enter your username">
                            </div>

                            <div class="form-group erp-input mt-2">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="password" class="form-control" id="password" placeholder="Enter your password">
                            </div>

                            <button type="submit" class="btn erp-btn w-100 mt-3">
                                Login
                            </button>
                            <div style="display: block; text-align: center; padding-top: 10px;">
                                <a href="" style="text-decoration: none;">Forget Password</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
</main>
<!-- login.php ke footer -->
<script>
    const errorMsg = <?= json_encode($msg) ?>;

    if (errorMsg) {
        const bgColor = <?= json_encode($error === 'logout' ? '#2ecc71' : '#e74c3c') ?>;
        Toastify({
            text: errorMsg,
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: bgColor,
            close: true,
        }).showToast();
    }
</script>
<script>
    if (window.history && window.history.pushState) {
        window.history.pushState(null, null, window.location.href);
        window.onpopstate = function() {
            window.location.replace('login?error=logout');
        };
    }
</script>

<?php include 'include/footer.php'; ?>