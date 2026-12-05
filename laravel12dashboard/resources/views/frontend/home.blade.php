<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f9f7">
    <title>{{ config('app.name', 'Dashboard') }}</title>
    <style>
        :root { color-scheme: light; font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; color: #17251e; background: #f7f9f7; }
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; }
        a { color: inherit; text-decoration: none; }
        .page { width: min(1160px, calc(100% - 48px)); margin: 0 auto; }
        header { height: 82px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e8ede9; }
        .brand { display: flex; align-items: center; gap: 11px; font-size: 15px; font-weight: 700; letter-spacing: -.025em; }
        .brand-mark { width: 34px; height: 34px; display: grid; place-items: center; border-radius: 10px; background: #176b4a; color: white; font-size: 18px; }
        .nav-link { color: #536159; font-size: 13px; font-weight: 600; }
        .nav-link:hover { color: #176b4a; }
        main { min-height: calc(100vh - 82px); display: flex; align-items: center; padding: 64px 0 90px; }
        .hero { width: 100%; display: grid; grid-template-columns: 1fr 1fr; align-items: center; gap: clamp(48px, 8vw, 104px); }
        .hero-copy { max-width: 490px; }
        .eyebrow { display: inline-flex; align-items: center; gap: 8px; color: #176b4a; font-size: 12px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .eyebrow span { width: 8px; height: 8px; border-radius: 50%; background: #38a675; box-shadow: 0 0 0 4px #e1f1e8; }
        h1 { margin: 20px 0 18px; font-size: clamp(44px, 5.2vw, 66px); line-height: 1.04; letter-spacing: -.065em; }
        .intro { max-width: 430px; margin: 0; color: #647169; font-size: 16px; line-height: 1.8; }
        .actions { display: flex; margin-top: 30px; }
        .button { min-height: 48px; display: inline-flex; align-items: center; justify-content: center; padding: 0 21px; border: 1px solid transparent; border-radius: 8px; font-size: 14px; font-weight: 650; transition: transform .15s ease, background .15s ease, box-shadow .15s ease; }
        .button:hover { transform: translateY(-1px); }
        .button-primary { background: #176b4a; color: #fff; box-shadow: 0 6px 16px #176b4a26; }
        .button-primary:hover { background: #12583d; box-shadow: 0 8px 20px #176b4a30; }
        .note { margin-top: 15px; color: #869189; font-size: 12px; }
        .preview-wrap { position: relative; }
        .preview-wrap::before { position: absolute; z-index: -1; top: -25px; right: -25px; width: 150px; height: 150px; border-radius: 50%; background: #e4f1e8; content: ""; }
        .preview { padding: 23px; border: 1px solid #e8ede9; border-radius: 14px; background: #fff; box-shadow: 0 22px 60px #20372a12, 0 2px 8px #20372a08; }
        .preview-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 22px; }
        .preview-title { font-size: 14px; font-weight: 700; }
        .preview-caption { margin-top: 4px; color: #8a958e; font-size: 11px; }
        .avatar { width: 31px; height: 31px; display: grid; place-items: center; border-radius: 50%; background: #e5f1e9; color: #176b4a; font-size: 11px; font-weight: 700; }
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
        .stat { padding: 13px 12px; border: 1px solid #edf1ee; border-radius: 8px; }
        .stat-label { color: #87928b; font-size: 10px; }
        .stat-value { margin-top: 7px; font-size: 20px; font-weight: 700; letter-spacing: -.04em; }
        .stat-change { margin-top: 4px; color: #28845a; font-size: 10px; font-weight: 600; }
        .chart { margin-top: 17px; padding: 15px; border: 1px solid #edf1ee; border-radius: 8px; }
        .chart-head { display: flex; justify-content: space-between; color: #738078; font-size: 10px; }
        .chart-head strong { color: #26372d; font-size: 11px; }
        .bars { height: 95px; display: flex; align-items: end; justify-content: space-around; gap: 10px; margin-top: 14px; border-bottom: 1px solid #edf1ee; background: repeating-linear-gradient(to bottom, transparent 0, transparent 30px, #f0f3f1 31px); }
        .bar { width: 8%; border-radius: 4px 4px 0 0; background: #a9d8bc; }
        .bar:nth-child(2n) { background: #3c9b6b; }
        .bar:nth-child(1) { height: 38%; } .bar:nth-child(2) { height: 57%; } .bar:nth-child(3) { height: 46%; } .bar:nth-child(4) { height: 76%; } .bar:nth-child(5) { height: 61%; } .bar:nth-child(6) { height: 88%; } .bar:nth-child(7) { height: 70%; }
        @media (max-width: 760px) { .page { width: min(100% - 36px, 560px); } header { height: 72px; } main { min-height: auto; padding: 58px 0 70px; } .hero { grid-template-columns: 1fr; gap: 48px; } .hero-copy { max-width: 560px; } h1 { font-size: clamp(44px, 11vw, 62px); } .preview-wrap { max-width: 520px; width: 100%; margin: 0 auto; } .preview-wrap::before { right: 0; } }
        @media (max-width: 420px) { .page { width: calc(100% - 28px); } .preview { padding: 16px; } .stats { gap: 6px; } .stat { padding: 11px 8px; } .stat-value { font-size: 17px; } }
    </style>
</head>
<body>
    <div class="page">
        <header>
            <a class="brand" href="{{ url('/') }}" aria-label="{{ config('app.name', 'Dashboard') }} home">
                <span class="brand-mark" aria-hidden="true">↗</span>
                <span>{{ config('app.name', 'Dashboard') }}</span>
            </a>
            @auth
                <a class="nav-link" href="{{ route('dashboard') }}">Go to dashboard</a>
            @else
                <a class="nav-link" href="{{ route('login') }}">Log in</a>
            @endauth
        </header>
        <main>
            <section class="hero" aria-labelledby="welcome-heading">
                <div class="hero-copy">
                    <div class="eyebrow"><span aria-hidden="true"></span> Your workspace, in one place</div>
                    <h1 id="welcome-heading">A clearer view<br>of your work.</h1>
                    <p class="intro">Welcome to your dashboard. Sign in to manage your workspace, keep track of what matters, and get things done.</p>
                    <div class="actions">
                        @auth
                            <a class="button button-primary" href="{{ route('dashboard') }}">Open dashboard</a>
                        @else
                            <a class="button button-primary" href="{{ route('login') }}">Log in to your dashboard</a>
                        @endauth
                    </div>
                    <p class="note">Simple, secure access to your workspace.</p>
                </div>
                <div class="preview-wrap" aria-label="Dashboard preview">
                    <div class="preview">
                        <div class="preview-head">
                            <div>
                                <div class="preview-title">Workspace overview</div>
                                <div class="preview-caption">A snapshot of your progress</div>
                            </div>
                            <div class="avatar" aria-hidden="true">WD</div>
                        </div>
                        <div class="stats">
                            <div class="stat"><div class="stat-label">Projects</div><div class="stat-value">12</div><div class="stat-change">+2 this month</div></div>
                            <div class="stat"><div class="stat-label">In progress</div><div class="stat-value">08</div><div class="stat-change">On track</div></div>
                            <div class="stat"><div class="stat-label">Completed</div><div class="stat-value">24</div><div class="stat-change">This quarter</div></div>
                        </div>
                        <div class="chart">
                            <div class="chart-head"><strong>Weekly activity</strong><span>Last 7 days</span></div>
                            <div class="bars" aria-hidden="true">
                                <span class="bar"></span><span class="bar"></span><span class="bar"></span><span class="bar"></span><span class="bar"></span><span class="bar"></span><span class="bar"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>