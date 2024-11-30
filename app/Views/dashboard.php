
<body class="jumping">
<style>
    .userdetailsdiv{
        padding-top: 0.5rem!important;text-transform: uppercase;margin: auto;
    }
    .userdetails{
        color:#c3c5c7!important;
    }
    .no_profle_img{
           width: auto;
         height: 250px; 
    }
    .borderdiv{
   
    border-top: 2px solid #dce1e7;
   
    }
</style>
    <!-- PAGE CONTAINER -->
    <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
    <div id="root" class="root mn--max hd--expanded">

      <!-- CONTENTS -->
        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
        <section id="content" class="content">
            <div class="content__header content__boxed overlapping">
                <div class="content__wrap">

                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                      
                            <li class="breadcrumb-item"><a href="<?php echo base_url('UserDashboard');?>">Home</a></li>
                            
                        </ol>
                    </nav>
                    <!-- END : Breadcrumb -->
                    <p class="lead">
                    </p>

                </div>

            </div>

            <div class="content__boxed">
                <div class="content__wrap">
                    <div class="card mb-3">
                        <div class="card-body">
                             <div class="row" style="min-height:400px;margin:auto;">
                             <h2 class="h2" style="text-transform: uppercase;">Welcome <?=$_SESSION['username']?></h2>
                             <div class=""></div>
                             </div>
                        </div>
                    </div>
                </div>
            </div>

           