<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome to Islamic LMS</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8fafc;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px;
        }
        .credentials-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .credential-item {
            margin: 10px 0;
            padding: 10px;
            background: white;
            border-radius: 6px;
            border-left: 4px solid #10b981;
        }
        .credential-label {
            font-weight: bold;
            color: #065f46;
            font-size: 14px;
        }
        .credential-value {
            font-family: 'Courier New', monospace;
            font-size: 16px;
            color: #1f2937;
            margin-top: 5px;
        }
        .button {
            display: inline-block;
            background: #10b981;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin: 20px 0;
        }
        .footer {
            background: #f9fafb;
            padding: 20px;
            text-align: center;
            color: #6b7280;
            font-size: 14px;
        }
        .islamic-greeting {
            background: #eff6ff;
            border-left: 4px solid #3b82f6;
            padding: 15px;
            margin: 20px 0;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🕌 Islamic LMS</h1>
            <p>Welcome to Your Islamic Learning Journey</p>
        </div>
        
        <div class="content">
            <div class="islamic-greeting">
                <strong>Assalamu Alaikum wa Rahmatullahi wa Barakatuh</strong><br>
                Peace and blessings of Allah be upon you
            </div>
            
            <h2>Welcome, {{ $student->name }}!</h2>
            
            <p>Congratulations! Your enrollment in <strong>{{ $courseName }}</strong> has been approved. We're excited to have you join our Islamic learning community.</p>
            
            <div class="credentials-box">
                <h3 style="color: #065f46; margin-top: 0;">Your Login Credentials</h3>
                
                <div class="credential-item">
                    <div class="credential-label">Email Address:</div>
                    <div class="credential-value">{{ $student->email }}</div>
                </div>
                
                <div class="credential-item">
                    <div class="credential-label">Password:</div>
                    <div class="credential-value">{{ $password }}</div>
                </div>
            </div>
            
            <p><strong>Important:</strong> Please change your password after your first login for security purposes.</p>
            
            <div style="text-align: center;">
                <a href="{{ url('/login') }}" class="button">Login to Your Dashboard</a>
            </div>
            
            <h3>What's Next?</h3>
            <ul>
                <li>✅ A qualified teacher has been assigned to guide you</li>
                <li>📚 Access your course materials in the student dashboard</li>
                <li>📖 Begin your Islamic studies journey</li>
                <li>🤝 Connect with your teacher for personalized guidance</li>
            </ul>
            
            <div style="background: #fef3c7; border: 1px solid #f59e0b; border-radius: 8px; padding: 15px; margin: 20px 0;">
                <strong>Need Help?</strong><br>
                If you have any questions or need assistance, please don't hesitate to contact our support team.
            </div>
        </div>
        
        <div class="footer">
            <p><strong>Islamic LMS</strong> - Spreading Islamic Knowledge</p>
            <p>May Allah bless your learning journey</p>
            <p style="font-size: 12px; color: #9ca3af;">
                This email was sent because you enrolled in a course on our platform.
            </p>
        </div>
    </div>
</body>
</html>