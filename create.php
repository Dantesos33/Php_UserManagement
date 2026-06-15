<?php $active_page = 'create';
include 'includes/header.php'; ?>

<h1 class="text-4xl font-bold mt-4 text-center">Create User</h1>
<form action="store.php" method="post" class="w-full mt-4 max-w-2xl bg-white shadow-lg p-6 rounded-2xl mx-auto">
    name: <input type="text" name="name" id="name" class="border border-black rounded-md p-2 w-full mb-4">
    age: <input type="text" name="age" id="age" class="border border-black rounded-md p-2 w-full mb-4">
    city: <select type="text" name="city" id="city" class="border border-black rounded-md p-2 w-full mb-4">
        <option value="" selected disabled>Select City</option>
        <?php $conn = new mysqli('localhost', 'root', '', 'query_practice') or die("Connection failed");
        $sql = "SELECT * FROM city";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <option value=<?= $row["cityId"] ?>>
                <?= $row["cityName"] ?>
            </option>;
            <?php
        }
        mysqli_close($conn);
        ?>
    </select>
    country: <select type="text" name="country" id="country" class="border border-black rounded-md p-2 w-full mb-4">
        <option value="" selected disabled>Select Country</option>
        <?php $conn = new mysqli('localhost', 'root', '', 'query_practice') or die("Connection failed");
        $sql = "SELECT * FROM country";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <option value=<?= $row["countryId"] ?>>
                <?= $row["countryName"] ?>
            </option>;
            <?php
        }
        mysqli_close($conn);
        ?>
    </select>
    <input name="submit_btn" type="submit" value="Create User"
        class="bg-green-500 text-white p-2 rounded-md hover:bg-green-600 cursor-pointer flex items-center justify-center w-full">

</form>

<?php include 'includes/footer.php'; ?>