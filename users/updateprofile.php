<?php
    session_start();
    include('../conc/conc.php');

    if (!isset($_SESSION['username'])) {
        header("Location: ../index.php"); exit();
    }

    $username = $_SESSION['username'];
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $phone = mysqli_real_escape_string($conn,$_POST['phone']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $newPassword = '';
    if (!empty($_POST['password'])) {
        $newPassword = mysqli_real_escape_string($conn,$_POST['password']);
    }
    
    $updateUser = "UPDATE acc 
                SET name = '$name', phone = '$phone', email = '$email'";


    if (!empty($newPassword)) {
        $updateUser .= ", password = '$newPassword'";
    }

    $updateUser .= " WHERE username = '$username'";

    if (mysqli_query($conn, $updateUser)) {
        echo "<script>alert('Profile updated successfully!'); window.location.href='profile.php';</script>";
    } else {
        echo "<script>alert('Error updating profile. Please try again.'); window.location.href='profile.php';</script>";
    }
    
    mysqli_close($conn);
?>
