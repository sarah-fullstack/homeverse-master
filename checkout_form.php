
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>

</head>
<style>

    body {
    font-family: Arial, sans-serif;
    background-color: #f4f7f6;
    margin: 0;
    padding: 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.checkout-container {
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    width: 100%;
    max-width: 500px;
}

h2 {
    text-align: center;
    color: #333;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 20px;
}

label {
    display: block;
    margin-bottom: 8px;
    color: #555;
    font-weight: bold;
    font-size: 14px;
}

input, select, textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    box-sizing: border-box;
    font-size: 14px;
    outline: none;
    transition: border-color 0.3s;
}

input:focus, select:focus, textarea:focus {
    border-color: hsla(9, 78%, 52%, 1.00);
}

.btn-submit {
    background-color:  hsla(9, 95%, 56%, 1.00);
    color: white;
    border: none;
    padding: 12px;
    width: 100%;
    border-radius: 6px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s;
}

.btn-submit:hover {
    background-color:  #f52d13ff;
}
</style>

<body>
    

<div class="checkout-container">
    <h2>Checkout Details</h2>
    <form action="process_checkout.php" method="POST">
        
        <div class="form-group">
            <label for="fullname">Full Name</label>
            <input type="text" id="fullname" name="full_name" required placeholder="Enter your full name">
        </div>

        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone_number" required placeholder="Enter your phone number">
        </div>

        <div class="form-group">
            <label for="address">Shipping Address</label>
            <textarea id="address" name="shopping_address" rows="3" required placeholder="Enter your street address, city..."></textarea>
        </div>

        <div class="form-group">
            <label for="payment">Payment Method</label>
            <select id="payment" name="payment_method">
                <option value="cod">Cash on Delivery</option>
                <option value="card">Credit Card</option>
            </select>
        </div>
        <button type="submit" class="btn-submit" name="Order">Place Order</button>
    </form>
</div>
</body>
</html>