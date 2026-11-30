<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RuangKita - Ubah Ruangan</title>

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

        .navbar {
            padding: 20px 7%;
            background: white;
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

        .container {
            width: 90%;
            max-width: 750px;
            margin: 45px auto;
        }

        .card {
            background: white;
            padding: 38px;
            border-radius: 18px;
            border: 1px solid #ecefe9;
            box-shadow: 0 5px 22px rgba(0,0,0,0.035);
        }

        h1 {
            margin-bottom: 10px;
            color: #315b43;
            font-size: 30px;
        }

        .subtitle {
            color: #7b827c;
            margin-bottom: 32px;
            line-height: 1.6;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: 600;
            font-size: 14px;
            color: #35483a;
        }

        input, textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dfe4dc;
            border-radius: 9px;
            font-size: 14px;
            background: #fff;
            color: #333;
            outline: none;
            transition: 0.2s;
        }

        input:focus, textarea:focus {
            border-color: #789278;
            box-shadow: 0 0 0 3px rgba(120,146,120,0.12);
        }

        textarea {
            resize: vertical;
        }

        input[type="file"] {
            padding: 10px;
            background: #fafbf9;
            cursor: pointer;
        }

        .hint {
            color: #888;
            font-size: 12px;
            margin-top: 7px;
            line-height: 1.5;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-top: 6px;
        }

        .image-box {
            width: 100%;
            height: 260px;
            border: 2px dashed #cbd6c8;
            border-radius: 12px;
            overflow: hidden;
            background: #f8faf7f;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }

        .image-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-placeholder {
            text-align: center;
            color: #839083;
            padding: 20px;
        }

        .image-placeholder .icon {
            font-size: 42px;
            margin-bottom: 10px;
        }

        .image-placeholder p {
            font-size: 13px;
            line-height: 1.6;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            padding: 13px 20px;
            border: none;
            border-radius: 9px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            text-align: center;
            font-size: 14px;
            transition: 0.2s;
        }

        .btn-primary {
            background: #315b43;
            color: white;
            flex: 1;
        }

        .btn-primary:hover {
            background: #244632;
        }

        .btn-secondary {
            background: #edf1ea;
            color: #49604d;
        }

        .btn-secondary:hover {
            background: #dfe8dc;
        }

        footer {
            text-align: center;
            padding: 30px;
            color: #999;
            font-size: 13px;
        }

        @media(max-width: 600px) {
            .container {
                margin: 25px auto;
            }

            .card {
                padding: 25px 20px;
            }

            h1 {
                font-size: 25px;
            }

            .image-box {
                height: 200px;
            }

            .buttons {
                flex-direction: column-reverse;
            }

            .btn-secondary {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="logo">Ruang<span>Kita.</span></div>
</nav>

<div class="container">
    <div class="card">

        <h1>Ubah Ruangan</h1>
        <p class="subtitle">
            Perbarui informasi ruangan agar data RuangKita selalu sesuai.
        </p>

        <form action="{{ route('rooms.update', $room->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <!-- FOTO RUANGAN -->
            <div class="form-group">
                <label>Foto Ruangan</label>

                <div class="image-box" id="image-preview">
                    @if($room->image)
                        <img id="preview-image"
                             src="{{ asset('storage/' . $room->image) }}"
                             alt="Foto {{ $room->name }}">
                    @else
                        <div class="image-placeholder" id="placeholder">
                            <div class="icon">📷</div>
                            <p>Belum ada foto ruangan.</p>
                            <p>Klik pilih file di bawah untuk menambahkan foto.</p>
                        </div>
                        <img id="preview-image" style="display:none;" alt="Preview foto ruangan">
                    @endif
                </div>

                <input type="file"
                       name="image"
                       id="image"
                       accept="image/png,image/jpeg,image/jpg,image/webp">

                <p class="hint">
                    Upload foto baru jika ingin mengganti foto lama.
                    JPG, JPEG, PNG, atau WEBP (maksimal 2 MB).
                </p>

                @error('image')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- NAMA RUANGAN -->
            <div class="form-group">
                <label>Nama Ruangan</label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $room->name) }}"
                       required>

                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- KAPASITAS -->
            <div class="form-group">
                <label>Kapasitas (Orang)</label>

                <input type="number"
                       name="capacity"
                       value="{{ old('capacity', $room->capacity) }}"
                       min="1"
                       required>

                @error('capacity')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- HARGA -->
            <div class="form-group">
                <label>Harga per Jam (Rp)</label>

                <input type="text"
                       name="price_per_hour"
                       id="price_per_hour"
                       value="{{ old('price_per_hour', number_format((float)$room->price_per_hour, 0, ',', '.')) }}"
                       placeholder="Contoh: 250.000"
                       inputmode="numeric"
                       required>

                <p class="hint">
                    Masukkan harga tanpa desimal. Contoh: 250.000
                </p>

                @error('price_per_hour')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- FASILITAS -->
            <div class="form-group">
                <label>Fasilitas</label>

                <input type="text"
                       name="facilities"
                       value="{{ old('facilities', is_array($room->facilities) ? implode(', ', $room->facilities) : '') }}"
                       placeholder="Contoh: AC, WiFi, Proyektor">

                <p class="hint">
                    Pisahkan setiap fasilitas menggunakan tanda koma.
                </p>

                @error('facilities')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- DESKRIPSI -->
            <div class="form-group">
                <label>Deskripsi</label>

                <textarea name="description"
                          rows="4"
                          placeholder="Jelaskan ruangan, suasana, atau kegunaan ruangan...">{{ old('description', $room->description) }}</textarea>

                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- BUTTON -->
            <div class="buttons">
                <a href="{{ route('rooms.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
</div>

<footer>
    &copy; {{ date('Y') }} RuangKita — Sistem Pemesanan Ruangan
</footer>

<script>
    // Preview foto ketika memilih foto baru
    document.getElementById('image').addEventListener('change', function(event) {
        const file = event.target.files[0];

        if (file) {
            const preview = document.getElementById('preview-image');
            const placeholder = document.getElementById('placeholder');

            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';

            if (placeholder) {
                placeholder.style.display = 'none';
            }
        }
    });

    // Format harga dengan titik pemisah ribuan
    const priceInput = document.getElementById('price_per_hour');

    function formatRupiahInput(value) {
        let number = value.replace(/\D/g, '');

        if (number === '') return '';

        return number.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    priceInput.addEventListener('input', function() {
        this.value = formatRupiahInput(this.value);
    });

    // Format harga saat halaman pertama kali dibuka
    priceInput.value = formatRupiahInput(priceInput.value);
</script>

</body>
</html>
