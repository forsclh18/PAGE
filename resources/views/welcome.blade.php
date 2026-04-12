@extends('layouts.app')

@section('title', 'RZF Software')

@section('content')
    <!-- Home Sections -->
    <section id="home" class="home bg-black fix">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="main_home text-center">
                    <div class="col-md-12">
                        <div class="hello_slid">
                            @forelse($sliders as $slide)
                                <div class="slid_item">
                                    <div class="home_text">
                                        <h2 class="text-white">{{ $slide->title }}</h2>
                                        <h1 class="text-white">{{ $slide->subtitle }}</h1>
                                        <h3 class="text-white">- {{ $slide->text }} -</h3>
                                    </div>
                                    <div class="home_btns m-top-40">
                                        <a href="#contact" class="btn btn-primary m-top-20">Hubungi Kami</a>
                                        <a href="#business" class="btn btn-default m-top-20">Layanan Kami</a>
                                    </div>
                                </div>
                            @empty
                                <div class="slid_item">
                                    <div class="home_text">
                                        <h3 class="text-white">Tambahkan slider melalui
                                            <a href="/admin/sliders/create">Admin Panel</a>
                                        </h3>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div><!--End off row-->
        </div><!--End off container-->
    </section><!--End off Home Sections-->

    <!-- Featured Section (Services) -->
    <section id="features" class="features">
        <div class="container">
            <div class="main_features fix roomy-70">
                <div class="row">
                    @forelse($services as $service)
                        <div class="col-md-4">
                            <div class="features_item sm-m-top-30">
                                <div class="f_item_icon">
                                    <i class="fa {{ $service->icon ?? 'fa-cogs' }}"></i>
                                </div>
                                <div class="f_item_text">
                                    <h3>{{ $service->name }}</h3>
                                    <p>{{ Str::limit($service->description, 100) }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-md-12">
                            <div class="features_item text-center">
                                <p>Belum ada data layanan. Silakan tambahkan di admin panel.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- Business Section (About) -->
    <section id="business" class="business bg-grey roomy-70">
        <div class="container">
            <div class="row">
                <div class="main_business">
                    <div class="col-md-6">
                        <div class="business_slid">
                            <div class="slid_shap bg-grey"></div>
                            <div class="business_items text-center">
                                @foreach ($businessImages as $image)
                                    <div class="business_item">
                                        <div class="business_img">
                                            @if ($image->image_url)
                                                <img src="{{ $image->image_url }}" alt="{{ $image->alt_text }}">
                                            @elseif($image->image)
                                                <img src="{{ asset('storage/' . $image->image) }}"
                                                    alt="{{ $image->alt_text }}">
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="business_item sm-m-top-50">
                            <h2 class="text-uppercase">
                                <strong>{{ $profile->company_name ?? 'RZF Software' }}</strong>
                                {{ $profile->business_heading ?? 'Solusi IT Untuk Bisnis Anda' }}
                            </h2>
                            <ul>
                                <li><i class="fa fa-arrow-circle-right"></i> Aplikasi Kasir Modern</li>
                                <li><i class="fa fa-arrow-circle-right"></i> Manajemen Keuangan Digital</li>
                                <li><i class="fa fa-arrow-circle-right"></i> Custom Aplikasi Sesuai Kebutuhan</li>
                            </ul>
                            <p class="m-top-20">
                                {{ $profile->business_description ?? ($profile->description ?? 'RZF Software adalah perusahaan yang bergerak di bidang pengembangan aplikasi profesional, dengan spesialisasi pada aplikasi kasir & keuangan serta pembuatan custom aplikasi sesuai kebutuhan bisnis klien.') }}
                            </p>
                            <div class="business_btn">
                                <a href="#contact" class="btn btn-primary m-top-20">Hubungi Kami</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="product" class="product">
        <div class="container">
            <div class="main_product roomy-80">
                <div class="head_title text-center fix">
                    <h2 class="text-uppercase">Portfolio Kami</h2>
                    <h5>Hasil karya terbaik RZF Software untuk klien</h5>
                </div>

                <div class="row">
                    @forelse($portfolios as $portfolio)
                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <div class="port_item xs-m-top-30">
                                <div class="port_img">
                                    @php
                                        $imageSrc = null;
                                        if ($portfolio->image_url) {
                                            $imageSrc = $portfolio->image_url;
                                        } elseif (
                                            $portfolio->image &&
                                            filter_var($portfolio->image, FILTER_VALIDATE_URL)
                                        ) {
                                            $imageSrc = $portfolio->image;
                                        } elseif ($portfolio->image) {
                                            $imageSrc = asset('storage/' . $portfolio->image);
                                        } else {
                                            $imageSrc = asset('rzf/assets/images/default-portfolio.jpg');
                                        }
                                    @endphp

                                    <img src="{{ $imageSrc }}" alt="{{ $portfolio->title }}" class="img-fluid" />
                                    <div class="port_overlay text-center">
                                        <a href="{{ $imageSrc }}" class="popup-img">+</a>
                                    </div>
                                </div>
                                <div class="port_caption m-top-20">
                                    <h5>{{ $portfolio->title }}</h5>
                                    <h6>{{ $portfolio->category ?? 'Produk RZF' }}</h6>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-md-12 text-center">
                            <p>Belum ada data portfolio. Silakan tambahkan di admin panel.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section id="test" class="test bg-grey roomy-60 fix">
        <div class="container">
            <div class="row">
                <div class="main_test fix">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="head_title text-center fix">
                            <h2 class="text-uppercase">Tim Kami</h2>
                            <h5>Professional yang siap membantu bisnis Anda</h5>
                        </div>
                    </div>
                    @forelse($teams as $team)
                        <div class="col-md-3 col-sm-6">
                            <div class="test_item fix text-center m-top-30">
                                <div class="item_img">
                                    <img class="img-circle"
                                        src="{{ $team->image_url ? $team->image_url : asset('storage/' . $team->image) }}"
                                        alt="{{ $team->name }}" />
                                    <i class="fa fa-quote-left"></i>
                                </div>
                                <div class="item_text">
                                    <h5>{{ $team->name }}</h5>
                                    <h6>{{ $team->position }}</h6>
                                    <p>{{ Str::limit($team->bio ?? 'Anggota tim profesional RZF Software', 100) }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-md-12 text-center">
                            <p>Belum ada data tim. Silakan tambahkan di admin panel.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- <!-- Brand Section -->
    <section id="brand" class="brand fix roomy-80">
        <div class="container">
            <div class="row">
                <div class="main_brand text-center">
                    <div class="col-md-2 col-sm-4 col-xs-6">
                        <div class="brand_item sm-m-top-20">
                            <img src="{{ asset('rzf/assets/images/cbrand-img1.png') }}" alt="Brand 1" />
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-4 col-xs-6">
                        <div class="brand_item sm-m-top-20">
                            <img src="{{ asset('rzf/assets/images/cbrand-img2.png') }}" alt="Brand 2" />
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-4 col-xs-6">
                        <div class="brand_item sm-m-top-20">
                            <img src="{{ asset('rzf/assets/images/cbrand-img3.png') }}" alt="Brand 3" />
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-4 col-xs-6">
                        <div class="brand_item sm-m-top-20">
                            <img src="{{ asset('rzf/assets/images/cbrand-img4.png') }}" alt="Brand 4" />
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-4 col-xs-6">
                        <div class="brand_item sm-m-top-20">
                            <img src="{{ asset('rzf/assets/images/cbrand-img5.png') }}" alt="Brand 5" />
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-4 col-xs-6">
                        <div class="brand_item sm-m-top-20">
                            <img src="{{ asset('rzf/assets/images/cbrand-img6.png') }}" alt="Brand 6" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    <!-- Contact Section -->
<section id="contact" class="contact-section bg-grey roomy-70">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="head_title text-center fix">
                    <h2 class="text-uppercase">Hubungi Kami</h2>
                    <h5>Silakan isi form di bawah untuk konsultasi gratis</h5>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Informasi Kontak -->
            <div class="col-md-5">
                <div class="contact_info">
                    <h4>Informasi Kontak</h4>
                    <ul class="list-unstyled m-top-30">
                        <li class="m-top-20">
                            <i class="fa fa-map-marker"></i>
                            <strong>Alamat:</strong><br>
                            {{ $profile->address ?? 'Jl. Raya Darma, Kec. Darma, Kab. Kuningan, Jawa Barat 45562' }}
                        </li>
                        <li class="m-top-20">
                            <i class="fa fa-phone"></i>
                            <strong>Telepon:</strong><br>
                            <a href="tel:{{ $profile->phone ?? '(0232) 123456' }}">{{ $profile->phone ?? '(0232) 123456' }}</a>
                        </li>
                        <li class="m-top-20">
                            <i class="fa fa-envelope"></i>
                            <strong>Email:</strong><br>
                            <a href="mailto:{{ $profile->email ?? 'info@rzfsoftware.com' }}">{{ $profile->email ?? 'info@rzfsoftware.com' }}</a>
                        </li>
                        <li class="m-top-20">
                            <i class="fa fa-clock-o"></i>
                            <strong>Jam Operasional:</strong><br>
                            Senin - Jumat: 08:00 - 17:00 WIB
                        </li>
                    </ul>

                    <!-- Social Media -->
                    <div class="social-media m-top-30">
                        <h5>Ikuti Kami</h5>
                        <ul class="list-inline">
                            <li><a href="https://www.facebook.com/rzfsoftware" target="_blank"><i class="fa fa-facebook"></i></a></li>
                            <li><a href="https://x.com/rzfsoftware" target="_blank"><i class="fa fa-twitter"></i></a></li>
                            <li><a href="https://wa.me/6285129991331" target="_blank"><i class="fa fa-whatsapp"></i></a></li>
                            <li><a href="https://www.instagram.com/rzfsoftware" target="_blank"><i class="fa fa-instagram"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Form Kontak -->
            <div id="contact-form" class="col-md-7">
                <div class="contact_form">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fa fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fa fa-exclamation-circle"></i> Terjadi kesalahan. Silakan periksa form Anda.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label for="phone" class="form-label">Telepon (Opsional)</label>
                                    <input type="tel" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                           value="{{ old('phone') }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label for="message" class="form-label">Pesan <span class="text-danger">*</span></label>
                                    <textarea id="message" name="message" class="form-control @error('message') is-invalid @enderror"
                                              rows="5" required>{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-paper-plane"></i> Kirim Pesan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Contact & Footer -->
    <div id="contact" class="navbar-top bg-grey fix">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="navbar-callus text-left sm-text-center">
                        <ul class="list-inline">
                            <li>
                                <a href="tel:{{ $profile->phone ?? '(0232) 123456' }}">
                                    <i class="fa fa-phone"></i> Call us: {{ $profile->phone ?? '(0232) 123456' }}
                                </a>
                            </li>
                            <li>
                                <a href="mailto:{{ $profile->email ?? 'info@rzfsoftware.com' }}">
                                    <i class="fa fa-envelope-o"></i> Contact us:
                                    {{ $profile->email ?? 'info@rzfsoftware.com' }}
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="navbar-socail text-right sm-text-center">
                        <ul class="list-inline">
                            <li><a href="https://www.facebook.com/rzfsoftware" target="_blank"><i
                                        class="fa fa-facebook"></i></a></li>
                            <li><a href="https://x.com/rzfsoftware" target="_blank"><i class="fa fa-twitter"></i></a>
                            </li>
                            <a href="https://wa.me/628123456789" target="_blank">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                            <li><a href="https://www.instagram.com/rzfsoftware" target="_blank"><i
                                        class="fa fa-instagram"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to action section -->
    <section id="action" class="action bg-primary roomy-40">
        <div class="container">
            <div class="row">
                <div class="maine_action">
                    <div class="col-md-8">
                        <div class="action_item text-center">
                            <h2 class="text-white text-uppercase">
                                {{ $profile->cta_heading ?? 'Butuh Aplikasi untuk Bisnis Anda?' }}</h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="action_btn text-left sm-text-center">
                            <a href="#contact" class="btn btn-default">{{ $profile->cta_btn_text ?? 'Hubungi Kami' }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
