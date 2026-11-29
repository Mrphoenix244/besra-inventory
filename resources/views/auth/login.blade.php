<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Masuk — PT Besra Utama Sinaran</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body class="login-page">

<div class="login-shell">

    {{-- =====================================================
         PANEL KIRI / BRANDING
    ====================================================== --}}
    <section class="login-cover">

        <div class="login-cover-content">

            {{-- LOGO PERUSAHAAN --}}
            <div class="brand-logo-wrapper">
                <img
                    src="{{ asset('images/logo-company.png') }}"
                    alt="Logo PT Besra Utama Sinaran"
                    class="brand-logo"
                >
            </div>

            <div class="brand-label">
                SISTEM INFORMASI INVENTORY GUDANG
            </div>

            {{-- TULISAN BERJALAN --}}
            <div class="running-text-wrapper">
                <div class="running-text">
                    <span>Persediaan tertib.</span>
                    <strong>Keputusan lebih cepat.</strong>
                </div>
            </div>

            <p class="cover-description">
                Sistem informasi inventory gudang terintegrasi untuk membantu
                pengelolaan barang masuk, barang keluar, monitoring stok,
                riwayat transaksi, dan laporan persediaan
                PT Besra Utama Sinaran.
            </p>

            <div class="cover-features">

                <div class="feature-item">
                    <span class="feature-icon">✓</span>
                    <span>Monitoring stok secara terpusat</span>
                </div>

                <div class="feature-item">
                    <span class="feature-icon">✓</span>
                    <span>Pengelolaan barang masuk dan barang keluar</span>
                </div>

                <div class="feature-item">
                    <span class="feature-icon">✓</span>
                    <span>Riwayat transaksi dapat ditelusuri</span>
                </div>

            </div>

        </div>

        <div class="cover-footer">
            PT Besra Utama Sinaran
            &nbsp; • &nbsp;
            Sistem Inventory Gudang
        </div>

    </section>


    {{-- =====================================================
         PANEL KANAN / LOGIN
    ====================================================== --}}
    <section class="login-panel">

        <div class="login-card">

            {{-- LOGO MOBILE --}}
            <div class="mobile-logo">
                <img
                    src="{{ asset('images/logo-company.png') }}"
                    alt="Logo PT Besra Utama Sinaran"
                >
            </div>

            <div class="login-heading">

                <span class="login-eyebrow">
                    BESRA UTAMA SINARAN
                </span>

                <h1 class="login-title">
                    Selamat datang
                </h1>

                <p class="login-subtitle">
                    Masuk menggunakan akun yang telah diberikan oleh administrator.
                </p>

            </div>


            {{-- =====================================================
                 ERROR MESSAGE
            ====================================================== --}}
            @if($errors->any())
                <div class="alert alert-danger login-alert">

                    <span class="alert-icon">!</span>

                    <div class="alert-content">
                        <strong>Login gagal</strong>
                        <p>{{ $errors->first() }}</p>
                    </div>

                </div>
            @endif


            {{-- =====================================================
                 LOGIN FORM
            ====================================================== --}}
            <form
                method="POST"
                action="{{ route('login.store') }}"
                data-loading
                class="login-form"
            >

                @csrf


                {{-- EMAIL --}}
                <div class="form-group">

                    <label for="email" class="label required">
                        Email
                    </label>

                    <div class="login-input-wrapper">

                        <span class="login-input-icon">

                            <svg
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <rect
                                    x="3"
                                    y="5"
                                    width="18"
                                    height="14"
                                    rx="2"
                                ></rect>

                                <path
                                    d="M3 7l9 6 9-6"
                                ></path>
                            </svg>

                        </span>

                        <input
                            id="email"
                            class="input login-input"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@perusahaan.com"
                            required
                            autofocus
                            autocomplete="email"
                        >

                    </div>

                </div>


                {{-- PASSWORD --}}
                <div class="form-group">

                    <label for="password" class="label required">
                        Kata sandi
                    </label>

                    <div class="login-input-wrapper">

                        <span class="login-input-icon">

                            <svg
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <rect
                                    x="5"
                                    y="10"
                                    width="14"
                                    height="10"
                                    rx="2"
                                ></rect>

                                <path
                                    d="M8 10V7a4 4 0 0 1 8 0v3"
                                ></path>
                            </svg>

                        </span>

                        <input
                            id="password"
                            class="input login-input login-password-input"
                            type="password"
                            name="password"
                            placeholder="Masukkan kata sandi"
                            required
                            autocomplete="current-password"
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            id="togglePassword"
                            aria-label="Tampilkan kata sandi"
                            aria-pressed="false"
                        >

                            <svg
                                class="eye-open"
                                id="eyeIcon"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path
                                    d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"
                                ></path>

                                <circle
                                    cx="12"
                                    cy="12"
                                    r="3"
                                ></circle>
                            </svg>

                        </button>

                    </div>

                </div>


                {{-- REMEMBER --}}
                <div class="login-options">

                    <label class="remember-control">

                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                        >

                        <span>Ingat saya</span>

                    </label>

                    <span class="secure-login">
                        Akses aman
                    </span>

                </div>


                {{-- BUTTON --}}
                <button
                    class="btn btn-primary login-button"
                    type="submit"
                >
                    <span>Masuk ke Sistem</span>
                    <span class="button-arrow">→</span>
                </button>

            </form>


            {{-- =====================================================
                 FOOTER
            ====================================================== --}}
            <div class="login-footer">

                <div class="footer-divider"></div>

                <p>
                    Sistem Informasi Inventory Gudang
                    <br>
                    PT Besra Utama Sinaran
                </p>

                <span>
                    Developed by Michael Leonard · 2026
                </span>

            </div>

        </div>

    </section>

</div>


<script src="{{ asset('js/app.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const passwordInput =
        document.getElementById('password');

    const toggleButton =
        document.getElementById('togglePassword');

    if (!passwordInput || !toggleButton) {
        return;
    }

    toggleButton.addEventListener('click', function () {

        const isHidden =
            passwordInput.type === 'password';

        passwordInput.type =
            isHidden ? 'text' : 'password';

        toggleButton.setAttribute(
            'aria-label',
            isHidden
                ? 'Sembunyikan kata sandi'
                : 'Tampilkan kata sandi'
        );

        toggleButton.setAttribute(
            'aria-pressed',
            isHidden ? 'true' : 'false'
        );

        toggleButton.classList.toggle(
            'active',
            isHidden
        );

    });

});
</script>

</body>
</html>