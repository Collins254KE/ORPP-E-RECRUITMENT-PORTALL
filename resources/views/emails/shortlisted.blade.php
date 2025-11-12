<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Shortlisted Notification</title>
</head>
<body>
    <p>Dear {{ $user->name }},</p>

    <p>We are pleased to inform you that you have been <strong>shortlisted</strong> for the position of 
       <strong>{{ $job->title }}</strong>.</p>

    <p>We will reach out with further instructions soon.</p>

    <p>Best regards,<br>
    Office of the Registrar of Political Parties (ORPP)</p>
</body>
</html>
