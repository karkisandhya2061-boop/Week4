<?php
// Task 7: Reverse a String
?>
<!DOCTYPE html>
<html>
<body>
    <form method="get">
        <label>Enter a string:</label>
        <input type="text" name="str" required>
        <button type="submit">Reverse</button>
    </form>

    <?php
    if (isset($_GET['str'])) {
        $str = $_GET['str'];
        $rev = strrev($str); // built-in function to reverse string
        echo "<h3>Original: $str</h3>";
        echo "<h3>Reversed: $rev</h3>";
    }
    ?>
</body>
</html>
