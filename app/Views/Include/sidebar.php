<?php 
$pageName=$_SERVER['REQUEST_URI']; 
$sessionData = session()->get();
if($_SESSION['login_type']==1){
    $login_type = 'Developer';
}elseif($_SESSION['login_type']==2){
    $login_type = 'Admin';
}
?>

    <header class="header">
            <div class="header__inner">

                <!-- Brand -->
                <div class="header__brand">
                    <div class="brand-wrap">
                        <a href="./index.html" class="brand-img stretched-link"></a>

                        <!-- Brand title -->
                        <div class="brand-title">Chinmay</div>
                     </div>
                </div>
             

                <div class="header__content">

                    <!-- Content Header - Left Side: -->
                    <div class="header__content-start">

                        <!-- Navigation Toggler -->
                        <button type="button" class="nav-toggler header__btn btn btn-icon btn-sm" aria-label="Nav Toggler">
                            <i class="demo-psi-view-list"></i>
                        </button>
                    </div>
                    <div class="header__content-end">
                        <div class="dropdown">
                               <span class="fst-italic"><?=$_SESSION['name']." - ".$login_type ." (".$_SESSION['username'].")";?></span>
                            <!-- Toggler -->
                            <button class="header__btn btn btn-icon btn-sm" type="button" data-bs-toggle="dropdown" aria-label="User dropdown" aria-expanded="false">
                                <i class="demo-psi-male"></i>
                            </button>

                            <!-- User dropdown menu -->
                            <div class="dropdown-menu dropdown-menu-end w-md-450px">

                                <!-- User dropdown header -->
                                <div class="d-flex align-items-center border-bottom px-3 py-2">
                                    <div class="flex-shrink-0">
                                        <img class="img-sm rounded-circle" src="<?php echo base_url() ?>public/assets/img/profile-photos/1.png" alt="Profile Picture" loading="lazy">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="mb-0"><?=$_SESSION['name']?></h5>
                                        <span class="text-muted fst-italic"><?=$_SESSION['username']?></span>
                                        <?php //print_r($_SESSION);?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
        <!-- END - HEADER -->

        <!-- MAIN NAVIGATION -->
        <!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
        <nav id="mainnav-container" class="mainnav">
            <div class="mainnav__inner">

                <!-- Navigation menu -->
                <div class="mainnav__top-content scrollable-content pb-5">

                    <!-- Profile Widget -->
                    <div class="mainnav__profile mt-3 d-flex3">

                        <div class="mt-2 d-mn-max"></div>

                        <!-- Profile picture  -->
                        <div class="mininav-toggle text-center py-2">
                            <img class="mainnav__avatar img-md rounded-circle border" src="<?php echo base_url() ?>public/assets/img/profile-photos/1.png" alt="Profile Picture">
                        </div>

                        <div class="mininav-content collapse d-mn-max">
                            <div class="d-grid">
                                <!-- User name and position -->
                                <button class="d-block btn shadow-none p-2" data-bs-toggle="collapse" data-bs-target="#usernav" aria-expanded="false" aria-controls="usernav">
                                    <span class="dropdown-toggle d-flex justify-content-center align-items-center">
                                        <h6 class="mb-0 me-3">Admin</h6>
                                    </span>
                                </button>

                                <!-- Collapsed user menu -->
                                <div id="usernav" class="nav flex-column collapse">
                                    <a href="<?php echo base_url('logout'); ?>" class="nav-link">
                                        <i class="demo-pli-unlock fs-5 me-2"></i>
                                        <span class="ms-1">Logout</span>
                                    </a>
                                      
                                </div>

                            </div>
                        </div>

                    </div>
                    <!-- End - Profile widget -->

                    <!-- Navigation Category -->
                    <div class="mainnav__categoriy py-3">
                        <ul class="mainnav__menu nav flex-column">
                            <li class="nav-item ">
                                <a href="<?php echo base_url('dashboard');?>" class="nav-link <?php if($pageName=='/dashboard'){ echo "active";} ?>">
                                    <i class="demo-pli-tactic fs-5 me-2"></i><span class="nav-label ms-1">Dashboard</span>
                                </a>
                            </li>
                        </ul>
                        <?php 
                        if($_SESSION['login_type']==1){ ?>
                        <ul class="mainnav__menu nav flex-column">
                             <li class="nav-item ">
                                <a href="<?php echo base_url('importEmployee');?>" class="nav-link <?php if($pageName=='/importEmployee'){ echo "active";} ?>">
                                    <i class="demo-pli-tactic fs-5 me-2"></i><span class="nav-label ms-1">Import Employee</span>
                                </a>
                            </li>
                            <li class="nav-item ">
                                <a href="<?php echo base_url('importSalary');?>" class="nav-link <?php if($pageName=='/importSalary'){ echo "active";} ?>">
                                    <i class="demo-pli-tactic fs-5 me-2"></i><span class="nav-label ms-1">Import Salary</span>
                                </a>
                            </li>
                        </ul>
                        <?php }else if($_SESSION['login_type']==1 || $_SESSION['login_type']==2) {?>
                        <ul class="mainnav__menu nav flex-column">
                           
                            <li class="nav-item has-sub">
                                <a href="#" class="mininav-toggle nav-link collapsed  <?php if($pageName=='/client' || $pageName=='/createClient'){ echo "active";} ?>"><i class="demo-pli-split-vertical-2 fs-5 me-2"></i>
                                    <span class="nav-label ms-1">Masters</span>
                                </a>

                                <!-- Layouts submenu list -->
                                <ul class="mininav-content nav collapse">
                                    
                                    <li class="nav-item">
                                        <a href="<?php echo base_url();?>client" class="nav-link <?php if($pageName=='/client' || $pageName=='/createClient'){ echo "active";} ?>">Client</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="<?php echo base_url();?>clientGroup" class="nav-link <?php if($pageName=='/clientGroup' || $pageName=='/addClientGroup'){ echo "active";} ?>">Client Group</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="<?php echo base_url();?>Department" class="nav-link <?php if($pageName=='/Department' || $pageName=='/addDepartment'){ echo "active";} ?>">Department</a>
                                    </li>  
                                      <li class="nav-item">
                                        <a href="<?php echo base_url();?>Qualification" class="nav-link <?php if($pageName=='/Qualification' || $pageName=='/addQualification'){ echo "active";} ?>">Qualification</a>
                                    </li> 
                                    <li class="nav-item">
                                        <a href="<?php echo base_url();?>Designation" class="nav-link <?php if($pageName=='/Designation' || $pageName=='/addDesignation'){ echo "active";} ?>">Designation</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="<?php echo base_url();?>Category" class="nav-link <?php if($pageName=='/Category' || $pageName=='/addCategory'){ echo "active";} ?>">Category</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="<?php echo base_url();?>Bank" class="nav-link <?php if($pageName=='/Bank' || $pageName=='/addBank'){ echo "active";} ?>">Bank</a>
                                    </li>
                                </ul>
                                <!-- END : Layouts submenu list -->

                            </li>
                             
                    ====================
                                  <li class="nav-item has-sub">

                                <a href="#" class="mininav-toggle nav-link collapsed  <?php if($pageName=='/edit-all-employees'){ echo "active";} ?>"><i class="demo-pli-checked-user fs-5 me-2"></i>
                                    <span class="nav-label ms-1">Employee</span>
                                </a>
                                <ul class="mininav-content nav collapse">
                                    <li class="nav-item">
                                        <a href="<?php echo base_url();?>edit-all-employees" class="nav-link <?php if($pageName=='/edit-all-employees'){ echo "active";} ?>">Edit All Employees</a>
                                    </li>
                                    <li class="nav-item has-sub">
                                        <a href="#" class="mininav-toggle nav-link collapsed  <?php if($pageName=='/uploadEmployeeExcel'){ echo "active";} ?>">
                                            <span class="nav-label ms-1">Import</span>
                                        </a>
                                        <ul class="mininav-content nav collapse">
                                            <li class="nav-item">
                                                <a href="<?php echo base_url();?>uploadEmployeeExcel" class="nav-link <?php if($pageName=='/uploadEmployeeExcel'){ echo "active";} ?>">Master Employee</a>
                                            </li>
                                            <!--#####  Income  ######-->
                                            <li class="nav-item">
                                                <a href="<?php echo base_url();?>uploadIncomeExcel" class="nav-link <?php if($pageName=='/uploadIncomeExcel'){ echo "active";} ?>">Income</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="<?php echo base_url();?>uploadDeductExcel" class="nav-link <?php if($pageName=='/uploadDeductExcel'){ echo "active";} ?>">Deduct</a>
                                            </li>
                                           
                                       </ul> 
                                       
                                    </li>
                                     <!--#####  Letters ######-->
                                            <li class="nav-item">
                                                <a href="<?php echo base_url();?>Letters" class="nav-link <?php if($pageName=='/Letters'){ echo "active";} ?>">Letters</a>
                                            </li>
                               </ul>                            
                            </li>
                   ====================     
                         <li class="nav-item has-sub">
                                <a href="#" class="mininav-toggle nav-link collapsed"><i class="demo-pli-tactic fs-5 me-2"></i>
                                     <span class="nav-label ms-1">Activities</span>
                                </a>
                                <ul class="mininav-content nav collapse">
                                    <li class="nav-item ">
                                         <a href="<?php echo base_url('datewiseDetails');?>" class="nav-link <?php if($pageName=='/datewiseDetails'){ echo "active";} ?>">
                                            <i class="demo-pli-tactic fs-5 me-2"></i><span class="nav-label ms-1">Datewise Details</span>
                                        </a>
                                        <a href="<?php echo base_url('tran-days');?>" class="nav-link <?php if($pageName=='/tran-days'){ echo "active";} ?>">
                                            <i class="demo-pli-tactic fs-5 me-2"></i><span class="nav-label ms-1">Input Days</span>
                                        </a>
                                         <a href="<?php echo base_url('import-transactions');?>" class="nav-link <?php if($pageName=='/import-transactions'){ echo "active";} ?>">
                                            <i class="demo-pli-tactic fs-5 me-2"></i><span class="nav-label ms-1">Import & Export</span>
                                        </a>
                                    </li>
                                 </ul>
                            </li>
                        ====================
                        
                         
                           <li class="nav-item has-sub">

                                <a href="#" class="mininav-toggle nav-link collapsed"><i class="demo-pli-folder fs-5 me-2"></i>
                                    <span class="nav-label ms-1">Reports</span>
                                </a>
                        
                                 <ul class="mininav-content nav collapse">
                                    
                                    <li class="nav-item">
                                        <a href="<?php echo base_url();?>Salary" class="nav-link <?php if($pageName=='/Salary' || $pageName=='/Salary'){ echo "active";} ?>">Salary</a>
                                    </li>
                                    
                                </ul>
                            </li>
                        ====================
                                
                        <li class="nav-item has-sub">

                                <a href="#" class="mininav-toggle nav-link collapsed"><i class="demo-pli-file fs-5 me-2"></i>
                                    <span class="nav-label ms-1">Leave</span>
                                </a>
                        
                                <ul class="mininav-content nav collapse">
                                 <li class="nav-item">
                                        <a href="<?php echo base_url();?>LeaveEncashment" class="nav-link <?php if($pageName=='/LeaveEncashment' || $pageName=='/LeaveEncashment'){ echo "active";} ?>">Leave Encashment</a>
                                    </li>
                                   </ul>
                            </li>
                          ====================   
                        <li class="nav-item has-sub">

                                <a href="#" class="mininav-toggle nav-link collapsed"><i class="demo-psi-bag-coin fs-5 me-2"></i>
                                    <span class="nav-label ms-1">Bonus</span>
                                </a>
                                <ul class="mininav-content nav collapse">
                                    
                                   </ul>
                            </li>
                            ====================    
                                       
                           <li class="nav-item has-sub">

                                <a href="#" class="mininav-toggle nav-link collapsed"><i class="demo-pli-tactic fs-5 me-2"></i>
                                    <span class="nav-label ms-1">Other Payment</span>
                                </a>
                        
                                <ul class="mininav-content nav collapse">
                                    
                                </ul>
                            </li>
                        ====================
                        
                               <li class="nav-item has-sub">

                              <a href="#" class="mininav-toggle nav-link collapsed"><i class="demo-pli-data-storage fs-5 me-2"></i>
                                    <span class="nav-label ms-1">Misc.</span>
                                </a>
                                <ul class="mininav-content nav collapse">
                                   
                                </ul>
                                
                            <!-- END : Link with submenu -->

                            <!-- END : Regular menu link -->

                        </ul>
                        <?php  } ?>
                    </div>
                    
                </div>
               
                <div class="mainnav__bottom-content border-top pb-2">
                    <ul id="mainnav" class="mainnav__menu nav flex-column">
                        <li class="nav-item">
                            <a href="<?php echo base_url('logout');?>" class="nav-link mininav-toggle collapsed" aria-expanded="false">
                                <i class="demo-pli-unlock fs-5 me-2"></i>
                                <span class="nav-label ms-1">Logout</span>
                            </a>
                        </li>
                    </ul>
                </div>
                
            </div>
        </nav>
       
    </div>
    
    <div class="scroll-container">
        <a href="#root" class="scroll-page rounded-circle ratio ratio-1x1" aria-label="Scroll button"></a>
    </div>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="<?php echo base_url() ?>public/assets/vendors/popperjs/popper.min.js" defer></script>

    <script src="<?php echo base_url() ?>public/assets/vendors/bootstrap/bootstrap.min.js" defer></script>

    <script src="<?php echo base_url() ?>public/assets/js/nifty.js" defer></script>
    
    <script src="<?php echo base_url() ?>public/assets/js/newJs/jquery.dataTables.min.js"></script>
    <script src="<?php echo base_url() ?>public/assets/js/newJs/dataTables.buttons.min.js"></script>
    <script src="<?php echo base_url() ?>public/assets/js/newJs/pdfmake.min.js"></script>
    <script src="<?php echo base_url() ?>public/assets/js/newJs/jszip.min.js"></script>
    <script src="<?php echo base_url() ?>public/assets/js/newJs/vfs_fonts.js"></script>
    <script src="<?php echo base_url() ?>public/assets/js/newJs/buttons.html5.min.js"></script>
    <script src="<?php echo base_url() ?>public/assets/js/newJs/buttons.print.min.js"></script>
     <script src="<?php echo base_url() ?>public/assets/js/toastr.js"></script>
     <script src="<?php echo base_url() ?>public/assets/js/sweetalert.min.js"></script>
     <script src="<?php echo base_url() ?>public/assets/js/sweetalert2@11"></script>
    <script>
   
</script>
</body>