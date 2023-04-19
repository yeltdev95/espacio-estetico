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
    <title>Espacio estetico | Limpieza facial</title>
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
            <div class="col-md-6">
                <div class="about_taital">
                    <h4 class="about_text">Limpieza facial</h4>
                    <h1 class="highest_text">Importancia</h1>
                    <p class="lorem_text">La limpieza facial es muy importante para mantener la salud de la piel del rostro . La piel acumula impurezas, grasa, células muertas y contaminación del ambiente, lo que puede obstruir los poros , lo que puede provocar la aparición de puntos negros, espinillas y otros tipos de irritación en la piel. Además de ello, una limpieza facial ayuda en la regeneración celular y en la producción de colágeno, lo que resulta en una piel más joven, radiante y saludable. La limpieza facial también ayuda en la eliminación de imperfecciones y manchas, logrando un cutis uniforme y rejuvenecido. Es recomendable que se realice una limpieza facial al menos una vez al mes para disfrutar de estos beneficios.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="image_2" href="#"><img src="{{asset('images/limpieza.jpg')}}"></div>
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
