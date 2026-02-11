<!DOCTYPE html>
<html lang="en">

<?php 
$title ="Login";
?>
 <style>
body-login {
  background-image: url('./imbuhan/img/tangan.jpg');
  background-repeat: no-repeat;
  background-attachment: fixed;
  background-size: 100% 100%;
}
</style> 
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Esteemje -  <?php echo $title; ?></title>

    <!-- Custom fonts for this template-->
    <link href="imbuhan/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link rel="shortcut icon" href="<?php echo $site; ?>imbuhan/img/favicon.png">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="imbuhan/css/sb-admin-2.css" rel="stylesheet">
    <!-- Custom styles for this page -->
    <link href="imbuhan/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">


</head>
<body class="bg-gradient-light">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5 bg-gradient-light ">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-block">
                            <img src="imbuhan/img/tangan.jpg" alt="Girl in a jacket" style="width:100%;height:100%;"> 
                            </div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <img src="imbuhan/img/cs.png" >
                                        <h1 class="h4 text-gray-900 mb-4">Customer Service <span class="font-italic font-weight-bold">RSISH</span> </h1>
                                    </div>
                                    <hr> 
                                    <form class="user" action="login_aksi.php" method="post">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-user"
                                                id="username" name="username" placeholder="Enter Usermame...">
                                        </div>
                                        <div class="form-group">
                                            <input type="password" class="form-control form-control-user"
                                                id="exampleInputPassword" name="password" placeholder="Password">
                                        </div>
                                        <input type="submit" name="login" value="Log In" class="btn btn-success btn-user btn-block">
                                        <hr>
                                    </form>                                
                                    <div class="text-center">
                                        <img src="imbuhan/img/simrs.png" class="shadow" >
                                    </div>
                                  <hr> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="./imbuhan/vendor/jquery/jquery.min.js"></script>
    <script src="./imbuhan/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="./imbuhan/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="./imbuhan/js/sb-admin-2.min.js"></script>

</body>

</html>