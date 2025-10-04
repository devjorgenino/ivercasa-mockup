<?php include 'db.php';
$db=connect(); 
$casa=$db->query("select tipo from casa group  by tipo"); 
//print_r($rol);die('verificar conexion');
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IverCasa</title>
    <!-- Importación de archivos CSS -->
    <!-- Normalize CSS -->
    <link rel="stylesheet" href="./assets/css/normalize.css">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="./assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="./assets/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="./assets/css/bootstrap-grid.min.css">
    <!-- Font Awesome -->
    <link href="./assets/fontawesome/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="./assets/css/styles.css">
</head>

<body>

    <div class="page-wrap">

        <!-- Header -->
        <header class="header-home">

            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg flex-nowrap">
                <button class="navbar-toggler" type="button" data-toggle="modal" data-target="#sidebarModal"> 
                    <i class="fas fa-bars menu-bar navbar-toggler-icon"></i>
                </button>
                <div class="contenedor d-flex justify-content-between">
                    <a class="navbar-brand" href="home.php">
                        <img src="./assets/images/Logo.svg" class="img-logo img-fluid" alt="Company Logo">
                    </a>
                    <ul class="navbar-nav mr-auto flex-row listaDer">
                        <li class="nav-item px-2">
                            <a class="nav-link" href="empresa.html">Empresa</a>
                        </li>
                        <li class="nav-item px-2">
                            <a class="nav-link" href="blog.html">Blog</a>
                        </li>
                        <li class="nav-item px-2">
                            <a class="nav-link" href="favoritos.html">Favoritos</a>
                        </li>
                        <li class="nav-item px-2">
                            <a class="nav-link" href="#">Contáctenos</a>
                        </li>
                    </ul>
                    <ul class="navbar-nav info-phone ml-auto margen-phone">
                        <li class="nav-item">
                            <a class="nav-link ṕhone telephone" href="#"><i class="fas fa-phone-alt icono-phone "></i>958 535 455</a>
                        </li>
                        <!-- <li class="nav-item">
                            <a class="btn btn-light my-2 mx-3 my-sm-0 btn-language" type="button">
                                <img src="./assets/images/espanol.png" class="nav-brand-right" alt="Ivercasa Language">
                            </a>
                        </li> -->
                    </ul>
                </div>
            </nav>

            <!-- Sidebar -->
            <div class="container-fluid">
                <div class="modal left fade menu" id="sidebarModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog position-fixed m-auto" role="document">
                        <div class="modal-content h-100">
                            <div class="modal-body p-3">
                                <div class="modal-footer">
                                    <a type="a" class="btn btn-light btn-close" data-dismiss="modal"> <i class="fas fa-times"></i></a>
                                </div>
                                <div class="nav flex-column sidebar">
                                    <a href="home.php" class="nav-item nav-link">
                                        <img src="./assets/images/Logo-mobile.svg" class="d-flex justify-content-center m-auto py-5" alt="Company Logo">
                                    </a>
                                    <a href="empresa.html" class="nav-item nav-link">Empresa</a>
                                    <a href="blog.html" class="nav-item nav-link">Blog</a>
                                    <a href="empresa.html" class="nav-item nav-link">Favoritos</a>
                                    <a href="#" class="nav-item nav-link">Contáctenos</a>
                                    <div class="row px-4 py-4">
                                        <a href="#" class="nav-item nav-link"><img src="./assets/images/fb-mobile.svg"></a>
                                        <a href="#" class="nav-item nav-link"><img src="./assets/images/ig-mobile.svg"></a>
                                        <!-- <a href="#" class="nav-item nav-link"><img src="./assets/images/tw-mobile.svg"></a> -->
                                    </div>
                                    <div class="row justify-content-center py-3">
                                        <p class="terminos">Términos y Condiciones de Uso</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Header -->
            <div class="search container-fluid">
                <div class="card-search">
                    <div class="card-head">
                        <h2>Encontramos <b>la casa</b> de tus sueños</h2>
                    </div>
                    <div class="card-bod">
                        <div class="card-but">
                            <button class="btn btn-light btn-alquiler" type="button" id="venta" onclick="tipo(1)">En venta</button>
                            <button class="btn btn-light btn-alquiler" type="button" id="alquiler" onclick="tipo(2)">Alquiler</button>
                        </div>
                        <div class=" ">
                            <div class="d-flex justify-content-center m-auto" >
                                <div class="form-row w-100">
                                    <div class="col-md-4 mb-3">
                                        <select class="form-control" id="tipo">
                                        <option value="0">Seleccione</option>
                                        <?php   
                                                while($r=$casa->fetch_object()){
											        echo	'<option value="'.$r->tipo.'">'.ucfirst($r->tipo).'</option>';
                                                }
                                        ?>
                                    </select>
                                    <input type="hidden" id="av" value="0">
                                    </div>
                                    <div class="col-md-4 input-group mb-3">
                                        <input type="text" class="form-control" placeholder="Búsqueda por palabras clave" aria-describedby="basic-addon2" id="buscar">
                                        <div class="input-group-append">
                                            <span class="input-group-text icon-search" id="basic-addon2"><i class="fas fa-search"></i></span>
                                        </div>
                                    </div>
                                    <div class=" col-md-4 mb-3">
                                        <div class="input-group">
                                            <button class="btn btn-block btn-busq bg-btn" onclick="buscarCasa()">
                                            ¡Busquemos!
                                        </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

             <!-- Button Content Header -->
             <div class="help">
                <a href="#" type="button" class="boton-help">
                    ¿Podemos Ayudarte?
                    <img src="./assets/images/icon-help.svg" alt="Icon Help">
                </a>
            </div>

        </header>

        <!-- Destacados -->
        <section class="destacados">
            <img src="./assets/images/bg-destacados.svg" class="position-absolute img-fluid" alt="">
            <h2>Propiedades <b> Destacadas</b></h2>
            <a href="destacados.html" class="boton">
                Ver más
            </a>
            <button class="d-flex ml-auto btn btn-light rounded-circle btn-flecha"><i class="fa fa-angle-up icon-flecha"></i></button>

            <!-- Cards Info -->
            <div class="container card-info">
                <div class="card my-4">
                    <img src="./assets/images/destacados1.png" class="card-img-top img-fluid" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">S/ 4,140
                            <p>(USD $1500)</p>
                        </h5>
                        <p class="card-text">Miraflores, Lima</p>
                        <p class="card-text-two">Calle Chariarse</p>
                        <p class="card-text-tree">Descripción: Alquilo lindo apartamento simplemente el texto de relleno.</p>
                        <div class="row-info">
                            <div class="det-info">
                                <small class="text-muted"><i class="fas fa-bed ml-1 mr-1"></i>3 dormitorios</small>
                            </div>
                            <div class="det-info">
                                <small class="text-muted"><i class="fas fa-restroom ml-1 mr-1"></i>2 baños</small>
                            </div>
                            <div class="det-info">
                                <small class="text-muted"><i class="fas fa-car-alt ml-1 mr-1"></i>1 estacionar</small>
                            </div>
                            <div class="det-info">
                                <small class="text-muted"><i class="fas fa-ruler-horizontal ml-1 mr-1"></i>102m<sup>2</sup></small>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="buttons-card">
                            <div>
                                <a href="#" class="btn-fav">
                                    <img src="./assets/images/icon-fav.svg" alt="Fav Icon">
                                </a>
                            </div>
                            <div>
                                <a href="#" class="boton-card">
                                Contactar
                            </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card my-4">
                    <img src="./assets/images/destacados2.png" class="card-img-top img-fluid" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">S/ 4,140
                            <p>(USD $1500)</p>
                        </h5>
                        <p class="card-text">Miraflores, Lima</p>
                        <p class="card-text-two">Calle Chariarse</p>
                        <p class="card-text-tree">Descripción: Alquilo lindo apartamento simplemente el texto de relleno.</p>
                        <div class="row-info">
                            <div class="det-info">
                                <small class="text-muted"><i class="fas fa-bed ml-1 mr-1"></i>3 dormitorios</small>
                            </div>
                            <div class="det-info">
                                <small class="text-muted"><i class="fas fa-restroom ml-1 mr-1"></i>2 baños</small>
                            </div>
                            <div class="det-info">
                                <small class="text-muted"><i class="fas fa-car-alt ml-1 mr-1"></i>1 estacionar</small>
                            </div>
                            <div class="det-info">
                                <small class="text-muted"><i class="fas fa-ruler-horizontal ml-1 mr-1"></i>102m<sup>2</sup></small>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="buttons-card">
                            <div>
                                <a href="#" class="btn-fav">
                                    <img src="./assets/images/icon-fav.svg" alt="Fav Icon">
                                </a>
                            </div>
                            <div>
                                <a href="#" class="boton-card">
                            Contactar
                        </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card my-4">
                    <img src="./assets/images/destacados3.png" class="card-img-top img-fluid" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">S/ 4,140
                            <p>(USD $1500)</p>
                        </h5>
                        <p class="card-text">Miraflores, Lima</p>
                        <p class="card-text-two">Calle Chariarse</p>
                        <p class="card-text-tree">Descripción: Alquilo lindo apartamento simplemente el texto de relleno.</p>
                        <div class="row-info">
                            <div class="det-info">
                                <small class="text-muted"><i class="fas fa-bed ml-1 mr-1"></i>3 dormitorios</small>
                            </div>
                            <div class="det-info">
                                <small class="text-muted"><i class="fas fa-restroom ml-1 mr-1"></i>2 baños</small>
                            </div>
                            <div class="det-info">
                                <small class="text-muted"><i class="fas fa-car-alt ml-1 mr-1"></i>1 estacionar</small>
                            </div>
                            <div class="det-info">
                                <small class="text-muted"><i class="fas fa-ruler-horizontal ml-1 mr-1"></i>102m<sup>2</sup></small>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="buttons-card">
                            <div>
                                <a href="#" class="btn-fav">
                                    <img src="./assets/images/icon-fav.svg" alt="Fav Icon">
                                </a>
                            </div>
                            <div>
                                <a href="#" class="boton-card">
                            Contactar
                        </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Valorar Propiedad -->
        <section class="valoremos">
            <img src="./assets/images/bg-destacados.svg" class="position-absolute img-fluid" alt="">
            <div class="val-propiedad container">
                <div>
                    <h2>Valoramos su <b> Propiedad</b></h2>
                    <p>¿Quieres conocer el precio de mercado actual de su propiedad?</p>
                </div>
                <div class="card-prop">
                    <div>
                        <form>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <input type="text" class="form-control" placeholder="Ciudad">
                                </div>
                                <div class="form-group col-md-6">
                                    <input type="type" class="form-control" placeholder="Número de calle">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-4 col-8">
                                    <select class="form-control">
                                <option selected>Departamento</option>
                                <option>Seleccione</option>
                            </select>
                                </div>
                                <div class="form-group col-md-2 col-4">
                                    <input type="text" class="form-control" placeholder="0">
                                </div>
                                <div class="form-group col-md-3 col-6">
                                    <input type="text" class="form-control" placeholder="Dormitorios">
                                </div>
                                <div class="form-group col-md-3 col-6">
                                    <input type="text" class="form-control" placeholder="Ascensor">
                                </div>
                            </div>
                            <button class="btn bg-btn btn-block btn-dark bg-btn btn-form-val m-auto">
                        Valor
                    </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- Recibe Noticias -->
        <section class="rec-noticias">
            <div class="noticias container-fluid">
                <div>
                    <h2>Reciba nuestras noticias de propiedades</h2>
                </div>
                <div class="card-noticias">
                    <form class="form-inline justify-content-center">
                        <div class="form-group mb-2">
                            <input type="email" class="form-control" id="staticEmail2" placeholder="Email">
                        </div>
                        <button type="submit" class="btn btn-dark bg-btn btn-enviar mb-2">Enviar</button>
                    </form>
                    <div class="mt-5 mb-5">
                        <div class="d-none d-md-block">
                            <div class="form-check form-check-inline m-auto">
                                <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                <label class="form-check-label mr-4 text-left" for="inlineCheckbox1">Aceptar la política de privacidad</label>
                            </div>
                            <div class="form-check form-check-inline mr-auto">
                                <input class="form-check-input" type="checkbox" id="inlineCheckbox2" value="option2">
                                <label class="form-check-label text-left" for="inlineCheckbox2">Aceptar recibir publicidad</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contacto -->
        <section class="contacto">
            <img src="./assets/images/bg-destacados.svg" class="position-absolute img-fluid" alt="">
            <div class="container">
                <div class="card-contacto">
                    <div class="form-contact justify-content-center">
                        <h2>¿Necesitas más infomación?</h2>
                        <div>
                            <form>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <input type="text" placeholder="Nombre" class="form-control" id="inputEmail4">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <input type="email" class="form-control" placeholder="Email" id="inputPassword4">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <input type="tel" class="form-control" id="inputAddress" placeholder="Teléfono">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <textarea class="form-control" placeholder="Mensaje" id="exampleFormControlTextarea1" rows="3"></textarea>
                                </div>
                                <div class="form-group">
                                    <div class="form-check mt-4">
                                        <input class="form-check-input inputcheck" type="checkbox" value="" id="invalidCheck2" required>
                                        <label class="form-check-label text-term" for="invalidCheck2">
                                    Al presionar el "ENVIAR" confirmas que leido, entendido y aceptado las condiciones de nuestra Política de Privacidad mostradas en este <a href="#">LINK</a> 
                                </label>
                                    </div>
                                </div>
                                <div class="d-flex mt-4">
                                    <button type="submit" class="btn btn-dark">Enviar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="info-contact bg-btn">
                        <div>
                            <h2><b>Ivercasa</b> Inmobiliaria</h2>
                            <p class="mt-4">ic@ivercasa.com</p>
                            <p><a href="#">http://www.ivercasa.com</a></p>
                        </div>
                        <div>
                            <p class="mt-4">958 535 455 - </p>
                            <p>Acera del Darro 10, 2<sup>a</sup> planta Granada 18005 <br> (Granada)</p>
                        </div>
                        <div class="text-left">
                            <button class="btn btn-outline-light btn-maps" href="#"><img src="./assets/images/google.svg" class="img-google" alt="Google">Ver en Google maps</button>
                        </div>
                        <div>
                            <a href="#">
                                <img src="./assets/images/Logo.svg" class="logof d-flex justify-content-center mt-3 mb-3 img-fluid" alt="Company Logo">
                            </a>
                        </div>
                        <div class="row d-flex mr-auto mt-3 redess">
                            <a href="#" class="nav-item nav-link"><img src="./assets/images/ig-mobile.svg"></a>
                            <a href="#" class="nav-item nav-link"><img src="./assets/images/fb-mobile.svg"></a>
                            <!-- <a href="#" class="nav-item nav-link"><img src="./assets/images/tw-mobile.svg"></a> -->
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>

    <!-- Footer -->
    <footer class="container-fluid footer-home pt-5">
        <div class="d-flex">
            <div class="mr-4">
                <p>Términos y condiciones</p>
            </div>
            <div class="">
                <p>Politica de privacidad</p>
            </div>
        </div>
        <p>&copy; 2020 Ivercasa</p>
        <p> todos los derechos reservados</p>
    </footer>

    <!-- Importación de archivos Javascript -->
    <script src="./assets/js/jquery-3.5.1.min.js"></script>
    <script src="./assets/js/bootstrap.min.js"></script>
    <script src="./assets/js/bootstrap-select.min.js"></script>
    <script src="./assets/fontawesome/all.min.js"></script>
    <script src="./assets/js/functions.js"></script>

</body>

</html>