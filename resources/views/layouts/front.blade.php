<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Login')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/all.min.css') }}" rel="stylesheet">
    {{-- grid style --}}
    <script src="https://unpkg.com/masonry-layout@4/dist/masonry.pkgd.min.js"></script>
    {{-- roboto font --}}
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        html,
        body {
            height: auto !important;
            overflow-y: auto !important;
            margin: 0;
            padding: 0;
            /* overflow: hidden; */
            /* cegah scroll */
        }

        body {
            position: relative;
            z-index: 0;
        }

        .bg-overlay-inside {
            position: absolute;
            /* biar full layar, ga ikut konten */
            inset: 0;
            /* top:0; right:0; bottom:0; left:0 */
            background: url('{{ asset('img/banner.jpg') }}') no-repeat center center;
            background-size: cover;
            opacity: 0.2;
            z-index: 0;
        }

        .capture {
            min-height: 100vh;
            /* instead of fixed height */
            overflow-y: visible;
            /* allow vertical scroll */
            /* tinggi penuh layar */
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0 10px;
            /* tengah vertical di desktop */
        }

        @media (max-width: 768px) {
            .capture {
                align-items: flex-start !important;
                /* konten mulai dari atas */
                justify-content: flex-start !important;
                padding: 0 10px;
                overflow-y: auto;
                /* izinkan scroll vertical */
            }
        }

        .form-signin {
            max-width: 330px;
            padding: 1rem;
        }

        .mt-navbar {
            margin-top: 55px;
            /* adjust based on your navbar height */
        }

        .text-bg-primary {
            background-color: #2a4988 !important;
        }

        .siaga {
            font-family: 'Comic Sans MS', 'Comic Sans', cursive;
            color: #2a4988 !important;
            font-weight: bold;
            font-size: 3.2rem;
        }

        .siaga2 {
            font-family: 'Comic Sans MS', 'Comic Sans', cursive;
            color: #2a8870 !important;
            font-weight: bold;
            font-size: 3.2rem;
        }

        .siaga3 {
            color: #2a4988 !important;
            font-weight: bold;
            font-size: 3.2rem;
        }

        .text-primary {
            color: #2a4988 !important;
            font-weight: bold;
        }

        .btn-primary {
            background-color: #2a4988 !important;
            border-color: #2a4988 !important;
        }

        .jadwal-font-wrapper {
            font-family: 'Roboto', sans-serif;
        }

        @media (min-width: 1204px) {
            .jadwal-time-wrapper {
                width: 300px !important;
                flex: 0 0 300px !important;
            }

            span.tidak.fw-bold.text-muted {
                font-size: 0.8rem !important;
            }

            .jadwal-font-wrapper .fs-5 {
                font-size: 1.3rem !important;
            }

            .jadwal-font-wrapper .fs-4 {
                font-size: 1.4rem !important;
            }

            .jadwal-font-wrapper .card-header,
            .jadwal-font-wrapper .card-body {
                font-size: inherit;
            }

            .jadwal-font-wrapper .text-muted {
                font-size: 1.1rem;
            }

            .jadwal-font-wrapper .text-end,
            .jadwal-font-wrapper .text-center {
                font-size: 1.1rem;
            }
        }

        .refresh-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1050;
            /* above everything */
            font-size: 1.5rem;
        }

        .row>* {
            padding-right: calc(var(--bs-gutter-x) * 0.1) !important;
            padding-left: calc(var(--bs-gutter-x) * 0.1) !important;
        }

        .text-teal {
            color: rgb(18, 178, 241) !important;
        }

        .wrap-indent {
            width: 260px;
            display: inline-block;
            text-indent: -1.5em;
            padding-left: 1.5em;
            line-height: 1.4;
        }

        .doctor-info {
            line-height: 1.4;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .carousel-bg-wrapper {
            position: absolute;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            overflow: hidden;
            z-index: 0;
        }

        .carousel-bg {
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            filter: blur(10px);
            transform: scale(1.05);
            /* optional, to prevent blur edge gaps */
        }

        .carousel-overlay-dark {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
        }

        .carousel-item {

            /* Other Properties */
            /* transition: transform 0.3s ease-out; */
            transition: transform 2s ease, opacity .5s ease-out
        }

        .carousel-item .capture {
            position: relative;
            z-index: 1;
        }

        .capture>.d-flex {
            width: 100%;
            height: 100%;
        }
    </style>
    @stack('styles')

</head>

<body class="d-flex flex-column">
    <!-- Navbar -->
    {{-- <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
        <div class="container-fluid">
            <!-- Sidebar toggle on mobile -->
            <button class="btn btn-outline-secondary d-md-none" id="toggleSidebar">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Right side navbar (user + dark mode toggle) -->
            <div class="ms-auto d-flex align-items-center gap-2">
                <button id="download-btn" class="btn btn-primary d-none">
                    <i class="fas fa-download"></i> Download Jadwal as Image
                </button>
                <!-- User Dropdown -->
                <div class="dropdown">
                    <!-- Using a link instead of a button -->
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="{{ route('login') }}"><i class="fas fa-sign-in-alt me-2"></i>
                                Login</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav> --}}
    <div class="content-wrapper">
        <div class="container-fluid p-0">
            @yield('content')
        </div>
    </div>

    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>

    @if (session('toast'))
        <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100;">
            <div class="toast align-items-center text-white bg-{{ session('toast.type') ?? 'success' }} border-0"
                role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        {{ session('toast.message') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                        aria-label="Close"></button>
                </div>
            </div>
        </div>
    @endif

    <script>
        $(document).ready(function() {
            var $toastEl = $('.toast');
            if ($toastEl.length) {
                var toast = new bootstrap.Toast($toastEl[0]);
                toast.show();
            }
        });
    </script>
    <script>
        document.getElementById('download-btn')?.addEventListener('click', function() {
            const captureElement = document.querySelector('.capture');

            if (!captureElement) {
                alert('Elemen dengan class .capture tidak ditemukan.');
                return;
            }

            html2canvas(document.querySelector('.capture'), {
                scale: 2,
                useCORS: true
            }).then(canvas => {
                const link = document.createElement('a');
                const today = new Date();
                const formattedDate = today.toISOString().split('T')[0];
                link.download = `jadwal-dokter-${formattedDate}.png`;
                link.href = canvas.toDataURL('image/png');
                link.click();
            });

        });
    </script>

    <!-- Add this at the very bottom, before </body> -->
    @stack('scripts')

</body>

</html>
