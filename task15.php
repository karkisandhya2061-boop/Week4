<?php
// Task 15: Count Vowels in String
?>
<!DOCTYPE html>
<html>
<body>
    <form method="get">
        <label>Enter a string:</label>
        <input type="text" name="str" required>
        <button type="submit">Count Vowels</button>
    </form>

    <?php
    if (isset($_GET['str'])) {
        $str = strtolower($_GET['str']); // convert to lowercase
        $count = 0;

        // Loop through each character
        for ($i = 0; $i < strlen($str); $i++) {
            if (in_array($str[$i], ['a','e','i','o','u'])) {
                $count++;
            }
        }

        echo "<h3>Number of vowels in the string: $count</h3>";
    }
    ?>
</body>
</html>
