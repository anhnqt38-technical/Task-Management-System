<?php
echo "<h1>Category Management</h1>";

foreach ($categories as $category) {
    echo "<p>" . htmlspecialchars($category['name']) . "</p>";
}
?>