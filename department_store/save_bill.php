<?php
include 'db.php';


$customer_name = $_POST['customer']; 
$phone = $_POST['phone'];         
$address = $_POST['address'];     

$products = $_POST['product_id']; // array of product IDs
$qtys = $_POST['qty'];            // array of quantities
$manual_discount = $_POST['discount']; // manual discount from form


$customer_query = mysqli_query($conn, "SELECT id FROM customers WHERE name='$customer_name'");
if(mysqli_num_rows($customer_query) > 0){
    $customer = mysqli_fetch_assoc($customer_query);
    $customer_id = $customer['id'];
} else {
    mysqli_query($conn, "INSERT INTO customers (name, phone, address) VALUES ('$customer_name', '$phone', '$address')");
    $customer_id = mysqli_insert_id($conn);
}

$bill_no = "DS-" . time();


$subtotal = 0;
$items_details = [];


for($i=0; $i < count($products); $i++){
    $p_id = $products[$i];
    $qty = $qtys[$i];

    $p_query = mysqli_query($conn, "SELECT * FROM products WHERE id=$p_id");
    $p_row = mysqli_fetch_assoc($p_query);

    $price = $p_row['price'];
    $gst = $p_row['gst'];
    $name = $p_row['product_name'];

    $total = $price * $qty;
    $subtotal += $total;

    $items_details[] = [
        'product_name' => $name,
        'qty' => $qty,
        'price' => $price,
        'total' => $total,
        'gst' => $gst
    ];

    
    mysqli_query($conn, "UPDATE products SET stock = stock - $qty WHERE id=$p_id");
}


$automatic_discount = 0;
if($manual_discount == 0){
    if($subtotal > 5000) {
        $automatic_discount = $subtotal * 0.10; // 10%
    } elseif($subtotal > 2500) {
        $automatic_discount = $subtotal * 0.05; // 5%
    }
}


$final_discount = max($manual_discount, $automatic_discount);


$gst_amount = 0;
foreach($items_details as $item){
    $gst_amount += (($item['total'] - (($item['total']/$subtotal)*$final_discount)) * $item['gst'])/100;
}


$final_amount = $subtotal + $gst_amount - $final_discount;


mysqli_query($conn, "INSERT INTO bills (bill_no, customer_id, total, gst_amount, discount, final_amount, bill_date) 
VALUES ('$bill_no', $customer_id, $subtotal, $gst_amount, $final_discount, $final_amount, NOW())");


foreach($items_details as $item){
    mysqli_query($conn, "INSERT INTO bill_items (bill_no, product_name, qty, price, total) 
    VALUES ('$bill_no', '{$item['product_name']}', {$item['qty']}, {$item['price']}, {$item['total']})");
}


header("Location: invoice.php?bill_no=$bill_no");
exit;
?>
