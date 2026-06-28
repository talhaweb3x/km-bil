<?php 
include('connect_to_mysql.php') ;
include('session.php') ;

$nags=0;
$nags_show = "";
$avg_nags=$nag_total=0;
$sql_nag = mysqli_query($con, "SELECT (select count(*) from was_product WHERE date_time > DATE_SUB(NOW(), INTERVAL 1 MONTH ) and shop_id='$UShop' ORDER BY date_time DESC) as ii,cost_price,quantity,price FROM was_product WHERE date_time > DATE_SUB(NOW(), INTERVAL 1 MONTH) and shop_id='$UShop' ORDER BY date_time DESC;");
 
  $productCount = mysqli_num_rows($sql_nag); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_nag)){ 
             $nags = $row["ii"];
             $meter = $row["cost_price"];
             $quantity = $row["quantity"];
             $Price = $row["price"];
              $nc=1;
               $avg_nags =  $nags *2 / $nc +1;
             $nag_total += $Price;
            
            
             $nc++;
    }
} 


$avg_slips=$slips_total=0;
 

$avg_shops=0;
$sql_shops = mysqli_query($con, "SELECT count(*) ii FROM was_shops WHERE date_time > DATE_SUB(NOW(), INTERVAL 1 MONTH) ORDER BY date_time DESC;");
 
  $productCount = mysqli_num_rows($sql_shops); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_shops)){ 
             $shop_total = $row["ii"];
            
             $avg_shops = $shop_total*10;
    }
} 

$avg_users=0;
$sql_users = mysqli_query($con, "SELECT count(*) ii FROM was_users WHERE date_time > DATE_SUB(NOW(), INTERVAL 1 MONTH) and shop='$UShop' ORDER BY date_time DESC;");
 
  $productCount = mysqli_num_rows($sql_users); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_users)){ 
             $users_total = $row["ii"];
            
             $avg_users = $users_total;
    }
} 

$avg_invoices=0;
$totalEarn = 0;
$invoice_total = 0;
$sql_users = mysqli_query($con, "SELECT x.countt ii,i.pay_amount FROM was_invoice i, (select count(*) as countt FROM was_invoice WHERE date_time > DATE_SUB(NOW(), INTERVAL 1 MONTH) and shop_id='$UShop') as x  WHERE i.date_time > DATE_SUB(NOW(), INTERVAL 1 MONTH) and i.shop_id='$UShop' ORDER BY i.date_time DESC;");
 
  $productCount = mysqli_num_rows($sql_users); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql_users)){ 
             $invoice_total = $row["ii"];
             $PayAmount = $row["pay_amount"];

             $totalEarn = $totalEarn + $PayAmount;
            
             $avg_invoices = $invoice_total *2  ;

    }
} 





if (isset($_POST['s_date']) && isset($_POST['e_date']))  
{
    $targetStartDate = $_POST['s_date'];
     $timestamp = strtotime($targetStartDate);
    $targetStartDate = date('Y-m-d', $timestamp);

    $targetEndDate = $_POST['e_date']; 
    $timestamp = strtotime($targetEndDate);
    $targetEndDate = date('Y-m-d', $timestamp);
    $GoDate = true;

$sqlShow_Accounts = mysqli_query($con, "SELECT * FROM was_accounts a where a.status = 'open' and a.total > 0 and a.shop_id='$UShop' and a.date_time BETWEEN '$targetStartDate' AND '$targetEndDate' ORDER BY a.date_time DESC LIMIT 100");
}else
{
    $GoDate = false;

$sqlShow_Accounts = mysqli_query($con, "SELECT * FROM was_accounts a where a.status = 'open' and a.total > 0 and a.shop_id='$UShop' ORDER BY a.date_time DESC LIMIT 50");
}
include('chartsData.php');

  
$Account_list = "";
$productCount = mysqli_num_rows($sqlShow_Accounts); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sqlShow_Accounts)){ 
              $id = $row["id"];
             $UName = $row["name"];
             $UTotal = $row["total"];
             $Uuserid = $row["user_id"];
             $Ushopid = $row["shop_id"];
             $Ustatus = $row["status"];
             $Utype = $row["type"];
             $Unotes = $row["notes"];
             $Date = $row["date_time"];
            
             $Dt = time_elapsed_string($Date);
             $cT = mb_substr($Utype, 0, 1);
             if($cT=="N")
             {
                $img = "n.jpg";
             }else if($cT=="R")
             {
                $img = "r.jpg";
             }else
             {
                $img = "k.jpg";
             }


             $Account_list .= "<a href='acc_data.php?id=$id'>
                                            <div class='inbox-item'>
                                                <div class='inbox-item-img'><img src='uploads/$img' class='img-circle' alt=''></div>
                                                <p class='inbox-item-author'>$UName</p>
                                                <p class='inbox-item-text'>$Utype - $Ustatus <span class='text-info'>(PKR. $UTotal)</span></p>
                                                <p class='inbox-item-date'>$Dt</p>
                                            </div>
                                        </a>";
    }
} else {
    $Account_list = "You have no Accounts! Yet Please Add One";
}


include('header.php'); ?>

            <div class="page-inner">
                <div class="page-title">
                    <h3>Dashboard</h3>
                    <div class="page-breadcrumb">
                        <ol class="breadcrumb">
                            <li><a href="index.html">Home</a></li>
                            <li class="active">Dashboard</li>
                        </ol>
                    </div>
                </div>
                <div id="main-wrapper">
               
                    <div class="row">
                    <?php
                     $check = check(0,0,0);
                       if($check){
                         $show = checkValidity("<a href='shops.php'>
                        <div class='col-lg-3 col-md-6'>
                            <div class='panel info-box panel-white'>
                                <div class='panel-body'>
                                    <div class='info-box-stats'>
                                        <p><span class='counter'>$shop_total</span></p>
                                        <span class='info-box-title'><strong>Total Shops</strong> </span>
                                    </div>
                                    <div class='info-box-icon'>
                                        <i class='glyphicon glyphicon-globe'></i>
                                    </div>
                                    <div class='info-box-progress'>
                                        <div class='progress progress-xs progress-squared bs-n'>
                                            <div class='progress-bar progress-bar-success' role='progressbar' aria-valuenow='$avg_shops' aria-valuemin='0' aria-valuemax='100' style='width: $avg_shops%'>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        </a>",$check);
                         echo $show;
                        }

                        $check = check(0,1,0);
                       if($check){
                         $show = checkValidity("<a href='users.php'>
                        <div class='col-lg-3 col-md-6'>
                            <div class='panel info-box panel-white'>
                                <div class='panel-body'>
                                    <div class='info-box-stats'>
                                        <p><span class='counter'>$users_total</span></p>
                                        <span class='info-box-title'><strong>Total Users in This Shop</strong> </span>
                                    </div>
                                    <div class='info-box-icon'>
                                        <i class='glyphicon glyphicon-user'></i>
                                    </div>
                                    <div class='info-box-progress'>
                                        <div class='progress progress-xs progress-squared bs-n'>
                                            <div class='progress-bar progress-bar-success' role='progressbar' aria-valuenow='$avg_users' aria-valuemin='0' aria-valuemax='100' style='width: $avg_users%'>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        </a>",$check);
                         echo $show;
                        }

                        $check = check(0,1,0);
                       if($check){
                         $show = checkValidity("<a href='packages.php'>
                        <div class='col-lg-3 col-md-6'>
                            <div class='panel info-box panel-white'>
                                <div class='panel-body'>
                                    <div class='info-box-stats'>
                                        <p><span class='counter'>$nags</span></p>
                                        <span class='info-box-title'><strong>Total Nags Cost</strong> = Rs.<i class='counter'>$nag_total</i></span>
                                    </div>
                                    <div class='info-box-icon'>
                                        <i class='glyphicon glyphicon-th-large'></i>
                                    </div>
                                    <div class='info-box-progress'>
                                        <div class='progress progress-xs progress-squared bs-n'>
                                            <div class='progress-bar progress-bar-success' role='progressbar' aria-valuenow='$avg_nags' aria-valuemin='0' aria-valuemax='100' style='width: $avg_nags%'>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        </a>",$check);
                         echo $show;
                        }

                         $check = check(0,1,2);
                       if($check){
                         $show = checkValidity("<a href='slips.php'>
                        <div class='col-lg-3 col-md-6'>
                            <div class='panel info-box panel-white'>
                                <div class='panel-body'>
                                    <div class='info-box-stats'>
                                        <p><span class='counter'>$slips_total</span></p>
                                        <span class='info-box-title'><strong>Total Slips this Month</strong></span>
                                    </div>
                                    <div class='info-box-icon'>
                                        <i class='glyphicon glyphicon-list-alt'></i>
                                    </div>
                                    <div class='info-box-progress'>
                                        <div class='progress progress-xs progress-squared bs-n'>
                                            <div class='progress-bar progress-bar-success' role='progressbar' aria-valuenow='$avg_slips' aria-valuemin='0' aria-valuemax='100' style='width: $avg_slips%'>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        </a>",$check);
                         echo $show;
                     }

                           $check = check(0,1,2);
                       if($check){
                         $show = checkValidity("<a href='invoices.php'>
                        <div class='col-lg-3 col-md-6'>
                            <div class='panel info-box panel-white'>
                                <div class='panel-body'>
                                    <div class='info-box-stats'>
                                        <p><span class='counter'>$invoice_total</span></p>
                                        <span class='info-box-title'><strong>Total Invoice this Month </strong></span>
                                    </div>
                                    <div class='info-box-icon'>
                                        <i class='glyphicon glyphicon-list-alt'></i>
                                    </div>
                                    <div class='info-box-progress'>
                                        <div class='progress progress-xs progress-squared bs-n'>
                                            <div class='progress-bar progress-bar-success' role='progressbar' aria-valuenow='$avg_invoices' aria-valuemin='0' aria-valuemax='100' style='width: $avg_invoices%'>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        </a>",$check);
                         echo $show;
                        }



                        ?>

                         
                    </div><!-- Charts Data Start Row -->
                    <form name="entry1_form" action="index.php" method="post" enctype="multipart/form-data">
                                      <div class="row text-center well well-sm">
                                        <div class="form-group col-md-4">
                                            <label class="control-label"><strong>Start Date <span class="text-danger">*</span></strong></label>
                                            <input type="text" id="s_date" name="s_date" placeholder="MM/DD/YY" class="form-control date-picker" >
                                           
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label class="control-label"><strong>End Date <span class="text-danger">*</span></strong></label>
                                            <input type="text" id="e_date" name="e_date" placeholder="MM/DD/YY" class="form-control date-picker" >
                                        </div> 
                                       <div class="form-group col-md-4">
                                            <label class="control-label"><strong>Action <span class="text-danger">*</span></strong></label>

                                    <input type="submit" value="Show +" name="submit"  class="btn btn-success btn-addon m-b-sm col-md-12" id="btnsbm" onclick="btnsubmt()">
                                    <script type="text/javascript">
                                      function btnsubmt()
                                      {

                                         var btnsbm = document.getElementById("btnsbm");
                                         btnsbm.className = "btn btn-success btn-addon m-b-sm disabled";

                                      }
                                    </script>
                                             </div>
                                      </div>
                                    </form>
                     <div class="row">
                     <?
                         $check = check(0,1,0);
                       if($check){
                        $Profit = $ProductSalesRs - $ProductCostRs;
                        if($Profit>=0)
                        {
                        $Profit = "Total Profit = ".$Profit.".00 Rs";

                        }else
                        {
                        $Profit = "Loss = ".$Profit.".00 Rs";

                        }
                         $show = checkValidity("<div class='col-md-6'>
                            <div class='panel panel-white'>
                                <div class='panel-heading'>
                                    <h3 class='panel-title'>Sale Chart | 
                                    <span class=' ' style='color: #47c1ac;'>
                                       <strong>Product Cost </strong> </span> -
                                    <span class=' ' style='color: #f25656;'>
                                      <strong>Product Sales</strong>
                                    </span> $Profit </h3>
                                </div>
                                <div class='panel-body'>
                                    <div>
                                        <canvas id='chart4' height='150'></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>",$check);
                         echo $show;
                        }
                        ?>
                        
                        <div class="col-md-6">
                            <div class="panel panel-white">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Total Sales of 1 Month Till Now  </h3>
                                </div>
                                <div class="panel-body">
                                    <div>  
                                        <canvas id="chart2" height="150"></canvas>
                                      
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="panel panel-white">
                                <div class="panel-heading">
                                    <h3 class="panel-title">Account Chart | 
                                    <span class=" " style="color: #47c1ac;">
                                       <strong>Details Of Account and Its Due Amount</strong> </span></h3>
                                </div>
                                <div class="panel-body">
                                    <div>
                                        <canvas id="chart5" height="150"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="panel panel-white">
                                <div class="panel-heading">
                                    <h2 class="panel-title">Pay Invoice Chart | 
                                    <span class=" " style="color: #47c1ac;">
                                       <strong>Invoice Paid Amount</strong> </span> -
                                    <span class=" " style="color: #dcdcdc;">
                                      <strong>Invoice Due Amount</strong>
                                    </span>
                                     </h2>
                                </div>
                                <div class="panel-body">
                                    
                                    <div>
                                       <canvas id="chart1" height="150"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div><!-- Row -->
                    <div class="row">
                        
                         <div class="col-md-12">
                            <div class="panel panel-white">
                                <div class="panel-heading">
                                    <h4 class="panel-title">Recent Accounts </h4>
                                    
                                </div>
                                <div class="panel-body">
                                    <div class="inbox-widget slimscroll">
                                        <? echo $Account_list; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div><!-- Row -->
                <!-- Charts Data End -->

                   
                        
                        
                       
                      
                        
                    </div>
                </div><!-- Main Wrapper -->
                <div class="page-footer">
                  <? include('footer.php'); ?>
                </div>
            </div><!-- Page Inner -->
        </main><!-- Page Content -->
        <nav class="cd-nav-container" id="cd-nav">
            <header>
                <h3>Quick Access</h3>
                <a href="#0" class="cd-close-nav">Close</a>
            </header>
            <? include('footer_nav.php'); ?>
        </nav>
        <div class="cd-overlay"></div>
    
<script type="text/javascript">
$( document ).ready(function() {

    var ctx1 = document.getElementById("chart1").getContext("2d");
    var data1 = {
        labels: <? echo json_encode($InvNameArr); ?>,
        datasets: [
            {
                label: "My First dataset",
                fillColor: "rgba(34,186,160,0.2)",
                strokeColor: "rgba(34,186,160,1)",
                pointColor: "rgba(34,186,160,1)",
                pointStrokeColor: "#fff",
                pointHighlightFill: "#fff",
                pointHighlightStroke: "rgba(34,186,160,1)",
                data: <? echo json_encode($totalInvArr); ?>
            },
            {
                label: "My Second dataset",
                fillColor: "rgba(220,220,220,0.2)",
                strokeColor: "rgba(220,220,220,1)",
                pointColor: "rgba(220,220,220,1)",
                pointStrokeColor: "#fff",
                pointHighlightFill: "#fff",
                pointHighlightStroke: "rgba(220,220,220,1)",
                data: <? echo json_encode($totalAmountToPayArr); ?>
            }
        ]
    };
    
    var chart1 = new Chart(ctx1).Line(data1, {
        scaleShowGridLines : true,
        scaleGridLineColor : "rgba(0,0,0,.05)",
        scaleGridLineWidth : 1,
        scaleShowHorizontalLines: true,
        scaleShowVerticalLines: true,
        bezierCurve : true,
        bezierCurveTension : 0.4,
        pointDot : true,
        pointDotRadius : 4,
        pointDotStrokeWidth : 1,
        pointHitDetectionRadius : 20,
        datasetStroke : true,
        datasetStrokeWidth : 2,
        datasetFill : true,
        legendTemplate : "<ul class=\"<%=name.toLowerCase()%>-legend\"><% for (var i=0; i<datasets.length; i++){%><li><span style=\"background-color:<%=datasets[i].strokeColor%>\"></span><%if(datasets[i].label){%><%=datasets[i].label%><%}%></li><%}%></ul>",
        responsive: true
    });
    
     var ctx2 = document.getElementById("chart2").getContext("2d");
    var data2 = {
        labels: <?php echo json_encode($totalProdName); ?>,
        datasets: [
            {
                label: "For Price",
                fillColor: "rgba(34,186,160,0.5)",
                strokeColor: "rgba(34,186,160,0.8)",
                highlightFill: "rgba(34,186,160,0.75)",
                highlightStroke: "rgba(34,186,160,1)",
                data: <?php echo json_encode($totalInvoices); ?>
            }
        ]
    };
    
    var chart2 = new Chart(ctx2).Bar(data2, {
        scaleBeginAtZero : true,
        scaleShowGridLines : true,
        scaleGridLineColor : "rgba(0,0,0,.05)",
        scaleGridLineWidth : 2,
        scaleShowHorizontalLines: true,
        scaleShowVerticalLines: true,
        barShowStroke : true,
        barStrokeWidth : 2,
        barDatasetSpacing : 1,
        legendTemplate : "<ul class=\"<%=name.toLowerCase()%>-legend\"><% for (var i=0; i<datasets.length; i++){%><li><span style=\"background-color:<%=datasets[i].fillColor%>\"></span><%if(datasets[i].label){%><%=datasets[i].label%><%}%></li><%}%></ul>",
        responsive: true
    });

    var ctx5 = document.getElementById("chart5").getContext("2d");
    var data5 =   [
    <? for($i=0;$i<$count_Accounts;$i++)
    {
        $var = $accNameArr[$i].",";
        $r = chr(34);
        $var = str_replace("'","$r","$var");;
        echo  $var;
    }?>

    ];
    
    var myPolarArea = new Chart(ctx5).PolarArea(data5, {
        scaleShowLabelBackdrop : true,
        scaleBackdropColor : "rgba(255,255,255,0.75)",
        scaleBeginAtZero : true,
        scaleBackdropPaddingY : 2,
        scaleBackdropPaddingX : 2,
        scaleShowLine : true,
        segmentShowStroke : true,
        segmentStrokeColor : "#fff",
        segmentStrokeWidth : 2,
        animationSteps : 100,
        animationEasing : "easeOutBounce",
        animateRotate : true,
        animateScale : false,
        legendTemplate : "<ul class=\"<%=name.toLowerCase()%>-legend\"><% for (var i=0; i<segments.length; i++){%><li><span style=\"background-color:<%=segments[i].fillColor%>\"></span><%if(segments[i].label){%><%=segments[i].label%><%}%></li><%}%></ul>",
        responsive: true
    });

    var ctx4 = document.getElementById("chart4").getContext("2d");
    var data4 = [
        <?
        $var = $RoznamaArr[0];
        $r = chr(34);
        $var = str_replace("'","$r","$var");;
        echo  $var;
        ?>,
       <?
        $var = $RoznamaArr[1];
        $r = chr(34);
        $var = str_replace("'","$r","$var");;
        echo  $var;
        ?>
        
    ];
    
    var myDoughnutChart = new Chart(ctx4).Doughnut(data4,{
        segmentShowStroke : true,
        segmentStrokeColor : "#fff",
        segmentStrokeWidth : 2,
        animationSteps : 100,
        animationEasing : "easeOutBounce",
        animateRotate : true,
        animateScale : false,
        legendTemplate : "<ul class=\"<%=name.toLowerCase()%>-legend\"><% for (var i=0; i<segments.length; i++){%><li><span style=\"background-color:<%=segments[i].fillColor%>\"></span><%if(segments[i].label){%><%=segments[i].label%><%}%></li><%}%></ul>",
        responsive: true
    });
    
});

/*
 var ctx3 = document.getElementById("chart3").getContext("2d");
    var data3 = [
        {
            value: 300,
            color:"#F25656",
            highlight: "#FD7A7A",
            label: "Red"
        },
        {
            value: 50,
            color: "#22BAA0",
            highlight: "#36E7C8",
            label: "Green"
        },
        {
            value: 100,
            color: "#F2CA4C",
            highlight: "#FBDB6E",
            label: "Yellow"
        }
    ];
    
    var myPieChart = new Chart(ctx3).Pie(data3,{
        segmentShowStroke : true,
        segmentStrokeColor : "#fff",
        segmentStrokeWidth : 2,
        animationSteps : 100,
        animationEasing : "easeOutBounce",
        animateRotate : true,
        animateScale : false,
        legendTemplate : "<ul class=\"<%=name.toLowerCase()%>-legend\"><% for (var i=0; i<segments.length; i++){%><li><span style=\"background-color:<%=segments[i].fillColor%>\"></span><%if(segments[i].label){%><%=segments[i].label%><%}%></li><%}%></ul>",
        responsive: true
    });
    */
                                        </script>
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
        <script src="assets/plugins/chartsjs/Chart.min.js"></script>
        <script src="assets/js/modern.min.js"></script>



        <script src="assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
        <script src="assets/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.js"></script>
        <script src="assets/plugins/summernote-master/summernote.min.js"></script>
        <script src="assets/js/pages/form-elements.js"></script> 



        <script src="assets/js/pages/charts-chartjs.js"></script>
        
    </body>
</html>