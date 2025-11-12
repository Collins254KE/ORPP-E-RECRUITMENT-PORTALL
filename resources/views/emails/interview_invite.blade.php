<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Interview Invitation</title>
</head>
<body>
    <p>Dear {{ $user->name }},</p>

    <p>We are pleased to inform you that you have been selected for an <strong>interview</strong> for the position of <strong>{{ $job->title }}</strong> at {{ $job->company_name ?? 'our organization' }}.</p>

    <p>Please find the interview details below:</p>
    <ul>
        <li><strong>Date:</strong> {{ $interviewDate ?? 'To be scheduled' }}</li>
        <li><strong>Time:</strong> {{ $interviewTime ?? 'To be scheduled' }}</li>
        <li><strong>Location:</strong> {{ $job->location ?? 'To be communicated' }}</li>
    </ul>

    <p>Kindly confirm your availability by replying to this email.</p>

    <p>We look forward to meeting you.</p>

    <p>Best regards,<br>
    {{ config('app.name') }} ORPP Recruitment Team</p>
</body>
</html>
