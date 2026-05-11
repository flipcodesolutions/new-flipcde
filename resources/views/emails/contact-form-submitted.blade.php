<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New contact message</title>
</head>
<body style="font-family: sans-serif; line-height: 1.5; color: #333;">
    <p>You received a new message from the website contact form.</p>
    <table cellpadding="8" cellspacing="0" style="border-collapse: collapse;">
        <tr><td><strong>Name</strong></td><td>{{ $contact->firstName }} {{ $contact->lastName }}</td></tr>
        <tr><td><strong>Email</strong></td><td><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></td></tr>
        <tr><td><strong>Phone</strong></td><td>{{ $contact->phone }}</td></tr>
        <tr><td><strong>Subject</strong></td><td>{{ $contact->subject }}</td></tr>
    </table>
    <p><strong>Message</strong></p>
    <p style="white-space: pre-wrap;">{{ $contact->message }}</p>
</body>
</html>
