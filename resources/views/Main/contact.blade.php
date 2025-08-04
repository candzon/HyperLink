@extends('layouts.app')

@section('content')
    <style>
        .bg-blur-fixed {
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            filter: blur(8px);
            z-index: -1;
        }
    </style>

    <div class="bg-blur-fixed" style="background-image: url('{{ asset('assets/img/bg/contact-bg.webp') }}');"></div>

    <div style="margin: 0; padding: 0; position: relative; z-index: 1;">
        <main class="main">

            <!-- Page Title -->
            <div class="page-title">
                <div class="container d-lg-flex justify-content-between align-items-center">
                    <h2 style="font-weight: 700; font-size: 24px;">Contact</h2>
                </div>
            </div><!-- End Page Title -->

            <!-- Contact Section -->
            <section id="contact" class="contact section">

                <div class="container" data-aos="fade-up" data-aos-delay="100">
                    <div class="contact-main-wrapper">
                        <div class="map-wrapper">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.5762246346408!2d106.73290761104586!3d-6.187422393774265!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f70042f5d65d%3A0xbc13715834911fe4!2sPT.%20Dua%20Farma%20Mahakarsa!5e0!3m2!1sen!2sid!4v1752122413466!5m2!1sen!2sid"
                                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>

                        <div class="contact-content">
                            <div class="contact-cards-container" data-aos="fade-up" data-aos-delay="300">
                                <div class="contact-card">
                                    <div class="icon-box">
                                        <i class="bi bi-geo-alt"></i>
                                    </div>
                                    <div class="contact-text">
                                        <h4>Location</h4>
                                        <p>Rukan Puri Sentra Niaga Blok T1 No. 36, RT.1/RW.2, Kembangan Sel., Jakarta, Kota
                                            Jakarta Barat, Daerah Khusus Ibukota Jakarta 11610</p>
                                    </div>
                                </div>

                                <div class="contact-card">
                                    <div class="icon-box">
                                        <i class="bi bi-envelope"></i>
                                    </div>
                                    <div class="contact-text">
                                        <h4>Email</h4>
                                        <p>info@duafarma.co.id</p>
                                    </div>
                                </div>

                                <div class="contact-card">
                                    <div class="icon-box">
                                        <i class="bi bi-telephone"></i>
                                    </div>
                                    <div class="contact-text">
                                        <h4>Call</h4>
                                        <p>021-22541659</p>
                                    </div>
                                </div>

                                <div class="contact-card">
                                    <div class="icon-box">
                                        <i class="bi bi-clock"></i>
                                    </div>
                                    <div class="contact-text">
                                        <h4>Open Hours</h4>
                                        <p>Monday-Friday: 9AM - 4PM</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </section><!-- /Contact Section -->

        </main>
    </div>
@endsection
