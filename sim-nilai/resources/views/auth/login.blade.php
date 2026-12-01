<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | SIMNILAI</title>
    <style>
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #14213D; font-family: Arial, sans-serif; }
        .kotak { width: 360px; background: #fff; border-radius: 16px; padding: 32px; }
        h1 { margin: 0 0 4px; font-size: 22px; color: #14213D; }
        p { margin: 0 0 20px; color: #64748B; font-size: 13px; }
        label { display: block; font-size: 12px; color: #64748B; margin-bottom: 4px; }
        input { width: 100%; box-sizing: border-box; padding: 11px; margin-bottom: 14px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 14px; }
        button { width: 100%; padding: 11px; background: #0F766E; color: #fff; border: 0; border-radius: 8px; font-size: 15px; cursor: pointer; }
        .galat { background: #FEE2E2; color: #B91C1C; padding: 10px; border-radius: 8px; font-size: 13px; margin-bottom: 14px; }
    </style>
</head>
<body>
    <div class="kotak">
        <h1>Masuk ke SIMNILAI</h1>
        <p>Sistem Informasi Pengelolaan Nilai Mahasiswa</p>

        @if ($errors->any())
            <div class="galat">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.proses') }}">
            @csrf
            <label for="username">Username (NIM / NIDN / admin)</label>
            <input id="username" name="username" value="{{ old('username') }}" autofocus>

            <label for="password">Kata sandi</label>
            <input id="password" name="password" type="password">

            <button type="submit">Masuk</button>
        </form>
    </div>
</body>
</html>
