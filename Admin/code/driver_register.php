<?php
include './db_connect.php';

if (isset($_POST['driver_btn'])) {

    // Form values
    $name       = $_POST['name'];
    $phone      = $_POST['phone'];
    $license_no = $_POST['license_no'];
    $email      = $_POST['email'];
    $password   = $_POST['password'];
    $cpassword  = $_POST['cpassword'];
    $address    = $_POST['address'];

    // Password match check
    if ($password !== $cpassword) {
        die("Error: Password and Confirm Password do not match!");
    }

    // Password hashing
    // $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    $uploadDir = "drivers_img/";
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $profile_image = null;
    if (!empty($_FILES['profile_image']['name'])) {
        $profile_image = $uploadDir . time() . "_profile_" . basename($_FILES['profile_image']['name']);
        if (!move_uploaded_file($_FILES['profile_image']['tmp_name'], $profile_image)) {
            die("Profile upload failed. Error code: " . $_FILES['profile_image']['error']);
        }
    }

    $license_image = null;
    if (!empty($_FILES['license_image']['name'])) {
        $license_image = $uploadDir . time() . "_license_" . basename($_FILES['license_image']['name']);
        if (!move_uploaded_file($_FILES['license_image']['tmp_name'], $license_image)) {
            die("License upload failed. Error code: " . $_FILES['license_image']['error']);
        }
    }


    // Insert query
    $sql = "INSERT INTO drivers (name, phone, license_no, email, password, address, profile_image, license_image) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssss", $name, $phone, $license_no, $email, $password, $address, $profile_image, $license_image);

    if ($stmt->execute()) {
        echo "✅ Driver Registered Successfully!";
        header("Location: user_all.php");
        exit();
    } else {
        echo "❌ Error: " . $stmt->error;
    }
}
