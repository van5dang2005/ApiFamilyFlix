<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Family Flix</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            body { font-family: 'Instrument Sans', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; margin: 0; padding: 0; min-height: 100vh; display: flex; flex-direction: column; }
            .container { max-width: 1200px; margin: 0 auto; padding: 20px; text-align: center; flex: 1; }
            h1 { font-size: 3rem; margin-bottom: 20px; text-shadow: 2px 2px 4px rgba(0,0,0,0.5); }
            .subtitle { font-size: 1.5rem; margin-bottom: 40px; opacity: 0.9; }
            .description { font-size: 1.2rem; margin-bottom: 40px; max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.6; }
            .download-buttons { display: flex; justify-content: center; gap: 20px; margin-bottom: 40px; flex-wrap: wrap; }
            .btn { display: inline-block; padding: 15px 30px; background: #ff6b6b; color: white; text-decoration: none; border-radius: 50px; font-weight: 600; transition: background 0.3s; box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
            .btn:hover { background: #ff5252; }
            .links { margin-bottom: 40px; }
            .links a { color: white; text-decoration: underline; margin: 0 15px; }
            footer { text-align: center; padding: 20px; background: rgba(0,0,0,0.2); margin-top: auto; }
            @media (max-width: 768px) { h1 { font-size: 2rem; } .subtitle { font-size: 1.2rem; } .description { font-size: 1rem; } .download-buttons { flex-direction: column; align-items: center; } }
        </style>
    @endif
</head>
<body>
    <div class="container">
        <h1>Family Flix</h1>
        <p class="subtitle">Watch Together, Anytime, Anywhere</p>
        <p class="description">
            Compete in thrilling tapping races against players worldwide. Tap as fast as you can to outrun your opponents and claim victory! 
            Features multiplayer modes, leaderboards, and endless fun. Available now on iOS and Android.
        </p>
        
        <div class="download-buttons">
            <a href="#" class="btn">Download for iOS</a>
            <a href="#" class="btn">Download for Android</a>
        </div>
        
        <div class="links">
            <a href="{{ route('privacy') }}">Privacy Policy</a>
            <a href="{{ route('support') }}">Support</a>
        </div>
    </div>
    
    <footer>
        <p>Copyright © 2026 TapRace. All rights reserved.</p>
    </footer>
</body>
</html>
