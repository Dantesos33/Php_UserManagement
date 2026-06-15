<?php $active_page = 'delete';
include 'includes/header.php';

if (isset($_POST['deletebtn'])) {
    $id = $_POST['id'];
    $conn = new mysqli('localhost', 'root', '', 'query_practice') or die("Connection failed");
    $sql = "DELETE FROM student WHERE id={$_POST['id']}";
    if ($conn->query($sql) === TRUE) {
        echo "<p class='text-center mt-8 text-red-500'>User deleted successfully.</p>";
    } else {
        echo "<p class='text-center mt-8 text-red-500'>Error: " . $conn->error . "</p>";
    }

    header("Location: home.php");

    mysqli_close($conn);
}
?>

<h1 class="text-4xl font-bold mt-4 text-center">Delete User</h1>
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post"
    class="w-full mt-4 max-w-2xl bg-white shadow-lg p-6 rounded-2xl mx-auto">
    id: <input type="text" name="id" id="id" class="border border-black rounded-md p-2 w-full mb-4">
    <input name="deletebtn" type="submit" value="Delete User"
        class="bg-red-500 text-white p-2 rounded-md hover:bg-red-600 cursor-pointer flex items-center justify-center w-full">

</form>

<?php include 'includes/footer.php'; ?>