<?php

require_once "config.php";

// ========================================
// CHECK KITCHEN STAFF LOGIN
// ========================================

if (!isset($_SESSION["kitchen_staff_id"])) {
    header("Location: kitchen-login.php");
    exit();
}


// ========================================
// GET STAFF INFORMATION
// ========================================

$staffName = $_SESSION["kitchen_staff_name"] ?? "Kitchen Staff";

$avatarLetter = strtoupper(substr($staffName, 0, 1));


// ========================================
// DEMO ORDERS
// TEMPORARY DATA
// ========================================

$orders = [

    [
        "id" => "ORD-1001",
        "customer" => "Rahim",
        "items" => "Burger x 2, Pizza x 1",
        "status" => "Pending"
    ],

    [
        "id" => "ORD-1002",
        "customer" => "Karim",
        "items" => "Pasta x 1, Coffee x 2",
        "status" => "Preparing"
    ],

    [
        "id" => "ORD-1003",
        "customer" => "Sadia",
        "items" => "Chicken Burger x 1",
        "status" => "Ready"
    ]

];


// ========================================
// CALCULATE ORDER COUNTS
// ========================================

$pendingCount = 0;
$preparingCount = 0;
$readyCount = 0;

foreach ($orders as $order) {

    if ($order["status"] === "Pending") {

        $pendingCount++;

    } elseif ($order["status"] === "Preparing") {

        $preparingCount++;

    } elseif ($order["status"] === "Ready") {

        $readyCount++;

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FoodieRest Kitchen | Today's Orders</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="kitchen-dashboard.css">

</head>

<body>

    <!-- NAVBAR -->

    <header class="navbar">

        <div class="container">

            <a href="kitchen-dashboard.php" class="logo">

                <img src="images/logo.svg" alt="FoodieRest logo">

                <strong>Foodie<span>Rest</span></strong>

            </a>

            <nav class="nav-links">

                <a href="kitchen-dashboard.php" class="active">
                    Orders
                </a>

                <span class="user-box">

                    <span class="avatar" id="avatarLetter">
                        <?php echo htmlspecialchars($avatarLetter); ?>
                    </span>

                    <span id="userName">
                        Hello, <?php echo htmlspecialchars($staffName); ?>
                    </span>

                </span>

                <a href="logout.php">
                    Logout
                </a>

            </nav>

        </div>

    </header>


    <!-- MAIN CONTENT -->

    <main class="container">

        <h1 class="page-title">
            Today's Orders
        </h1>

        <p class="page-subtitle">
            Kitchen staff update the status from Pending to Preparing, then to Ready.
        </p>


        <!-- ORDER SUMMARY -->

        <section class="kitchen-summary">

            <div class="k-box k-pending">

                <strong id="pendingCount">
                    <?php echo $pendingCount; ?>
                </strong>

                <span>Pending</span>

            </div>


            <div class="k-box k-preparing">

                <strong id="preparingCount">
                    <?php echo $preparingCount; ?>
                </strong>

                <span>Preparing</span>

            </div>


            <div class="k-box k-ready">

                <strong id="readyCount">
                    <?php echo $readyCount; ?>
                </strong>

                <span>Ready for delivery</span>

            </div>

        </section>


        <!-- ORDER TABLE -->

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>

                        <th>Order ID</th>

                        <th>Customer</th>

                        <th>Items &amp; Quantity</th>

                        <th>Status</th>

                        <th>Action</th>

                    </tr>

                </thead>


                <tbody id="kitchenRows">

                    <?php foreach ($orders as $order): ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($order["id"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($order["customer"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($order["items"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($order["status"]); ?>
                            </td>

                            <td>

                                <?php if ($order["status"] === "Pending"): ?>

                                    <span>Waiting</span>

                                <?php elseif ($order["status"] === "Preparing"): ?>

                                    <span>In Progress</span>

                                <?php else: ?>

                                    <span>Completed</span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>


        <p class="kitchen-note">
            Delivered orders are removed from this list.
            The admin marks an order Delivered after it is Ready.
        </p>

    </main>


    <!-- FOOTER -->

    <footer class="footer">

        <p>
            &copy; 2026 FoodieRest Restaurant Management System.
            All rights reserved.
        </p>

    </footer>

</body>

</html>