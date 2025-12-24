<?php
    session_start();

    if (isset($_SESSION['username'])&& isset($_SESSION['password'])) {
        $username = $_SESSION['username'];
        $password = $_SESSION['password'];

        if(strtolower($username)!="admin")
        {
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
    <title>OPTPS - Admin Refund</title>
    <link rel="stylesheet" type="text/css" href="../css/styles2.css">
    <link rel="icon" href="../src/icon.png" type="image/png">
</head>
<body>
    <header class="navbar">
        <div class="headerlogo">
            <img src="../src/icon.png" width="50">&emsp;OPTPS
        </div>
        <nav>
            <a href="../dashboard/admin.php">Dashboard</a>
            <a href="../admin/report.php">Reports</a>
            <a href="#" id="Active">Refund</a>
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
            </h2>
        </div>

        <div class="formContainer">
            <h2 class="formTitle">Make Refund</h2>
            <form action="addrefund.php" method="POST" class="profileForm">
                <input type="hidden" id="balance" name="balance" value="<?php echo $balance;?>">
                
                <label for="username">Username</label>
                <select class="username" id="username" name="refundusername" required>
                    <option value="" disabled selected>Select Username</option>
                    <?php
                        $sqlV = "SELECT DISTINCT username FROM payment WHERE username != ?";
                        $stmtV = mysqli_prepare($conn, $sqlV);
                        mysqli_stmt_bind_param($stmtV, "s", $username);
                        mysqli_stmt_execute($stmtV);
                        $resV = mysqli_stmt_get_result($stmtV);
                        while ($v = mysqli_fetch_assoc($resV)) {
                            echo "<option value='{$v['username']}'>{$v['username']}</option>";
                        }
                    ?>
                </select>

                <label for="amount">Amount</label>
                <input type="number" id="amount" name="amount" placeholder="Enter amount in RM" step="0.01" min="0" required>

                <button type="submit" class="submitbutton">Refund Now</button>
            </form>
        </div>
    </main>
    <?php include('../copyright.php'); ?>
</body>
</html>
