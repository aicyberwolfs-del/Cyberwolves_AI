<?php
header('Content-Type: application/json');

$conn = mysqli_connect("localhost","root","","cyberwolvesai",3307);

if (!$conn) {
    echo json_encode(["status"=>"error","message"=>"Database error"]);
    exit;
}

$firstname   = trim($_POST['firstname'] ?? '');
$lastname    = trim($_POST['lastname'] ?? '');
$email       = trim($_POST['email'] ?? '');
$phoneno     = trim($_POST['phoneno'] ?? '');
$requirement = trim($_POST['requirement'] ?? '');

if ($firstname=='' || $lastname=='' || $email=='' || $phoneno=='' || $requirement=='') {
    echo json_encode(["status"=>"error","message"=>"All fields are required"]);
    exit;
}

$phoneno_clean = preg_replace('/\D/', '', $phoneno);

/* CHECK DUPLICATE EMAIL */
$checkEmail = mysqli_prepare($conn, "SELECT `Sr-no` FROM contact WHERE email=?");
mysqli_stmt_bind_param($checkEmail,"s",$email);
mysqli_stmt_execute($checkEmail);
mysqli_stmt_store_result($checkEmail);

if(mysqli_stmt_num_rows($checkEmail) > 0){
    echo json_encode(["status"=>"field_error","field"=>"email","message"=>"Duplicate email id"]);
    exit;
}

/* CHECK DUPLICATE PHONE */
$checkPhone = mysqli_prepare($conn, "SELECT `Sr-no` FROM contact WHERE phoneno=?");
mysqli_stmt_bind_param($checkPhone,"s",$phoneno_clean);
mysqli_stmt_execute($checkPhone);
mysqli_stmt_store_result($checkPhone);

if(mysqli_stmt_num_rows($checkPhone) > 0){
    echo json_encode(["status"=>"field_error","field"=>"phoneno","message"=>"Duplicate phone number"]);
    exit;
}

/* INSERT */
$stmt = mysqli_prepare($conn,
    "INSERT INTO contact (firstname, lastname, email, phoneno, requirement, datetime)
     VALUES (?, ?, ?, ?, ?, CURRENT_TIMESTAMP)"
);
mysqli_stmt_bind_param($stmt,"sssss", $firstname, $lastname, $email, $phoneno_clean, $requirement);

if(mysqli_stmt_execute($stmt)){
    echo json_encode(["status"=>"success","message"=>"Form submitted successfully!"]);
} else {
    echo json_encode(["status"=>"error","message"=>"Insert failed"]);
}
