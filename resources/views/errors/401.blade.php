<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>401 - Unauthorized</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --text-color: #ffffff;
            --accent-red: #ff3b3b;
            --dark-red: #8a0000;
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
            /* Very dark red/black background */
            background-color: #1a0505;
            color: var(--text-color);
            position: relative;
        }

        /* Background - Intense Red Mesh */
        body::before, body::after {
            content: '';
            position: absolute;
            width: 70vw;
            height: 70vw;
            border-radius: 50%;
            filter: blur(100px);
            z-index: -1;
            opacity: 0.5;
            animation: move 12s infinite alternate;
        }

        body::before {
            /* Bright Neon Red */
            background: radial-gradient(circle, var(--accent-red), transparent);
            top: -20%;
            left: -20%;
        }

        body::after {
            /* Deep Blood Red */
            background: radial-gradient(circle, var(--dark-red), transparent);
            bottom: -20%;
            right: -20%;
            animation-delay: -5s;
        }

        @keyframes move {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(50px, 20px) scale(1.1); }
        }

        /* Glass Card - Red Tinted */
        .container {
            background: rgba(40, 0, 0, 0.4); /* Slight red tint in glass */
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 59, 59, 0.2); /* Red border */
            border-radius: 24px;
            padding: 60px 40px;
            max-width: 500px;
            width: 90%;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);
            animation: popup 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes popup {
            from { opacity: 0; transform: scale(0.9) translateY(20px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        /* ID Badge Animation */
        .badge-container {
            position: relative;
            width: 80px;
            height: 120px;
            margin: 0 auto 30px;
            transform-origin: top center;
            animation: swing 3s ease-in-out infinite;
        }

        .lanyard {
            width: 4px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            margin: 0 auto;
            position: absolute;
            top: -50px;
            left: 50%;
            transform: translateX(-50%);
        }

        .badge {
            width: 80px;
            height: 110px;
            background: #e0e0e0;
            border-radius: 8px;
            position: relative;
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 15px;
            /* Red Top Bar */
            border-top: 6px solid var(--accent-red);
        }

        .avatar {
            width: 35px;
            height: 35px;
            background: #a0aec0;
            border-radius: 50%;
            margin-bottom: 10px;
            position: relative;
            border: 2px solid white;
        }

        .avatar::after {
            content: '!'; /* Changed to ! for alert */
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #fff;
            font-weight: 900;
            font-size: 20px;
        }

        .line {
            height: 6px;
            background: #cbd5e0;
            margin-bottom: 6px;
            border-radius: 3px;
        }
        .line.short { width: 30px; }
        .line.long { width: 50px; }

        /* Intense Blinking Red Light */
        .status-light {
            width: 14px;
            height: 14px;
            background: var(--accent-red);
            border-radius: 50%;
            margin-top: 12px;
            /* Stronger Glow */
            box-shadow: 0 0 15px var(--accent-red);
            animation: blink 0.8s infinite; /* Faster Blink */
        }

        @keyframes swing {
            0%, 100% { transform: rotate(-5deg); }
            50% { transform: rotate(5deg); }
        }

        @keyframes blink {
            0%, 100% { opacity: 1; transform: scale(1.2); }
            50% { opacity: 0.3; transform: scale(1); }
        }

        /* Typography */
        h1 {
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 10px;
            /* White to Red Gradient */
            background: linear-gradient(to bottom, #fff, var(--accent-red));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
            text-transform: uppercase;
            text-shadow: 0 5px 20px rgba(255, 59, 59, 0.3);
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
        }

        .btn-primary {
            background: var(--accent-red);
            color: white;
            box-shadow: 0 10px 20px rgba(255, 59, 59, 0.3);
            border: 1px solid var(--accent-red);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            background: #ff1f1f;
            box-shadow: 0 15px 30px rgba(255, 59, 59, 0.5);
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
            top: 25px;
            right: 25px;
            font-size: 14px;
            font-weight: 900;
            color: var(--accent-red); /* Red code */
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
    <div class="error-code">ERR-401</div>

    <div class="badge-container">
        <div class="lanyard"></div>
        <div class="badge">
            <div class="avatar"></div>
            <div class="line short"></div>
            <div class="line long"></div>
            <div class="status-light"></div>
        </div>
    </div>

    <h1>Unauthorized</h1>
    <div class="subtitle">Identification Failed</div>

    <p>
        You do not have the necessary clearance to view this page. <br>
        Please log in with a valid account to continue.
    </p>

   {{-- <div class="btn-group">
        <a href="{{ route('login') }}" class="btn btn-primary">Log In</a>
        <a href="{{ url('/') }}" class="btn btn-ghost">Home</a>
    </div>--}}
</div>

</body>
</html>
