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
    <title>OPTPS - Admin Reports</title>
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
            <a href="#" id="Active">Reports</a>
            <a href="../admin/refund.php">Refund</a>
            <a href="../session/logout.php">Logout</a>
        </nav>
    </header>
    <main class="content">
        <div class="manageusercontainer">
            <div class="searchsection">
                <input type="text" placeholder="Search ..." class="searchbar" id="searchInput" onkeyup="searchHistory()">
            </div>
            <div class="walletTopBar">
                <h2>
                    Your Wallet Balance:
                    <span id="walletAmount" data-amount="<?php echo number_format($balance,2); ?>">
                        RM <?php echo number_format($balance,2); ?>
                    </span>
                </h2>
            </div>
            <h3>User Transaction Report</h3>
            <table class="HistoryTable" id="HistoryTable">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>username</th>
                        <th>Payment</th>
                        <th>Amount</th>
                        <th>Print</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $sql = "SELECT * FROM transaction ORDER BY date ASC";
                        $result = mysqli_query($conn, $sql);
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $date = date("d/m/Y", strtotime($row['date']));
                                echo "<tr>";
                                echo "<td>".$date."</td>";
                                echo "<td>".$row['username']."</td>";
                                echo "<td>".$row['transactionfor']."</td>";
                                echo "<td>RM ".$row['amount']."</td>";
                                echo "<td> <button type='button' class='printbtn'
                                            data-paymentID='{$row['transactionID']}'
                                            data-username='{$row['username']}'
                                            data-date='{$date}'
                                            data-payfor='{$row['transactionfor']}'
                                            data-amount='{$row['amount']}'>
                                                Print Recipt
                                            </button>
                                    </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4'>No records found</td></tr>";
                        }
                    ?>
                </tbody>
            </table>
        </div>
        <script src="../js/javascript2.js"></script>
    </main>
    <?php include('../copyright.php'); ?>
</body>
</html>
