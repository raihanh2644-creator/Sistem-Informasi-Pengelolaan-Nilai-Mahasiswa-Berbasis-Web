<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') | SIMNILAI</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #F4F6F8; color: #14213D; }
        .bar { background: #14213D; color: #fff; padding: 14px 28px; display: flex; justify-content: space-between; align-items: center; }
        .bar b { font-size: 18px; }
        .bar button { background: #0F766E; color: #fff; border: 0; border-radius: 6px; padding: 8px 16px; cursor: pointer; }
        .isi { padding: 28px; }
        .kartu { background: #fff; border: 1px solid #E2E8F0; border-radius: 12px; padding: 20px; max-width: 640px; }
    </style>
</head>
<body>
    <div class="bar">
        <b>SIMNILAI</b>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </div>
    <div class="isi">
        @yield('isi')
    </div>
</body>
</html>
