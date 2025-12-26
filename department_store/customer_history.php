<?php
include 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
<title>Customer History</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f4f5f7;
    margin: 0;
    padding: 20px;
}

.invoice-box {
    max-width: 860px;
    margin: auto;
    background: #ffffff;
    padding: 28px;
    border-radius: 12px;
    box-shadow: 0 12px 35px rgba(0,0,0,0.08);
    color: #222;
}

.header {
    background: linear-gradient(135deg, #2c2c2c, #3d3d3d, #c8a44d);
    padding: 22px;
    border-radius: 10px;
    color: #fff;
    margin-bottom: 22px;
}

.header h1 {
    margin: 0;
    font-size: 28px;
    font-weight: 700;
}

.store-info {
    font-size: 14px;
    margin-top: 6px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 18px;
    font-size: 14px;
}

th {
    background: #f1f1f1;
    padding: 10px;
    border-bottom: 2px solid #ddd;
}

td {
    padding: 10px;
    border-bottom: 1px solid #e0e0e0;
}

tr:nth-child(even) td {
    background: #fafafa;
}
</style>
</head>

<body>

<?php
$customer_id = $_GET['id'] ?? 0;
if ($customer_id == 0) {
    die("Invalid customer");
}

/* Fetch customer details */
$customer = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM customers WHERE id = $customer_id"
));

/* Fetch bills */
$bills = mysqli_query($conn,
    "SELECT * FROM bills WHERE customer_id = $customer_id ORDER BY bill_date DESC"
);
?>

<div class="invoice-box">

    <!-- Store Header -->
    <div class="header">
        <h1>Lakshmi Department Store</h1>
        <div class="store-info">
            Address: Your Store Address Here<br>
            Phone: 1234567890
        </div>
    </div>

    <h2>Customer History</h2>

    <!-- Customer Info -->
    <div style="margin-bottom:15px; padding:10px; border:1px solid #ccc;">
        <strong>Name:</strong> <?php echo $customer['name']; ?><br>
        <strong>Phone:</strong> <?php echo $customer['phone']; ?><br>
        <strong>Address:</strong> <?php echo $customer['address']; ?>
    </div>

    <!-- Bills Table -->
    <table border="1" cellpadding="8" width="100%">
    <tr>
        <th>Bill No</th>
        <th>Date</th>
        <th>Subtotal</th>
        <th>GST</th>
        <th>Discount</th>
        <th>Final Amount</th>
        <th>Invoice</th>
    </tr>

    <?php if (mysqli_num_rows($bills) == 0) { ?>
    <tr>
        <td colspan="7" align="center">No purchase history</td>
    </tr>
    <?php } ?>

    <?php while($b = mysqli_fetch_assoc($bills)) { ?>
    <tr>
        <td><?php echo $b['bill_no']; ?></td>
        <td><?php echo date("d-m-Y H:i", strtotime($b['bill_date'])); ?></td>
        <td><?php echo number_format($b['total'],2); ?></td>
        <td><?php echo number_format($b['gst_amount'],2); ?></td>
        <td><?php echo number_format($b['discount'],2); ?></td>
        <td><strong><?php echo number_format($b['final_amount'],2); ?></strong></td>
        <td>
            <a href="invoice.php?bill_no=<?php echo $b['bill_no']; ?>" target="_blank">
                View Invoice
            </a>
        </td>
    </tr>
    <?php } ?>
    </table>

    <br>
   </div>

</body>
</html>
