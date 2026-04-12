
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'RZF Software - Professional Application Developer')</title>
    <meta name="description" content="@yield('description', 'RZF Software - Solusi Aplikasi Kasir & Keuangan, Custom Aplikasi Profesional di Kuningan, Jawa Barat')">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('rzf/assets/images/rzfpng') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('rzf/assets/images/rzf.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('rzf/assets/images/rzf.png') }}">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Raleway:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Font Awesome 6 (Free) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Slick Slider CSS -->
    <link rel="stylesheet" href="{{ asset('rzf/assets/css/slick/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('rzf/assets/css/slick/slick-theme.css') }}">

    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('rzf/assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('rzf/assets/css/iconfont.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('rzf/assets/css/font-awesome.min.css') }}"> --}} {{-- Digantikan dengan Font Awesome 6 --}}
    <link rel="stylesheet" href="{{ asset('rzf/assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('rzf/assets/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('rzf/assets/css/bootsnav.css') }}">

    <!-- For Plugins external css -->
    <link rel="stylesheet" href="{{ asset('rzf/assets/css/plugins.css') }}">

    <!-- Theme custom css -->
    <link rel="stylesheet" href="{{ asset('rzf/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('rzf/assets/css/colors/maron.css') }}">

    <!-- Theme Responsive css -->
    <link rel="stylesheet" href="{{ asset('rzf/assets/css/responsive.css') }}">

    <!-- Modernizr JS -->
    <script src="{{ asset('rzf/assets/js/vendor/modernizr-2.8.3-respond-1.4.2.min.js') }}"></script>
</head>