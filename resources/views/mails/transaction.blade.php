
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #4CAF50;
        }
        .transaction-details {
            margin-top: 20px;
        }
        .transaction-details th, .transaction-details td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        .transaction-details th {
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Transaction Confirmation</h1>
        <p>Dear {{ $transaction->user->name }},</p>
        <p>We are pleased to inform you that your transaction has been successfully processed.</p>

        <div class="transaction-details">
        <ul>
        <li>Transaction ID: {{ $transaction->id }}</li>
        <li>Amount: ${{ $transaction->amount }}</li>
        <li>Description: {{ $transaction->description }}</li>
        <li>Date: {{ $transaction->created_at->format('F j, Y, g:i a') }}</li>
    </ul>
        </div>

        <p>Thank you for using our service!</p>
    </div>
</body>
</html>