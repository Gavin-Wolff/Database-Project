<?php
    require_once 'db.php';
    require_once 'session.php';
    try {
        if($_POST['option'] == 'view') {
            header("Location: search.php?keyword=" . urlencode($_POST['itemname']) . "&store=" . urlencode($_POST['store']));
            exit;
        } else if ($_POST['option'] == 'remove') {
            $uid = $_SESSION['uid'];
            $itemid = $_POST['item'];
            $storeid = $_POST['store'];
            $sql = "DELETE FROM cart WHERE (UID=? AND StoreID=? AND ItemID=?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iii", $uid, $storeid, $itemid);
            $stmt->execute();
            header("Location: cart.php");
            exit;
        } else if ($_POST['option'] == 'enable') {
            $_SESSION['cost_savings'] = true;
            header("Location: cart.php");
            exit;
        } else if ($_POST['option'] == 'disable') {
            $_SESSION['cost_savings'] = false;
            header("Location: cart.php");
            exit;
        } else if ($_POST['option'] == 'add'){
            $uid = $_SESSION['uid'];
            $itemid = $_POST['ItemID'];
            $storeid = $_POST['StoreID'];
            
            $sql = "INSERT INTO cart (UID, StoreID, ItemID) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iii", $uid, $storeid, $itemid);
            $stmt->execute();
            $_SESSION['success'] = "Successfully added item to cart.";
            header("Location: search.php");
            exit;
        }
    } catch (Throwable $e) {
        $_SESSION['error'] = $e;
        header("Location: cart.php");
        exit;
    }
?>
