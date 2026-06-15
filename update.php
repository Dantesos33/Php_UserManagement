<?php if (isset($_POST['submit_btn'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $city = $_POST['city'];
    $country = $_POST['country'];

    $conn = new mysqli('localhost', 'root', '', 'query_practice') or die("Connection failed");
    $sql = "UPDATE student SET name='{$name}', age='{$age}', Scity='{$city}', Scountry='{$country}' WHERE id={$_POST['id']}";
    if ($conn->query($sql) === TRUE) {
        echo "<p class='text-center mt-8 text-green-500'>User updated successfully.</p>";
    } else {
        echo "<p class='text-center mt-8 text-red-500'>Error: " . $conn->error . "</p>";
    }

    header("Location: home.php");

    mysqli_close($conn);
} ?>