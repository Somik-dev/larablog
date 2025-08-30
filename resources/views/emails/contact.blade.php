<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Contact Form Submission</title>
    <style>
        body {
            font-family: 'Segoe UI', Roboto, Arial, sans-serif;
            background-color: #f1f3f5;
            padding: 40px 15px;
            color: #212529;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: linear-gradient(to bottom right, #ffffff, #f8f9fa);
            border-radius: 12px;
            padding: 40px 30px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            border: 1px solid #e0e0e0;
        }

        h2 {
            text-align: center;
            color: #0d6efd;
            font-size: 24px;
            margin-bottom: 30px;
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 10px;
        }

        .info-group {
            margin-bottom: 20px;
        }

        .label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 5px;
            display: block;
            font-size: 15px;
        }

        .value {
            background-color: #f8f9fa;
            border-radius: 6px;
            padding: 10px 14px;
            font-size: 16px;
            color: #343a40;
            border: 1px solid #dee2e6;
            white-space: pre-line;
        }

        .footer {
            text-align: center;
            font-size: 13px;
            color: #868e96;
            margin-top: 40px;
            border-top: 1px solid #dee2e6;
            padding-top: 20px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>📩 New Contact Form Submission</h2>

        <div class="info-group">
            <span class="label">Name:</span>
            <div class="value">{{ $data['name'] }}</div>
        </div>

        <div class="info-group">
            <span class="label">Email:</span>
            <div class="value">{{ $data['email'] }}</div>
        </div>

        <div class="info-group">
            <span class="label">Message:</span>
            <div class="value">{{ $data['message'] }}</div>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} Your Company — All rights reserved.
        </div>
    </div>

</body>
</html>


