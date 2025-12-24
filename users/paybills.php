<?php
    session_start();

    if (isset($_SESSION['username']) && isset($_SESSION['password'])) {
        $username = $_SESSION['username'];
        $password = $_SESSION['password'];

        if (strtolower($username) == "admin") {
            header("Location: ../index.php");
        }
    } else {
        header("Location: ../index.php");
    }

    include('../conc/conc.php');
    $username = $_SESSION['username'];
    $sql = "SELECT * FROM wallet WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $balance = $row['money'];
        }
    } else {
        echo "No records found</td></tr>";
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>OPTPS - Pay Bills</title>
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
            <a href="#" id="Active">Pay Bills</a>
            <a href="../users/profile.php">Your Profile</a>
            <a href="../session/logout.php">Logout</a>
        </nav>
    </header>

    <main class="content">
        <div class="walletTopBar">
            <h2>
                Your Wallet Balance:
                <span id="walletAmount" data-amount="<?php echo number_format($balance,2); ?>">
                    RM <?php echo number_format($balance,2); ?>
                </span>
                <button class="hideBtn" onclick="toggleAmount()">Hide Amount</button>
            </h2>
            <a href="../users/wallet.php?openDialog=true" class="addBtn">+ Add Money</a>
        </div>

        <div class="formContainer">
            <h2 class="formTitle">Make Payment</h2>
            <form action="addpayment.php" method="POST" class="profileForm">
                <input type="hidden" id="balance" name="balance" value="<?php echo $balance;?>">
                
                <label for="payFor">Pay For ?</label>
                <input type="text" id="payFor" name="payFor" placeholder="e.g. Electricity Bill" required>

                <label for="amount">Amount</label>
                <input type="number" id="amount" name="amount" placeholder="Enter amount in RM" step="0.01" min="0" required>

                <button type="submit" class="submitbutton">Pay Now</button>
            </form>
        </div>
    </main>

    <?php include('../copyright.php'); ?>
    <script src="../js/javascript3.js"></script>
</body>
</html>