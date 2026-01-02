<?php
// Task 16: Word Counter
?>
<!DOCTYPE html>
<html>
<body>
    <form method="get">
        <label>Enter a sentence:</label>
        <input type="text" name="str" required>
        <button type="submit">Count Words</button>
    </form>

    <?php
    if (isset($_GET['str'])) {
        $str = trim($_GET['str']); // remove extra spaces
        $words = str_word_count($str); // built-in function
        echo "<h3>Number of words in the sentence: $words</h3>";
    }
    ?>
</body>
</html>
