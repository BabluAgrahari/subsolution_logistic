<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .failed-container {
            text-align: center;
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .failed-icon {
            font-size: 48px;
            color: #ff4444;
            margin-bottom: 20px;
        }

        .failed-message {
            font-size: 24px;
            color: #333333;
            margin-bottom: 20px;
        }

        .failed-details {
            font-size: 16px;
            color: #666666;
            margin-bottom: 30px;
        }

        .btn {
            background-color: #ff4444;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn:hover {
            background-color: #cc0000;
        }
    </style>
</head>

<body>
    <div class="failed-container">
        <div class="failed-icon">✗</div>
        <div class="failed-message">Payment Failed!</div>
        <div class="failed-details">
            Sorry, your payment could not be processed. Please check your payment details and try again.
        </div>
        <!-- <button class="btn" onclick="window.location.href='/payment'">Retry Payment</button> -->
    </div>
</body>

</html>