<!DOCTYPE html>
<html>
<head>
    <title>Contact Form Message</title>
</head>
<body>
    <h2>New Contact Form Message</h2>
    
    <p><strong>Name:</strong> {{ $contactData['name'] }}</p>
    <p><strong>Email:</strong> {{ $contactData['email'] }}</p>
    @if(isset($contactData['subject']) && $contactData['subject'])
    <p><strong>Subject:</strong> {{ $contactData['subject'] }}</p>
    @endif
    <p><strong>Message:</strong></p>
    <p>{{ $contactData['message'] }}</p>
    
    <hr>
    <p>Sent from Cycle of Giving contact form</p>
</body>
</html>