<?php 

session_start();
ob_start();

$conn = mysqli_connect('localhost','root','','pratik_ecommerce_project');

mysqli_set_charset($conn, 'utf8mb4');



 ?>