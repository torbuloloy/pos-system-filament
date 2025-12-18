<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>429 - Too Many Requests</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --text-color: #ffffff;
            --hot-orange: #ff4b1f;
            --burning-yellow: #ff9068;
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
            /* Dark Volcanic Background */
            background-color: #1f1010;
            color: var(--text-color);
            position: relative;
        }

        /* Background - Magma Blobs */
        body::before, body::after {
            content: '';
            position: absolute;
            width: 70vw;
            height: 70vw;
            border-radius: 50%;
            filter: blur(90px);
            z-index: -1;
            opacity: 0.6;
            animation: move 15s infinite alternate;
        }

        body::before {
            background: linear-gradient(to right, #ff416c, #ff4b1f);
            top: -20%;
            left: -20%;
        }

        body::after {
            background: linear-gradient(to right, #f12711, #f5af19);
            bottom: -20%;
            right: -20%;
            animation-delay: -5s;
        }

        @keyframes move {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(50px, 50px) scale(1.1); }
        }

        /* Glass Card */
        .container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 75, 31, 0.2); /* Orange border */
            border-radius: 24px;
            padding: 60px 40px;
            max-width: 500px;
            width: 90%;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6);
            animation: popup 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes popup {
            from { opacity: 0; transform: scale(0.9) translateY(20px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        /* CSS Gauge / Speedometer */
        .gauge-container {
            width: 120px;
            height: 60px; /* Semi-circle */
            margin: 0 auto 40px;
            position: relative;
            overflow: hidden;
        }

        .gauge-arch {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: conic-gradient(
                from 180deg,
                #4facfe 0deg,
                #00f2fe 60deg,
                #f12711 140deg,
                #f12711 180deg,
                transparent 180deg
            );
            position: absolute;
            top: 0;
            left: 0;
            /* Mask center to create arch */
            -webkit-mask-image: radial-gradient(transparent 60%, black 61%);
            mask-image: radial-gradient(transparent 60%, black 61%);
        }

        .needle {
            width: 4px;
            height: 50px;
            background: #fff;
            position: absolute;
            bottom: 0;
            left: 58px; /* Center (120/2 - width/2) */
            transform-origin: bottom center;
            border-radius: 4px;
            box-shadow: 0 0 10px rgba(255,255,255,0.5);
            /* Start at max position and shake */
            transform: rotate(80deg);
            animation: stressNeedle 0.2s linear infinite;
        }

        .gauge-base {
            width: 16px;
            height: 16px;
            background: #fff;
            border-radius: 50%;
            position: absolute;
            bottom: -8px;
            left: 52px;
            box-shadow: 0 0 10px rgba(255,255,255,0.5);
        }

        /* Smoke/Heat particles rising */
        .steam {
            position: absolute;
            width: 10px;
            height: 10px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            bottom: 60px;
            left: 50%;
            filter: blur(4px);
            animation: rise 2s infinite;
        }
        .steam:nth-child(2) { animation-delay: 0.5s; left: 40%; }
        .steam:nth-child(3) { animation-delay: 1s; left: 60%; }

        @keyframes stressNeedle {
            0% { transform: rotate(78deg); }
            25% { transform: rotate(82deg); }
            50% { transform: rotate(79deg); }
            75% { transform: rotate(81deg); }
            100% { transform: rotate(78deg); }
        }

        @keyframes rise {
            0% { opacity: 0; transform: translateY(0) scale(1); }
            50% { opacity: 1; }
            100% { opacity: 0; transform: translateY(-40px) scale(2); }
        }

        /* Typography */
        h1 {
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 10px;
            background: linear-gradient(to right, #fff, var(--hot-orange));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
            /* Glowing Text */
            text-shadow: 0 0 30px rgba(255, 75, 31, 0.4);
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
            background: linear-gradient(135deg, var(--burning-yellow), var(--hot-orange));
            color: #fff;
            box-shadow: 0 10px 25px rgba(255, 75, 31, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(255, 75, 31, 0.5);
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
            color: var(--hot-orange);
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
    <div class="error-code">ERR-429</div>

    <div class="gauge-container">
        <div class="gauge-arch"></div>
        <div class="needle"></div>
        <div class="gauge-base"></div>
        <div class="steam"></div>
        <div class="steam"></div>
        <div class="steam"></div>
    </div>

    <h1>Too Many Requests</h1>
    <div class="subtitle">Whoa, slow down there!</div>

    <p>
        You've sent too many requests in a short period of time. <br>
        Please wait a moment to cool down before trying again.
    </p>

    <div class="btn-group">
{{--        <button onclick="window.location.reload()" class="btn btn-primary">Try Again</button>--}}
        <a href="{{ url('/') }}" class="btn btn-ghost">Return Home</a>
    </div>
</div>

</body>
</html>
