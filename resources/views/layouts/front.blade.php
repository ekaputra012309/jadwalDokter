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
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            position: relative;
            z-index: 0;
        }

        .bg-overlay-inside {
            position: absolute;
            inset: 0;
            background: url('{{ asset('img/banner.jpg') }}') no-repeat center center;
            background-size: cover;
            opacity: 0.2;
            z-index: 0;
        }

        .capture>*:not(.bg-overlay-inside) {
            position: relative;
            z-index: 1;
        }

        .capture {
            padding: 32px;
            background-color: white;
            /* optional, to prevent transparency */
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
            font-size: 4rem;
        }

        .siaga2 {
            font-family: 'Comic Sans MS', 'Comic Sans', cursive;
            color: #2a8870 !important;
            font-weight: bold;
            font-size: 4rem;
        }

        .siaga3 {
            color: #2a4988 !important;
            font-weight: bold;
            font-size: 4rem;
        }

        .text-primary {
            color: #2a4988 !important;
            font-weight: bold;
        }

        .btn-primary {
            background-color: #2a4988 !important;
            border-color: #2a4988 !important;
        }
    </style>
    @stack('styles')

</head>

<body class="d-flex flex-column">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
        <div class="container-fluid">
            <!-- Sidebar toggle on mobile -->
            <button class="btn btn-outline-secondary d-md-none" id="toggleSidebar">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Right side navbar (user + dark mode toggle) -->
            <div class="ms-auto d-flex align-items-center gap-2">
                <button id="download-btn" class="btn btn-primary">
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
    </nav>
    <div class="content-wrapper mt-navbar">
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
