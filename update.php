<?php
// new data to be inserted
$prodId = $_POST['id'];
$prodName = $_POST['name'];
$prodDesc = $_POST['description'];  
$prodPrice = $_POST['price'];

// Create connection
include "config/conn_db.php";

// insert data into table products
$sql = "UPDATE products SET name = '$prodName', 
                            description = '$prodDesc', 
                            price = $prodPrice 
                        WHERE id = $prodId";

if ($conn->query($sql) === TRUE) {
  // echo "New record created successfully<br>";
  // langsung menampilkan data tabel products
  header('Location: read_table_view.php');
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close connection
$conn->close();
?>