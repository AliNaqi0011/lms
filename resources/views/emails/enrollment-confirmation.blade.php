<!DOCTYPE html>
<html>
<head>
    <title>Enrollment Confirmation</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #2c5aa0;">Course Enrollment Confirmation</h2>
        
        <p>Dear {{ $studentName }},</p>
        
        <p>Congratulations! You have successfully enrolled in:</p>
        
        <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <h3 style="margin: 0; color: #2c5aa0;">{{ $courseName }}</h3>
            <p style="margin: 5px 0;"><strong>Instructor:</strong> {{ $instructorName }}</p>
            <p style="margin: 5px 0;"><strong>Enrollment Date:</strong> {{ $enrollmentDate }}</p>
        </div>
        
        <p>You can now access your course materials and begin your learning journey.</p>
        
        <p>Best regards,<br>Islamic LMS Team</p>
    </div>
</body>
</html>