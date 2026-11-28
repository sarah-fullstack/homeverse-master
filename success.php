<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>

    body {
    font-family: Arial, sans-serif;
    background-color: #f0f0f0;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.success-card {
    background: #ffffff;
    padding: 40px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    text-align: center;
    width: 100%;
    max-width: 480px;
    box-sizing: border-box;
}

.success-icon {
    width: 60px;
    height: 60px;
    background-color: #e6f4ea;
    color: #137333;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 28px;
    margin: 0 auto 20px;
    font-weight: bold;
}

.success-card h2 {
    color: #222;
    margin-bottom: 15px;
    font-size: 24px;
}

.success-card p {
    color: #555;
    font-size: 15px;
    margin-bottom: 30px;
    line-height: 1.6;
}

.btn-home {
    display: inline-block;
    width: 100%;
    padding: 14px;
    background-color: #e55a2b; /* اللون البرتقالي المطابق لزر الـ Checkout */
    color: white;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    font-weight: bold;
    text-decoration: none;
    cursor: pointer;
    box-sizing: border-box;
    transition: background 0.2s ease;
}

.btn-home:hover {
    background-color: #cf4d21;
}
</style>
<body>
    <div class="success-card">
    <div class="success-icon">✓</div>
    <h2>شكراً لكِ!</h2>
    <p>تم استلام طلبك بنجاح وجاري العمل على معالجته في أقرب وقت ممكن.</p>
    <a href="index.php" class="btn-home">العودة إلى الصفحة الرئيسية</a>
</div>

</body>
</html>