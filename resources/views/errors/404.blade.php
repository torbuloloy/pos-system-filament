<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --text-color: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background-color: #0f0c29;
            color: var(--text-color);
            position: relative;
        }

        /* Background - Changed colors slightly to be 'cooler' (Blue/Purple) for 404 */
        body::before, body::after {
            content: '';
            position: absolute;
            width: 60vw;
            height: 60vw;
            border-radius: 50%;
            filter: blur(80px);
            z-index: -1;
            opacity: 0.6;
            animation: move 15s infinite alternate;
        }

        body::before {
            background: linear-gradient(to right, #4facfe, #00f2fe);
            top: -10%;
            left: -10%;
        }

        body::after {
            background: linear-gradient(to right, #8E2DE2, #4A00E0);
            bottom: -10%;
            right: -10%;
            animation-delay: -5s;
        }

        @keyframes move {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(100px, 50px) rotate(20deg); }
        }

        /* Glass Card */
        .container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 60px 40px;
            max-width: 500px;
            width: 90%;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: popup 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes popup {
            from { opacity: 0; transform: scale(0.9) translateY(20px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        /* CSS Animated Ghost */
        .ghost-container {
            position: relative;
            width: 80px;
            height: 100px;
            margin: 0 auto 30px;
        }

        .ghost {
            width: 80px;
            height: 80px;
            background: linear-gradient(to bottom, #ffffff, #f0f0f0);
            border-radius: 40px 40px 0 0;
            position: relative;
            z-index: 2;
            animation: float 3s ease-in-out infinite;
            box-shadow: inset -5px -5px 15px rgba(0,0,0,0.1);
        }

        /* The little wavy bottom of the ghost */
        .ghost::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 20px;
            background: inherit;
            -webkit-mask-image: radial-gradient(circle at 10px 0, transparent 0, transparent 10px, black 11px);
            -webkit-mask-size: 20px 20px;
            -webkit-mask-repeat: repeat-x;
            transform: rotate(180deg);
        }

        .face {
            position: absolute;
            top: 40%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 50px;
            height: 20px;
            display: flex;
            justify-content: space-between;
        }

        .eye {
            width: 12px;
            height: 12px;
            background: #252a34;
            border-radius: 50%;
        }

        .mouth {
            width: 10px;
            height: 10px;
            border: 3px solid #252a34;
            border-top: none;
            border-left: none;
            border-right: none;
            border-radius: 50%;
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
        }

        .shadow {
            width: 60px;
            height: 15px;
            background: rgba(0,0,0,0.3);
            border-radius: 50%;
            margin: -15px auto 0;
            filter: blur(5px);
            animation: shadowScale 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        @keyframes shadowScale {
            0%, 100% { transform: scale(1); opacity: 0.3; }
            50% { transform: scale(0.8); opacity: 0.1; }
        }

        /* Typography */
        h1 {
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 10px;
            background: linear-gradient(to right, #fff, #a5b4fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
        }

        .subtitle {
            font-size: 1.25rem;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
            margin-bottom: 20px;
        }

        p {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.6);
            line-height: 1.6;
            margin-bottom: 40px;
        }

        /* Buttons */
        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            text-decoration: none;
            padding: 12px 28px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: white;
            color: #252a34;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.4);
        }

        .btn-ghost {
            background: transparent;
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .btn-ghost:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.6);
        }

        .error-code {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 12px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.2);
            letter-spacing: 2px;
        }

        @media (max-width: 480px) {
            h1 { font-size: 2.2rem; }
            .container { padding: 40px 20px; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="error-code">ERR-404</div>

    <div class="ghost-container">
        <div class="ghost">
            <div class="face">
                <div class="eye"></div>
                <div class="eye"></div>
                <div class="mouth"></div>
            </div>
        </div>
        <div class="shadow"></div>
    </div>

    <h1>Page Not Found</h1>
    <div class="subtitle">Oops! It looks like you're lost.</div>

    <p>
        The page you are looking for is not available or has been moved. <br>
        Don't worry, even the best explorers get lost sometimes.
    </p>

    <div class="btn-group">
        <a href="javascript:history.back()" class="btn btn-ghost">Go Back</a>
        <a href="{{ url('/') }}" class="btn btn-primary">Return Home</a>
    </div>
</div>

</body>
</html>
