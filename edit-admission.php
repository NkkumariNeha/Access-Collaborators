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
if (isset($_GET['id'])) {
    $id = $_GET['id'];
}

$sql = $conn->prepare("SELECT * FROM registration WHERE id = ?");
$sql->bind_param('i', $id);
$sql->execute();
$result = $sql->get_result();
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
}

if (!isset($_SESSION['csrf_token'])) {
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
                        <span style="margin-left: 7px; margin-right: 7px; font-weight: 200; font-family: 'Exo 2';"><i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></span><span>Edit Registration</span>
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
            <form id="editAdmission" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="id" value="<?= $row['id']; ?>">
                <div class="row">
                    <div class="col-12 whole-section">
                        <div class="student-view">
                            <span>Edit Student Registration</span>
                            <hr>
                            <div class="personal-details">
                                <span>Personal Details ---</span>
                                <hr>
                                <div class="row">
                                    <div class="col-lg-4 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Name ( विद्यार्थी का नाम )</label>
                                            <input type="text" name="name" value="<?= $row['name']; ?>" class="form-control" id="name" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" aria-describedby="emailHelp">
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Father's Name ( विद्यार्थी के पिता का नाम )</label>
                                            <input type="text" name="fname" value="<?= $row['fname']; ?>" class="form-control" id="fname" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" aria-describedby="emailHelp">
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Mother's Name ( विद्यार्थी के माता का नाम )</label>
                                            <input type="text" name="mname" value="<?= $row['mname']; ?>" class="form-control" id="mname" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" aria-describedby="emailHelp">
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="dob" class="form-label">Date of Birth ( जन्मतिथि )</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-primary text-white"><i class="fas fa-calendar-alt"></i></span>
                                                <input type="date" name="dob" value="<?= $row['dob']; ?>" class="form-control" id="dob">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="dob" class="form-label">Mobile No. ( मोबाइल नंबर )</label>
                                            <div class="input-group">
                                                <input type="text" name="mobile" value="<?= $row['mobile']; ?>" class="form-control" id="mobile" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="dob" class="form-label">Alt. Mobile No. ( वैकल्पिक मोबाइल नंबर ) </label>
                                            <div class="input-group">
                                                <input type="text" name="altmobile" value="<?= $row['altmobile']; ?>" class="form-control" id="altmobile" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="dob" class="form-label">Email Id ( इमेल आईडी )</label>
                                            <div class="input-group">
                                                <input type="email" name="email" value="<?= $row['email']; ?>" class="form-control" id="email">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="dob" class="form-label">Blood Group ( रक्त समूह )</label>
                                            <div class="input-group">
                                                <input type="text" name="bgroup" value="<?= $row['bgroup']; ?>" class="form-control" id="bgroup" oninput="this.value = this.value.replace(/[^a-zA-Z+-]/g, '')">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="dob" class="form-label">Aadhar Number ( आधार संख्या )</label>
                                            <div class="input-group">
                                                <input type="text" name="adhar" value="<?= $row['adhar']; ?>" class="form-control" id="radhar" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="Enter 12 Digit Adhar No." required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="row">
                                            <div class="col-lg-8 col-md-8 col-sm-12">
                                                <div class="mb-3">
                                                    <label for="gender" class="form-label">Gender ( लिंग )</label>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-12">
                                                <div class="radio-group">
                                                    <label class="custom-radio">
                                                        <input type="radio" name="gender" value="male"
                                                            <?php if ($row['gender'] == 'male') echo 'checked'; ?> />
                                                        <span class="radio-btn"></span>
                                                        Male ( पुरुष )
                                                    </label>
                                                    <label class="custom-radio">
                                                        <input type="radio" name="gender" value="female"
                                                            <?php if ($row['gender'] == 'female') echo 'checked'; ?> />
                                                        <span class="radio-btn"></span>
                                                        Female ( स्त्री )
                                                    </label>
                                                    <label class="custom-radio">
                                                        <input type="radio" name="gender" value="female"
                                                            <?php if ($row['gender'] == 'other') echo 'checked'; ?> />
                                                        <span class="radio-btn"></span>
                                                        Other ( अन्य )
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="dob" class="form-label">Religion ( धर्म )</label>
                                            <select class="form-select" name="religion" id="religion" aria-label="Default select example">
                                                <option value="" <?php echo empty($row['religion']) ? 'selected' : ''; ?>>-- Select Religion --</option>
                                                <option value="hindu" <?php echo ($row['religion'] == 'hindu') ? 'selected' : ''; ?>>Hindu</option>
                                                <option value="islam" <?php echo ($row['religion'] == 'islam') ? 'selected' : ''; ?>>Islam</option>
                                                <option value="christianity" <?php echo ($row['religion'] == 'christianity') ? 'selected' : ''; ?>>Christianity</option>
                                                <option value="sikh" <?php echo ($row['religion'] == 'sikh') ? 'selected' : ''; ?>>Sikh</option>
                                                <option value="buddhism" <?php echo ($row['religion'] == 'buddhism') ? 'selected' : ''; ?>>Buddhism</option>
                                                <option value="jainism" <?php echo ($row['religion'] == 'jainism') ? 'selected' : ''; ?>>Jainism</option>
                                                <option value="judaism" <?php echo ($row['religion'] == 'judaism') ? 'selected' : ''; ?>>Judaism</option>
                                                <option value="zoroastrianism" <?php echo ($row['religion'] == 'zoroastrianism') ? 'selected' : ''; ?>>Zoroastrianism</option>
                                                <option value="bahai" <?php echo ($row['religion'] == 'bahai') ? 'selected' : ''; ?>>Bahai</option>
                                                <option value="taoism" <?php echo ($row['religion'] == 'taoism') ? 'selected' : ''; ?>>Taoism</option>
                                                <option value="confucianism" <?php echo ($row['religion'] == 'confucianism') ? 'selected' : ''; ?>>Confucianism</option>
                                                <option value="shinto" <?php echo ($row['religion'] == 'shinto') ? 'selected' : ''; ?>>Shinto</option>
                                                <option value="atheism" <?php echo ($row['religion'] == 'atheism') ? 'selected' : ''; ?>>Atheism</option>
                                                <option value="agnosticism" <?php echo ($row['religion'] == 'agnosticism') ? 'selected' : ''; ?>>Agnosticism</option>
                                                <option value="other" <?php echo ($row['religion'] == 'other') ? 'selected' : ''; ?>>Other</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="dob" class="form-label">Category ( वर्ग )</label>
                                            <select class="form-select" name="category" id="category" aria-label="Default select example">
                                                <option value="" <?php echo (empty($row['category']) || $row['category'] == '0' ? 'selected' : ''); ?>>--Select category--</option>
                                                <option value="sc" <?php echo ($row['category'] == 'sc') ? 'selected' : ''; ?>>Scheduled Caste (SC)</option>
                                                <option value="st" <?php echo ($row['category'] == 'st') ? 'selected' : ''; ?>>Scheduled Tribe (ST)</option>
                                                <option value="obc" <?php echo ($row['category'] == 'obc') ? 'selected' : ''; ?>>Other Backward Class (OBC)</option>
                                                <option value="ebc" <?php echo ($row['category'] == 'ebc') ? 'selected' : ''; ?>>Economically Backward Class (EBC)</option>
                                                <option value="bc-i" <?php echo ($row['category'] == 'bc-i') ? 'selected' : ''; ?>>Backward Class I (BC-I)</option>
                                                <option value="bc-ii" <?php echo ($row['category'] == 'bc-ii') ? 'selected' : ''; ?>>Backward Class II (BC-II)</option>
                                                <option value="general" <?php echo ($row['category'] == 'general') ? 'selected' : ''; ?>>General</option>
                                                <option value="ews" <?php echo ($row['category'] == 'ews') ? 'selected' : ''; ?>>Economically Weaker Section (EWS)</option>
                                                <option value="other" <?php echo ($row['category'] == 'other') ? 'selected' : ''; ?>>Other</option>
                                                <option value="prefer_not_say" <?php echo ($row['category'] == 'prefer_not_say') ? 'selected' : ''; ?>>Prefer not to say</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="dob" class="form-label">Image ( विद्यार्थी का फोटो ) <small style="color: red;">Only JPG, JPEG and PNG Accepted</small></label>
                                            <div class="input-group">
                                                <input type="file" name="image" class="form-control" id="image" onchange="validateRegistrationImage()" style="text-transform: capitalize!important;" accept="image/jpg, image/png, image/jpeg">
                                            </div>
                                            <div id="preview-container" style="margin-top: 10px;">
                                                <img id="image-preview" src="#" alt="Image Preview" style="max-width: 100px; display: none; border: 1px solid #ccc; padding: 5px; border-radius: 5px;" />
                                            </div>
                                        </div>
                                        <?php
                                        if (empty($row['image']) || $row['image'] == '0') {
                                        ?>
                                            <p style="color: red;">Image Not Available ?</p>
                                        <?php
                                        } else {
                                        ?>
                                            <p class="mt-1">Old Image</p>
                                            <img src="sql/students/<?php echo $row['image']; ?>" alt="" class="img-thumbnail" height="100px" width="100px">
                                        <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12">
                                        <span>Full Address ---</span>
                                        <hr>
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-12">
                                        <div class="address">
                                            <div class="mb-3">
                                                <label for="dob" class="form-label">Permanent Address ( स्थायी पता )<sup><span style="color: red;">*</span></sup></label>
                                                <div class="input-group">
                                                    <textarea name="parmanent_address" id="address" class="form-control"><?php echo $row['parmanent_address']; ?></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-12">
                                        <div class="address">
                                            <div class="mb-3">
                                                <label for="dob" class="form-label">Present Address ( वर्तमान पता ) <sup><span style="color: red;">*</span></sup>
                                                    <span> if Both are Same then </span>
                                                    <input type="checkbox" id="same-address" name="check" onclick="copyAddress()">
                                                </label>
                                                <div class="input-group">
                                                    <textarea name="present_address" id="present-address" class="form-control"><?php echo $row['present_address']; ?></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <span>Registration Details ---</span>
                                        <hr>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Class ( कक्षा )</label>
                                            <select class="form-select" name="class" id="rclass" aria-label="Default select example">
                                                <option value="" <?php echo (empty($row['class']) || $row['class'] == '0' ? 'selected' : ''); ?>>--Select Class--</option>
                                                <option value="nursery" <?php echo ($row['class'] == 'nursery') ? 'selected' : ''; ?>>Nursery</option>
                                                <option value="KG 1" <?php echo ($row['class'] == 'KG 1') ? 'selected' : ''; ?>>KG 1</option>
                                                <option value="KG 2" <?php echo ($row['class'] == 'KG 2') ? 'selected' : ''; ?>>KG 2</option>
                                                <option value="Play" <?php echo ($row['class'] == 'Play') ? 'selected' : ''; ?>>Play</option>
                                                <option value="lkg" <?php echo ($row['class'] == 'lkg') ? 'selected' : ''; ?>>LKG (Lower Kindergarten)</option>
                                                <option value="ukg" <?php echo ($row['class'] == 'ukg') ? 'selected' : ''; ?>>UKG (Upper Kindergarten)</option>
                                                <option value="1" <?php echo ($row['class'] == '1') ? 'selected' : ''; ?>>Class 1</option>
                                                <option value="2" <?php echo ($row['class'] == '2') ? 'selected' : ''; ?>>Class 2</option>
                                                <option value="3" <?php echo ($row['class'] == '3') ? 'selected' : ''; ?>>Class 3</option>
                                                <option value="4" <?php echo ($row['class'] == '4') ? 'selected' : ''; ?>>Class 4</option>
                                                <option value="5" <?php echo ($row['class'] == '5') ? 'selected' : ''; ?>>Class 5</option>
                                                <option value="6" <?php echo ($row['class'] == '6') ? 'selected' : ''; ?>>Class 6</option>
                                                <option value="7" <?php echo ($row['class'] == '7') ? 'selected' : ''; ?>>Class 7</option>
                                                <option value="8" <?php echo ($row['class'] == '8') ? 'selected' : ''; ?>>Class 8</option>
                                                <option value="9" <?php echo ($row['class'] == '9') ? 'selected' : ''; ?>>Class 9</option>
                                                <option value="10" <?php echo ($row['class'] == '10') ? 'selected' : ''; ?>>Class 10</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="dob" class="form-label">Registration Date ( पंजीकरण तिथि )</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-primary text-white"><i class="fas fa-calendar-alt"></i></span>
                                                <?php
                                                $reg_date = '';
                                                if (!empty($row['registration_date'])) {
                                                    $reg_date = date('Y-m-d', strtotime($row['registration_date']));
                                                }
                                                ?>
                                                <input type="date" name="registration_date" value="<?php echo $reg_date; ?>" class="form-control" id="r_date">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="dob" class="form-label">Registration Fee ( पंजीकरण शुल्क )</label>
                                            <div class="input-group">
                                                <input type="text" name="registration_fee" value="<?= $row['registration_fee']; ?>" class="form-control" id="r_fee" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="Enter Registration Fee">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="dob" class="form-label">Session ( सत्र ) </label>
                                            <select class="form-select" name="session" id="session" aria-label="Default select example">
                                                <option disabled selected value="">--Select Session--</option>
                                                <?php
                                                    $startYear = 2025;
                                                    $currentMonth = date('n');
                                                    $currentYear  = date('Y');
                                                    if ($currentMonth >= 4) {
                                                        $sessionStartYear = $currentYear;
                                                    } else {
                                                        $sessionStartYear = $currentYear - 1;
                                                    }
                                                    $currentSession = $sessionStartYear . '-' . substr($sessionStartYear + 1, -2);
                                                    for ($years = $startYear; $years <= $sessionStartYear; $years++) {
                                                        $nextYear = substr($years + 1, -2);
                                                        $session = "$years-$nextYear";
                                                        $selected = ($session === $currentSession) ? "selected" : "";
                                                        echo "<option value='$session' $selected>$session</option>";
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-12">
                                        <span>Admission Details ( नामांकन विवरण ) ---</span>
                                        <hr>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Section ( अनुभाग )</label>
                                            <select class="form-select" name="section" id="section" aria-label="Default select example">
                                                <option value="" <?php echo (empty($row['section']) || $row['section'] == '0' ? 'selected' : ''); ?>>--Select Section--</option>
                                                <option value="A" <?php echo ($row['section'] === 'A') ? 'selected' : ''; ?>>Section A</option>
                                                <option value="B" <?php echo ($row['section'] === 'B') ? 'selected' : ''; ?>>Section B</option>
                                                <option value="C" <?php echo ($row['section'] === 'C') ? 'selected' : ''; ?>>Section C</option>
                                                <option value="D" <?php echo ($row['section'] === 'C') ? 'selected' : ''; ?>>Section D</option>
                                                <option value="E" <?php echo ($row['section'] === 'E') ? 'selected' : ''; ?>>Section E</option>
                                                <option value="F" <?php echo ($row['section'] === 'F') ? 'selected' : ''; ?>>Section F</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="dob" class="form-label">Admission Date ( नामांकन तिथि )</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-primary text-white"><i class="fas fa-calendar-alt"></i></span>
                                                <?php
                                                $adm_date = '';
                                                if (!empty($row['admission_date'])) {
                                                    $adm_date = date('Y-m-d', strtotime($row['admission_date']));
                                                }
                                                ?>
                                                <input type="date" name="admission_date" value="<?= $adm_date ?>" class="form-control" id="a_date">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-12">
                                        <div class="mb-3">
                                            <label for="dob" class="form-label">Roll ( अनुक्रमांक )</label>
                                            <div class="input-group">
                                                <input type="text" name="roll" value="<?= $row['roll']; ?>" class="form-control" id="roll" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="Enter Roll Number">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3 student-btn">
                                <div class="col-12">
                                    <div style="display: block; text-align: center;">
                                        <input type="submit" name="ok" onclick="return confirm('Are you sure wnat to update this details ?')" value="Update Details">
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
    // insert
    let editAdmission = document.getElementById('editAdmission');
    editAdmission.addEventListener('submit', async function(e) {
        e.preventDefault();

        if (document.getElementById('same-address').checked) {
            document.getElementById('present-address').value = document.getElementById('address').value;
        }
        const formData = new FormData(editAdmission);
        document.getElementById('loader').style.display = 'block';

        try {
            const response = await fetch('api/student_admission/update.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();
            document.getElementById('loader').style.display = 'none';

            showToast(result.message, !result.success);
            if (result.success && result.redirect) {
                setTimeout(() => window.location.href = result.redirect, 2000);
                setTimeout(() => window.location.reload(), 5000);
            } else {
                showToast(result.message, true);
                setTimeout(() => {
                    window.location.reload();
                }, 5000);
            }
        } catch (error) {
            document.getElementById('loader').style.display = 'none';
            alert("Something Went Wrong");
            console.error(error);
        }
    })
</script>

<?php
include 'include/footer.php';
?>