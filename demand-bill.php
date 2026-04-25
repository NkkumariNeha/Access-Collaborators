<?php
    date_default_timezone_set('Asia/Kolkata');
    require __DIR__ . '/api/login/check_auth.php';
    require __DIR__ . '/api/login/auth.php';

    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Cache-Control: post-check=0, pre-check=0", false);
    header("Pragma: no-cache");
    header("Expires: 0");
    $claims = require_auth(['admin', 'accountant']);

    include 'sql/config.php';
    include 'include/header.php';

   if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // generate token
    }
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
                        <a href="javascript:void(0)" style="margin-left: 20px; font-family: 'Exo 2';"><i class="fas fa-rupee-sign" style="padding-right: 5px;"></i> Account Panel</a>
                        <span style="margin-left: 7px; margin-right: 7px; font-weight: 200; font-family: 'Exo 2';"><i class="fas fa-angle-right"></i><i class="fas fa-angle-right"></i></span><span> Demand Bill</span>
                    </div>
                </div> 
            </div>
        </div>
    </section>
    <section>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 whole-section">
                    <div class="fees-view">
                        <div class="bill-form pt-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span><b>Fill The Details --</b></span>
                                <div>
                                    <button type="button" onclick="addMore()" class="btn btn-primary me-2" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem; background-color:#091057!important;">
                                        <i class="bi bi-plus-circle-fill me-1"></i> Add More
                                    </button>
                                    <button type="button" onclick="removeLast()" class="btn" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem; background-color:#dc3545; color:white;">
                                        <i class="bi bi-dash-circle-fill me-1"></i> Less
                                    </button>
                                </div>
                            </div>
                            <hr>
                            <form id="demand-bill">
                                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-12">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Class <sup><span style="color: red;">*</span></sup></label>
                                            <?php
                                                $classArray = [
                                                    "class" => ["all","nursery","KG 1","KG 2","Play","lkg","ukg","1", "2", "3", "4", "5","6", "7", "8", "9", "10", "11", "12"]
                                                ];
                                            ?>
                                            <select class="form-select" name="class" id="demand-class" aria-label="Default select example" required>
                                                <option disabled selected value="">--Select Class--</option>
                                                <?php
                                                    foreach($classArray['class'] as $class){
                                                        echo "<option value=\"$class\">$class</option>";
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-md-4 col-sm-12">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Section</label>
                                            <?php
                                                $sectionArray = [
                                                    "section" => ["all","A","B","C","D","E"]
                                                ];
                                            ?>
                                            <select class="form-select" name="section" id="demand-section" aria-label="Default select example">
                                                <option disabled selected value="">--Select Section--</option>
                                                <?php
                                                    foreach($sectionArray['section'] as $section){
                                                        echo "<option value=\"$section\">$section</option>";
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-12">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Month <sup><span style="color:red;">*</span></sup></label>
                                            <select class="form-select" name="demand_month" id="demand-month" aria-label="Default select example" required>
                                                <option disabled selected value="">--Select Month--</option>
                                                <?php
                                                    $currentYear = date('Y');
                                                    $currentMonth = date('n');
                                                    for($m = 1; $m <= $currentMonth; $m++){
                                                        $monthName = date('F', mktime(0,0,0,$m,1,$currentYear));
                                                        $selected = ($m == $currentMonth) ? 'selected' : '';
                                                        echo "<option value='$monthName-$currentYear' $selected>$monthName $currentYear</option>";
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div id="input-container">
                                       
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div style="display: block; float: right;">
                                            <button type="submit" style="background-color:#091057;"><i class="bi bi-file-earmark-text"></i> Generate</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>   
            </div>
        </div>
    </section>
</main>

<script>
    function addMore(){
        const container = document.getElementById("input-container");

        const row = document.createElement("div");
        row.className = "row mb-2";

        // First input - 6 columns
        const col1 = document.createElement("div");
        col1.className = "col-md-6";
        
        const lebel1 = document.createElement('label');
        lebel1.innerText = "Other Fee Type";
        lebel1.classList.add("form-label", "custom-label");

        const input1 = document.createElement("input");
        input1.classList.add("form-control", "custom-input");
        input1.type = "text";
        input1.name = "title[]";
        input1.placeholder = "Enter Other Fee Type";
        col1.appendChild(lebel1);
        col1.appendChild(input1);

        input1.addEventListener("input", function () {
            this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
        });


        // Second input - 6 columns
        const label2 = document.createElement('label');
        const col2 = document.createElement("div");
        col2.className = "col-md-6";
        label2.innerText = "Amount";
        label2.classList.add("form-label", "custom-label");

        const input2 = document.createElement("input");
        input2.type = "text";
        input2.name = "fees[]";
        input2.placeholder = "Enter Amount";
        input2.classList.add("form-control", "custom-input");
        col2.appendChild(label2);
        col2.appendChild(input2);
        
        input2.addEventListener("input", function () {
            this.value = this.value.replace(/[^0-9.]/g, '');
            const parts = this.value.split('.');
            if (parts.length > 2) {
                this.value = parts[0] + '.' + parts.slice(1).join('').replace(/\./g, '');
            }
        });

        // Append columns to row
        row.appendChild(col1);
        row.appendChild(col2);

        // Append row to container
        container.appendChild(row);
    }

    // less field
    function removeLast(){
        const container = document.getElementById("input-container");
        const rows = container.getElementsByClassName("row");
        if(rows.length > 0){
            container.removeChild(rows[rows.length - 1]); // Remove last row
        } else {
            alert("No more fields to remove!");
        }
    }
</script>
<script>
    // send the value
    let bill = document.getElementById('demand-bill');
    bill.addEventListener('submit', async function(e){
        e.preventDefault();

        const formData = new FormData(bill);

        try{
            const response = await fetch('api/account/demand-bill.php', {
                method:'POST',
                body:formData
            });
            const res = await response.json();
            if(res){
                alert(res.message);
                if(res.redirect){
                   const classParams = encodeURIComponent(res.class);
                   const monthParams = encodeURIComponent(res.month_year);
                   let url = `view-bill.php?class=${classParams}&month_year=${monthParams}`;
                   if(res.section && res.section !== ""){
                        const sectionParams = encodeURIComponent(res.section);
                        url += `&section=${sectionParams}`;
                   }
                   if (res.student_ids && res.student_ids.length > 0) {
                        const idsParam = encodeURIComponent(res.student_ids.join(','));
                        url += `&student_ids=${idsParam}`;
                    }
                //    window.open(url, '_blank');
                window.location.href = url;
                }
                //setTimeout(() => {
                    //location.reload();
                //}, 3000);
            }
        }catch(error){
            alert("Something Went Wrong");
            console.error(error);
        }
    });
</script>
<?php
    include 'include/footer.php';
?>