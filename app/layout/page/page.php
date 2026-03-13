<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title><?= $this->_titlepage ?></title>
    <?php $infopageModel = new Page_Model_DbTable_Informacion();
    $infopage = $infopageModel->getById(1);
    ?>

    <link rel="stylesheet" type="text/css" href="/scripts/carousel/carousel.css">
    <link rel="stylesheet" href="/components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/components/aos/dist/aos.css">
    <link rel="stylesheet" href="/skins/page/css/global.css?v=35.1">
    <link rel="stylesheet" href="/components/bootstrap-fileinput/css/fileinput.css">
    <link href='http://fonts.googleapis.com/css?family=Arizonia' rel='stylesheet' type='text/css'>
    <link href='http://fonts.googleapis.com/css?family=Great+Vibes' rel='stylesheet' type='text/css'>
    <link
        href="https://fonts.googleapis.com/css2?family=Euphoria+Script&family=Homemade+Apple&family=Miss+Fajardose&display=swap"
        rel="stylesheet">
    <link rel="shortcut icon" href="/images/<?= $infopage->info_pagina_favicon; ?>">
    <script type="text/javascript" id="www-widgetapi-script"
        src="https://s.ytimg.com/yts/jsbin/www-widgetapi-vflS50iB-/www-widgetapi.js" async=""></script>



    <!-- fresco -->
    <script type="text/javascript" src="https://code.jquery.com/jquery-3.1.1.min.js"></script>
    <script type="text/javascript" src="/components/fresco/dist/js/fresco.min.js"></script>
    <link rel="stylesheet" type="text/css" href="/components/fresco/dist/css/fresco.css" />
    <!-- fin fresco -->
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://www.youtube.com/player_api"></script>
    <script src="/components/jquery/dist/jquery.min.js"></script>
    <script src="/scripts/popper.min.js"></script>
    <script src="/components/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="/components/aos/dist/aos.js"></script>
    <script src="/components/bootstrap-validator/dist/validator.min.js"></script>
    <script src="/components/bootstrap-fileinput/js/fileinput.min.js"></script>
    <script src="/components/bootstrap-fileinput/js/locales/es.js"></script>
    <script type="text/javascript" src="/scripts/carousel/carousel.js"></script>
    <script src="/skins/page/js/main.js?v=35.3"></script>
    <!-- <script src='https://www.google.com/recaptcha/api.js'></script> -->




    <meta name=”description” content=”<?= $this->_data['meta_description']; ?>” />
    <meta name=”keywords” content=”<?= $this->_data['meta_keywords']; ?>” />
    <?php echo $this->_data['scripts']; ?>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>



    <!-- <meta name=" viewport" content="width=device-width, initial-scale=1.0"> -->
    <meta name="viewport" content="width=device-width, user-scalable=no">
    <script script script script
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBWYVxdF4VwIPfmB65X2kMt342GbUXApwQ&sensor=true">
        </script>
    <script type="text/javascript">
        var map;
        var longitude = 0;
        var latitude = 0;
        var icon = '/skins/administracion/images/ubicacion.png';
        var point = false;
        var zoom = 10;

        function setValuesMap (longitud, latitud, punto, zoomm, icono) {
            longitude = longitud;
            latitude = latitud;
            if (punto) {
                point = punto;
            }
            if (zoomm) {
                zoom = zoomm;
            }
            if (icono) {
                icon = icono
            }
        }

        function initializeMap () {
            var mapOptions = {
                zoom: parseInt(zoom),
                center: new google.maps.LatLng(longitude, longitude),
            };
            // Place a draggable marker on the map
            map = new google.maps.Map(document.getElementById('map'), mapOptions);
            if (point == true) {
                var marker = new google.maps.Marker({
                    position: new google.maps.LatLng(longitude, latitude),
                    map: map,
                    icon: icon
                });
            }
            map.setCenter(new google.maps.LatLng(longitude, latitude));
        }
    </script>
</head>

<body>
    <header>
        <?= $this->_data['header']; ?>
    </header>
    <div class="contenedor-general"><?= $this->_content ?></div>
    <footer>
        <?= $this->_data['footer']; ?>
    </footer>
    <?= $this->_data['adicionales']; ?>
</body>

</html>