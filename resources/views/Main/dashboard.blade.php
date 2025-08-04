@extends('layouts.app')

@section('content')

    <body class="index-page">
        <main class="main">
            <!-- Courses Hero Section -->
            <section id="courses-hero" class="courses-hero section light-background">
                <div class="hero-content">
                    <div class="container">
                        <div class="row align-items-center">

                            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                                <div class="hero-text">
                                    <h1>Satu Akses untuk Semua Kebutuhan Departemen</h1>
                                    <p style="text-align: justify; padding-right: 10px">Selamat datang di Hyperlink, portal internal perusahaan yang menyatukan seluruh
                                        tautan penting dari setiap departemen. Dirancang untuk memudahkan kolaborasi,
                                        mempercepat akses, dan meningkatkan efisiensi kerja di seluruh unit.</p>
                                </div>
                            </div>

                            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                                <div class="hero-image">
                                    <div class="main-image">
                                        <img src="assets/img/bg/dashboard-bg.jpeg"class="img-fluid">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </section><!-- /Courses Hero Section -->

            <!-- Course Categories Section -->
            <section id="course-categories" class="course-categories section">

                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>Department Categories</h2>
                </div><!-- End Section Title -->

                <div class="container" data-aos="fade-up" data-aos-delay="100">

                    <div class="row g-4">
                        {{-- Menampilkan daftar kategori departemen yang tersedia. --}}
                        @foreach ($departments as $index => $department)
                            @php
                                $aosDelay = 100 + $index * 50;
                            @endphp
                            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6" data-aos="zoom-in"
                                data-aos-delay="{{ $aosDelay }}">
                                <a href="{{ route('links.byDepartment', $department->slug) }}" class="category-card">
                                    <div class="category-icon" style="background: {{ $department->bg_gradient }};">
                                        {{-- Menampilkan ikon departemen. --}}
                                        <i class="{{ $department->icon }}"></i>
                                    </div>
                                    <h5>{{ $department->name }}</h5>
                                    <span class="course-count">{{ $department->link_count }} Links</span>
                                </a>
                            </div>
                        @endforeach
                    </div>

                </div>

            </section><!-- /Course Categories Section -->
        </main>
    </body>
@endsection
