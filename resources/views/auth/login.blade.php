<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <title>Tolou Diapy - Connexion</title>
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />

    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <link href="{{ asset('templates/templateAdmin/assets/css/default/app.min.css') }}" rel="stylesheet" />
    </head>
<body class="pace-top">
    <div id="page-loader" class="fade show">
        <span class="spinner"></span>
    </div>
    <div class="login-cover">
        <div class="login-cover-image" style="background-image: url({{ asset('templates/templateAdmin/assets/img/login-bg/login-bg-17.jpg') }})" data-id="login-cover-image"></div>
        <div class="login-cover-bg"></div>
    </div>
    <div id="page-container" class="fade">
        <div class="login login-v2" data-pageload-addclass="animated fadeIn">
            <div class="login-header">
                <div class="brand">
                    <span class="logo"></span> <b>Tolou Diapy</b> Admin
                </div>
                <div class="icon">
                    <i class="fa fa-lock"></i>
                </div>
            </div>
            <div class="login-content">
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form action="{{ route('login') }}" method="POST" class="margin-bottom-0">
                    @csrf

                    <div class="form-group m-b-20">
                        <input type="email" name="email" class="form-control form-control-lg" placeholder="Email Address" value="{{ old('email') }}" required autofocus />
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger" />
                    </div>

                    <div class="form-group m-b-20">
                        <input type="password" name="password" class="form-control form-control-lg" placeholder="Password" required autocomplete="current-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger" />
                    </div>

                    <div class="checkbox checkbox-css m-b-20">
                        <input type="checkbox" id="remember_me" name="remember" />
                        <label for="remember_me">
                            Remember Me
                        </label>
                    </div>

                    <div class="login-buttons">
                        <button type="submit" class="btn btn-success btn-block btn-lg">Sign me in</button>
                    </div>

                    <div class="m-t-20">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-white">Mot de passe oublié ?</a><br /><br />
                        @endif
                        Not a member yet? Click <a href="javascript:;" class="text-success">here</a> to register.
                    </div>
                </form>
            </div>
            </div>
        <ul class="login-bg-list clearfix">
            <li class="active"><a href="javascript:;" data-click="change-bg" data-img="{{ asset('templates/templateAdmin/assets/img/login-bg/login-bg-17.jpg') }}" style="background-image: url({{ asset('templates/templateAdmin/assets/img/login-bg/login-bg-17.jpg') }})"></a></li>
            <li><a href="javascript:;" data-click="change-bg" data-img="{{ asset('templates/templateAdmin/assets/img/login-bg/login-bg-16.jpg') }}" style="background-image: url({{ asset('templates/templateAdmin/assets/img/login-bg/login-bg-16.jpg') }})"></a></li>
            <li><a href="javascript:;" data-click="change-bg" data-img="{{ asset('templates/templateAdmin/assets/img/login-bg/login-bg-15.jpg') }}" style="background-image: url({{ asset('templates/templateAdmin/assets/img/login-bg/login-bg-15.jpg') }})"></a></li>
            <li><a href="javascript:;" data-click="change-bg" data-img="{{ asset('templates/templateAdmin/assets/img/login-bg/login-bg-14.jpg') }}" style="background-image: url({{ asset('templates/templateAdmin/assets/img/login-bg/login-bg-14.jpg') }})"></a></li>
            <li><a href="javascript:;" data-click="change-bg" data-img="{{ asset('templates/templateAdmin/assets/img/login-bg/login-bg-13.jpg') }}" style="background-image: url({{ asset('templates/templateAdmin/assets/img/login-bg/login-bg-13.jpg') }})"></a></li>
            <li><a href="javascript:;" data-click="change-bg" data-img="{{ asset('templates/templateAdmin/assets/img/login-bg/login-bg-12.jpg') }}" style="background-image: url({{ asset('templates/templateAdmin/assets/img/login-bg/login-bg-12.jpg') }})"></a></li>
        </ul>

    </div>
    <script src="{{ asset('templates/templateAdmin/assets/js/app.min.js') }}"></script>
    <script src="{{ asset('templates/templateAdmin/assets/js/theme/default.min.js') }}"></script>
    <script src="{{ asset('templates/templateAdmin/assets/js/demo/login-v2.demo.js') }}"></script>
    </body>
</html>
