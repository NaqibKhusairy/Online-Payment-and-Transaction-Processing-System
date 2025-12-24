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
?>
<!DOCTYPE html>
<html>
<head>
    <title>OPTPS - Admin Dashboard</title>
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
            <a href="../admin/report.php">Reports</a>
            <a href="../admin/refund.php">Refund</a>
            <a href="../session/logout.php">Logout</a>
        </nav>
    </header>
    <main class="content">
        <h2>Selamat Datang, <?php echo $username; ?></h2>
        <div class="manageusercontainer">
            <div class="searchsection">
                <input type="text" placeholder="Search ..." class="searchbar" id="searchInput" onkeyup="searchHistory()">
            </div>
            <h3>Users Account</h3>
            <table class="HistoryTable" id="HistoryTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $counter = 1;
                        $sql = "SELECT * FROM acc WHERE username != '$username' ORDER BY username ASC";
                        $result = mysqli_query($conn, $sql);
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td> $counter </td>";
                                echo "<td>".$row['username']."</td>";
                                echo "<td> <button type='button' class='printbtn open-button'
                                            data-username='{$row['username']}'
                                            data-name='{$row['name']}'
                                            data-phone='{$row['phone']}'
                                            data-email='{$row['email']}'>
                                                Manage
                                            </button>
                                    </td>";
                                echo "</tr>";
                                $counter++;
                            }
                        } else {
                            echo "<tr><td colspan='3'>No records found</td></tr>";
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
    <?php include('../copyright.php'); ?>
    
    <dialog class="dialog">
        <center>
            <h2>Manage User</h2>

            <form action="../admin/updatedata.php" method="post" name="ManageUserForm" class="profile-form">

                <label for="d_userid">Username</label>
                <input type="text" id="d_userid" name="d_userid" readonly required />

                <label for="d_fullname">Name</label>
                <input type="text" id="d_fullname" name="name" required />

                <label for="d_phone">Phone Number</label>
                <input type="tel" id="d_phone" name="phone" required />

                <label for="d_email">Email</label>
                <input type="email" id="d_email" name="email" required />

                <input type="submit" value="Update User" class="submitbutton">
            </form>
            <br>
            <button type="button" class="dialogbutton close-button">Close</button>
        </center>
    </dialog>
    <script src="../js/javascript4.js"></script>
</body>
</html>
