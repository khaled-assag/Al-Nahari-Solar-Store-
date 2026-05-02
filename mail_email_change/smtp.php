<?php

include_once '../site_connection.php';

$id = $_SESSION['login'];

$sql_select = "select * from user_register where id='$id'";
$data = mysqli_query($conn,$sql_select);
$row = mysqli_fetch_assoc($data);

$to_email = $_SESSION['new_email'];
$to_name = $row['name'];

/**
 * This example shows making an SMTP connection with authentication.
 */

//SMTP needs accurate times, and the PHP time zone MUST be set
//This should be done in your php.ini, but this is how to do it if you don't have access to that
date_default_timezone_set('Etc/UTC');

require 'PHPMailerAutoload.php';

//Create a new PHPMailer instance
$mail = new PHPMailer;
//Tell PHPMailer to use SMTP
$mail->isSMTP();
//Enable SMTP debugging
// 0 = off (for production use)
// 1 = client messages
// 2 = client and server messages
$mail->SMTPDebug = 2;
//Ask for HTML-friendly debug output
$mail->Debugoutput = 'html';
//Set the hostname of the mail server
$mail->Host = "smtp.gmail.com";
//Set the SMTP port number - likely to be 25, 465 or 587
$mail->Port = 587;
//Whether to use SMTP authentication
$mail->SMTPAuth = true;
//Username to use for SMTP authentication
$mail->Username = "pratikginoya194@gmail.com";
//Password to use for SMTP authentication
$mail->Password = "volskxzxpzuplsle";
//Set who the message is to be sent from
$mail->setFrom('pratikginoya194@gmail.com', 'Admin_COZA STORE (PR_Store');
//Set an alternative reply-to address
$mail->addReplyTo('', '');
//Set who the message is to be sent to
$mail->addAddress($to_email,$to_name);
//Set the subject line
$mail->Subject = 'رمز التحقق لتحديث البيانات';
//Read an HTML message body from an external file, convert referenced images to embedded,
//convert HTML into a basic plain-text alternative body

$otp = rand(111111,999999);
$mail->msgHTML("عزيزي ".$to_name."،<br><br>طاب يومك<br><br>مرحباً بك في متجر كوزا (Coza Store) <br>رمز التحقق لتغيير بيانات ملفك الشخصي هو <b>".$otp."</b>"."<br><br>شكراً لتواجدك معنا...<br><br>مع خالص التحية،<br>متجر كوزا (Coza Store)<br><br><br>*****************<br><i><b>ملاحظة:</b><br> - يرجى عدم مشاركة رمز التحقق هذا مع أي شخص...<br>- هذا البريد الإلكتروني تم إنشاؤه تلقائياً، يرجى عدم الرد عليه...<br>- هذا الموقع ليس متجر تسوق نشط، فقد تم إنشاؤه لأغراض التعلم...");

//Replace the plain text body with one created manually
$mail->AltBody = 'This is a plain-text message body';
//Attach an image file
//$mail->addAttachment('images/phpmailer_mini.png');

//send the message, check for errors
if ($mail->send()) {
    
    $_SESSION['otp_email_change'] = $otp;
    header('location:../otp_email_change.php');
   
}