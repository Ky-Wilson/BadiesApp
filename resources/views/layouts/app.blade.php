<!DOCTYPE html>
<html lang="en" data-layout-mode="light_mode">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="Logiciel de gestion de stock">
    <meta name="keywords" content="logiciel de gestion de stock {{ $settings->entreprise }}">
    <meta name="author" content="Romeo kouassi">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="Romeo kouassi, {{ $settings->entreprise }}">
    <title>{{ $settings->entreprise }} || TABLEAU DE BORD</title>

    <script src="{{asset('assets/js/theme-script.js')}}" type="text/javascript"></script>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <!-- Datetimepicker CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datetimepicker.min.css') }}">

    <!-- animation CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/feather.css') }}">
    <!-- Select2 CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">

    <!-- Bootstrap Tagsinput CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">

    <!-- Datatable CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/dataTables.bootstrap5.min.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/plugins/toastr/toatr.css')}}" >
    
    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/plugins/summernote/summernote-bs4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">

    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/owlcarousel/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/owlcarousel/owl.theme.default.min.css') }}">


</head>

<body>
    <div id="global-loader">
        <div class="whirly-loader"> </div>
    </div>
    <!-- Main Wrapper -->
    <div class="main-wrapper">

        <!-- Header -->
        @include('partials.header')
        <!-- /Header -->

        <!-- Sidebar -->
        @include('partials.sidebar')
        <!-- /Sidebar -->

        <!-- Sidebar -->
        @include('partials.sidebar-collapse')
        <!-- /Sidebar -->

        <!-- Sidebar -->
        @include('partials.sidebar-horizontal')
        <!-- /Sidebar -->

        <div class="page-wrapper">
            <div class="content">
                @yield('content')
            </div>
        </div>

    </div>
    <!-- /Main Wrapper -->

    <!-- jQuery -->
    <script src="{{asset('assets/js/jquery-3.7.1.min.js')}}" type="text/javascript"></script>

    <!-- Feather Icon JS -->
    <script src="{{asset('assets/js/feather.min.js')}}" type="text/javascript"></script>

    <script src="{{asset('assets/js/jquery.dataTables.min.js')}}" type="text/javascript"></script>
    <script src="{{asset('assets/js/dataTables.bootstrap5.min.js')}}" type="text/javascript"></script>
    
    <!-- Slimscroll JS -->
    <script src="{{asset('assets/js/jquery.slimscroll.min.js')}}" type="text/javascript"></script>

    <!-- Bootstrap Core JS -->
    <script src="{{asset('assets/plugins/select2/js/select2.min.js')}}" type="text/javascript"></script>

    <script src="{{asset('assets/plugins/summernote/summernote-bs4.min.js')}}" type="text/javascript"></script>
    <script src="{{asset('assets/js/bootstrap.bundle.min.js')}}" type="text/javascript"></script>
    <!-- Chart JS -->
    <script src="{{asset('assets/plugins/apexchart/apexcharts.min.js')}}" type="text/javascript"></script>
    <script src="{{asset('assets/plugins/apexchart/chart-data.js')}}" type="text/javascript"></script>

    <script src="{{asset('assets/js/moment.min.js')}}" type="text/javascript"></script>
    <script src="{{asset('assets/js/bootstrap-datetimepicker.min.js')}}" type="text/javascript"></script>
    <script src="{{asset('assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.js')}}" type="text/javascript"></script>

    <!-- Sweetalert 2 -->
    <script src="{{asset('assets/plugins/sweetalert/sweetalert2.all.min.js')}}" type="text/javascript"></script>
    <script src="{{asset('assets/plugins/sweetalert/sweetalerts.min.js')}}" type="text/javascript"></script>

    <!-- toastr  -->
    <script src="{{asset('assets/plugins/toastr/toastr.js')}}" type="text/javascript"></script>
    <script src="{{asset('assets/plugins/toastr/toastr.min.js')}}" type="text/javascript"></script>

    <!-- Custom JS -->

    <script src="{{asset('assets/js/script.js')}}" type="text/javascript"></script>

    <script src="{{asset('assets/plugins/owlcarousel/owl.carousel.min.js')}}" type="text/javascript"></script>
    
    <script src="{{asset('assets/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js')}}" data-cf-settings="c90320d9420f87347508a3f0-|49" defer=""></script>

    
    <script>
        @if (Session::has('message'))
            var type = "{{ Session::get('alert-type', 'info') }}"
            switch (type) {
                case 'info':

                    toastr.options.timeOut = 10000;
                    toastr.info("{{ Session::get('message') }}");
                    var audio = new Audio('audio.mp3');
                    audio.play();
                    break;
                case 'success':

                    toastr.options.timeOut = 10000;
                    toastr.success("{{ Session::get('message') }}");
                    var audio = new Audio('audio.mp3');
                    audio.play();

                    break;
                case 'warning':

                    toastr.options.timeOut = 10000;
                    toastr.warning("{{ Session::get('message') }}");
                    var audio = new Audio('audio.mp3');
                    audio.play();

                    break;
                case 'error':

                    toastr.options.timeOut = 10000;
                    toastr.error("{{ Session::get('message') }}");
                    var audio = new Audio('audio.mp3');
                    audio.play();

                    break;
            }
        @endif
    </script>
<script>
    @if (session('success'))
        Swal.fire({
            title: "Succès",
            text: "{{ session('success') }}",
            icon: "success"
        });
    @endif
    @if (session('warning'))
    Swal.fire({
            title: "Désolé",
            html: "{{ session('warning') }}",
            icon: "warning"
        });
    @endif
    @if (session('error'))
        Swal.fire({
                title: "Erreur",
                text: "{{ session('error') }}",
                icon: "error"
        });
    @endif
    @if ($errors->any())
        Swal.fire({
                title: "Erreurs",
                text: "{{ $errors->first() }}",
                icon: "error"
        });
    @endif
</script>
</body>

</html>
