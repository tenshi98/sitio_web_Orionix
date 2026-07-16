<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta content="width=device-width, initial-scale=1.0" name="viewport">

        <title><?php echo $data['SiteData']['Titulo']; ?></title>
        <meta name="description" content="<?php echo $data['SiteData']['Descripcion']; ?>">
        <meta name="author"      content="<?php echo $data['SiteData']['Autor']; ?>">
        <meta name="keywords"    content="<?php echo $data['SiteData']['Keywords']; ?>">

        <!-- Favicons -->
        <link rel="icon"             type="image/png"                    href="<?php echo $BASE.'/img/favicon/mifavicon.png'; ?>">
        <link rel="shortcut icon"    type="image/x-icon"                 href="<?php echo $BASE.'/img/favicon/mifavicon.png'; ?>">
        <link rel="apple-touch-icon" type="image/x-icon"                 href="<?php echo $BASE.'/img/favicon/mifavicon-57x57.png'; ?>">
        <link rel="apple-touch-icon" type="image/x-icon" sizes="72x72"   href="<?php echo $BASE.'/img/favicon/mifavicon-72x72.png'; ?>">
        <link rel="apple-touch-icon" type="image/x-icon" sizes="114x114" href="<?php echo $BASE.'/img/favicon/mifavicon-114x114.png'; ?>">
        <link rel="apple-touch-icon" type="image/x-icon" sizes="144x144" href="<?php echo $BASE.'/img/favicon/mifavicon-144x144.png'; ?>">

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Vendor CSS Files -->
        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css">

        <!-- Template Main CSS File -->
        <link rel="stylesheet" type="text/css" href="<?php echo $BASE.'/lib/owlcarousel/assets/owl.carousel.min.css'; ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo $BASE.'/lib/animate/animate.min.css'; ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo $BASE.'/css/bootstrap.min.css'; ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo $BASE.'/css/style.css'; ?>">

        <!-- Facebook Meta Tags -->
        <meta property="og:url"         content="<?php echo $data['SiteData']['URL']; ?>">
        <meta property="og:type"        content="website">
        <meta property="og:title"       content="<?php echo $data['SiteData']['Titulo']; ?>">
        <meta property="og:description" content="<?php echo $data['SiteData']['Descripcion']; ?>">
        <meta property="og:image"       content="<?php echo $data['SiteData']['Preview']; ?>">

        <!-- Twitter Meta Tags -->
        <meta name="twitter:card"        content="summary_large_image">
        <meta property="twitter:domain"  content="<?php echo $data['SiteData']['Domain']; ?>">
        <meta property="twitter:url"     content="<?php echo $data['SiteData']['URL']; ?>">
        <meta name="twitter:title"       content="<?php echo $data['SiteData']['Titulo']; ?>">
        <meta name="twitter:description" content="<?php echo $data['SiteData']['Descripcion']; ?>">
        <meta name="twitter:image"       content="<?php echo $data['SiteData']['Preview']; ?>">

    </head>

    <body>

        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner"></div>
        </div>

        <div class="container-fluid bg-dark px-5 d-none d-lg-block">
            <div class="row gx-0">
                <div class="col-lg-8 text-center text-lg-start mb-2 mb-lg-0">
                    <div class="d-inline-flex align-items-center" style="height: 45px;">
                        <small class="me-3 text-light"><i class="fa fa-map-marker-alt me-2"></i><?php echo $data['SiteData']['Direccion']; ?></small>
                        <small class="me-3 text-light"><i class="fa fa-phone-alt me-2"></i>
                            <a href="tel:<?php echo $data['SiteData']['FonoCall2']; ?>" class="mb-0" style="color: #EEF9FF;"><?php echo $data['SiteData']['FonoPrint2']; ?></a>
                        </small>
                        <small class="me-3 text-light"><i class="fa fa-phone-alt me-2"></i>
                            <a href="tel:<?php echo $data['SiteData']['FonoCall1']; ?>" class="mb-0" style="color: #EEF9FF;"><?php echo $data['SiteData']['FonoPrint1']; ?></a>
                        </small>
                        <small class="text-light"><i class="fa fa-envelope-open me-2"></i><?php echo $data['SiteData']['Email']; ?></small>
                    </div>
                </div>
                <div class="col-lg-4 text-center text-lg-end">
                    <div class="d-inline-flex align-items-center" style="height: 45px;">
                        <?php if(isset($data['SiteData']['LinkTwitter'])&&$data['SiteData']['LinkTwitter']!=''){ ?>      <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="<?php echo $data['SiteData']['LinkTwitter']; ?>"   target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter fw-normal"></i></a><?php } ?>
                        <?php if(isset($data['SiteData']['LinkFacebook'])&&$data['SiteData']['LinkFacebook']!=''){ ?>    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="<?php echo $data['SiteData']['LinkFacebook']; ?>"  target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f fw-normal"></i></a><?php } ?>
                        <?php if(isset($data['SiteData']['LinkLinkedin'])&&$data['SiteData']['LinkLinkedin']!=''){ ?>    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="<?php echo $data['SiteData']['LinkLinkedin']; ?>"  target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in fw-normal"></i></a><?php } ?>
                        <?php if(isset($data['SiteData']['LinkInstagram'])&&$data['SiteData']['LinkInstagram']!=''){ ?>  <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="<?php echo $data['SiteData']['LinkInstagram']; ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram fw-normal"></i></a><?php } ?>
                        <?php if(isset($data['SiteData']['LinkYoutube'])&&$data['SiteData']['LinkYoutube']!=''){ ?>      <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle"      href="<?php echo $data['SiteData']['LinkYoutube']; ?>"   target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube fw-normal"></i></a><?php } ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid position-relative p-0" id="menu">
            <nav class="navbar navbar-expand-lg navbar-dark px-5 py-3 py-lg-0">
                <a href="<?php echo $BASE.'/index'; ?>" class="navbar-brand p-0 logo">
                    <img src="<?php echo $BASE.'/img/logo.png'; ?>" alt="" class="img-fluid">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0">
                        <a href="#header"         class="nav-item nav-link scrollto">Inicio</a>
                        <a href="#queEs"          class="nav-item nav-link scrollto">¿Qué es PMO Orionix?</a>
                        <a href="#solucion"       class="nav-item nav-link scrollto">Solución</a>
                        <a href="#industrias"     class="nav-item nav-link scrollto">Industrias</a>
                        <a href="#roiBeneficios"  class="nav-item nav-link scrollto">ROI y Beneficios</a>
                        <a href="#contacto"       class="nav-item nav-link scrollto">Contacto</a>

                    </div>
                    <a href="<?php echo $BASE.'/demo'; ?>" class="btn btn-primary py-2 px-4 ms-3">Agendar Demo</a>
                </div>
            </nav>

            <div id="header" class="carousel slide carousel-fade" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php
                    //Variables
                    $count = 0;
                    //recorrer
                    foreach ($data['Hero']['Items'] as $Items) {
                        //Verifico si existe
                        if($Items['IMG']!=''){
                            //verifico
                            $active = ($count==0) ? 'active' : '';
                            //Imprimo
                            echo '
                            <div class="carousel-item '.$active.'">
                                <img class="w-100" src="'.$BASE.'/img/'.$Items['IMG'].'" alt="Image">
                                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                                    <div class="p-3" style="max-width: 900px;">
                                        <h5 class="text-white text-uppercase mb-3 animated slideInDown">'.$Items['Subtitulo'].'</h5>
                                        <h1 class="display-1 text-white mb-md-4 animated zoomIn">'.$Items['Titulo'].'</h1>';
                                        //recorrer
                                        foreach ($Items['Butons'] as $btn) {
                                            //Verifico que este habilitado el boton
                                            if(isset($btn['Texto'])&&$btn['Texto']!=''){
                                                //Verifico si es un modal
                                                if(!empty($btn['Modal'])){
                                                    echo '<button type="button" class="'.$btn['class'].'" data-bs-toggle="modal" data-bs-target="#'.$btn['Modal'].'">'.$btn['Texto'].'</button>';
                                                }else{
                                                    //verifico si hay datos
                                                    $link = !empty($btn['Link']) ? $BASE.'/'.$btn['Link'] : $btn['pin'];
                                                    //imprimo
                                                    echo '<a href="'.$link.'" class="'.$btn['class'].'">'.$btn['Texto'].'</a>';
                                                }
                                            }
                                        }
                                        echo '
                                    </div>
                                </div>
                            </div>
                            ';
                            //Sumo
                            $count++;
                        }
                    } ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Anterior</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#header-carousel"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Siguiente</span>
                </button>
            </div>
        </div>


