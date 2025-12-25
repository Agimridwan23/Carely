{{-- HEADER NAVBAR --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Carely')</title>
    {{-- TAMBAHKAN INI UNTUK PWA --}}
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#007bff">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Donasi">
    <link rel="apple-touch-icon" href="/images/icons/icon-192x192.png">

    {{-- CSS lainnya --}}
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
    <!-- ... -->
    <!-- Favicon dengan berbagai ukuran -->
    {{-- <link rel="icon" type="image/png" sizes="16x16" href="/images/layout/ikon-logo.png"> --}}
    <link rel="icon" type="image/png" sizes="32x32" href="/images/layout/ikon-logo.png">
    {{-- <link rel="icon" type="image/png" sizes="64x64" href="/images/layout/ikon-logo.png"> --}}

    <!-- Untuk Apple devices (iOS) -->
    <link rel="apple-touch-icon" sizes="180x180" href="/images/layout/ikon-logo.png">

    <!-- Fallback -->
    <link rel="shortcut icon" href="/images/layout/ikon-logo.png">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
</head>

{{-- REGISTER SERVICE WORKER --}}
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then((registration) => {
                        console.log('✅ Service Worker registered:', registration.scope);

                        // Request notification permission
                        if ('Notification' in window && 'PushManager' in window) {
                            Notification.requestPermission().then((permission) => {
                                if (permission === 'granted') {
                                    console.log('✅ Notification permission granted');
                                }
                            });
                        }
                    })
                    .catch((error) => {
                        console.log('❌ Service Worker registration failed:', error);
                    });
            });
        }

        // Install button prompt
        let deferredPrompt;
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;

            // Show install button (opsional)
            const installBtn = document.getElementById('install-btn');
            if (installBtn) {
                installBtn.style.display = 'block';
                installBtn.addEventListener('click', () => {
                    deferredPrompt.prompt();
                    deferredPrompt.userChoice.then((choiceResult) => {
                        if (choiceResult.outcome === 'accepted') {
                            console.log('User accepted the install prompt');
                        }
                        deferredPrompt = null;
                    });
                });
            }
        });

        // Test Push Notification (setelah 5 detik)
        setTimeout(() => {
            if ('serviceWorker' in navigator && 'Notification' in window) {
                navigator.serviceWorker.ready.then((registration) => {
                    if (Notification.permission === 'granted') {
                        registration.showNotification('Selamat Datang!', {
                            body: 'Terima kasih telah menggunakan aplikasi Donasi Online',
                            icon: '/images/icons/icon-192x192.png',
                            badge: '/images/icons/icon-72x72.png',
                            vibrate: [200, 100, 200]
                        });
                    }
                });
            }
        }, 5000);
    </script>

</body>

<body>
    <nav class="navbar navbar-expand-lg fixed-top navbar-light bg-light">
        <a class="navbar-brand" href="/"><img src="/images/layout/main-logo.png"/></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/donasi">Donasi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/donatur">List Donatur</a>
                </li>

                @if (Auth::check())
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fa-solid fa-user"></i> {{ ucwords(Auth::user()->username) }}
                        </a>

                        <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                            @if (Auth::user()->jenisAkun === 'admin')
                                <a class="dropdown-item" href="/dashboard">Donatur</a>
                                <a class="dropdown-item" href="{{ route('campaigns.index') }}">Campaign</a>
                            @endif
                            <a class="dropdown-item" href="/session/logout">Logout</a>
                        </div>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="/session"><i class="fa-solid fa-right-to-bracket"></i>Login</a>
                    </li>
                @endif
            </ul>
        </div>
    </nav>

    {{-- MODAL PEMBERITAHUAN --}}
    @if (session('error'))
        <div class="modal fade" id="errorModalCenter" tabindex="-1" role="dialog"
            aria-labelledby="errorModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="errorModalCenterTitle"> {{ session('errorHeader') }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        {{ session('error') }}
                    </div>
                    <div class="modal-footer">
                        {{-- @if (!Auth::check())
                            <a href="/session" class="btn btn-primary">Login</a>
                        @endif --}}
                        @if (Auth::check() && Auth::user()->jenisAkun === 'guest')
                            <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
                        @else
                            <a href="/session" class="btn btn-primary">Login</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- AKHIR MODAL PEMBERITAHUAN --}}

    {{-- KONTEN --}}
    @yield('content')

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if (session('error'))
                $('#errorModalCenter').modal('show');
            @endif
        });
    </script>
</body>

</html>
<style>
    .navbar {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        padding: 0.5rem 1rem;
        height: 90px;
        display: flex;
        align-items: center;
        background-color: #f8f9fa !important;
        z-index: 1030;
        border-bottom: 1px solid #dee2e6;
    }

    body {
        padding-top: 100px;
        font-family: "Poppins", sans-serif;
        color: #343434;
        background-color: #f2f2f2;
    }

    .navbar-brand {
        display: flex;
        align-items: center;
        height: 100%;
    }

    .navbar-brand img {
        height: 210px;
        width: auto;
        margin-left: 20px;
        margin-top: -60px;
        margin-bottom: -60px;
    }

    .navbar-nav .nav-link {
        margin-right: 30px;
    }

    .fa-right-to-bracket {
        font-size: 0.9em;
        margin-right: 0.5rem;
    }

    .fa-user {
        font-size: 0.8em;
        margin-right: 0.4rem;
    }

    .modal-content {
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.096), 0 6px 20px rgba(0, 0, 0, 0.096);
    }

    /* Fix untuk dropdown mobile menu */
    .navbar-collapse {
        background-color: #f8f9fa !important;
        padding: 1rem;
        margin-top: 0.5rem;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    @media (max-width: 991px) {
        .navbar-collapse {
            background-color: #ffffff !important;
            margin-top: 10px;
        }
    }

    /* Responsif untuk mobile */
    @media (max-width: 768px) {
        .navbar {
            height: 70px;
        }

        .navbar-brand img {
            height: 120px;
            margin-left: 10px;
            margin-top: -25px;
            margin-bottom: -25px;
        }

        body {
            padding-top: 80px;
        }
    }
</style>
