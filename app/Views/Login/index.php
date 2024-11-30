<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1">
    <meta name="description" content="">
    <title>Login | Payroll</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;700&family=Ubuntu:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo base_url() ?>public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>public/assets/css/nifty.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>public/assets/css/demo-purpose/demo-icons.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>public/assets/css/demo-purpose/demo-settings.min.css">
</head>

<body class="">
    
    <!-- PAGE CONTAINER -->
    <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
    <div id="root" class="root front-container">

        <!-- CONTENTS -->
        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
        <section id="content" class="content">
            <div class="content__boxed w-100 min-vh-100 d-flex flex-column align-items-center justify-content-center">
                <div class="content__wrap">

                    <!-- Login card -->
                    <div class="card shadow-lg">
                        <div class="card-body" style="max-width: 350px;min-width: 350px;">
                            
                            <div class="text-center">
                                <?php
                                    if(session()->getFlashdata('msg') != ''){
                                  ?>
                                  <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <span class="text-start mb-0"><?= session()->getFlashdata('msg') ?></span>
                                    <button type="button" class="btn-close login-btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                  </div>
                                 <?php 
                                    }
                                    
                                    session_destroy();
                                  ?>
                                <h1 class="h3">Login</h1>
                            </div>
                           
                            <form class="mt-4" action='<?= base_url('/signIn')?>' method="post" >
                                <div class="mb-3">
                                    <input type="text" class="form-control" placeholder="Username" name="username" id="username" autofocus>
                                </div>
                                <div class="mb-3">
                                    <input type="password" name="password" id="password" class="form-control" placeholder="Password">
                                </div>
                                <div class="d-grid mt-5">
                                    <button class="btn btn-primary btn-lg" type="submit">Sign In</button>
                                </div>
                            </form>

                           <!-- <div class=" justify-content-between mt-4" style="text-align: center;">
                                <a href="/forgot-password" class="btn-link text-decoration-none">Forgot password ?</a>
                            </div>-->
                        </div>
                    </div>
                    <!-- END : Login card -->
                </div>
            </div>
        </section>

        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
        <!-- END - CONTENTS -->
    </div>
    <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
    <!-- END - PAGE CONTAINER -->
    </div>
    <!-- End - Collection Of Images -->
</div>
    </div>
    <script src="<?php echo base_url() ?>public/assets/vendors/popperjs/popper.min.js" defer></script>
    <script src="<?php echo base_url() ?>public/assets/vendors/bootstrap/bootstrap.min.js" defer></script>
    <script src="<?php echo base_url() ?>public/assets/js/nifty.js" defer></script>
    <script src="<?php echo base_url() ?>public/assets/js/demo-purpose-only.js" defer></script>
    <script src="<?php echo base_url() ?>public/assets/js/newJs/jquery-3.5.1.js"></script>
</body>

</html>
