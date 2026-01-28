@extends('layouts.app')
@section('title', 'الرئيسية')
<!-- Masthead-->
<header class="masthead bg-primary text-white text-center">
    <section class="page-section bg-primary text-white mb-0" id="about">

        <div class="container d-flex align-items-center flex-column">
            <!-- Masthead Avatar Image-->
            <img class="masthead-avatar mb-5" src="{{ asset('Freelancer/dist/assets/img/avataaars.svg') }}"
                alt="..." />
            <!-- Masthead Heading-->
            <h2 class="page-section-heading text-center text-uppercase text-white">{{ $about?->title ?? 'من نحن' }}</h2>

            <!-- Icon Divider-->
            <div class="divider-custom divider-light">
                <div class="divider-custom-line"></div>
                <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                <div class="divider-custom-line"></div>
            </div>
            <!-- About Section Content-->
            <div class="row">
                <div class="lead text-center">
                    <p class="lead">{{ $about?->content ?? 'من نحن' }}</p>
                </div>

            </div>
        </div>
    </section>
</header>
@if (false)
    <!-- About Section-->
    <section class="page-section bg-primary text-white mb-0" id="">
        <div class="container">
            <!-- About Section Heading-->
            <h2 class="page-section-heading text-center text-uppercase text-white">{{ $about?->title ?? 'من نحن' }}</h2>
            <!-- Icon Divider-->
            <div class="divider-custom divider-light">
                <div class="divider-custom-line"></div>
                <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                <div class="divider-custom-line"></div>
            </div>
            <!-- About Section Content-->
            <div class="row">
                <div class="lead text-center">
                    <p class="lead">{{ $about?->content ?? 'من نحن' }}</p>
                </div>

            </div>
        </div>
    </section>
@endif
<!-- Portfolio Section-->
<!-- News Section -->
<section class="page-section portfolio" id="news">
    <div class="container">

        <h2 class="page-section-heading text-center text-uppercase text-secondary mb-0">
            الأخبار
        </h2>

        <div class="divider-custom">
            <div class="divider-custom-line"></div>
            <div class="divider-custom-icon">
                <i class="fas fa-star"></i>
            </div>
            <div class="divider-custom-line"></div>
        </div>

        <div class="row justify-content-center">

            @forelse($latestNews as $news)
                <div class="col-md-6 col-lg-4 mb-5">
                    <div class="portfolio-item mx-auto">
                        <div
                            class="portfolio-item-caption d-flex align-items-center justify-content-center h-100 w-100">
                            <div class="portfolio-item-caption-content text-center text-white">
                                <a href="{{ route('news.show', $news->slug) }}" class="btn btn-light">
                                    عرض الخبر
                                </a>
                            </div>
                        </div>

                        @if ($news->image)
                            <img class="img-fluid" src="{{ asset('storage/' . $news->image) }}"
                                alt="{{ $news->title }}">
                        @else
                            <img class="img-fluid" src="{{ asset('freelancer/assets/img/portfolio/cabin.png') }}"
                                alt="news">
                        @endif
                    </div>

                    <h5 class="text-center mt-3">
                        {{ $news->title }}
                    </h5>

                    <p class="text-center text-muted">
                        {{ $news->summary }}
                    </p>
                </div>
            @empty
                <p class="text-center text-muted">
                    لا توجد أخبار حالياً
                </p>
            @endforelse

        </div>

        <div class="text-center mt-4">
            <a href="{{ route('news.index') }}" class="btn btn-primary">
                عرض جميع الأخبار
            </a>
        </div>

    </div>
</section>
@if (false)
    <section class="page-section portfolio" id="portfolio">
        <div class="container">
            <!-- Portfolio Section Heading-->
            <h2 class="page-section-heading text-center text-uppercase text-secondary mb-0">Portfolio</h2>
            <!-- Icon Divider-->
            <div class="divider-custom">
                <div class="divider-custom-line"></div>
                <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                <div class="divider-custom-line"></div>
            </div>
            <!-- Portfolio Grid Items-->
            <div class="row justify-content-center">
                <!-- Portfolio Item 1-->
                <div class="col-md-6 col-lg-4 mb-5">
                    <div class="portfolio-item mx-auto" data-bs-toggle="modal" data-bs-target="#portfolioModal1">
                        <div
                            class="portfolio-item-caption d-flex align-items-center justify-content-center h-100 w-100">
                            <div class="portfolio-item-caption-content text-center text-white"><i
                                    class="fas fa-plus fa-3x"></i></div>
                        </div>
                        <img class="img-fluid" src="{{ asset('Freelancer/dist/assets/img/portfolio/cabin.png') }}"
                            alt="..." />
                    </div>
                </div>
                <!-- Portfolio Item 2-->
                <div class="col-md-6 col-lg-4 mb-5">
                    <div class="portfolio-item mx-auto" data-bs-toggle="modal" data-bs-target="#portfolioModal2">
                        <div
                            class="portfolio-item-caption d-flex align-items-center justify-content-center h-100 w-100">
                            <div class="portfolio-item-caption-content text-center text-white"><i
                                    class="fas fa-plus fa-3x"></i></div>
                        </div>
                        <img class="img-fluid" src="{{ asset('Freelancer/dist/assets/img/portfolio/cake.png') }}"
                            alt="..." />
                    </div>
                </div>
                <!-- Portfolio Item 3-->
                <div class="col-md-6 col-lg-4 mb-5">
                    <div class="portfolio-item mx-auto" data-bs-toggle="modal" data-bs-target="#portfolioModal3">
                        <div
                            class="portfolio-item-caption d-flex align-items-center justify-content-center h-100 w-100">
                            <div class="portfolio-item-caption-content text-center text-white"><i
                                    class="fas fa-plus fa-3x"></i></div>
                        </div>
                        <img class="img-fluid" src="{{ asset('Freelancer/dist/assets/img/portfolio/circus.png') }}"
                            alt="..." />
                    </div>
                </div>
                <!-- Portfolio Item 4-->
                <div class="col-md-6 col-lg-4 mb-5 mb-lg-0">
                    <div class="portfolio-item mx-auto" data-bs-toggle="modal" data-bs-target="#portfolioModal4">
                        <div
                            class="portfolio-item-caption d-flex align-items-center justify-content-center h-100 w-100">
                            <div class="portfolio-item-caption-content text-center text-white"><i
                                    class="fas fa-plus fa-3x"></i></div>
                        </div>
                        <img class="img-fluid" src="{{ asset('Freelancer/dist/assets/img/portfolio/game.png') }}"
                            alt="..." />
                    </div>
                </div>
                <!-- Portfolio Item 5-->
                <div class="col-md-6 col-lg-4 mb-5 mb-md-0">
                    <div class="portfolio-item mx-auto" data-bs-toggle="modal" data-bs-target="#portfolioModal5">
                        <div
                            class="portfolio-item-caption d-flex align-items-center justify-content-center h-100 w-100">
                            <div class="portfolio-item-caption-content text-center text-white"><i
                                    class="fas fa-plus fa-3x"></i></div>
                        </div>
                        <img class="img-fluid" src="{{ asset('Freelancer/dist/assets/img/portfolio/safe.png') }}"
                            alt="..." />
                    </div>
                </div>
                <!-- Portfolio Item 6-->
                <div class="col-md-6 col-lg-4">
                    <div class="portfolio-item mx-auto" data-bs-toggle="modal" data-bs-target="#portfolioModal6">
                        <div
                            class="portfolio-item-caption d-flex align-items-center justify-content-center h-100 w-100">
                            <div class="portfolio-item-caption-content text-center text-white"><i
                                    class="fas fa-plus fa-3x"></i></div>
                        </div>
                        <img class="img-fluid"
                            src="{{ asset('Freelancer/dist/assets/img/portfolio/submarine.png') }}" alt="..." />
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

<!-- Services Section -->
<section class="page-section bg-primary text-white mb-0" id="services">
    <div class="container">

        <h2 class="page-section-heading text-center text-uppercase text-white">
            خدماتنا
        </h2>

        <div class="divider-custom divider-light">
            <div class="divider-custom-line"></div>
            <div class="divider-custom-icon">
                <i class="fas fa-star"></i>
            </div>
            <div class="divider-custom-line"></div>
        </div>

        <div class="row justify-content-center">

            @forelse($services as $service)
                <div class="col-md-6 col-lg-4 mb-5">
                    <div class="text-center">

                        <div class="mb-3">
                            <i class="{{ $service->icon ?? 'fas fa-cogs' }} fa-3x"></i>
                        </div>

                        <h4 class="mb-3">
                            {{ $service->title }}
                        </h4>

                        <p class="lead">
                            {{ $service->description }}
                        </p>

                    </div>
                </div>
            @empty
                <p class="text-center">
                    لا توجد خدمات حالياً
                </p>
            @endforelse

        </div>

    </div>
</section>


<!-- Contact Section-->
<!-- Contact Section -->
<section class="page-section" id="contact">
    <div class="container">

        <h2 class="page-section-heading text-center text-uppercase text-secondary mb-0">
            تواصل معنا
        </h2>

        <div class="divider-custom">
            <div class="divider-custom-line"></div>
            <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
            <div class="divider-custom-line"></div>
        </div>

        {{-- رسالة نجاح --}}
        @if(session('success_contact'))
            <div class="alert alert-success text-center">
                {{ session('success_contact') }}
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">

                <form method="POST" action="{{ route('contact.store') }}">
                    @csrf

                    <div class="form-floating mb-3">
                        <input class="form-control" id="name" type="text" name="name"
                               placeholder="Name" value="{{ old('name') }}" />
                        <label for="name">الاسم</label>
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-floating mb-3">
                        <input class="form-control" id="email" type="email" name="email"
                               placeholder="Email" value="{{ old('email') }}" />
                        <label for="email">البريد الإلكتروني</label>
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-floating mb-3">
                        <input class="form-control" id="phone" type="text" name="phone"
                               placeholder="Phone" value="{{ old('phone') }}" />
                        <label for="phone">رقم الجوال (اختياري)</label>
                        @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-floating mb-3">
                        <textarea class="form-control" id="message" name="message"
                                  placeholder="Message" style="height: 10rem">{{ old('message') }}</textarea>
                        <label for="message">رسالتك</label>
                        @error('message') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <button class="btn btn-primary btn-xl" type="submit">
                        إرسال
                    </button>

                </form>

            </div>
        </div>

    </div>
</section>

@if(false)
<section class="page-section" id="contact">
    <div class="container">
        <!-- Contact Section Heading-->
        <h2 class="page-section-heading text-center text-uppercase text-secondary mb-0">Contact Me</h2>
        <!-- Icon Divider-->
        <div class="divider-custom">
            <div class="divider-custom-line"></div>
            <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
            <div class="divider-custom-line"></div>
        </div>
        {{-- رسالة نجاح --}}
        @if(session('success_contact'))
            <div class="alert alert-success text-center">
                {{ session('success_contact') }}
            </div>
        @endif

        <!-- Contact Section Form-->
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">
                <!-- * * * * * * * * * * * * * * *-->
                <!-- * * SB Forms Contact Form * *-->
                <!-- * * * * * * * * * * * * * * *-->
                <!-- This form is pre-integrated with SB Forms.-->
                <!-- To make this form functional, sign up at-->
                <!-- https://startbootstrap.com/solution/contact-forms-->
                <!-- to get an API token!-->
                <!-- <form id="contactForm" data-sb-form-api-token="API_TOKEN"> -->
                     <form method="POST" action="{{ route('contact.store') }}">
                    @csrf
                    <!-- Name input-->
                    <div class="form-floating mb-3">
                        <input class="form-control" id="name" type="text" placeholder="Enter your name..."
                            data-sb-validations="required" />
                        <label for="name">Full name</label>
                        <div class="invalid-feedback" data-sb-feedback="name:required">A name is required.</div>
                    </div>
                    <!-- Email address input-->
                    <div class="form-floating mb-3">
                        <input class="form-control" id="email" type="email" placeholder="name@example.com"
                            data-sb-validations="required,email" />
                        <label for="email">Email address</label>
                        <div class="invalid-feedback" data-sb-feedback="email:required">An email is required.
                        </div>
                        <div class="invalid-feedback" data-sb-feedback="email:email">Email is not valid.</div>
                    </div>
                    <!-- Phone number input-->
                    <div class="form-floating mb-3">
                        <input class="form-control" id="phone" type="tel" placeholder="(123) 456-7890"
                            data-sb-validations="required" />
                        <label for="phone">Phone number</label>
                        <div class="invalid-feedback" data-sb-feedback="phone:required">A phone number is
                            required.</div>
                    </div>
                    <!-- Message input-->
                    <div class="form-floating mb-3">
                        <textarea class="form-control" id="message" type="text" placeholder="Enter your message here..."
                            style="height: 10rem" data-sb-validations="required"></textarea>
                        <label for="message">Message</label>
                        <div class="invalid-feedback" data-sb-feedback="message:required">A message is required.
                        </div>
                    </div>
                    <!-- Submit success message-->
                    <!---->
                    <!-- This is what your users will see when the form-->
                    <!-- has successfully submitted-->
                    <div class="d-none" id="submitSuccessMessage">
                        <div class="text-center mb-3">
                            <div class="fw-bolder">Form submission successful!</div>
                            To activate this form, sign up at
                            <br />
                            <a
                                href="https://startbootstrap.com/solution/contact-forms">https://startbootstrap.com/solution/contact-forms</a>
                        </div>
                    </div>
                    <!-- Submit error message-->
                    <!---->
                    <!-- This is what your users will see when there is-->
                    <!-- an error submitting the form-->
                    <div class="d-none" id="submitErrorMessage">
                        <div class="text-center text-danger mb-3">Error sending message!</div>
                    </div>
                    <!-- Submit Button-->

                    <button class="btn btn-primary btn-xl " id="submitButton" type="submit">Send</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endif
