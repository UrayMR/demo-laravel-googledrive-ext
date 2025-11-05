<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel Google Drive Extension</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-gradient: linear-gradient(135deg, #1a1a1a 0%, #121212 100%);
            --accent: #00e5ff;
            --accent2: #ff4b2b;
            --text-color: #f5f5f5;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg-gradient);
            color: var(--text-color);
            font-family: 'Inter', sans-serif;
            overflow: hidden;
            position: relative;
        }

        /* Animated gradient circles background */
        .gradient-bg {
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle at center, var(--accent), transparent 70%);
            filter: blur(120px);
            opacity: 0.5;
            animation: float 6s ease-in-out infinite alternate;
        }

        .gradient-bg:nth-child(2) {
            top: 50%;
            left: 60%;
            background: radial-gradient(circle at center, var(--accent2), transparent 70%);
            animation-delay: 2s;
        }

        @keyframes float {
            from {
                transform: translate(0, 0);
            }

            to {
                transform: translate(-40px, 40px);
            }
        }

        .hero {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 60px 30px;
            max-width: 520px;
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.06);
            box-shadow: 0 0 40px rgba(0, 229, 255, 0.15);
            backdrop-filter: blur(16px);
            animation: fadeIn 1.2s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logos {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 24px;
            margin-bottom: 28px;
        }

        .logos img {
            width: 64px;
            height: 64px;
            object-fit: contain;
            transition: transform 0.4s ease;
        }

        .logos img:hover {
            transform: scale(1.15) rotate(5deg);
        }

        .title {
            font-size: 2.4rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 14px;
            background: linear-gradient(90deg, var(--accent), var(--accent2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .subtitle {
            font-size: 1.1rem;
            color: #b0b0b0;
            margin-top: 40px;
            margin-bottom: 40px;
        }

        .btn {
            display: inline-block;
            background: linear-gradient(90deg, var(--accent), var(--accent2));
            color: white;
            font-weight: 600;
            text-decoration: none;
            padding: 14px 34px;
            border-radius: 30px;
            box-shadow: 0 0 20px rgba(0, 229, 255, 0.3);
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 0 30px rgba(0, 229, 255, 0.6);
        }

        .author {
            margin-top: 40px;
            font-size: 0.95rem;
            color: #7a7a7a;
            font-style: italic;
        }
    </style>
</head>

<body>
    <div class="gradient-bg"></div>
    <div class="gradient-bg"></div>

    <div class="hero">
        <div class="logos">
            <img src="https://upload.wikimedia.org/wikipedia/commons/9/9a/Laravel.svg" alt="Laravel Logo">
            <img src="https://upload.wikimedia.org/wikipedia/commons/1/12/Google_Drive_icon_%282020%29.svg"
                alt="Google Drive Logo">
        </div>

        <div class="title">Laravel Google Drive Extension</div>
        <div class="subtitle">Seamless integration with Google Drive in your Laravel applications</div>

        <a href="/docs" class="btn">Explore Docs</a>

        <div class="author">Made by UrayMR</div>
    </div>
</body>

</html>
