<?php

$conn = new mysqli('localhost', 'root', '', 'query_practice') or die("Connection failed");
$sql = "DELETE FROM student WHERE id={$_GET['id']}";
if ($conn->query($sql) === TRUE) {
    echo "<p class='text-center mt-8 text-red-500'>User deleted successfully.</p>";
} else {
    echo "<p class='text-center mt-8 text-red-500'>Error: " . $conn->error . "</p>";
}

header("Location: home.php");

mysqli_close($conn);
?>