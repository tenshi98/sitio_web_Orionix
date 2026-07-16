
        <div class="container-fluid bg-dark text-light mt-5 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container">
                <div class="row gx-5">
                    <div class="col-lg-4 col-md-6 footer-about">
                        <div class="d-flex flex-column align-items-center justify-content-center text-center h-100 bg-primary p-4">
                            <a href="<?php echo $BASE.'/index'; ?>" class="navbar-brand footer-logo">
                                <img src="<?php echo $BASE.'/img/logo.png'; ?>" alt="" class="img-fluid">
                            </a>
                            <p class="mt-3 mb-4"><?php echo $data['SiteData']['Slogan']; ?></p>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-6">
                        <div class="row gx-5">
                            <div class="col-lg-4 col-md-12 pt-5 mb-5">
                                <div class="section-title section-title-sm position-relative pb-3 mb-4">
                                    <h3 class="text-light mb-0">Contacto</h3>
                                </div>
                                <?php if(isset($data['SiteData']['Direccion1'])&&$data['SiteData']['Direccion1']!=''){ ?>
                                    <div class="d-flex mb-2">
                                        <i class="bi bi-geo-alt text-primary me-2"></i>
                                        <p class="mb-0"><?php echo $data['SiteData']['Direccion1']; ?></p>
                                    </div>
                                <?php } ?>
                                <?php if(isset($data['SiteData']['Direccion2'])&&$data['SiteData']['Direccion2']!=''){ ?>
                                    <div class="d-flex mb-2">
                                        <i class="bi bi-geo-alt text-primary me-2"></i>
                                        <p class="mb-0"><?php echo $data['SiteData']['Direccion2']; ?></p>
                                    </div>
                                <?php } ?>
                                <div class="d-flex mb-2">
                                    <i class="bi bi-envelope-open text-primary me-2"></i>
                                    <p class="mb-0"><?php echo $data['SiteData']['Email']; ?></p>
                                </div>
                                <div class="d-flex mb-2">
                                    <i class="bi bi-telephone text-primary me-2"></i>
                                    <a href="tel:<?php echo $data['SiteData']['FonoCall1']; ?>" class="mb-0" style="color: #EEF9FF;"><?php echo $data['SiteData']['FonoPrint1']; ?></a>
                                </div>
                                <div class="d-flex mb-2">
                                    <i class="bi bi-telephone text-primary me-2"></i>
                                    <a href="tel:<?php echo $data['SiteData']['FonoCall2']; ?>" class="mb-0" style="color: #EEF9FF;"><?php echo $data['SiteData']['FonoPrint2']; ?></a>
                                </div>
                                <div class="d-flex mt-4">
                                    <?php if(isset($data['SiteData']['LinkTwitter'])&&$data['SiteData']['LinkTwitter']!=''){ ?>     <a class="btn btn-primary btn-square me-2" href="<?php echo $data['SiteData']['LinkTwitter']; ?>"   target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter fw-normal"></i></a><?php } ?>
                                    <?php if(isset($data['SiteData']['LinkFacebook'])&&$data['SiteData']['LinkFacebook']!=''){ ?>   <a class="btn btn-primary btn-square me-2" href="<?php echo $data['SiteData']['LinkFacebook']; ?>"  target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook-f fw-normal"></i></a><?php } ?>
                                    <?php if(isset($data['SiteData']['LinkLinkedin'])&&$data['SiteData']['LinkLinkedin']!=''){ ?>   <a class="btn btn-primary btn-square me-2" href="<?php echo $data['SiteData']['LinkLinkedin']; ?>"  target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin-in fw-normal"></i></a><?php } ?>
                                    <?php if(isset($data['SiteData']['LinkInstagram'])&&$data['SiteData']['LinkInstagram']!=''){ ?> <a class="btn btn-primary btn-square me-2" href="<?php echo $data['SiteData']['LinkInstagram']; ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram fw-normal"></i></a><?php } ?>
                                    <?php if(isset($data['SiteData']['LinkYoutube'])&&$data['SiteData']['LinkYoutube']!=''){ ?>     <a class="btn btn-primary btn-square me-2" href="<?php echo $data['SiteData']['LinkYoutube']; ?>"   target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube fw-normal"></i></a><?php } ?>
                                </div>
                            </div>
                            <?php if(isset($data['SiteData']['Col1_Title'])&&$data['SiteData']['Col1_Title']!=''){ ?>
                                <div class="col-lg-4 col-md-12 pt-0 pt-lg-5 mb-5">
                                    <div class="section-title section-title-sm position-relative pb-3 mb-4">
                                        <h3 class="text-light mb-0"><?php echo $data['SiteData']['Col1_Title']; ?></h3>
                                    </div>
                                    <div class="link-animated d-flex flex-column justify-content-start">
                                        <?php if(isset($data['SiteData']['Col1_Link1_Link'])&&$data['SiteData']['Col1_Link1_Link']!=''){ ?><a class="text-light mb-2" href="<?php echo $data['SiteData']['Col1_Link1_Link']; ?>"><i class="bi bi-arrow-right text-primary me-2" target="_blank" rel="noopener noreferrer"></i><?php echo $data['SiteData']['Col1_Link1_Title']; ?></a><?php } ?>
                                        <?php if(isset($data['SiteData']['Col1_Link2_Link'])&&$data['SiteData']['Col1_Link2_Link']!=''){ ?><a class="text-light mb-2" href="<?php echo $data['SiteData']['Col1_Link2_Link']; ?>"><i class="bi bi-arrow-right text-primary me-2" target="_blank" rel="noopener noreferrer"></i><?php echo $data['SiteData']['Col1_Link2_Title']; ?></a><?php } ?>
                                        <?php if(isset($data['SiteData']['Col1_Link3_Link'])&&$data['SiteData']['Col1_Link3_Link']!=''){ ?><a class="text-light mb-2" href="<?php echo $data['SiteData']['Col1_Link3_Link']; ?>"><i class="bi bi-arrow-right text-primary me-2" target="_blank" rel="noopener noreferrer"></i><?php echo $data['SiteData']['Col1_Link3_Title']; ?></a><?php } ?>
                                        <?php if(isset($data['SiteData']['Col1_Link4_Link'])&&$data['SiteData']['Col1_Link4_Link']!=''){ ?><a class="text-light mb-2" href="<?php echo $data['SiteData']['Col1_Link4_Link']; ?>"><i class="bi bi-arrow-right text-primary me-2" target="_blank" rel="noopener noreferrer"></i><?php echo $data['SiteData']['Col1_Link4_Title']; ?></a><?php } ?>
                                        <?php if(isset($data['SiteData']['Col1_Link5_Link'])&&$data['SiteData']['Col1_Link5_Link']!=''){ ?><a class="text-light mb-2" href="<?php echo $data['SiteData']['Col1_Link5_Link']; ?>"><i class="bi bi-arrow-right text-primary me-2" target="_blank" rel="noopener noreferrer"></i><?php echo $data['SiteData']['Col1_Link5_Title']; ?></a><?php } ?>
                                        <?php if(isset($data['SiteData']['Col1_Link6_Link'])&&$data['SiteData']['Col1_Link6_Link']!=''){ ?><a class="text-light mb-2" href="<?php echo $data['SiteData']['Col1_Link6_Link']; ?>"><i class="bi bi-arrow-right text-primary me-2" target="_blank" rel="noopener noreferrer"></i><?php echo $data['SiteData']['Col1_Link6_Title']; ?></a><?php } ?>
                                    </div>
                                </div>
                            <?php } ?>
                            <?php if(isset($data['SiteData']['Col1_Title'])&&$data['SiteData']['Col1_Title']!=''){ ?>
                                <div class="col-lg-4 col-md-12 pt-0 pt-lg-5 mb-5">
                                    <div class="section-title section-title-sm position-relative pb-3 mb-4">
                                        <h3 class="text-light mb-0"><?php echo $data['SiteData']['Col2_Title']; ?></h3>
                                    </div>
                                    <div class="link-animated d-flex flex-column justify-content-start">
                                        <?php if(isset($data['SiteData']['Col2_Link1_Link'])&&$data['SiteData']['Col2_Link1_Link']!=''){ ?><a class="text-light mb-2" href="<?php echo $data['SiteData']['Col2_Link1_Link']; ?>"><i class="bi bi-arrow-right text-primary me-2" target="_blank" rel="noopener noreferrer"></i><?php echo $data['SiteData']['Col2_Link1_Title']; ?></a><?php } ?>
                                        <?php if(isset($data['SiteData']['Col2_Link2_Link'])&&$data['SiteData']['Col2_Link2_Link']!=''){ ?><a class="text-light mb-2" href="<?php echo $data['SiteData']['Col2_Link2_Link']; ?>"><i class="bi bi-arrow-right text-primary me-2" target="_blank" rel="noopener noreferrer"></i><?php echo $data['SiteData']['Col2_Link2_Title']; ?></a><?php } ?>
                                        <?php if(isset($data['SiteData']['Col2_Link3_Link'])&&$data['SiteData']['Col2_Link3_Link']!=''){ ?><a class="text-light mb-2" href="<?php echo $data['SiteData']['Col2_Link3_Link']; ?>"><i class="bi bi-arrow-right text-primary me-2" target="_blank" rel="noopener noreferrer"></i><?php echo $data['SiteData']['Col2_Link3_Title']; ?></a><?php } ?>
                                        <?php if(isset($data['SiteData']['Col2_Link4_Link'])&&$data['SiteData']['Col2_Link4_Link']!=''){ ?><a class="text-light mb-2" href="<?php echo $data['SiteData']['Col2_Link4_Link']; ?>"><i class="bi bi-arrow-right text-primary me-2" target="_blank" rel="noopener noreferrer"></i><?php echo $data['SiteData']['Col2_Link4_Title']; ?></a><?php } ?>
                                        <?php if(isset($data['SiteData']['Col2_Link5_Link'])&&$data['SiteData']['Col2_Link5_Link']!=''){ ?><a class="text-light mb-2" href="<?php echo $data['SiteData']['Col2_Link5_Link']; ?>"><i class="bi bi-arrow-right text-primary me-2" target="_blank" rel="noopener noreferrer"></i><?php echo $data['SiteData']['Col2_Link5_Title']; ?></a><?php } ?>
                                        <?php if(isset($data['SiteData']['Col2_Link6_Link'])&&$data['SiteData']['Col2_Link6_Link']!=''){ ?><a class="text-light mb-2" href="<?php echo $data['SiteData']['Col2_Link6_Link']; ?>"><i class="bi bi-arrow-right text-primary me-2" target="_blank" rel="noopener noreferrer"></i><?php echo $data['SiteData']['Col2_Link6_Title']; ?></a><?php } ?>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid text-white" style="background: #061429;">
            <div class="container text-center">
                <div class="row justify-content-end">
                    <div class="col-lg-8 col-md-6">
                        <div class="d-flex align-items-center justify-content-center" style="height: 75px;">
                            <p class="mb-0">
                                &copy; <a class="text-white border-bottom" href="#"><?php echo $data['SiteData']['Titulo']; ?></a>. Todos los derechos reservados.
                                Creado por <a class="text-white border-bottom" target="_blank" rel="noopener noreferrer" href="https://www.digitalcreations.cl/">DigitalCreations</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded back-to-top"><i class="bi bi-arrow-up"></i></a>

        <!-- JavaScript Libraries -->
        <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="<?php echo $BASE.'/lib/wow/wow.min.js'; ?>"></script>
        <script src="<?php echo $BASE.'/lib/easing/easing.min.js'; ?>"></script>
        <script src="<?php echo $BASE.'/lib/waypoints/waypoints.min.js'; ?>"></script>
        <script src="<?php echo $BASE.'/lib/counterup/counterup.min.js'; ?>"></script>
        <script src="<?php echo $BASE.'/lib/owlcarousel/owl.carousel.min.js'; ?>"></script>

        <!-- Template Javascript -->
        <script src="<?php echo $BASE.'/js/main.js'; ?>"></script>
    </body>

</html>

