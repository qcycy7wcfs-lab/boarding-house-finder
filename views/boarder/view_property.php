<?php
session_start();
include_once '../includes/functions.php';

// Redirect if not logged in
if (!isLoggedIn() || !isBoarder()) {
    header("Location: ../auth/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Details - MyHome</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <!-- Rest of your existing head content -->
</head>
<body>
    <header class="header">
        <nav class="navbar nav-1">
            <section class="flex">
                <a href="dashboard.php" class="logo"><i class="fas fa-house"></i>MyHome</a>
            </section>
        </nav>

        <nav class="navbar nav-2">
            <section class="flex">
                <div id="menu-btn" class="fas fa-bars"></div>
                <div class="menu">
                    <ul>
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li><a href="../search.html">Find Housing</a></li>
                        <li><a href="saved-properties.html">Saved Properties</a></li>
                    </ul>
                </div>
                <ul>
                    <li><a href="profile.php"><i class="fas fa-user"></i> <?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'User'; ?></a></li>
                    <li><a href="../auth/logout.php"><i class="fas fa-sign-out"></i> Logout</a></li>
                </ul>
            </section>
        </nav>
    </header>

    <div class="property-details-container">
        <!-- Rest of your existing HTML content -->
    </div>

    <script src="../js/script.js"></script>
    <script src="../js/property-details.js"></script>
    <script src="../js/reviews.js"></script>
</body>
</html>