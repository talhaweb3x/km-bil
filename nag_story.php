<?php

include("connect_to_mysql.php");
include("session.php");

if(isset($_GET['id']) && isset($_GET['showt']))
{
    $showType = $_GET['showt'];
    if($showType == "product")
    {
        $idtoShow = $_GET['id'];
             $story = "of <a href='show.php?id=$idtoShow&showt=product'> Product #: $idtoShow</a>";

        $NagId= $_GET['id'];

    
    $Nags_list = "";
$sql = mysqli_query($con, "SELECT * FROM product_story where nag_id='$idtoShow' and shop_id='$UShop' ORDER BY id DESC");
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $id = $row["id"];
             $NagId = $row["nag_id"];
             $Subject = $row["subject"];
             $Details = $row["details"];
             $QtyOrder = $row["quantity"];
             $LeftQty = $row["left_qty"];
             $Type = $row["type"];
             $Date = $row["date_time"];

             $story = "of <a href='show.php?id=$NagId&showt=product'> Product #: $NagId</a>";

             if($Type=="send")
             {
                $Type= "warning";
             }else
             {
                $Type = "success";
             }

             
             $time = strtotime($Date);
$Dt = date("d-m-y g:i A", $time);
             $Nags_list .= "<div class='cd-timeline-block'>
            <div class='cd-timeline-img cd-$Type'>
                <i class='fa fa-star'></i>
            </div> <!-- cd-timeline-img -->

            <div class='cd-timeline-content' style='text-transform: capitalize;'>
                <h2>$Subject</h2>
                <p>$Details</p>
                <p class='text-right'><strong>In Stock That Time</strong> : $LeftQty</p>
                <span class='cd-date'>$Dt</span>
            </div> <!-- cd-timeline-content -->
        </div> <!-- cd-timeline-block -->";
    }
} else {
    $Nags_list = "<h3>There is No Story About This Product</h3>";
}




    }else  if($showType == "nags")
    {
        $NagId= $_GET['id'];

    $idtoShow = $_GET['id'];
    $Nags_list = "";
$sql = mysqli_query($con, "SELECT * FROM nag_story where nag_id='$idtoShow' and shop_id='$UShop' ORDER BY id DESC");
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $id = $row["id"];
             $NagId = $row["nag_id"];
             $Subject = $row["subject"];
             $Details = $row["details"];
             $QtyOrder = $row["quantity"];
             $LeftQty = $row["left_qty"];
             $Type = $row["type"];
             $Date = $row["date_time"];

             if($Type=="send")
             {
                $Type= "warning";
             }else
             {
                $Type = "success";
             }

             $story = "of <a href='show.php?id=$NagId&showt=nags'> Nag #:  $NagId</a>";
             
             $time = strtotime($Date);
$Dt = date("d-m-y g:i A", $time);
             $Nags_list .= "<div class='cd-timeline-block'>
            <div class='cd-timeline-img cd-$Type'>
                <i class='fa fa-star'></i>
            </div> <!-- cd-timeline-img -->

            <div class='cd-timeline-content' style='text-transform: capitalize;'>
                <h2>$Subject</h2>
                <p>$Details</p>
                <p class='text-right'><strong>In Stock That time</strong> : $LeftQty</p>
                <span class='cd-date'>$Dt</span>
            </div> <!-- cd-timeline-content -->
        </div> <!-- cd-timeline-block -->";
    }
} else {
    $Nags_list = "<h3>There is No Story About This Nag</h3>";
}
    }

}else
{
 header("Location: 404.php");
}




include("header.php");



?>
<div class="page-inner">
                <div class="page-title">
                    <h3>Story <? echo $story; ?> <a href="nag_story_normal.php?id=<? echo $idtoShow; ?>&showt=<? echo $showType; ?>"><span class='menu-icon glyphicon glyphicon-th'></span></a></h3>
                    <div class="page-breadcrumb">
                        <ol class="breadcrumb">
                            <li><a href="index.php">Home</a></li>
                            <li><a href="package.php">Nags</a></li>
                            <li class="active">Story</li>
                        </ol>
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                        <div class="col-md-12">
                            <section id="cd-timeline" class="cd-container">

                            <? echo $Nags_list; ?>

		

	</section> <!-- cd-timeline -->
                        </div>
                    </div><!-- Row -->
                </div><!-- Main Wrapper -->
                <div class="page-footer">
                    <p class="no-s">2015 &copy; Modern by WeareSpecialists.</p>
                </div>
            </div><!-- Page Inner -->
        </main><!-- Page Content -->
        <nav class="cd-nav-container" id="cd-nav">
            <header>
                <h3>Navigation</h3>
                <a href="#0" class="cd-close-nav">Close</a>
            </header>
            <ul class="cd-nav list-unstyled">
                <li class="cd-selected" data-menu="index">
                    <a href="javsacript:void(0);">
                        <span>
                            <i class="glyphicon glyphicon-home"></i>
                        </span>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li data-menu="profile">
                    <a href="javsacript:void(0);">
                        <span>
                            <i class="glyphicon glyphicon-user"></i>
                        </span>
                        <p>Profile</p>
                    </a>
                </li>
                <li data-menu="inbox">
                    <a href="javsacript:void(0);">
                        <span>
                            <i class="glyphicon glyphicon-envelope"></i>
                        </span>
                        <p>Mailbox</p>
                    </a>
                </li>
                <li data-menu="#">
                    <a href="javsacript:void(0);">
                        <span>
                            <i class="glyphicon glyphicon-tasks"></i>
                        </span>
                        <p>Tasks</p>
                    </a>
                </li>
                <li data-menu="#">
                    <a href="javsacript:void(0);">
                        <span>
                            <i class="glyphicon glyphicon-cog"></i>
                        </span>
                        <p>Settings</p>
                    </a>
                </li>
                <li data-menu="calendar">
                    <a href="javsacript:void(0);">
                        <span>
                            <i class="glyphicon glyphicon-calendar"></i>
                        </span>
                        <p>Calendar</p>
                    </a>
                </li>
            </ul>
        </nav>
        <div class="cd-overlay"></div>
	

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
        <script src="assets/plugins/vertical-timeline/js/main.js"></script>
        <script src="assets/js/modern.min.js"></script>
        <script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCzjeZ1lORVesmjaaFu0EbYeTw84t1_nek"></script>
        <script src="assets/js/pages/timeline.js"></script>
        
    </body>
</html>