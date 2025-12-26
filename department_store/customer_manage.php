<?php
include 'db.php';


if(isset($_POST['add_customer'])){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    mysqli_query($conn, "INSERT INTO customers (name, phone, address) VALUES ('$name','$phone','$address')");
}

if(isset($_POST['edit_customer'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    mysqli_query($conn, "UPDATE customers SET name='$name', phone='$phone', address='$address' WHERE id=$id");
}

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM customers WHERE id=$id");
}


$customers = mysqli_query($conn, "SELECT * FROM customers ORDER BY name ASC");

?>

<h2>Manage Customers</h2>


<form method="POST">
    <input type="text" name="name" placeholder="Customer Name" required>
    <input type="text" name="phone" placeholder="Phone" required>
    <input type="text" name="address" placeholder="Address" required>
    <button type="submit" name="add_customer">Add Customer</button>
</form>


<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Address</th>
    <th>Actions</th>
</tr>
<?php while($c = mysqli_fetch_assoc($customers)) {
   
$cid = $c['id'];
$bill_count_q = mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM bills WHERE customer_id = $cid"
);
$bill_count = mysqli_fetch_assoc($bill_count_q)['total'];

r
if ($bill_count >= 5) {
    $row_color = '#4cf30aff'; // green (regular)
} elseif ($bill_count >= 2) {
    $row_color = 'rgba(245, 158, 19, 1)'; // orange (average)
} else {
    $row_color = '#0fe6eeff'; // blue (new)
}
 ?>
 <style>
.btn-history {
    padding: 4px 10px;
    background-color: #1976d2; /* blue */
    color: #fff;
    text-decoration: none;
    border-radius: 4px;
    font-size: 13px;
}

.btn-history:hover {
    background-color: #0d47a1;
}
</style>


<tr style="background-color: <?php echo $row_color; ?>;">
    <form method="POST">
        <td><?php echo $c['id']; ?>
            <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
        </td>
        <td><input type="text" name="name" value="<?php echo $c['name']; ?>"></td>
        <td><input type="text" name="phone" value="<?php echo $c['phone']; ?>"></td>
        <td><input type="text" name="address" value="<?php echo $c['address']; ?>"></td>
        <td>
            <button type="submit" name="edit_customer">Update</button>
            <a href="?delete=<?php echo $c['id']; ?>" onclick="return confirm('Delete this customer?')">Delete</a>
            <a href="customer_history.php?id=<?php echo $c['id']; ?>" class="btn-history">History</a>

        </td>
    </form>
</tr>

<?php } ?>
</table>
