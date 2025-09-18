<?php
// Create coonecion
include "config/conn_db.php";

// delete record on table products
$sql = "DELETE from products WHERE id = $_GET[id]";
if ($conn->query($sql) === TRUE) {
//   echo "Record deleted successfully<br>";
  // langsung menampilkan data tabel products
  header('Location: read_table_view.php');
} 
?>