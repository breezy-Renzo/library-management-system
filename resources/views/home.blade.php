<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

   @livewireStyles
    
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #f0f4ff, #e8eaf6);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            color: #333;
        }

        .container {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 40px;
            text-align: center;
            max-width: 600px;
            width: 90%;
        }

        h1 {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: #3f51b5;
        }

        p {
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

        .button-group a {
            display: inline-block;
            text-decoration: none;
            background-color: #3f51b5;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            margin: 0 10px;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }

        .button-group a:hover {
            background-color: #303f9f;
        }

        footer {
            margin-top: 30px;
            font-size: 0.9rem;
            color: #666;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>📚 Library Management System</h1>
        <p>Welcome! Explore and gain profound knowledge for your needed faculty.</p>

        <div class="button-group">
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        </div>
    </div>

    <footer>
        &copy; {{ date('Y') }} Library Management System. All rights reserved.
    </footer>

    @livewireScripts
</body>
</html>
