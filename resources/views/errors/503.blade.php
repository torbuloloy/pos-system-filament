<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>503 - Service Unavailable</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --text-color: #ffffff;
            --safety-yellow: #ffcc00;
            --construction-orange: #ff9900;
            --asphalt: #2d3436;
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
            /* Dark Industrial Background */
            background-color: #1e1e1e;
            color: var(--text-color);
            position: relative;
        }

        /* Background - Amber "Caution" Glows */
        body::before, body::after {
            content: '';
            position: absolute;
            width: 70vw;
            height: 70vw;
            border-radius: 50%;
            filter: blur(80px);
            z-index: -1;
            opacity: 0.4;
            animation: move 20s infinite alternate;
        }

        body::before {
            background: linear-gradient(to right, var(--safety-yellow), #b8860b);
            top: -20%;
            left: -20%;
        }

        body::after {
            background: linear-gradient(to right, var(--construction-orange), #a0522d);
            bottom: -20%;
            right: -20%;
            animation-delay: -5s;
        }

        @keyframes move {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(60px, 30px) rotate(10deg); }
        }

        /* Glass Card */
        .container {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 204, 0, 0.2); /* Yellow border */
            border-radius: 24px;
            padding: 60px 40px;
            max-width: 500px;
            width: 90%;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6);
            animation: popup 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
        }

        /* Striped Top Bar (Caution Tape) */
        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: repeating-linear-gradient(
                45deg,
                var(--safety-yellow),
                var(--safety-yellow) 10px,
                #000 10px,
                #000 20px
            );
            border-radius: 24px 24px 0 0;
            opacity: 0.8;
        }

        @keyframes popup {
            from { opacity: 0; transform: scale(0.9) translateY(20px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        /* CSS Gears Graphic */
        .gears-container {
            position: relative;
            width: 120px;
            height: 100px;
            margin: 0 auto 30px;
        }

        .gear {
            position: absolute;
            background: #4a4a4a;
            border-radius: 50%;
            border: 3px solid #7f8c8d;
            box-shadow: inset 0 0 10px rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* The "Teeth" of the gears using dashed border */
        .gear::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 5px dashed #7f8c8d;
            box-sizing: content-box;
            top: -5px;
            left: -5px;
        }

        .gear.big {
            width: 70px;
            height: 70px;
            top: 0;
            left: 10px;
            animation: spinRight 6s linear infinite;
        }

        .gear.small {
            width: 45px;
            height: 45px;
            bottom: 0;
            right: 15px;
            background: var(--safety-yellow); /* Accent Gear */
            border-color: #d4a017;
            animation: spinLeft 3s linear infinite;
        }

        .gear.small::after {
            border-color: #d4a017;
        }

        /* Inner axle */
        .axle {
            width: 10px;
            height: 10px;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 0 5px rgba(0,0,0,0.5);
            z-index: 2;
        }

        @keyframes spinRight {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes spinLeft {
            from { transform: rotate(0deg); }
            to { transform: rotate(-360deg); }
        }

        /* Typography */
        h1 {
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 10px;
            background: linear-gradient(to right, #fff, var(--safety-yellow));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
            text-shadow: 0 0 20px rgba(255, 204, 0, 0.3);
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
            background: linear-gradient(135deg, var(--safety-yellow), var(--construction-orange));
            color: #1e1e1e;
            box-shadow: 0 10px 25px rgba(255, 204, 0, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(255, 204, 0, 0.5);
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
            font-size: 12px;
            font-weight: 700;
            color: var(--safety-yellow);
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
    <div class="error-code">ERR-503</div>

    <div class="gears-container">
        <div class="gear big">
            <div class="axle"></div>
        </div>
        <div class="gear small">
            <div class="axle"></div>
        </div>
    </div>

    <h1>Under Maintenance</h1>
    <div class="subtitle">We are currently tuning up the engine.</div>

    <p>
        The system is currently undergoing scheduled maintenance. <br>
        Please check back soon. We appreciate your patience!
    </p>
</div>

</body>
</html>
