<?php
    session_start();

    if (isset($_SESSION['username'])&& isset($_SESSION['password'])) {
        $username = $_SESSION['username'];
        $password = $_SESSION['password'];

        if(strtolower($username)=="admin")
        {
            header("Location: ../index.php");
        }
    } else {
        header("Location: ../index.php");
    }
    include('../conc/conc.php');
    $username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>OPTPS - Dashboard</title>
    <link rel="stylesheet" type="text/css" href="../css/styles2.css">
    <link rel="icon" href="../src/icon.png" type="image/png">
</head>
<body>
    <header class="navbar">
        <div class="headerlogo">
            <img src="../src/icon.png" width="50">&emsp;OPTPS
        </div>
        <nav>
            <a href="#" id="Active">Dashboard</a>
            <a href="../users/wallet.php">Your Wallet</a>
            <a href="../users/paybills.php">Pay Bills</a>
            <a href="../users/profile.php">Your Profile</a>
            <a href="../session/logout.php">Logout</a>
        </nav>
    </header>
    <main class="content">
        <h2>Selamat Datang, <?php echo $username; ?></h2>
        <div class="manageusercontainer">
            <div class="searchsection">
                <input type="text" placeholder="Search ..." class="searchbar" id="searchInput" onkeyup="searchHistory()">
            </div>
            <h3>Your Payment History</h3>
            <table class="HistoryTable" id="HistoryTable">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Payment</th>
                        <th>Amount</th>
                        <th>Print</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $sql = "SELECT * FROM payment WHERE username = '$username'  ORDER BY date ASC";
                        $result = mysqli_query($conn, $sql);
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $date = date("d/m/Y", strtotime($row['date']));
                                echo "<tr>";
                                echo "<td>".$date."</td>";
                                echo "<td>".$row['payfor']."</td>";
                                echo "<td>RM ".$row['amount']."</td>";
                                echo "<td> <button type='button' class='printbtn'
                                            data-paymentID='{$row['paymentID']}'
                                            data-username='{$row['username']}'
                                            data-date='{$date}'
                                            data-payfor='{$row['payfor']}'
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
