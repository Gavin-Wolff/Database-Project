<?php

    // this is the master TAH function that orchestrates 
    // all of the other TAH functions. it (will) takes in the user's query
    // and returns a list of items, in order of most to least relevant.
    function return_ranked_scores($query): array {

    }

    // this is a php implementation of the haversine formula. it takes
    // in a latitude and longitude and returns the straight line distance
    // between those two points in miles. uses 3958.76 miles as earth's
    // radius and php deg2rad function to determine radians.
    function calculate_distance(float $latitude1, float $latitude2, float $longitude1, float $longitude2): float {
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

    // this one will do the actual scoring
    function score(array $items): array {

    }

    // this one will sort the items by their score and then return
    // it to return_ranked_scores
    function sort_items_by_score(array $items): array {
        try {
            $scores = array_column($items, "Score");
            $success = array_multisort($scores, SORT_DESC, $items);
            if($success){
                return $items;
            } else {
                return [];
            }
        } catch (Throwable $e){
            return ["Name" => "ERROR: There was a problem somewhere try again.", "Score" => 0];
        }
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
