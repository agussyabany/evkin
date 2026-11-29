<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tirtakencana Digital | Portal Sistem Informasi</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #102b50, #176b91);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .portal {
            width: 100%;
            max-width: 950px;
            text-align: center;
        }

        .brand {
            margin-bottom: 45px;
        }

        .brand img {
            width: 75px;
            margin-bottom: 15px;
        }

        .brand h1 {
            margin: 0;
            font-size: 28px;
            letter-spacing: 2px;
        }

        .brand p {
            color: #d4e7f2;
            margin-top: 10px;
        }

        .apps {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .app-card {
            background: #fff;
            color: #24364b;
            text-decoration: none;
            padding: 38px 25px;
            border-radius: 18px;
            transition: .25s;
            box-shadow: 0 12px 35px rgba(0, 0, 0, .15);
        }

        .app-card:hover {
            transform: translateY(-7px);
        }

        .app-icon {
            font-size: 42px;
            margin-bottom: 20px;
        }

        .sigma .app-icon {
            color: #2878dc;
        }

        .evkin .app-icon {
            color: #15966e;
        }

        .app-card h2 {
            margin: 0 0 12px;
            font-size: 25px;
        }

        .app-card p {
            color: #64748b;
            line-height: 1.6;
            min-height: 48px;
        }

        .app-button {
            display: inline-block;
            margin-top: 15px;
            padding: 12px 25px;
            color: white;
            background: #176b91;
            border-radius: 8px;
            font-weight: bold;
        }

        .footer {
            margin-top: 45px;
            color: #d4e7f2;
            font-size: 13px;
        }

        @media (max-width: 650px) {
            .apps {
                grid-template-columns: 1fr;
            }

            .brand h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>
    <main class="portal">

        <div class="brand">
            <img src="{{ asset('assets/dist/img/logo.png') }}" alt="Logo Perumdam Tirta Kencana">

            <h1>PERUMDA TIRTA KENCANA KOTA SAMARINDA</h1>

            <p>Portal Sistem Informasi Terintegrasi</p>
        </div>

        <div class="apps">

            {{-- APLIKASI SIGMA --}}
            @if (
                !auth()->check() ||
                    auth()->user()->hasAnyRole(['ipa', 'gudang', 'agus']))
                <a href="{{ auth()->check() ? route('sigma.dashboard') : route('sigma.login') }}"
                    class="app-card sigma">

                    <div class="app-icon">
                        <i class="fa-solid fa-warehouse"></i>
                    </div>

                    <h2>SIGMA</h2>

                    <p>
                        Sistem Informasi Gudang
                        <br>
                        Bahan Kimia IPA
                    </p>

                    <span class="app-button">
                        {{ auth()->check() ? 'Buka SIGMA' : 'Masuk SIGMA' }}
                        <i class="fa-solid fa-arrow-right"></i>
                    </span>
                </a>
            @else
                <div class="app-card sigma" style="opacity:.55; cursor:not-allowed;">
                    <div class="app-icon">
                        <i class="fa-solid fa-warehouse"></i>
                    </div>
                    <h2>SIGMA</h2>
                    <p>
                        Sistem Informasi Gudang
                        <br>
                        Bahan Kimia IPA
                    </p>
                    <span class="app-button">Tidak Memiliki Akses</span>
                </div>
            @endif

            {{-- APLIKASI EVKIN --}}
            @if (
                !auth()->check() ||
                    auth()->user()->hasAnyRole(['spi', 'agus']))
                <a href="{{ auth()->check() ? route('evkin.dashboard') : route('evkin.login') }}"
                    class="app-card evkin">

                    <div class="app-icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>

                    <h2>EVKIN</h2>

                    <p>
                        Sistem Informasi
                        <br>
                        Evaluasi Kinerja
                    </p>

                    <span class="app-button">
                        {{ auth()->check() ? 'Buka EVKIN' : 'Masuk EVKIN' }}
                        <i class="fa-solid fa-arrow-right"></i>
                    </span>
                </a>
            @else
                <div class="app-card evkin" style="opacity:.55; cursor:not-allowed;">
                    <div class="app-icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <h2>EVKIN</h2>
                    <p>
                        Sistem Informasi
                        <br>
                        Evaluasi Kinerja
                    </p>
                    <span class="app-button">Tidak Memiliki Akses</span>
                </div>
            @endif

        </div>

        <div class="footer">
            &copy; {{ date('Y') }} Perumda Tirta Kencana Kota Samarinda
        </div>

    </main>
</body>

</html>
