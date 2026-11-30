<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RuangKita - Pengelolaan Ruangan</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f5f6f2;
            color: #28382d;
        }

        /* NAVBAR */
        .navbar {
            padding: 20px 7%;
            background: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e9ece6;
        }

        .logo {
            font-size: 26px;
            font-weight: 700;
            color: #315b43;
            letter-spacing: -1px;
        }

        .logo span {
            color: #91a889;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .nav-label {
            color: #68766b;
            font-size: 14px;
        }

        .navbar form {
            margin: 0;
        }

        /* CONTAINER */
        .container {
            width: 86%;
            max-width: 1250px;
            margin: 45px auto;
        }

        /* HERO */
        .hero {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 35px;
        }

        .hero h1 {
            font-size: 35px;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: -1px;
        }

        .hero p {
            color: #7b827c;
            line-height: 1.6;
            font-size: 15px;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            border: none;
            padding: 13px 20px;
            border-radius: 9px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: 0.2s;
        }

        .btn-primary {
            background: #315b43;
            color: white;
        }

        .btn-primary:hover {
            background: #244632;
            transform: translateY(-1px);
        }

        .btn-edit {
            background: #edf2e9;
            color: #315b43;
        }

        .btn-edit:hover {
            background: #dce7d8;
        }

        .btn-delete {
            background: #faeaea;
            color: #b74242;
        }

        .btn-delete:hover {
            background: #f5dada;
        }

        /* ALERT */
        .alert {
            padding: 15px 18px;
            margin-bottom: 22px;
            border-radius: 10px;
            background: #e6f4e8;
            color: #2d7140;
            font-size: 14px;
        }

        .alert-error {
            background: #fbeaea;
            color: #b74242;
        }

        /* ROOM GRID */
        .room-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .room-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #ecefe9;
            box-shadow: 0 5px 22px rgba(0,0,0,0.035);
            transition: 0.25s;
        }

        .room-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 28px rgba(0,0,0,0.07);
        }

        /* ROOM IMAGE */
        .room-banner {
            height: 230px;
            overflow: hidden;
            background: #e1e9dc;
        }

        .room-banner img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            transition: transform 0.4s;
        }

        .room-card:hover .room-banner img {
            transform: scale(1.04);
        }

        .room-content {
            padding: 23px;
        }

        .room-content h3 {
            font-size: 21px;
            margin-bottom: 10px;
            color: #2d4133;
        }

        .description {
            color: #7a807a;
            font-size: 14px;
            line-height: 1.7;
            min-height: 48px;
        }

        .room-info {
            margin: 18px 0;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            font-size: 13px;
            color: #68766b;
        }

        /* DECIMAL PRICE */
        .price {
            font-size: 22px;
            font-weight: 700;
            color: #315b43;
            margin-bottom: 17px;
        }

        .price small {
            font-size: 12px;
            font-weight: normal;
            color: #888;
        }

        .facilities {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 20px;
        }

        .facility {
            background: #f1f4ed;
            color: #55715a;
            border-radius: 20px;
            padding: 7px 11px;
            font-size: 12px;
        }

        /* ACTION BUTTONS */
        .actions {
            display: flex;
            gap: 10px;
        }

        .actions .btn {
            flex: 1;
            text-align: center;
        }

        .actions form {
            flex: 1;
        }

        .actions form button {
            width: 100%;
        }

        /* EMPTY STATE */
        .empty {
            background: white;
            border-radius: 16px;
            padding: 70px 20px;
            text-align: center;
            color: #777;
            grid-column: 1 / -1;
            border: 1px solid #ecefe9;
        }

        .empty h3 {
            color: #315b43;
            margin-bottom: 10px;
            font-size: 22px;
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 35px;
            color: #999;
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .room-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .container {
                width: 92%;
                margin: 30px auto;
            }

            .hero {
                align-items: flex-start;
                flex-direction: column;
            }

            .hero h1 {
                font-size: 29px;
            }

            .room-grid {
                grid-template-columns: 1fr;
            }

            .navbar {
                padding: 18px 5%;
            }

            .nav-right {
                gap: 10px;
            }

            .nav-label {
                font-size: 12px;
            }

            .logo {
                font-size: 22px;
            }

            .room-banner {
                height: 210px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="logo">Ruang<span>Kita.</span></div>

    <div class="nav-right">
        <div class="nav-label">
            Halo, {{ Auth::user()->name }} 👋
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-delete">
                Keluar
            </button>
        </form>
    </div>
</nav>

<div class="container">

    <div class="hero">
        <div>
            <h1>Daftar Ruangan</h1>
            <p>Temukan dan kelola ruang meeting sesuai kebutuhanmu.</p>
        </div>

        <a href="{{ route('rooms.create') }}" class="btn btn-primary">
            + Tambah Ruangan
        </a>
    </div>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($rooms->count() > 0)

        <div class="room-grid">

            @foreach($rooms as $room)

                <div class="room-card">

                    <div class="room-banner">
                        @if($room->image)
                            <img
                                src="{{ asset('storage/' . $room->image) }}"
                                alt="Foto {{ $room->name }}"
                            >
                        @else
                            <div style="height:100%; display:flex; align-items:center; justify-content:center; color:#91a18e; font-size:48px;">📷</div>
                        @endif
                    </div>

                    <div class="room-content">

                        <h3>{{ $room->name }}</h3>

                        <p class="description">
                            {{ $room->description ?: 'Ruangan nyaman untuk meeting dan berkolaborasi.' }}
                        </p>

                        <div class="room-info">
                            <span>👥 {{ $room->capacity }} Orang</span>
                            <span>🕒 08.00 - 21.00</span>
                        </div>

                        <div class="price">
                            Rp {{ number_format((float) $room->price_per_hour, 2, ',', '.') }}
                            <small>/ jam</small>
                        </div>

                        <div class="facilities">
                            @foreach($room->facilities ?? [] as $facility)
                                <span class="facility">{{ $facility }}</span>
                            @endforeach
                        </div>

                        <div class="actions">

                            <a href="{{ route('rooms.edit', $room->id) }}"
                               class="btn btn-edit">
                                Ubah
                            </a>

                            <form action="{{ route('rooms.destroy', $room->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Apakah kamu yakin ingin menghapus ruangan ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-delete">
                                    Hapus
                                </button>
                            </form>

                        </div>

                    </div>
                </div>

            @endforeach

        </div>

    @else

        <div class="room-grid">
            <div class="empty">
                <h3>Belum ada ruangan tersedia</h3>
                <p>Tambahkan ruangan pertamamu untuk mulai mengelola ruang meeting.</p>

                <br>

                <a href="{{ route('rooms.create') }}" class="btn btn-primary">
                    Tambah Ruangan Pertama
                </a>
            </div>
        </div>

    @endif

</div>

<footer>
    &copy; {{ date('Y') }} RuangKita — Sistem Pemesanan Ruangan
</footer>

</body>
</html>
