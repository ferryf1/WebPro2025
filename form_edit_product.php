<?php
include 'config/conn_db.php';

$sql = "SELECT id, name, description, price FROM products WHERE id=$_GET[id]";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if ($result->num_rows > 0) {
  // output data of each row
//   echo "Name: " . $row["name"]. " - Description: " . $row["description"]. " - Price: " . $row["price"]. " - Created: " . $row["created"]. "<br>";
} else {
  echo "0 results - Data not found";
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Product</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>

<body>
    <div class="container mt-5">
        <h2 class="mb-4">Update Product</h2>
        <form action="update.php" method="POST">
            <div class="form-group">
                <!-- <label for="name">Product ID</label> -->
                <input type="hidden" class="form-control" id="id" name="id" value="<?php echo $row["id"]; ?>" required>
            </div>
            <div class="form-group">
                <label for="name">Product Name</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo $row["name"]; ?>" required>
            </div>
            <div class="form-group mt-3">
                <label for="description">Product Description</label>
                <textarea class="form-control" id="description" name="description" rows="4"  required><?php echo $row["description"]; ?></textarea>

            </div>
            <div class="form-group mt-3">
                <label for="price">Product Price</label>
                <input type="number" class="form-control" id="price" name="price" step="0.01" value="<?php echo $row["price"]; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary mt-4"><i class="fas fa-plus"></i> Update Product</button>
        </form>

</html>