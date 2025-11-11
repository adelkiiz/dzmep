<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
<head>
        <meta charset="UTF-8">
        <title>AGROLOG</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Font Icon -->
    <link rel="stylesheet" href="{{ asset('assets3/css/material-design-iconic-font.min.css') }}">

    <!-- Main css -->
    <link rel="stylesheet" href="{{ asset('assets3/css/style.css') }}">
  @component('industry.head')
    @endcomponent

    <title>{{ config('app.name', 'Agrolog') }}</title>
  
</head>
<body >
<div class="main">

<!-- Sing in  Form -->
<section class="sign-in">
    <div class="container col-8">
   
        <div class="signin-content">
       <center><img src="{{asset('storage/logo.png')}}" alt="sing up image" class='mt-2' >   </center> 
            <div class="signin-form mt-3">
              
                <form method="POST" action='{{route("login")}}' class="register-form" id="login-form">
                {{ csrf_field() }}
                    <div class="form-group">
                        <label for="your_name" style='margin-left:10px;'><i class="zmdi zmdi-account material-icons-name"></i></label>
                        <input type="text" name="email" id="your_name" placeholder="Votre E-mail"/>
                    </div>
                    <div class="form-group">
                        <label for="your_pass" style='margin-left:10px;'><i class="zmdi zmdi-lock"></i></label>
                        <input type="password" name="password" id="your_pass" placeholder="Mot de passe"/>
                    </div>
                    <div class="form-group form-button">
                        <input type="submit" name="signin" style='BACKGROUND-color:#9ACD32' id="signin" class="form-submit" value="Connecter"/>
                    </div>
                </form>
               
            </div>
        </div>
    </div>
</section>

</div>
</body>
</html>
