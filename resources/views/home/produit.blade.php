  @include('partials.entete')

               @include('partials.nav')
            </div>
        </div>
        <!-- Navbar End -->

        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h3 class="text-white display-3 mb-4">Nos Boutique</h1>
                <p class="fs-5 text-white mb-4">Notre centre commercial numerique au service de la communauté</p>
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active text-white">Volunteers</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

        <!-- Volunteers Start -->
       <div class="container-fluid service py-5 bg-light">
            <div class="container py-5">
                <div class="text-center mx-auto pb-5" style="max-width: 800px;">
                    <h5 class="text-uppercase text-primary">Produits</h5>
                    <P class="mb-0">De la production a la commercialisation: explorez les espaces de vente exclusif de chaque filiere
                        et découvrez le savoir-faire unique de nos artisans relocalisés.
                    </P>
                </div>
                <div class="row g-4">
                    @foreach($produits as $p)
                        <div class="col-md-6 col-lg-6 col-xl-3">
                            <div class="service-item">
                                <img src="{{ asset('imgHub/couture.png') }}" class="img-fluid w-100" alt="logo {{ $p['nom']}}">
                                <div class="service-link">
                                    <p><a href="https://wa.me/221{{ $p['unite']['contact'] }}?text=bonjour je veux ce produit" class="h4 text-warning mb-2">{{ $p['nom']}}</a></p>
                                    <p class="h5 text-white mx-auto">{{ number_format($p['prix_vente'], '0', ',', ' ')}} f</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                
                    <div class="col-12">
                        <div class="d-flex align-items-center justify-content-center">
                            <a class="btn-hover-bg btn btn-primary text-white py-2 px-4" href="#">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Volunteers End -->


        <!-- Footer Start -->
       @include('partials.pieds')
