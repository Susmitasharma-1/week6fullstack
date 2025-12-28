<?php
include "db.php";
$category = $_GET['category'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Results</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Books in Category: <?php echo $category; ?></h2>

<table>
<tr>
    <th>Title</th>
    <th>Author</th>
    <th>Quantity</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM books WHERE category='$category'");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>".$row['title']."</td>";
    echo "<td>".$row['author']."</td>";
    echo "<td>".$row['quantity']."</td>";
    echo "</tr>";
}
?>

</table>

<a href="index.php">Back</a>

</body>
</html>