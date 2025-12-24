<?php
    session_start();
    include('../conc/conc.php');

    if (!isset($_SESSION['username'])) {
        header("Location: ../index.php"); exit();
    }

    $username = $_SESSION['username'];
    $amount   = floatval($_POST['amount']);
    $method   = $_POST['method'] ?? "";
    $cardNo   = $_POST['cardNo'] ?? "";

    if ($amount < 1) {
        echo "<script>alert('Invalid amount. Minimum RM1');window.location='wallet.php';</script>";
        exit();
    }

    if ($amount > 1000) {
        echo "<script>alert('Invalid amount. Maximum RM1000');window.location='wallet.php';</script>";
        exit();
    }

    $allowed = ['credit','debit','fpx'];
    if (!in_array($method,$allowed)) {
        echo "<script>alert('Invalid payment method');window.location='wallet.php';</script>";
        exit();
    }

    if (($method=="credit" || $method=="debit") && !preg_match('/^[0-9]{16}$/',$cardNo)) {
        echo "<script>alert('Invalid card number');window.location='wallet.php';</script>";
        exit();
    }

    $today = date("Y-m-d");
    $desc  = "Topup via ".strtoupper($method);
    if($cardNo!="") $desc .= " CARD (".$cardNo.")";

    // === UPDATE WALLET ===
    $stmt = $conn->prepare("UPDATE wallet SET money = money + ? WHERE username = ?");
    $stmt->bind_param("ds",$amount,$username);
    $stmt->execute();
    $stmt->close();

    // === INSERT TRANSACTION ===
    $stmt2 = $conn->prepare(
    "INSERT INTO transaction(username,transactionfor,amount,date) VALUES (?,?,?,?)"
    );
    $stmt2->bind_param("ssds",$username,$desc,$amount,$today);
    $stmt2->execute();
    $stmt2->close();

    echo "<script>alert('Topup RM ".number_format($amount,2)." successful');window.location='wallet.php';</script>";
?>
