<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'CORE — Computer Hardware Store')</title>

    <meta
        name="description"
        content="@yield('meta_description', 'Temukan kebutuhan komputer dan hardware di CORE.')"
    >

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <style>
        :root {
            --core-dark: #111317;
            --core-dark-surface: #1b1f26;
            --core-slate: #f8fafc;
            --core-border: #e2e8f0;
            --core-text: #0f172a;
            --core-muted: #64748b;
        }

        html {
            scroll-behavior: smooth;
        }

        html,
        body {
            min-height: 100%;
            margin: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--core-text);
            background-color: var(--core-slate);
            -webkit-font-smoothing: antialiased;
        }

        #main-content {
            flex: 1 0 auto;
        }

        #lokasi,
        #kontak {
            scroll-margin-top: 85px;
        }

        #kontak {
            flex-shrink: 0;
            margin-top: 0 !important;
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    @include('components.navbar')

    <main id="main-content">
        @yield('content')
    </main>

    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1080;">
        <div
            id="coreToast"
            class="toast align-items-center text-bg-dark border-0 shadow-lg"
            role="alert"
            aria-live="assertive"
            aria-atomic="true"
        >
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2" id="coreToastBody">
                    <i class="bi bi-check-circle-fill text-success"></i>
                    <span>Berhasil ditambahkan ke keranjang.</span>
                </div>
                <button
                    type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"
                    aria-label="Tutup"
                ></button>
            </div>
        </div>
    </div>

    @include('components.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>