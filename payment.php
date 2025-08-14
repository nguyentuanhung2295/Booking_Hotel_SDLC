<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .payment-container {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
            max-width: 400px;
            width: 100%;
        }
        .payment-container img {
            max-width: 200px;
            margin-bottom: 20px;
        }
        .message {
            font-size: 16px;
            color: #333;
            margin-bottom: 20px;
            line-height: 1.5;
        }
        .confirm-btn {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
        }
        .confirm-btn:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <!-- Replace with your own QR code image -->
        <img src="images/QR code.png" alt="Payment QR Code">
        
        <div class="message">
            Thank you for choosing us.<br>
            We will contact you shortly to confirm your order.<br>
            We truly appreciate your business and look forward to serving you again.
        </div>

        <a href="index.php" class="confirm-btn">Confirm</a>
    </div>
</body>
</html>
