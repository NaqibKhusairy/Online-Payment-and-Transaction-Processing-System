<?php
    session_start();
    include('../conc/conc.php');

    if (!isset($_SESSION['username'])) {
        header("Location: ../index.php"); exit();
    }

    $username = $_SESSION['username'];
    $refundusername = $_POST['refundusername'];
    $balance   = $_POST['balance'] ?? "";
    $payFor   = "Refund From Admin";
    $amount   = floatval($_POST['amount']);
    $amountnegative   = -floatval($_POST['amount']);
    $newbalance = $balance - $amount;

    if ($newbalance < 0) {
        echo "<script>alert('Baki Tak mencukipi untuk bayar $payFor');window.location='paybills.php';</script>";
        exit();
    }
    
    $sqlTotal = "SELECT SUM(amount) as totalPaid FROM payment WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sqlTotal);
    mysqli_stmt_bind_param($stmt, "s", $refundusername);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    $totalPaid = floatval($row['totalPaid'] ?? 0);
    
    if ($amount > $totalPaid) {
        echo "<script>alert('Jumlah refund melebihi jumlah pembayaran yang telah dibuat');window.location='paybills.php';</script>";
        exit();
    }

    $today = date("Y-m-d");

    // === UPDATE WALLET ===
    $stmt = $conn->prepare("UPDATE wallet SET money = money + ? WHERE username = ?");
    $stmt->bind_param("ds",$amount,$refundusername);
    $stmt->execute();
    $stmt->close();

    // === UPDATE WALLET ADMIN ===
    $stmt = $conn->prepare("UPDATE wallet SET money = money - ? WHERE username = 'admin'");
    $stmt->bind_param("d",$amount);
    $stmt->execute();
    $stmt->close();

    // === INSERT TRANSACTION ===
    $stmt2 = $conn->prepare(
    "INSERT INTO transaction(username,transactionfor,amount,date) VALUES (?,?,?,?)"
    );
    $stmt2->bind_param("ssds",$refundusername,$payFor,$amount,$today);
    $stmt2->execute();
    $stmt2->close();
    echo "<script>alert('Refund for $refundusername RM ".number_format($amount,2)." successful');window.location='report.php';</script>";
?>
