<?php
$nullPic = "null.png";


?>
<!DOCTYPE html>
<html>
    <head>
        
        <!-- Title -->
        <title><? echo $Shop_Name; ?> - Online Software System</title>
        
        <meta content="width=device-width, initial-scale=1" name="viewport"/>
        <meta charset="UTF-8">
        <meta name="description" content="This is the Custom Made Retail Software System Made For Bilal Butt For Managing there Stocks.Software by WeAreSpecialists. www.facebook.com/wearespecialists" />
        <meta name="keywords" content="bilal, km collection, abisha, designers, Retail,software,system" />
        <meta name="author" content="Bilal Butt" />
        
         <!-- Styles -->
        <link href='http://fonts.googleapis.com/css?family=Open+Sans:400,300,600' rel='stylesheet' type='text/css'>
        <link href="assets/plugins/pace-master/themes/blue/pace-theme-flash.css" rel="stylesheet"/>
        <link href="assets/plugins/uniform/css/uniform.default.min.css" rel="stylesheet"/>
        <link href="assets/plugins/bootstrap/css/bootstrap.min.css" **media="screen"** rel="stylesheet" type="text/css"/>
        <link href="assets/plugins/fontawesome/css/font-awesome.css" rel="stylesheet" type="text/css"/>
        <link href="assets/plugins/line-icons/simple-line-icons.css" rel="stylesheet" type="text/css"/> 
        <link href="assets/plugins/offcanvasmenueffects/css/menu_cornerbox.css" rel="stylesheet" type="text/css"/>  
        <link href="assets/plugins/waves/waves.min.css" rel="stylesheet" type="text/css"/>  
        <link href="assets/plugins/switchery/switchery.min.css" rel="stylesheet" type="text/css"/>
        <link href="assets/plugins/3d-bold-navigation/css/style.css" rel="stylesheet" type="text/css"/> 
        <link href="assets/plugins/slidepushmenus/css/component.css" rel="stylesheet" type="text/css"/>
        <link href="assets/plugins/datatables/css/jquery.datatables.min.css" rel="stylesheet" type="text/css"/> 
        <link href="assets/plugins/datatables/css/jquery.datatables_themeroller.css" rel="stylesheet" type="text/css"/> 
        <link href="assets/plugins/x-editable/bootstrap3-editable/css/bootstrap-editable.css" rel="stylesheet" type="text/css">
        <link href="assets/plugins/bootstrap-datepicker/css/datepicker3.css" rel="stylesheet" type="text/css"/>
        <link href="assets/plugins/select2/css/select2.min.css" rel="stylesheet" type="text/css"/>
        <link href="assets/plugins/vertical-timeline/css/style.css" rel="stylesheet" type="text/css">
        
        
        <!-- Theme Styles -->
        <link href="assets/css/modern.min.css" rel="stylesheet" type="text/css"/>
        <link href="assets/css/themes/purple.css" class="theme-color" rel="stylesheet" type="text/css"/>
        <link href="assets/css/custom.css" rel="stylesheet" type="text/css"/>
        
        <script src="assets/plugins/3d-bold-navigation/js/modernizr.js"></script>
        <script src="assets/plugins/offcanvasmenueffects/js/snap.svg-min.js"></script>
        <!-- this works for charts -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.6.1/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/0.2.0/Chart.min.js" type="text/javascript"></script>

<script src="assets/mousetrap.min.js"></script>


        <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
        <![endif]-->

        <style type="text/css">
            @media screen and (min-width: 800px) {
               // this css will only be used when the screen size is min 800px
               .emSizing {
                height: 2em;
               }
            }
        </style>
        
    </head>
    <body class="page-header-fixed page-horizontal-bar">
    <script type="text/javascript">
    Mousetrap.bind('shift+n', function(e) {
  // your function here... 
        window.location.href = "add_invoice.php?start=true";
});
     Mousetrap.bind('shift+i', function(e) {
  // your function here... 
        window.location.href = "invoices.php?start=true";
});
 Mousetrap.bind('shift+p', function(e) {
  // your function here... 
        window.location.href = "add_package.php";
});
 Mousetrap.bind('shift+o', function(e) {
  // your function here... 
        window.location.href = "packages.php?start=true";
});
  Mousetrap.bind('shift+[', function(e) {
  // your function here... 
        window.location.href = "add_product.php";
});
     Mousetrap.bind('shift+]', function(e) {
  // your function here... 
        window.location.href = "products.php?start=true";
});
       Mousetrap.bind('shift+a', function(e) {
  // your function here... 
        window.location.href = "accounts.php?start=true";
});
         Mousetrap.bind('shift+s', function(e) {
  // your function here... 
        window.location.href = "sales.php?type=products&filterday=1&filteryear=month";
});
           Mousetrap.bind('shift+e', function(e) {
  // your function here... 
        window.location.href = "accounts.php?type=expense";
});

            Mousetrap.bind('shift+r', function(e) {
  // your function here... 
        window.location.href = "nags.php?filter=notready&start=true";
});

             Mousetrap.bind('shift+t', function(e) {
  // your function here... 
        window.location.href = "nags.php?filter=ready&start=true";
});
</script>
        <div class="overlay"></div>
        <nav class="cbp-spmenu cbp-spmenu-vertical cbp-spmenu-right" id="cbp-spmenu-s1">
            <h3><span class="pull-left">Chat</span><a href="javascript:void(0);" class="pull-right" id="closeRight"><i class="fa fa-times"></i></a></h3>
            <div class="slimscroll">
                
            </div>
		</nav>
        <nav class="cbp-spmenu cbp-spmenu-vertical cbp-spmenu-right" id="cbp-spmenu-s2">
            <h3><span class="pull-left">Sandra Smith</span> <a href="javascript:void(0);" class="pull-right" id="closeRight2"><i class="fa fa-angle-right"></i></a></h3>
            <div class="slimscroll chat">
                
            </div>
            <div class="chat-write">
                <form class="form-horizontal" action="javascript:void(0);">
                    <input type="text" class="form-control" placeholder="Say something">
                </form>
            </div>
		</nav>
        <div class="menu-wrap">
            <nav class="profile-menu">
                <div class="profile"><img src="uploads/users/<?php if($uProfilePic > 0){echo $uProfilePic; }else{echo $nullPic;} ?>" width="52" alt="David Green"/><span><?php echo $uFullName; ?></span></div>
                <div class="profile-menu-list">
                    <a href="profile.php?id=<? echo $managerID; ?>"><i class="fa fa-star"></i><span>Profile</span></a>
                    <a href="setting.php"><i class="fa fa-envelope"></i><span>Edit Accounts</span></a>
                </div>
            </nav>
            <button class="close-button" id="close-button">Close Menu</button>
        </div>
     
        <main class="page-content content-wrap ">
            <div class="navbar ">
                <div class="navbar-inner">
                    <div class="sidebar-pusher">
                        <a href="javascript:void(0);" class="waves-effect waves-button waves-classic push-sidebar">
                            <i class="fa fa-bars"></i>
                        </a>
                    </div>
                    <div class="logo-box">
                        <a href="index.php" class="logo-text"><span><? $arr = explode(' ',trim($Shop_Name)); echo $arr[0] ?> </span></a>
                    </div><!-- Logo Box -->
                    <div class="search-button">
                        <a href="javascript:void(0);" class="waves-effect waves-button waves-classic show-search"><i class="fa fa-search"></i></a>
                    </div>
                    <div class="topmenu-outer">
                        <div class="top-menu">
                            <ul class="nav navbar-nav navbar-left">
                                <li>        
                                    <a href="javascript:void(0);" class="waves-effect waves-button waves-classic sidebar-toggle"><i class="fa fa-bars"></i></a>
                                </li>
                                <li>
                                    <a href="#cd-nav" class="waves-effect waves-button waves-classic cd-nav-trigger"><i class="fa fa-diamond"></i></a>
                                </li>
                               
                                <li class="dropdown">
                                    <a href="#" class="dropdown-toggle waves-effect waves-button waves-classic" data-toggle="dropdown">
                                        <i class="fa fa-cogs"></i>
                                    </a>
                                    <ul class="dropdown-menu dropdown-md dropdown-list theme-settings" role="menu">
                                        <li class="li-group">
                                            <ul class="list-unstyled">
                                                <li class="no-link" role="presentation">
                                                    Fixed Header 
                                                    <div class="ios-switch pull-right switch-md">
                                                        <input type="checkbox" class="js-switch pull-right fixed-header-check" checked>
                                                    </div>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="li-group">
                                            <ul class="list-unstyled">
                                                <li class="no-link" role="presentation">
                                                    Fixed Sidebar 
                                                    <div class="ios-switch pull-right switch-md">
                                                        <input type="checkbox" class="js-switch pull-right fixed-sidebar-check" checked>
                                                    </div>
                                                </li>
                                                <li class="no-link" role="presentation">
                                                    Horizontal bar 
                                                    <div class="ios-switch pull-right switch-md">
                                                        <input type="checkbox" class="js-switch pull-right horizontal-bar-check" >
                                                    </div>
                                                </li>
                                                <li class="no-link" role="presentation">
                                                    Toggle Sidebar 
                                                    <div class="ios-switch pull-right switch-md">
                                                        <input type="checkbox" class="js-switch pull-right toggle-sidebar-check">
                                                    </div>
                                                </li>
                                                <li class="no-link" role="presentation">
                                                    Compact Menu 
                                                    <div class="ios-switch pull-right switch-md">
                                                        <input type="checkbox" class="js-switch pull-right compact-menu-check">
                                                    </div>
                                                </li>
                                                <li class="no-link" role="presentation">
                                                    Hover Menu 
                                                    <div class="ios-switch pull-right switch-md">
                                                        <input type="checkbox" class="js-switch pull-right hover-menu-check" >
                                                    </div>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="li-group">
                                            <ul class="list-unstyled">
                                                <li class="no-link" role="presentation">
                                                    Boxed Layout 
                                                    <div class="ios-switch pull-right switch-md">
                                                        <input type="checkbox" class="js-switch pull-right boxed-layout-check" >
                                                    </div>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="li-group">
                                            <ul class="list-unstyled">
                                                <li class="no-link" role="presentation">
                                                    Choose Theme Color
                                                    <div class="color-switcher">
                                                        <a class="colorbox color-blue" href="?theme=blue" title="Blue Theme" data-css="blue"></a>
                                                        <a class="colorbox color-green" href="?theme=green" title="Green Theme" data-css="green"></a>
                                                        <a class="colorbox color-red" href="?theme=red" title="Red Theme" data-css="red"></a>
                                                        <a class="colorbox color-white" href="?theme=white" title="White Theme" data-css="white"></a>
                                                        <a class="colorbox color-purple" href="?theme=purple" title="purple Theme" data-css="purple"></a>
                                                        <a class="colorbox color-dark" href="?theme=dark" title="Dark Theme" data-css="dark"></a>
                                                    </div>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="no-link"><button class="btn btn-default reset-options">Reset Options</button></li>
                                    </ul>
                                </li>
                                 <li>        
                                    <a href="upload.php" class="waves-effect waves-button waves-classic " title="Backup Your Site "><i class="fa fa-desktop"></i>
                                    <?if($db_username!="root")
                                    {
                                        if(file_exists("backup/info.txt"))
                                        {
                                            echo "<span class='badge badge-success pull-right'>1</span>";
                                        }
                                    } ?></a>
                                </li>
                                
                            </ul>
                            <ul class="nav navbar-nav navbar-right">
                               
                              <li class="dropdown">
                              <?php 
                              if($UType==0){
                                $TotalNoti=0;
$sqllogininfo = mysqli_query($con, "SELECT count(*) ii FROM was_loginfo n WHERE n.status='notread' ORDER BY date_time DESC");
$productCount = mysqli_num_rows($sqllogininfo); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sqllogininfo)){ 
             $TotalNoti = $row["ii"];
             
             if($TotalNoti == 0)
             {
                $TotalNoti = "";
             }

      }
   }

   ////
$show_user_log = "";

$sqluserlog = mysqli_query($con, "SELECT * FROM was_loginfo ORDER BY date_time DESC LIMIT 10");
$productCount = mysqli_num_rows($sqluserlog); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sqluserlog)){ 

             $id = $row["id"];
             $user_name = $row["user_name"];
             $ushop_name = $row["shop_name"];
             $ip_address = $row["ip_address"];
             $Status = $row["status"];
             $Date = $row["date_time"];
             $time = strtotime($Date);
             $Dt = time_elapsed_string($Date);
         if($Status=="read"){
                 $show_user_log .= " <li >
                                                    <a href='user_notification.php'>
                                                        <div class='task-icon badge badge-success'><i class='fa fa-user'></i></div>
                                                        <span class='badge badge-roundless badge-default pull-right'>$Dt</span>
                                                        <p class='task-details'>$user_name </p>
                                                        <p class='task-details'>  Last Login $Dt From This Computer $ip_address on Shop $ushop_name </p>
                                                    </a>
                                                </li>";
             }else{
                 $show_user_log .= "<li class='alert-info'>
                                                    <a href='user_notification.php?readid=$id' >
                                                        <div class='task-icon badge badge-success'><i class='fa fa-user'></i></div>
                                                        <span class='badge badge-roundless badge-default pull-right'>$Dt</span>
                                                        <p class='task-details'>$user_name </p>
                                                        <p class='task-details'> Last Login $Dt From This Computer $ip_address on Shop $ushop_name  </p>
                                                    </a>
                                                </li>";

             }

            
    }
} else {
    $show_user_log = "<li class='alert-info'>
                                                    <a href='#'>
                                                        <div class='task-icon badge badge-success'><i class='icon-globe'></i></div>
                                                        <span class='badge badge-roundless badge-default pull-right'></span>
                                                        <p class='task-details'>You have no Notification.</p>
                                                    </a>
                                                </li>";
}


                              ?>

                                    <a href="#" class="dropdown-toggle waves-effect waves-button waves-classic" data-toggle="dropdown"><i class="fa fa-user"></i><span class="badge badge-success pull-right"><? echo $TotalNoti; ?></span></a>
                                    <ul class="dropdown-menu title-caret dropdown-lg" role="menu">
                                        <li><p class="drop-title"><? 
                                            echo "You have ". $TotalNoti ." New Notification !";
                                            ?></p></li>
                                        <li class="dropdown-menu-list slimscroll tasks">
                                            <ul class="list-unstyled">
                                               
                                               <? echo $show_user_log; ?>
                                                
                                            </ul>
                                        </li>
                                        <li class="drop-all"><a href="user_notification.php" class="text-center">All Tasks</a></li>
                                    </ul>
                                </li>
                                <? 
}

                                  if($UType==0 || $UType == 1){ $c = "0";
                                  ?>
                                <li class="dropdown">
                                    <a href="#" class="dropdown-toggle waves-effect waves-button waves-classic" data-toggle="dropdown"><i class="fa fa-cloud"></i><span class="badge badge-success pull-right"><? if(check_noti_number("nags")>0){echo check_noti_number("nags");} ?></span></a>
                                    <ul class="dropdown-menu title-caret dropdown-lg" role="menu">
                                        <li><p class="drop-title"><? if(check_noti_number("nags")>0){
                                            echo "You have ".check_noti_number("nags")." New Nags Notification  !";
                                            } else{echo " ";} ?></p></li>
                                        <li class="dropdown-menu-list slimscroll tasks">
                                            <ul class="list-unstyled">
                                               
                                               <? check_for_notification("nags"); ?>
                                                
                                            </ul>
                                        </li>
                                        <li class="drop-all"><a href="notification.php" class="text-center">All Tasks</a></li>
                                    </ul>
                                </li>

                                 <li class="dropdown">
                                    <a href="#" class="dropdown-toggle waves-effect waves-button waves-classic" data-toggle="dropdown"><i class="fa fa-book"></i><span class="badge badge-success pull-right"><? if(check_noti_number("slips")>0){echo check_noti_number("slips");} ?></span></a>
                                    <ul class="dropdown-menu title-caret dropdown-lg" role="menu">
                                        <li><p class="drop-title"><? if(check_noti_number("slips")>0){
                                            echo "You have ".check_noti_number("slips")." New Slips Notification !";
                                            } else{echo " ";} ?></p></li>
                                        <li class="dropdown-menu-list slimscroll tasks">
                                            <ul class="list-unstyled"> 
                                               
                                               <?  check_for_notification("slips");?>
                                                
                                            </ul>
                                        </li>
                                        <li class="drop-all"><a href="notification.php" class="text-center">All Tasks</a></li>
                                    </ul>
                                </li>

                                 <li class="dropdown">
                                    <a href="#" class="dropdown-toggle waves-effect waves-button waves-classic" data-toggle="dropdown"><i class="fa fa-bell"></i><span class="badge badge-success pull-right"><? if(check_noti_number("all")>0){echo check_noti_number("all");} ?></span></a>
                                    <ul class="dropdown-menu title-caret dropdown-lg" role="menu">
                                        <li><p class="drop-title"><? if(check_noti_number("all")>0){
                                            echo "You have ".check_noti_number("all")." New All Notification !";
                                            } else{echo " ";} ?></p></li>
                                        <li class="dropdown-menu-list slimscroll tasks">
                                            <ul class="list-unstyled">
                                               
                                               <? check_for_notification("all"); ?>
                                                
                                            </ul>
                                        </li>
                                        <li class="drop-all"><a href="notification.php" class="text-center">All Tasks</a></li>
                                    </ul>
                                </li>
                                <? } 

// for product notification and sale notifiction 
                                if($UType==2){?>
                                <li class="dropdown">
                                    <a href="#" class="dropdown-toggle waves-effect waves-button waves-classic" data-toggle="dropdown"><i class="fa fa-bell"></i><span class="badge badge-success pull-right"><? if(check_noti_number("bbbb")>0){echo check_noti_number("bbbb");} ?></span></a>
                                    <ul class="dropdown-menu title-caret dropdown-lg" role="menu">
                                        <li><p class="drop-title"><? if(check_noti_number("bbbb")>0){
                                            echo "You have ".check_noti_number("bbbb")." New Notification !";
                                            } else{echo " ";} ?></p></li>
                                        <li class="dropdown-menu-list slimscroll tasks">
                                            <ul class="list-unstyled">
                                               
                                               <? check_for_notification($c); ?>
                                                
                                            </ul>
                                        </li>
                                        <li class="drop-all"><a href="notification.php" class="text-center">All Tasks</a></li>
                                    </ul>
                                </li>
                                <? } ?>
                                
                                <li class="dropdown">
                                    <a href="#" class="dropdown-toggle waves-effect waves-button waves-classic" data-toggle="dropdown">
                                        <span class="user-name"><? echo $uFullName; ?><i class="fa fa-angle-down"></i></span>
                                        <img class="img-circle avatar" src="uploads/users/<? if($uProfilePic > 0){echo $uProfilePic; }else{echo $nullPic;} ?>" width="40" height="40" alt="">
                                    </a>
                                    <ul class="dropdown-menu dropdown-list" role="menu">
                                        <li role="presentation"><a href="profile.php?id=<? echo $managerID; ?>"><i class="fa fa-user"></i>Profile</a></li>
                                        
                                        <li role="presentation" class="divider"></li>
                                        <li role="presentation"><a href="logout.php"><i class="fa fa-sign-out m-r-xs"></i>Log out</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="logout.php" class="log-out waves-effect waves-button waves-classic">
                                        <span><i class="fa fa-sign-out m-r-xs"></i>Log out</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="waves-effect waves-button waves-classic" id="showRight">
                                        <i class="fa fa-comments"></i>
                                    </a>
                                </li>
                            </ul><!-- Nav -->
                        </div><!-- Top Menu -->
                    </div>
                </div>
            </div><!-- Navbar -->
            <div class="horizontal-bar sidebar hidden-print">
                <div class="page-sidebar-inner slimscroll">
                    <div class="sidebar-header">
                        <div class="sidebar-profile">
                            <a href="javascript:void(0);" id="profile-menu-link">
                                <div class="sidebar-profile-image">
                                    <img src="uploads/users/<? if($uProfilePic > 0){echo $uProfilePic; }else{echo $nullPic;} ?>" class="img-circle img-responsive" alt="">
                                </div>
                                <div class="sidebar-profile-details">
                                    <span><? echo $uFullName; ?><br><small><? echo $Shop_Name ?></small></span>
                                </div>
                            </a>
                        </div>
                    </div>
                     <?php include('menu.php'); ?>
                </div><!-- Page Sidebar Inner -->
            </div><!-- Page Sidebar -->
             <script type="text/javascript">
                                                function delete_noti(del)
                                                {
                                                     window.location.href = "notification.php?yesread="+del;
                                                }
                                                function read_noti_users(del,id)
                                                {
                                                     window.location.href = "notigo.php?id="+del+"&type=users&source="+id;
                                                }
                                                function read_noti_slips(del,id)
                                                {
                                                     window.location.href = "notigo.php?id="+del+"&type=slips&source="+id;
                                                }
                                                function read_noti_gatepass(del,id)
                                                {
                                                     window.location.href = "notigo.php?id="+del+"&type=gatepass&source="+id;
                                                }
                                                function read_noti_nags(del,id)
                                                {
                                                     window.location.href = "notigo.php?id="+del+"&type=nags&source="+id;
                                                }

                                                function read_noti_products(del,id)
                                                {
                                                     window.location.href = "notigo.php?id="+del+"&type=product&source="+id;
                                                }

                                                function read_noti_packing_slips(del,id)
                                                {
                                                     window.location.href = "notigo.php?id="+del+"&type=packing_slips&source="+id;
                                                }

                                                
         </script>