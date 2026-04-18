<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Mot de passe oublié — Mon App RH</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/plugins.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/kaiadmin.min.css') }}" />

    <script src="{{ asset('assets/js/plugin/webfont/webfont.min.js') }}"></script>
    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular"],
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
        .forgot-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        .forgot-logo {
            text-align: center;
            margin-bottom: 25px;
        }
        .forgot-logo h2 {
            color: #1a2035;
            font-weight: 700;
            font-size: 24px;
        }
        .forgot-logo p {
            color: #9a9a9a;
            font-size: 13px;
            line-height: 1.6;
        }
        .btn-forgot {
            background: #1a2035;
            color: white;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            border: none;
            margin-top: 10px;
        }
        .btn-forgot:hover {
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
        .back-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }
        .back-link a {
            color: #177dff;
            font-weight: 600;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="forgot-card">

        {{-- Logo --}}
        <div class="forgot-logo">
            <img src="{{ asset('assets/img/kaiadmin/logo_light.svg') }}"
                 height="40" alt="logo"
                 style="filter: invert(1); margin-bottom: 15px;" />
            <h2>Mot de passe oublié 🔑</h2>
            <p>Entrez votre email et nous vous enverrons
               un lien pour réinitialiser votre mot de passe.</p>
        </div>

        {{-- Message succès --}}
        @if (session('status'))
            <div class="alert alert-success rounded-3 text-center">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('status') }}
            </div>
        @endif

        {{-- Erreurs --}}
        @if ($errors->any())
            <div class="alert alert-danger rounded-3">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- Formulaire --}}
        <form method="POST" action="{{ route('password.email') }}">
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

            {{-- Bouton --}}
            <button type="submit" class="btn btn-forgot">
                <i class="fas fa-paper-plane me-2"></i>
                Envoyer le lien
            </button>

        </form>

        {{-- Retour login --}}
        <div class="back-link">
            <a href="{{ route('login') }}">
                <i class="fas fa-arrow-left me-1"></i>
                Retour à la connexion
            </a>
        </div>

    </div>

    <script src="{{ asset('assets/js/core/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
</body>
</html>