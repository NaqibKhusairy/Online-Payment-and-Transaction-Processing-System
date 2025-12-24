<?php
    session_start();
    include('../conc/conc.php');

    if (!isset($_SESSION['username'])) {
        header("Location: ../index.php"); exit();
    }

    $username = $_SESSION['username'];
    $balance   = $_POST['balance'] ?? "";
    $payFor   = $_POST['payFor'] ?? "";
    $amount   = floatval($_POST['amount']);
    $amountnegative   = -floatval($_POST['amount']);
    $newbalance = $balance - $amount;

    if ($newbalance < 0) {
        echo "<script>alert('Baki Tak mencukipi untuk bayar $payFor');window.location='paybills.php';</script>";
        exit();
    }
    $today = date("Y-m-d");

    // === UPDATE WALLET ===
    $stmt = $conn->prepare("UPDATE wallet SET money = money - ? WHERE username = ?");
    $stmt->bind_param("ds",$amount,$username);
    $stmt->execute();
    $stmt->close();

    // === UPDATE WALLET ADMIN ===
    $stmt = $conn->prepare("UPDATE wallet SET money = money + ? WHERE username = 'admin'");
    $stmt->bind_param("d",$amount);
    $stmt->execute();
    $stmt->close();

    // === INSERT TRANSACTION ===
    $stmt2 = $conn->prepare(
    "INSERT INTO transaction(username,transactionfor,amount,date) VALUES (?,?,?,?)"
    );
    $stmt2->bind_param("ssds",$username,$payFor,$amountnegative,$today);
    $stmt2->execute();
    $stmt2->close();

    // === INSERT PAYMENT ===
    $stmt2 = $conn->prepare(
    "INSERT INTO payment(username,payfor,amount,date) VALUES (?,?,?,?)"
    );
    $stmt2->bind_param("ssds",$username,$payFor,$amount,$today);
    $stmt2->execute();
    $stmt2->close();
    echo "<script>alert('Payment for $payFor RM ".number_format($amount,2)." successful');window.location='wallet.php';</script>";
?>
