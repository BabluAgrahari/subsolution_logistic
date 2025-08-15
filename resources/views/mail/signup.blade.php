<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your {{$data['company_name']??''}} Account Login Details</title>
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
            Welcome to {{$data['company_name']??''}} – Your Trusted Logistics Partner! 🚚✨
        </div>
        <p>Dear {{$data['customer_name']??''}},</p>
        <p>We are delighted to have you onboard. Below are your login details to access your account and explore our seamless logistics solutions:</p>

        <div class="details">
            <p>🔹 <strong>Website:</strong> <a href="http://www.subsolution.in">www.subsolution.in</a></p>
            <p>🔹 <strong>Username:</strong> {{$data['username']??''}}</p>
            <p>🔹 <strong>Password:</strong> {{$data['password']??''}} <em>(For security, please change your password upon login)</em></p>
        </div>

        <p>💡 <strong>Need Help?</strong></p>
        <p>If you face any issues logging in or need assistance, feel free to reach out to us at <a href="mailto:sales@subsolution.in">sales@subsolution.in</a>. Our support team is always ready to help!</p>

        <p>Thank you for choosing <strong>{{$data['company_name']??''}}</strong>. We look forward to serving you!</p>

        <div class="footer">
            Best regards,<br>
            The <strong>SubSolution</strong> Team<br>
            🌐 <a href="http://www.subsolution.in">www.subsolution.in</a><br>
            📧 <a href="mailto:sales@subsolution.in">sales@subsolution.in</a>
        </div>
    </div>
</body>

</html>