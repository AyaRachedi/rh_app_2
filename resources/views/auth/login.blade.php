<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Connexion — Mon App RH</title>

    <!-- KaiAdmin CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/plugins.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/kaiadmin.min.css') }}" />

    <!-- Fonts -->
    <script src="{{ asset('assets/js/plugin/webfont/webfont.min.js') }}"></script>
    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands"],
                urls: ["{{ asset('assets/css/fonts.min.css') }}"],
            },
        });
    </script>

    <style>
        body {
            background: #1a2035;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        .login-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-logo h2 {
            color: #1a2035;
            font-weight: 700;
            font-size: 28px;
        }
        .login-logo p {
            color: #9a9a9a;
            font-size: 14px;
        }
        .btn-login {
            background: #1a2035;
            color: white;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            border: none;
            margin-top: 10px;
        }
        .btn-login:hover {
            background: #177dff;
            color: white;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #eee;
            background: #f8f9fa;
        }
        .form-control:focus {
            border-color: #177dff;
            box-shadow: none;
            background: white;
        }
        .input-group-text {
            border-radius: 10px 0 0 10px;
            background: #f8f9fa;
            border: 1px solid #eee;
            border-right: none;
            color: #9a9a9a;
        }
        .form-label {
            font-weight: 600;
            color: #444;
            font-size: 14px;
        }
        .forgot-link {
            color: #177dff;
            font-size: 13px;
            text-decoration: none;
        }
        .forgot-link:hover {
            text-decoration: underline;
        }
        .register-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #9a9a9a;
        }
        .register-link a {
            color: #177dff;
            font-weight: 600;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="login-card">

        {{-- Logo --}}
        <div class="login-logo">
            <!-- <img src="{{ asset('assets/img/kaiadmin/logo_light.svg') }}" -->
            <img src="{{ asset('assets/img/logo-bmt.png') }}" height="40" alt="logo"/>
                 <!-- height="40" alt="logo"
                 style="filter: invert(1); margin-bottom: 15px;" /> -->
            <h2>Bon retour !</h2>
            <p>Connectez-vous à votre espace RH</p>
        </div>

        {{-- Erreurs --}}
        @if ($errors->any())
            <div class="alert alert-danger rounded-3">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- Formulaire --}}
        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Email --}}
            <div class="mb-3">
                <label class="form-label">Adresse Email</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-envelope"></i>
                    </span>
                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="exemple@email.com"
                           value="{{ old('email') }}"
                           required autofocus />
                </div>
            </div>

            {{-- Mot de passe --}}
            <div class="mb-3">
                <div class="d-flex justify-content-between">
                    <label class="form-label">Mot de passe</label>
                    <a href="{{ route('password.request') }}" class="forgot-link">
                        Mot de passe oublié ?
                    </a>
                </div>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="••••••••"
                           required />
                </div>
            </div>

            {{-- Se souvenir --}}
            <div class="mb-3 form-check">
                <input type="checkbox" name="remember"
                       class="form-check-input" id="remember">
                <label class="form-check-label text-muted" for="remember">
                    Se souvenir de moi
                </label>
            </div>

            {{-- Bouton --}}
            <button type="submit" class="btn btn-login">
                <i class="fas fa-sign-in-alt me-2"></i>
                Se connecter
            </button>

        </form>

        {{-- Lien register --}}
        <div class="register-link">
            Pas encore de compte ?
            <a href="{{ route('register') }}">Créer un compte</a>
        </div>

    </div>

    <!-- Scripts -->
    <script src="{{ asset('assets/js/core/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>

</body>
</html>