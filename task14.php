<?php
// Task 14: String Length Calculator
?>
<!DOCTYPE html>
<html>
<body>
    <form method="get">
        <label>Enter a string:</label>
        <input type="text" name="str" required>
        <button type="submit">Calculate Length</button>
    </form>

    <?php
    if (isset($_GET['str'])) {
        $str = $_GET['str'];
        $len = strlen($str); // built-in function to get length
        echo "<h3>Length of '$str' is $len characters</h3>";
    }
    ?>
</body>
</html>
