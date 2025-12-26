<?php
include 'db.php';
$products = mysqli_query($conn, "SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Billing | Lakshmi Department Store</title> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body{
    margin:0;
    padding:0;
    font-family:'Poppins', sans-serif;
    background: linear-gradient(135deg, #f4f5f7, #f4f5f7); 
}
.container{
    max-width:1000px;
    margin:40px auto;
    background:#ffffff;
    border-radius:16px;
    box-shadow:0 20px 40px rgba(0,0,0,0.08);
    padding:30px 35px;
}
.header {
    background: linear-gradient(135deg, #2c2c2c, #3d3d3d, #c8a44d); 
    border-radius: 10px;
    color: #fff;
    margin-bottom: 22px;
}
.header h1{
    margin:0;
    font-size:32px;
    font-weight:600;
    color:#fff; 
}

.header p{
    margin-top:6px;
    color:#f0e6c8; 
    font-size:14px;
}

h3{
    margin-top:30px;
    margin-bottom:15px;
    font-weight:500;
    color:#222; 
    border-left:4px solid #c8a44d; 
    padding-left:10px;
}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));
    gap:15px;
}

label{
    font-size:13px;
    color:#333; 
    margin-bottom:5px;
    display:block;
}

input, select{
    width:100%;
    padding:10px 12px;
    border-radius:8px;
    border:1px solid #cfd8dc;
    font-size:14px;
    transition:0.2s;
}

input:focus, select:focus{
    border-color:#c8a44d; 
    outline:none;
    box-shadow:0 0 0 2px rgba(200,164,77,0.25);
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

th{
    background:#3d3d3d; 
    color:#f0e6c8;
    padding:12px;
    font-size:14px;
    text-align:left;
}

td{
    padding:10px;
    border-bottom:1px solid #e0e0e0;
    color:#222;
}

.btn{
    padding:10px 18px;
    border:none;
    border-radius:8px;
    font-size:14px;
    cursor:pointer;
    transition:0.2s;
}

.btn-primary{
    background:#3d3d3d;
    color:#f0e6c8;
}

.btn-primary:hover{
    background:#2c2c2c;
}

.btn-danger{
    background:#e53935;
    color:white;
}

.btn-danger:hover{
    background:#b71c1c;
}

.actions{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:25px;
}

.footer{
    text-align:center;
    margin-top:30px;
    font-size:12px;
    color:#555;
}

    </style>

    <script>
        function addItem(){
    let table = document.getElementById('items_table');
    let row = table.insertRow();

    row.innerHTML = `
<td>
    <select name="product_id[]" class="product_select" required onchange="updateSummary()">
        <option value="">Select product</option>
        <?php
        mysqli_data_seek($products,0);
        while($p = mysqli_fetch_assoc($products)){
            $price_with_gst = $p['price'] * (1 + $p['gst']/100);
            echo "<option value='{$p['id']}' data-price='{$p['price']}' data-gst='{$p['gst']}' data-price-gst='{$price_with_gst}'>{$p['product_name']} ({$p['stock']} left) - ₹".number_format($price_with_gst,2)." (Incl. GST)</option>";
        }
        ?>
    </select>
</td>
<td>
    <input type="number" name="qty[]" min="1" value="1" required oninput="updateSummary()">
</td>
<td class="unit_price">0.00</td>
<td class="gst">0.00</td>
<td class="line_total">0.00</td>
<td>
    <button type="button" class="btn btn-danger" onclick="this.closest('tr').remove(); updateSummary()">Remove</button>
</td>
`;
}

function updateSummary(){
    let rows = document.querySelectorAll('#items_table tr');
    let subtotal = 0;
    let total_gst = 0;

    rows.forEach((row, index)=>{
        if(index === 0) return; 
        let select = row.querySelector('.product_select');
        let qty = row.querySelector('input[type="number"]');
        let unitCell = row.querySelector('.unit_price');
        let gstCell = row.querySelector('.gst');
        let totalCell = row.querySelector('.line_total');

        if(select && select.value){
            let price = parseFloat(select.options[select.selectedIndex].dataset.price); 
            let gst = parseFloat(select.options[select.selectedIndex].dataset.gst);
            let price_gst = parseFloat(select.options[select.selectedIndex].dataset.priceGst); 
            let quantity = parseInt(qty.value);

            let line_gst = (price_gst - price) * quantity; 
            let line_total = price_gst * quantity; 

            unitCell.innerText = price.toFixed(2);  
            gstCell.innerText = line_gst.toFixed(2);
            totalCell.innerText = line_total.toFixed(2);

            subtotal += price * quantity;
            total_gst += line_gst;
        }
    });

    
let auto_discount = 0;
if(subtotal >= 100 && subtotal <= 500) auto_discount = subtotal * 0.01;       // 1%
else if(subtotal >= 501 && subtotal <= 2500) auto_discount = subtotal * 0.05; // 5%
else if(subtotal >= 2501 && subtotal <= 5000) auto_discount = subtotal * 0.08; // 8%
else if(subtotal >= 5001 && subtotal <= 20000) auto_discount = subtotal * 0.15; // 15%
else if(subtotal > 20000) auto_discount = subtotal * 0.20; // 20%

    // Manual discount
    let manual_discount = parseFloat(document.querySelector('input[name="discount"]').value) || 0;

    // Applied discount
    let applied_discount = Math.max(manual_discount, auto_discount);

    let final_amount = subtotal + total_gst - applied_discount;
    let savings = (subtotal + total_gst) - final_amount;
    
let display_discount = 0; 
rows.forEach((row, index) => {
    if(index === 0) return;
    let select = row.querySelector('.product_select');
    let qty = row.querySelector('input[type="number"]');
    if(select && select.value){
        let price = parseFloat(select.options[select.selectedIndex].dataset.price);
        let gst = parseFloat(select.options[select.selectedIndex].dataset.gst);
        let price_gst = price * (1 + gst/100);
        let quantity = parseInt(qty.value);

    
        display_discount += (price_gst * quantity) * 0.05;
    }
});


let final_amount_customer = final_amount - display_discount;


    document.getElementById('summary_subtotal').innerText = subtotal.toFixed(2);
    document.getElementById('summary_gst').innerText = total_gst.toFixed(2);
    document.getElementById('summary_auto_discount').innerText = auto_discount.toFixed(2);
    document.getElementById('summary_manual_discount').innerText = manual_discount.toFixed(2);
    document.getElementById('summary_applied_discount').innerText = applied_discount.toFixed(2);
    document.getElementById('summary_final_amount').innerText = final_amount.toFixed(2);
    document.getElementById('summary_savings').innerText = savings.toFixed(2);
    document.getElementById('summary_datetime').innerText = new Date().toLocaleString();
}

document.addEventListener('input', function(e){
    if(e.target.name === 'discount'){
        updateSummary();
    }
});
    </script>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Lakshmi Department Store</h1>
        <p>Billing & Invoice System</p>
    </div>

    <form action="save_bill_multi.php" method="POST">

        <h3>Customer Information</h3>
        <div class="grid">
            <div>
                <label>Customer Name</label>
                <input type="text" name="customer" required>
            </div>
            <div>
                <label>Phone Number</label>
                <input type="text" name="phone" required>
            </div>
            <div>
                <label>Address</label>
                <input type="text" name="address" required>
            </div>
        </div>

        <h3>Product Items</h3>
        <table id="items_table">
            <tr>
                <th style="width:35%">Product</th>
                <th style="width:10%">Quantity</th>
                <th style="width:10%">Unit Price</th>
                <th style="width:10%">GST</th>
                <th style="width:15%">Line Total</th>
                <th style="width:20%">Action</th>
            </tr>
        </table>

        <div style="margin-top:12px;">
            <button type="button" class="btn btn-primary" onclick="addItem()">Add Item</button>
        </div>

        <h3>Discount</h3>
        <div class="grid">
            <div>
                <label>Manual Discount (₹)</label>
                <input type="number" name="discount" value="0" min="0">
            </div>
        </div>

<h3>Summary</h3>
<table>
    <tr>
        <td>Subtotal (₹)</td>
        <td id="summary_subtotal">0.00</td>
    </tr>
    <tr>
        <td>Total GST (₹)</td>
        <td id="summary_gst">0.00</td>
    </tr>
    <tr>
        <td>Auto Discount (₹)</td>
        <td id="summary_auto_discount">0.00</td>
    </tr>
    <tr>
        <td>Manual Discount (₹)</td>
        <td id="summary_manual_discount">0.00</td>
    </tr>
    <tr>
        <td>Applied Discount (₹)</td>
        <td id="summary_applied_discount">0.00</td>
    </tr>
    <tr>
        <td>Final Amount (₹)</td>
        <td id="summary_final_amount">0.00</td>
    </tr>
    <tr>
        <td>Savings (₹)</td>
        <td id="summary_savings">0.00</td>
    </tr>
    <tr>
        <td>Date & Time</td>
        <td id="summary_datetime"><?php echo date("d-m-Y H:i"); ?></td>
    </tr>
</table>

        <div class="actions">
            <div></div>
            <button type="submit" class="btn btn-primary">Save Bill</button>
        </div>

    </form>

    <div class="footer">
        Secure billing system • Designed for retail use
    </div>
    <div style="margin: 20px 0;">
    <button type="button" onclick="window.location.href='stock_manage.php'" class="btn btn-primary">Manage Stock</button>
    <button type="button" onclick="window.location.href='customer_manage.php'" class="btn btn-primary">Manage Customers</button>
</div>


</div>

</body>
</html>
