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
    <title>Masoterapia</title>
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
<!-- header section end -->
<!-- doctor section start -->
<div class="doctor_section layout_padding">
    <div class="container">
        <div class="row">
            <div class="col-md-6 padding_top0">
                <h4 class="about_text">El mejor tratamiento para el estres</h4>
                <h1 class="highest_text">Masoterapia</h1>
                <p class="lorem_text">La masoterapia es una técnica terapéutica que se utiliza en fisioterapia para tratar diversas afecciones del cuerpo humano a través del masaje y la aplicación de técnicas manuales. Consiste en la aplicación de presión a los tejidos blandos del cuerpo, como músculos, tendones y ligamentos, con el objetivo de mejorar la circulación sanguínea, reducir el dolor, aliviar la tensión muscular y mejorar la flexibilidad y movilidad de las articulaciones.

                    La importancia de la masoterapia reside en su capacidad para aliviar el estrés , disminuir el dolor y la tensión muscular , favorecer el drenaje linfático , aumentando la absorción del líquido corporal, mejorar la circulación sanguínea, mejorar la flexibilidad muscular y en la rehabilitación post operatoria. La masoterapia puede ser utilizada en conjunto con otros tratamientos terapéuticos para mejorar y complementar los resultados del tratamiento. Además, la masoterapia se puede aplicar en distintas áreas de la anatomía , lo que permite tratar una gran variedad de afecciones.</p>
            </div>
            <div class="col-md-6">
                <div class="image_4"><img src="{{asset('images/nancy.png')}}"></div>
            </div>
        </div>
    </div>
</div>
<!-- doctor section end -->
<!-- footer section start -->
<!-- info section -->
<div class="info_section layout_padding">
    <div class="container ">
        <center><h3 style="color: #FFFFFF">Contactanos por:</h3></center>
        <div class="info_content">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-center align-items-lg-baseline">
                <div class="social-box">
                    <a href="{{'https://api.whatsapp.com/send?phone=584169564822'}}">
                        <img src="{{asset('images/call-icon.png')}}" alt="" />
                    </a>
                    <a href="{{'https://instagram.com/espacioesteticove?igshid=YmMyMTA2M2Y='}}">
                        <img src="{{asset('images/instagram-icon.png')}}" alt="" />
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end info section -->
<!-- footer section end -->
<!-- copyright section start -->
<div class="copyright_section">
    <div class="container">
        <p class="copyright">2023 All Rights Reserved. Design by Newrizons</p>
    </div>
</div>
{{--<script src="js/jquery.min.js"></script>--}}
{{--<script src="js/popper.min.js"></script>--}}
{{--<script src="js/bootstrap.bundle.min.js"></script>--}}
{{--<script src="js/jquery-3.0.0.min.js"></script>--}}
{{--<script src="js/plugin.js"></script>--}}
{{--<!-- sidebar -->--}}
{{--<script src="js/jquery.mCustomScrollbar.concat.min.js"></script>--}}
{{--<script src="js/custom.js"></script>--}}
{{--<!-- javascript -->--}}
{{--<script src="js/owl.carousel.js"></script>--}}
{{--<script src="https:cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.js"></script>--}}
</body>
</html>
