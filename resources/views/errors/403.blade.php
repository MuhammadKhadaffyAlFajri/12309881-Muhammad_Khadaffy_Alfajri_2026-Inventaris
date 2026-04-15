<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied - 403 Forbidden</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
        }

        .error-container {
            max-width: 600px;
            padding: 20px;
        }

        .error-image {
            width: 100%;
            max-width: 450px; /* Adjusted based on the provided image proportion */
            margin-bottom: 25px;
            pointer-events: none;
            user-select: none;
        }

        .error-message {
            color: #1f2937;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 25px;
        }

        .btn-back {
            display: inline-block;
            background-color: #0d6efd; /* Exact blue from the image */
            color: #ffffff;
            text-decoration: none;
            padding: 10px 32px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background-color: #0b5ed7;
            color: #ffffff;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

    <div class="error-container">
        <!-- Error Illustration: Ensure you save the image you provided here -->
        <img src="{{ asset('assets/images/403-illustration.png') }}" 
             alt="Access Denied" 
             class="error-image" 
             onerror="this.onerror=null; this.src='https://illustrations.popsy.co/amber/surreal-hourglass.svg';">

        <!-- Error Message -->
        <div class="error-message">You can't access this page.</div>

        <!-- Back Button -->
        <a href="{{ url()->previous() }}" class="btn-back">Back</a>
    </div>

</body>
</html>
