<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | TVIMS</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
    <style>
        :root {
            --tvims-red: #d71920;
            --tvims-ink: #16181d;
            --tvims-muted: #6b7280;
            --tvims-line: #e6e8ee;
            --tvims-bg: #f6f7f9;
        }

        body.tvims-login {
            min-height: 100vh;
            margin: 0;
            background:
                linear-gradient(90deg, rgba(246, 247, 249, 0.96) 0%, rgba(246, 247, 249, 0.78) 45%, rgba(255, 255, 255, 0.88) 100%),
                var(--tvims-bg);
            color: var(--tvims-ink);
            font-family: Inter, Arial, sans-serif;
            overflow-x: hidden;
        }

        .tvims-login-shell {
            position: relative;
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1fr) 430px;
            overflow: hidden;
        }

        .tvims-vehicle-carousel {
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
        }

        .tvims-vehicle-slide {
            position: absolute;
            top: 50%;
            left: -62vw;
            width: min(1180px, 92vw);
            opacity: 0;
            transform: translate(-16%, -50%);
            animation: vehicleCarousel 10s infinite;
        }

        .tvims-vehicle-slide:nth-child(2) {
            animation-delay: 5s;
        }

        .tvims-vehicle-slide img {
            display: block;
            width: 100%;
            height: auto;
            object-fit: contain;
            transform: scaleX(-1);
            filter: drop-shadow(0 28px 40px rgba(20, 24, 33, 0.18));
        }

        @keyframes vehicleCarousel {
            0% {
                opacity: 0;
                transform: translate(-24%, -50%);
            }
            8%, 45% {
                opacity: 0.62;
                transform: translate(0, -50%);
            }
            50%, 100% {
                opacity: 0;
                transform: translate(8%, -50%);
            }
        }

        .tvims-login-visual {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            padding: 48px;
        }

        .tvims-wordmark {
            display: flex;
            align-items: center;
            gap: 0;
            font-weight: 800;
            letter-spacing: 0;
            font-size: 18px;
        }

        .tvims-mark {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            background: var(--tvims-red);
            color: #fff;
            font-size: 18px;
            margin-right: 6px;
        }

        .tvims-intro {
            max-width: 620px;
            margin-top: clamp(84px, 16vh, 150px);
            margin-left: clamp(220px, 28vw, 420px);
            padding: 22px 0;
        }

        .tvims-intro h1 {
            margin: 0;
            font-size: clamp(44px, 6.4vw, 82px);
            line-height: 0.96;
            font-weight: 800;
            letter-spacing: 0;
        }

        .tvims-intro p {
            max-width: 500px;
            margin: 24px 0 0;
            padding: 18px 20px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.68);
            color: #343944;
            font-size: 17px;
            line-height: 1.65;
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.72);
        }

        .tvims-login-panel {
            position: relative;
            z-index: 3;
            display: flex;
            align-items: center;
            padding: 34px;
            background: rgba(226, 232, 240, 0.42);
            border-left: 0;
            box-shadow: -24px 0 70px rgba(20, 24, 33, 0.08);
            backdrop-filter: blur(26px) saturate(160%);
        }

        .tvims-smear-edge {
            content: "";
            position: absolute;
            z-index: 2;
            top: 0;
            bottom: 0;
            right: 430px;
            width: 210px;
            transform: translateX(50%);
            pointer-events: none;
            background:
                radial-gradient(44px 230px at 104px 8%, rgba(255,255,255,0.86), transparent 70%),
                radial-gradient(36px 330px at 118px 31%, rgba(255,255,255,0.68), transparent 72%),
                radial-gradient(48px 400px at 82px 58%, rgba(255,255,255,0.72), transparent 74%),
                radial-gradient(38px 280px at 132px 86%, rgba(255,255,255,0.82), transparent 72%),
                linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.36) 24%, rgba(255,255,255,0.78) 52%, rgba(255,255,255,0.24) 100%);
            border-radius: 46% 54% 44% 56% / 9% 14% 86% 91%;
            filter: blur(14px);
            backdrop-filter: blur(36px) saturate(185%);
            opacity: 1;
        }

        .tvims-smear-edge::before,
        .tvims-smear-edge::after {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
        }

        .tvims-smear-edge::before {
            background:
                linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.64) 47%, transparent 100%),
                repeating-linear-gradient(
                    180deg,
                    rgba(255,255,255,0.00) 0 52px,
                    rgba(255,255,255,0.68) 52px 118px,
                    rgba(255,255,255,0.00) 108px 174px
                );
            border-radius: 50% 46% 52% 48% / 12% 18% 82% 88%;
            filter: blur(24px);
        }

        .tvims-smear-edge::after {
            inset: 3% 36% 3% 40%;
            background:
                radial-gradient(22px 160px at 50% 12%, rgba(255,255,255,0.96), transparent 74%),
                radial-gradient(18px 230px at 42% 47%, rgba(255,255,255,0.82), transparent 76%),
                radial-gradient(24px 180px at 58% 82%, rgba(255,255,255,0.90), transparent 74%);
            filter: blur(8px);
            opacity: 0.96;
        }

        .tvims-login-card {
            position: relative;
            z-index: 5;
            width: 100%;
            padding: 28px;
            border: 0;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
            backdrop-filter: none;
        }

        .tvims-login-card h2 {
            margin: 0 0 8px;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 0;
            color: #101216;
        }

        .tvims-login-card .subtext {
            margin: 0 0 28px;
            color: #4b5563;
            font-size: 14px;
        }

        .tvims-login-card label {
            color: var(--tvims-ink);
            font-size: 13px;
            font-weight: 700;
        }

        .tvims-login-card .form-control {
            min-height: 48px;
            border-radius: 8px;
            border-color: rgba(217, 222, 232, 0.86);
            background: rgba(255, 255, 255, 0.82);
            box-shadow: none;
        }

        .tvims-login-card .form-control:focus {
            border-color: var(--tvims-red);
            box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.12);
        }

        .tvims-login-card .btn {
            width: 100%;
            min-height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 0;
            border-radius: 8px;
            background: var(--tvims-red);
            font-weight: 800;
            overflow: hidden;
        }

        .tvims-login-card .btn:hover {
            background: #b9151b;
        }

        .lock-icon {
            position: relative;
            width: 16px;
            height: 16px;
            display: inline-block;
        }

        .lock-icon .fa {
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
            transition: opacity 0.25s ease, transform 0.35s ease;
        }

        .lock-icon .fa-unlock {
            opacity: 0;
            transform: translateY(9px) rotate(-18deg);
        }

        .tvims-login-card .btn:hover .fa-lock {
            opacity: 0;
            transform: translateY(-9px) rotate(18deg);
        }

        .tvims-login-card .btn:hover .fa-unlock {
            opacity: 1;
            transform: translateY(0) rotate(0deg);
        }

        .tvims-footer {
            margin-top: 24px;
            color: var(--tvims-muted);
            font-size: 12px;
        }

        @media (max-width: 900px) {
            .tvims-login-shell {
                grid-template-columns: 1fr;
            }

            .tvims-vehicle-slide {
                top: 38%;
                left: -92vw;
                width: 130vw;
                opacity: 0.42;
            }

            .tvims-login-visual {
                padding: 30px 22px;
                border-right: 0;
            }

            .tvims-intro {
                margin-top: 64px;
                margin-left: clamp(150px, 34vw, 260px);
            }

            .tvims-login-panel {
                z-index: 4;
                padding: 28px 22px 40px;
            }

            .tvims-smear-edge {
                top: -64px;
                left: 0;
                right: 0;
                bottom: auto;
                width: auto;
                height: 100px;
                transform: none;
                border-radius: 0 0 50% 50% / 0 0 42% 42%;
            }

            .tvims-smear-edge {
                background:
                    radial-gradient(92px 24px at 22% 42px, rgba(255,255,255,0.54), transparent 74%),
                    radial-gradient(124px 18px at 64% 24px, rgba(255,255,255,0.44), transparent 76%),
                    linear-gradient(180deg, transparent, rgba(255,255,255,0.42));
            }

            .tvims-smear-edge::before {
                background:
                    repeating-linear-gradient(
                        90deg,
                        rgba(255,255,255,0.00) 0 44px,
                        rgba(255,255,255,0.34) 44px 76px,
                        rgba(255,255,255,0.00) 76px 128px
                    );
            }

            .tvims-smear-edge::after {
                display: none;
            }
        }

        @media (max-width: 640px) {
            .tvims-login-shell {
                min-height: auto;
            }

            .tvims-vehicle-slide {
                top: 28%;
                left: -136vw;
                width: 170vw;
                opacity: 0.34;
            }

            .tvims-intro h1 {
                font-size: clamp(34px, 10vw, 48px);
            }

            .tvims-intro {
                margin-left: clamp(110px, 32vw, 170px);
                max-width: calc(100vw - clamp(110px, 32vw, 170px) - 22px);
            }

            .tvims-intro p {
                font-size: 15px;
            }

            .tvims-login-card {
                padding: 22px;
            }
        }
    </style>
</head>
<body class="tvims-login">
    <main class="tvims-login-shell">
        <div class="tvims-vehicle-carousel" aria-hidden="true">
            <div class="tvims-vehicle-slide" data-vehicle="hiace">
                <img src="img/toyota-hiace.png" alt="">
            </div>
            <div class="tvims-vehicle-slide" data-vehicle="coaster">
                <img src="img/toyota-coaster.png" alt="">
            </div>
        </div>

        <div class="tvims-smear-edge" aria-hidden="true"></div>

        <section class="tvims-login-visual" aria-label="TVIMS overview">
            <div>
                <div class="tvims-wordmark">
                    <div class="tvims-mark">T</div>
                    <span>VIMS</span>
                </div>

                <div class="tvims-intro">
                    <h1>The best way to manage and track your fleet.</h1>
                </div>
            </div>
        </section>

        <section class="tvims-login-panel" aria-label="Login form">
            <div class="tvims-login-card">
                <h2>Sign in</h2>
                <p class="subtext">Authorized access only</p>

                <form method="POST" action="app/login.php" id="loginForm">
                    <input type="hidden" name="splash_vehicle" id="splashVehicle" value="hiace">

                    <?php if(isset($_GET['error'])) {?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo stripcslashes($_GET['error']); ?>
                        </div>
                    <?php } ?>
                    <?php if(isset($_GET['success'])) {?>
                        <div class="alert alert-success" role="alert">
                            <?php echo stripcslashes($_GET['success']); ?>
                        </div>
                    <?php } ?>

                    <div class="mb-3">
                        <label for="user_name" class="form-label">Username</label>
                        <input type="text" class="form-control" id="user_name" name="user_name" placeholder="Enter username" autocomplete="username">
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" autocomplete="current-password">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <span class="lock-icon" aria-hidden="true">
                            <i class="fa fa-lock"></i>
                            <i class="fa fa-unlock"></i>
                        </span>
                        Login
                    </button>
                </form>

                <p class="tvims-footer">TVIMS &copy; <?php echo date('Y'); ?></p>
            </div>
        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script>
    (function () {
        var form = document.getElementById("loginForm");
        var input = document.getElementById("splashVehicle");
        var slides = Array.prototype.slice.call(document.querySelectorAll(".tvims-vehicle-slide"));

        function activeVehicle() {
            var selected = slides[0];
            var selectedOpacity = -1;

            slides.forEach(function (slide) {
                var opacity = parseFloat(window.getComputedStyle(slide).opacity) || 0;
                if (opacity > selectedOpacity) {
                    selected = slide;
                    selectedOpacity = opacity;
                }
            });

            return selected ? selected.dataset.vehicle : "hiace";
        }

        if (form && input) {
            form.addEventListener("submit", function () {
                input.value = activeVehicle();
            });
        }
    })();
    </script>
</body>
</html>
