@extends('layouts.app')

@section('content')

    <body class="index-page">
        <main class="main">
            <!-- Course Categories Section -->
            <section id="course-categories" class="course-categories section">

                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>Kategori PRTL</h2>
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
