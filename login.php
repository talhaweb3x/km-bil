<?php 
session_start();
if (isset($_SESSION["manager"])) {
    header("location: index.php"); 
    exit();
}
?>
<?php 
function encryptIt( $q ) {
    $cryptKey  = 'qJB0rGtIn5UB1xG03efyCp';
    $qEncoded      = base64_encode( mcrypt_encrypt( MCRYPT_RIJNDAEL_256, md5( $cryptKey ), $q, MCRYPT_MODE_CBC, md5( md5( $cryptKey ) ) ) );
    return( $qEncoded );
}

function decryptIt( $q ) {
    $cryptKey  = 'qJB0rGtIn5UB1xG03efyCp';
    $qDecoded      = rtrim( mcrypt_decrypt( MCRYPT_RIJNDAEL_256, md5( $cryptKey ), base64_decode( $q ), MCRYPT_MODE_CBC, md5( md5( $cryptKey ) ) ), "\0");
    return( $qDecoded );
}
    include "connect_to_mysql.php"; 
// Parse the log in form if the user has filled it out and pressed "Log In"
if (isset($_POST["username"]) && isset($_POST["password"])) {

    $manager = preg_replace('#[^A-Za-z0-9]#i', '', $_POST["username"]); // filter everything but numbers and letters
    $password = preg_replace('#[^A-Za-z0-9]#i', '', mysqli_real_escape_string($con,$_POST["password"])); // filter everything but numbers and letters
    $password = encryptIt($password);
   
     // filter everything but numbers and letters
    // Connect to the MySQL database  
    $sql = mysqli_query($con,"SELECT id,status,shop,full_name,password FROM was_users WHERE username='$manager' and password = '$password'  LIMIT 1"); // query the person
    // ------- MAKE SURE PERSON EXISTS IN DATABASE ---------
  
    $existCount = mysqli_num_rows($sql); // count the row nums
    if ($existCount == 1) { // evaluate the count
         while($row = mysqli_fetch_array($sql)){ 
             $id = $row["id"];
             $pp = $row["password"];
             $status = $row["status"];
             $UShop= $row["shop"];
             $full_name= $row["full_name"];
         }
     if($status=="active")
         {
         $_SESSION["id"] = $id;
         $_SESSION["manager"] = $manager;
         $_SESSION["password"] = decryptIt($password);
          $date = date('Y-m-d H:i:s');
          $ip = $_SERVER['REMOTE_ADDR'];


// for getting shop data
         $sqlShop = mysqli_query($con, "SELECT * FROM was_shops WHERE id='$UShop' LIMIT 1"); // query the person

// ------- MAKE SURE PERSON EXISTS IN DATABASE ---------
$existCountShop = mysqli_num_rows($sqlShop); // count the row nums
if ($existCountShop > 0) {
    while($rowShop = mysqli_fetch_array($sqlShop)){ 
                     
                     $shop_id = $rowShop["id"];
             $Shop_Name = $rowShop["name"];
            
}}
///////////////////////////////////
         // for saving the date about users
         $sql1= "INSERT INTO was_loginfo (user_id, shop_id, ip_address, date_time, user_name,shop_name) VALUES('$id','$UShop','$ip','$date','$full_name','$Shop_Name')";

             if($con->query($sql1)===true){
  // echo $_SESSION["manager"];exit();

///////////////////////////////////////////
                  header("location: index.php");
                  exit();
                  }else
                  {
                    echo " theres something problem please contact your Developer";
                    
                  }
         }else
         {
         header("location: login.php?error=Your Account Is In-Active . Please Activate (Contact Shop Owner)");
         }


    } else {
         header("location: login.php?error=Your Login Details is Incorrect please Try Again or Contact Software Owner");
        
        exit();
    }
}
?>
<?php
if(isset($_GET['error']))
{
    $error = $_GET['error'];
}

?>
<!DOCTYPE html>
<html>
    <head>
        
        <!-- Title -->
        <title> Online Software System | Login </title>
        
        <meta content="width=device-width, initial-scale=1" name="viewport"/>
        <meta charset="UTF-8">
        <meta name="description" content="Admin Dashboard Template" />
        <meta name="keywords" content="admin,dashboard" />
        <meta name="author" content="Steelcoders" />
        
        <!-- Styles -->
        <link href='http://fonts.googleapis.com/css?family=Open+Sans:400,300,600' rel='stylesheet' type='text/css'>
        <link href="assets/plugins/pace-master/themes/blue/pace-theme-flash.css" rel="stylesheet"/>
        <link href="assets/plugins/uniform/css/uniform.default.min.css" rel="stylesheet"/>
        <link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <link href="assets/plugins/fontawesome/css/font-awesome.css" rel="stylesheet" type="text/css"/>
        <link href="assets/plugins/line-icons/simple-line-icons.css" rel="stylesheet" type="text/css"/>	
        <link href="assets/plugins/offcanvasmenueffects/css/menu_cornerbox.css" rel="stylesheet" type="text/css"/>	
        <link href="assets/plugins/waves/waves.min.css" rel="stylesheet" type="text/css"/>	
        <link href="assets/plugins/switchery/switchery.min.css" rel="stylesheet" type="text/css"/>
        <link href="assets/plugins/3d-bold-navigation/css/style.css" rel="stylesheet" type="text/css"/>	
        
        <!-- Theme Styles -->
        <link href="assets/css/modern.min.css" rel="stylesheet" type="text/css"/>
        <link href="assets/css/themes/white.css" class="theme-color" rel="stylesheet" type="text/css"/>
        <link href="assets/css/custom.css" rel="stylesheet" type="text/css"/>
        
        <script src="assets/plugins/3d-bold-navigation/js/modernizr.js"></script>
        <script src="assets/plugins/offcanvasmenueffects/js/snap.svg-min.js"></script>
        
        <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
        <![endif]-->
        
    </head>
    <body class="page-login">
        <main class="page-content">
            <div class="page-inner">
                <div id="main-wrapper">
                    <div class="row">
                        <div class="col-md-3 center">
                            <div class="login-box">
                                <a href="index.php" class="logo-name text-lg text-center">Online Software System</a>
                                <?php
                                 if(isset($error))
                                { 
                                    echo "<p class='text-center m-t-md text-danger'>" . $error ."</p>" ;
                                } ?>
                                 
                                
                                <p class="text-center m-t-md ">Please login into your account.</p>
      <form id="form1" name="form1" method="post" action="login.php">
                                
                                    <div class="form-group">
          <input class="form-control" placeholder="Username" name="username" type="text" id="username" size="40" />

                                    </div>
                                    <div class="form-group">

       <input class="form-control" placeholder="Password" name="password" type="password" id="password" size="40" />
                                    </div>
                                    <button type="submit" class="btn btn-success btn-block">Login</button>


                                </form>
                                <hr/>
                                <? include 'footer.php'; ?>
       
                            </div>
                        </div>
                    </div><!-- Row -->
                </div><!-- Main Wrapper -->
            </div><!-- Page Inner -->
        </main><!-- Page Content -->
	

        <!-- Javascripts -->
        <script src="assets/plugins/jquery/jquery-2.1.3.min.js"></script>
        <script src="assets/plugins/jquery-ui/jquery-ui.min.js"></script>
        <script src="assets/plugins/pace-master/pace.min.js"></script>
        <script src="assets/plugins/jquery-blockui/jquery.blockui.js"></script>
        <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
        <script src="assets/plugins/jquery-slimscroll/jquery.slimscroll.min.js"></script>
        <script src="assets/plugins/switchery/switchery.min.js"></script>
        <script src="assets/plugins/uniform/jquery.uniform.min.js"></script>
        <script src="assets/plugins/offcanvasmenueffects/js/classie.js"></script>
        <script src="assets/plugins/offcanvasmenueffects/js/main.js"></script>
        <script src="assets/plugins/waves/waves.min.js"></script>
        <script src="assets/plugins/3d-bold-navigation/js/main.js"></script>
        <script src="assets/js/modern.min.js"></script>
        
    </body>
</html>