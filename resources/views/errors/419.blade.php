<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>419 - Page Expired</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --text-color: #ffffff;
            --accent-color: #00f2fe; /* Cyan */
            --secondary-accent: #4facfe; /* Blue */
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
            /* Deep Indigo Background */
            background-color: #0f172a;
            color: var(--text-color);
            position: relative;
        }

        /* Background - Cool Cyan/Purple Meshes */
        body::before, body::after {
            content: '';
            position: absolute;
            width: 60vw;
            height: 60vw;
            border-radius: 50%;
            filter: blur(80px);
            z-index: -1;
            opacity: 0.5;
            animation: move 15s infinite alternate;
        }

        body::before {
            /* Cyan/Teal */
            background: linear-gradient(to right, #43cea2, #185a9d);
            top: -10%;
            left: -10%;
        }

        body::after {
            /* Indigo/Purple */
            background: linear-gradient(to right, #4facfe, #00f2fe);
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
            border: 1px solid rgba(0, 242, 254, 0.2); /* Cyan border */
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

        /* CSS Hourglass Graphic */
        .hourglass-container {
            width: 60px;
            height: 80px;
            margin: 0 auto 40px;
            position: relative;
            animation: rotateHourglass 4s ease-in-out infinite;
        }

        .hourglass-glass {
            width: 60px;
            height: 80px;
            background: rgba(255,255,255,0.1);
            border: 4px solid rgba(255,255,255,0.8);
            border-radius: 5px;
            /* Clip path to make hourglass shape */
            clip-path: polygon(0 0, 100% 0, 50% 50%, 100% 100%, 0 100%, 50% 50%);
            position: relative;
            overflow: hidden;
            box-shadow: 0 0 15px rgba(0, 242, 254, 0.3);
        }

        /* The Sand */
        .sand {
            position: absolute;
            background: var(--accent-color);
            left: 50%;
            transform: translateX(-50%);
        }

        .sand-top {
            width: 50px;
            height: 40px;
            top: 0;
            animation: sandDrain 4s linear infinite;
        }

        .sand-bottom {
            width: 50px;
            height: 40px;
            bottom: 0;
            height: 0;
            animation: sandFill 4s linear infinite;
        }

        /* A thin stream of falling sand */
        .sand-stream {
            width: 2px;
            height: 40px;
            background: var(--accent-color);
            position: absolute;
            top: 40px; /* Start at middle */
            left: 50%;
            transform: translateX(-50%);
            animation: streamFlow 4s linear infinite;
        }

        @keyframes rotateHourglass {
            0%, 90% { transform: rotate(0deg); }
            100% { transform: rotate(180deg); }
        }

        @keyframes sandDrain {
            0% { height: 40px; top: 0; }
            90% { height: 0; top: 40px; }
            100% { height: 0; top: 40px; }
        }

        @keyframes sandFill {
            0% { height: 0; }
            90% { height: 40px; }
            100% { height: 40px; }
        }

        @keyframes streamFlow {
            0% { height: 0; opacity: 1; }
            10% { height: 40px; opacity: 1; }
            85% { opacity: 1; }
            90% { height: 0; opacity: 0; }
            100% { height: 0; opacity: 0; }
        }

        /* Typography */
        h1 {
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 10px;
            background: linear-gradient(to right, #fff, var(--accent-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
            text-shadow: 0 0 30px rgba(0, 242, 254, 0.3);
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
            padding: 12px 32px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            position: relative;
            cursor: pointer;
            border: none;
            font-family: inherit;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--secondary-accent), var(--accent-color));
            color: #0f172a;
            box-shadow: 0 10px 25px rgba(0, 242, 254, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(0, 242, 254, 0.5);
        }

        .btn-ghost {
            background: transparent;
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-ghost:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .error-code {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 12px;
            font-weight: 700;
            color: var(--accent-color);
            letter-spacing: 2px;
            opacity: 0.8;
        }

        @media (max-width: 480px) {
            h1 { font-size: 2.2rem; }
            .container { padding: 40px 20px; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="error-code">ERR-419</div>

    <div class="hourglass-container">
        <div class="hourglass-glass">
            <div class="sand sand-top"></div>
            <div class="sand-stream"></div>
            <div class="sand sand-bottom"></div>
        </div>
    </div>

    <h1>Page Expired</h1>
    <div class="subtitle">Time has run out.</div>

    <p>
        Your session has expired due to inactivity. <br>
        Please refresh the page to obtain a new session token.
    </p>

    <div class="btn-group">
{{--        <button onclick="window.location.reload()" class="btn btn-primary">Refresh Page</button>--}}
        <a href="{{ url('/') }}" class="btn btn-ghost">Home</a>
    </div>
</div>

</body>
</html>
