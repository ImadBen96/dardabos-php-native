
<?php
  ob_start();
  session_start();
  include("inc/config.php");
  include("inc/functions.php");
  include("inc/CSRF_Protect.php");
  $csrf = new CSRF_Protect();
  $error_message='';
?>
<?php
if (isset($_POST['form1'])) {
   $valid = 1;

    if(empty($_POST['full_name'])) {
        $valid = 0;
        $error_message .= "The Full Name Can Not Be Empty <br/>";
    }

    if(empty($_POST['email'])) {
        $valid = 0;
        $error_message .= "The Email Can Not Be Empty <br/>";
    } else {
        if (filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) === false) {
            $valid = 0;
            $error_message .= "The Email Must Be Valid <br/>";
            
        } else {
            $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE email=?");
            $statement->execute(array($_POST['email']));
            $total = $statement->rowCount();                            
            if($total) {
                $valid = 0;
               
                $error_message .= "The Email Aready Exists <br/>";
            }
        }
    }

    if(empty($_POST['phone'])) {
        $valid = 0;
        $error_message .= "The Phone Number Can Not Be Empty <br/>";
    }


    if( empty( $_POST['password'] ) ) {
        $valid = 0;
        $error_message .= "The Password  Can Not Be Empty <br/>";
       
    }

   

    if($valid == 1) {

        
        $cust_datetime = date('Y-m-d h:i:s');
        // saving into the database
        $statement = $pdo->prepare("INSERT INTO tbl_user (
                                        full_name,
                                        email,
                                        phone,
                                        password,
                                        role,
                                        status,
                                        data_reg
                                    ) VALUES (?,?,?,?,?,?,?)");
        $statement->execute(array(




                                        strip_tags($_POST['full_name']),
                                        strip_tags($_POST['email']),
                                        strip_tags($_POST['phone']),
                                        md5($_POST['password']),
                                        "User",
                                        "Active",
                                        strip_tags($cust_datetime)
                                        
                                     ));
        $_SESSION['register_success'] = "Your Account Is Created SuccessFully!!";
        header("Location: login.php");
}
}

?>
<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="Frest admin is super flexible, powerful, clean &amp; modern responsive bootstrap 4 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Frest admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="PIXINVENT">
    <title>Register Page</title>
    <link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.html">
    <link rel="shortcut icon" type="image/x-icon" href="https://www.pixinvent.com/demo/frest-clean-bootstrap-admin-dashboard-template/app-assets/images/ico/favicon.ico">
    <link href="https://fonts.googleapis.com/css?family=Rubik:300,400,500,600%7CIBM+Plex+Sans:300,400,500,600,700" rel="stylesheet">

    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/extensions/toastr.css">
    <!-- END: Vendor CSS-->

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/colors.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/components.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.min.css">
    <!-- END: Theme CSS-->

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/plugins/extensions/toastr.min.css">
    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <!-- END: Custom CSS-->
    <!-- font awesome -->
   <link rel="stylesheet" type="text/css" href="fontawesome/css/all.min.css" />

   <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
<!-- or -->
<link href='https://unpkg.com/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
  </head>
  <!-- END: Head-->

  <!-- BEGIN: Body-->
  <body class="vertical-layout vertical-menu-modern 1-column  navbar-sticky footer-static bg-full-screen-image  blank-page blank-page" data-open="click" data-menu="vertical-menu-modern" data-col="1-column">
    <!-- BEGIN: Content-->
    <div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row">
        </div>
        <div class="content-body"><!-- register section starts -->
<section class="row flexbox-container">
    <div class="col-xl-8 col-10">
        <div class="card bg-authentication mb-0">
            <div class="row m-0">
                <!-- register section left -->
                <div class="col-md-6 col-12 px-0">
                    <div class="card disable-rounded-right mb-0 p-2 h-100 d-flex justify-content-center">
                        <div class="card-header pb-1">
                            <div class="card-title">
                                <h4 class="text-center mb-2">Sign Up</h4>
                            </div>
                        </div>
                        <div class="text-center">
                            <p> <small> Please enter your details to sign up and be part of our great community</small>
                            </p>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                <form action="" method="POST">
                                    <?php $csrf->echoInputField(); ?>
                                    <div class="form-row">
                                        <div class="form-group col-md-6 mb-50">
                                            <label for="inputfirstname4">Full Name</label>
                                            <input type="text" name="full_name" class="form-control" id="inputfirstname4"
                                                placeholder="First name">
                                        </div>
                                        <div class="form-group col-md-6 mb-50">
                                            <label for="inputlastname4">Phone</label>
                                            <input type="text" name="phone" class="form-control" id="inputlastname4"
                                                placeholder="Last name">
                                        </div>
                                    </div>
                                    
                                    <div class="form-group mb-50">
                                        <label class="text-bold-600" for="exampleInputEmail1">Email address</label>
                                        <input type="email" name="email" class="form-control" id="exampleInputEmail1"
                                            placeholder="Email address"></div>
                                    <div class="form-group mb-2">
                                        <label class="text-bold-600" for="exampleInputPassword1">Password</label>
                                        <input type="password" name="password" class="form-control" id="exampleInputPassword1"
                                            placeholder="Password">
                                    </div>
                                    <button type="submit" name="form1" class="btn btn-primary glow position-relative w-100">SIGN UP<i
                                            id="icon-arrow" class="bx bx-right-arrow-alt"></i></button>
                                </form>
                                <hr>
                                <div class="text-center"><small class="mr-25">Already have an account?</small><a
                                        href="login.php"><small>Sign in</small> </a></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- image section right -->
                <div class="col-md-6 d-md-block d-none text-center align-self-center p-3">
                    <img class="img-fluid" src="app-assets/images/pages/register.png" alt="branding logo">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- register section endss -->
        </div>
      </div>
    </div>
    <script src="app-assets/js/scripts/extensions/toastr.min.js"></script>
  <!-- END: Head-->
 <!-- BEGIN: Vendor JS-->
    <script src="app-assets/vendors/js/vendors.min.js"></script>
    <script src="app-assets/fonts/LivIconsEvo/js/LivIconsEvo.tools.min.js"></script>
    <script src="app-assets/fonts/LivIconsEvo/js/LivIconsEvo.defaults.min.js"></script>
    <script src="app-assets/fonts/LivIconsEvo/js/LivIconsEvo.min.js"></script>
    <!-- BEGIN Vendor JS-->

    <!-- BEGIN: Page Vendor JS-->
    <script src="app-assets/vendors/js/extensions/toastr.min.js"></script>
    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Theme JS-->
    <script src="app-assets/js/scripts/configs/vertical-menu-light.min.js"></script>
    <script src="app-assets/js/core/app-menu.min.js"></script>
    <script src="app-assets/js/core/app.min.js"></script>
    <script src="app-assets/js/scripts/components.min.js"></script>
    <script src="app-assets/js/scripts/footer.min.js"></script>
    <script src="app-assets/js/scripts/customizer.min.js"></script>
    <?php
      if ( $error_message !=='' ) { ?>
             <script type="text/javascript">
    toastr.error("<?php echo $error_message; ?>","Errors Message")
   </script>
        <?php
       }
        
    ?>
   
  </body>

</html>