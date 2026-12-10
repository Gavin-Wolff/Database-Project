<?php
    require_once 'db.php';
    session_start();
    try {
        if($_POST['option'] == 'NewItem') {
            $id = $_POST['ParentItemID'];
            $name = $_POST['ItemName'];
            $description = $_POST['Description'];
            $itemtype = $_POST['ItemType'];

            try {
                $sql = "INSERT INTO item (ParentItemID, ItemName, Description, ItemType) VALUES (?, ?, ?, ?);";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("isss", $id, $name, $description, $itemtype);
                $stmt->execute();
                $_SESSION['success'] = "Successfully created item " . htmlspecialchars($name);
                header("Location: console.php");
                exit;
            } catch (Throwable $e){
                $_SESSION['error'] = "Item creation failed. Please try again";
                header("Location: console.php");
                exit;
            }
        } else if ($_POST['option'] == 'NewStoreItem') {

        } else if ($_POST['option'] == 'NewStoreItem') {

        } else {
            
        }
    } catch (Throwable $e) {
        $_SESSION['error'] = "There was an issue with your request. Please try again.";
        header("Location: cart.php");
        exit;
    }
?>
