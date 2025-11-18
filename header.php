<?php
/**
 * Header template
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Seoly — SEO & Digital Marketing Website Template" name="description">
    <meta content="" name="keywords">
    <meta content="" name="author">

    <link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/icon.webp' ); ?>" type="image/gif" sizes="16x16">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="wrapper">
    <a href="#" id="back-to-top"></a>
    
    <!-- page preloader begin -->
    <div id="de-loader"></div>
    <!-- page preloader close -->

    <!-- header begin -->
    <header class="transparent header-light header-float">
        <div class="container-float">
            <div class="row">
                <div class="col-md-12">
                    <div class="header-inner">
                        <div class="de-flex sm-pt10">
                            <div class="de-flex-col">
                                <!-- logo begin -->
                                <div id="logo">
                                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                                        <img class="logo-main" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.webp' ); ?>" alt="<?php bloginfo('name'); ?>">
                                        <img class="logo-scroll" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.webp' ); ?>" alt="<?php bloginfo('name'); ?>">
                                        <img class="logo-mobile" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.webp' ); ?>" alt="<?php bloginfo('name'); ?>">
                                    </a>
                                </div>
                                <!-- logo close -->
                            </div>
                            <div class="de-flex-col header-col-mid">
                                <!-- Static menu from HTML (you can later replace with wp_nav_menu if you want) -->
                                <ul id="mainmenu">
                                    <li><a class="menu-item" href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
                                        <ul class="mega">
                                            <li>
                                                <div class="container">
                                                    <div class="sb-menu p-md-4">
                                                        <div class="row g-4">
                                                            <div class="col-lg-3 col-md-4 col-sm-6 text-center">
                                                                <div class="relative hover text-center overflow-hidden soft-shadow rounded-1">
                                                                    <a class="p-0" href="index.html">
                                                                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/demo/homepage-1.webp' ); ?>" class="w-100 relative hover-scale-1-1" alt="">
                                                                    </a>
                                                                </div>                            
                                                                <h6 class="mt-3">Homepage 1</h6>                          
                                                            </div>

                                                            <div class="col-lg-3 col-md-4 col-sm-6 text-center">
                                                                <div class="relative hover text-center overflow-hidden soft-shadow rounded-1">
                                                                    <a class="p-0" href="homepage-2.html">
                                                                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/demo/homepage-2.webp' ); ?>" class="w-100 relative hover-scale-1-1" alt="">
                                                                    </a>
                                                                </div>                            
                                                                <h6 class="mt-3">Homepage 2</h6>                          
                                                            </div>

                                                            <div class="col-lg-3 col-md-4 col-sm-6 text-center">
                                                                <div class="relative hover text-center overflow-hidden soft-shadow rounded-1">
                                                                    <a class="p-0" href="homepage-3.html">
                                                                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/demo/homepage-3.webp' ); ?>" class="w-100 relative hover-scale-1-1" alt="">
                                                                    </a>
                                                                </div>                            
                                                                <h6 class="mt-3">Homepage 3</h6>                          
                                                            </div>

                                                            <div class="col-lg-3 col-md-4 col-sm-6 text-center">
                                                                <div class="relative hover text-center overflow-hidden soft-shadow rounded-1">
                                                                    <a class="p-0" href="homepage-4.html">
                                                                        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/demo/homepage-4.webp' ); ?>" class="w-100 relative hover-scale-1-1" alt="">
                                                                    </a>
                                                                </div>                            
                                                                <h6 class="mt-3">Homepage 4</h6>                          
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>                                                
                                            </li>
                                        </ul>
                                    </li>
                                    <li><a class="menu-item" href="about.html">About Us</a></li>
                                    <li><a class="menu-item" href="services.html">Services</a>
                                        <ul>
                                            <li><a class="menu-item" href="services.html">All Services</a></li>
                                            <li><a class="menu-item" href="service-single.html">Services Single</a></li>
                                            <li><a class="menu-item" href="pricing.html">Pricing Plans</a></li>
                                            <li><a class="menu-item" href="request.html">Get Free Proposal</a></li>
                                        </ul>
                                    </li>
                                    <li><a class="menu-item" href="case-studies.html">Case Studies</a></li>
                                    <li><a class="menu-item" href="blog.html">Blog</a>  
                                        <ul>
                                            <li><a class="menu-item" href="blog.html">Blog Default</a></li>
                                            <li><a class="menu-item" href="blog-2.html">Blog Style 2</a></li>
                                            <li><a class="menu-item" href="blog-single.html">Blog Single</a></li>
                                        </ul>
                                    </li>
                                    <li><a class="menu-item" href="contact.html">Contact</a></li>
                                </ul>
                            </div>
                            <div class="de-flex-col">
                                <div class="menu_side_area">          
                                    <a class="btn-main fx-slide" href="request.html"><span>Get Free Proposal</span></a>
                                    <span id="menu-btn"></span>
                                </div>

                                <div id="btn-extra" class="img">
                                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/ui/dots.svg' ); ?>" alt="">
                                </div>
                            </div>                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- header close -->

    <!-- content begin -->
