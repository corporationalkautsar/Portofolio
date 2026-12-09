<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 — {{ config('app.name') }}</title>
    <meta name="theme-color" content="#080808">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg?v=3') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --ink:#080808; --panel:#111111; --line:#2a2a2a; --muted:#a1a1a1; --accent:#b5ff3c; }
        *{box-sizing:border-box} body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;background:var(--ink);color:#fff;font-family:"DM Sans",system-ui,sans-serif;overflow:hidden}
        body::before{content:"";position:fixed;inset:auto auto 10% -10%;width:28rem;height:28rem;border-radius:999px;background:rgba(181,255,60,.06);filter:blur(100px);pointer-events:none}
        .card{max-width:40rem;width:100%;padding:3rem 2rem;border:1px solid var(--line);background:linear-gradient(180deg,rgba(255,255,255,.03),transparent),var(--panel);border-radius:1.5rem;text-align:center;position:relative}
        .eyebrow{display:inline-flex;align-items:center;gap:.75rem;color:var(--accent);font-size:.7rem;font-weight:700;letter-spacing:.24em;text-transform:uppercase}
        .eyebrow::before{content:"";width:2rem;height:1px;background:var(--accent)}
        h1{margin:1.25rem 0 0;font-family:"Space Grotesk",system-ui,sans-serif;font-size:clamp(4rem,12vw,8rem);line-height:.9;letter-spacing:-.06em}
        h1 span{color:var(--accent)}
        p{margin:1.25rem auto 0;max-width:28rem;color:var(--muted);line-height:1.75;font-size:.95rem}
        .actions{margin-top:2rem;display:flex;gap:.75rem;justify-content:center;flex-wrap:wrap}
        a{display:inline-flex;align-items:center;gap:.5rem;padding:.9rem 1.4rem;border-radius:999px;font-size:.78rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;text-decoration:none;transition:transform .2s ease,background .2s ease,border-color .2s ease}
        a:hover{transform:translateY(-2px)}
        .primary{background:var(--accent);color:#111}
        .ghost{border:1px solid var(--line);color:#fff}
        .ghost:hover{border-color:rgba(181,255,60,.45)}
    </style>
</head>
<body>
    <main class="card">
        <div class="eyebrow">Page not found</div>
        <h1>4<span>0</span>4</h1>
        <p>Halaman yang kamu cari tidak ada atau sudah dipindahkan. Kembali ke portofolio untuk melanjutkan.</p>
        <div class="actions">
            <a class="primary" href="{{ url('/') }}">Kembali ke Home</a>
            <a class="ghost" href="{{ url('/#contact') }}">Hubungi Saya</a>
        </div>
    </main>
</body>
</html>
