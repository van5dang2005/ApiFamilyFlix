<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Support - {{ config('app.name', 'ApiTapRace') }}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; margin: 20px; }
        h1, h2 { color: #333; }
        p { margin-bottom: 15px; }
        .contact { background-color: #f4f4f4; padding: 15px; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Support</h1>
    <p>Welcome to the ApiTapRace support page. We're here to help you with any issues or questions you may have about our app.</p>
    
    <h2>Frequently Asked Questions (FAQs)</h2>
    <h3>How do I create an account?</h3>
    <p>To create an account, open the app and follow the registration prompts. You'll need to provide a username and email address.</p>
    
    <h3>How do I reset my password?</h3>
    <p>If you've forgotten your password, use the "Forgot Password" link on the login screen. We'll send reset instructions to your email.</p>
    
    <h3>I'm having trouble connecting to the game servers.</h3>
    <p>Check your internet connection and try restarting the app. If the issue persists, ensure your device has the latest software updates.</p>
    
    <h3>How do I report a bug?</h3>
    <p>Use the in-app bug report feature or contact us directly using the information below.</p>
    
    <h2>Contact Us</h2>
    <div class="contact">
        <p><strong>Email:</strong> support@apitaprace.com</p>
        <p><strong>Response Time:</strong> We aim to respond to all inquiries within 24-48 hours.</p>
        <p><strong>Before Contacting:</strong> Please check the FAQs above and ensure you're using the latest version of the app.</p>
    </div>
    
    <h2>App Information</h2>
    <p><strong>Version:</strong> [Current App Version]</p>
    <p><strong>Platforms:</strong> iOS and Android</p>
    <p><strong>Last Updated:</strong> [Last Update Date]</p>
    
    <p>If you need further assistance, don't hesitate to reach out. Thank you for playing ApiTapRace!</p>
</body>
</html>
