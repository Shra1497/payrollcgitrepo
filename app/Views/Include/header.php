<?php 
$url  = current_url();
$path = explode("/", $url);
$pageName = $path[array_key_last($path)];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="generator" content="Hugo 0.87.0" />
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1">
    <meta name="description" content="Nifty is a responsive admin dashboard template based on Bootstrap 5 framework. There are a lot of useful components.">
    <title><?= strtoupper($pageName) ?> | Payroll</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;700&family=Ubuntu:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo base_url() ?>public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>public/assets/css/nifty.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>public/assets/css/demo-purpose/demo-icons.min.css">
     <link rel="stylesheet" href="<?php echo base_url() ?>public/assets/css/newCss/jquery.dataTables.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>public/assets/css/newCss/buttons.dataTables.min.css">
     <link rel="stylesheet" href="<?php echo base_url() ?>public/assets/css/toastr.css">
     <link rel="stylesheet" href="<?php echo base_url() ?>public/assets/css/sweetalert.min.css">
     <link rel="stylesheet" href="<?php echo base_url() ?>public/assets/css/style.css">
   <script src="<?php echo base_url() ?>public/assets/js/jquery.min.js"></script>
    <script>
        var basePath = '<?= base_url()?>';
    </script>
    <style>
    .display-1 {
         font-size: 2rem !important;
    }
    pre {
        font-family: var(--bs-body-font-family);
        font-size: 15px;
        text-transform: uppercase;
    }
    .btnAdj{
        margin-top:42px;
    }
    .monthAdj{
        margin-top:50px;
    }
</style>
</head>