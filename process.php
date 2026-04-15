<!DOCTYPE html>
<html>
<head>
    <title>Smart Recommendation Result</title>
    <!-- Bypass Hotlink Protection for Images -->
    <meta name="referrer" content="no-referrer">
    <!-- Use our upgraded styles -->
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Your Smart Recommendations</h1>
        
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            $userTime    = $_POST["time"]; 
            $userType    = $_POST["type"];
            $userCuisine = $_POST["cuisine"];
            $userMood    = $_POST["mood"];
            
            $xml = simplexml_load_file("food.xml") or die("Error: Cannot create object");
            $matchResults = [];
            
            // SMART ALGORITHM 2.0 (Strict Category Matching)
            foreach ($xml->food as $food) {
                
                // 1. STRICT RULE: We NEVER show Non-Veg to Veg users, 
                // and we NEVER show Breakfast at Dinner!
                if ($food->type != $userType || $food->time != $userTime) {
                    continue; // Skip this dish completely, it is not related!
                }
                
                // 2. If it passes the strict rule, it gets an automatic 2 points
                $score = 2;
                $matchReasons = ["Time", "Type"];
                
                // 3. Add bonus points if Cuisine or Mood also match perfectly
                if ($food->cuisine == $userCuisine) { $score++; $matchReasons[] = "Cuisine"; }
                if ($food->mood == $userMood) { $score++; $matchReasons[] = "Mood"; }
                
                // All items that make it here are guaranteed to be highly related!
                $matchResults[] = [
                    'food' => $food,
                    'score' => $score,
                    'reasons' => implode(", ", $matchReasons)
                ];
            }
            
            // 4. SORT the recommendations by Score (Highest score first!)
            usort($matchResults, function($a, $b) {
                return $b['score'] - $a['score'];
            });
            
            echo "<div class='results-container'>";
            
            // 5. Display the highly related recommendations
            if (count($matchResults) > 0) {
                
                // Show maximum of 4 suggestions so the page isn't overcrowded
                $displayLimit = min(4, count($matchResults));
                
                for ($i = 0; $i < $displayLimit; $i++) {
                    $item = $matchResults[$i];
                    $food = $item['food'];
                    $score = $item['score'];
                    
                    echo "<div class='card'>";
                    echo "<img src='" . $food->image . "' alt='" . $food->name . "' class='card-img'>";
                    echo "<h3>" . $food->name . "</h3>";
                    
                    if ($score == 4) {
                        echo "<span class='badge badge-perfect'>100% Perfect Match!</span>";
                    } else {
                        // Will display "Matches: Time, Type" or "Matches: Time, Type, Mood"
                        echo "<span class='badge badge-good'>Matches: " . $item['reasons'] . "</span>"; 
                    }
                    
                    echo "<p><strong>🍴 Type:</strong> " . $food->type . "</p>";
                    echo "<p><strong>🌎 Cuisine:</strong> " . $food->cuisine . "</p>";
                    echo "<p><strong>😊 Mood:</strong> " . $food->mood . "</p>";
                    echo "</div>";
                }
                
            } else {
                // If there are literally no foods that match even Time + Type (Rare with new dataset)
                echo "<div style='width: 100%; text-align: center;'>";
                echo "<h3 class='no-match-msg'>We are expanding our menu, but try this in the meantime!</h3>";
                echo "</div>";
                
                $randomId = array_rand((array)$xml->food);
                $randomFood = $xml->food[$randomId];
                
                echo "<div class='card special-card'>";
                echo "<img src='" . $randomFood->image . "' class='card-img'>";
                echo "<h3>⭐ Chef's Surprise: " . $randomFood->name . "</h3>";
                echo "<span class='badge badge-good'>Highly Rated</span>";
                echo "<p><strong>🍴 Type:</strong> " . $randomFood->type . "</p>";
                echo "</div>";
            }
            
            echo "</div>"; 
            
        } else {
            echo "<p style='text-align:center;'>Please submit the form first.</p>";
        }
        ?>
        
        <br>
        <a href="index.html" class="back-btn">Go Back</a>
    </div>
</body>
</html>
