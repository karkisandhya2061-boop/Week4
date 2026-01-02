<?php
// Task 8: Palindrome Checker
?>
<!DOCTYPE html>
<html>
<body>
    <form method="get">
        <label>Enter a word or number:</label>
        <input type="text" name="str" required>
        <button type="submit">Check</button>
    </form>

    <?php
    if (isset($_GET['str'])) {
        $str = $_GET['str'];
        $rev = strrev($str);

        if ($str === $rev) {
            echo "<h3>$str is a Palindrome</h3>";
        } else {
            echo "<h3>$str is NOT a Palindrome</h3>";
        }
    }
    ?>
</body>
</html>
