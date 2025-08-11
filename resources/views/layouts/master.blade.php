<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HQ Group')</title>

    @stack('styles')

    <style>
        :root { --brand-primary: #6a11cb; --brand-dark: #0f172a; --brand-accent: #22c55e; }
        html, body { height: 100%; }
        body { margin: 0; font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, 'Helvetica Neue', Arial, 'Noto Sans', 'Apple Color Emoji', 'Segoe UI Emoji'; background: #f5f7fb; color: #0f172a; }

        /* Split layout used by auth/main pages (matches screenshots) */
        .split-layout { display: grid; grid-template-columns: 1fr; min-height: 100vh; }
        @media (min-width: 992px) { .split-layout { grid-template-columns: 1fr 1.2fr; } }

        .split-left {
            background: radial-gradient(1200px 600px at -10% 110%, rgba(255, 255, 255, 0.04), rgba(255, 255, 255, 0) 40%),
                        radial-gradient(1000px 800px at 120% -10%, rgba(255, 255, 255, 0.04), rgba(255, 255, 255, 0) 40%),
                        linear-gradient(180deg, #0b1220 0%, #121a2e 100%);
            position: relative;
            overflow: hidden;
        }

        /* Decorative shapes to evoke the cube/ball vibe in the mockups */
        .split-left::before, .split-left::after { content: ""; position: absolute; filter: blur(1px); }
        .split-left::before {
            width: 260px; height: 260px; left: 12%; top: 18%;
            background: linear-gradient(135deg, #2b3a67, #1e293b);
            transform: rotate(35deg);
            border-radius: 12px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.5), inset 0 0 40px rgba(255, 176, 71, 0.08);
        }
        .split-left::after {
            width: 26px; height: 26px; left: 30%; bottom: 18%;
            background: radial-gradient(circle at 30% 30%, #fff06a, #f1c40f 60%, #f59e0b 100%);
            border-radius: 999px;
            box-shadow: 0 0 40px rgba(241, 196, 15, 0.35);
        }

        .illustration-overlay { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; padding: 24px; opacity: .9; }
        .illustration-card { width: 72%; max-width: 540px; aspect-ratio: 4/3; border-radius: 14px; background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.06); backdrop-filter: blur(2px); }
        @media (max-width: 991.98px) { .illustration-overlay { display: none; } }

        .split-right { display: flex; align-items: center; justify-content: center; padding: clamp(16px, 4vw, 48px); background: #eef1f6; }
        .page-container { width: 100%; max-width: 520px; margin: 0 auto; background: transparent; }

        /* Small helpers for texts/buttons so pages look close to mockups */
        .page-title { font-weight: 700; font-size: clamp(22px, 3.1vw, 36px); margin: 0 0 8px; }
        .page-subtitle { color: #6b7280; margin-bottom: 24px; }
        .btn-primary { background: var(--brand-primary); color: #fff; border: 0; border-radius: 10px; padding: 12px 16px; font-weight: 600; cursor: pointer; width: 100%; }
        .link { color: var(--brand-primary); text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="split-layout">
        <div class="split-left">
            <div class="illustration-overlay">
                <div class="illustration-card"></div>
            </div>
        </div>

        <div class="split-right">
            <main class="page-container">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>


