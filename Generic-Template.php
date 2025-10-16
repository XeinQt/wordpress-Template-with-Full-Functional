<?php /* Template Name: Generic Template */ ?>
<?php get_header() ?>
   <section class="generic-banner relative bg-[url('<?php the_field('generic_banner'); ?>')] bg-cover bg-center">
            <div class="container">
                <div class="row height align-items-center justify-content-center">
                    <div class="col-lg-10">
                        <div class="generic-banner-content">
                            <h2 class="text-white">The Generic Page</h2>
                            <p class="text-white">It won’t be a bigger problem to find one video game lover in your <br> neighbor. Since the introduction of Virtual Game.</p>
                        </div>							
                    </div>
                </div>
            </div>
        </section>		
        <!-- End banner Area -->
    
    <!-- About Generic Start -->
    <div class="main-wrapper">
        
        <!-- Start video-sec Area -->
        <section class="video-sec-area pt-100" id="about">
            <div class="container">
                <div class="row justify-content-start align-items-center">
                    <div class="col-lg-6 video-right justify-content-center align-items-center d-flex">
                        <div class="overlay overlay-bg"></div>
                        <a class="play-btn" href="https://www.youtube.com/watch?v=ARA0AxrnHdM"><img class="img-fluid" src="<?php echo get_template_directory_uri()  ?>/assets/img/play-icon.png" alt=""></a>
                    </div>						
                    <div class="col-lg-6 video-left">
                        <h6>Live Coffee making process.</h6>
                        <h1>We Telecast our <br>
                        Coffee Making Live</h1>
                        <p><span>We are here to listen from you deliver exellence</span></p>
                        <p>
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod temp or incididunt ut labore et dolore magna aliqua. Ut enim ad minim.
                        </p>
                        <img class="img-fluid" src="<?php echo get_template_directory_uri()  ?>/assets/img/signature.png" alt="">
                    </div>
                </div>
            </div>	
        </section>
        <!-- End video-sec Area -->

        <!-- Start Generic Area -->
        <?php the_content(); ?>
        <!-- End Generic Start -->		
<?php get_footer() ?>