<?php

    session_start();

    if(!($_SESSION['uid'] == 1)){
        header("Location: index.php");
        exit;
    }

    /*
    currently the functionality is not implemented...i will do it later today. the purpose of it will be to add items to the db from a console 
    rather than the DB every time. I remember one of the professors making a comment about that in demo 1, so thats what the point of this is.
    */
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


    </main>

    <footer class="bg-dark text-white mt-10">

        <div class="container text-center">
            <p class="mb-1">Smartbase Store Finder</p>
        </div>
    
    </footer>

</body>
</html>
