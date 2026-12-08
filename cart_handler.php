<?php
    require_once 'db.php';
    session_start();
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
        }
    } catch (Throwable $e) {
        $_SESSION['error'] = "There was an issue with your request. Please try again.";
        header("Location: cart.php");
        exit;
    }
?>
