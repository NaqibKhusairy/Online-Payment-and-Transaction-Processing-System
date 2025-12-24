<?php
    session_start();
    include('../conc/conc.php');

    if (!isset($_SESSION['username'])) {
        header("Location: ../index.php"); exit();
    }

    $username = $_SESSION['username'];
    $manageusername = mysqli_real_escape_string($conn,$_POST['d_userid']);
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $phone = mysqli_real_escape_string($conn,$_POST['phone']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    
    $updateUser = "UPDATE acc 
                SET name = '$name', phone = '$phone', email = '$email'";

    $updateUser .= " WHERE username = '$manageusername'";

    if (mysqli_query($conn, $updateUser)) {
        echo "<script>alert('Profile updated successfully!'); window.location.href='../dashboard/admin.php';</script>";
    } else {
        echo "<script>alert('Error updating profile. Please try again.'); window.location.href='../dashboard/admin.php';</script>";
    }
    
    mysqli_close($conn);
?>
