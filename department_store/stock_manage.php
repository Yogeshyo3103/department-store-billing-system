<?php
include 'db.php';

if(isset($_POST['add_product'])){
    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $gst = $_POST['gst'];
    $stock = $_POST['stock'];

    mysqli_query($conn,
        "INSERT INTO products (product_name, price, gst, stock)
         VALUES ('$name','$price','$gst','$stock')"
    );
}

if(isset($_POST['edit_product'])){
    $id = $_POST['id'];
    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $gst = $_POST['gst'];
    $stock = $_POST['stock'];

    mysqli_query($conn,
        "UPDATE products
         SET product_name='$name',
             price='$price',
             gst='$gst',
             stock='$stock'
         WHERE id=$id"
    );
}

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
}


$products = mysqli_query($conn,
    "SELECT * FROM products ORDER BY product_name ASC"
);
?>

<h2>Manage Stock</h2>

<form method="POST">
    <input type="text" name="product_name" placeholder="Product Name" required>
    <input type="number" step="0.01" name="price" placeholder="Price" required>
    <input type="number" step="0.01" name="gst" placeholder="GST %" required>
    <input type="number" name="stock" placeholder="Stock" required>
    <button type="submit" name="add_product">Add Product</button>
</form>

<br>


<table border="1" cellpadding="8" cellspacing="0">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Price</th>
    <th>GST</th>
    <th>Stock</th>
    <th>Actions</th>
</tr>

<?php while($p = mysqli_fetch_assoc($products)) { ?>

<?php

if ($p['stock'] <= 20) {
    $stock_color = '#e53935'; // RED - Low stock
} elseif ($p['stock'] <= 50) {
    $stock_color = '#fb8c00'; // ORANGE - Medium stock
} else {
    $stock_color = '#43a047'; // GREEN - High stock
}
?>

<tr>
<form method="POST">
    <td>
        <?php echo $p['id']; ?>
        <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
    </td>

    <td>
        <input type="text" name="product_name"
               value="<?php echo $p['product_name']; ?>">
    </td>

    <td>
        <input type="number" step="0.01" name="price"
               value="<?php echo $p['price']; ?>">
    </td>

    <td>
        <input type="number" step="0.01" name="gst"
               value="<?php echo $p['gst']; ?>">
    </td>

    
    <td>
        <input type="number" name="stock"
               value="<?php echo $p['stock']; ?>"
               style="
                   border: 3px solid <?php echo $stock_color; ?> !important;
                   color: <?php echo $stock_color; ?> !important;
                   font-weight: bold;
                   text-align: center;
                   width: 70px;
               ">
    </td>

    <td>
        <button type="submit" name="edit_product">Update</button>
        <a href="?delete=<?php echo $p['id']; ?>"
           onclick="return confirm('Delete this product?')">
           Delete
        </a>
    </td>
</form>
</tr>

<?php } ?>

</table>
