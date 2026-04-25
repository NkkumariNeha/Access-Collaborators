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
                        <span style="margin-left: 7px; margin-right: 7px; font-weight: 200; font-family: 'Exo 2';"><i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></span><span> Question Paper</span>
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
                                    <a href="all-questionpapers">
                                        <button type="button" class="btn btn-primary" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem; letter-spacing: 0.7px;">
                                            All Question Paper
                                        </button>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <form id="questionPaper" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <div class="title-area-exam" id="question-paper">
                            <div class="pt-2">
                                <h5><i class="fas fa-tasks" style="padding-right: 8px;"></i> Create Question Paper</h5><hr>
                            </div>
                                <div class="row">
                                    <div class="col-lg-3 col-md-3 col-sm-12">
                                        <div class="mb-3">
                                            <select class="form-select" name="class" id="class" required>
                                                <option disabled selected value>--Select Class <sup>*</sup>--</option>
                                                <?php
                                                    $classArray = [
                                                        "class" => ["all","nursery","KG 1","KG 2","Play","Play nursery","lkg","ukg","1", "2", "3", "4", "5","6", "7", "8", "9", "10", "11", "12"]
                                                    ];
                                                    foreach($classArray['class'] as $class){
                                                        echo "<option value=\"$class\" style='text-transform:uppercase'>$class</option>";
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-12">
                                        <div class="mb-3">
                                            <select class="form-select" name="section" id="section" required>
                                                <option disabled selected value>--Select Section <sup>*</sup>--</option>
                                                <option value="all">All</option>
                                                <?php
                                                    $sectionArray = [
                                                            "section" => ['A', 'B', 'C', 'D', 'E']
                                                    ];
                                                    foreach($sectionArray['section'] as $section){
                                                        echo "<option value=\"$section\">$section</option>";
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-12">
                                        <div class="mb-3">
                                        <select class="form-select" name="subject" id="subject" required>
                                            <option disabled selected value>--Select Subject <sub>*</sub>--</option>
                                            <?php
                                               $subject = [
                                                    'subject' => ['English', 'Hindi', 'Math', 'Drowing', 'EVS', 'Science', 'Sst', 'G.K', 'Computer Science', 'Game', 'Handcrafted', 'Sanskrit', 'Urdu', 'Naitik Shiksha and Samayanye Gyan']
                                               ];
                                               foreach($subject['subject'] as $subject){
                                                echo "<option value=\"$subject\">$subject</option>";
                                               }
                                            ?>
                                        </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-12">
                                        <div class="mb-3">
                                            <select class="form-select" name="session" id="session" required>
                                                <option disabled selected value>--Select Session <sup>*</sup>--</option>
                                                <?php
                                                    $startYears = '2025';
                                                    $endYears = date('Y');
                                                    $fullYears = $startYears.'-'.$endYears;
                                                    for($year = $startYears; $year <= $endYears; $year++){
                                                        $final = substr($year + 1, -2);
                                                        echo "<option value='{$year}-{$final}'>{$year}-{$final}</option>";
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-12">
                                        <div class="mb-3">
                                            <select class="form-select" name="examType" id="examtype" required>
                                                <option disabled selected value>--Select Exam Type *--</option>
                                                <option value="Final Exam 2025">Final Exam 2025</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-12">
                                        <div class="mb-3">
                                            <input type="number" id="fullmarks" class="form-control" name="fullmarks" placeholder="Enter Full Marks *" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-12">
                                        <div class="mb-3">
                                            <select class="form-select" name="examHours" id="examhours" required>
                                                <option disabled selected value>--Select Exam Duration *--</option>
                                                <option value="1">1 Hour</option>
                                                <option value="2">2 Hours</option>
                                                <option value="3">3 Hours</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-12">
                                        <div class="mb-3 date-input-group">
                                            <i class="bi bi-calendar-date"></i>
                                            <input type="date" class="form-control" name="doe" id="doe" placeholder="Select Date" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="title-area-exam">
                                <span>Write your question here</span><hr>
                                <textarea name="question" id="editor"></textarea>
                            </div>
                            <div class="row question-btn">
                                <div class="col-12 mt-2">
                                    <div style="display: block; float: right;">
                                        <button type="submit" onclick="return validateQuestion()"><i class="fas fa-plus" style="padding-right: 2px; font-size: 13px!important;"></i> Create</button>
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
    document.addEventListener("DOMContentLoaded", () => {

    let editorInstance;

    CKEDITOR.ClassicEditor.create(document.getElementById("editor"), {
        toolbar: {
            items: [
                'exportPDF','exportWord', '|',
                'findAndReplace', 'selectAll', '|',
                'heading', '|',
                'bold', 'italic', 'strikethrough', 'underline', 'code', 'subscript', 'superscript', 'removeFormat', '|',
                'bulletedList', 'numberedList', 'todoList', '|',
                'outdent', 'indent', '|',
                'undo', 'redo',
                '-',
                'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|',
                'alignment', '|',
                'link', 'insertImage', 'blockQuote', 'insertTable', 'mediaEmbed', 'codeBlock', 'htmlEmbed', '|',
                'specialCharacters', 'horizontalLine', 'pageBreak', '|',
                'textPartLanguage', '|',
                'sourceEditing'
            ],
            shouldNotGroupWhenFull: true
        },
        placeholder: 'Welcome to question panel !',
        removePlugins: [
            'CKBox', 'CKFinder', 'EasyImage', 'RealTimeCollaborativeComments',
            'RealTimeCollaborativeTrackChanges', 'RealTimeCollaborativeRevisionHistory',
            'PresenceList', 'Comments', 'TrackChanges', 'TrackChangesData',
            'RevisionHistory', 'Pagination', 'WProofreader', 'MathType'
        ]
    })
    .then(editor => {
        editorInstance = editor;
        console.log("✅ CKEditor initialized");
    })
    .catch(error => {
        console.error("CKEditor initialization failed:", error);
    });

    const questionForm = document.getElementById('questionPaper');

    questionForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (editorInstance) {
            const questionData = editorInstance.getData();
            document.querySelector('textarea[name="question"]').value = questionData;
        }
        const formData = new FormData(questionForm);
        try {
            const res = await fetch('api/exam/questionpaper.php', {
                method: 'POST',
                body: formData
            });
            const data = await res.json();

            if (data.success && data.redirect) {
                Toastify({
                    text: data.message,
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "#27a243",
                }).showToast();

                setTimeout(() => window.location.href = data.redirect, 3000);
            } else {
                Toastify({
                    text: data.message,
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "#f72b2a",
                }).showToast();
            }
        } catch (err) {
            console.error("Fetch error:", err);
            alert("Something Went Wrong");
        }
    });
});
</script>

<?php
    include 'include/footer.php';
?>