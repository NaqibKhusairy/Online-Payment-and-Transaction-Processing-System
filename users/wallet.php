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
    <title>OPTPS - Your Wallet</title>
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
            <a href="#" id="Active">Your Wallet</a>
            <a href="../users/paybills.php">Pay Bills</a>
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

            <button class="addBtn open-button">+ Add Money</button>
        </div>

        <div class="walletContainer">

            <div class="walletTable">
                <h3>Transactions ▼</h3>
                <div class="trxWrapper">
                    <table id="trxTable">
                        <tr>
                            <th>Date</th>
                            <th>Payment</th>
                            <th>Amount (RM)</th>
                            <th>Show Details</th>
                        </tr>

                        <?php
                        $sql = "SELECT * FROM transaction WHERE username='$username' ORDER BY date DESC";
                        $result = mysqli_query($conn,$sql);
                        while($row = mysqli_fetch_assoc($result)){
                           $amount = number_format($row['amount'],2);
                            if($row['amount'] > 0){
                                $amount = "+".$amount;
                            }
                            echo "
                            <tr>
                                <td>".date('d/m/Y',strtotime($row['date']))."</td>
                                <td>{$row['transactionfor']}</td>
                                <td>$amount</td>
                                <td>
                                    <button class='detailBtn'
                                        data-user='{$row['username']}'
                                        data-date='".date('d/m/Y',strtotime($row['date']))."'
                                        data-payfor='{$row['transactionfor']}'
                                        data-amount='$amount'>
                                        Details
                                    </button>
                                </td>
                            </tr>";
                        }
                        ?>
                    </table>
                </div>
            </div>

            <div class="walletDetails" id="detailsBox">
                <h3>Transactions Details</h3>
                <table>
                    <tr><th>Username</th><td id="dUser">-</td></tr>
                    <tr><th>Date</th><td id="dDate">-</td></tr>
                    <tr><th>Payment For</th><td id="dPayfor">-</td></tr>
                    <tr><th>Amount (RM)</th><td id="dAmount">-</td></tr>
                </table>
            </div>

        </div>
        <script src="../js/javascript2.js"></script>
    </main>
    <?php include('../copyright.php'); ?>
    
    <dialog class="dialog">
        <center>
            <h2>Add Money</h2>

            <form action="addmoney.php" method="post" name="addmoneyForm" class="addMoneyForm">
                <input type="number" name="amount" id="amountInput" placeholder="Enter your amount" step="0.01" min="1" required>
                <input type="hidden" name="method" id="method">
                <input type="hidden" name="cardNo" id="cardNo">

                <div class="presetAmount">
                    <button type="button" onclick="setAmount(100)">RM 100</button>
                    <button type="button" onclick="setAmount(200)">RM 200</button>
                    <button type="button" onclick="setAmount(300)">RM 300</button>
                    <button type="button" onclick="setAmount(500)">RM 500</button>
                    <button type="button" onclick="setAmount(1000)">RM 1,000</button>
                </div>

                <div class="payMethod">
                    <button type="button" onclick="submitCard('credit')" class="payBtn">💳 Credit Card</button>
                    <button type="button" onclick="submitCard('debit')" class="payBtn">💳 Debit Card</button>
                    <button type="button" onclick="submitFPX()" class="payBtn">🌐 Online Banking (FPX)</button>
                </div>
            </form>

            <button type="button" class="dialogbutton close-button">Close</button>
        </center>
    </dialog>
</body>
</html>
