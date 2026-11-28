<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cart</title>
</head>
<style>

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    background-color: #f8f9fa;
    color: #333;
    padding: 30px 15px;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.cart-container {
    width: 100%;
    max-width: 900px;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    padding: 30px;
}

h1.cart-title {
    text-align: center;
    font-size: 26px;
    font-weight: 700;
    color: #111;
    margin-bottom: 30px;
}

.cart-table {
    width: 100%;
    border-collapse: collapse;
}

.cart-table th {
    text-align: left;
    color: #888;
    font-size: 13px;
    font-weight: 500;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.cart-table th:nth-child(2),
.cart-table th:nth-child(3),
.cart-table th:nth-child(4) {
    text-align: center;
}

.cart-table th:last-child {
    text-align: right;
}

.cart-item {
    border-bottom: 1px solid #f0f0f0;
}

.cart-item td {
    padding: 20px 0;
    vertical-align: middle;
}

.product-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.product-img {
    width: 65px;
    height: 65px;
    border-radius: 10px;
    object-fit: cover;
    background-color: #fce4ec;
}

.product-details h3 {
    font-size: 15px;
    font-weight: 600;
    color: #222;
    margin-bottom: 4px;
}

.product-details p {
    font-size: 13px;
    color: #777;
    margin-bottom: 2px;
}

.product-details .item-price {
    font-size: 13px;
    color: #555;
}

.delivery-charge, .item-total {
    font-weight: 600;
    font-size: 15px;
    color: #333;
    text-align: center;
}

.cart-table td:last-child {
    text-align: right;
}

.quantity-control {
    display: inline-flex;
    align-items: center;
    border: 1px solid #e0e0e0;
    border-radius: 30px;
    padding: 4px 14px;
    gap: 15px;
}

.quantity-control button {
    background: none;
    border: none;
    font-size: 16px;
    color: #888;
    cursor: pointer;
}

.quantity-control span {
    font-size: 14px;
    font-weight: 600;
    color: #333;
}

.summary-section {
    margin-top: 20px;
    border-top: 1px solid #eee;
    padding-top: 20px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 12px;
    font-size: 14px;
    color: #666;
}

.summary-row.total-row {
    font-size: 18px;
    font-weight: 700;
    color: #111;
    margin-top: 15px;
    border-top: 1px solid #f0f0f0;
    padding-top: 15px;
}

.summary-row.total-row span:last-child {
    color: #5849be;
}

.actions-section {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 30px;
}

.btn {
    padding: 12px 25px;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.btn-coupon {
    background-color: #f0f1f8;
    color: #5849be;
}

.btn-coupon:hover {
    background-color: #e74c3c;
}

.btn-checkout {
    background-color:#e74c3c;
    color: #ffffff;
}

.btn-checkout:hover {
    background-color:#e74c3c;
}

@media (max-width: 768px) {
    .cart-container {
        padding: 15px;
    }
    .cart-table thead {
        display: none;
    }
    .cart-table, .cart-table tbody, .cart-table tr, .cart-table td {
        display: block;
        width: 100%;
    }
    .cart-item {
        padding: 15px 0;
    }
    .cart-item td {
        padding: 8px 0;
        text-align: right !important;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .cart-item td::before {
        content: attr(data-label);
        font-weight: 500;
        color: #888;
        font-size: 13px;
    }
    .product-info {
        justify-content: flex-end;
    }
    .actions-section {
        flex-direction: column;
    }
    .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>


<body>
 <?php
include_once("db.php"); 
if (isset($_GET['id'])) { 
 $id_user = $_GET['id'];
  $sql = "SELECT cart.*, properties.title AS property_name, 
  properties.price AS property_price,
   properties.image AS property_image,
    agents.name AS agent_name
      FROM cart 
      JOIN properties ON cart.id_property = properties.id
      JOIN agents ON cart.id_agents = agents.id
      WHERE cart.id_user = :id_user"; 

$q = $conn->prepare($sql);
$q->execute([':id_user' => $id_user]);
$cart = $q->fetchAll(PDO::FETCH_ASSOC);

?>
  
    <div class="cart-container">
        <h1 class="cart-title">Shopping Cart</h1>
<table class="cart-table">
    <thead>
        <tr>
            <th>Product</th>
            <th>agents</th>
            <th>price</th>
            <th> </th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($cart)) {
            foreach($cart as $item) {
        ?>
        <tr class="cart-item">
            <td data-label="Product">
                <div class="product-info">
                    <img src="./assets/images/<?php echo $item['property_image'] ?>" alt="Property Image" class="product-img">
                </div>
                <br>
            </td>
            <td data-label="Delivery Charge" class="delivery-charge"><?php echo $item['agent_name'] ?></td>
            <td data-label="Total" class="item-total"><?php echo $item['property_price'] ?></td>
            <td data-label="الحذف" class="delivery-charge">
                <a href="delete_cart.php?id=<?php echo $item['id']; ?>" onclick="return confirm('هل أنت متأكد من حذف هذا العنصر؟');" title="حذف">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ff4d4d"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; transition: 0.2s;">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        <line x1="10" y1="11" x2="10" y2="17"></line>
                        <line x1="14" y1="11" x2="14" y2="17"></line>
                    </svg>
                </a>
            </td>
        </tr>
        <?php 
            }
        } else {
            echo '<tr><td colspan="4" style="text-align: center; padding: 20px;">السلة فارغة حالياً.</td></tr>';
        }
        ?>
    </tbody>
</table>

<div class="summary-section">
    <a href="checkout_form.php" style="text-decoration: none;"> 
        <div class="actions-section">
            <button class="btn btn-checkout">Continue to Payment &gt;</button>
        </div>
    </a>
</div>

<?php } ?>
</body>
</html>
