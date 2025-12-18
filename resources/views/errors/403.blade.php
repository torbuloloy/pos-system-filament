<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Restricted Access</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #ff2e63;
            --secondary-color: #08d9d6;
            --text-color: #ffffff;
            --bg-color: #252a34;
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

        /* Animated Mesh Background */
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
            background: linear-gradient(to right, #764ba2, #667eea);
            top: -10%;
            left: -10%;
        }

        body::after {
            background: linear-gradient(to right, #ff2e63, #ff9f43);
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

        /* CSS Animated Lock Icon */
        .lock-container {
            position: relative;
            width: 80px;
            height: 100px;
            margin: 0 auto 40px;
        }

        .lock-body {
            width: 80px;
            height: 60px;
            background: linear-gradient(135deg, #fff, #e0e0e0);
            border-radius: 12px;
            position: absolute;
            bottom: 0;
            left: 0;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            z-index: 2;
        }

        .lock-shackle {
            width: 40px;
            height: 50px;
            border: 8px solid rgba(255,255,255,0.8);
            border-radius: 20px 20px 0 0;
            position: absolute;
            top: 0;
            left: 20px;
            border-bottom: none;
            transition: transform 0.3s ease;
            transform-origin: right bottom;
            animation: shake 3s infinite;
        }

        .keyhole {
            width: 12px;
            height: 20px;
            background: #2d3748;
            border-radius: 10px;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        @keyframes shake {
            0%, 90% { transform: rotate(0); }
            92% { transform: rotate(-10deg); }
            94% { transform: rotate(10deg); }
            96% { transform: rotate(-5deg); }
            98% { transform: rotate(5deg); }
            100% { transform: rotate(0); }
        }

        /* Typography */
        h1 {
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 10px;
            background: linear-gradient(to right, #ffffff, #dc2626);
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
    <div class="error-code">ERR-403</div>

    <div class="lock-container">
        <div class="lock-shackle"></div>
        <div class="lock-body">
            <div class="keyhole"></div>
        </div>
    </div>

    <h1>Access Denied</h1>
    <div class="subtitle">Wait, you're not supposed to be here.</div>

    <p>
        The page you are trying to access is restricted. <br>
        Please check your credentials or contact the site administrator if you believe this is a mistake.
    </p>

    <div class="btn-group">
        <a href="javascript:history.back()" class="btn btn-ghost">Go Back</a>
        <a href="{{ url('/') }}" class="btn btn-primary">Return Home</a>
    </div>
</div>

</body>
</html>
