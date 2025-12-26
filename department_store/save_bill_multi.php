<?php
include 'db.php';

$customer_name   = $_POST['customer'];
$phone           = $_POST['phone'];
$address         = $_POST['address'];
$manual_discount = $_POST['discount'] ?? 0;

$product_ids = $_POST['product_id'] ?? [];
$qtys        = $_POST['qty'] ?? [];

if (empty($product_ids)) {
    die("No items added to bill");
}

$check = mysqli_query($conn, "SELECT id FROM customers WHERE phone='$phone'");
if (mysqli_num_rows($check) > 0) {
    $cust = mysqli_fetch_assoc($check);
    $customer_id = $cust['id'];
} else {
    mysqli_query($conn, "
        INSERT INTO customers(name, phone, address)
        VALUES('$customer_name','$phone','$address')
    ");
    $customer_id = mysqli_insert_id($conn);
}


$bill_no   = "DS-" . time();
$bill_date = date("Y-m-d H:i:s");

$subtotal_ex_gst = 0;   // Original price (without GST)
$total_gst       = 0;

$items = [];

foreach ($product_ids as $i => $pid) {

    $qty = intval($qtys[$i]);
    if ($qty <= 0) continue;

    $p = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM products WHERE id=$pid"
    ));

    
    $price_inc_gst = $p['price'];
    $gst_percent   = $p['gst'];

  
    $price_ex_gst = $price_inc_gst / (1 + ($gst_percent / 100));
    $gst_per_unit = $price_inc_gst - $price_ex_gst;

    $item_subtotal = $price_ex_gst * $qty;
    $item_gst      = $gst_per_unit * $qty;

    $subtotal_ex_gst += $item_subtotal;
    $total_gst       += $item_gst;

    $items[] = [
        'name'  => $p['product_name'],
        'qty'   => $qty,
        'price' => round($price_ex_gst, 2),
        'total' => round($item_subtotal, 2)
    ];

    
    mysqli_query($conn,
        "UPDATE products SET stock = stock - $qty WHERE id=$pid"
    );
}


$auto_discount = 0;

if ($subtotal_ex_gst >= 5000) {
    $auto_discount = $subtotal_ex_gst * 0.10; // 10%
} elseif ($subtotal_ex_gst >= 2500) {
    $auto_discount = $subtotal_ex_gst * 0.05; // 5%
}


$discount_used = ($manual_discount > 0)
    ? $manual_discount
    : $auto_discount;


$final_amount = $subtotal_ex_gst + $total_gst - $discount_used;


mysqli_query($conn, "
    INSERT INTO bills
    (bill_no, customer_id, total, gst_amount, discount, final_amount, bill_date)
    VALUES
    ('$bill_no', '$customer_id',
     '$subtotal_ex_gst', '$total_gst',
     '$discount_used', '$final_amount',
     '$bill_date')
");


foreach ($items as $it) {
    mysqli_query($conn, "
        INSERT INTO bill_items
        (bill_no, product_name, qty, price, total)
        VALUES
        ('$bill_no', '{$it['name']}', '{$it['qty']}',
         '{$it['price']}', '{$it['total']}')
    ");
}


header("Location: invoice.php?bill_no=$bill_no");
exit;
?>
