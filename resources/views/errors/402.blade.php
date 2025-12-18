<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>402 - Payment Required</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --text-color: #ffffff;
            --gold-light: #FFD700;
            --gold-dark: #B8860B;
            --emerald: #006a4e;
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
            /* Dark Green/Black Background */
            background-color: #031811;
            color: var(--text-color);
            position: relative;
        }

        /* Background - Rich Green & Gold Money Meshes */
        body::before, body::after {
            content: '';
            position: absolute;
            width: 70vw;
            height: 70vw;
            border-radius: 50%;
            filter: blur(90px);
            z-index: -1;
            opacity: 0.5;
            animation: move 15s infinite alternate;
        }

        body::before {
            /* Emerald Green */
            background: linear-gradient(to right, #134E5E, #71B280);
            top: -20%;
            left: -20%;
        }

        body::after {
            /* Gold/Amber */
            background: linear-gradient(to right, #FDC830, #F37335);
            bottom: -20%;
            right: -20%;
            animation-delay: -5s;
        }

        @keyframes move {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(80px, 40px) rotate(15deg); }
        }

        /* Glass Card */
        .container {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 215, 0, 0.2); /* Gold border */
            border-radius: 24px;
            padding: 60px 40px;
            max-width: 500px;
            width: 90%;
            text-align: center;
            box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.6);
            animation: popup 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes popup {
            from { opacity: 0; transform: scale(0.9) translateY(20px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        /* CSS Credit Card Graphic */
        .card-wrapper {
            perspective: 1000px;
            width: 120px;
            height: 80px;
            margin: 0 auto 40px;
        }

        .credit-card {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--gold-light), var(--gold-dark));
            border-radius: 12px;
            position: relative;
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
            /* The "Declined" Shake Animation */
            animation: decline Shake 4s infinite;
            transform-style: preserve-3d;
        }

        /* Magnetic Strip */
        .credit-card::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            width: 100%;
            height: 12px;
            background: rgba(0,0,0,0.6);
        }

        /* Chip */
        .chip {
            width: 20px;
            height: 16px;
            background: linear-gradient(135deg, #e0e0e0, #a0a0a0);
            border-radius: 4px;
            position: absolute;
            top: 35px;
            left: 15px;
            border: 1px solid rgba(0,0,0,0.1);
        }

        /* Card Text Lines */
        .card-line {
            height: 4px;
            background: rgba(255,255,255,0.6);
            border-radius: 2px;
            position: absolute;
        }
        .l1 { width: 40px; bottom: 20px; left: 15px; }
        .l2 { width: 25px; bottom: 20px; right: 15px; }

        @keyframes declineShake {
            0%, 80%, 100% { transform: translateX(0) rotateY(0); }
            82% { transform: translateX(-10px) rotateY(-10deg); }
            84% { transform: translateX(10px) rotateY(10deg); }
            86% { transform: translateX(-10px) rotateY(-10deg); }
            88% { transform: translateX(10px) rotateY(10deg); }
        }

        /* Typography */
        h1 {
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 10px;
            /* Gold Gradient Text */
            background: linear-gradient(to right, #fff, var(--gold-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
            text-shadow: 0 4px 20px rgba(184, 134, 11, 0.3);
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

        /* Gold Button */
        .btn-primary {
            background: linear-gradient(135deg, var(--gold-light), var(--gold-dark));
            color: #1a1a1a;
            box-shadow: 0 10px 25px rgba(255, 215, 0, 0.3);
            border: none;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(255, 215, 0, 0.5);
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
            color: var(--gold-light);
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
    <div class="error-code">ERR-402</div>

    <div class="card-wrapper">
        <div class="credit-card">
            <div class="chip"></div>
            <div class="card-line l1"></div>
            <div class="card-line l2"></div>
        </div>
    </div>

    <h1>Payment Required</h1>
    <div class="subtitle">Your subscription has expired.</div>

    <p>
        We could not process your transaction. <br>
        Please update your billing information to regain access to this feature.
    </p>

   {{-- <div class="btn-group">
        <a href="#" class="btn btn-primary">Update Billing</a>
        <a href="{{ url('/') }}" class="btn btn-ghost">Maybe Later</a>
    </div>--}}
</div>

</body>
</html>
