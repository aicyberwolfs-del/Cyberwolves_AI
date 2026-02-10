<?php
$server   = "localhost";
$username = "root";
$password = "";

/* DB CONNECTION */
$conn = mysqli_connect($server, $username, $password, "cyberwolvesai", 3307);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

/* RUN ONLY ON FORM SUBMIT */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* GET & CLEAN DATA */
    $firstname   = trim($_POST['firstname'] ?? '');
    $lastname    = trim($_POST['lastname'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $phoneno     = trim($_POST['phoneno'] ?? '');
    $requirement = trim($_POST['requirement'] ?? '');

    /* VALIDATION */
    if ($firstname === '' || $lastname === '' || $email === '' || $phoneno === '' || $requirement === '') {
        die("❌ All fields are required");
    }

    /* PREPARED STATEMENT (IMPORTANT) */
    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO contact (firstname, lastname, email, phoneno, requirement, datetime)
         VALUES (?, ?, ?, ?, ?, CURRENT_TIMESTAMP)"
    );

    if (!$stmt) {
        die("Prepare failed: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $firstname,
        $lastname,
        $email,
        $phoneno,
        $requirement
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "✅ Record inserted successfully";
    } else {
        echo "❌ Insert failed: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyberwolves AI</title>
</head>
<body>
    <button onclick="window.location.href='index.php';">
    Go Back to Home
</button>
</body>
</html>