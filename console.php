<?php
    require_once 'db.php';
    session_start();

    if(!($_SESSION['uid'] == 1)){
        header("Location: index.php");
        exit;
    }

    $results = [];

    try {
        $sql = "SELECT ItemID, ItemName FROM item;";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($vals = $result->fetch_assoc()){
            $results[] = $vals;   
        }

    } catch (Throwable $e){
        $_SESSION['error'] = "There was an issue. Please try again.";
        header("Location: index.php");
        exit;
    }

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
            <h1 class="text-white">Administration Console</h1>

            <nav class="d-flex gap-5">

                <a href="index.php" class="text-white text-decoration-none">
                    Back to Home
                </a>

            </nav>
        </div>
    </header>

    <main class="container py-2 flex-grow-1">
        <div class="container p-5 my-5 rounded border border-1 border-secondary" style="max-width: 600px; border-color: rgb(25, 135, 84); background-color: rgb(250, 250, 250);">
                <div class="row">
                    <div class="col-sm-12">
                        <h3 class="text-success">Add an Item to the Database</h3><br>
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
                    </div>
                    <div class="col-sm-6">
                    </div>
                </div>
                    
                <form action="console_handler.php" method="post">

                    <input type="hidden" id="option" name="option" value="NewItem">
                
                    <label for="ParentItemID" style="color: rgb(12, 87, 52);">Parent Item:</label>
                    <select id="ParentItemID" name="ParentItemID" class="form-select">
                        <option value="None">None</option>
                        <?php
                            foreach($results as $result){
                                $id = $result['ItemID'];
                                $name = $result['ItemName'];
                                echo "<option value='$id'>$name</option>";
                            }
                        ?>
                    </select>
                    
                    <br>
                    <label for="ItemName" style="color: rgb(12, 87, 52);">Item Name:</label>
                    <input type="text" id="ItemName" name="ItemName" required placeholder="Milk" class="form-control rounded-3 border border-1 border-secondary-subtle"><br>

                    <label for="Description" style="color: rgb(12, 87, 52);">Item Description:</label>
                    <input type="text" id="Description" name="Description" required placeholder="One gallon of 2% Milk" class="form-control rounded-3 border border-1 border-secondary-subtle"><br>

                    <label for="ItemType" style="color: rgb(12, 87, 52);">Item Type:</label><br>
                    <select id="ItemType" name="ItemType" class="form-select">
                        <option value="Category">Category</option>
                        <option value="Product">Product</option>
                    </select>
                    
                    <br>
                    <br>
                    <div class="row">
                        <div class="col-sm-2">
                            <button type="submit" class="btn btn-success rounded-3">Submit</button>
                        </div>
                        <div class="col-sm-2">
                            <button type="reset" class="btn btn-outline-dark btn-dark rounded-3 text-light">Clear</button>
                        </div>
                    </div>
                </form>
            </div>

    </main>

    <footer class="bg-dark text-white mt-10">

        <div class="container text-center">
            <p class="mb-1">Smartbase Store Finder</p>
        </div>
    
    </footer>

</body>
</html>
