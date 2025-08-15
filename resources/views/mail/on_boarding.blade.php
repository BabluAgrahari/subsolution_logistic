<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to SubSolution</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #f9f9f9;
        }

        .header {
            font-size: 24px;
            font-weight: bold;
            color: #004aad;
            margin-bottom: 20px;
        }

        .details {
            margin-bottom: 20px;
        }

        .details p {
            margin: 5px 0;
        }

        .footer {
            margin-top: 20px;
            font-size: 14px;
            color: #777;
        }

        a {
            color: #004aad;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            Welcome to SubSolution – Your Logistics Partner! 🚚✨
        </div>
        <p>Dear {{ $data['customer_name']??'' }},</p>
        <p>Welcome to <strong>SubSolution</strong>! We are excited to have you onboard and look forward to serving your logistics needs with efficiency and reliability. 🚚✨</p>

        <p>Your account is being set up, and your login details will be sent to you within the next 24 hours. Stay tuned!</p>

        <div class="details">
            <p>🔹 <strong>Website:</strong> <a href="http://www.subsolution.in">www.subsolution.in</a></p>
            <p>🔹 <strong>Powered by:</strong> SubSolution</p>
        </div>

        <p>If you have any questions or need assistance, feel free to reach out to us at <a href="mailto:sales@subsolution.in">sales@subsolution.in</a>. Our team is here to support you every step of the way.</p>

        <p>Thank you for choosing <strong>SubSolution</strong>. We look forward to working with you!</p>

        <div class="footer">
            Best regards,<br>
            The <strong>SubSolution</strong> Team<br>
            🌐 <a href="http://www.subsolution.in">www.subsolution.in</a><br>
            📧 <a href="mailto:sales@subsolution.in">sales@subsolution.in</a>
        </div>
    </div>
</body>

</html>