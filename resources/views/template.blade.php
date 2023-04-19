<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- mobile metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="initial-scale=1, maximum-scale=1">
    <!-- site metas -->
    <title>Espacio estetico</title>
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">
   @include('templates.links')
</head>
<body>

@include('templates.header')

@include('templates.banners')

@include('templates.about')

@include('templates.care-section')
<!-- services section start -->
<div class="services_section layout_padding">
    <div class="container">
        <div class="row">
{{--            <div class="col-lg-4">--}}
{{--                <div class="call_box">--}}
{{--                    <div class="call_image"><img src="images/call-icon.png"></div>--}}
{{--                    <h2 class="emergency_text">Emergency Cases</h2>--}}
{{--                    <h1 class="call_text">1-800-400-5768</h1>--}}
{{--                    <p class="dolor_text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod  </p>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            <div class="col-lg-4">--}}
{{--                <div class="call_box active">--}}
{{--                    <div class="call_image"><img src="images/time-seat-icon.png"></div>--}}
{{--                    <h2 class="emergency_text">Doctors timetable</h2>--}}
{{--                    <h1 class="call_text">1-800-400-5768</h1>--}}
{{--                    <p class="dolor_text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod  </p>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            <div class="col-lg-4">--}}
{{--                <div class="call_box">--}}
{{--                    <div class="call_image"><img src="images/watch-icon.png"></div>--}}
{{--                    <h2 class="emergency_text">Opening hours</h2>--}}
{{--                    <h1 class="call_text">1-800-400-5768</h1>--}}
{{--                    <p class="dolor_text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod  </p>--}}
{{--                </div>--}}
{{--            </div>--}}
        </div>
    </div>
</div>
<!-- services section end -->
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

{{--@include('templates.appointment')--}}
<!-- footer section start -->
@include('templates.info')
<!-- footer section end -->
@include('templates.copyright')
<!-- Javascript files-->
<script src="{{asset('js/jquery.min.js')}}"></script>
<script src="{{asset('js/popper.min.js')}}"></script>
<script src="{{asset('js/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('js/jquery-3.0.0.min.js')}}"></script>
<script src="{{asset('js/plugin.js')}}"></script>
<!-- sidebar -->
<script src="{{asset('js/jquery.mCustomScrollbar.concat.min.js')}}"></script>
<script src="{{asset('js/custom.js')}}"></script>
<!-- javascript -->
<script src="{{asset('js/owl.carousel.js')}}"></script>
<script src="{{asset('https:cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.js')}}"></script>
</body>
</html>
