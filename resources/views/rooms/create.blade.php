<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RuangKita - Tambah Ruangan</title>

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
            background: #f8f9f6;
            padding: 12px;
            cursor: pointer;
        }

        input[type="file"]::file-selector-button {
            background: #315b43;
            color: white;
            border: none;
            padding: 9px 13px;
            border-radius: 6px;
            margin-right: 12px;
            cursor: pointer;
        }

        .hint {
            color: #888;
            font-size: 12px;
            margin-top: 7px;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-top: 6px;
        }

        /* IMAGE PREVIEW */
        .image-preview {
            width: 100%;
            height: 250px;
            border: 2px dashed #d5ddd2;
            border-radius: 12px;
            background: #f8faf7;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            margin-bottom: 12px;
        }

        .image-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        .preview-placeholder {
            text-align: center;
            color: #91a18e;
            padding: 20px;
        }

        .preview-placeholder .icon {
            font-size: 45px;
            margin-bottom: 10px;
        }

        .preview-placeholder p {
            font-size: 13px;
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

            .buttons {
                flex-direction: column-reverse;
            }

            .btn-secondary {
                width: 100%;
            }

            .image-preview {
                height: 200px;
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

        <h1>Tambah Ruangan Baru</h1>
        <p class="subtitle">Lengkapi informasi dan foto ruangan untuk menambah daftar ruang meeting RuangKita.</p>

        <form action="{{ route('rooms.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Nama Ruangan</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       placeholder="Contoh: Ruang Meeting A" required>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- FOTO RUANGAN -->
            <div class="form-group">
                <label>Foto Ruangan</label>

                <div class="image-preview" id="imagePreview">
                    <img id="previewImage" src="#" alt="Preview Foto Ruangan">

                    <div class="preview-placeholder" id="previewPlaceholder">
                        <div class="icon">📷</div>
                        <p>Preview foto ruangan akan muncul di sini</p>
                    </div>
                </div>

                <input type="file" name="image" id="imageInput"
                       accept="image/jpeg,image/png,image/webp" required>

                <p class="hint">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</p>

                @error('image')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Kapasitas (Orang)</label>
                <input type="number" name="capacity" value="{{ old('capacity') }}"
                       placeholder="Contoh: 10" min="1" required>
                @error('capacity')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Harga per Jam (Rp)</label>
                <input type="text" name="price_per_hour" id="price_per_hour"
                       value="{{ old('price_per_hour') }}"
                       placeholder="Contoh: 250.000" required>
                <p class="hint">Masukkan harga dalam Rupiah. Contoh: 250.000</p>
                @error('price_per_hour')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Fasilitas</label>
                <input type="text" name="facilities" value="{{ old('facilities') }}"
                       placeholder="Contoh: WiFi, Proyektor, AC">
                <p class="hint">Pisahkan setiap fasilitas menggunakan tanda koma.</p>
                @error('facilities')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" rows="4"
                          placeholder="Jelaskan ruangan, suasana, atau kegunaan ruangan...">{{ old('description') }}</textarea>
                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="buttons">
                <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Ruangan</button>
            </div>

        </form>

    </div>
</div>

<footer>
    &copy; {{ date('Y') }} RuangKita — Sistem Pemesanan Ruangan
</footer>

<script>
    const imageInput = document.getElementById('imageInput');
    const previewImage = document.getElementById('previewImage');
    const previewPlaceholder = document.getElementById('previewPlaceholder');

    imageInput.addEventListener('change', function(event) {
        const file = event.target.files[0];

        if (file) {
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2 MB.');
                imageInput.value = '';
                previewImage.style.display = 'none';
                previewPlaceholder.style.display = 'block';
                return;
            }

            previewImage.src = URL.createObjectURL(file);
            previewImage.style.display = 'block';
            previewPlaceholder.style.display = 'none';
        } else {
            previewImage.style.display = 'none';
            previewPlaceholder.style.display = 'block';
        }
    });

    // Format harga ke Rupiah dengan pemisah ribuan
    const priceInput = document.getElementById('price_per_hour');

    // Format nilai lama jika form dibuka kembali setelah validasi gagal
    if (priceInput.value) {
        const initialPrice = priceInput.value.replace(/\D/g, '');
        priceInput.value = initialPrice ? new Intl.NumberFormat('id-ID').format(initialPrice) : '';
    }

    priceInput.addEventListener('input', function() {
        const value = this.value.replace(/\D/g, '');
        this.value = value ? new Intl.NumberFormat('id-ID').format(value) : '';
    });
</script>

</body>
</html>
