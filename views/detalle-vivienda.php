<?php include 'db.php';
$db=connect(); 
$casa=$db->query("select * from casa WHERE id=".$_REQUEST['id']); 
$r=$casa->fetch_object();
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
        <header class="header-empresa">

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
                                    <a href="favoritos.html" class="nav-item nav-link">Favoritos</a>
                                    <a href="#" class="nav-item nav-link">Contáctenos</a>
                                    <div class="row px-5 py-5">
                                        <a href="#" class="nav-item nav-link"><img src="./assets/images/ig-mobile.svg"></a>
                                        <a href="#" class="nav-item nav-link"><img src="./assets/images/fb-mobile.svg"></a>
                                        <a href="#" class="nav-item nav-link"><img src="./assets/images/tw-mobile.svg"></a>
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
            <?php 
            echo '
                <div class="detalle-vivienda">
                    <div class="row rowimg">
                        <div class="col-md-4 col-sm-4"><img src="'.$r->foto1.'" class="img-det-1" alt="... ">
                            <div class="row">
                                <div class="col-md-8 col-sm-4"><img src="'.$r->foto2.'"  class="img-det-2" alt="... "></div>
                            </div>
                        </div>
                        <div class="col-md-8 col-sm-4"><img src="'.$r->foto3.'" class="img-det-3" alt="... "></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center align-self-center fila-img container-fluid">
                        <div class="d-flex fila-botones">
                            <div>
                                <a href="#" class="boton-card d-none d-md-block">
                                    Contactar
                                </a>
                            </div>
                            <div>
                                <a href="#" class="btn-fav-gal d-none d-md-block">
                                    <img src="./assets/images/icon-fav.svg" class="" alt="Fav Icon">
                                </a>
                            </div>
                            <div>
                                <a href="#" class="btn-fav-gal d-none d-md-block">
                                    <img src="./assets/images/icon-share.svg" class="" alt="Fav Icon">
                                </a>
                            </div>
                        </div>
                        <div>
                            <div>
                                <a href="#" class="boton-card bg-light text-dark" data-toggle="modal" data-target="#exampleModal2">
                                    Ver galeria
                                </a>
                            </div>
                        </div>
                    </div>
                </div>';
            ?>

            <!-- Modal -->
            <div class="modal fade" id="exampleModal2" role="dialog" tabindex="-1" aria-labelledby="exampleModalLabel2" aria-hidden="true">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button> -->
                            <div class="d-flex justify-content-between lista-head">
                                <div>
                                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link active d-none d-md-block" id="fotos-tab" data-toggle="tab" href="#fotos" role="tab" aria-controls="fotos" aria-selected="true">Fotos</a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link d-none d-md-block" id="ubicacion-tab" data-toggle="tab" href="#ubicacion" role="tab" aria-controls="ubicacion" aria-selected="false">Ubicación</a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link d-none d-md-block" id="360-tab" data-toggle="tab" href="#360" role="tab" aria-controls="360" aria-selected="false">360</a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="d-flex align-items-baseline text-dark">
                                    <p class="mr-3 mr-md-1 mr-lg-3 d-none d-md-block">
                                        ¿Te gusta lo que ves?
                                    </p>
                                    <a href="#" class="boton-card d-none d-md-block">
                                        Contactar
                                    </a>
                                </div>
                            </div>
                            <div class="d-md-none d-sm-block">
                                <div class="d-flex align-items-baseline text-dark">
                                    <p class="mr-3 mr-md-1">
                                        ¿Te gusta lo que ves?
                                    </p>
                                    <a href="#" class="boton-card">
                                        Contactar
                                    </a>
                                </div>
                            </div>
                            <div class="d-md-none d-sm-block">
                                <ul class="nav nav-tabs justify-content-between mt-3" id="myTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link active" id="fotos-tab" data-toggle="tab" href="#fotos" role="tab" aria-controls="fotos" aria-selected="true">Fotos</a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" id="ubicacion-tab" data-toggle="tab" href="#ubicacion" role="tab" aria-controls="ubicacion" aria-selected="false">Ubicación</a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" id="360-tab" data-toggle="tab" href="#360" role="tab" aria-controls="360" aria-selected="false">360</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="modal-body text-dark">
                            <div class="tab-content" id="myTabContent">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="etiquetas-viv">
                                            <span class="badge badge-pill badge-light">Sala</span>
                                            <span class="badge badge-pill badge-light">Comedor</span>
                                            <span class="badge badge-pill badge-light">Dormitorios</span>
                                            <span class="badge badge-pill badge-light">Baños</span>
                                            <span class="badge badge-pill badge-light">Lavandero</span>
                                        </div>
                                    </div>
                                    <div class="d-flex">
                                        <div class="container-fluid justify-content-end">
                                            <nav class="d-none d-md-block">
                                                <ul class="pagination pagination-md">
                                                    <li class="page-item active" aria-current="page">
                                                        <span class="page-link">
                                                            1
                                                        <span class="sr-only">(current)</span>
                                                        </span>
                                                    </li>
                                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                                    <li class="page-item"><a class="page-link" href="#">4</a></li>
                                                    <li class="page-item"><a class="page-link" href="#">5</a></li>
                                                    <li class="page-item"><a class="page-link" href="#">6</a></li>
                                                    <li class="page-item"><a class="page-link" href="#">7</a></li>
                                                </ul>
                                            </nav>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade show active m-3" id="fotos" role="tabpanel" aria-labelledby="fotos-tab">
                                    <div class="row">
                                        <div class="col-md-8 col-sm-12">
                                            <img src="./assets/images/det-viv-1.png " class="img-modal1" alt="">
                                        </div>
                                        <div class="col-md-4 col-sm-12">
                                            <div class="row">
                                                <div class="col-md-6 col-sm-12">
                                                    <img src="./assets/images/det-viv-2.png " class="img-modal2" alt="">
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <img src="./assets/images/det-viv-3.png " class="img-modal3" alt="">
                                                </div>
                                            </div>
                                            <div class="row col-sm-12 mt-2">
                                                <img src="./assets/images/det-viv-1.png " class="img-modal4" alt="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="ubicacion" role="tabpanel" aria-labelledby="ubicacion-tab">
                                    <img src="./assets/images/mapa-ubic.png" class="w-100 h-100 img-fluid" alt="">
                                </div>
                                <div class="tab-pane fade" id="360" role="tabpanel" aria-labelledby="360-tab">

                                </div>
                            </div>
                            <div class="container-fluid d-flex justify-content-end">
                                <nav class="d-md-none d-sm-block">
                                    <ul class="pagination pagination-md">
                                        <li class="page-item active" aria-current="page">
                                            <span class="page-link">
                                                            1
                                                        <span class="sr-only">(current)</span>
                                            </span>
                                        </li>
                                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                                        <li class="page-item"><a class="page-link" href="#">4</a></li>
                                        <li class="page-item"><a class="page-link" href="#">5</a></li>
                                        <li class="page-item"><a class="page-link" href="#">6</a></li>
                                        <li class="page-item"><a class="page-link" href="#">7</a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer p-0">
                        <!-- <button type="button" class="btn btn-dark" data-dismiss="modal">Cerrar</button> -->
                        <a href="#" type="button" class="btn boton-card m-0" data-dismiss="modal">
                            Cerrar
                        </a>
                    </div>
                </div>

            </div>

        </header>

        <section class="section-vivienda container mt-5 m-auto">

            <div class="row d-md-none d-sm-block">
                <div class="row rowimg">
                    <div class="form-detalle-viv-mob text-dark m-auto">
                        <h5>Alquiler</h5>
                        <div class="row precios-mob d-flex justify-content-between">
                            <div class="col">
                                <h3>S/ 4,140</h3>
                                <p class="mt-0 mb-0">(USD $1500)</p>
                            </div>
                            <div class="col">
                                <p class="mant ml-auto">+S/350 de mantenimiento</p>
                            </div>
                        </div>
                    </div>
                    <div class="btn-anuncia">
                        <h4 class="anuncia">Mensaje al anunciante</h4>
                    </div>

                </div>
                <div class="row rowimg fila-img2">
                    <div class="d-flex justify-content-between align-items-center align-self-center fila-img container-fluid">
                        <div class="d-flex fila-botones">
                            <div>
                                <a href="#" class="btn-fav-gal">
                                    <img src="./assets/images/icon-fav.svg" class="" alt="Fav Icon">
                                </a>
                            </div>
                            <div>
                                <a href="#" class="btn-fav-gal">
                                    <img src="./assets/images/icon-share.svg" class="" alt="Fav Icon">
                                </a>
                            </div>

                        </div>
                        <div>
                            <a href="#" class="boton-card">
                                Contactar
                            </a>
                        </div>
                    </div>
                </div>

                <hr>
            </div>

            <?php
            echo '
                <div class="row">
                    <div class="col-md-8 info-detalle-viv text-dark m-auto mt-md-5 mt-sm-5 mb-md-5">
                        <div class="etiquetas-viv mt-4 mb-4">
                            <span class="badge badge-pill badge-light">Interiores</span>
                            <span class="badge badge-pill badge-light">Diseño</span>
                            <span class="badge badge-pill badge-light">Arquitectura</span>
                        </div>
                        <div>
                            <h2>'.$r->nombre.' '.$r->ciudad.', Lima</h2>
                            <p>Publicado el '.$r->Fecha.'</p>
                        </div>
                        <div>
                            <h4>Detalles de interes</h4>
                            <div>
                                <div class="row">
                                    <div class="col-md-4 col-sm-6">
                                        <div class="d-flex">
                                            <img src="./assets/images/icon-estatus.svg" class="img-det-vivienda" alt="">
                                            <div clasS="ml-4">
                                                <p class="title">
                                                    Estado
                                                </p>
                                                <p class="subtitle">
                                                    '.$r->tipo_operacion.'
                                                </p>
                                            </div>
                                            </di>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-sm-6">
                                        <div class="d-flex">
                                            <img src="./assets/images/icon-tipo.svg" class="img-det-vivienda" alt="">
                                            <div clasS="ml-4">
                                                <p class="title">
                                                    Tipo
                                                </p>
                                                <p class="subtitle">
                                                    '.$r->tipo.'
                                                </p>
                                            </div>
                                            </di>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-sm-6">
                                        <div class="d-flex">
                                            <img src="./assets/images/icon-auto.svg" class="img-det-vivienda" alt="">
                                            <div clasS="ml-4">
                                                <p class="title">
                                                    Estacionamiento
                                                </p>
                                                <p class="subtitle">
                                                    '.$r->estacionamiento.'
                                                </p>
                                            </div>
                                            </di>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 col-sm-6">
                                        <div class="d-flex">
                                            <img src="./assets/images/icon-hab.svg" class="img-det-vivienda" alt="">
                                            <div clasS="ml-4">
                                                <p class="title">
                                                    Dormitorios
                                                </p>
                                                <p class="subtitle">
                                                    '.$r->dormitorios.'
                                                </p>
                                            </div>
                                            </di>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-sm-6">
                                        <div class="d-flex">
                                            <img src="./assets/images/icon-baño.svg" class="img-det-vivienda" alt="">
                                            <div clasS="ml-4">
                                                <p class="title">
                                                    Baños
                                                </p>
                                                <p class="subtitle">
                                                    '.$r->bano.'
                                                </p>
                                            </div>
                                            </di>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-sm-6">
                                        <div class="d-flex">
                                            <img src="./assets/images/icon-auto.svg" class="img-det-vivienda" alt="">
                                            <div clasS="ml-4">
                                                <p class="title">
                                                    Área de la vivenda
                                                </p>
                                                <p class="subtitle">
                                                    '.explode(" ",$r->superficie)[0].'m<sup>2</sup>
                                                </p>
                                            </div>
                                            </di>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4>Descripción de la propiedad</h4>
                            <p clasS="description">
                                '.$r->descripcion.'
                            </p>
                        </div>

                        <div>

                        </div>

                        <div>
                            <div class="accordion" id="accordionExample">
                                <div class="card">
                                    <div class="card-header d-flex" id="headingOne">
                                        <h4 class="d-none d-md-block">Caracteristicas</h4>
                                        <button class="btn btn-link text-dark ml-auto text-left" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                            Ver menos
                                            </button>
                                    </div>

                                    <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <h4 class="d-md-none d-sm-block">Caracteristicas</h4>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p class="features">
                                                        Amueblado/a Terraza Baño de servicio Cuartos de servicio Centros Comerciales Cercanos Cerca a colegios Reposteros en cocinas
                                                    </p>
                                                </div>

                                                <div class="col-md-6">
                                                    <p class="features">
                                                        Piso en el que se encuentra Recepción Cerca a Parque (a menos de 2 cdras) Walk in closet Tipo de Cochera Cocina
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header d-flex" id="headingTwo">

                                        <div class="d-flex justify-content-between">
                                            <div class="d-none d-md-block">
                                                <div class="d-flex">
                                                    <img src="./assets/images/Icon-location.svg" class="mr-3" alt="">
                                                    <h4>Ubicación</h4>

                                                </div>
                                                <p class="ubic">Calle Chariarse-Miraflores, Lima</p>
                                            </div>
                                        </div>

                                        <button class="btn btn-link text-dark ml-auto text-left" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseOne">
                                            Ver menos
                                            </button>

                                    </div>

                                    <div id="collapseTwo" class="collapse show" aria-labelledby="headingTwo" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <div class="d-md-none d-sm-block">
                                                <div class="d-flex">
                                                    <img src="./assets/images/Icon-location.svg" class="mr-3" alt="">
                                                    <h4>Ubicación</h4>

                                                </div>
                                                <p class="ubic">Calle Chariarse-Miraflores, Lima</p>
                                            </div>
                                            <img src="./assets/images/mapa-ubic.png" alt="">
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-header d-flex" id="headingThree">

                                        <h4 class="d-none d-md-block">Servicios</h4>
                                        <button class="btn btn-link text-dark ml-auto text-left" type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true" aria-controls="collapseOne">
                                            Ver menos
                                            </button>

                                    </div>

                                    <div id="collapseThree" class="collapse show" aria-labelledby="headingThree" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <h4 class="d-md-none d-sm-block">Servicios</h4>
                                            <p>Vigilancia privada</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-header d-flex" id="headingFour">

                                        <h4 class="d-none d-md-block">Ambientes</h4>
                                        <button class="btn btn-link text-dark text-left ml-auto" type="button" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseTwo">
                                            Ver menos
                                            </button>

                                    </div>
                                    <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <h4 class="d-md-none d-sm-block">Ambientes</h4>
                                            <p>Dormitorio principal con baño</p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="mt-5">
                            <div class="d-flex">
                                <img src="./assets/images/Icon-error.svg" class="align-self-baseline" alt="">
                                <div>
                                    <h4 class="ml-3">¿Hay algún error en este anuncio?</h4>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center ">
                                <p>Danos más detalle para ayudarte.</p>
                                <div>
                                    <a href="#" class="boton-card bg-light text-dark d-none d-md-block">
                                        Denunciar
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="d-md-none d-sm-block">
                            <a href="#" class="boton-card bg-light text-dark" style="margin-bottom: 50px;">
                            Denunciar
                            </a>
                        </div>

                    </div>

                    <div class="col-md-4 form-detalle-viv text-dark m-auto mt-5 mt-lg-5 mt-md-5 mt-sm-5 mb-md-5">
                        <div class="d-none d-md-block">
                            <h5>Alquiler</h5>
                            <div class="precios">
                                <div>
                                    <h3>S/ 4,140</h3>
                                    <p class="mt-0 mb-0">(USD $1500)</p>
                                </div>
                                <div class="ml-auto">
                                    <p class="mant">+S/350 de mantenimiento</p>
                                </div>
                            </div>
                        </div>
                        <h4>Mensaje al anunciante</h4>
                        <div>
                            <form class="mt-4">
                                <div class="form-group">
                                    <input type="email" class="form-control" placeholder="Email" id="inputPassword4">
                                </div>
                                <div class="form-group">
                                    <input type="text" placeholder="Nombre y Apellido" class="form-control" id="inputEmail4">
                                </div>
                                <div class="form-group">
                                    <input type="tel" class="form-control" id="inputAddress" placeholder="Número de teléfono">
                                </div>
                                <div class="form-group">
                                    <textarea class="form-control" placeholder="Mensaje" id="exampleFormControlTextarea1" rows="3"></textarea>
                                </div>
                                <div class="form-group">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="invalidCheck2" required>
                                        <label class="form-check-label text-term2" for="invalidCheck2">Quiero que me llamen</label>
                                    </div>
                                </div>
                                <div class="d-flex mt-4">
                                    <button type="submit" class="btn btn-block btn-dark">Enviar</button>
                                </div>
                                <div class="mt-3 mb-5">
                                    <small class="text-center text-dark">Al enviar estás aceptando los <b><a href="#" class="text-dark">Términos y Condiciones de Uso</a></b></small>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>';
            ?>
        </section>


        <section class="foot-destacados container-fluid d-none d-lg-block">
            <div class="d-flex justify-content-between align items-center ">
                <h2>Más propiedades como esta</h2>
            </div>

            <div id="carouselExampleSlidesOnly" class="carousel slide d-none d-lg-block" data-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="grid-cards mt-5">
                            <div class="card bg-dark text-white m-auto" style="height: 248px; width: 253px;">
                                <img src="./assets/images/art1.png" class="card-img" style="height: 248px;" alt="...">
                                <div class="card-img-overlay">
                                    <div class="d-flex justify-content-between align-item-center card-imagen-text">
                                        <div class="mr-auto">
                                            <p>Miraflores, Lima</p>
                                            <h4>S/ 4,140</h4>
                                            <h5>(USD $1500)</h5>
                                        </div>
                                        <div class="arrow-fav-next">
                                            <img src="./assets/images/arrow-next.svg" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card bg-dark text-white m-auto" style="height: 248px; width: 253px;">
                                <img src="./assets/images/art2.png" class="card-img" style="height: 248px;" alt="...">
                                <div class="card-img-overlay">
                                    <div class="d-flex justify-content-between align-item-center card-imagen-text">
                                        <div class="mr-auto">
                                            <p>Miraflores, Lima</p>
                                            <h4>S/ 4,140</h4>
                                            <h5>(USD $1500)</h5>
                                        </div>
                                        <div class="arrow-fav-next">
                                            <img src="./assets/images/arrow-next.svg" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card bg-dark text-white m-auto" style="height: 248px; width: 253px;">
                                <img src="./assets/images/art3.png" class="card-img" style="height: 248px;" alt="...">
                                <div class="card-img-overlay">
                                    <div class="d-flex justify-content-between align-item-center card-imagen-text">
                                        <div class="mr-auto">
                                            <p>Miraflores, Lima</p>
                                            <h4>S/ 4,140</h4>
                                            <h5>(USD $1500)</h5>
                                        </div>
                                        <div class="arrow-fav-next">
                                            <img src="./assets/images/arrow-next.svg" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card bg-dark text-white m-auto" style="height: 248px; width: 253px;">
                                <img src="./assets/images/art4.png" class="card-img" style="height: 248px;" alt="...">
                                <div class="card-img-overlay">
                                    <div class="d-flex justify-content-between align-item-center card-imagen-text">
                                        <div class="mr-auto">
                                            <p>Miraflores, Lima</p>
                                            <h4>S/ 4,140</h4>
                                            <h5>(USD $1500)</h5>
                                        </div>
                                        <div class="arrow-fav-next">
                                            <img src="./assets/images/arrow-next.svg" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card bg-dark text-white m-auto" style="height: 248px; width: 253px;">
                                <img src="./assets/images/art5.png" class="card-img" style="height: 248px;" alt="...">
                                <div class="card-img-overlay">
                                    <div class="d-flex justify-content-between align-item-center card-imagen-text">
                                        <div class="mr-auto">
                                            <p>Miraflores, Lima</p>
                                            <h4>S/ 4,140</h4>
                                            <h5>(USD $1500)</h5>
                                        </div>
                                        <div class="arrow-fav-next">
                                            <img src="./assets/images/arrow-next.svg" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card bg-dark text-white m-auto" style="height: 248px; width: 253px;">
                                <img src="./assets/images/art6.png" class="card-img" style="height: 248px;" alt="...">
                                <div class="card-img-overlay">
                                    <div class="d-flex justify-content-between align-item-center card-imagen-text">
                                        <div class="mr-auto">
                                            <p>Miraflores, Lima</p>
                                            <h4>S/ 4,140</h4>
                                            <h5>(USD $1500)</h5>
                                        </div>
                                        <div class="arrow-fav-next">
                                            <img src="./assets/images/arrow-next.svg" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="grid-cards mt-5">
                            <div class="card bg-dark text-white m-auto" style="height: 248px; width: 253px;">
                                <img src="./assets/images/art7.png" class="card-img" style="height: 248px;" alt="...">
                                <div class="card-img-overlay">
                                    <div class="d-flex justify-content-between align-item-center card-imagen-text">
                                        <div class="mr-auto">
                                            <p>Miraflores, Lima</p>
                                            <h4>S/ 4,140</h4>
                                            <h5>(USD $1500)</h5>
                                        </div>
                                        <div class="arrow-fav-next">
                                            <img src="./assets/images/arrow-next.svg" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card bg-dark text-white m-auto" style="height: 248px; width: 253px;">
                                <img src="./assets/images/art8.png" class="card-img" style="height: 248px;" alt="...">
                                <div class="card-img-overlay">
                                    <div class="d-flex justify-content-between align-item-center card-imagen-text">
                                        <div class="mr-auto">
                                            <p>Miraflores, Lima</p>
                                            <h4>S/ 4,140</h4>
                                            <h5>(USD $1500)</h5>
                                        </div>
                                        <div class="arrow-fav-next">
                                            <img src="./assets/images/arrow-next.svg" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card bg-dark text-white m-auto" style="height: 248px; width: 253px;">
                                <img src="./assets/images/art2.png" class="card-img" style="height: 248px;" alt="...">
                                <div class="card-img-overlay">
                                    <div class="d-flex justify-content-between align-item-center card-imagen-text">
                                        <div class="mr-auto">
                                            <p>Miraflores, Lima</p>
                                            <h4>S/ 4,140</h4>
                                            <h5>(USD $1500)</h5>
                                        </div>
                                        <div class="arrow-fav-next">
                                            <img src="./assets/images/arrow-next.svg" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card bg-dark text-white m-auto" style="height: 248px; width: 253px;">
                                <img src="./assets/images/art4.png" class="card-img" style="height: 248px;" alt="...">
                                <div class="card-img-overlay">
                                    <div class="d-flex justify-content-between align-item-center card-imagen-text">
                                        <div class="mr-auto">
                                            <p>Miraflores, Lima</p>
                                            <h4>S/ 4,140</h4>
                                            <h5>(USD $1500)</h5>
                                        </div>
                                        <div class="arrow-fav-next">
                                            <img src="./assets/images/arrow-next.svg" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card bg-dark text-white m-auto" style="height: 248px; width: 253px;">
                                <img src="./assets/images/art6.png" class="card-img" style="height: 248px;" alt="...">
                                <div class="card-img-overlay">
                                    <div class="d-flex justify-content-between align-item-center card-imagen-text">
                                        <div class="mr-auto">
                                            <p>Miraflores, Lima</p>
                                            <h4>S/ 4,140</h4>
                                            <h5>(USD $1500)</h5>
                                        </div>
                                        <div class="arrow-fav-next">
                                            <img src="./assets/images/arrow-next.svg" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card bg-dark text-white m-auto" style="height: 248px; width: 253px;">
                                <img src="./assets/images/art2.png" class="card-img" style="height: 248px;" alt="...">
                                <div class="card-img-overlay">
                                    <div class="d-flex justify-content-between align-item-center card-imagen-text">
                                        <div class="mr-auto">
                                            <p>Miraflores, Lima</p>
                                            <h4>S/ 4,140</h4>
                                            <h5>(USD $1500)</h5>
                                        </div>
                                        <div class="arrow-fav-next">
                                            <img src="./assets/images/arrow-next.svg" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a> -->

        </section>

        <!-- Footer -->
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
                            <a href="#" class="nav-item nav-link"><img src="./assets/images/fb-mobile.svg"></a>
                            <a href="#" class="nav-item nav-link"><img src="./assets/images/ig-mobile.svg"></a>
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
    <script src="./assets/js/jquery-3.5.1.min.js "></script>
    <script src="./assets/js/bootstrap.min.js "></script>
    <script src="./assets/js/bootstrap-select.min.js "></script>
    <script src="./assets/fontawesome/all.min.js "></script>
    <script src="./assets/js/functions.js "></script>

</body>

</html>