<?php
require_once 'db.php';

// Retrieve all stores from the database
$sql = "SELECT Name, HoursOfOperation, BannerURL FROM store ORDER BY Name";
$result = $conn->query($sql);
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Smartbase Store Finder</title>

    <!-- Bootstrap styling -->
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">

    <!-- Custom styling -->
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light d-flex flex-column min-vh-100">

    <header class="bg-success text-white p-2">
        <div class="container d-flex justify-content-between align-items-center">
            <h1 class="text-white">Smartbase Store Finder</h1>

            <nav class="d-flex gap-5">

                <?php if(isset($_SESSION["name"]) && ($_SESSION['uid'] != 1)){
                    echo "<p>Hi, " . $_SESSION["name"] . "!";
                    echo "<p></p>";
                    echo "<p></p>";
                }?>

                <?php if (isset($_SESSION['uid']) && ($_SESSION['uid'] == 1)){
                    echo '<a href="console.php" class="text-white text-decoration-none">
                        Admin Page
                    </a>';
                }?>

                <a href="search.php" class="text-white text-decoration-none">
                    Search
                </a>

                <?php if(!(isset($_SESSION["name"]))){
                    echo '<a href="login.php" class="text-white text-decoration-none">
                        Log In
                    </a>';
                    echo '<a href="register.php" class="text-white text-decoration-none">
                        Register
                    </a>';
                }?>

                
                <?php if(isset($_SESSION["name"])) {
                    echo '<a href="cart.php" class="text-white text-decoration-none">
                        Shopping Cart
                    </a>';
                    
                    echo '<a href="admin.php" class="text-white text-decoration-none">
                        Account Management
                    </a>';

                    echo '<a href="logout.php" class="text-white text-decoration-none">
                        Log Out
                    </a>';
                }?>

            </nav>
        </div>
    </header>

    <main class="container py-2 flex-grow-1">
        <?php if (isset($_SESSION['success'])){
            echo "<p class='text-success'>" . $_SESSION['success'] . "</p>";
            unset($_SESSION['success']);
        } 
        ?>
        <?php if (isset($_SESSION['error'])){
            echo "<p class='text-danger'>" . $_SESSION['error'] . "</p>";
            unset($_SESSION['error']);
        }
        ?>
        <br>
        <h2>Select a Store</h2>
        <br>

        <div class="storeGrid">

            <?php if ($result && $result->num_rows > 0) { ?>

                <?php while ($store = $result->fetch_assoc()) { ?>

                    <a href="search.php?store=<?php echo urlencode($store['Name']); ?>"
                       class="storeCard">

                        <?= renderStoreBanner($store['BannerURL'] ?? null, $store['Name'] ?? 'Store') ?>

                        <h3><?php echo htmlspecialchars($store['Name']); ?></h3>

                        <p><?php echo htmlspecialchars($store['HoursOfOperation']); ?></p>

                    </a>

                <?php } ?>

            <?php } else { ?>

                <p>No stores found.</p>

            <?php } ?>

        </div>

    </main>

    <footer class="bg-dark text-white mt-10">

        <div class="container text-center">
            <p class="mb-1">Smartbase Store Finder</p>
        </div>
    
    </footer>

</body>
</html>
