
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - RuangKita</title>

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
            min-height: 620px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(42, 54, 39, 0.10);
        }

        .left {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #3f563b;
            margin-bottom: 45px;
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
            margin-bottom: 30px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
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
            padding: 14px;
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
        }

        .btn:hover {
            background: #2e422b;
        }

        .register-link {
            margin-top: 24px;
            font-size: 14px;
            text-align: center;
            color: #777;
        }

        .register-link a {
            color: #40563b;
            font-weight: bold;
            text-decoration: none;
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            background: #e8f2e5;
            color: #3e6940;
            font-size: 14px;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-top: 7px;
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
                min-height: 260px;
                padding: 30px;
            }

            .left {
                padding: 40px 28px;
            }

            .logo {
                margin-bottom: 30px;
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

        <h1>Selamat Datang!</h1>
        <p class="subtitle">
            Masuk ke akunmu dan temukan ruang yang nyaman
            untuk meeting, berdiskusi, dan berkolaborasi.
        </p>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="error" style="margin-bottom: 15px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                       value="{{ old('email') }}"
                       placeholder="Masukkan email kamu"
                       required autofocus>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password"
                       placeholder="Masukkan password"
                       required>
            </div>

            <button type="submit" class="btn">Masuk ke RuangKita</button>
        </form>

        <div class="register-link">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>

    </div>

    <div class="right">
        <div class="right-content">
            <h2>Temukan ruang,<br>ciptakan ide.</h2>
            <p>
                Ruang yang tepat untuk setiap pertemuan.
                Jadikan setiap momen kolaborasi lebih nyaman dan produktif.
            </p>
        </div>
    </div>

</div>

</body>
</html>
