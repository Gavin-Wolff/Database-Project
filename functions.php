<?php

    // the point of this function is to take an item and determine what the cheapest price offering for that item is.
    function find_lowest_price($item, mysqli $conn): array {
        $vals = [];
        $vals['StoreID'] = 0;
        $vals['StoreName'] = "";
        $vals['Price'] = 0;

        try {
            $sql = "SELECT StoreID, Price FROM storeitem WHERE ItemID = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $item);
            $stmt->execute();
            $result = $stmt->get_result();

            $StoreID = 0;
            $Price = 0;
            $results = [];
            while ($val = $result->fetch_assoc()){
                $results[] = $val; 
            }
            $StoreID = $results[0]['StoreID'];
            $Price = $results[0]['Price'];

            foreach ($results as $res) {
                if($Price > $res['Price']) {
                    $Price = $res['Price'];
                    $StoreID = $res['StoreID'];
                }
            }

            $stmt->close();

            $sql = "SELECT store.Name FROM store WHERE store.StoreID = ?;";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $StoreID);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_row();
            $StoreName = $row[0];

            $vals['StoreID'] = $StoreID;
            $vals['StoreName'] = $StoreName;
            $vals['Price'] = $Price;

        } catch (Throwable $e){
            echo $e;
            $_SESSION['error'] = 'There was an issue. Please try again.';
            return [NULL];
        }

        return $vals;
    }

    function showItem(string $item): string {
        $picturename = "Assets/items/" . $item . ".jpg";
        $picturename2 = "Assets/items" . $item . ".png";
        if(is_file($picturename)){
            return "<img src=" . $picturename . ">";
        } else if(is_file($picturename2)){
            return "<img src=" . $picturename2 . ">";
        } else {
            return "<img src='Assets/items/default.png' class='img-fluid mb-2 item-image'>";
        }
    }

?>
