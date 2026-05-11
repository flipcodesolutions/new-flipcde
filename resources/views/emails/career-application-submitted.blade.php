<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New career application</title>
</head>
<body style="font-family: sans-serif; line-height: 1.5; color: #333;">
    <p>You received a new career application from the website.</p>
    <table cellpadding="8" cellspacing="0" style="border-collapse: collapse;">
        <tr><td><strong>Full name</strong></td><td>{{ $careerApplication->full_name }}</td></tr>
        <tr><td><strong>Email</strong></td><td><a href="mailto:{{ $careerApplication->email }}">{{ $careerApplication->email }}</a></td></tr>
        <tr><td><strong>Phone</strong></td><td>{{ $careerApplication->phone }}</td></tr>
        <tr><td><strong>City</strong></td><td>{{ $careerApplication->city }}</td></tr>
        <tr><td><strong>Position</strong></td><td>{{ $careerApplication->position }}</td></tr>
    </table>
    <p>The candidate’s CV is attached to this email.</p>
</body>
</html>
