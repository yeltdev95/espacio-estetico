<!DOCTYPE html>
<html lang="en">
<head>
    <!-- basic -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- mobile metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="initial-scale=1, maximum-scale=1">
    <!-- site metas -->
    <title>Espacio estetico | Contacto</title>
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">
    @include('templates.links')
</head>
<body>
<!-- header section start -->
<div class="header_section">
    <nav class="destop_header navbar navbar-expand-lg navbar-light bg-light">
        <div class="logo"></div>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{route('index')}}">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('clear')}}">Limpieza Facial</a>
                </li>
                <li class="nav-item">
                    <a class="logo_main" href="{{route('index')}}"><img src="{{asset('images/logo.png')}}"></a>
                </li>
            </ul>
        </div>
    </nav>
</div>

<div class="info_section layout_padding">
    <div class="container ">
        <center><h3 style="color: #FFFFFF">Contactanos por:</h3></center>
        <div class="info_content">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-center align-items-lg-baseline">
                <div class="social-box">
                    <a href="{{asset('https://api.whatsapp.com/send?phone=584169564822')}}">
                        <img src="{{asset('images/call-icon.png')}}" alt="" />
                    </a>
                    <a href="{{asset('https://instagram.com/espacioesteticove?igshid=YmMyMTA2M2Y=')}}">
                        <img src="{{asset('images/instagram-icon.png')}}" alt="" />
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="copyright_section">
    <div class="container">
        <p class="copyright">2023 All Rights Reserved. Design by Newrizons</p>
    </div>
</div>
</body>
</html>
