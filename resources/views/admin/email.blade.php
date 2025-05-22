<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Overdue Book Reminder</title>
</head>
<body>
    <p>Hello {{ $mail_data['user'] }},</p>

    <p>This is a reminder that the book <strong>{{ $mail_data['book'] }}</strong> is overdue.</p>

    <p>Please return it as soon as possible.</p>

    <p>Thank you!</p>
</body>
</html>
