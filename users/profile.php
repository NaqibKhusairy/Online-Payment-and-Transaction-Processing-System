<?php
session_start();
include('../conc/conc.php');

// Redirect if user is not logged in or is admin
if (!isset($_SESSION['username']) || !isset($_SESSION['password']) || strtolower($_SESSION['username']) == "admin") {
    header("Location: ../index.php");
    exit();
}

$username = $_SESSION['username'];

// Get user data from the database
$query = "SELECT * FROM acc WHERE username = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    $userData = mysqli_fetch_assoc($result);
    $name  = $userData['name'];
    $phone = $userData['phone'];
    $email = $userData['email'];
} else {
    header("Location: ../index.php");
    exit();
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
<head>
    <title>OPTPS - <?php echo htmlspecialchars($username); ?> Profile</title>
    <link rel="stylesheet" type="text/css" href="../css/styles2.css">
    <link rel="icon" href="../src/icon.png" type="image/png">
</head>
<body>
    <header class="navbar">
        <div class="headerlogo">
            <img src="../src/icon.png" width="50">&emsp;OPTPS
        </div>
        <nav>
            <a href="../dashboard/users.php">Dashboard</a>
            <a href="../users/wallet.php">Your Wallet</a>
            <a href="../users/paybills.php">Pay Bills</a>
            <a href="#" id="Active">Your Profile</a>
            <a href="../session/logout.php">Logout</a>
        </nav>
    </header>

    <main class="content">
        <div class="profile-container">
            <h2><?php echo htmlspecialchars($username); ?> Profile</h2>
            <form action="updateprofile.php" method="post" name="ManageUserForm" class="profile-form">

                <label for="d_userid">Username</label>
                <input type="text" id="d_userid" name="username" value="<?php echo htmlspecialchars($username); ?>" readonly required />

                <label for="d_fullname">Name</label>
                <input type="text" id="d_fullname" name="name" value="<?php echo htmlspecialchars($name); ?>" required />

                <label for="d_phone">Phone Number</label>
                <input type="tel" id="d_phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" required />

                <label for="d_email">Email</label>
                <input type="email" id="d_email" name="email" value="<?php echo htmlspecialchars($email); ?>" required />

                <label for="password">New Password</label>
                <input type="password" id="password" name="password"/>
                <input type="checkbox" id="showPassword"> Show Password

                <br>
                <input type="submit" value="Update" class="submitbutton">
            </form>
        </div>
    </main>

    <?php include('../copyright.php'); ?>
    <script src="../js/javascript2.js"></script>
</body>
</html>
