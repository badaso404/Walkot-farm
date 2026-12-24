
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="referrer" content="no-referrer">

    <title>
        <?php echo e($mode === 'reset' ? 'Reset Password' : 'Lupa Password'); ?>

        | Walkot Farm
    </title>

    <style>
        /* =====================================
           GLOBAL RESET
        ===================================== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --green-primary: #17664e;
            --green-dark: #10543f;
            --background: #f3f5f4;
            --text-primary: #202d27;
            --text-secondary: #707a74;
            --border: #c7ceca;
            --white: #ffffff;
        }

        html, body {
            width: 100%;
            min-height: 100%;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--background);
            color: #26332d;
        }

        a {
            text-decoration: none;
        }

        input, button {
            font: inherit;
        }

        /* =====================================
           MAIN LAYOUT
           SAMA DENGAN LOGIN
        ===================================== */
        .auth-page {
            display: grid;
            grid-template-columns: 52.4% 47.6%;

            width: 100%;
            min-height: 100vh;
            min-height: 100dvh;
        }

        /* =====================================
           LEFT GREEN PANEL
           SAMA DENGAN LOGIN
        ===================================== */
        .brand-panel {
            position: relative;

            min-width: 0;
            min-height: 100vh;
            min-height: 100dvh;

            display: flex;
            flex-direction: column;

            padding: 60px;

            color: white;
            background-color: #075b43;

            background-image:
                linear-gradient(
                    90deg,
                    rgba(0, 73, 53, .88),
                    rgba(0, 73, 53, .68)
                ),
                url("<?php echo e(asset('images/login-bg.jpg')); ?>");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            border-radius: 0 0 45px 0;
        }

        /* =====================================
           LOGO PEMKOT
           CONTAINER TRANSPARAN
        ===================================== */
        .brand-logo {
            width: 180px;
            height: 180px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: transparent !important;
            border: none !important;
            border-radius: 0;
            box-shadow: none !important;

            overflow: visible;
            flex-shrink: 0;
        }

        .brand-logo img {
            width: 100%;
            height: 100%;

            display: block;

            object-fit: contain;
            object-position: center;

            padding: 0;

            background: transparent;
            border: none;
            box-shadow: none;
        }

        .logo-placeholder {
            width: 100%;
            height: 100%;

            display: flex;
            align-items: center;
            justify-content: center;

            background: transparent;
            border: none;

            color: white;
            font-size: 14px;
            text-align: center;
        }

        /* =====================================
           BRAND DESCRIPTION
           SAMA DENGAN LOGIN
        ===================================== */
        .brand-copy {
            margin-top: auto;
            margin-bottom: auto;

            padding-top: 55px;
            padding-bottom: 40px;
        }

        .brand-copy h1 {
            font-size: clamp(32px, 3.3vw, 54px);
            line-height: 1.17;
            font-weight: 700;

            margin-bottom: 25px;
        }

        .brand-copy p {
            max-width: 510px;

            font-size: 20px;
            line-height: 1.6;
        }

        .brand-footer {
            font-size: 15px;
            color: rgba(255,255,255,.9);
        }

        /* =====================================
           RIGHT PANEL
        ===================================== */
        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;

            min-width: 0;
            padding: 45px;

            background: var(--background);
        }

        /* =====================================
           RESET CARD
           SAMA DENGAN LOGIN
        ===================================== */
        .auth-card {
            width: 100%;
            max-width: 476px;

            padding: 44px 40px 48px;

            background: var(--white);

            border: 1px solid #e1e6e3;
            border-radius: 20px;

            box-shadow: 0 3px 12px rgba(0,0,0,.025);
        }

        .auth-title {
            font-size: 32px;
            font-weight: 700;

            margin-bottom: 10px;
            color: var(--text-primary);
        }

        .auth-description {
            font-size: 16px;
            line-height: 1.5;

            color: var(--text-secondary);
            margin-bottom: 32px;
        }

        /* =====================================
           FORM INPUT
        ===================================== */
        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;

            font-size: 15px;
            font-weight: 600;

            margin-bottom: 9px;
        }

        .form-control {
            width: 100%;
            height: 58px;

            padding: 0 16px;

            border: 1px solid var(--border);
            border-radius: 12px;

            outline: none;

            font-size: 16px;
            color: #26332d;

            background: white;

            transition: .2s;
        }

        .form-control:focus {
            border-color: var(--green-primary);
            box-shadow: 0 0 0 3px rgba(23,102,78,.10);
        }

        .form-control::placeholder {
            color: #929a95;
        }

        .form-control.is-invalid {
            border-color: #d64545;
        }

        .field-error {
            display: block;

            margin-top: 6px;

            color: #b42318;
            font-size: 12px;
            line-height: 1.5;
        }

        .password-hint {
            display: block;

            margin-top: 7px;

            color: var(--text-secondary);
            font-size: 12px;
            line-height: 1.5;
        }

        /* =====================================
           SUBMIT BUTTON
           SAMA DENGAN LOGIN
        ===================================== */
        .submit-button {
            width: 100%;
            min-height: 60px;

            padding: 12px 15px;

            border: none;
            border-radius: 11px;

            background: var(--green-primary);
            color: white;

            font-size: 17px;
            font-weight: 700;

            cursor: pointer;
            transition: .2s;
        }

        .submit-button:hover {
            background: var(--green-dark);
        }

        .submit-button:focus-visible {
            outline: 3px solid #8ac4af;
            outline-offset: 3px;
        }

        /* =====================================
           BACK TO LOGIN
        ===================================== */
        .back-link {
            display: flex;
            align-items: center;
            justify-content: center;

            gap: 8px;
            margin-top: 28px;

            color: var(--green-primary);
            font-size: 14px;
            font-weight: 600;
        }

        .back-link svg {
            width: 16px;
            height: 16px;

            fill: none;
            stroke: currentColor;

            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        /* =====================================
           ALERT NOTIFICATION
        ===================================== */
        .alert-success {
            padding: 12px 14px;
            margin-bottom: 20px;

            background: #e9f7ee;
            border: 1px solid #c6e8d1;
            border-radius: 8px;

            color: var(--green-primary);
            font-size: 13px;
            line-height: 1.5;
        }

        .alert-error {
            padding: 12px 14px;
            margin-bottom: 20px;

            background: #fff0f0;
            border: 1px solid #f0cccc;
            border-radius: 8px;

            color: #b42318;
            font-size: 13px;
            line-height: 1.5;
        }

        /* =====================================
           TABLET RESPONSIVE
        ===================================== */
        @media (max-width: 900px) {
            .auth-page {
                grid-template-columns: 45% 55%;
            }

            .brand-panel {
                padding: 35px;
            }

            .brand-logo {
                width: 150px;
                height: 150px;
            }

            .brand-copy h1 {
                font-size: 34px;
            }

            .brand-copy p {
                font-size: 16px;
            }

            .form-panel {
                padding: 25px;
            }

            .auth-card {
                padding: 35px 28px;
            }
        }

        /* =====================================
           MOBILE RESPONSIVE
        ===================================== */
        @media (max-width: 600px) {
            .auth-page {
                display: flex;
                flex-direction: column;

                min-height: 100vh;
                min-height: 100dvh;
            }

            .brand-panel {
                min-height: 290px;
                padding: 25px;

                border-radius: 0;
            }

            .brand-logo {
                width: 78px;
                height: 78px;
            }

            .brand-copy {
                margin-top: 28px;
                margin-bottom: 0;
                padding: 0;
            }

            .brand-copy h1 {
                font-size: 28px;
                margin-bottom: 10px;
            }

            .brand-copy p {
                font-size: 14px;
                line-height: 1.5;
            }

            .brand-footer {
                display: none;
            }

            .form-panel {
                flex: 1;
                align-items: flex-start;
                padding: 30px 18px;
            }

            .auth-card {
                max-width: 450px;
                padding: 30px 23px;
                border-radius: 15px;
            }

            .auth-title {
                font-size: 27px;
            }

            .auth-description {
                font-size: 14px;
                margin-bottom: 25px;
            }

            .form-control {
                height: 52px;
                font-size: 14px;
            }

            .submit-button {
                min-height: 53px;
                font-size: 16px;
            }

            .back-link {
                font-size: 12px;
            }
        }

        /* =====================================
           SMALL MOBILE
        ===================================== */
        @media (max-width: 360px) {
            .brand-panel {
                min-height: 255px;
            }

            .brand-copy h1 {
                font-size: 24px;
            }

            .auth-card {
                padding: 25px 18px;
            }
        }
    </style>
</head>

<body>

<div class="auth-page">

    <!-- =================================
         LEFT GREEN PANEL
    ================================== -->

    <section class="brand-panel">

        <!-- LOGO PEMKOT -->

        <div class="brand-logo">

            <?php if(file_exists(public_path('images/logo-pemkot.png'))): ?>

                <img
                    src="<?php echo e(asset('images/logo-pemkot.png')); ?>"
                    alt="Logo Pemkot Jakarta Barat"
                >

            <?php else: ?>

                <span class="logo-placeholder">
                    Logo Pemkot
                </span>

            <?php endif; ?>

        </div>


        <!-- BRAND DESCRIPTION -->

        <div class="brand-copy">

            <h1>
                Walkot Farm<br>
                Dashboard Admin
            </h1>

            <p>
                Kelola hasil panen, katalog, dan stok penjualan
                urban farming Kota Administrasi Jakarta Barat.
            </p>

        </div>


        <!-- FOOTER -->

        <div class="brand-footer">
            Kota Administrasi Jakarta Barat
        </div>

    </section>


    <!-- =================================
         RIGHT PANEL
    ================================== -->

    <main class="form-panel">

        <div class="auth-card">

            <!-- NOTIFIKASI BERHASIL -->

            <?php if(session('status')): ?>

                <div class="alert-success" role="status">
                    <?php echo e(session('status')); ?>

                </div>

            <?php endif; ?>


            <!-- NOTIFIKASI TOKEN -->

            <?php if($errors->has('token')): ?>

                <div class="alert-error" role="alert">
                    <?php echo e($errors->first('token')); ?>

                </div>

            <?php endif; ?>


            <!-- =================================
                 FORGOT PASSWORD
            ================================== -->

            <?php if($mode === 'forgot'): ?>

                <h2 class="auth-title">
                    Lupa password?
                </h2>

                <p class="auth-description">
                    Masukkan email akun Anda.
                    Kami akan mengirim tautan untuk
                    mengatur ulang password.
                </p>


                <form
                    action="<?php echo e(route('password.email')); ?>"
                    method="POST"
                >

                    <?php echo csrf_field(); ?>

                    <!-- EMAIL -->

                    <div class="form-group">

                        <label for="email">
                            Email akun
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            placeholder="nama@contoh.id"
                            value="<?php echo e(old('email')); ?>"
                            autocomplete="email"
                            required
                            autofocus
                        >

                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>

                            <span class="field-error">
                                <?php echo e($message); ?>

                            </span>

                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    </div>


                    <!-- TOMBOL KIRIM -->

                    <button
                        type="submit"
                        class="submit-button"
                    >
                        Kirim tautan reset
                    </button>

                </form>


            <!-- =================================
                 RESET PASSWORD
            ================================== -->

            <?php else: ?>

                <h2 class="auth-title">
                    Reset password
                </h2>

                <p class="auth-description">
                    Buat password baru untuk akun
                    Walkot Farm Anda.
                </p>


                <form
                    action="<?php echo e(route('password.update')); ?>"
                    method="POST"
                >

                    <?php echo csrf_field(); ?>

                    <input
                        type="hidden"
                        name="token"
                        value="<?php echo e($token); ?>"
                    >


                    <!-- EMAIL -->

                    <div class="form-group">

                        <label for="email">
                            Email akun
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            value="<?php echo e(old('email', $email ?? '')); ?>"
                            placeholder="nama@contoh.id"
                            autocomplete="email"
                            required
                        >

                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>

                            <span class="field-error">
                                <?php echo e($message); ?>

                            </span>

                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    </div>


                    <!-- PASSWORD BARU -->

                    <div class="form-group">

                        <label for="password">
                            Password baru
                        </label>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            placeholder="Masukkan password baru"
                            autocomplete="new-password"
                            minlength="12"
                            maxlength="64"
                            required
                        >

                        <span class="password-hint">
                            Gunakan minimal 12 karakter
                            dengan kombinasi yang sulit ditebak.
                        </span>

                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>

                            <span class="field-error">
                                <?php echo e($message); ?>

                            </span>

                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    </div>


                    <!-- KONFIRMASI PASSWORD -->

                    <div class="form-group">

                        <label for="password_confirmation">
                            Konfirmasi password
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            class="form-control"
                            placeholder="Ulangi password baru"
                            autocomplete="new-password"
                            minlength="12"
                            maxlength="64"
                            required
                        >

                    </div>


                    <!-- TOMBOL SIMPAN -->

                    <button
                        type="submit"
                        class="submit-button"
                    >
                        Simpan password baru
                    </button>

                </form>


                <!-- AJUKAN TAUTAN RESET BARU -->

                <a
                    href="<?php echo e(route('password.request')); ?>"
                    class="back-link"
                >
                    Ajukan tautan reset baru
                </a>

            <?php endif; ?>


            <!-- =================================
                 KEMBALI KE LOGIN
            ================================== -->

            <a
                href="<?php echo e(url('/admin/login')); ?>"
                class="back-link"
            >

                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M19 12H5"/>
                    <path d="m12 19-7-7 7-7"/>
                </svg>

                Kembali ke halaman masuk

            </a>

        </div>

    </main>

</div>

</body>
</html><?php /**PATH C:\laragon\www\Walkot-farm\resources\views/admin/auth/reset-password.blade.php ENDPATH**/ ?>