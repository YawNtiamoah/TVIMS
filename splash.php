<?php
session_start();

if (!isset($_SESSION['role'], $_SESSION['id'])) {
    header("Location: index.php?error=First Login");
    exit();
}

$vehicle = $_SESSION['splash_vehicle'] ?? 'hiace';
unset($_SESSION['splash_vehicle']);

$vehicles = [
    'hiace' => [
        'image' => 'img/toyota-hiace.png',
        'label' => 'Toyota Hiace',
    ],
    'coaster' => [
        'image' => 'img/toyota-coaster.png',
        'label' => 'Toyota Coaster',
    ],
];

if (!isset($vehicles[$vehicle])) {
    $vehicle = 'hiace';
}

$selected = $vehicles[$vehicle];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="refresh" content="3;url=dashboard.php">
    <title>Loading | TVIMS</title>
    <style>
        :root {
            --tvims-red: #d71920;
            --tvims-ink: #111318;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            overflow: hidden;
            background:
                linear-gradient(90deg, rgba(246,247,249,0.95), rgba(255,255,255,0.78)),
                #f6f7f9;
            color: var(--tvims-ink);
            font-family: Inter, Arial, sans-serif;
        }

        .splash-shell {
            position: relative;
            min-height: 100vh;
            display: grid;
            place-items: center;
        }

        .splash-vehicle {
            position: absolute;
            top: 44%;
            left: -48vw;
            width: min(980px, 82vw);
            z-index: 1;
            animation: driveAcross 3s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        .splash-vehicle img {
            display: block;
            width: 100%;
            height: auto;
            transform: scaleX(-1);
            filter: drop-shadow(0 30px 44px rgba(20, 24, 33, 0.20));
        }

        .splash-brand {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0;
            font-size: clamp(54px, 12vw, 156px);
            font-weight: 900;
            letter-spacing: 0;
            color: var(--tvims-ink);
        }

        .splash-brand span {
            display: inline-block;
            opacity: 0;
            transform: translateY(22px);
            filter: blur(10px);
            animation: brandLetterIn 0.55s ease forwards;
        }

        .splash-brand .brand-mark {
            width: 0.82em;
            height: 0.82em;
            display: inline-grid;
            place-items: center;
            margin-right: 0.08em;
            border-radius: 0.16em;
            background: var(--tvims-red);
            color: #fff;
            font-size: 0.78em;
            line-height: 1;
        }

        .splash-brand span:nth-child(1) { animation-delay: 1.42s; }
        .splash-brand span:nth-child(2) { animation-delay: 1.55s; }
        .splash-brand span:nth-child(3) { animation-delay: 1.68s; }
        .splash-brand span:nth-child(4) { animation-delay: 1.81s; }
        .splash-brand span:nth-child(5) { animation-delay: 1.94s; }

        .splash-progress {
            position: absolute;
            left: 48px;
            right: 48px;
            top: 72%;
            height: 12px;
            overflow: hidden;
            border-radius: 999px;
            background: rgba(17, 19, 24, 0.09);
            border: 1px solid rgba(255,255,255,0.72);
            box-shadow:
                inset 0 1px 2px rgba(255,255,255,0.75),
                0 18px 50px rgba(20,24,33,0.12);
            z-index: 3;
        }

        .splash-progress::after {
            content: "";
            display: block;
            width: 100%;
            height: 100%;
            transform-origin: left;
            background:
                linear-gradient(90deg, var(--tvims-red), #ff4d57 48%, var(--tvims-red)),
                var(--tvims-red);
            box-shadow: 0 0 24px rgba(215,25,32,0.36);
            animation: progressFill 3s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        .splash-progress::before {
            content: "";
            position: absolute;
            top: 2px;
            bottom: 2px;
            left: -20%;
            width: 22%;
            border-radius: inherit;
            background: rgba(255,255,255,0.72);
            filter: blur(3px);
            z-index: 1;
            animation: progressGlint 3s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        @keyframes driveAcross {
            0% {
                opacity: 0;
                transform: translate(-20%, -50%);
            }
            12% {
                opacity: 0.9;
            }
            72% {
                opacity: 0.9;
            }
            100% {
                opacity: 0;
                transform: translate(142vw, -50%);
            }
        }

        @keyframes progressFill {
            from { transform: scaleX(0); }
            to { transform: scaleX(1); }
        }

        @keyframes progressGlint {
            from { transform: translateX(0); }
            to { transform: translateX(540%); }
        }

        @keyframes brandLetterIn {
            to {
                opacity: 1;
                transform: translateY(0);
                filter: blur(0);
            }
        }

        @media (max-width: 700px) {
            .splash-vehicle {
                left: -86vw;
                width: 150vw;
            }

            .splash-progress {
                left: 24px;
                right: 24px;
                top: 74%;
            }
        }
    </style>
</head>
<body>
    <main class="splash-shell">
        <div class="splash-vehicle" aria-hidden="true">
            <img src="<?= htmlspecialchars($selected['image']) ?>" alt="">
        </div>

        <div class="splash-brand" aria-label="TVIMS">
            <span class="brand-mark">T</span><span>V</span><span>I</span><span>M</span><span>S</span>
        </div>

        <div class="splash-progress" aria-hidden="true"></div>
    </main>

    <script>
        window.setTimeout(function () {
            window.location.href = "dashboard.php";
        }, 3000);
    </script>
</body>
</html>
