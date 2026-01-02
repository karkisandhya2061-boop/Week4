<?php
// Task 13: Smallest Number in Array
?>
<!DOCTYPE html>
<html>
<body>
    <form method="get">
        <label>Enter numbers separated by commas:</label>
        <input type="text" name="nums" required>
        <button type="submit">Find Smallest</button>
    </form>

    <?php
    if (isset($_GET['nums'])) {
        // Convert input string to array
        $input = $_GET['nums'];
        $arr = array_map('intval', explode(',', $input));

        // Find smallest number
        $smallest = min($arr);

        // Output
        echo "<h3>Smallest number in the array is: $smallest</h3>";
    }
    ?>
</body>
</html>
