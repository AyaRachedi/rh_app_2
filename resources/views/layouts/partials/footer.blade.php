<footer class="footer">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <nav class="pull-left">
            <ul class="nav">
                <li class="nav-item">
                    <a class="nav-link" href="#">Support</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Documentation</a>
                </li>
            </ul>
        </nav>
        <div class="copyright">
            © {{ date('Y') }} &mdash; 
            <strong>BMT</strong> Gestion des Apprentis
        </div>
        <div class="text-muted small">
            Connecté en tant que : <strong>{{ auth()->user()->name }}</strong>
            &bull;
            <span class="badge badge-{{ auth()->user()->isAdmin() ? 'danger' : 'primary' }}">
                {{ auth()->user()->isAdmin() ? 'Administrateur' : 'Chargé RH' }}
            </span>
        </div>
    </div>
</footer>