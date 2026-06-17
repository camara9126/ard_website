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
                    <h5 class="text-uppercase text-primary">Nos boutique en lignes</h5>
                    <P class="mb-0">De la production a la commercialisation: explorez les espaces de vente exclusif de chaque filiere
                        et découvrez le savoir-faire unique de nos artisans relocalisés.
                    </P>
                </div>
                <div class="row g-4">
                    @foreach($unites as $u)
                        <div class="col-md-6 col-lg-6 col-xl-3">
                            <div class="service-item">
                                <img src="https://ard.ofoodsn.com/storage/{{ $u['logo'] }}" class="img-fluid w-100" alt="logo {{ $u['nom']}}">
                                <div class="service-link">
                                    <a href="{{ route('produits/{id}', $u['id']) }}" class="h5 mb-0">{{ $u['nom']}}</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <!--<div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="service-item">
                            <img src="imgHub/couture.png" class="img-fluid w-100" alt="Image">
                            <div class="service-link">
                                <a href="#" class="h5 mb-0">Unité 2</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="service-item">
                            <img src="imgHub/transformation.png" class="img-fluid w-100" alt="Image">
                            <div class="service-link">
                                <a href="#" class="h5 mb-0">Unité 3</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="service-item">
                            <img src="imgHUB/Elevage.png" class="img-fluid w-100" alt="Image">
                            <div class="service-link">
                                <a href="#" class="h5 mb-0">Unité 4</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="service-item">
                            <img src="imgHUB/esthetique.png" class="img-fluid w-100" alt="Image">
                            <div class="service-link">
                                <a href="#" class="h5 mb-0">Unité 5</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="service-item">
                            <img src="ImgHub/magazin.png" class="img-fluid w-100" alt="Image">
                            <div class="service-link">
                                <a href="#" class="h5 mb-0">Unité 6</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="service-item">
                            <img src="imgHub/Halieutique.png" class="img-fluid w-100" alt="Image">
                            <div class="service-link">
                                <a href="#" class="h5 mb-0">Unité 7</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="service-item">
                            <img src="imgHub/Halieutique.png" class="img-fluid w-100" alt="Image">
                            <div class="service-link">
                                <a href="#" class="h5 mb-0">Unité 8</a>
                            </div>
                        </div>
                    </div>-->
                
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
