<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment Received</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #10B981; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 8px 8px; }
        .payment-details { background: #e0f7fa; padding: 15px; border-radius: 5px; margin: 20px 0; }
        .footer { text-align: center; margin-top: 30px; color: #666; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>💰 Payment Received!</h1>
        </div>
        
        <div class="content">
            <p>Assalamu Alaikum {{ $studentName }},</p>
            
            <p>Thank you for your payment! We have successfully received your payment for <strong>{{ $courseName }}</strong>.</p>
            
            <div class="payment-details">
                <h3>💳 Payment Details:</h3>
                <ul>
                    <li><strong>Course:</strong> {{ $courseName }}</li>
                    <li><strong>Amount:</strong> ${{ number_format($amount, 2) }}</li>
                    <li><strong>Transaction ID:</strong> {{ $transactionId }}</li>
                    <li><strong>Payment Date:</strong> {{ $paymentDate }}</li>
                </ul>
            </div>
            
            <p><strong>What's Next?</strong></p>
            <ul>
                <li>✅ Your payment has been confirmed</li>
                <li>⏳ Your enrollment is now under admin review</li>
                <li>👨‍🏫 A teacher will be assigned to you</li>
                <li>📧 You'll receive another email once approved</li>
            </ul>
            
            <p>Our admin team will review your enrollment within 24-48 hours and assign you a qualified Islamic teacher.</p>
            
            <p>If you have any questions, please contact our support team.</p>
            
            <p>Barakallahu feeki,<br>
            <strong>Islamic LMS Team</strong></p>
        </div>
        
        <div class="footer">
            <p>© {{ date('Y') }} Islamic LMS. All rights reserved.</p>
        </div>
    </div>
</body>
</html>