@include('layout.user.navbar')    
    <section class="py-xxl-10 pb-0" id="home">
        <div class="bg-holder bg-size"
            style="background-image:url({{ asset('User/assets/img/gallery/hero-header-bg.png') }});background-position:top center;background-size:cover;">
        </div>
        <!--/.bg-holder-->

        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-5 col-xl-6 col-xxl-7 order-0 order-md-1 text-end"><img class="pt-7 pt-md-0 w-100"
                        src="{{ asset('User/assets/img/illustrations/hero.png') }}" alt="hero-header" /></div>
                <div class="col-md-75 col-xl-6 col-xxl-5 text-md-start text-center py-8">
                    <h1 class="fw-normal fs-6 fs-xxl-7">A trusted provider of </h1>
                    <h1 class="fw-bolder fs-6 fs-xxl-7 mb-2">courier services.</h1>
                    <p class="fs-1 mb-5">We deliver your products safely to <br />your home in a reasonable time. </p><a
                        class="btn btn-primary me-2" href="#!" role="button">Get started<i
                            class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-7" id="services" container-xl="container-xl">

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-5 text-center mb-3">
                    <h5 class="text-danger">SERVICES</h5>
                    <h2>Our services for you</h2>
                </div>
            </div>
            <div class="row h-100 justify-content-center">
                <div class="col-md-4 pt-4 px-md-2 px-lg-3">
                    <div class="card h-100 px-lg-5 card-span">
                        <div class="card-body d-flex flex-column justify-content-around">
                            <div class="text-center pt-5"><img class="img-fluid" 
                                rc="{{ asset('User/assets/img/icons/services-1.svg') }}"
                                    alt="..." />
                                <h5 class="my-4">Business Services</h5>
                            </div>
                            <p>Offering home delivery around the city, where your products will be at your doorstep
                                within 48-72
                                hours.</p>
                            <ul class="list-unstyled">
                                <li class="mb-2"><span class="me-2"><i class="fas fa-circle text-primary"
                                            style="font-size:.5rem"></i></span>Corporate goods
                                </li>
                                <li class="mb-2"><span class="me-2"><i class="fas fa-circle text-primary"
                                            style="font-size:.5rem"></i></span>Shipment
                                </li>
                                <li class="mb-2"><span class="me-2"><i class="fas fa-circle text-primary"
                                            style="font-size:.5rem"></i></span>Accesories
                                </li>
                            </ul>
                            <div class="text-center my-5">
                                <div class="d-grid">
                                    <button class="btn btn-outline-danger" type="submit">Learn more </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 pt-4 px-md-2 px-lg-3">
                    <div class="card h-100 px-lg-5 card-span">
                        <div class="card-body d-flex flex-column justify-content-around">
                            <div class="text-center pt-5"><img class="img-fluid" src="{{ asset('User/assets/img/icons/services-2.svg') }}"
                                    alt="..." />
                                <h5 class="my-4">Statewide Services</h5>
                            </div>
                            <p>Offering home delivery around the city, where your products will be at your doorstep
                                within 48-72
                                hours.</p>
                            <ul class="list-unstyled">
                                <li class="mb-2"><span class="me-2"><i class="fas fa-circle text-primary"
                                            style="font-size:.5rem"></i></span>Unlimited Bandwidth
                                </li>
                                <li class="mb-2"><span class="me-2"><i class="fas fa-circle text-primary"
                                            style="font-size:.5rem"></i></span>Encrypted Connection
                                </li>
                                <li class="mb-2"><span class="me-2"><i class="fas fa-circle text-primary"
                                            style="font-size:.5rem"></i></span>Yes Traffic Logs
                                </li>
                            </ul>
                            <div class="text-center my-5">
                                <div class="d-grid">
                                    <button class="btn btn-danger hover-top btn-glow border-0" type="submit">Learn
                                        more</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 pt-4 px-md-2 px-lg-3">
                    <div class="card h-100 px-lg-5 card-span">
                        <div class="card-body d-flex flex-column justify-content-around">
                            <div class="text-center pt-5"><img class="img-fluid" src="{{ asset('User/assets/img/icons/services-3.svg') }}"
                                    alt="..." />
                                <h5 class="my-4">Personal Services</h5>
                            </div>
                            <p>You can trust us to safely deliver your most sensitive documents to the specific area in
                                a short
                                time.</p>
                            <ul class="list-unstyled">
                                <li class="mb-2"><span class="me-2"><i class="fas fa-circle text-primary"
                                            style="font-size:.5rem"></i></span>Unlimited Bandwidth
                                </li>
                                <li class="mb-2"><span class="me-2"><i class="fas fa-circle text-primary"
                                            style="font-size:.5rem"></i></span>Encrypted Connection
                                </li>
                                <li class="mb-2"><span class="me-2"><i class="fas fa-circle text-primary"
                                            style="font-size:.5rem"></i></span>Yes Traffic Logs
                                </li>
                            </ul>
                            <div class="text-center my-5">
                                <div class="d-grid">
                                    <button class="btn btn-outline-danger" type="submit">Learn more </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end of .container-->

    </section>
  
    <section class="pt-7 pb-0">

        <div class="container">
            <div class="row">
                <div class="col-6 col-lg mb-5">
                    <div class="text-center"><img src="{{ asset('User/assets/img/icons/awards.png') }}" alt="..." />
                        <h1 class="text-primary mt-4">26+</h1>
                        <h5 class="text-800">Awards won</h5>
                    </div>
                </div>
                <div class="col-6 col-lg mb-5">
                    <div class="text-center"><img src="{{ asset('User/assets/img/icons/states.png') }}" alt="..." />
                        <h1 class="text-primary mt-4">65+</h1>
                        <h5 class="text-800">States covered</h5>
                    </div>
                </div>
                <div class="col-6 col-lg mb-5">
                    <div class="text-center"><img src="{{ asset('User/assets/img/icons/clients.png') }}" alt="..." />
                        <h1 class="text-primary mt-4">689K+</h1>
                        <h5 class="text-800">Happy clients</h5>
                    </div>
                </div>
                <div class="col-6 col-lg mb-5">
                    <div class="text-center"><img src="{{ asset('User/assets/img/icons/goods.png') }}" alt="..." />
                        <h1 class="text-primary mt-4">130M+</h1>
                        <h5 class="text-800">Goods delivered</h5>
                    </div>
                </div>
                <div class="col-6 col-lg mb-5">
                    <div class="text-center"><img src="{{ asset('User/assets/img/icons/business.png') }}" alt="..." />
                        <h1 class="text-primary mt-4">130M+</h1>
                        <h5 class="text-800">Business hours</h5>
                    </div>
                </div>
            </div>
        </div>
        <!-- end of .container-->

    </section>
    
    <section class="py-7">

        <div class="container-fluid">
            <div class="row flex-center">
                <div class="bg-holder bg-size"
                    style="background-image:url({{ asset('User/assets/img/gallery/quote.png') }});background-position:top;background-size:auto;margin-left:-270px;margin-top:-45px;">
                </div>
                <!--/.bg-holder-->

                <div class="col-md-8 col-lg-5 text-center">
                    <h5 class="text-danger">TESTIMONIAL</h5>
                    <h2>Our Awesome Clients</h2>
                </div>
            </div>
            <div class="carousel slide pt-6" id="carouselExampleDark" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active" data-bs-interval="10000">
                        <div class="row h-100">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <div class="card h-100 card-span p-3">
                                    <div class="card-body">
                                        <h5 class="mb-0 text-primary">Fantastic service!</h5>
                                        <p class="card-text pt-3">I purchased a phone from an e-commerce site, and this
                                            courier service
                                            provider assisted me in getting it delivered to my home. I received my phone
                                            within one day, and
                                            I was really satisfied with their service when I received it. </p>
                                        <div class="d-xl-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center mb-3"><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i>
                                            </div>
                                            <div class="d-flex align-items-center"><img class="img-fluid"
                                                    src="{{ asset('User/assets/img/icons/avatar.png') }}" alt="" />
                                                <div class="flex-1 ms-3">
                                                    <h6 class="mb-0 fs--1 text-1000 fw-medium">Yves Tanguy</h6>
                                                    <p class="fs--2 fw-normal mb-0">Chief Executive, DLF</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3 mb-md-0">
                                <div class="card h-100 card-span p-3">
                                    <div class="card-body">
                                        <h5 class="mb-0 text-primary">Fantastic service!</h5>
                                        <p class="card-text pt-3">I purchased a phone from an e-commerce site, and this
                                            courier service
                                            provider assisted me in getting it delivered to my home. I received my phone
                                            within one day, and
                                            I was really satisfied with their service when I received it.</p>
                                        <div class="d-xl-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center mb-3"><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i>
                                            </div>
                                            <div class="d-flex align-items-center"><img class="img-fluid"
                                                    src="{{ asset('User/assets/img/icons/avatar.png') }}" alt="" />
                                                <div class="flex-1 ms-3">
                                                    <h6 class="mb-0 fs--1 text-1000 fw-medium">Kim Young Jou</h6>
                                                    <p class="fs--2 fw-normal mb-0">Chief Executive, DLF</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3 mb-md-0">
                                <div class="card h-100 card-span p-3">
                                    <div class="card-body">
                                        <h5 class="mb-0 text-primary">Fantastic service!</h5>
                                        <p class="card-text pt-3">I purchased a phone from an e-commerce site, and this
                                            courier service
                                            provider assisted me in getting it delivered to my home. I received my phone
                                            within one day, and
                                            I was really satisfied with their service when I received it. .</p>
                                        <div class="d-xl-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center mb-3"><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i>
                                            </div>
                                            <div class="d-flex align-items-center"><img class="img-fluid"
                                                    src="{{ asset('User/assets/img/icons/avatar.png') }}" alt="" />
                                                <div class="flex-1 ms-3">
                                                    <h6 class="mb-0 fs--1 text-1000 fw-medium">Yves Tanguy</h6>
                                                    <p class="fs--2 fw-normal mb-0">Chief Executive, DLF</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item" data-bs-interval="2000">
                        <div class="row h-100">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <div class="card h-100 card-span p-3">
                                    <div class="card-body">
                                        <h5 class="mb-0 text-primary">Fantastic service!</h5>
                                        <p class="card-text pt-3">I purchased a phone from an e-commerce site, and this
                                            courier service
                                            provider assisted me in getting it delivered to my home. I received my phone
                                            within one day, and
                                            I was really satisfied with their service when I received it. </p>
                                        <div class="d-xl-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center mb-3"><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i>
                                            </div>
                                            <div class="d-flex align-items-center"><img class="img-fluid"
                                                    src="{{ asset('User/assets/img/icons/avatar.png') }}" alt="" />
                                                <div class="flex-1 ms-3">
                                                    <h6 class="mb-0 fs--1 text-1000 fw-medium">Yves Tanguy</h6>
                                                    <p class="fs--2 fw-normal mb-0">Chief Executive, DLF</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3 mb-md-0">
                                <div class="card h-100 card-span p-3">
                                    <div class="card-body">
                                        <h5 class="mb-0 text-primary">Fantastic service!</h5>
                                        <p class="card-text pt-3">I purchased a phone from an e-commerce site, and this
                                            courier service
                                            provider assisted me in getting it delivered to my home. I received my phone
                                            within one day, and
                                            I was really satisfied with their service when I received it. </p>
                                        <div class="d-xl-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center mb-3"><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i>
                                            </div>
                                            <div class="d-flex align-items-center"><img class="img-fluid"
                                                    src="{{ asset('User/assets/img/icons/avatar.png') }}" alt="" />
                                                <div class="flex-1 ms-3">
                                                    <h6 class="mb-0 fs--1 text-1000 fw-medium">Kim Young Jou</h6>
                                                    <p class="fs--2 fw-normal mb-0">Chief Executive, DLF</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3 mb-md-0">
                                <div class="card h-100 card-span p-3">
                                    <div class="card-body">
                                        <h5 class="mb-0 text-primary">Fantastic service!</h5>
                                        <p class="card-text pt-3">I purchased a phone from an e-commerce site, and this
                                            courier service
                                            provider assisted me in getting it delivered to my home. I received my phone
                                            within one day, and
                                            I was really satisfied with their service when I received it. .</p>
                                        <div class="d-xl-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center mb-3"><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i>
                                            </div>
                                            <div class="d-flex align-items-center"><img class="img-fluid"
                                                    src="assets/img/icons/avatar.png" alt="" />
                                                <div class="flex-1 ms-3">
                                                    <h6 class="mb-0 fs--1 text-1000 fw-medium">Yves Tanguy</h6>
                                                    <p class="fs--2 fw-normal mb-0">Chief Executive, DLF</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="row h-100">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <div class="card h-100 card-span p-3">
                                    <div class="card-body">
                                        <h5 class="mb-0 text-primary">Fantastic service!</h5>
                                        <p class="card-text pt-3">I purchased a phone from an e-commerce site, and this
                                            courier service
                                            provider assisted me in getting it delivered to my home. I received my phone
                                            within one day, and
                                            I was really satisfied with their service when I received it. </p>
                                        <div class="d-xl-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center mb-3"><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i>
                                            </div>
                                            <div class="d-flex align-items-center"><img class="img-fluid"
                                                    src="{{ asset('User/assets/img/icons/avatar.png') }}" alt="" />
                                                <div class="flex-1 ms-3">
                                                    <h6 class="mb-0 fs--1 text-1000 fw-medium">Yves Tanguy</h6>
                                                    <p class="fs--2 fw-normal mb-0">Chief Executive, DLF</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3 mb-md-0">
                                <div class="card h-100 card-span p-3">
                                    <div class="card-body">
                                        <h5 class="mb-0 text-primary">Fantastic service!</h5>
                                        <p class="card-text pt-3">“I purchased a phone from an e-commerce site, and this
                                            courier service
                                            provider assisted me in getting it delivered to my home. I received my phone
                                            within one day, and
                                            I was really satisfied with their service when I received it. </p>
                                        <div class="d-xl-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center mb-3"><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i>
                                            </div>
                                            <div class="d-flex align-items-center"><img class="img-fluid"
                                                    src="{{ asset('User/assets/img/icons/avatar.png') }}" alt="" />
                                                <div class="flex-1 ms-3">
                                                    <h6 class="mb-0 fs--1 text-1000 fw-medium">Kim Young Jou</h6>
                                                    <p class="fs--2 fw-normal mb-0">Chief Executive, DLF</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3 mb-md-0">
                                <div class="card h-100 card-span p-3">
                                    <div class="card-body">
                                        <h5 class="mb-0 text-primary">Fantastic service!</h5>
                                        <p class="card-text pt-3">I purchased a phone from an e-commerce site, and this
                                            courier service
                                            provider assisted me in getting it delivered to my home. I received my phone
                                            within one day, and
                                            I was really satisfied with their service when I received it. .</p>
                                        <div class="d-xl-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center mb-3"><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i><i
                                                    class="fas fa-star text-primary me-1"></i>
                                            </div>
                                            <div class="d-flex align-items-center"><img class="img-fluid"
                                                    src="{{ asset('User/assets/img/icons/avatar.png') }}" alt="" />
                                                <div class="flex-1 ms-3">
                                                    <h6 class="mb-0 fs--1 text-1000 fw-medium">Yves Tanguy</h6>
                                                    <p class="fs--2 fw-normal mb-0">Chief Executive, DLF</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row px-3 px-md-0 mt-6">
                    <div class="col-12 position-relative">
                        <ol class="carousel-indicators">
                            <li class="active" data-bs-target="#carouselExampleDark" data-bs-slide-to="0"></li>
                            <li data-bs-target="#carouselExampleDark" data-bs-slide-to="1"></li>
                            <li data-bs-target="#carouselExampleDark" data-bs-slide-to="2"></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- end of .container-->

    </section>
  
  <section>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5 col-xl-4">
                <img src="{{ asset('User/assets/img/illustrations/callback.png') }}" alt="..." />
                <h5 class="text-primary">🔍 TRACK YOUR COURIER</h5>
                <h2>Enter your courier ID to track</h2>
                <p class="text-muted">Get real-time status of your shipment</p>
            </div>
            <div class="col-md-6 col-lg-5 col-xl-4">
                <!-- Track Form -->
                <form method="GET" action="{{ route('track.courier') }}" class="row">
                    <div class="mb-4">
                        <label class="form-label fw-bold" for="courierId">Courier ID / Tracking Number</label>
                        <input class="form-control form-control-lg" 
                               id="courierId" 
                               name="id" 
                               type="text" 
                               placeholder="Enter courier ID e.g. 123" 
                               value="{{ request('id') }}"
                               required />
                        <small class="text-muted">Enter the courier ID you received in email/SMS</small>
                    </div>
                    
                    <div class="d-grid">
                        <button class="btn btn-primary btn-lg" type="submit">
                            <i class="fas fa-search me-2"></i>Track Courier
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Courier Details Section - Sirf tab dikhega jab ID di gayi ho -->
        @if(isset($courier))
        <div class="row mt-5">
            <div class="col-12">
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-box me-2"></i>Courier Details #{{ $courier->id }}</h4>
                    </div>
                    <div class="card-body">
                        <!-- Status Badge -->
                        <div class="text-center mb-4">
                            @php
                                $statusColors = [
                                    'pending' => 'warning',
                                    'accepted' => 'info',
                                    'in_transit' => 'primary',
                                    'delivered' => 'success',
                                    'cancelled' => 'danger'
                                ];
                                $statusIcon = [
                                    'pending' => 'fa-clock',
                                    'accepted' => 'fa-check-circle',
                                    'in_transit' => 'fa-truck',
                                    'delivered' => 'fa-check-double',
                                    'cancelled' => 'fa-times-circle'
                                ];
                            @endphp
                            <span class="badge bg-{{ $statusColors[$courier->status] ?? 'secondary' }} p-3 fs-6">
                                <i class="fas {{ $statusIcon[$courier->status] ?? 'fa-info' }} me-2"></i>
                                Status: {{ ucfirst(str_replace('_', ' ', $courier->status)) }}
                            </span>
                        </div>
                        
                        <div class="row">
                            <!-- Sender Info -->
                            <div class="col-md-6">
                                <div class="card bg-light border-0">
                                    <div class="card-header bg-transparent border-0">
                                        <h5 class="text-primary"><i class="fas fa-user me-2"></i>Sender Information</h5>
                                    </div>
                                    <div class="card-body pt-0">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td><strong>Name:</strong></td>
                                                <td>{{ $courier->sendername }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Email:</strong></td>
                                                <td>{{ $courier->senderemail }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Receiver Info -->
                            <div class="col-md-6">
                                <div class="card bg-light border-0">
                                    <div class="card-header bg-transparent border-0">
                                        <h5 class="text-success"><i class="fas fa-user me-2"></i>Receiver Information</h5>
                                    </div>
                                    <div class="card-body pt-0">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td><strong>Name:</strong></td>
                                                <td>{{ $courier->receivername }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Email:</strong></td>
                                                <td>{{ $courier->receiveremail }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Phone:</strong></td>
                                                <td>{{ $courier->phoneno }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Delivery Info -->
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="card bg-light border-0">
                                    <div class="card-header bg-transparent border-0">
                                        <h5 class="text-info"><i class="fas fa-map-marker-alt me-2"></i>Delivery Information</h5>
                                    </div>
                                    <div class="card-body pt-0">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td width="150"><strong>Address:</strong></td>
                                                <td>{{ $courier->address }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Rider:</strong></td>
                                                <td>{{ $courier->rider->name ?? 'Not assigned yet' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Booked on:</strong></td>
                                                <td>{{ $courier->created_at->format('d M Y, h:i A') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Last updated:</strong></td>
                                                <td>{{ $courier->updated_at->format('d M Y, h:i A') }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Error Message - Sirf tab dikhega jab ID di gayi ho aur courier na mila ho -->
        @if(isset($error))
        <div class="row mt-5">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    {{ $error }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
        @endif

        <!-- No search yet message -->
        @if(!isset($courier) && !isset($error) && request('id'))
        <div class="row mt-5">
            <div class="col-12">
                <div class="alert alert-warning text-center">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    No courier found with ID: {{ request('id') }}
                </div>
            </div>
        </div>
        @endif
    </div>
    <!-- end of .container-->
</section>
   
    <section id="findUs">

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-5 mb-6 text-center">
                    <h5 class="text-danger">FIND US</h5>
                    <h2>Access us easily</h2>
                </div>
                <div class="col-12">
                    <div class="card card-span rounded-2 mb-3">
                        <div class="row">
                            <div class="col-md-6 col-lg-7 d-flex"><img
                                    class="w-100 fit-cover rounded-md-start rounded-top rounded-md-top-0"
                                    src="{{ asset('User/assets/img/gallery/map.svg') }}" alt="map" /></div>
                            <div class="col-md-6 col-lg-5 d-flex flex-center">
                                <div class="card-body">
                                    <h5>Contact with us</h5>
                                    <p class="text-700 my-4"> <i
                                            class="fas fa-map-marker-alt text-warning me-3"></i><span>2277 Lorem
                                            Ave, San Diego, CA 22553</span></p>
                                    <p><i class="fas fa-phone-alt text-warning me-3"></i><span class="text-700">Monday -
                                            Friday: 10 am -
                                            10pm<br /><span class="ps-4">Sunday: 11 am - 9pm </span></span></p>
                                    <p><i class="fas fa-envelope text-warning me-3"> </i><a class="text-700"
                                            href="mailto:vctung@outlook.com"> info@quriarbox.com</a></p>
                                    <ul class="list-unstyled list-inline mt-5">
                                        <li class="list-inline-item"><a class="text-decoration-none" href="#!"><i
                                                    class="fab fa-facebook-square fs-2"></i></a></li>
                                        <li class="list-inline-item"><a class="text-decoration-none" href="#!"><i
                                                    class="fab fa-instagram-square fs-2"></i></a></li>
                                        <li class="list-inline-item"><a class="text-decoration-none" href="#!"><i
                                                    class="fab fa-twitter-square fs-2"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center">
                        <button class="btn btn-primary px-5" type="submit"><i class="fas fa-phone-alt me-2"></i><a
                                class="text-light" href="tel:123-456789">Call us to delivery 123-456789</a></button>
                    </div>
                </div>
            </div>
        </div>

    </section>
   
    <section class="bg-1000">

        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <h2 class="fw-bold text-white">Get an update every week</h2>
                    <p class="text-300">We ensure that your product is delivered in the safest possible<br />manner, at
                        the
                        correct location, at the right time.</p>
                </div>
                <div class="col-lg-6">
                    <h5 class="text-primary mb-3">SUBSCRIBE TO NEWSLETTER </h5>
                    <form class="row gx-2 gy-2 align-items-center">
                        <div class="col">
                            <div class="input-group-icon">
                                <label class="visually-hidden" for="inputEmailCta">Address</label>
                                <input class="form-control input-box form-quriar-control text-light" id="inputEmailCta"
                                    type="email" placeholder="Enter your mail" />
                            </div>
                        </div>
                        <div class="d-grid gap-3 col-sm-auto">
                            <button class="btn btn-danger" type="submit">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- end of .container-->

    </section>
@include('layout.user.footer')