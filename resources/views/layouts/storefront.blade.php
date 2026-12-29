<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >
    @php
        $atariTitles = [
            '/' => 'Vallas prefabricadas de hormigón en Tarragona',
            'all-models' => 'Catálogo de vallas de hormigón',
            'pilares' => 'Pilares de hormigón para vallados',
            'puertas' => 'Puertas metálicas para vehículos y peatones',
            'transporte' => 'Transporte y descarga de vallados',
            'instalacion-de-valla' => 'Instalación de vallas de hormigón',
            'pedir-valla' => 'Cómo pedir tu valla prefabricada',
            'contact' => 'Contacto y presupuestos en Tarragona',
            'component-gard' => 'Accesorios para vallas de hormigón',
            'calculadora-vallados' => 'Calculadora de paneles y pilares',
            'about-us' => 'Fabricantes de vallas de hormigón en Tarragona',
            'galerie' => 'Galería de vallados de hormigón',
            'decoration-jardin' => 'Decoración de jardín en hormigón',
            'info' => 'Guía de compra, transporte e instalación',
            'vallas/paneles-medida-especial' => 'Paneles de hormigón de medidas especiales',
        ];
        $atariPath = request()->path();
        $atariLabel = str_replace('-', ' ', request()->segment(2) ?? $atariPath);
        $atariTitle = $atariTitles[$atariPath] ?? (request()->is('products/*') ? strtoupper($atariLabel) . ' · Ficha de producto' : (request()->is('vallas/*') ? 'Vallas ' : '') . ucwords($atariLabel));
        $atariDescriptions = [
            '/' => 'Fabricantes de vallas prefabricadas de hormigón en Tarragona. Paneles y pilares para parcelas, fincas y jardines. Suministro en toda España.',
            'all-models' => 'Descubre el catálogo de vallas de hormigón prefabricado, modelos y acabados para tu cerramiento modular. Pide presupuesto de paneles y pilares.',
            'pilares' => 'Pilares prefabricados de hormigón para vallados modulares. Consulta los modelos y elige los adecuados para los paneles de tu cerramiento.',
            'about-us' => 'Conoce Prefabricados Atari, fabricante de vallas de hormigón en Tarragona. Asesoramiento para elegir modelos, calcular material y pedir presupuesto.',
            'transporte' => 'Consulta el transporte y descarga de tu vallado prefabricado. Calculamos los portes según destino, peso y acceso de la obra.',
            'contact' => 'Pide presupuesto de vallas prefabricadas de hormigón por teléfono, correo o WhatsApp. Indícanos medidas, modelo y código postal.',
            'calculadora-vallados' => 'Calcula cuántos paneles y pilares necesitas para tu vallado modular de hormigón. Introduce la longitud y altura del cerramiento.',
            'instalacion-de-valla' => 'Consulta cómo se instalan los paneles y pilares de un vallado modular de hormigón y qué documentación necesitas para la obra.',
            'pedir-valla' => 'Consulta los pasos para solicitar un presupuesto de vallado, confirmar el pedido y coordinar el suministro de paneles y pilares.',
            'galerie' => 'Descubre ejemplos de cerramientos y vallas prefabricadas de hormigón de Prefabricados Atari para fincas, parcelas y jardines.',
        ];
        $atariDescription = $atariDescriptions[$atariPath] ?? $atariTitle . '. Consulta los modelos, características y presupuesto de Prefabricados Atari.';
    @endphp
    @if (request()->is('login', 'register', 'logout', 'checkout', 'checkout/*', 'mis-favoritos', 'search'))
        <meta name="robots" content="noindex, follow">
    @endif
    <title>{{ $atariTitle }} | Prefabricados Atari</title>
    <meta
        name="description"
        content="{{ $atariDescription }}"
    >
    <link rel="stylesheet" type="text/css" href="{{ url('css/bootstrap.min.css') }}"><!-- BOOTSTRAP STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{ url('css/fontawesome/css/font-awesome.min.css') }}"><!-- FONTAWESOME STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{ url('css/flaticon.min.css') }}"><!-- FLATICON STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{ url('css/animate.min.css') }}"><!-- ANIMATE STYLE SHEET --> 
    <link rel="stylesheet" type="text/css" href="{{ url('css/owl.carousel.min.css') }}"><!-- OWL CAROUSEL STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{ url('css/bootstrap-select.min.css') }}"><!-- BOOTSTRAP SELECT BOX STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{ url('css/magnific-popup.min.css') }}"><!-- MAGNIFIC POPUP STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{ url('css/loader.min.css') }}"><!-- LOADER STYLE SHEET -->   
    <link rel="stylesheet" type="text/css" href="{{ url('css/style.css') }}"><!-- MAIN STYLE SHEET -->
    <link rel="stylesheet" type="text/css" class="skin" href="{{ url('css/skin/skin-5.css') }}"><!-- THEME COLOR CHANGE STYLE SHEET -->
    <!-- Alpine Plugins -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Alegreya+Sans:ital,wght@0,100;0,300;0,400;0,500;0,700;0,800;0,900;1,100;1,300;1,400;1,500;1,700;1,800;1,900&family=Alegreya:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <!-- Alpine Core -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- REVOLUTION SLIDER CSS -->
    <link rel="stylesheet" type="text/css" href="{{ url('plugins/revolution/revolution/css/settings.css') }}">
    <!-- REVOLUTION NAVIGATION STYLE -->
    <link rel="stylesheet" type="text/css" href="{{ url('plugins/revolution/revolution/css/navigation.css') }}">
    
    <!-- GOOGLE FONTS -->
    <link href='https://fonts.googleapis.com/css?family=Roboto:400,100,300,300italic,400italic,500,500italic,700,700italic,900italic,900' rel='stylesheet' type='text/css'>
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,300italic,400italic,600,600italic,700,800italic,800,700italic' rel='stylesheet' type='text/css'>
    <link href="https://fonts.googleapis.com/css?family=Crete+Round:400,400i&amp;subset=latin-ext" rel="stylesheet">
    
    <link
        rel="icon"
        href="{{ asset('favicon.ico') }}"
    >
    @livewireStyles
</head>

<body id="bg">

    <div class="page-wraper"> 
        @livewire('components.navigation')

        <main style="padding-top: 120px;">

            @if (session()->has('message'))
                <div class="row justify-content-center text-center mt-3">
                    <div class="col-md-8">
                        <div class="alert alert-success" role="alert">
                            {{ session('message') }}
                        </div>
                    </div>
                </div>
            @endif
        

            {{ $slot }}
        </main>

        <x-footer />

        @livewireScripts
    </div>

    <!-- JAVASCRIPT  FILES ========================================= --> 
<script   src="{{ url('js/jquery-3.6.1.min.js') }}"></script><!-- JQUERY.MIN JS -->
<script   src="{{ url('js/popper.min.js') }}"></script><!-- POPPER.MIN JS -->
<script   src="{{ url('js/bootstrap.min.js') }}"></script><!-- BOOTSTRAP.MIN JS -->
<script   src="{{ url('js/bootstrap-select.min.js') }}"></script><!-- FORM JS -->
<script   src="{{ url('js/jquery.bootstrap-touchspin.min.js') }}"></script><!-- FORM JS -->
<script   src="{{ url('js/magnific-popup.min.js') }}"></script><!-- MAGNIFIC-POPUP JS -->
<script   src="{{ url('js/waypoints.min.js') }}"></script><!-- WAYPOINTS JS -->
<script   src="{{ url('js/counterup.min.js') }}"></script><!-- COUNTERUP JS -->
<script   src="{{ url('js/waypoints-sticky.min.js') }}"></script><!-- COUNTERUP JS -->
<script   src="{{ url('js/isotope.pkgd.min.js') }}"></script><!-- MASONRY  -->
<script   src="{{ url('js/imagesloaded.pkgd.min.js') }}"></script><!-- MASONRY  -->
<script   src="{{ url('js/owl.carousel.min.js') }}"></script><!-- OWL  SLIDER  -->
<script   src="{{ url('js/scrolla.min.js') }}"></script><!-- ON SCROLL CONTENT ANIMTE   --> 
<script   src="{{ url('js/custom.js') }}"></script><!-- CUSTOM FUCTIONS  -->
<script   src="{{ url('js/shortcode.js') }}"></script><!-- SHORTCODE FUCTIONS  -->


<!-- SLIDER REVOLUTION -->
<script  src="{{ url('plugins/revolution/revolution/js/jquery.themepunch.tools.min.js') }}"></script>
<script  src="{{ url('plugins/revolution/revolution/js/jquery.themepunch.revolution.min.js') }}"></script>
<script  src="{{ url('plugins/revolution/revolution/js/extensions/revolution-plugin.js') }}"></script>

<!-- REVOLUTION SLIDER SCRIPT FILES -->
<script  src="{{ url('js/rev-script-4.js') }}"></script>




<a href="/calculadora-vallados" title="Calculadora de vallas y mallas" class="btn-calculadora">
      <i class="fa fa-calculator"></i>
      <p>Calculadora</p>
</a>

<a href="https://api.whatsapp.com/send?phone=34661015962" class="float" target="_blank" rel="noopener noreferrer" aria-label="Contactar por WhatsApp">
<i class="fa fa-whatsapp my-float"></i>
</a>
</body>

</html>
