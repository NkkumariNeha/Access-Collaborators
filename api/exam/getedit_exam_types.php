<?php
    date_default_timezone_set('Asia/Kolkata');
    include '../../sql/config.php';
    session_start();
    
    if(isset($_POST['session'])){
        $session = $_POST['session'];
        $etype = $conn->prepare("SELECT exam_type FROM exam_type WHERE session = ?");
        $etype->bind_param("s", $session);
        $etype->execute();
        $result = $etype->get_result();

        if($result->num_rows > 0){
            echo "<option disabled selected>--Select Exam Type--</option>";
            while($row = $result->fetch_assoc()){
                echo "<option value='".$row['exam_type']."'>".$row['exam_type']."</option>";
            }
        } else {
            echo "<option disabled selected>No Exam Type Found</option>";
        }
    }
?>