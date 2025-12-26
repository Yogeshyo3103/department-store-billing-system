<?php include 'db.php'; ?>
<h2>Add Product - Lakshmi Department Store</h2>
<form method="post">
Product Name: <input type="text" name="name"><br><br>
Price: <input type="number" name="price"><br><br>
GST %: <input type="number" name="gst"><br><br>
Stock Qty: <input type="number" name="stock"><br><br>
<button name="save">Save</button>
</form>
<?php
if (isset($_POST['save'])) {
    mysqli_query($conn,
        "INSERT INTO products VALUES(
        NULL,
        '{$_POST['name']}',
        '{$_POST['price']}',
        '{$_POST['gst']}',
        '{$_POST['stock']}')"
    );
    echo "Product Added Successfully";
}
?>
