<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Library Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Library Management System</h2>

<form action="add_book.php" method="post">
    <input type="text" name="title" placeholder="Book Title" required>
    <input type="text" name="author" placeholder="Author" required>
    <input type="text" name="category" placeholder="Category" required>
    <input type="number" name="quantity" placeholder="Quantity" required>
    <button type="submit">Add Book</button>
</form>

<h3>Search by Category</h3>
<form action="search.php" method="get">
    <input type="text" name="category" placeholder="Enter Category">
    <button type="submit">Search</button>
</form>

<h3>Book List</h3>

<table>
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Author</th>
    <th>Category</th>
    <th>Quantity</th>
    <th>Action</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM books");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>".$row['book_id']."</td>";
    echo "<td>".$row['title']."</td>";
    echo "<td>".$row['author']."</td>";
    echo "<td>".$row['category']."</td>";
    echo "<td>".$row['quantity']."</td>";
    echo "<td><a href='delete_book.php?id=".$row['book_id']."'>Delete</a></td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>