<?php $active_page = 'home';
include 'includes/header.php'; ?>

<h1 class="text-4xl font-bold mt-4 text-center">User Management</h1>
<?php
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$limit = 3;
$offset = ($page - 1) * $limit;

$conn = new mysqli('localhost', 'root', '', 'query_practice') or die("Connection failed");
$sql = "SELECT s.id,s.name,s.age,ci.cityName,co.countryName FROM student s JOIN city ci ON s.Scity = ci.cityId JOIN country co ON s.Scountry = co.countryId ORDER BY s.id ASC LIMIT $offset, $limit";
$result = mysqli_query($conn, $sql) or die("Query failed");

if (mysqli_num_rows($result) > 0) {
    ?>

    <table cellpadding="5px" cellspacing="0" class="border border-gray-400 mt-8 w-full max-w-2xl mx-auto">
        <thead>
            <tr>
                <th class="px-4 py-2 border border-gray-400">ID</th>
                <th class="px-4 py-2 border border-gray-400">Name</th>
                <th class="px-4 py-2 border border-gray-400">Age</th>
                <th class="px-4 py-2 border border-gray-400">City</th>
                <th class="px-4 py-2 border border-gray-400">Country</th>
                <th class="px-4 py-2 border border-gray-400">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td class="border px-4 py-2 border border-gray-400"><?php echo $row['id']; ?></td>
                    <td class="border px-4 py-2 border border-gray-400"><?php echo $row['name']; ?></td>
                    <td class="border px-4 py-2 border border-gray-400"><?php echo $row['age']; ?></td>
                    <td class="border px-4 py-2 border border-gray-400"><?php echo $row['cityName']; ?></td>
                    <td class="border px-4 py-2 border border-gray-400"><?php echo $row['countryName']; ?></td>
                    <td class="border px-4 py-2 border border-gray-400 text-center">
                        <a href="edit.php?id=<?php echo $row['id']; ?>"
                            class="text-blue-500 px-2 py-1 bg-blue-100 rounded-md hover:bg-blue-200">Edit</a>
                        <a href="delete.php?id=<?php echo $row['id']; ?>"
                            class="text-red-500 px-2 py-1 bg-red-100 rounded-md hover:bg-red-200 ml-4">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <?php
    $sql2 = "SELECT * FROM student";
    $result2 = mysqli_query($conn, $sql2) or die("Query failed");
    $total_records = mysqli_num_rows($result2);
    $limit = 3;
    $total_pages = ceil($total_records / $limit);

    echo "<ul class='mt-4 flex items-center justify-center gap-2'>";
    if ($page > 1) {
        echo "<a href='home.php?page=" . ($page - 1) . "' class='px-4 py-2 bg-black text-white rounded hover:bg-gray-900'>Prev</a>";
    }
    for ($i = 1; $i <= $total_pages; $i++) {
        echo "<a href='home.php?page=$i'><li class='px-4 py-2 bg-black text-white rounded hover:bg-gray-900'>$i</li></a>";
    }
    if ($total_pages > $page) {
        echo "<a href='home.php?page=" . ($page + 1) . "' class='px-4 py-2 bg-black text-white rounded hover:bg-gray-900'>Next</a>";
    }
    echo "</ul>";

} else {
    echo "<p class='text-center mt-8'>No users found.</p>";
    $conn->close();
} ?>

<?php include 'includes/footer.php'; ?>