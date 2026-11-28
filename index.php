<!DOCTYPE html>
<html lang="en">
<head>
    <title>PHP Basics</title>
</head>
<body>

<?php
    // Variables start with a $ sign
    $userName = "Pavan Wankhade";
    $items = ["Laptop", "Keyboard", "Mouse"];

    // Outputting text
    echo "<h1>Welcome, " . htmlspecialchars($userName) . "!</h1>";

    // Conditional statement
    if (count($items) > 0) {
        echo "<p>Your cart items:</p><ul>";
        
        // Foreach loop to iterate over an array
        foreach ($items as $item) {
            echo "<li>" . htmlspecialchars($item) . "</li>";
        }
        
        echo "</ul>";
    } else {
        echo "<p>Your cart is empty.</p>";
    }
?>

</body>
</html>
