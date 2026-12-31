<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Masuk') - Nusa Religi</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body style="display:flex; align-items:center; justify-content:center; min-height:100vh; padding:24px; background:radial-gradient(circle at 50% 20%, #f7f3e8 0%, #ebe5d5 100%)">
<div class="card" style="width:100%; max-width:440px; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); border: 1px solid var(--border-light)">
  <div class="card-body" style="padding: 36px 32px">
    <div style="text-align:center; margin-bottom: 24px">
      <a href="{{ route('home') }}" class="brand" style="justify-content:center; gap:10px;">
        <span class="logo">&gt;&lt;</span>
        <div style="display:flex; flex-direction:column; align-items:flex-start; line-height:1.2;">
          <span class="brand-title" style="color:var(--green-900); display:block;">Nusa Religi</span>
          <span class="brand-sub" style="color:var(--gold-600); display:block; margin-top:2px;">Wisata Ziarah Nusantara</span>
        </div>
      </a>
    </div>
    {{ $slot }}
  </div>
</div>
</body>
</html>