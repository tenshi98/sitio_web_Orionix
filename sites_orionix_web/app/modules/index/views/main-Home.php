<section class="container-fluid py-5 wow fadeInUp features" data-wow-delay="0.1s" id="queEs" style="padding-top: 6rem !important;">
    <div class="container" data-aos="fade-up">
        <ul class="nav nav-tabs row d-flex mb-4">
            <?php
            //Variables
            $count = 1;
            //recorrer
            foreach ($data['QueEs']['Items'] as $Items) {
                //Verifico si existe
                if($Items['TituloFicha']!=''){
                    //verifico
                    $active = ($count==1) ? 'active show' : '';
                    //Imprimo
                    echo '
                    <li class="nav-item col">
                        <a class="nav-link '.$active.'" data-bs-toggle="tab" href="#tab-QueEs-'.$count.'">
                            <i class="bi bi-geo-alt text-primary me-2"></i>
                            <h4 class="d-none d-lg-block">'.$Items['TituloFicha'].'</h4>
                        </a>
                    </li>';
                    //Sumo
                    $count++;
                }
            } ?>
        </ul>
        <div class="tab-content">
            <?php
            //Variables
            $count = 1;
            //recorrer
            foreach ($data['QueEs']['Items'] as $Items) {
                //Verifico si existe
                if($Items['Titulo']!=''){
                    //verifico
                    $active = ($count==1) ? 'active show' : '';
                    //Contenido
                    $xn = $count%2;
                    $orderText = ($xn===0) ? 1 : 2;
                    $orderIMG  = ($xn===0) ? 2 : 1;
                    //Imprimo
                    echo '
                    <div class="tab-pane '.$active.'" id="tab-QueEs-'.$count.'">
                        <div class="row">
                            <div class="col-lg-8 order-'.$orderIMG.' order-lg-'.$orderText.' mt-3 mt-lg-0">
                                <div class="section-title position-relative pb-3 mb-5">
                                    <h1 class="mb-0">'.$Items['Titulo'].'</h1>
                                    <h5 class="fw-bold text-primary text-uppercase">'.$Items['Subtitulo'].'</h5>
                                </div>
                                <p class="mb-4">'.norm_text($Items['Contenido']).'</p>
                                <div class="row g-0 mb-3">
                                    <div class="col-sm-12 wow zoomIn" data-wow-delay="0.2s">';
                                        //recorrer
                                        foreach ($Items['Elementos'] as $elems) {
                                            //imprimo
                                            echo '<h5 class="mb-3"><i class="'.$elems['IconClass'].'"></i>'.$elems['Texto'].'</h5>';
                                        }
                                        echo '
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 order-'.$orderText.' order-lg-'.$orderIMG.' text-center">
                                <img src="'.$BASE.'/img/'.$Items['IMG'].'" alt="" class="img-fluid">
                            </div>

                        </div>
                    </div>';
                    //Sumo
                    $count++;
                }
            } ?>
        </div>
    </div>
</section>

<section class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-5" style="min-height: 500px;">
                <div class="position-relative h-100">
                    <img class="position-absolute w-100 h-100 rounded wow zoomIn" data-wow-delay="0.9s" src="<?php echo $BASE.'/img/'.$data['Aplicacion']['IMG']; ?>" style="object-fit: cover;" alt="">
                </div>
            </div>
            <div class="col-lg-7">
                <div class="section-title position-relative pb-3 mb-5">
                    <h5 class="fw-bold text-primary text-uppercase"><?php echo $data['Aplicacion']['Subtitulo']; ?></h5>
                    <h1 class="mb-0"><?php echo $data['Aplicacion']['Titulo']; ?></h1>
                </div>
                <p class="mb-4"><?php echo $data['Aplicacion']['Texto1']; ?></p>
                <div class="row g-0 mb-3">
                    <div class="col-sm-12 wow zoomIn" data-wow-delay="0.2s">
                        <?php
                        //recorrer
                        foreach ($Items['Elementos'] as $elems) {
                            //imprimo
                            echo '<h5 class="mb-3"><i class="'.$elems['IconClass'].'"></i>'.$elems['Texto'].'</h5>';
                        }
                        ?>
                    </div>
                </div>
                <p class="mb-4"><?php echo $data['Aplicacion']['Texto2']; ?></p>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid py-5 wow fadeInUp features" data-wow-delay="0.1s" id="solucion">
    <div class="container py-5">
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 900px;">
            <h1 class="mb-0"><?php echo $data['Solucion']['Titulo']; ?></h1>
            <h5 class="fw-bold text-primary text-uppercase"><?php echo $data['Solucion']['Subtitulo']; ?></h5>
        </div>
        <div class="row g-5">
            <div class="container" data-aos="fade-up">
                <ul class="nav nav-tabs row d-flex mb-4">
                    <?php
                    //Variables
                    $count = 1;
                    //recorrer
                    foreach ($data['Solucion']['Items'] as $Items) {
                        //Verifico si existe
                        if($Items['TituloFicha']!=''){
                            //verifico
                            $active = ($count==1) ? 'active show' : '';
                            //Imprimo
                            echo '
                            <li class="nav-item col">
                                <a class="nav-link '.$active.'" data-bs-toggle="tab" href="#tab-Solucion-'.$count.'">
                                    <i class="bi bi-geo-alt text-primary me-2"></i>
                                    <h4 class="d-none d-lg-block">'.$Items['TituloFicha'].'</h4>
                                </a>
                            </li>';
                            //Sumo
                            $count++;
                        }
                    } ?>
                </ul>
                <div class="tab-content">
                    <?php
                    //Variables
                    $count = 1;
                    //recorrer
                    foreach ($data['Solucion']['Items'] as $Items) {
                        //Verifico si existe
                        if($Items['Titulo']!=''){
                            //verifico
                            $active = ($count==1) ? 'active show' : '';
                            //Contenido
                            $xn = $count%2;
                            $orderText = ($xn===0) ? 1 : 2;
                            $orderIMG  = ($xn===0) ? 2 : 1;
                            //Imprimo
                            echo '
                            <div class="tab-pane '.$active.'" id="tab-Solucion-'.$count.'">
                                <div class="row">
                                    <div class="col-lg-8 order-'.$orderIMG.' order-lg-'.$orderText.' mt-3 mt-lg-0">
                                        <div class="section-title position-relative pb-3 mb-5">
                                            <h1 class="mb-0">'.$Items['Titulo'].'</h1>
                                        </div>
                                        <p class="mb-4">'.norm_text($Items['Contenido']).'</p>
                                        <div class="row g-0 mb-3">
                                            <div class="col-sm-12 wow zoomIn" data-wow-delay="0.2s">';
                                                //recorrer
                                                foreach ($Items['Elementos'] as $elems) {
                                                    //imprimo
                                                    echo '<h5 class="mb-3"><i class="'.$elems['IconClass'].'"></i>'.$elems['Texto'].'</h5>';
                                                }
                                                echo '
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 order-'.$orderText.' order-lg-'.$orderIMG.' text-center">
                                        <img src="'.$BASE.'/img/'.$Items['IMG'].'" alt="" class="img-fluid">
                                    </div>
                                </div>
                            </div>';
                            //Sumo
                            $count++;
                        }
                    } ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 900px;">
            <h1 class="mb-0"><?php echo $data['Eleccion']['Titulo']; ?></h1>
            <h5 class="fw-bold text-primary text-uppercase"><?php echo $data['Eleccion']['Subtitulo']; ?></h5>
        </div>
        <div class="row g-0">
            <?php
            //Variables
            $count = 1;
            //recorrer
            foreach ($data['Eleccion']['Items'] as $Items) {
                //Verifico si existe
                if($Items['Titulo']!=''){
                    //Datos
                    $delay   = (3 * $count)/10; //demora de aparicion
                    $rounded = ($count==2) ? 'bg-white rounded shadow position-relative' : 'bg-light rounded';
                    //Imprimo
                    echo '
                    <div class="col-lg-4 wow slideInUp" data-wow-delay="'.$delay.'s">
                        <div class="'.$rounded.'">
                            <div class="border-bottom py-4 px-5 mb-4">
                                <h4 class="text-primary mb-1">'.$Items['Titulo'].'</h4>
                                <small class="text-uppercase">'.$Items['Subtitulo'].'</small>
                            </div>
                            <div class="p-4 pt-0">
                                <h1 class="display-5 mb-3"><small class="align-bottom" style="font-size: 18px; line-height: 40px;">'.$Items['Desafíos'].'</small></h1>';
                                //recorrer
                                foreach ($Items['DesafíosItems'] as $elems) {
                                    //imprimo
                                    echo '<div><i class="'.$elems['IconClass'].'"></i> <span>'.$elems['Texto'].'</span></div>';
                                }
                                echo '
                                <h1 class="display-5 mb-3"><small class="align-bottom" style="font-size: 18px; line-height: 40px;">'.$Items['Ventajas'].'</small></h1>';
                                //recorrer
                                foreach ($Items['VentajasItems'] as $elems) {
                                    //imprimo
                                    echo '<div><i class="'.$elems['IconClass'].'"></i> <span>'.$elems['Texto'].'</span></div>';
                                }
                                echo '
                            </div>
                        </div>
                    </div>';
                    //Sumo
                    $count++;
                }
            } ?>
        </div>
    </div>
</section>

<section class="container-fluid py-5 wow fadeInUp diferenciadores" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 900px;">
            <h1 class="mb-0"><?php echo $data['Diferenciador']['Titulo']; ?></h1>
        </div>
        <div class="row g-0">
            <div class="col-lg-4 mb-5 mb-lg-0">
                <ul class="nav nav-tabs flex-column">
                    <?php
                    //Variables
                    $count = 1;
                    //recorrer
                    foreach ($data['Diferenciador']['Items'] as $Items) {
                        //Verifico si existe
                        if($Items['FichaTitulo']!=''){
                            //verifico
                            $active = ($count==1) ? 'active show' : '';
                            //Imprimo
                            echo '
                            <li class="nav-item">
                                <a class="nav-link '.$active.'" data-bs-toggle="tab" data-bs-target="#tab-Diferenciador-'.$count.'">
                                <h4>'.$Items['FichaSubtitulo'].'</h4>
                                </a>
                            </li>';
                            //Sumo
                            $count++;
                        }
                    } ?>
                </ul>
            </div>
            <div class="col-lg-8">
                <div class="tab-content">
                    <?php
                    //Variables
                    $count = 1;
                    //recorrer
                    foreach ($data['Diferenciador']['Items'] as $Items) {
                        //Verifico si existe
                        if($Items['Titulo']!=''){
                            //verifico
                            $active = ($count==1) ? 'active show' : '';
                            //Imprimo
                            echo '
                            <div class="tab-pane '.$active.'" id="tab-Diferenciador-'.$count.'">
                                <h3>'.$Items['Titulo'].'</h3>
                                <p>'.norm_text($Items['Contenido1']).'</p>
                                <p>';
                                //recorrer
                                foreach ($Items['Elementos'] as $elems) {
                                    //imprimo
                                    echo '<i class="'.$elems['IconClass'].'"></i> <span>'.$elems['Texto'].'</span><br>';
                                }
                                echo '
                                </p>
                                <p>'.norm_text($Items['Contenido2']).'</p>
                            </div>';
                            //Sumo
                            $count++;
                        }
                    } ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s" id="industrias">
    <div class="container py-5">
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 900px;">
            <h1 class="mb-0"><?php echo $data['Industrias']['Titulo']; ?></h1>
            <h5 class="fw-bold text-primary text-uppercase"><?php echo $data['Industrias']['Subtitulo']; ?></h5>
        </div>
        <div class="row g-5">
            <div class="col-lg-4">
                <div class="row g-5">
                    <?php
                    //Variables
                    $count = 1;
                    //recorrer
                    foreach ($data['Industrias']['Items'] as $Items) {
                        //Verifico si existe
                        if($Items['Titulo']!=''){
                            //Imprimo
                            echo '
                            <div class="col-12 wow zoomIn" data-wow-delay="0.2s">
                                <div class="d-flex align-items-center mb-4 wow fadeIn" data-wow-delay="0.6s" style="visibility: visible; animation-delay: 0.6s; animation-name: fadeIn;">
                                    <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                                        <i class="fa fa-cubes text-white"></i>
                                    </div>
                                    <div class="ps-4">
                                        <h5 class="mb-2">'.$Items['Titulo'].'</h5>
                                    </div>
                                </div>
                            </div>';
                            //Sumo
                            $count++;
                        }
                        //
                        if($count==3){
                            //
                            $count = 1;
                            echo '</div></div><div class="col-lg-4"><div class="row g-5">';
                        }
                    } ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s" id="roiBeneficios">
    <div class="container py-5">
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 900px;">
            <h1 class="mb-0"><?php echo $data['RoiyBeneficios']['Titulo']; ?></h1>
            <h5 class="fw-bold text-primary text-uppercase"><?php echo $data['RoiyBeneficios']['Subtitulo']; ?></h5>
        </div>

        <div class="text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 900px;">
            <h4 class="fw-bold text-primary text-uppercase"><?php echo $data['RoiyBeneficios']['Item1']; ?></h4>
        </div>
        <div class="row g-5 mb-5">
            <div class="col-lg-5" style="min-height: 500px;">
                <div class="position-relative h-100">
                    <img class="position-absolute w-100 h-100 rounded wow zoomIn" data-wow-delay="0.9s" src="<?php echo $BASE.'/img/'.$data['RoiyBeneficios']['Item1IMG']; ?>" style="object-fit: cover;" alt="">
                </div>
            </div>
            <div class="col-lg-7">
                <?php
                //recorrer
                foreach ($data['RoiyBeneficios']['Item1Items'] as $Items) {
                    echo '
                    <div class="section-title position-relative pb-3 mb-5">
                        <h1 class="mb-0">'.$Items['Titulo'].'</h1>
                        <h5 class="fw-bold text-primary text-uppercase">'.$Items['Subtitulo'].'</h5>
                    </div>
                    <div class="row g-0 mb-3">
                        <div class="col-sm-12 wow zoomIn" data-wow-delay="0.2s">';
                            //recorrer
                            foreach ($Items['Items'] as $elems) {
                                //imprimo
                                echo '<p class="mb-3"><i class="'.$elems['IconClass'].'"></i> '.$elems['Texto'].'</p>';
                            }
                            echo '
                        </div>
                    </div>';
                }
                ?>
            </div>
        </div>


        <div class="text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 900px;">
            <h4 class="fw-bold text-primary text-uppercase"><?php echo $data['RoiyBeneficios']['Item2']; ?></h4>
        </div>
        <div class="row g-5">
            <?php
            //Variables
            $count = 1;
            //recorrer
            foreach ($data['RoiyBeneficios']['Item2Items'] as $Items) {
                //Verifico si existe
                if($Items['Titulo']!=''){
                    //Datos
                    $delay = (3 * $count)/10; //demora de aparicion
                    //Verifico si esta destacado
                    if($Items['Destacado']=='true'){
                        echo '
                        <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="'.$delay.'s">
                            <div class="position-relative bg-primary rounded h-100 d-flex flex-column align-items-center justify-content-center text-center p-5">
                                <h4 class="text-white mb-3">'.$Items['Titulo'].'</h4>
                                <h5 class="text-white mb-3">'.$Items['Subtitulo'].'</h5>
                                <p class="text-white mb-3">';
                                //recorrer
                                foreach ($Items['Items'] as $elems) {
                                    //imprimo
                                    echo '<i class="'.$elems['IconClass'].'"></i> '.$elems['Texto'].'<br>';
                                }
                                echo '</p>
                            </div>
                        </div>';
                    }else{
                        echo '
                        <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="'.$delay.'s">
                            <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center" style="height: 400px;">
                                <div class="service-icon">
                                    <i class="'.$Items['Icon'].'"></i>
                                </div>
                                <h4 class="mb-3">'.$Items['Titulo'].'</h4>
                                <p class="m-0">'.$Items['Subtitulo'].'</p>';
                                //recorrer
                                foreach ($Items['Items'] as $elems) {
                                    //imprimo
                                    echo '<div><i class="'.$elems['IconClass'].'"></i> <span>'.$elems['Texto'].'</span></div>';
                                }
                                echo '
                            </div>
                        </div>';
                    }
                    //Sumo
                    $count++;
                }
            } ?>
        </div>
    </div>
</section>

<section class="container-fluid py-5 wow fadeInUp faq">
    <div class="container py-5">
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 900px;">
            <h1 class="mb-0"><?php echo $data['Faq']['Titulo']; ?></h1>
            <h5 class="fw-bold text-primary text-uppercase"><?php echo $data['Faq']['Subtitulo']; ?></h5>
        </div>
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <ul class="faq-list">
                    <?php
                    //Variables
                    $count = 1;
                    //recorrer
                    foreach ($data['Faq']['Items'] as $Items) {
                        //Verifico si existe
                        if($Items['Titulo']!=''){
                            //Imprimo
                            echo '
                            <li>
                                <div data-bs-toggle="collapse" class="collapsed question" href="#faq'.$count.'">'.$Items['Titulo'].' <i class="bi bi-chevron-down icon-show"></i><i class="bi bi-chevron-up icon-close"></i></div>
                                <div id="faq'.$count.'" class="collapse" data-bs-parent=".faq-list">
                                    '.norm_text($Items['Contenido']).'
                                </div>
                            </li>';
                            //Sumo
                            $count++;
                        }
                    } ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 900px;">
            <h1 class="mb-0"><?php echo $data['Cupos']['Titulo']; ?></h1>
            <h5 class="fw-bold text-primary text-uppercase"><?php echo $data['Cupos']['Subtitulo']; ?></h5>
        </div>
        <div class="row g-5">
            <div class="col-lg-4">
                <div class="row g-5">
                    <div class="col-12 wow zoomIn" data-wow-delay="0.2s">
                        <div class="d-flex align-items-center mb-4 wow fadeIn" data-wow-delay="0.6s" style="visibility: visible; animation-delay: 0.6s; animation-name: fadeIn;">
                            <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                                <i class="<?php echo $data['Cupos']['Items'][0]['Icon']; ?>"></i>
                            </div>
                            <div class="ps-4">
                                <h5 class="mb-2"><?php echo $data['Cupos']['Items'][0]['Titulo']; ?></h5>
                            </div>
                        </div>
                        <p class="mb-0"><?php echo $data['Cupos']['Items'][0]['Contenido']; ?></p>
                    </div>
                    <div class="col-12 wow zoomIn" data-wow-delay="0.6s">
                        <div class="d-flex align-items-center mb-4 wow fadeIn" data-wow-delay="0.6s" style="visibility: visible; animation-delay: 0.6s; animation-name: fadeIn;">
                            <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                                <i class="<?php echo $data['Cupos']['Items'][1]['Icon']; ?>"></i>
                            </div>
                            <div class="ps-4">
                                <h5 class="mb-2"><?php echo $data['Cupos']['Items'][1]['Titulo']; ?></h5>
                            </div>
                        </div>
                        <p class="mb-0"><?php echo $data['Cupos']['Items'][1]['Contenido']; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4  wow zoomIn" data-wow-delay="0.9s" style="min-height: 350px;">
                <div class="position-relative h-100">
                    <img class="position-absolute w-100 h-100 rounded wow zoomIn" data-wow-delay="0.1s" src="<?php echo $BASE.'/img/'.$data['Cupos']['IMG']; ?>" style="object-fit: cover;" alt="">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="row g-5">
                    <div class="col-12 wow zoomIn" data-wow-delay="0.4s">
                        <div class="d-flex align-items-center mb-4 wow fadeIn" data-wow-delay="0.6s" style="visibility: visible; animation-delay: 0.6s; animation-name: fadeIn;">
                            <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                                <i class="<?php echo $data['Cupos']['Items'][2]['Icon']; ?>"></i>
                            </div>
                            <div class="ps-4">
                                <h5 class="mb-2"><?php echo $data['Cupos']['Items'][2]['Titulo']; ?></h5>
                            </div>
                        </div>
                        <p class="mb-0"><?php echo $data['Cupos']['Items'][2]['Contenido']; ?></p>
                    </div>
                    <div class="col-12 wow zoomIn" data-wow-delay="0.8s">
                        <div class="d-flex align-items-center mb-4 wow fadeIn" data-wow-delay="0.6s" style="visibility: visible; animation-delay: 0.6s; animation-name: fadeIn;">
                            <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                                <i class="<?php echo $data['Cupos']['Items'][3]['Icon']; ?>"></i>
                            </div>
                            <div class="ps-4">
                                <h5 class="mb-2"><?php echo $data['Cupos']['Items'][3]['Titulo']; ?></h5>
                            </div>
                        </div>
                        <p class="mb-0"><?php echo $data['Cupos']['Items'][3]['Contenido']; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s" id="contacto">
    <div class="container py-5">
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 900px;">
            <h1 class="mb-0"><?php echo $data['Footer']['Titulo']; ?></h1>
            <h5 class="fw-bold text-primary text-uppercase"><?php echo $data['Footer']['Subtitulo']; ?></h5>
        </div>
        <div class="row g-5 mb-5">
            <div class="col-lg-4">
                <div class="d-flex align-items-center wow fadeIn" data-wow-delay="0.1s">
                    <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                        <i class="fa fa-phone-alt text-white"></i>
                    </div>
                    <div class="ps-4">
                        <h5 class="mb-2">Llámanos</h5>
                        <h4 class="text-primary mb-0"><?php echo $data['Footer']['FonoPrint1']; ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="d-flex align-items-center wow fadeIn" data-wow-delay="0.4s">
                    <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                        <i class="fa fa-envelope-open text-white"></i>
                    </div>
                    <div class="ps-4">
                        <h5 class="mb-2">Email</h5>
                        <h4 class="text-primary mb-0"><?php echo $data['Footer']['Email']; ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="d-flex align-items-center wow fadeIn" data-wow-delay="0.8s">
                    <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                        <i class="fa fa-map-marker-alt text-white"></i>
                    </div>
                    <div class="ps-4">
                        <h5 class="mb-2">Visítanos</h5>
                        <h4 class="text-primary mb-0"><?php echo $data['Footer']['Direccion']; ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-5">
            <div class="col-lg-6 wow slideInUp" data-wow-delay="0.3s">
                <form id="FormSendData" name="FormSendData" autocomplete="off" method="POST" action="" role="form" novalidate enctype="multipart/form-data" class="php-email-form">
                    <div class="row g-3">
                        <div class="col-md-12"><input type="text" class="form-control border-0 bg-light px-4" placeholder="Nombre completo" name="Nombre" id="form_Nombre" required style="height: 55px;"></div>
                        <div class="col-md-6"><input type="text" class="form-control border-0 bg-light px-4" placeholder="Cargo"           name="Cargo" id="form_Cargo" style="height: 55px;"></div>
                        <div class="col-md-6"><input type="text" class="form-control border-0 bg-light px-4" placeholder="Empresa"         name="Empresa" id="form_Empresa" required style="height: 55px;"></div>
                        <div class="col-md-6"><select name="Industria" id="form_Industria" required class="form-select bg-light border-0" style="height: 55px;"><option selected="">Seleccione una Industria</option><?php foreach ($data['Footer']['Industria'] as $Items) {if($Items['Valor']!=''){echo '<option value="'.$Items['Valor'].'">'.$Items['Valor'].'</option>';}} ?></select></div>
                        <div class="col-md-6"><input type="phone" class="form-control border-0 bg-light px-4" placeholder="Teléfono"          name="Telefono" id="form_Telefono" style="height: 55px;"></div>
                        <div class="col-md-12"><input type="email" class="form-control border-0 bg-light px-4" placeholder="Email corporativo" name="Email" id="form_Email" required style="height: 55px;"></div>
                        <div class="col-md-12"><select name="Proyectos" id="form_Proyectos" class="form-select bg-light border-0" style="height: 55px;"><option selected="">¿Cuántos proyectos gestionan simultáneamente?</option><?php foreach ($data['Footer']['Proyectos'] as $Items) {if($Items['Valor']!=''){echo '<option value="'.$Items['Valor'].'">'.$Items['Valor'].'</option>';}} ?></select></div>
                        <div class="col-md-12"><select name="Duracion" id="form_Duracion" class="form-select bg-light border-0"  style="height: 55px;"><option selected="">¿Cuándo te gustaría tener tu PMO operativa?</option><?php foreach ($data['Footer']['Duracion'] as $Items) {if($Items['Valor']!=''){echo '<option value="'.$Items['Valor'].'">'.$Items['Valor'].'</option>';}} ?></select></div>
                        <div class="col-12">
                            <textarea class="form-control border-0 bg-light px-4 py-3" rows="4" name="Desafios" id="form_Desafios" placeholder="¿Cuál es tu mayor desafío en gestión de proyectos?" required></textarea>
                        </div>
                        <div class="my-3">
                            <div id="loadingMessage" class="loading">Enviando</div>
                            <div id="errorMessage"   class="error-message">Mensaje no enviado</div>
                            <div id="sendMessage"    class="sent-message">Su mensaje ha sido enviado</div>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary w-100 py-3" type="submit">Enviar Mensaje</button>
                        </div>

                    </div>
                </form>
            </div>
            <div class="col-lg-6 wow slideInUp" data-wow-delay="0.6s">
                <iframe class="position-relative rounded w-100 h-100"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3331.534707019376!2d-70.53553162431193!3d-33.38321157341624!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9662c9535715e53b%3A0x628fa334e1e4a5a9!2sAv.%20Las%20Condes%2010465%2C%20Oficina%20045A%2C%208320000%20Las%20Condes%2C%20Regi%C3%B3n%20Metropolitana!5e0!3m2!1ses!2scl!4v1767547162107!5m2!1ses!2scl"
                    frameborder="0"
                    style="min-height: 350px; border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    aria-hidden="false"
                    tabindex="0"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</section>

<script>
    /*********************************************************************/
    /*                      FORMULARIO DE BUSQUEDA                       */
    /*********************************************************************/
    /******************************************/
    $("#FormSendData").submit(function(e) {
        //Validaciones
        var errors = new Array();
        errors[0] = ValidateDataForms('form_Nombre', 'El Nombre Completo', true);
        errors[1] = ValidateDataForms('form_Empresa', 'La Empresa', true);
        errors[2] = ValidateDataForms('form_Industria', 'La Industria', true);
        errors[3] = ValidateDataForms('form_Email', 'El Email', true);
        errors[4] = ValidateDataForms('form_Desafios', 'El Mensaje', true);
        //Filtro eliminando los vacios
        var filter = errors.filter(function (el) {
            return el != null;
        });
        //ejecuto
        //Si hay errores se muestran
        if (Array.isArray(filter) && filter.length > 0) {
            alert(filter.join("\n"));
        //Si todo esta correcto
        }else{
            //Ejecucion normal
            e.preventDefault();
            //Cargo el loader
            $('#loadingMessage').show();
            //Ejecuto
            let Metodo      = 'POST';
            let Direccion   = '<?php echo $BASE.'/sendMail'; ?>';
            let Informacion = $("#FormSendData").serialize();
            const Options     = {
                ClearForm:'FormSendData',
                closeObject:'#loadingMessage',
                showObject:'#sendMessage',
            };
            //Se envian los datos al formulario
            SendDataForms(Metodo, Direccion, Informacion, Options);
        }
    });
    /******************************************/
    //Se validan los inputs
    function ValidateDataForms(Element, Name, Require) {
        //Elemento a validar
        let elemVal    = $("#"+Element).val();
        //Largo del texto
        let elemLength = elemVal.length;
        //Si elemento es obligatorio
        if(Require === true && elemLength===0){
            return Name+' no puede estar en blanco';
        }
    }
    /**********************************************************/
    //Se ejecuta formulario
    function SendDataForms(Metodo, Direccion, Informacion, Options) {
        //log
        console.log('SendDataForms: ingreso');
        //consulto los datos
        $.ajax({
            method: Metodo,
            url: Direccion,
            data: Informacion,
        }).done(function(data, textStatus, jqXHR) {
            //Se ejecutan las opciones
            SendDataOptions(Options, jqXHR);
        }).fail(function(jqXHR, textStatus, errorThrown) {
            //Se ejecutan los errores
            SendDataErrors(Options, jqXHR, textStatus, errorThrown);
        });
    }
    /**********************************************************/
    //Se ejecutan las opciones
    function SendDataOptions(Options, jqXHR) {
        //log
        console.log('SendDataForms: ok');
        //Limpia el formulario
        if(typeof Options.ClearForm !== 'undefined' && Options.ClearForm != null && Options.ClearForm!=''){document.getElementById(Options.ClearForm).reset();}
        //Se oculta el objeto
        if(typeof Options.closeObject !== 'undefined' && Options.closeObject != null && Options.closeObject!=''){$(Options.closeObject).hide();}
        //Se muestra el objeto
        if(typeof Options.showObject !== 'undefined' && Options.showObject != null && Options.showObject!=''){$(Options.showObject).show();}
    }
    /**********************************************************/
    //Se ejecutan las opciones
    function SendDataErrors(Options, jqXHR, textStatus, errorThrown) {
        //log
        console.log('SendDataForms: error');
        //Se oculta el objeto
        if(typeof Options.closeObject !== 'undefined' && Options.closeObject != null && Options.closeObject!=''){$(Options.closeObject).hide();}
        //Se muestra el objeto
        if(typeof Options.showObject !== 'undefined' && Options.showObject != null && Options.showObject!=''){$(Options.showObject).show();}
        /******************************/
        // Se verifica la respuesta
        if (jqXHR.responseText) {
            //variable
            let message = '';
            var jsonData = JSON.parse(jqXHR.responseText);
            //se verifica si resultado es un array
            if(Array.isArray(jsonData.message)===true){
                for (var i = 0; i < jsonData.message.length; i++) {
                    var counter = jsonData.message[i];
                    message += counter.message + '<br>';
                }
            //si no lo es solo se muestra
            }else{
                message = jsonData.message;
            }
            /******************************/
            //se muestra el mensaje
            alert(message);
        }else {
            // jqXHR.responseText is not JSON data
            alert('No existen datos.');
        }
    }

</script>

<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel"><?php echo $data['ModalHow']['Titulo']; ?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body features">


                <ul class="nav nav-tabs row d-flex mb-4">
                    <?php
                    //Variables
                    $count = 1;
                    //recorrer
                    foreach ($data['ModalHow']['Items'] as $Items) {
                        //Verifico si existe
                        if($Items['TituloFicha']!=''){
                            //verifico
                            $active = ($count==1) ? 'active show' : '';
                            //Imprimo
                            echo '
                            <li class="nav-item col">
                                <a class="nav-link '.$active.'" data-bs-toggle="tab" href="#tab-ModalHow-'.$count.'">
                                    <i class="bi bi-geo-alt text-primary me-2"></i>
                                    <h4 class="d-none d-lg-block">'.$Items['TituloFicha'].'</h4>
                                </a>
                            </li>';
                            //Sumo
                            $count++;
                        }
                    } ?>
                </ul>
                <div class="tab-content">
                    <?php
                    //Variables
                    $count = 1;
                    //recorrer
                    foreach ($data['ModalHow']['Items'] as $Items) {
                        //Verifico si existe
                        if($Items['Titulo']!=''){
                            //verifico
                            $active = ($count==1) ? 'active show' : '';
                            //Imprimo
                            echo '
                            <div class="tab-pane '.$active.'" id="tab-ModalHow-'.$count.'">
                                <div class="row">
                                    <div class="col-lg-8 order-2 order-lg-1 mt-3 mt-lg-0">
                                        <div class="section-title position-relative pb-3 mb-5">
                                            <h1 class="mb-0">'.$Items['Titulo'].'</h1>
                                        </div>
                                        <h5 class="mb-4">'.norm_text($Items['Contenido1']).'</h5>
                                        <div class="row g-0 mb-3">
                                            <div class="col-sm-12">';
                                                //recorrer
                                                foreach ($Items['Elementos'] as $elems) {
                                                    //imprimo
                                                    echo '<p class="mb-3"><i class="'.$elems['IconClass'].'"></i>'.$elems['Texto'].'</p>';
                                                }
                                                echo '
                                            </div>
                                        </div>
                                        <h5 class="mb-4">'.norm_text($Items['Contenido2']).'</h5>
                                        <p class="mb-4">'.norm_text($Items['Contenido3']).'</p>
                                    </div>
                                </div>
                            </div>';
                            //Sumo
                            $count++;
                        }
                    } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
function norm_text($Text){
    //Datos buscados
    $healthy = array('&lt;', '&gt;', '&quot;');
    $yummy   = array('<', '>', '"');
    //devolver
    return str_replace($healthy, $yummy, $Text);
}
?>
