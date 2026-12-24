
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Masuk | Walkot Farm</title>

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
           SAMA DENGAN RESET PASSWORD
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
           LOGIN CARD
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

        /* =====================================
           REMEMBER PASSWORD
        ===================================== */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 10px;
            margin-bottom: 28px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 9px;

            font-size: 14px;
            cursor: pointer;
        }

        .remember input {
            width: 21px;
            height: 21px;

            accent-color: var(--green-primary);
            cursor: pointer;
        }

        .forgot-link {
            color: var(--green-primary);

            font-size: 14px;
            font-weight: 600;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        /* =====================================
           LOGIN BUTTON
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

        .submit-button:disabled {
            opacity: .7;
            cursor: wait;
        }

        /* =====================================
           FOOTER
        ===================================== */
        .auth-footer {
            text-align: center;

            font-size: 14px;
            color: #78817c;

            margin-top: 28px;
        }

        /* =====================================
           ALERT NOTIFICATION
        ===================================== */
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

        .alert-error ul {
            padding-left: 18px;
        }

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

            .remember,
            .forgot-link {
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

            .form-options {
                flex-wrap: wrap;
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

            <h2 class="auth-title">
                Masuk
            </h2>

            <p class="auth-description">
                Gunakan akun admin yang diberikan oleh pengelola.
            </p>


            <!-- NOTIFIKASI ERROR -->

            <?php if($errors->any()): ?>

                <div class="alert-error" role="alert">

                    <ul>
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>

                </div>

            <?php endif; ?>


            <!-- NOTIFIKASI BERHASIL -->

            <?php if(session('status')): ?>

                <div class="alert-success" role="status">
                    <?php echo e(session('status')); ?>

                </div>

            <?php endif; ?>


            <!-- FORM LOGIN -->

            <form
                action="<?php echo e(url('/admin/login')); ?>"
                method="POST"
            >

                <?php echo csrf_field(); ?>

                <!-- USERNAME / EMAIL -->

                <div class="form-group">

                    <label for="login">
                        Username atau email
                    </label>

                    <input
                        type="text"
                        name="login"
                        id="login"
                        class="form-control"
                        placeholder="Contoh: admin.panen"
                        value="<?php echo e(old('login')); ?>"
                        autocomplete="username"
                        required
                        autofocus
                    >

                </div>


                <!-- PASSWORD -->

                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                </div>


                <!-- REMEMBER ME -->

                <div class="form-options">

                    <label class="remember">

                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                        >

                        <span>Ingat saya</span>

                    </label>

                    <a
                        href="<?php echo e(route('password.request')); ?>"
                        class="forgot-link"
                    >
                        Lupa password?
                    </a>

                </div>


                <!-- TOMBOL LOGIN -->

                <button
                    type="submit"
                    class="submit-button"
                >
                    Masuk
                </button>

            </form>


            <!-- FOOTER LOGIN -->

            <div class="auth-footer">
                Belum punya akun? Hubungi Super Admin.
            </div>

        </div>

    </main>

</div>

</body>
</html>
<?php /**PATH C:\laragon\www\Walkot-farm\resources\views/admin/auth/login.blade.php ENDPATH**/ ?>