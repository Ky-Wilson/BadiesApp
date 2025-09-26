<!DOCTYPE html>
<html lang="en" data-layout-mode="light_mode">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="Logiciel de gestion de stock">
    <meta name="keywords"
        content="logiciel de gestion de stock {{ $settings->entreprise ?? ' '}}">
    <meta name="author" content="Romeo kouassi">
    <meta name="robots" content="Romeo kouassi, {{ $settings->entreprise ?? ' '}}">
    <title>{{ $settings->entreprise ?? ' ' }} || CONNEXION</title>

    <script src="{{asset('assets/js/theme-script.js')}}" type="text/javascript"></script>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <!-- Datetimepicker CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datetimepicker.min.css') }}">

    <!-- animation CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">

    <!-- Select2 CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/plugins/toastr/toastr.css')}}" >
    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            position: relative;
            overflow: hidden;
        }
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url({{ asset('assets/img/login-bg.jpg') }}) no-repeat center center;
            background-size: cover;
            opacity: 0.8;
            z-index: -2;
        }
        .login-content {
            animation: fadeIn 0.8s ease-out;
        }
        .login-content {
            background: rgba(255, 255, 255, 0.1);
            padding: 40px;
            border-radius: 20px;
            backdrop-filter: blur(8px);
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.4);
            transform-style: preserve-3d;
            perspective: 1000px;
            transition: transform 0.3s ease;
            width: 300px;
            z-index: 1;
        }
        .login-wrapper .login-content.user-login .login-userset {
            /*background: #ffffff;*/
            box-shadow: 0px 4px 60px 0px rgba(190, 190, 190, 0.27);
            margin: 0;
            padding: 40px;
            /*border: 1px solid #e8ebed;*/
            }
    </style>
</head>

<body>
    <div id="global-loader">
        <div class="whirly-loader"> </div>
    </div>
    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <div class="account-content">
            <div class="login-wrapper login-new">
                <div class="container">
                    <div class="login-content user-login">
                        
                        <form action="{{ route('connexion') }}" method="POST">
                            @csrf
                            <div class="login-userset">
                                <div class="login-logo">
                                    <img src="{{asset('assets/img/'. $settings->logo)}}" alt="Logo">
                                </div>
                                
                                <div class="login-userheading text-center">
                                    <h3>Connexion || Tableau de bord</h3>
                                    <!--<h4>Votre adresse mail et mot de passe est requis pour la connexion.</h4>-->
                                </div>
                                
                                <div class="form-login">
                                    <label class="form-label">E-mail ou Nom d'utilisateur</label>
                                    <div class="form-addons">
                                        <input type="text" name="email" class="form-control" value="{{ old('email') }}">
                                        <img src="{{ asset('assets/img/icons/mail.svg') }}" alt="Icone">
                                    </div>
                                    @error('email')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-login">
                                    <label>Mot de passe</label>
                                    <div class="pass-group">
                                        <input type="password" name="password" class="form-control">
                                        <span class="fas toggle-password fa-eye-slash"></span>
                                    </div>
                                    @error('password')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="form-login authentication-check">
                                    <label class="checkboxs ps-4 mb-0 pb-0 line-height-1">
                                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                        <span class="checkmarks"></span>Se souvenir de moi
                                    </label>
                                </div>
                                
                                <div class="form-login">
                                    <button class="btn btn-login" type="submit">SE CONNECTER</button>
                                </div>
                            </div>
                        </form>
                        
                    
                    </div>
                    <div class="my-4 d-flex justify-content-center align-items-center copyright-text">
                        <p class="text-white">Copyright &copy; 2025 Softsys. Tous droits reservés.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- jQuery -->
    <script src="{{asset('assets/js/jquery-3.7.1.min.js')}}" type="text/javascript"></script>

    <!-- Feather Icon JS -->
    <script src="{{asset('assets/js/feather.min.js')}}" type="text/javascript"></script>

    <!-- Slimscroll JS -->
    <script src="{{asset('assets/js/jquery.slimscroll.min.js')}}" type="text/javascript"></script>

    <!-- Bootstrap Core JS -->
    <script src="{{asset('assets/js/bootstrap.bundle.min.js')}}" type="text/javascript"></script>

    <!-- Chart JS -->
    <script src="{{asset('assets/plugins/apexchart/apexcharts.min.js')}}" type="text/javascript"></script>
    <script src="{{asset('assets/plugins/apexchart/chart-data.js')}}" type="text/javascript"></script>

    <!-- Sweetalert 2 -->
    <script src="{{asset('assets/plugins/sweetalert/sweetalert2.all.min.js')}}" type="text/javascript"></script>
    <script src="{{asset('assets/plugins/sweetalert/sweetalerts.min.js')}}" type="text/javascript"></script>

    <!-- toastr  -->
    <script src="{{asset('assets/plugins/toastr/toastr.js')}}" type="text/javascript"></script>
    <script src="{{asset('assets/plugins/toastr/toastr.min.js')}}" type="text/javascript"></script>
    <!-- Custom JS -->

    <script src="{{asset('assets/js/script.js')}}" type="text/javascript"></script>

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
</body>

</html>
