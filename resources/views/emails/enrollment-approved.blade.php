<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Enrollment Approved</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #4F46E5; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 8px 8px; }
        .credentials { background: #e0f2fe; padding: 15px; border-radius: 5px; margin: 20px 0; }
        .button { display: inline-block; background: #4F46E5; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
        .footer { text-align: center; margin-top: 30px; color: #666; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎉 Enrollment Approved!</h1>
        </div>
        
        <div class="content">
            <p>Assalamu Alaikum {{ $studentName }},</p>
            
            <p>Congratulations! Your enrollment for <strong>{{ $courseName }}</strong> has been approved by our admin team.</p>
            
            <div class="credentials">
                <h3>📚 Course Details:</h3>
                <ul>
                    <li><strong>Course:</strong> {{ $courseName }}</li>
                    <li><strong>Teacher:</strong> {{ $teacherName }}</li>
                    <li><strong>Enrollment Date:</strong> {{ $enrollmentDate }}</li>
                </ul>
                
                @if($credentials)
                <h3>🔐 Your Login Credentials:</h3>
                <ul>
                    <li><strong>Email:</strong> {{ $credentials['email'] ?? 'Your registered email' }}</li>
                    <li><strong>Password:</strong> {{ $credentials['password'] ?? 'Your chosen password' }}</li>
                </ul>
                @endif
            </div>
            
            <p>You can now access your course materials and start your Islamic learning journey.</p>
            
            <a href="{{ url('/student/dashboard') }}" class="button">Access Your Dashboard</a>
            
            <p>If you have any questions, please don't hesitate to contact our support team.</p>
            
            <p>Barakallahu feeki,<br>
            <strong>Islamic LMS Team</strong></p>
        </div>
        
        <div class="footer">
            <p>© {{ date('Y') }} Islamic LMS. All rights reserved.</p>
        </div>
    </div>
</body>
</html>