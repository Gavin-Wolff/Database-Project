<?php
    require_once 'db.php';
    require_once 'session.php';
    require_once 'functions.php';
    $uid = $_SESSION['uid'];
    $results = [];
    ini_set('display_errors', 1);
    try {
        $sql = "SELECT item.ItemID, item.ItemName, store.StoreID, store.Name, storeitem.Price FROM 
                (((cart JOIN item ON cart.ItemID = item.ItemID) 
                JOIN store ON cart.StoreID = store.StoreID) 
                JOIN storeitem ON 
                    (cart.StoreID = storeitem.StoreID AND cart.ItemID = storeitem.ItemID)) 
                WHERE cart.UID = '$uid';";
        $result = $conn->query($sql);
        while ($vals = $result->fetch_assoc()){
            $results[] = $vals;   
        }

    } catch (Throwable $e){
        echo $e;
        exit;
    }

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Shopping Cart</title>

    <!-- Bootstrap styling -->
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">

    <!-- Custom styling -->
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="s.css">
</head>

<body class="bg-light d-flex flex-column min-vh-100">

    <header class="bg-success text-white p-2">
        <div class="container d-flex justify-content-between align-items-center">
            <h1 class="text-white">Shopping Cart</h1>

            <nav class="d-flex gap-5">

                <?php if(isset($_SESSION["name"])){
                    echo "<p>Hi, " . $_SESSION["name"] . "!";
                    echo "<p></p>";
                    echo "<p></p>";
                }?>

                <a href="search.php" class="text-white text-decoration-none">
                    Search
                </a>
                
                <a href="index.php" class="text-white text-decoration-none">
                    Home
                </a>

                <a href="admin.php" class="text-white text-decoration-none">
                    Account Management
                </a>

                <a href="logout.php" class="text-white text-decoration-none">
                    Log Out
                </a>
            </nav>
        </div>
    </header>

    <main class="container py-2 flex-grow-1">
        <br>
        <br>
        <h2>Your Saved Items</h2>
        </p>

        <div class="card mb-4">
            <div class="card-body">
                <div class="row g-3">
                    <?php
                        if($result && $result->num_rows > 0) {
                            $sum = 0;
                            foreach ($results as $row){
                                $sum = $sum + $row['Price'];
                            } 
                            echo "<p class='text-success' style='display: inline;'>Cart Total: $" . $sum . "</p>";
                        }
                    ?>
                </div>
                <div class="row g-3">
                    <label for="cost">Cost Savings</label>
                    <div style="display: flex; justify-content: left; align-items: left;">
                        <form method="POST" action="cart_handler.php">
                            <input type="hidden" id="option" name="option" value="enable">
                            <button type="Submit" class="btn btn-success">Enable</button>
                            <label>&nbsp;&nbsp;</label>
                        </form>
                        <form method="POST" action="cart_handler.php">
                            <input type="hidden" id="option" name="option" value="disable">
                            <button type="Submit" class="btn border-dark" onclick>Disable</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <br><br>

        <?php if(isset($_SESSION['error'])){
                echo "<p class='text-danger'>" . $_SESSION['error'] . "</p>";
                unset($_SESSION['error']);
            }
        ?>

        <div class="storeGrid">

            <?php if ($result && $result->num_rows > 0) { ?>

                <?php foreach ($results as $store) { ?>

                    <a class="itemCard">

                        <div class="product-image">
                            Item Image
                            <?php try {
                                //echo showItem($store['ItemName']);
                                } catch (Throwable $e){
                                    //echo $e;
                                }
                            ?>
                        </div>
                        <br>
                        <h3 style="color: black;"><?php echo htmlspecialchars($store['ItemName']); ?></h3>

                        <p style="color: black;"><?php echo htmlspecialchars($store['Name']); ?></p>
                        <p style="color: black; display: inline;">Price: </p><p style="display: inline;">$<?php echo htmlspecialchars($store['Price']); ?></p>
                        <?php 
                            if(isset($_SESSION['cost_savings']) && $_SESSION['cost_savings'] == true) {
                                $thisStore = $store['StoreID'];
                                $ret = [];
                                $ret = find_lowest_price($store['ItemID'], $conn);
                                if ($ret['StoreID'] == $store['StoreID']){
                                    echo "<p class='text-success'><br>This store is offering the best price!</p>";
                                } else {
                                    try {
                                        echo "<p class='text-primary'><br>This item is $" . $store['Price'] - $ret['Price'] . " cheaper at " . $ret['StoreName'] . " ($". $ret['Price'] . ")</p>";
                                    } catch (Throwable $e){
                                        echo "There was an error. Please try again.";
                                    }
                                }
                            }
                        ?>
                        <p></p>
                        <div style="display: flex; justify-content: left; align-items: left;">
                            <form method="POST" action="cart_handler.php">
                                <input type="hidden" id="option" name="option" value="view">
                                <input type="hidden" id="item" name="item" value="<?php echo $store['ItemID'];?>">
                                <input type="hidden" id="itemname" name="itemname" value="<?php echo $store['ItemName'];?>">
                                <input type="hidden" id="store" name="store" value="<?php echo $store['Name'];?>">
                                <button type="Submit" class="btn btn-success">View</button>
                                <label>&nbsp;&nbsp;</label>
                            </form>
                            <form method="POST" action="cart_handler.php">
                                <input type="hidden" id="user" name="user" value="<?php echo $_SESSION['uid'];?>">
                                <input type="hidden" id="option" name="option" value="remove">
                                <input type="hidden" id="item" name="item" value="<?php echo $store['ItemID'];?>">
                                <input type="hidden" id="store" name="store" value="<?php echo $store['StoreID'];?>">
                                <button type="Submit" class="btn border-dark" onclick>Remove</button>
                            </form>
                        </div>

                    </a>

                <?php } ?>

            <?php } else { ?>

                <p>You don't have any saved items.</p>

            <?php } ?>

    </main>

    <footer class="bg-dark text-white mt-10">

        <div class="container text-center">
            <p class="mb-1">Smartbase Store Finder</p>
        </div>
    
    </footer>

</body>
</html>
