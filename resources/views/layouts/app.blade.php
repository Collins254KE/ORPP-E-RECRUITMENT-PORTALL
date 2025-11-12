<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ORPP E-Recruitment Portal')</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

     <link rel="icon" href="{{ asset('favicon.ico?v=2') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('favicon.ico?v=2') }}" type="image/x-icon">
    <!-- PNG Favicons -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">

    <!-- Android Icons -->
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('android-chrome-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('android-chrome-512x512.png') }}">

    <!-- Apple Touch Icon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    <!-- Web Manifest -->
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    <!-- Open Graph for social sharing -->
    <meta property="og:title" content="ORPP e-Recruitment Portal">
    <meta property="og:description" content="Login to the Office of the Registrar of Political Parties Recruitment Portal.">
    <meta property="og:image" content="{{ asset('images/orpp-logo.png') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">

    <!-- Structured Data for Google -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "url": "https://orpp-e-recruitment-portal-66a4.onrender.com",
      "logo": "https://orpp-e-recruitment-portal-66a4.onrender.com/favicon.ico",
      "name": "Office of the Registrar of Political Parties"
    }
    </script>

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f8fafc;
        }
        .header-logo {
            display: block;
            margin: 20px auto 10px auto;
            height: 200px; /* Increased image size */
        }
        .header-title {
            text-align: center;
            font-size: 1.8rem;
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 10px;
        }
    </style>

    @yield('styles')
</head>


<body>
<div id="app">

    <!-- Header with Logo and Title -->
    <div class="text-center py-3 bg-white shadow-sm">
        <img src="/assets/img/images.png" alt="ORPP Logo" class="header-logo">
        <div class="header-title">ORPP E-Recruitment Portal</div>
    </div>

  

    <main class="container py-4">
        @yield('content')
    </main>
</div>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
@if(session('fraud_warning'))
<script>
    document.addEventListener("DOMContentLoaded", function () {
        alert(" ORPP does not ask you to pay a fee to apply for or secure a job/interview. If you receive such communications in the name of the Office, it could be a fraud. Kindly report it to us.\n\nClick OK to proceed.");
    });
</script>
@endif


</body>
</html>
