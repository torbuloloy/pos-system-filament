<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Server Error</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --text-color: #ffffff;
            --neon-pink: #ff00cc;
            --deep-purple: #333399;
            --error-red: #ff3333;
            --success-green: #00ff99;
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
            /* Deep Space Background */
            background-color: #12001f;
            color: var(--text-color);
            position: relative;
        }

        /* Background - Glitchy Neon Meshes */
        body::before, body::after {
            content: '';
            position: absolute;
            width: 70vw;
            height: 70vw;
            border-radius: 50%;
            filter: blur(80px);
            z-index: -1;
            opacity: 0.5;
            animation: move 10s infinite alternate;
        }

        body::before {
            background: linear-gradient(to right, var(--neon-pink), #800080);
            top: -20%;
            left: -20%;
        }

        body::after {
            background: linear-gradient(to right, var(--deep-purple), #0000ff);
            bottom: -20%;
            right: -20%;
            animation-delay: -5s;
        }

        @keyframes move {
            0% { transform: translate(0, 0) skew(0deg); }
            100% { transform: translate(50px, 20px) skew(5deg); }
        }

        /* Glass Card */
        .container {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 0, 204, 0.2); /* Pink border */
            border-radius: 24px;
            padding: 60px 40px;
            max-width: 500px;
            width: 90%;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6);
            position: relative;
            overflow: hidden;
            animation: popup 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        /* Subtle "Scanline" overlay for tech feel */
        .container::after {
            content: " ";
            display: block;
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            right: 0;
            background: linear-gradient(rgba(18, 16, 16, 0) 50%, rgba(0, 0, 0, 0.1) 50%);
            background-size: 100% 4px;
            z-index: 1;
            pointer-events: none;
        }

        @keyframes popup {
            from { opacity: 0; transform: scale(0.9) translateY(20px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        /* CSS Server Graphic */
        .server-rack {
            position: relative;
            width: 100px;
            height: 100px;
            margin: 0 auto 40px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            z-index: 2;
        }

        .server-unit {
            width: 100%;
            height: 25px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 4px;
            display: flex;
            align-items: center;
            padding: 0 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .lights {
            display: flex;
            gap: 4px;
        }

        .light {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--success-green);
            box-shadow: 0 0 5px var(--success-green);
        }

        /* The Broken Unit */
        .server-unit.error {
            border-color: var(--error-red);
            background: rgba(255, 51, 51, 0.1);
            animation: glitchShake 0.4s infinite;
        }

        .server-unit.error .light {
            background: var(--error-red);
            box-shadow: 0 0 8px var(--error-red);
            animation: blinkFast 0.2s infinite;
        }

        /* Sparks */
        .spark {
            position: absolute;
            width: 4px;
            height: 4px;
            background: #fff;
            border-radius: 50%;
            top: 40%;
            right: 10%;
            opacity: 0;
        }

        .s1 { animation: flySpark 2s infinite; }
        .s2 { animation: flySpark 3s infinite 0.5s; top: 45%; right: 15%; }

        @keyframes glitchShake {
            0% { transform: translate(0, 0); }
            20% { transform: translate(-2px, 2px); }
            40% { transform: translate(-2px, -2px); }
            60% { transform: translate(2px, 2px); }
            80% { transform: translate(2px, -2px); }
            100% { transform: translate(0, 0); }
        }

        @keyframes blinkFast {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        @keyframes flySpark {
            0% { opacity: 1; transform: translate(0,0); }
            100% { opacity: 0; transform: translate(20px, -30px); }
        }

        /* Typography */
        h1 {
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 10px;
            background: linear-gradient(to right, #fff, var(--neon-pink));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
            text-shadow: 0 0 20px rgba(255, 0, 204, 0.4);
            position: relative;
            z-index: 2;
        }

        .subtitle {
            font-size: 1.25rem;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
            margin-bottom: 20px;
            position: relative;
            z-index: 2;
        }

        p {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.6);
            line-height: 1.6;
            margin-bottom: 40px;
            position: relative;
            z-index: 2;
        }

        /* Buttons */
        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            position: relative;
            z-index: 2;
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
            background: linear-gradient(135deg, var(--neon-pink), var(--deep-purple));
            color: #fff;
            box-shadow: 0 10px 25px rgba(255, 0, 204, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(255, 0, 204, 0.5);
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
            color: var(--neon-pink);
            letter-spacing: 2px;
            opacity: 0.8;
            z-index: 2;
        }

        @media (max-width: 480px) {
            h1 { font-size: 2.2rem; }
            .container { padding: 40px 20px; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="error-code">ERR-500</div>

    <div class="server-rack">
        <div class="server-unit">
            <div class="lights">
                <div class="light"></div>
                <div class="light"></div>
            </div>
        </div>
        <div class="server-unit error">
            <div class="lights">
                <div class="light"></div>
                <div class="light"></div>
            </div>
            <div class="spark s1"></div>
            <div class="spark s2"></div>
        </div>
        <div class="server-unit">
            <div class="lights">
                <div class="light"></div>
                <div class="light"></div>
                <div class="light"></div>
            </div>
        </div>
    </div>

    <h1>Server Error</h1>
    <div class="subtitle">It's not you, it's us.</div>

    <p>
        An unexpected error occurred on our servers. <br>
        Contact the developer if the problem persists.
    </p>

    <div class="btn-group">
        <button onclick="window.location.href='/'" class="btn btn-primary">
            Try Again
        </button>
        <a href="{{ url('/') }}" class="btn btn-ghost">Home</a>
    </div>
</div>

</body>
</html>
