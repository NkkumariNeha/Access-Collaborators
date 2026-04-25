<?php
header("Content-Type: application/json"); 

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php';  // vendor folder से autoload
function sendRegistrationMail($email, $name, $reg_no, $class) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'helpdesk.arsasofttech@gmail.com';   
        $mail->Password   = 'crxrswagoxrbkzkl';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;
        
        $mail->setFrom('modelpublicschool9304@gmail.com', "Model Public School");
        $mail->addAddress($email, $name);
        $mail->addCC('helpdesk.arsasofttech@gmail.com', 'Arsasoft Technology');
        $mail->isHTML(true);
        $mail->Subject = "Registration Successful - Reg No: $reg_no";
        $mail->Body    = "
            Dear <span style='text-transform: uppercase;'>$name</span>,<br><br>
            ✅ Registration Completed Successfully.<br>
            Registration No: <b>$reg_no</b><br>
            Class: <b>$class</b><br><br>
            Regards,<br>
            <strong>
                <b>Model Public School</b><br>
            </strong>
            <span>Address : Address : Main Road Sonho Chowk, Sonho Saran</span> <br>
            <span>Mobile : +91- 9304505385</span>
            ";
        $mail->send();
        return [
            "success" => true,
            "message" => "Mail sent successfully"
        ];
    } catch (Exception $e) {
        return [
            "success" => false,
            "message" => "Mailer Error: ".$mail->ErrorInfo
        ];
    }
}
