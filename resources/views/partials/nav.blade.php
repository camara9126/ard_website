   <nav class="navbar navbar-light bg-light navbar-expand-xl">
                    <a href="index.html" class="navbar-brand ms-3">
                        <h1 class="text-primary display-5">DIOUGOP</h1>
                    </a>
                    <button class="navbar-toggler py-2 px-3 me-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                        <span class="fa fa-bars text-primary"></span>
                    </button>
                    <div class="collapse navbar-collapse bg-light" id="navbarCollapse">
                      <div class="navbar-nav ms-auto">
                            <a href="/" class="nav-item nav-link">Accueil</a>
                            <a href="{{ route('about') }}" class="nav-item nav-link">A propos</a>
                            <a href="{{ route('service') }}" class="nav-item nav-link">Secteur</a>
                            <a href="{{ route('causes') }}" class="nav-item nav-link">Impact</a>
                            <a href="{{ route('events') }}" class="nav-item nav-link active">Annuaire/Artisans</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                                <div class="dropdown-menu m-0 bg-secondary rounded-0">
                                    <a href="{{ route('blog') }}" class="dropdown-item">Actualités</a>
                                    <a href="{{ route('gallery') }}" class="dropdown-item">Gallery</a>
                                    <a href="{{ route('boutique') }}" class="dropdown-item">Boutiques</a>
                                    <a href="{{ route('donation') }}" class="dropdown-item">Faire un don</a>
                                </div>
                            </div>
                            <a href="{{ route('contact') }}" class="nav-item nav-link">Contact</a>
                        </div>
                        <div class="d-flex align-items-center flex-nowrap pt-xl-0" style="margin-left: 15px;">
                            <a href="" class="btn-hover-bg btn btn-primary text-white py-2 px-4 me-3">Faire un don</a>
                        </div>
                    </div>
                </nav>