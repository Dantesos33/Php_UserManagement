<?php $active_page = 'edit';
include 'includes/header.php'; ?>

<h1 class="text-4xl font-bold mt-4 text-center">Edit User</h1>
<?php
if (isset($_GET['id'])) {
    $conn = new mysqli('localhost', 'root', '', 'query_practice') or die("Connection failed");
    $Sid = $_GET['id'];
    $sql = "SELECT * FROM student WHERE id = {$Sid}";
    $result = mysqli_query($conn, $sql) or die("Query failed");

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <form action="update.php" method="post" class="w-full mt-4 max-w-2xl bg-white shadow-lg p-6 rounded-2xl mx-auto">
                <input type="hidden" name="id" value=<?= $row['id'] ?>>
                name: <input type="text" name="name" value=<?= $row['name'] ?> id="name"
                    class="border border-black rounded-md p-2 w-full mb-4">
                age: <input type="text" name="age" value=<?= $row['age'] ?> id="age"
                    class="border border-black rounded-md p-2 w-full mb-4">
                <?php
                $sql1 = "SELECT * FROM city";
                $result1 = mysqli_query($conn, $sql1) or die("Query failed");

                if (mysqli_num_rows($result1) > 0) {
                    ?>
                    city: <select type='text' name='city' id='city' class='border border-black rounded-md p-2 w-full mb-4'>;
                        <?php
                        while ($row1 = mysqli_fetch_assoc($result1)) {
                            if ($row['Scity'] == $row1['cityId']) {
                                $selected = "selected";
                            } else {
                                $selected = "";
                            }
                            ?>
                            <option <?= $selected ?> value="<?= $row1['cityId'] ?>" ?><?= $row1['cityName'] ?></option>;
                            <?php
                        }
                        echo "</select>";
                }
                ?>

                    <?php
                    $sql2 = "SELECT * FROM country";
                    $result2 = mysqli_query($conn, $sql2) or die("Query failed");

                    if (mysqli_num_rows($result2) > 0) {
                        ?>
                        country: <select type='text' name='country' id='country'
                            class='border border-black rounded-md p-2 w-full mb-4'>;
                            <?php
                            while ($row2 = mysqli_fetch_assoc($result2)) {
                                if ($row['Scountry'] == $row2['countryId']) {
                                    $selected = "selected";
                                } else {
                                    $selected = "";
                                }
                                ?>
                                <option <?= $selected ?> value="<?= $row2['countryId'] ?>" ?><?= $row2['countryName'] ?></option>;
                                <?php
                            }
                            echo "</select>";
                    }
                    ?>
                        <input name="submit_btn" type="submit" value="Update User"
                            class="bg-blue-500 text-white p-2 rounded-md hover:bg-blue-600 cursor-pointer flex items-center justify-center w-full">

            </form>
            <?php
        }
    }
    $conn->close();
} else {
    echo "<h2 class='text-2xl font-bold mt-4 text-center'>No Record Found</h2>";
}
?>

<?php include 'includes/footer.php'; ?>