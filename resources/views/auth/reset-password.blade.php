<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Réinitialiser le mot de passe — Mon App RH</title>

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
        .reset-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        .reset-logo {
            text-align: center;
            margin-bottom: 25px;
        }
        .reset-logo h2 {
            color: #1a2035;
            font-weight: 700;
            font-size: 24px;
        }
        .reset-logo p {
            color: #9a9a9a;
            font-size: 13px;
        }
        .btn-reset {
            background: #1a2035;
            color: white;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            border: none;
            margin-top: 10px;
        }
        .btn-reset:hover {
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
    </style>
</head>

<body>
    <div class="reset-card">

        {{-- Logo --}}
        <div class="reset-logo">
            <img src="{{ asset('assets/img/kaiadmin/logo_light.svg') }}"
                 height="40" alt="logo"
                 style="filter: invert(1); margin-bottom: 15px;" />
            <h2>Nouveau mot de passe 🔐</h2>
            <p>Choisissez un nouveau mot de passe sécurisé</p>
        </div>

        {{-- Erreurs --}}
        @if ($errors->any())
            <div class="alert alert-danger rounded-3">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            {{-- Token caché --}}
            <input type="hidden" name="token" value="{{ $request->route('token') }}" />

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
                           value="{{ old('email', $request->email) }}"
                           required autofocus />
                </div>
            </div>

            {{-- Nouveau mot de passe --}}
            <div class="mb-3">
                <label class="form-label">Nouveau mot de passe</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Minimum 8 caractères"
                           required />
                </div>
            </div>

            {{-- Confirmer --}}
            <div class="mb-3">
                <label class="form-label">Confirmer le mot de passe</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Répétez le mot de passe"
                           required />
                </div>
            </div>

            {{-- Bouton --}}
            <button type="submit" class="btn btn-reset">
                <i class="fas fa-save me-2"></i>
                Réinitialiser le mot de passe
            </button>

        </form>

    </div>

    <script src="{{ asset('assets/js/core/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
</body>
</html>