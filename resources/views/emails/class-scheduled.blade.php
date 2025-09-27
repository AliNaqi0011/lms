<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Live Class Scheduled</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; background: #f8fafc; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); }
        .header { background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 30px; text-align: center; }
        .content { padding: 30px; }
        .class-info { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 20px; margin: 20px 0; }
        .zoom-button { display: inline-block; background: #2563eb; color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; font-weight: bold; margin: 20px 0; }
        .footer { background: #f9fafb; padding: 20px; text-align: center; color: #6b7280; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎓 Live Class Scheduled</h1>
            <p>Islamic LMS</p>
        </div>
        
        <div class="content">
            <p><strong>Assalamu Alaikum {{ $student->name }},</strong></p>
            
            <p>Your teacher has scheduled a live class for you!</p>
            
            <div class="class-info">
                <h3 style="color: #065f46; margin-top: 0;">Class Details</h3>
                <p><strong>Title:</strong> {{ $liveClass->title }}</p>
                <p><strong>Course:</strong> {{ $liveClass->course_name }}</p>
                <p><strong>Teacher:</strong> {{ $liveClass->teacher->name }}</p>
                <p><strong>Date & Time:</strong> {{ $liveClass->scheduled_at->format('l, F j, Y \a\t g:i A') }}</p>
                <p><strong>Duration:</strong> {{ $liveClass->duration_minutes }} minutes</p>
                @if($liveClass->description)
                <p><strong>Description:</strong> {{ $liveClass->description }}</p>
                @endif
            </div>
            
            <div style="text-align: center;">
                <a href="{{ $liveClass->zoom_join_url }}" class="zoom-button">
                    🎥 Join Zoom Class
                </a>
            </div>
            
            @if($liveClass->zoom_password)
            <p><strong>Meeting Password:</strong> <code>{{ $liveClass->zoom_password }}</code></p>
            @endif
            
            <div style="background: #fef3c7; border: 1px solid #f59e0b; border-radius: 8px; padding: 15px; margin: 20px 0;">
                <strong>📅 Add to Calendar:</strong><br>
                Don't forget to add this class to your calendar so you don't miss it!
            </div>
            
            <p>We look forward to seeing you in class. May Allah bless your learning journey!</p>
        </div>
        
        <div class="footer">
            <p><strong>Islamic LMS</strong> - Spreading Islamic Knowledge</p>
            <p>Barakallahu feeki</p>
        </div>
    </div>
</body>
</html>