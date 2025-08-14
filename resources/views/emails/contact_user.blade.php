<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Thank you for contacting us</title>
</head>
<body>
    <h3>Dear <small>{{ $contact->name }},</small></h3>
    <p>Thank you for contacting us. We have received your message and will get back to you soon.</p>

    <h3>Your Message Details:</h3>
    <p><strong>Subject:</strong> {{ $contact->subject }}</p>
    <p><strong>Message:</strong> {{ $contact->message }}</p>

    <p>Best regards,<br>Nahid</p>
</body>
</html>
