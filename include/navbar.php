<?php
$claims = require_auth(['admin', 'student', 'teacher', 'accountant', 'admission executive', 'examination executive']);
$role = $claims['role'];
?>
<div class="header-top d-flex flex-column flex-md-row justify-content-between align-items-center gap-4">
  <div class="d-flex align-items-center gap-3">
    <div class="logo-wrap">
      <img src="img/logo.png" alt="Institution Logo">
    </div>
    <div class="school-info">
      <h1 class="school-name" style="text-transform: uppercase;">Model public school</h1>
      <p class="school-meta mb-0">Smart School Management System</p>
      <p class="school-meta mb-0">Address : Main Road Sonho Chowk, Sonho Saran</p>
    </div>
  </div>
  <div class="text-md-end text-center">
    <div class="contact-item mb-1">
      <div class="director-box">
        <i class="bi bi-person-circle text-primary me-2"></i>
        <span class="fw-semibold">Director - Pappu Jee</span>
      </div>
      <i class="bi bi-telephone-fill"></i>
      <a href="tel:9304505385">+91-9304505385</a>
      <i class="bi bi-envelope-fill"></i>
      <a href="mailto:modelpublicschool9304@gmail.com">modelpublicschool9304@gmail.com</a>
    </div>
    <div class="contact-item d-flex align-items-center gap-2">
      <i class="bi bi-clock-fill"></i>
      <div class="digital-clock" id="digitalClock">
        12:00:00 AM | 01 Jan 2025
      </div>
    </div>
  </div>
</div>
<div class="container-fluid top-header">
  <div class="row" style="border-bottom: 0.1px solid #EEE;"></div>
  <!-- ✅ Desktop Navbar -->
  <div class="row mt-2 d-none d-md-flex">
    <div class="col-12 d-flex justify-content-center" id="desktop">
      <div class="navbar-btn">
        <nav>
          <a href="index"><button id="active"><i class="fas fa-tachometer-alt"></i> Dashboard</button></a>

          <?php if (in_array($role, ['admin', 'teacher', 'student', 'admission executive'], true)) : ?>
            <div class="dropdown">
              <button class="dropbtn"><i class="fas fa-graduation-cap"></i> Student</button>
              <div class="dropdown-content">
                <a href="registration"><i class="fas fa-book me-2"></i> Registration</a>
                <a href="student"><i class="fas fa-user-graduate me-2"></i> Admission</a>
              </div>
            </div>
          <?php endif; ?>

          <?php if (in_array($role, ['admin', 'teacher'], true)) : ?>
            <a href="" id="desk-top"><button><i class="fas fa-user"></i> Teacher</button></a>
          <?php endif; ?>
          <?php if (in_array($role, ['admin', 'student'], true)) : ?>
            <a href="parents" id="desk-top"><button><i class="fas fa-users"></i> Parents</button></a>
          <?php endif; ?>

          <?php if (in_array($role, ['admin', 'student', 'teacher', 'accountant', 'admission executive', 'examination executive'], true)) : ?>
            <div class="dropdown">
              <button class="dropbtn"><i class="fas fa-user"></i> Users</button>
              <div class="dropdown-content">
                <?php if(in_array($role,['admin'], true)) :  ?>
                  <a href="add-users"><i class="fas fa-user-plus me-2"></i> Add Users</a>
                <?php endif; ?>
                <?php if(in_array($role, ['admin', 'student', 'teacher', 'accountant', 'admission executive', 'examination executive'], true)) : ?>
                  <a href="view-users"><i class="fas fa-user-friends me-2"></i> View Users</a>
                <?php endif; ?>
              </div>
            </div>
          <?php endif; ?>

          <?php if (in_array($role, ['admin', 'teacher', 'accountant', 'admission executive', 'examination executive'], true)) : ?>
            <div class="dropdown">
              <button class="dropbtn"><i class="fas fa-male"></i> Staff</button>
              <div class="dropdown-content">
                <?php if(in_array($role, ['admin', 'teacher', 'accountant', 'admission executive', 'examination executive'])) : ?>
                  <a href="#"><i class="fas fa-users-cog me-2"></i> Staffs</a>
                <?php endif; ?>
                <?php if(in_array($role, ['admin'], true)) : ?>
                  <a href="#"><i class="fas fa-clipboard-check me-2"></i> Take Attendance</a>
                <?php endif; ?>
                <?php if(in_array($role, ['admin', 'teacher', 'accountant', 'admission executive', 'examination executive'])) : ?>
                  <a href="#"><i class="fas fa-table me-2"></i> View Attendance</a>
                <?php endif; ?>
              </div> 
            </div>
          <?php endif; ?>
          <?php if (in_array($role, ['admin', 'teacher', 'student'], true)) : ?>
            <div class="dropdown">
              <button class="dropbtn"><i class="fas fa-book"></i> Attendance</button>
              <div class="dropdown-content">
                <?php if(in_array($role, ['admin', 'teacher'], true)) : ?>
                  <a href="#"><i class="fas fa-clipboard-check me-2"></i> Take Attendance</a>
                <?php endif; ?>
                <?php if(in_array($role, ['admin', 'teacher', 'student'], true)) :  ?>
                  <a href="#"><i class="fas fa-table me-2"></i> View Attendance</a>
                <?php endif; ?>
              </div>
            </div>
          <?php endif; ?>

          <?php if (in_array($role, ['admin', 'examination executive', 'teacher'], true)) : ?>
            <div class="dropdown">
              <button class="dropbtn"><i class="fas fa-clipboard-check"></i> Exam</button>
              <div class="dropdown-content">
                <?php if (in_array($role, ['admin', 'examination executive'], true)) : ?>
                  <a href="admit-cards"><i class="fas fa-id-card me-2"></i> Admit Card</a>
                <?php endif; ?>
                <?php if (in_array($role, ['admin', 'examination executive', 'teacher'], true)) : ?>
                  <a href="question-paper"><i class="fas fa-tasks me-2"></i> Question Paper</a>
                <?php endif; ?>
                <?php if (in_array($role, ['admin', 'examination executive', 'teacher'], true)) : ?>
                  <a href="edit-marks"><i class="fas fa-edit me-2"></i> Edit Marks</a>
                <?php endif; ?>
                <?php if (in_array($role, ['admin', 'examination executive'], true)) : ?>
                  <a href="marksheet"><i class="fas fa-scroll me-2"></i> Marksheet</a>
                <?php endif; ?>
                <?php if (in_array($role, ['admin', 'examination executive'], true)) : ?>
                  <a href="id-cards"><i class="fas fa-user-circle me-2"></i> ID Card</a>
                <?php endif; ?>
              </div>
            </div>
          <?php endif; ?>

          <?php if (in_array($role, ['admin', 'accountant', 'student'], true)) : ?>
            <div class="dropdown">
              <button class="dropbtn"><i class="fas fa-rupee-sign"></i> Account</button>
              <div class="dropdown-content">
                <?php if (in_array($role, ['admin', 'accountant'])) : ?>
                  <a href="demand-bill"><i class="fas fa-file-invoice-dollar me-2"></i> Demand Bill</a>
                <?php endif; ?>
                <?php if (in_array($role, ['admin', 'accountant', 'student'])) : ?>
                  <a href="invoice-reports"><i class="fas fa-chart-line me-2"></i> Invoice & Reports</a>
                  <a href="previous-reports"><i class="fas fa-chart-bar me-2"></i> Previous Reports</a>
                <?php endif; ?>
              </div>
            </div>
            <div class="dropdown">
              <button class="dropbtn"><i class="fas fa-chart-bar"></i> Payment Reports</button>
              <div class="dropdown-content">
                <a href="collection-reports"><i class="fas fa-file-invoice-dollar me-2"></i> Collection Report</a>
                <a href="dues-reports"><i class="fas fa-wallet me-2"></i> Dues Reports</a>
              </div>
            </div>
          <?php endif; ?>
          <?php if (in_array($role, ['admin'])) : ?>
            <a href="" id="desk-top"><button><i class="fas fa-user-shield"></i> Administrator</button></a>
            <a href="" id="desk-top"><button><i class="fas fa-cog"></i> Setting</button></a>
          <?php endif; ?>
        </nav>
      </div>
    </div>
  </div>

  <!-- ✅ Mobile Navbar (Hamburger + Offcanvas) -->
  <div class="row d-md-none mt-2 mobile-view-area">
    <div class="col-12 d-flex justify-content-between align-items-center px-3">
      <button class="btn btn-primary" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" style="background-color: #4300ff;">
        <i class="fas fa-bars"></i>
      </button>
      <span class="fw-bold text-white">ERP School Software</span>
    </div>
  </div>
</div>
<!-- ✅ Offcanvas Sidebar Menu -->
<div class="offcanvas offcanvas-start" id="mobileMenu">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title text-white" style="text-transform: uppercase;">Model Public School</h5>
    <hr>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <ul class="list-unstyled">
      <li><a href="index" class="d-block mb-2"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a></li>
      <?php if (in_array($role, ['admin', 'teacher', 'student', 'admission executive'], true)) : ?>
        <li>
          <a class="d-block mb-2" data-bs-toggle="collapse" href="#studentMenu"><i class="fas fa-graduation-cap me-2"></i> Student</a>
          <div class="collapse ps-3" id="studentMenu">
            <a href="registration" class="d-block mb-1"><i class="fas fa-book me-2"></i> Registration</a>
            <a href="student" class="d-block mb-1"><i class="fas fa-user-graduate me-2"></i> Admission</a>
          </div>
        </li>
      <?php endif; ?>

      <?php if (in_array($role, ['admin', 'teacher'], true)) : ?>
        <li><a href="#" class="d-block mb-1"><i class="fas fa-user me-2"></i> Teacher </a></li>
      <?php endif; ?>

      <?php if (in_array($role, ['admin', 'student'], true)) : ?>
        <li><a href="parents" class="d-block mb-1"><i class="fas fa-users me-2"></i> Parents </a></li>
      <?php endif; ?>

      <?php if (in_array($role, ['admin', 'student', 'teacher', 'accountant', 'admission executive', 'examination executive'], true)) : ?>
        <li>
          <a class="d-block mb-2" data-bs-toggle="collapse" href="#usersMenu"><i class="fas fa-user me-2"></i> Users</a>
          <div class="collapse ps-3" id="usersMenu">
            <?php if(in_array($role, ['admin'])) : ?>
              <a href="add-users" class="d-block mb-1"><i class="fas fa-user-plus me-2"></i> Add Users</a>
            <?php endif; ?>
            <?php if(in_array($role, ['admin', 'student', 'teacher', 'accountant', 'admission executive', 'examination executive'], true)) : ?>
              <a href="view-users" class="d-block mb-1"><i class="fas fa-user-friends me-2"></i> View Users</a>
            <?php endif; ?>
          </div>
        </li>
      <?php endif; ?>

      <?php if (in_array($role, ['admin', 'teacher', 'accountant', 'admission executive', 'examination executive'], true)) : ?>
        <li>
          <a class="d-block mb-2" data-bs-toggle="collapse" href="#staffMenu"><i class="fas fa-male me-2"></i> Staff</a>
          <div class="collapse ps-3" id="staffMenu">
            <?php if(in_array($role, ['admin', 'teacher', 'accountant', 'admission executive', 'examination executive'], true)) :  ?>
              <a href="#"><i class="fas fa-users-cog me-2"></i> Staffs</a>
            <?php endif; ?>
            <?php if(in_array($role, ['admin'], true)) : ?>
              <a href="#"><i class="fas fa-clipboard-check me-2"></i> Take Attendance</a>
            <?php endif; ?>
            <?php if(in_array($role, ['admin', 'teacher', 'accountant', 'admission executive', 'examination executive'], true)) : ?>
              <a href="#"><i class="fas fa-table me-2"></i> View Attendance</a>
            <?php endif; ?>
          </div>
        </li>
      <?php endif; ?>

      <?php if (in_array($role, ['admin', 'teacher', 'student'], true)) : ?>
        <li>
          <a class="d-block mb-2" data-bs-toggle="collapse" href="#attendanceMenu"><i class="fas fa-book me-2"></i> Attendance</a>
          <div class="collapse ps-3" id="attendanceMenu">
          <?php if(in_array($role, ['admin', 'teacher'], true)) : ?>
            <a href="#"><i class="fas fa-clipboard-check me-2"></i> Take Attendance</a>
          <?php endif; ?>
          <?php if(in_array($role, ['admin', 'teacher', 'student'], true)) : ?>
            <a href="#"><i class="fas fa-table me-2"></i> View Attendance</a>
          <?php endif; ?>
          </div>
        </li>
      <?php endif; ?>

      <?php if (in_array($role, ['admin', 'examination executive', 'teacher'])) : ?>
        <li>
          <a class="d-block mb-2" data-bs-toggle="collapse" href="#examMenu"><i class="fas fa-clipboard-check me-2"></i> Exam</a>
          <div class="collapse ps-3" id="examMenu">
            <?php if (in_array($role, ['admin', 'examination executive'])) : ?>
              <a href="admit-cards"><i class="fas fa-id-card me-2"></i> Admit Card</a>
            <?php endif; ?>
            <?php if (in_array($role, ['admin', 'examination executive', 'teacher'])) : ?>
              <a href="question-paper"><i class="fas fa-tasks me-2"></i> Question Paper</a>
            <?php endif; ?>
            <?php if (in_array($role, ['admin', 'examination executive', 'teacher'])) : ?>
              <a href="edit-marks"><i class="fas fa-edit me-2"></i> Edit Marks</a>
            <?php endif; ?>
            <?php if (in_array($role, ['admin', 'examination executive'])) : ?>
              <a href="marksheet"><i class="fas fa-scroll me-2"></i> Marksheet</a>
            <?php endif; ?>
            <?php if (in_array($role, ['admin', 'examination executive'])) : ?>
              <a href="id-cards"><i class="fas fa-user-circle me-2"></i> ID Card</a>
            <?php endif; ?>
          </div>
        </li>
      <?php endif; ?>

      <?php if (in_array($role, ['admin', 'accountant', 'student'])) : ?>
        <li>
          <a class="d-block mb-2" data-bs-toggle="collapse" href="#accountMenu"><i class="fas fa-rupee-sign me-2"></i> Account</a>
          <div class="collapse ps-3" id="accountMenu">
            <?php if (in_array($role, ['admin', 'accountant'])) : ?>
              <a href="demand-bill"><i class="fas fa-file-invoice-dollar me-2"></i> Demand Bill</a>
            <?php endif; ?>
            <?php if (in_array($role, ['admin', 'accountant', 'student'])) : ?>
              <a href="invoice-reports"><i class="fas fa-chart-line me-2"></i> Invoice & Reports</a>
              <a href="previous-reports"><i class="fas fa-chart-bar me-2"></i> Previous Reports</a>
            <?php endif; ?>
          </div>
        </li>
        <li>
          <a class="d-block mb-2" data-bs-toggle="collapse" href="#paymentMenu"><i class="fas fa-chart-bar me-2"></i> Payment Reports</a>
          <div class="collapse ps-3" id="paymentMenu">
            <a href="collection-reports"><i class="fas fa-file-invoice-dollar me-2"></i> Collection Report</a>
            <a href="dues-reports"><i class="fas fa-wallet me-2"></i> Dues Reports</a>
          </div>
        </li>
      <?php endif; ?>
      <?php if (in_array($role, ['admin'], true)) : ?>
        <li><a href="#"><i class="fas fa-user-shield me-2"></i> Administrator</a></li>
        <li><a href="#"><i class="fas fa-cog me-2"></i> Setting</a></li>
      <?php endif; ?>

      <li>
        <a href="javascript:void(0)">
          <form action="api/login/logout.php" method="POST">
            <button type="submit"><i class="fas fa-sign-out-alt me-2"></i> Logout</button>
          </form>
        </a>
      </li>
    </ul>
  </div>
</div>