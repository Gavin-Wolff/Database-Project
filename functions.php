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

        if(str_contains($item, "Milk")){
            return "<img src='Assets/items/milk.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Cheese")){
            return "<img src='Assets/items/cheese.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Potatoes")){
            return "<img src='Assets/items/potatoes.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Tomatoes")){
            return "<img src='Assets/items/tomatoes.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Broccoli")){
            return "<img src='Assets/items/broccoli.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Carrots")){
            return "<img src='Assets/items/carrots.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Apples")){
            return "<img src='Assets/items/apple.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Bananas")){
            return "<img src='Assets/items/banana.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Strawberries")){
            return "<img src='Assets/items/strawberries.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Salmon") || str_contains($item, "Tilapia") || str_contains($item, "Fish")){
            return "<img src='Assets/items/fish.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Beef")){
            return "<img src='Assets/items/beef.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Chicken")){
            return "<img src='Assets/items/chicken.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Pork")){
            return "<img src='Assets/items/pork.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Lamb")){
            return "<img src='Assets/items/lamb.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Sausage")){
            return "<img src='Assets/items/sausage.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Loaf") || str_contains($item, "Bread")){
            return "<img src='Assets/items/bread.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Bagel") || str_contains($item, "Bagels")){
            return "<img src='Assets/items/bagel.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Dress Shirt")){
            return "<img src='Assets/items/dressShirt.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "T-Shirt")){
            return "<img src='Assets/items/tShirt.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Long-Sleeve Shirt")){
            return "<img src='Assets/items/longSleeveShirt.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Jeans") || str_contains($item, "Pants")){
            return "<img src='Assets/items/jeans.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Sweatpants")){
            return "<img src='Assets/items/sweatpants.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Khaki")){
            return "<img src='Assets/items/khaki.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Corduroy")){
            return "<img src='Assets/items/default.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Blazer") || str_contains($item, "Suit Jacket")){
            return "<img src='Assets/items/suitJacket.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Jacket") || str_contains($item, "Windbreaker")){
            return "<img src='Assets/items/default.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Sweater") || str_contains($item, "Sweatshirt")){
            return "<img src='Assets/items/default.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Socks")){
            return "<img src='Assets/items/socks.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Necklace") || str_contains($item, "Bracelet") || str_contains($item, "Cufflinks")){
            return "<img src='Assets/items/Necklace.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Cap") && !(str_contains($item, "Caplets"))){
            return "<img src='Assets/items/cap.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Bandana") || str_contains($item, "Hairband")){
            return "<img src='Assets/items/default.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "TV")){
            return "<img src='Assets/items/tv.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Record") || str_contains($item, "Cassette") || str_contains($item, "DVD") || str_contains($item, "CD") || str_contains($item, "Blu-ray")){
            return "<img src='Assets/items/tv.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Frame")){
            return "<img src='Assets/items/default.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Sofa")){
            return "<img src='Assets/items/sofa.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Table") && !str_contains($item, "Tablets")){
            return "<img src='Assets/items/table.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Chair")){
            return "<img src='Assets/items/chair.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Book") || str_contains($item, "Novel") || str_contains($item, "book")){
            return "<img src='Assets/items/book.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Chess") || str_contains($item, "Board") || str_contains($item, "Game")){
            return "<img src='Assets/items/chess.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Bandages") || str_contains($item, "Caplets") || str_contains($item, "Gauze") || str_contains($item, "Bandage") || str_contains($item, "Saline") || str_contains($item, "Acetaminophen") || str_contains($item, "Cough") || str_contains($item, "Antacid") || str_contains($item, "Ibuprofen")){
            return "<img src='Assets/items/medkit.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Beans")){
            return "<img src='Assets/items/beans.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Soup")){
            return "<img src='Assets/items/soup.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Drink")){
            return "<img src='Assets/items/drink.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Flakes") || str_contains($item, "Cereal")) {
            return "<img src='Assets/items/cereal.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Coffee")){
            return "<img src='Assets/items/coffee.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Mix")){
            return "<img src='Assets/items/mix.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Notebook")){
            return "<img src='Assets/items/notebook.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Pens") || str_contains($item, "Pencils") || str_contains($item, "Highlighter") || str_contains($item, "Markers")){
            return "<img src='Assets/items/writing.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Cord") || str_contains($item, "Power")){
            return "<img src='Assets/items/cord.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Light")){
            return "<img src='Assets/items/light.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Mower")){
            return "<img src='Assets/items/default.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Hammer") || str_contains($item, "Screwdriver") || str_contains($item, "Wrench") || str_contains($item, "Drill") || str_contains($item, "Chainsaw")){
            return "<img src='Assets/items/tools.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Sheet") || str_contains($item, "Board")){
            return "<img src='Assets/items/sheet.png' class='img-fluid mb-2 item-image'>";
        } else if(str_contains($item, "Nails") || str_contains($item, "Screws") || str_contains($item, "Bolts")){
            return "<img src='Assets/items/nails.png' class='img-fluid mb-2 item-image'>";
        } else {
            return "<img src='Assets/items/default.png' class='img-fluid mb-2 item-image'>";
        }
    }

?>
