<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Dashboard</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-icons.css" rel="stylesheet" />

    <link id="pagestyle" href="{{ asset('assets/css/argon-dashboard.css?v=2.1.0') }}" rel="stylesheet" />

    <!-- @stack('style') -->
</head>

<body class="g-sidenav-show bg-gray-100">
    <div class="min-height-300 bg-dark position-absolute w-100"></div>

    @if(View::exists('layout.sidebar'))
      @include('layout.sidebar')
  @endif

    <main class="main-content position-relative border-radius-lg">
        @include('layout.navbar')

        <div class="container-fluid py-4">
            @yield('content')

            @if(View::exists('layout.footer'))
            @include('layout.footer')
        @endif
        </div>
    </main>

    <!-- <script src="{{ asset('assets/js/core/popper.min.js') }}"></script> -->
    <!-- <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script> -->
    <!-- @stack('script') -->
</body>

</html>
