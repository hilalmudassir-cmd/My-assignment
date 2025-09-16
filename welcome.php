<?php
// 1. Connect to database
$conn = mysqli_connect("localhost", "root", "", "school");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 2. Insert data if form submitted
if (isset($_POST['insert'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];

    $sql = "INSERT INTO students (name, age) VALUES ('$name', $age)";
    mysqli_query($conn, $sql);
}

// 3. Fetch all records
$sql_all = "SELECT id, name, age FROM students";
$result_all = mysqli_query($conn, $sql_all);

// 4. Show data in table
echo "<h2>All Students</h2>";
if (mysqli_num_rows($result_all) > 0) {
    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>ID</th><th>Name</th><th>Age</th></tr>";
    while ($row = mysqli_fetch_assoc($result_all)) {
        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . $row["name"] . "</td>";
        echo "<td>" . $row["age"] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "⚠️ No records found.";
}

// 5. Close connection
mysqli_close($conn);
?>
