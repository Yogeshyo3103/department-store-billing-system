<?php
include 'db.php';


$store = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM store_info WHERE id=1")
);


$bill_no = $_GET['bill_no'];


$bill = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT b.*, 
           c.name AS customer_name, 
           c.phone AS customer_phone, 
           c.address AS customer_address
    FROM bills b
    JOIN customers c ON b.customer_id = c.id
    WHERE b.bill_no = '$bill_no'
"));


$items = mysqli_query($conn, "
    SELECT * FROM bill_items WHERE bill_no='$bill_no'
");


$subtotal = $bill['total'];


$gst_amount = $bill['gst_amount'];


$manual_discount = $bill['discount'];


$auto_discount = 0;
if ($subtotal > 20000) {
    $auto_discount = $subtotal * 0.20;  // 20%
} elseif ($subtotal > 5000) {
    $auto_discount = $subtotal * 0.15;  // 15%
} elseif ($subtotal > 2500) {
    $auto_discount = $subtotal * 0.08;  // 8%
} else {
    $auto_discount = $subtotal * 0.05;  // 5%
}

/* Apply DB discount if exists, otherwise auto discount */
$applied_discount = ($manual_discount > 0) ? $manual_discount : $auto_discount;


/* Apply DB discount if exists, otherwise auto discount */
$applied_discount = ($manual_discount > 0) ? $manual_discount : $auto_discount;

/* Original Price (before discount, including GST) */
$original_price = $subtotal + $gst_amount;

/* Final Amount (after discount + GST) */
$final_amount = $original_price - $applied_discount;

/* Savings */
$savings = $original_price - $final_amount;
if ($savings < 0) $savings = 0;


$customer_discount_percent = 3; // 3% discount shown to customer
$display_discount = $original_price * ($customer_discount_percent / 100);
$final_amount_customer = $original_price - $display_discount;


/* Random quotes */
$quotes = [
    "Thank you for shopping with us.",
    "Quality products at honest prices.",
    "Your trust means everything to us.",
    "Serving our customers with care.",
    "Where your needs meet our passion.",
    "Crafting unforgettable shopping experiences.",
    "Quality that speaks for itself.",
    "Your satisfaction, our commitment.",
    "Every product tells a story of excellence.",
    "More than shopping, it's a journey.",
    "Because you deserve the best.",
    "Trust built on quality, service, and care.",
    "Where value meets elegance.",
    "Your trusted partner in everyday shopping.",
    "Delivering smiles with every purchase.",
    "Curated for you, with love and care.",
    "Inspired by you, delivered with excellence.",
    "We appreciate your visit. Come again.",
    "Value, quality and savings together."
];
$quote = $quotes[array_rand($quotes)];

/* Footer Thank You message */
$footer_message = "Thank you for your business at Lakshmi Department Store! With love and thanks for choosing our service.";
?>
<!DOCTYPE html>
<html>
<head>
<title>Invoice <?php echo $bill_no; ?></title>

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

.bill-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px 40px;
    margin-bottom: 20px;
    font-size: 14px;
}

.bill-details strong {
    font-weight: 600;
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

.total-row td {
    font-weight: 600;
}

.final-row td {
    font-size: 17px;
    font-weight: 700;
    border-top: 2px solid #000;
}

.note {
    text-align: center;
    margin-top: 22px;
    font-style: italic;
    font-size: 14px;
    color: #555;
}

.savings {
    text-align: center;
    font-weight: 600;
    margin-top: 6px;
    color: #8a4f00;
}

.footer-message {
    text-align: center;
    font-size: 14px;
    font-weight: 600;
    margin-top: 10px;
    color: #222;
}


@media print {
    body { background: #fff; padding: 0; }
    .invoice-box { box-shadow: none; padding: 0; }
    .header { background: #fff; color: #000; border-bottom: 2px solid #000; }
    th { background: #fff; }
    tr:nth-child(even) td { background: #fff; }
    .savings, .footer-message { color: #000; }
}
</style>
</head>

<body>

<div class="invoice-box">

<div class="header">
    <h1><?php echo $store['store_name']; ?></h1>
    <div class="store-info">
        <?php echo $store['address']; ?> | Phone: <?php echo $store['phone']; ?>
    </div>
</div>

<div class="bill-details">
    <div><strong>Bill No:</strong> <?php echo $bill['bill_no']; ?></div>
    <div><strong>Date:</strong> <?php echo date("d-m-Y H:i"); ?></div>
    <div><strong>Customer:</strong> <?php echo $bill['customer_name']; ?></div>
    <div><strong>Phone:</strong> <?php echo $bill['customer_phone']; ?></div>
    <div><strong>Address:</strong> <?php echo $bill['customer_address']; ?></div>
</div>

<table>
<tr>
    <th>Product</th>
    <th>Qty</th>
    <th>Price (₹)</th>
    <th>Total (₹)</th>
</tr>

<?php while($row = mysqli_fetch_assoc($items)) { ?>
<tr>
    <td><?php echo $row['product_name']; ?></td>
    <td><?php echo $row['qty']; ?></td>
    <td><?php echo number_format($row['price'],2); ?></td>
    <td><?php echo number_format($row['total'],2); ?></td>
</tr>
<?php } ?>

<tr class="total-row">
    <td colspan="3">Subtotal</td>
    <td><?php echo number_format($subtotal,2); ?></td>
</tr>

<tr class="total-row">
    <td colspan="3">GST</td>
    <td><?php echo number_format($gst_amount,2); ?></td>
</tr>

<tr class="total-row">
    <td colspan="3">Original Price</td>
    <td><?php echo number_format($original_price,2); ?></td>
</tr>
<?php if ($display_discount > 0) { ?>
<tr class="total-row">
    <td colspan="3">Discount</td>
    <td>- <?php echo number_format($display_discount,2); ?></td>
</tr>
<?php } ?>

<tr class="final-row">
    <td colspan="3">Final Amount</td>
    <td><?php echo number_format($final_amount_customer,2); ?></td>
</tr>

</table>

<div class="note"><?php echo $quote; ?></div>

<?php if ($savings > 0) { ?>
<div class="savings">
    You saved ₹<?php echo number_format($savings,2); ?> on this purchase
</div>
<?php } ?>

<div class="footer-message"><?php echo $footer_message; ?></div>

</div>

</body>
</html>
