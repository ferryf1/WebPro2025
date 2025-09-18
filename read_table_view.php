<?php
include 'config/conn_db.php';

$sql = "SELECT id, name, description, price FROM products";
$result = $conn->query($sql);

// link untuk Add Product
echo "<a href='form_product.html'>Add Product</a><br>";

if ($result->num_rows > 0) {
  // output data of each row
  
  // table view
  echo "<table border=1><tr><th>No</th><th>Name</th><th>Description</th><th>Price</th><th>Action</th></tr>";
  // initialize number
  $no = 1;
  while ($row = $result->fetch_assoc()){
    // body of loop
    echo "<tr><td>" . $no++ . "</td><td>" . $row["name"]. "</td><td>" . $row["description"]. "</td><td>" . $row["price"]. "</td><td><a href='form_edit_product.php?id=$row[id]'>Edit</a> | <a href='delete.php?id=$row[id]' onclick=\"return confirm('Anda yakin mau menghapus data ini?')\">Delete</a></td></tr>";

  }
  // end of table view
  echo "</table>";
} else {
  echo "0 results - Table is empty";
}
$conn->close();
?>
