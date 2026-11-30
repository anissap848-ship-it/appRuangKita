
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - RuangKita</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f5f3ec;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .wrapper {
            width: 100%;
            max-width: 1050px;
            min-height: 650px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(42, 54, 39, 0.10);
        }

        .left {
            padding: 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #3f563b;
            margin-bottom: 35px;
        }

        .logo span {
            color: #9aab8c;
        }

        h1 {
            font-size: 34px;
            color: #2f3b2e;
            margin-bottom: 12px;
        }

        .subtitle {
            color: #888;
            line-height: 1.7;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            color: #444;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #e4e4dc;
            border-radius: 10px;
            background: #fcfcfa;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #647b59;
            box-shadow: 0 0 0 3px rgba(100,123,89,0.10);
        }

        .btn {
            width: 100%;
            border: none;
            border-radius: 10px;
            padding: 15px;
            background: #40563b;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
            margin-top: 8px;
        }

        .btn:hover {
            background: #2e422b;
        }

        .login-link {
            margin-top: 22px;
            font-size: 14px;
            text-align: center;
            color: #777;
        }

        .login-link a {
            color: #40563b;
            font-weight: bold;
            text-decoration: none;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-top: 6px;
        }

        .right {
            background:
                linear-gradient(rgba(35,48,32,.25), rgba(35,48,32,.55)),
                url('https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=85');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: flex-end;
            padding: 50px;
            color: white;
        }

        .right-content h2 {
            font-size: 34px;
            line-height: 1.3;
            margin-bottom: 15px;
        }

        .right-content p {
            font-size: 15px;
            line-height: 1.8;
            color: #f0f0e8;
        }

        @media (max-width: 750px) {
            body {
                padding: 15px;
            }

            .wrapper {
                grid-template-columns: 1fr;
            }

            .right {
                min-height: 250px;
                padding: 30px;
            }

            .left {
                padding: 40px 28px;
            }

            .logo {
                margin-bottom: 25px;
            }

            .right-content h2 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

<div class="wrapper">

    <div class="left">

        <div class="logo">Ruang<span>Kita.</span></div>

        <h1>Buat Akun Baru</h1>
        <p class="subtitle">
            Bergabung dengan RuangKita dan mulai temukan
            ruang meeting yang sesuai dengan kebutuhanmu.
        </p>

        @if($errors->any())
            <div class="error" style="margin-bottom: 15px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name"
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama lengkap"
                       required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                       value="{{ old('email') }}"
                       placeholder="Masukkan email"
                       required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password"
                       placeholder="Minimal 8 karakter"
                       minlength="8"
                       required>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                       placeholder="Ulangi password"
                       minlength="8"
                       required>
            </div>

            <button type="submit" class="btn">Daftar Sekarang</button>
        </form>

        <div class="login-link">
            Sudah punya akun?
            <a href="{{ route('login') }}">Masuk</a>
        </div>

    </div>

    <div class="right">
        <div class="right-content">
            <h2>Ruang nyaman,<br>pengalaman berbeda.</h2>
            <p>
                Mulai perjalananmu bersama RuangKita.
                Pilih tempat terbaik untuk bertukar pikiran,
                bekerja, dan berkembang.
            </p>
        </div>
    </div>

</div>

</body>
</html>
