<?php
// declare(strict_types=1);
ob_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

// require __DIR__ . '/api/login/check_auth.php';
require __DIR__ . '/api/login/auth.php';
$claims = require_auth(['admin', 'student', 'teacher', 'accountant', 'admission executive', 'examination executive']);
$role = $claims['role'];
$role_id = $claims['role_id'];
$student_reg = $conn->prepare("SELECT reg_no FROM registration WHERE reg_no = ?");
$student_reg->bind_param('s', $role_id);
$student_reg->execute();
$student_regId = $student_reg->get_result()->fetch_assoc();
$reg_no = $student_regId['reg_no'] ?? null;

// gete data from all month dynamic 
$currentYear = date('Y');
if (in_array($role, ['admin', 'accountant'], true)) {
    $stmt = $conn->prepare("
        SELECT 
            MONTH(STR_TO_DATE(month_year, '%M %Y')) AS month_number,
            SUM(total) AS total_amount,
            SUM(paid) AS paid_amount
        FROM tbl_demand
        WHERE YEAR(STR_TO_DATE(month_year, '%M %Y')) = ?
        GROUP BY MONTH(STR_TO_DATE(month_year, '%M %Y'))
        ORDER BY MONTH(STR_TO_DATE(month_year, '%M %Y'))
    ");
    $stmt->bind_param('i', $currentYear);
} elseif ($role === 'student') {
    $stmt = $conn->prepare("
        SELECT 
            MONTH(STR_TO_DATE(month_year, '%M %Y')) AS month_number,
            SUM(total) AS total_amount,
            SUM(paid) AS paid_amount
        FROM tbl_demand
        WHERE 
            YEAR(STR_TO_DATE(month_year, '%M %Y')) = ?
            AND reg_no = ?
        GROUP BY MONTH(STR_TO_DATE(month_year, '%M %Y'))
        ORDER BY MONTH(STR_TO_DATE(month_year, '%M %Y'))
    ");
    $stmt->bind_param('is', $currentYear, $reg_no);
}
$stmt->execute();
$result = $stmt->get_result();

$months = [
    1 => "Jan",
    2 => "Feb",
    3 => "Mar",
    4 => "Apr",
    5 => "May",
    6 => "Jun",
    7 => "Jul",
    8 => "Aug",
    9 => "Sep",
    10 => "Oct",
    11 => "Nov",
    12 => "Dec"
];

$chartData = [];

foreach ($months as $num => $name) {
    $chartData[$num] = [
        "name" => $name,
        "total" => 0,
        "paid" => 0,
        "percent" => 0
    ];
}

while ($row = $result->fetch_assoc()) {

    $total = $row['total_amount'] ?? 0;
    $paid  = $row['paid_amount'] ?? 0;

    $percent = ($total > 0) ? ($paid / $total) * 100 : 0;

    $chartData[$row['month_number']] = [
        "name" => $months[$row['month_number']],
        "total" => $total,
        "paid" => $paid,
        "percent" => $percent
    ];
}

$currentMonth = date("n");
$currentPercent = $chartData[$currentMonth]['percent'];
?>
<?php
include 'cardarray.php';
?>
<?php include 'include/header.php'; ?>
<header>
    <?php include 'include/navbar.php'; ?>
</header>

<!--Body area here -->
<main>
    <section>
        <div class="container-fluid mt-3">
            <div class="row">
                <div class="col-lg-3 col-md-3 col-sm-12">
                    <div class="home-title">
                        <a href="" style="font-size: 25px; border-right: 0.1px solid #313131; padding-right: 20px;">Dashboard</a>
                        <a href="javascript:void(0)" style="margin-left: 20px; font-family: 'Exo 2';"><i class="fas fa-home" style="padding-right: 5px;"></i> Anlysis</a>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-6 col-sm-12">
                    <div class="marquee-container">
                        <div class="marquee">
                            <div class="scroll" id="scrollText">
                                <!-- <span class="diya"><span class="flame"></span></span> -->
                                <span class="text-glow">🎉 Welcome to ARSASOFT TECHNOLOGY ERP – Smart School Management System 🎇</span>
                                <!-- <span class="diya"><span class="flame"></span></span> -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-3 col-lg-3 col-sm-12 home-amount">
                    <div class="total-print" style="float: right;">
                        <a href="javascript:void(0)" style="margin-left: 20px; font-family: 'Exo 2';"> <i class="far fa-user" style="margin-right: 7px;"></i> <b>Welcome</b>, <?= htmlspecialchars($claims['name'], ENT_QUOTES, 'UTF-8') ?></span></a>
                        <form action="api/login/logout.php" method="POST">
                            <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="row">
                <?php
                $visibleCount = 0;
                foreach ($cards as $card) {
                    $isAllowed = in_array($role, $card['roles'], true);
                    if ($visibleCount >= 4 && !$isAllowed) {
                        continue;
                    }
                    $isClickable = ($visibleCount < 4) ? $isAllowed : true;
                    $visibleCount++;
                ?>
                    <div class="col-lg-3 col-md-6 col-sm-12" id="home-page-mobile">
                        <?php $isClickable = in_array($role, $card['roles']); ?>
                        <?php if ($isClickable) : ?>
                            <a href="<?= $card['url']; ?>">
                            <?php endif; ?>
                            <div class="home-card" style="background-color:<?= $card['card-color']; ?>; border-left: 3px solid <?= $card['border-left']; ?>; cursor:<?= $isClickable ? 'pointer' : 'default'; ?>;">
                                <div class="home-card-left">
                                    <i class="<?= $card['icon']; ?>" style="color:<?= $card['color']; ?>; background-color: <?= $card['bg-color']; ?>;"></i>
                                </div>
                                <div class="home-card-right">
                                    <div style="display: block; float: right;">
                                        <div class="num" data-target="<?= $card['num']; ?>" style="color:<?= $card['num-color']; ?>">0</div>
                                        <div class="title" style="color: <?= $card['num-color']; ?>;">
                                            <?= $card['title']; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php if ($isClickable) : ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    </section>
    <section>
        <div class="container-fluid">
            <div class="row">
                <?php if (in_array($role, ['admin', 'accountant', 'student'], true)) : ?>
                    <div class="col-lg-8 col-md-8 col-sm-12" id="home-page-mobile">
                        <div class="chart-card">
                            <div class="chart-title"><b><?= date('F Y') ?></b>, Monthly Revenue</div>
                            <div class="percentage-circle" aria-label="Average monthly collection 61.7 percent">
                                <svg>
                                    <circle class="bg" cx="60" cy="60" r="54"></circle>
                                    <circle class="progress" cx="60" cy="60" r="54"></circle>
                                </svg>
                                <div class="percentage-text">
                                    <?= number_format($currentPercent, 1) ?>%
                                </div>
                            </div>

                            <div class="chart">
                                <?php
                                $maxPaid = max(array_column($chartData, "paid"));
                                if ($maxPaid == 0) $maxPaid = 1;
                                foreach ($chartData as $m):
                                    $barHeight = ($m["paid"] / $maxPaid) * 100;
                                ?>
                                    <div class="bar-container">
                                        <div class="bar" style="height: <?= $barHeight ?>%;">
                                            <span>₹<?= $m['paid'] ?></span>
                                        </div>
                                        <div class="month"><?= $m['name'] ?></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="bottom-text">Average monthly Collection for every Student</div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="col-lg-2 col-md-2 col-sm-12" id="home-page-mobile">
                    <?php if (in_array($role, ['admin', 'accountant'], true)) : ?>
                        <div class="software-porform" style="height: 95px!important;">
                            <a href="invoice-reports"><button class="payment-btn-home"><i class="fas fa-rupee-sign"></i></button></a>
                        </div>
                        <div class="software-porform" style="height: 95px!important;" id="reminder">
                            <div style="display: block; text-align: center;">
                                <a href="#" style="font-size: 15px!important;"><button class="payment-btn-home" style="background-color: #4300FF;"><i class="fas fa-bell"></i></button></a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="software-porform">
                        <span>Software Performance</span>
                        <div class="progress-circle">
                            <svg width="120" height="120" viewBox="0 0 120 120">
                                <circle class="bg" cx="60" cy="60" r="54" stroke="#eee" stroke-width="12" fill="none" />
                                <circle class="progress" cx="60" cy="60" r="54" stroke="#00c853" stroke-width="12" fill="none"
                                    stroke-linecap="round" stroke-dasharray="339.292" stroke-dashoffset="339.292" />
                            </svg>
                            <div class="percentage-text">100%</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-2 col-md-2 col-sm-12" id="home-page-mobile">
                    <?php if (in_array($role, ['admin', 'accountant'], true)) : ?>
                        <div class="software-porform" style="height: 95px!important;" id="desk-reminder">
                            <a href="#" style="font-size: 15px!important;"><button class="payment-btn-home" style="background-color: #4300FF;"><i class="fas fa-bell"></i></button></a>
                        </div>
                    <?php endif; ?>

                    <div class="software-porform">
                        <span>Software Speed</span>
                        <div class="progress-circle">
                            <svg width="120" height="120" viewBox="0 0 120 120">
                                <circle class="bg" cx="60" cy="60" r="54" stroke="#eee" stroke-width="12" fill="none" />
                                <circle class="progress" cx="60" cy="60" r="54" stroke="#00c853" stroke-width="12" fill="none"
                                    stroke-linecap="round" stroke-dasharray="339.292" stroke-dashoffset="339.292" />
                            </svg>
                            <div class="percentage-text">100%</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<!--Body Section -->

<script>
    // Stroke dashoffset calculation for 61.7%
    const progressCircle = document.querySelector('.percentage-circle .progress');
    const radius = 54;
    const circumference = 2 * Math.PI * radius;
    const percentage = 61.7;
    const offset = circumference * (1 - percentage / 100);
    progressCircle.style.strokeDasharray = circumference;
    progressCircle.style.strokeDashoffset = offset;
</script>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const circles = document.querySelectorAll(".progress-circle");

        circles.forEach((circleWrapper) => {
            const circle = circleWrapper.querySelector(".progress");
            const percentageText = circleWrapper.querySelector(".percentage-text");

            const radius = circle.r.baseVal.value;
            const circumference = 2 * Math.PI * radius;

            let currentFrame = 0;
            const animationDuration = 2000; // animation time in ms
            const frameDuration = 1000 / 60; // 60 fps
            const totalFrames = Math.round(animationDuration / frameDuration);

            circle.style.strokeDasharray = circumference;
            circle.style.strokeDashoffset = circumference;

            function animate() {
                currentFrame++;
                const progressRatio = currentFrame / totalFrames;
                const dashoffset = circumference * (1 - progressRatio);
                circle.style.strokeDashoffset = dashoffset;
                percentageText.textContent = Math.round(progressRatio * 100) + "%";

                if (currentFrame < totalFrames) {
                    requestAnimationFrame(animate);
                } else {
                    percentageText.textContent = "100%";
                }
            }

            animate();
        });
    });
</script>
<script>
    const scrollText = document.getElementById('scrollText');
    // Mouse over → stop animation
    scrollText.addEventListener('mouseenter', () => {
        scrollText.style.animationPlayState = 'paused';
    });

    // Mouse out → start animation
    scrollText.addEventListener('mouseleave', () => {
        scrollText.style.animationPlayState = 'running';
    });
</script>
<?php include 'include/footer.php'; ?>
<?php ob_end_flush(); ?>