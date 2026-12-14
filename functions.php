<?php

    // this is the master TAH function that orchestrates 
    // all of the other TAH functions. it takes in the user's query
    // and returns a list of items, in order of most to least relevant. it does this by calculating a score
    // based on the distance/price rating/stock status. i made up all the criteria myself so if you think 
    // the weights should be different feel free to change them. i personally  think that distance/location
    // should have the most weight so that is reflected here. 
    function return_ranked_scores(mysqli $conn, $keyword, $selectedCity, $selectedState, $selectedCounty, $selectedPriceRating, $selectedStockStatus, $stores, $listingExists): array {

        try {
            $sql = "SELECT * FROM item WHERE ItemName = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $keyword);
            $stmt->execute();
            $results = $stmt->get_result();
            $stmt->close();

            if(empty($results)){
                throw new Exception("Item does not exist in the database");
            }

            $exact = [];

            while ($row = $results->fetch_assoc()){
                $exact[] = ["ItemName" => $row["ItemName"], "ItemID" => $row["ItemID"], "ParentItemID" => $row["ParentItemID"], "Description" => $row["Description"], "ItemType" => $row["ItemType"]];
            }

            if($exact[0]["ItemType"] == "Product"){

                $itemID = $exact[0]["ItemID"];

                $sql = "SELECT location.City, location.State, location.County, store.Name, item.ItemName, item.Description,
                        storeitem.Price, storeitem.StoreID, storeitem.StockStatus, store.PriceRating, location.Latitude, location.Longitude 
                    FROM 
                        (item JOIN storeitem ON item.ItemID = storeitem.ItemID 
                    JOIN store ON storeitem.StoreID = store.StoreID 
                    JOIN location ON store.LocationID = location.LocationID) 
                    WHERE (item.ItemID = ?);";

                $stmt = $conn->prepare($sql);
                $stmt->bind_param("s", $itemID);
                $stmt->execute();
                $results = $stmt->get_result();
                $stmt->close();

                $others = [];
                while ($row = $results->fetch_assoc()){
                    $others[] = ["Name" => $row["Name"], "ItemName" => $row["ItemName"], "Description" => $row["Description"],
                                "ItemID" => $itemID, "Price" => $row["Price"], "StoreID" => $row["StoreID"], 
                                "Latitude" => $row["Latitude"], "Longitude" => $row["Longitude"],
                                "City" => $row["City"], "State" => $row["State"], "Location" => $row["County"],
                                "StockStatus" => $row["StockStatus"], "PriceRating" => $row["PriceRating"]];
                }

                if(empty($others)){
                    throw new Exception("Item does not exist in the database");
                }

                $scores = [];

                if(count($stores) > 0) {
                    $scores = score_with_stores($others, $conn, $stores, $selectedPriceRating, $selectedStockStatus);
                } else {
                    $scores = score_with_location($others, $conn, $selectedCity, $selectedState, $selectedCounty, $selectedPriceRating, $selectedStockStatus);
                }

                $cutoff = 0.4;

                $scores = eliminate_cutoff($scores, $cutoff);

                // move on to broader category searching
                if (count($scores) === 0) {
                    $scores = score_when_its_a_category($exact, $conn, $stores, $selectedCity, $selectedCounty, $selectedState, $selectedPriceRating, $selectedStockStatus);
                    $cutoff = 0.4;
                    $scores = eliminate_cutoff($scores, $cutoff);

                    // in this case there really are no good results. so  we return nothing.
                    if (count($scores) === 0 ) {
                        throw new Exception("There are no good results to display.");
                    } else {
                        $finalItems = sort_items_by_score($scores, $stores, $listingExists);
                        return $finalItems;
                    }

                } else {
                    $finalItems = sort_items_by_score($scores, $stores, $listingExists);
                    return $finalItems;
                }
    
            } else if($exact[0]["ItemType"] == "Category"){
                $scores = score_when_its_a_category($exact, $conn, $stores, $selectedCity, $selectedCounty, $selectedState, $selectedPriceRating, $selectedStockStatus);
                $cutoff = 0.3;
                $scores = eliminate_cutoff($scores, $cutoff);

                // in this case there really are no good results. so  we return nothing.
                if (count($scores) === 0 ) {
                    throw new Exception("There are no good results to display.");
                } else {
                    $finalItems = sort_items_by_score($scores, $stores, $listingExists);
                    return $finalItems;
                }

            } else if(empty($others)) {
                throw new Exception("Item does not exist in the database");
            } else {
                throw new Exception("Something bad happened somewhere. Please investigate");
            }

        } catch (Throwable $e){
            if($e == "Item does not exist in the database"){
                // ? idk maybe do something different here
            }
            return [];
        }
        return [];
    }

    // so its thes ame thing as the other one but just so we can call it both form inside the first case
    // (such as when theres no results) and when the initial if statement goes to "Category" block
    function score_when_its_a_category(array $items, mysqli $conn, $stores, $selectedCity, $selectedCounty, $selectedState, $selectedPriceRating, $selectedStockStatus): array {
        //this the same as the above one except we add the condition for parentitemid since wer e searching in a category not for specific products 
        $itemID = $items[0]["ItemID"];
        $sql = "SELECT location.City, location.State, location.County, store.Name, 
                    item.ItemName, item.Description, storeitem.Price, storeitem.StoreID, 
                    storeitem.StockStatus, store.PriceRating, location.Latitude, location.Longitude 
                FROM 
                    (item JOIN storeitem ON item.ItemID = storeitem.ItemID 
                JOIN store ON storeitem.StoreID = store.StoreID 
                JOIN location ON store.LocationID = location.LocationID) 
                WHERE ((item.ParentItemID = ?) AND (item.ItemType = 'Product'));";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $itemID);
        $stmt->execute();
        $results = $stmt->get_result();
        $stmt->close();

        $others = [];
        while ($row = $results->fetch_assoc()){
            $others[] = ["Name" => $row["Name"], "ItemName" => $row["ItemName"], "Description" => $row["Description"],
                        "ItemID" => $itemID, "Price" => $row["Price"], "StoreID" => $row["StoreID"], 
                        "Latitude" => $row["Latitude"], "Longitude" => $row["Longitude"],
                        "City" => $row["City"], "State" => $row["State"], "Location" => $row["County"],
                        "StockStatus" => $row["StockStatus"], "PriceRating" => $row["PriceRating"]];
        }

        $scores = [];

        if(count($stores) > 0){
            $scores = score_with_stores($others, $conn, $stores, $selectedPriceRating, $selectedStockStatus);
        } else {
            $scores = score_with_location($others, $conn, $selectedCity, $selectedState, $selectedCounty, $selectedPriceRating, $selectedStockStatus);

        }
        return $scores;
    }
    
    // this one is to score when we have a store or multiple stores selected. in this case we disregard what the city/state/county
    // are as irrelevant bc the stores are more specific, and we dont want to deal with conflicting results (for example if they asked
    // for a store and a city that were not in the same location). since you can select multpile stores for one query, this function
    // calculates the score that each product has with each of the stores, in case its a different value. the highest score for each
    // product gets kept.
    function score_with_stores(array $items, mysqli $conn, $stores, $selectedPriceRating, $selectedStockStatus): array {
        $sql = "SELECT MAX(PriceRating) FROM store";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $results = $stmt->get_result();
        $stmt->close();
        $res = $results->fetch_row();
        $maxRating = $res[0];

        $sql = "SELECT store.StoreID, location.LocationID, location.Latitude, location.Longitude FROM (store JOIN location ON store.StoreID = location.LocationID);";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $results = $stmt->get_result();
        $stmt->close();
        
        $joinedStores = [];

        $ind = 0;
        foreach($stores as $store){
            $sql = "SELECT location.Latitude, location.Longitude FROM (store JOIN location ON store.LocationID = location.LocationID) WHERE store.StoreID = $store"; 
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $results = $stmt->get_result();
            $stmt->close();
            $row = $results->fetch_row();
            $lat = $row[0];
            $long = $row[1];

            $joinedStores[$ind]["Latitude"] = $lat;
            $joinedStores[$ind]["Longitude"] = $long;
            $joinedStores[$ind]["StoreID"] = $store;
            $ind = $ind + 1;
        }

        foreach ($joinedStores as $store){
            $ind = 0;
            foreach ($items as $item){

                $actualRating = $item["PriceRating"];
                $actualStock = $item["StockStatus"];
                $actualLat = $item["Latitude"];
                $actualLong = $item["Longitude"];

                $storeLat = $store["Latitude"];
                $storeLong = $store["Longitude"];

                $priceDiff = 0;
                $stockDiff = 1;
                $score = 0;

                $distance = calculate_distance($actualLat, $storeLat, $actualLong, $storeLong);
                $attributeScore = score_with_attributes($actualRating, $actualStock, $selectedPriceRating, $selectedStockStatus, $maxRating);

                $score = (1 - ($distance/50)) * $attributeScore;

                if(isset($items[$ind]["Score"])){
                    if($items[$ind]["Score"] < $score){
                        $items[$ind]["Score"] = $score;
                    }
                } else {
                    $items[$ind]["Score"] = $score;
                }
                $ind = $ind + 1;
            }
        }
        return $items;
    }

    function score_with_location(array $items, mysqli $conn, $selectedCity, $selectedState, $selectedCounty, $selectedPriceRating, $selectedStockStatus): array {
        $sql = "SELECT MAX(PriceRating) FROM store";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $results = $stmt->get_result();
        $stmt->close();
        $res = $results->fetch_row();
        $maxRating = $res[0];

        if(!empty($selectedCity)){
            $city = $selectedCity;
            $sql = "SELECT location.Latitude, location.Longitude FROM location WHERE City=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $city);
            $stmt->execute();
            $results = $stmt->get_result();
            $stmt->close();
            $res = $results->fetch_row();
            
            $storeLat = $res[0];
            $storeLong = $res[1];
            
            $ind = 0;
            foreach($items as $item){
                $actualLat = $item["Latitude"];
                $actualLong = $item["Longitude"];

                $distance = calculate_distance($actualLat, $storeLat, $actualLong, $storeLong);

                $attributeScore = score_with_attributes($item["PriceRating"], $item["StockStatus"], $selectedPriceRating, $selectedStockStatus, $maxRating);
                $score = (1 - ($distance/50)) * $attributeScore;
                $items[$ind]["Score"] = $score;
                $ind = $ind + 1;
            }
        } else if(!empty($selectedCounty)){
            $ind = 0;
            foreach($items as $item){
                $score = score_with_attributes($item["PriceRating"], $item["StockStatus"], $selectedPriceRating, $selectedStockStatus, $maxRating);
                if($item["County"] == $selectedCounty){
                    $score = $score + 0.5;
                }
                $items[$ind]["Score"] = $score;
                $ind = $ind + 1;
            }
        } else if(!empty($selectedState)){
            $ind = 0;
            foreach($items as $item){
                $score = score_with_attributes($item["PriceRating"], $item["StockStatus"], $selectedPriceRating, $selectedStockStatus, $maxRating);
                if($item["State"] == $selectedState){
                    $score = $score + 0.7;
                }
                $items[$ind]["Score"] = $score;
                $ind = $ind + 1;
            }
        } else {
            $ind = 0;
            foreach($items as $item){
                $score = score_with_attributes($item["PriceRating"], $item["StockStatus"], $selectedPriceRating, $selectedStockStatus, $maxRating);
                $items[$ind]["Score"] = $score;
                $ind = $ind + 1;
            }
        }
        return $items;
    }

    // this is so i dont have to keep writing the logic for chekcing price/stock every time i do it
    function score_with_attributes($actualRating, $actualStock, $selectedPriceRating, $selectedStockStatus, $maxRating): float{
        if(!empty($selectedPriceRating)) {
            $priceDiff = ($actualRating - $selectedPriceRating)/$maxRating;
        } else {
            $priceDiff = 0;
        }

        if(!empty($selectedStockStatus)){
            if($selectedStockStatus == $actualStock){
                $stockDiff = 1;
            } else if($selectedStockStatus == "In Stock" && $actualStock == "Limited"){
                $stockDiff = 0.6;
            } else if($selectedStockStatus == "Limited" && $actualStock == "In Stock"){
                $stockDiff = 0.85;
            }
        } else {
            $stockDiff = 1;
        }
        $score = (1 - abs($priceDiff)) * ($stockDiff);
        return $score;
    }

    // this is a php implementation of the haversine formula it takes
    // in a latitude and longitude and returns the straight line distance
    // between those two points in miles. uses 3958.76 miles as earth's
    // radius and php built in deg2rad function to determine radians.
    function calculate_distance(float $latitude1, float $latitude2, float $longitude1, float $longitude2): float {
        // constants setup
        $earth_radius = 3958.76;

        $phi_1 = deg2rad($latitude1);
        $phi_2 = deg2rad($latitude2);

        $lambda_1 = deg2rad($longitude1);
        $lambda_2 = deg2rad($longitude2);

        $delta_phi = $phi_2 - $phi_1;
        $delta_lambda = $lambda_2 - $lambda_1;

        $sin2phi = (sin($delta_phi / 2)) ** 2;
        $sin2lambda = (sin($delta_lambda / 2)) ** 2;
    
        $cosphi_1 = cos($phi_1);
        $cosphi_2 = cos($phi_2);

        $a = $sin2phi + ($cosphi_1 * $cosphi_2 * $sin2lambda);

        $sqrt_a = sqrt($a);
        $sqrt_1a = sqrt(1 - $a);

        $c = 2 * (atan2($sqrt_a, $sqrt_1a));

        $distance = $c * $earth_radius;

        return $distance;
    }

    // sorts the remaining items in the array by their "Score" value
    function sort_items_by_score(array $items, array $stores = [], $listingExists = false): array {
        try {
            $scores = array_column($items, "Score");
            $success = array_multisort($scores, SORT_DESC, $items);

            $ind = 0;
            foreach($items as $item){
                if($item["Score"] == 1 && !empty($stores) && in_array($item["StoreID"], $stores) && $listingExists){
                    unset($items[$ind]);
                }
                $ind = $ind + 1;
            }
            $items = array_values($items);
            $finalitems = [];
            if(count($items) > 5){
                for($i = 0; $i < 5; $i = $i + 1){
                    $finalitems[$i] = $items[$i];
                }
            }

            if($success){
                return $finalitems;
            } else {
                return [];
            }
        } catch (Throwable $e){
            return ["Name" => "ERROR: There was a problem somewhere try again.", "Score" => 0];
        }
    }

    // for this function, you give it a cutoff and it removes all of the items in the array below that cutoff
    function eliminate_cutoff(array $items, $cutoff): array {
        $index = 0;
        foreach($items as $item){
            if($item["Score"] < $cutoff) {
                unset($items[$index]);
            }
            $index = $index + 1;
        }

        return $items;
    }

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
        $name = strtolower($item);
        $image = 'default.png';

        $matches = [
            'milk' => 'milk.png', 'cheese' => 'cheese.png',
            'potato' => 'potatoes.png', 'tomato' => 'tomatoes.png',
            'broccoli' => 'broccoli.png', 'carrot' => 'carrots.png',
            'apple' => 'apple.png', 'banana' => 'banana.png',
            'strawberry' => 'strawberries.png',
            'salmon' => 'fish.png', 'tilapia' => 'fish.png', 'fish' => 'fish.png',
            'beef' => 'beef.png', 'chicken' => 'chicken.png', 'pork' => 'pork.png',
            'lamb' => 'lamb.png', 'sausage' => 'sausage.png',
            'bread' => 'bread.png', 'loaf' => 'bread.png', 'bagel' => 'bagel.png',
            'dress shirt' => 'dressShirt.png', 't-shirt' => 'tShirt.png',
            'long-sleeve shirt' => 'longSleeveShirt.png',
            'sweatpants' => 'sweatpants.png', 'khaki' => 'khaki.png',
            'jeans' => 'jeans.png', 'pants' => 'jeans.png',
            'blazer' => 'suitJacket.png', 'suit jacket' => 'suitJacket.png',
            'socks' => 'socks.png', 'necklace' => 'Necklace.png',
            'bracelet' => 'Necklace.png', 'cufflinks' => 'Necklace.png',
            'tv' => 'tv.png', 'record' => 'tv.png', 'cassette' => 'tv.png',
            'dvd' => 'tv.png', 'blu-ray' => 'tv.png', ' cd ' => 'tv.png',
            'sofa' => 'sofa.png', 'table' => 'table.png', 'chair' => 'chair.png',
            'book' => 'book.png', 'novel' => 'book.png', 'cookbook' => 'book.png',
            'chess' => 'chess.png', 'board game' => 'chess.png', 'video game' => 'chess.png',
            'bandage' => 'medkit.png', 'gauze' => 'medkit.png', 'saline' => 'medkit.png',
            'acetaminophen' => 'medkit.png', 'cough' => 'medkit.png',
            'antacid' => 'medkit.png', 'ibuprofen' => 'medkit.png', 'caplet' => 'medkit.png',
            'beans' => 'beans.png', 'soup' => 'soup.png', 'drink' => 'drink.png',
            'cereal' => 'cereal.png', 'flakes' => 'cereal.png',
            'coffee' => 'coffee.png', 'mix' => 'mix.png', 'notebook' => 'notebook.png',
            'pen' => 'writing.png', 'pencil' => 'writing.png', 'highlighter' => 'writing.png',
            'marker' => 'writing.png', 'extension cord' => 'cord.png', 'power strip' => 'cord.png',
            'light bulb' => 'light.png', 'hammer' => 'tools.png', 'screwdriver' => 'tools.png',
            'wrench' => 'tools.png', 'drill' => 'tools.png', 'chainsaw' => 'tools.png',
            'plywood' => 'sheet.png', 'pine board' => 'sheet.png',
            'nails' => 'nails.png', 'screw' => 'nails.png', 'bolt' => 'nails.png',
            'lawn mower' => 'lawnmower.png'
        ];

        foreach ($matches as $keyword => $file) {
            $needle = trim($keyword);
            if (str_contains($name, $needle)) {
                $image = $file;
                break;
            }
        }

        $alt = htmlspecialchars($item, ENT_QUOTES, 'UTF-8');
        $src = 'Assets/items/' . $image;
        return '<img src="' . $src . '" alt="' . $alt . '" class="item-image" onerror="this.onerror=null;this.src=\'Assets/items/default.png\';">';
    }

?>
