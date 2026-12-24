<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <title>{{ config('app.name', 'Dashboard') }}</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #172033;
            background: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            width: min(1120px, calc(100% - 48px));
            margin: 0 auto;
        }

        header {
            border-bottom: 1px solid #e8ecf2;
            background: rgba(255, 255, 255, .96);
        }

        .nav {
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 750;
            letter-spacing: -.02em;
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-size: 17px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
            font-size: 14px;
            font-weight: 600;
            color: #4b5565;
        }

        .nav-links a:hover {
            color: #2563eb;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .button {
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid transparent;
            border-radius: 7px;
            padding: 0 17px;
            font-size: 14px;
            font-weight: 700;
            transition: background .15s ease, border-color .15s ease, transform .15s ease;
        }

        .button:hover {
            transform: translateY(-1px);
        }

        .button-primary {
            background: #2563eb;
            color: #fff;
        }

        .button-primary:hover {
            background: #1d4ed8;
        }

        .button-secondary {
            border-color: #d7dde7;
            color: #344054;
            background: #fff;
        }

        .button-secondary:hover {
            border-color: #abb8c9;
        }

        .hero {
            padding: 94px 0 82px;
            text-align: center;
            background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
        }

        .hero-inner {
            max-width: 820px;
        }

        .eyebrow {
            display: inline-block;
            margin-bottom: 18px;
            color: #2563eb;
            font-size: 13px;
            font-weight: 750;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        h1 {
            margin: 0 auto 22px;
            max-width: 760px;
            font-size: clamp(46px, 7vw, 72px);
            line-height: 1.02;
            letter-spacing: -.055em;
        }

        .hero p {
            max-width: 650px;
            margin: 0 auto;
            color: #667085;
            font-size: 19px;
            line-height: 1.65;
        }

        .hero-actions {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 32px;
        }

        .hero-actions .button {
            min-height: 48px;
            padding: 0 22px;
        }

        .features {
            padding: 78px 0 88px;
        }

        .section-heading {
            max-width: 620px;
            margin: 0 auto 42px;
            text-align: center;
        }

        .section-heading h2 {
            margin: 0 0 12px;
            font-size: 36px;
            letter-spacing: -.035em;
        }

        .section-heading p {
            margin: 0;
            color: #667085;
            line-height: 1.65;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .feature {
            padding: 28px;
            border: 1px solid #e5e9f0;
            border-radius: 10px;
        }

        .feature-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            margin-bottom: 20px;
            border-radius: 8px;
            background: #eef4ff;
            color: #2563eb;
            font-size: 20px;
            font-weight: 750;
        }

        .feature h3 {
            margin: 0 0 8px;
            font-size: 18px;
        }

        .feature p {
            margin: 0;
            color: #667085;
            font-size: 14px;
            line-height: 1.65;
        }

        .cta {
            margin-bottom: 72px;
        }

        .cta-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 32px;
            padding: 38px 42px;
            border-radius: 12px;
            background: #172033;
            color: #fff;
        }

        .cta h2 {
            margin: 0 0 7px;
            font-size: 28px;
            letter-spacing: -.025em;
        }

        .cta p {
            margin: 0;
            color: #c8d0df;
        }

        .cta .button-primary {
            flex: none;
            background: #fff;
            color: #172033;
        }

        footer {
            border-top: 1px solid #e8ecf2;
        }

        .footer-inner {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #667085;
            font-size: 13px;
        }

        @media (max-width: 760px) {
            .container {
                width: calc(100% - 32px);
            }

            .nav {
                height: 66px;
            }

            .nav-links {
                display: none;
            }

            .nav-actions .button-secondary {
                display: none;
            }

            .hero {
                padding: 68px 0 62px;
            }

            h1 {
                font-size: clamp(43px, 13vw, 58px);
            }

            .hero p {
                font-size: 17px;
            }

            .hero-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .hero-actions .button {
                width: 100%;
            }

            .features {
                padding: 60px 0 68px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .cta-inner {
                align-items: flex-start;
                flex-direction: column;
                padding: 32px 26px;
            }

            .cta-inner .button {
                width: 100%;
            }

            .footer-inner {
                align-items: flex-start;
                flex-direction: column;
                justify-content: center;
                gap: 5px;
                padding: 18px 0;
            }
        }
    </style>
</head>

<body>
    <header>
        <nav class="container nav" aria-label="Main navigation">
            <a class="brand" href="{{ url('/') }}" aria-label="{{ config('app.name', 'Dashboard') }} home">
                <span class="brand-mark" aria-hidden="true">D</span>
                <span>{{ config('app.name', 'Dashboard') }}</span>
            </a>
            <div class="nav-links">
                <a href="#features">Features</a>
                <a href="#get-started">Get started</a>
            </div>
            <div class="nav-actions">
                @auth
                <a class="button button-primary" href="{{ route('dashboard') }}">Dashboard</a>
                @else
                <a class="button button-secondary" href="{{ route('login') }}">Log in</a>
                <a class="button button-primary" href="{{ route('register') }}">Sign up</a>
                @endauth
            </div>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div class="container hero-inner">
                <div class="eyebrow">Simple workspace management</div>
                <h1>Everything you need to get work done.</h1>
                <p>Organize your work, manage important information, and stay focused from one simple and secure dashboard.</p>
                <div class="hero-actions">
                    @auth
                    <a class="button button-primary" href="{{ route('dashboard') }}">Open dashboard</a>
                    @else
                    <a class="button button-primary" href="{{ route('register') }}">Get started</a>
                    <a class="button button-secondary" href="{{ route('login') }}">Log in</a>
                    @endauth
                </div>
            </div>
        </section>

        <section class="features" id="features">
            <div class="container">
                <div class="section-heading">
                    <h2>Built for everyday work</h2>
                    <p>Clear tools and an intuitive workspace help keep important tasks moving.</p>
                </div>
                <div class="feature-grid">
                    <article class="feature">
                        <div class="feature-icon" aria-hidden="true">1</div>
                        <h3>Central workspace</h3>
                        <p>Keep projects and key information together so your team always knows where to start.</p>
                    </article>
                    <article class="feature">
                        <div class="feature-icon" aria-hidden="true">2</div>
                        <h3>Clear overview</h3>
                        <p>View progress at a glance and quickly find the details that need your attention.</p>
                    </article>
                    <article class="feature">
                        <div class="feature-icon" aria-hidden="true">3</div>
                        <h3>Secure access</h3>
                        <p>Use dependable account authentication and manage your workspace with confidence.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="cta container" id="get-started">
            <div class="cta-inner">
                <div>
                    <h2>Ready to get started?</h2>
                    <p>Create an account or sign in to open your dashboard.</p>
                </div>
                @auth
                <a class="button" href="{{ route('dashboard') }}">Go to dashboard</a>
                @else
                <a class="button" href="{{ route('register') }}">Create an account</a>
                @endauth
            </div>
        </section>
    </main>

    <footer>
        <div class="container footer-inner">
            <span>{{ config('app.name', 'Dashboard') }}</span>
            <span>&copy; {{ date('Y') }}. All rights reserved.</span>
        </div>
    </footer>
</body>

</html>