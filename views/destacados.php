<?php include 'db.php';
$db=connect(); 
$w='where 1=1 ';
if($_REQUEST['av']!='0'){
    if($_REQUEST['av']==1){
        $w.="and  tipo_operacion = 'Vender' ";
    }
    if($_REQUEST['av']==2){
        $w.="and  tipo_operacion = 'Alquilar' ";
    }
}
if($_REQUEST['tipo']!='0'){
    $w.="and tipo= '".$_REQUEST['tipo']."' ";
}
if($_REQUEST['text']!=''){
    $w.=" and (Fecha LIKE '%".$_REQUEST['text']."%') or  (tipo LIKE '%".$_REQUEST['text']."%') or  (ciudad LIKE '%".$_REQUEST['text']."%') or  (dormitorios LIKE '%".$_REQUEST['text']."%') or  (precio LIKE '%".$_REQUEST['text']."%') or  (tipo_operacion LIKE '%".$_REQUEST['text']."%') or  (superficie LIKE '%".$_REQUEST['text']."%') or  (estacionamiento LIKE '%".$_REQUEST['text']."%') or  (ambiente LIKE '%".$_REQUEST['text']."%') or  (nombre LIKE '%".$_REQUEST['text']."%') or  (descripcion LIKE '%".$_REQUEST['text']."%')  or  (telefono LIKE '%".$_REQUEST['text']."%') ";
}
$casa=$db->query("select * from casa ".$w);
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
                                    <a href="empresa.html" class="nav-item nav-link">Favoritos</a>
                                    <a href="#" class="nav-item nav-link">Contáctenos</a>
                                    <div class="row px-4 py-4">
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

            <div class="head-destacados d-none d-lg-block container-fluid">
                <div class="d-flex justify-content-between align items-center">
                    <h2 class="">Propiedades <b>Destacadas</b></h2>
                    <div class="">
                        <a href="# " class="boton">
                            Ver más
                        </a>
                    </div>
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

                <!--  <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </a> -->

            </div>

        </header>
        <hr class="d-none d-lg-block">

        <section class="busqueda-dest">
            <div class="row container-fluid">

                <!-- Filtros en mobile -->
                <div class="d-lg-none d-md-block m-auto mb-md-3 w-100">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control busq" placeholder="Departamento o distrito" aria-describedby="basic-addon2">
                        <div class="input-group-append busqa">
                            <span class="input-group-text icon-search" id="basic-addon2"><i class="fas fa-search"></i></span>
                        </div>
                    </div>

                    <hr class="row d-block d-lg-none">

                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <div class="input-group">
                                    <button class="btn btn-block btn-busq bg-light" data-toggle="modal" data-target="#exampleModal">
                                        Filtros
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <div class="input-group">
                                    <button class="btn btn-block btn-busq bg-btn btn-card-busq1">
                                        <img src="./assets/images/icon-mapa.svg" alt="Icon mapa">
                                        Ver mapa
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-4 d-none d-lg-block">
                    <div class="card-busq-1">
                        <div class="card-but-busq">
                            <button class="btn btn-dark btn-venta-busq" type="button">En venta</button>
                            <button class="btn btn-light btn-alquiler-busq" type="button">Alquiler</button>
                        </div>
                        <label class="text-dark tit-card-busq1">Búsqueda Avanzada</label>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" placeholder="Departamento o distrito" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <span class="input-group-text icon-search" id="basic-addon2"><i class="fas fa-search"></i></span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="input-group">
                                <button class="btn btn-block btn-busq bg-btn btn-card-busq1">
                                <img src="./assets/images/icon-mapa.svg" alt="Icon mapa">
                                Ver mapa
                            </button>
                            </div>
                        </div>
                        <label class="text-dark">Tipo de propiedad</label>
                        <div class="mb-3">
                            <select class="form-control">
                                <option selected>Todos</option>
                                <option>Seleccione</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <select class="form-control">
                                <option selected>Ciudad</option>
                                <option>Seleccione</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <select class="form-control">
                                <option selected>Área</option>
                                <option>Seleccione</option>
                            </select>
                        </div>
                        <label class="text-dark">Dormitorios</label>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <select class="form-control selectmed">
                                    <option selected>Minimos</option>
                                    <option>Seleccione</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <select class="form-control selectmed" selectmed>
                                <option selected>Máximos</option>
                                <option>Seleccione</option>
                            </select>
                            </div>
                        </div>
                        <label class="text-dark">Precios</label>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <select class="form-control selectmed">
                                    <option selected>Desde</option>
                                    <option>Seleccione</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <select class="form-control selectmed">
                                    <option selected>Hasta</option>
                                    <option>Seleccione</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-check form-check-inline mb-3">
                            <input class="form-check-input" type="checkbox" id="inlineCheckbox2" value="option2">
                            <label class="form-check-label text-left text-dark text-check" for="inlineCheckbox2">Incluir mantenimiento en el precio final</label>
                        </div>
                    </div>
                    <div class="card-busq-2">
                        <label class="text-dark">Otras operaciones</label>
                        <div>
                            <div class="form-check form-check-inline mb-3">
                                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1">
                                <label class="form-check-label text-dark" for="inlineRadio1">Temporal</label>
                            </div>
                            <div class="form-check form-check-inline mb-3">
                                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2">
                                <label class="form-check-label text-dark" for="inlineRadio2">Traspaso</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <select class="form-control">
                                    <option selected><small>m<sup>2</sup></small></option>
                                    <option>Seleccione</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <input type="text" class="form-control" placeholder="Desde" aria-describedby="basic-addon2">
                            </div>
                            <div class="col-md-4 mb-3">
                                <input type="text" class="form-control" placeholder="Hasta" aria-describedby="basic-addon2">
                            </div>
                        </div>
                        <div>
                            <div class="form-check form-check-inline mb-3">
                                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1">
                                <label class="form-check-label text-dark" for="inlineRadio1">Techada</label>
                            </div>
                            <div class="form-check form-check-inline mb-3">
                                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2">
                                <label class="form-check-label text-dark" for="inlineRadio2">Total</label>
                            </div>
                        </div>
                        <label class="text-dark">Baños</label>
                        <div class="row mb-3">
                            <div class="cant-baños">
                                <div class="col">
                                    <ion-label class="text-dark">+1</ion-label>
                                </div>
                                <div class="col">
                                    <ion-label class="text-dark">+2</ion-label>
                                </div>
                                <div class="col">
                                    <ion-label class="text-dark">+3</ion-label>
                                </div>
                                <div class="col">
                                    <ion-label class="text-dark">+4</ion-label>
                                </div>
                                <div class="col">
                                    <ion-label class="text-dark">+6</ion-label>
                                </div>
                                <div class="col">
                                    <ion-label class="text-dark">+7</ion-label>
                                </div>
                                <div class="col">
                                    <ion-label class="text-dark">+8</ion-label>
                                </div>
                            </div>
                        </div>
                        <label class="text-dark">Estacionamientos</label>
                        <div class="row mb-3">
                            <div class="cant-estac">
                                <div class="col">
                                    <ion-label class="text-dark">Sin</ion-label>
                                </div>
                                <div class="col">
                                    <ion-label class="text-dark">+1</ion-label>
                                </div>
                                <div class="col">
                                    <ion-label class="text-dark">+2</ion-label>
                                </div>
                                <div class="col">
                                    <ion-label class="text-dark">+3</ion-label>
                                </div>
                                <div class="col">
                                    <ion-label class="text-dark">+4</ion-label>
                                </div>
                                <div class="col">
                                    <ion-label class="text-dark">+6</ion-label>
                                </div>
                                <div class="col">
                                    <ion-label class="text-dark">+7</ion-label>
                                </div>
                            </div>
                        </div>
                        <label class="text-dark">Multimedia</label>
                        <div>
                            <div class="form-check form-check-inline mb-3">
                                <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                <label class="form-check-label text-dark" for="inlineCheckbox1">Recorrido 360</label>
                            </div>
                            <div class="form-check form-check-inline mb-3">
                                <input class="form-check-input" type="checkbox" id="inlineCheckbox2" value="option2">
                                <label class="form-check-label text-dark" for="inlineCheckbox2">Videos</label>
                            </div>
                            <div class="form-check form-check-inline mb-3">
                                <input class="form-check-input" type="checkbox" id="inlineCheckbox3" value="option3">
                                <label class="form-check-label text-dark" for="inlineCheckbox3">Fotos</label>
                            </div>
                            <div class="form-check form-check-inline mb-3">
                                <input class="form-check-input" type="checkbox" id="inlineCheckbox4" value="option4">
                                <label class="form-check-label text-dark" for="inlineCheckbox4">Planos</label>
                            </div>
                        </div>
                        <label class="text-dark">Anitguedad</label>
                        <div>
                            <div class="form-check form-check-inline mb-3">
                                <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                <label class="form-check-label text-dark" for="inlineCheckbox1">En construcción</label>
                            </div>
                            <div class="form-check form-check-inline mb-3">
                                <input class="form-check-input" type="checkbox" id="inlineCheckbox2" value="option2">
                                <label class="form-check-label text-dark" for="inlineCheckbox2">A estrenar</label>
                            </div>
                            <div class="form-check form-check-inline mb-3">
                                <input class="form-check-input" type="checkbox" id="inlineCheckbox3" value="option3">
                                <label class="form-check-label text-dark" for="inlineCheckbox3">Hasta 5 años</label>
                            </div>
                            <div class="form-check form-check-inline mb-3">
                                <input class="form-check-input" type="checkbox" id="inlineCheckbox4" value="option4">
                                <label class="form-check-label text-dark" for="inlineCheckbox4">Entre 5 y 10 años</label>
                            </div>
                            <div class="form-check form-check-inline mb-3">
                                <input class="form-check-input" type="checkbox" id="inlineCheckbox5" value="option5">
                                <label class="form-check-label text-dark" for="inlineCheckbox5">Entre 10 y 20 años</label>
                            </div>
                            <div class="form-check form-check-inline mb-3">
                                <input class="form-check-input" type="checkbox" id="inlineCheckbox6" value="option6">
                                <label class="form-check-label text-dark" for="inlineCheckbox6">Entre 20 y 50 años</label>
                            </div>
                        </div>
                        <label class="text-dark">Generales</label>
                        <div class="mb-3">
                            <select class="form-control">
                                <option selected>Selecciona los generales</option>
                                <option>Seleccione</option>
                            </select>
                        </div>
                        <label class="text-dark">Ambientes</label>
                        <div class="mb-3">
                            <select class="form-control">
                                <option selected>Selecciona ambientes</option>
                                <option>Seleccione</option>
                            </select>
                        </div>
                        <label class="text-dark">Fecha de publicación</label>
                        <div class="mb-3">
                            <input type="date" class="form-control" placeholder="Seleccione fecha" aria-describedby="basic-addon2">
                        </div>
                        <label class="text-dark">Servicios</label>
                        <div class="mb-3">
                            <select class="form-control">
                                <option selected>Selecciona servicios</option>
                                <option>Seleccione</option>
                            </select>
                        </div>
                        <label class="text-dark">Exteriores</label>
                        <div class="mb-3">
                            <select class="form-control">
                                <option selected>Selecciona Exteriores</option>
                                <option>Seleccione</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8 col-md-12 col-sm-12 mt-4">

                    <div class="content-busq">
                        <div class="d-none d-md-block">
                            <div class="d-flex justify-content-between align-items-center mb-5">
                                <h3>Propiedades</h3>
                                <div class="filtros-but">
                                    <p>Page 1/1 - Total <?php echo $casa->num_rows; ?> Propiedades</p>
                                    <button class="bg-dark">
                                    <img src="./assets/images/list-hor.svg" alt="List Horizontal">
                                </button>
                                    <button class="bg-light">
                                    <img src="./assets/images/list-vert.svg" alt="List Vertical">
                                </button>
                                    <select class="form-control">
                                <option selected>Organizar</option>
                                <option>Seleccione</option>
                            </select>
                                </div>
                            </div>
                        </div>

                        <!-- Botones en mobile -->
                        <div class="d-md-none d-sm-block">
                            <div class="d-flex justify-content-between align-items-center">
                                <h3>Propiedades</h3>
                                <div class="filtros-but">
                                    <p>Page 1/1 - Total  <?php echo $casa->num_rows; ?> Propiedades</p>
                                </div>
                            </div>
                            <div class="row mb-4 filtros-but">
                                <select class="form-control ml-auto">
                                <option selected>Organizar</option>
                                <option>Seleccione</option>
                            </select>
                            </div>
                        </div>
                    </div>

                    <!-- Búsqueda Horizontal -->
                    <?php while($r=$casa->fetch_object()){ 
                        echo '
                            <div class="card card-fav mb-3">
                            <div class="row no-gutters">
                                <div class="col-md-4">
                                    <img src="'.$r->foto1.'" class="card-img imgart-card img-fluid" alt="./assets/images/art7.png">
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <div class="">
                                            <div class="d-flex">
                                                <h4><b>S/ '.number_format($r->precio, 2,',','.').'</b> ($/ 1500)</h4>
                                                <p class="card-text text-head"> + S/400 de mantenimiento</p>
                                                <div>
                                                    <img src="./assets/images/icon-fav.svg" class="img-favorito d-none d-md-block" alt="Favorite Articulo">
                                                </div>
                                            </div>
                                        </div>
                                        <h5 class="card-subtitle">'.$r->tipo.'</h5>
                                        <p class="card-text dir">'.$r->ciudad.'</p>
                                        <p class="card-text text-muted desc d-none d-md-block">'.$r->nombre.'</p>
                                        <div class="row-info ">
                                            <div class="det-info d-lg-none d-md-block  ">
                                                <small class="text-muted "><i class="fas fa-bed ml-1 mr-1 "></i>'.$r->dormitorios.' dormitorios</small>
                                            </div>
                                            <div class="det-info d-lg-none d-md-block ">
                                                <small class="text-muted "><i class="fas fa-restroom ml-1 mr-1 "></i>'.$r->bano.' baños</small>
                                            </div>
                                            <div class="det-info d-lg-none d-md-block ">
                                                <small class="text-muted "><i class="fas fa-car-alt ml-1 mr-1 "></i>'.$r->estacionamiento.' estacionar</small>
                                            </div>
                                            <div class="det-info d-lg-none d-md-block ">
                                                <small class="text-muted "><i class="fas fa-ruler-horizontal ml-1 mr-1 "></i>'.explode(" ",$r->superficie)[0].' m<sup>2</sup></small>
                                            </div>
                                            <!--  <div class="d-lg-none d-md-block ">
                                        <a href="# " class="boton-card ">
                                            Contactar
                                        </a>
                                    </div> -->
                                        </div>
                                    </div>
                                    <div class="card-footer pl-5 pr-5 ">
                                        <div class="d-flex justify-content-between align-items-center ">
                                            <div class="row-info">
                                                <div class="det-info d-none  d-lg-block">
                                                    <small class="text-muted "><i class="fas fa-bed ml-1 mr-1 "></i>'.$r->dormitorios.' dormitorios</small>
                                                </div>
                                                <div class="det-info d-none  d-lg-block  ">
                                                    <small class="text-muted "><i class="fas fa-restroom ml-1 mr-1 "></i>'.$r->bano.' baños</small>
                                                </div>
                                                <div class="det-info d-none  d-lg-block  ">
                                                    <small class="text-muted "><i class="fas fa-car-alt ml-1 mr-1 "></i> '.$r->estacionamiento.' estacionar</small>
                                                </div>
                                                <div class="det-info d-none  d-lg-block  ">
                                                    <small class="text-muted "><i class="fas fa-ruler-horizontal ml-1 mr-1 "></i> '.explode(" ",$r->superficie)[0].'m<sup>2</sup></small>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="d-flex justify-content-between pdl-5">
                                                    <a href="# " class="btn-fav d-lg-none d-md-block mr-3">
                                                        <img src="./assets/images/icon-fav.svg " class=" " alt="Fav Icon ">
                                                    </a>
                                                    <div>
                                                        <div>
                                                            <a href="detalle-vivienda.php?id='.$r->id.'" class="boton-card ">
                                                    Contactar
                                                </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>';
                    }

                    ?>

                    <!-- Búsqueda Vertical -->

                    <div class="container card-info d-none">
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
                                        <a href="#" class="btn-fav-gal">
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
                                        <a href="#" class="btn-fav-gal">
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
                                        <a href="#" class="btn-fav-gal">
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

                    <div class="container card-info d-none">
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
                                        <a href="#" class="btn-fav-gal">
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
                                        <a href="#" class="btn-fav-gal">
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
                                        <a href="#" class="btn-fav-gal">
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

                    <div class="container card-info d-none">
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
                                        <a href="#" class="btn-fav-gal">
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
                                        <a href="#" class="btn-fav-gal">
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
                                        <a href="#" class="btn-fav-gal">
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


                    <div class="container-fluid row mt-5 mt-sm-5 justify-content-end">
                        <nav>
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
                                <li class="page-item"><a class="page-link" href="#">8</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </section>

        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                        <div class="card-busq-1">
                            <div class="card-but-busq">
                                <button class="btn btn-dark btn-venta-busq" type="button">En venta</button>
                                <button class="btn btn-light btn-alquiler-busq" type="button">Alquiler</button>
                            </div>
                            <label class="text-dark tit-card-busq1">Búsqueda Avanzada</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" placeholder="Búsqueda por palabras clave" aria-describedby="basic-addon2">
                                <div class="input-group-append">
                                    <span class="input-group-text icon-search" id="basic-addon2"><i class="fas fa-search"></i></span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="input-group">
                                    <button class="btn btn-block btn-busq bg-btn btn-card-busq1">
                                <img src="./assets/images/icon-mapa.svg" alt="Icon mapa">
                                Ver mapa
                            </button>
                                </div>
                            </div>
                            <label class="text-dark">Tipo de propiedad</label>
                            <div class="mb-3">
                                <select class="form-control">
                                <option selected>Todos</option>
                                <option>Seleccione</option>
                            </select>
                            </div>
                            <div class="mb-3">
                                <select class="form-control">
                                <option selected>Ciudad</option>
                                <option>Seleccione</option>
                            </select>
                            </div>
                            <div class="mb-3">
                                <select class="form-control">
                                <option selected>Área</option>
                                <option>Seleccione</option>
                            </select>
                            </div>
                            <label class="text-dark">Dormitorios</label>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <select class="form-control selectmed">
                                    <option selected>Minimos</option>
                                    <option>Seleccione</option>
                                </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <select class="form-control selectmed" selectmed>
                                <option selected>Máximos</option>
                                <option>Seleccione</option>
                            </select>
                                </div>
                            </div>
                            <label class="text-dark">Precios</label>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <select class="form-control selectmed">
                                    <option selected>Desde</option>
                                    <option>Seleccione</option>
                                </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <select class="form-control selectmed">
                                    <option selected>Hasta</option>
                                    <option>Seleccione</option>
                                </select>
                                </div>
                            </div>
                            <div class="form-check form-check-inline mb-3">
                                <input class="form-check-input" type="checkbox" id="inlineCheckbox2" value="option2">
                                <label class="form-check-label text-left text-dark text-check" for="inlineCheckbox2">Incluir mantenimiento en el precio final</label>
                            </div>
                        </div>
                        <div class="card-busq-2">
                            <label class="text-dark">Otras operaciones</label>
                            <div>
                                <div class="form-check form-check-inline mb-3">
                                    <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1">
                                    <label class="form-check-label text-dark" for="inlineRadio1">Temporal</label>
                                </div>
                                <div class="form-check form-check-inline mb-3">
                                    <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2">
                                    <label class="form-check-label text-dark" for="inlineRadio2">Traspaso</label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <select class="form-control">
                                    <option selected><small>m<sup>2</sup></small></option>
                                    <option>Seleccione</option>
                                </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <input type="text" class="form-control" placeholder="Desde" aria-describedby="basic-addon2">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <input type="text" class="form-control" placeholder="Hasta" aria-describedby="basic-addon2">
                                </div>
                            </div>
                            <div>
                                <div class="form-check form-check-inline mb-3">
                                    <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="option1">
                                    <label class="form-check-label text-dark" for="inlineRadio1">Techada</label>
                                </div>
                                <div class="form-check form-check-inline mb-3">
                                    <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="option2">
                                    <label class="form-check-label text-dark" for="inlineRadio2">Total</label>
                                </div>
                            </div>
                            <label class="text-dark">Baños</label>
                            <div class="row mb-3">
                                <div class="cant-baños">
                                    <div class="col">
                                        <ion-label class="text-dark">+1</ion-label>
                                    </div>
                                    <div class="col">
                                        <ion-label class="text-dark">+2</ion-label>
                                    </div>
                                    <div class="col">
                                        <ion-label class="text-dark">+3</ion-label>
                                    </div>
                                    <div class="col">
                                        <ion-label class="text-dark">+4</ion-label>
                                    </div>
                                    <div class="col">
                                        <ion-label class="text-dark">+6</ion-label>
                                    </div>
                                    <div class="col">
                                        <ion-label class="text-dark">+7</ion-label>
                                    </div>
                                    <div class="col">
                                        <ion-label class="text-dark">+8</ion-label>
                                    </div>
                                </div>
                            </div>
                            <label class="text-dark">Estacionamientos</label>
                            <div class="row mb-3">
                                <div class="cant-estac">
                                    <div class="col">
                                        <ion-label class="text-dark">Sin</ion-label>
                                    </div>
                                    <div class="col">
                                        <ion-label class="text-dark">+1</ion-label>
                                    </div>
                                    <div class="col">
                                        <ion-label class="text-dark">+2</ion-label>
                                    </div>
                                    <div class="col">
                                        <ion-label class="text-dark">+3</ion-label>
                                    </div>
                                    <div class="col">
                                        <ion-label class="text-dark">+4</ion-label>
                                    </div>
                                    <div class="col">
                                        <ion-label class="text-dark">+6</ion-label>
                                    </div>
                                    <div class="col">
                                        <ion-label class="text-dark">+7</ion-label>
                                    </div>
                                </div>
                            </div>
                            <label class="text-dark">Multimedia</label>
                            <div>
                                <div class="form-check form-check-inline mb-3">
                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                    <label class="form-check-label text-dark" for="inlineCheckbox1">Recorrido 360</label>
                                </div>
                                <div class="form-check form-check-inline mb-3">
                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox2" value="option2">
                                    <label class="form-check-label text-dark" for="inlineCheckbox2">Videos</label>
                                </div>
                                <div class="form-check form-check-inline mb-3">
                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox3" value="option3">
                                    <label class="form-check-label text-dark" for="inlineCheckbox3">Fotos</label>
                                </div>
                                <div class="form-check form-check-inline mb-3">
                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox4" value="option4">
                                    <label class="form-check-label text-dark" for="inlineCheckbox4">Planos</label>
                                </div>
                            </div>
                            <label class="text-dark">Anitguedad</label>
                            <div>
                                <div class="form-check form-check-inline mb-3">
                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                    <label class="form-check-label text-dark" for="inlineCheckbox1">En construcción</label>
                                </div>
                                <div class="form-check form-check-inline mb-3">
                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox2" value="option2">
                                    <label class="form-check-label text-dark" for="inlineCheckbox2">A estrenar</label>
                                </div>
                                <div class="form-check form-check-inline mb-3">
                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox3" value="option3">
                                    <label class="form-check-label text-dark" for="inlineCheckbox3">Hasta 5 años</label>
                                </div>
                                <div class="form-check form-check-inline mb-3">
                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox4" value="option4">
                                    <label class="form-check-label text-dark" for="inlineCheckbox4">Entre 5 y 10 años</label>
                                </div>
                                <div class="form-check form-check-inline mb-3">
                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox5" value="option5">
                                    <label class="form-check-label text-dark" for="inlineCheckbox5">Entre 10 y 20 años</label>
                                </div>
                                <div class="form-check form-check-inline mb-3">
                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox6" value="option6">
                                    <label class="form-check-label text-dark" for="inlineCheckbox6">Entre 20 y 50 años</label>
                                </div>
                            </div>
                            <label class="text-dark">Generales</label>
                            <div class="mb-3">
                                <select class="form-control">
                                <option selected>Selecciona los generales</option>
                                <option>Seleccione</option>
                            </select>
                            </div>
                            <label class="text-dark">Ambientes</label>
                            <div class="mb-3">
                                <select class="form-control">
                                <option selected>Selecciona ambientes</option>
                                <option>Seleccione</option>
                            </select>
                            </div>
                            <label class="text-dark">Fecha de publicación</label>
                            <div class="mb-3">
                                <input type="date" class="form-control" placeholder="Seleccione fecha" aria-describedby="basic-addon2">
                            </div>
                            <label class="text-dark">Servicios</label>
                            <div class="mb-3">
                                <select class="form-control">
                                <option selected>Selecciona servicios</option>
                                <option>Seleccione</option>
                            </select>
                            </div>
                            <label class="text-dark">Exteriores</label>
                            <div class="mb-3">
                                <select class="form-control">
                                <option selected>Selecciona Exteriores</option>
                                <option>Seleccione</option>
                            </select>
                            </div>
                        </div>
                        <div class="input-group">
                            <button class="btn btn-block btn-busq bg-btn">
                            ¡Busquemos!
                        </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>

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