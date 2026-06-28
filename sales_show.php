<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "sales_show.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);


if (isset($_GET['show'])) {
$error = $_GET['show'];
    echo "<script type='text/javascript'>alert('$error!')</script>";

}


// // Delete Item Question to Admin, and Delete Product if they choose
// if (isset($_GET['yesdelete'])) {
//     // remove item from system and delete its picture
//     // delete from database
//     $id_to_delete = $_GET['yesdelete'];
//     $sql = mysqli_query($con,"DELETE FROM was_accounts WHERE id='$id_to_delete' LIMIT 1") or die (mysqli_error($con));
//     // unlink the image from server
//     // Remove The Pic -------------------------------------------
    
//     header("location: $locate"); 
//     exit();
// }

$show_list = "";
if(isset($_GET['id']) and isset($_GET['type'])  and isset($_GET['typefrom']))
{
    $GetId = $_GET['id'];
    $GetType = $_GET['type'];
    $GetTypeFrom = $_GET['typefrom'];
$Pid=$GetId;
 $PDesignNo =0;
  $FilterDay = $_GET['filterday'];
    $FilterYear = $_GET['filteryear'];

    if($GetType=="products")
    {
   $sql = mysqli_query($con, "SELECT i.id Iid,i.invoice_id IinvoiceId,i.item_id IitemId,i.total_items ITotalItems, i.item_rate IitemRate,i.item_quantity IitemQty,i.item_total IitemTotal,i.item_discount IitemDiscount,i.cust_id IcustId,i.cust_name ICustName,i.total_price ITotalPrice,i.date_time IDateTime,i.due_date IDueDate , p.id Pid,p.design_no PDNo,p.quantity Pqty,p.orig_qty POrigQty,p.design_pic PDPic,p.meter PMeter FROM was_invoice i , was_product p where i.date_time > DATE_SUB(NOW(), INTERVAL $FilterDay $FilterYear) and  i.item_id=p.id and i.type='$GetType' AND p.type='$GetTypeFrom' and i.shop_id='$UShop'");
    }else if($GetType=="nags")
    {
           $sql = mysqli_query($con, "SELECT i.id Iid,i.invoice_id IinvoiceId,i.item_id IitemId,i.total_items ITotalItems, i.item_rate IitemRate,i.item_quantity IitemQty,i.item_total IitemTotal,i.item_discount IitemDiscount,i.cust_id IcustId,i.cust_name ICustName,i.total_price ITotalPrice,i.date_time IDateTime,i.due_date IDueDate , p.id Pid,p.design_no PDNo,p.quantity Pqty,p.total_qty POrigQty,p.design_pic PDPic,p.meter PMeter FROM was_invoice i , was_package p where i.date_time > DATE_SUB(NOW(), INTERVAL $FilterDay $FilterYear) and i.item_id=p.id and i.type='$GetType' and p.type='$GetTypeFrom' and i.shop_id='$UShop'"); 
    }

     

}else if(isset($_GET['id']) or isset($_GET['type']))
{
    $GetId = $_GET['id'];
    $GetType = $_GET['type'];
$Pid=$GetId;
 $PDesignNo =0;
  $FilterDay = $_GET['filterday'];
    $FilterYear = $_GET['filteryear'];

    if($GetType=="products")
    {
   $sql = mysqli_query($con, "SELECT i.id Iid,i.invoice_id IinvoiceId,i.item_id IitemId,i.total_items ITotalItems, i.item_rate IitemRate,i.item_quantity IitemQty,i.item_total IitemTotal,i.item_discount IitemDiscount,i.cust_id IcustId,i.cust_name ICustName,i.total_price ITotalPrice,i.date_time IDateTime,i.due_date IDueDate , p.id Pid,p.design_no PDNo,p.quantity Pqty,p.orig_qty POrigQty,p.design_pic PDPic,p.meter PMeter FROM was_invoice i , was_product p where i.date_time > DATE_SUB(NOW(), INTERVAL $FilterDay $FilterYear) and i.item_id=p.id and i.type='$GetType' and p.id='$GetId' and i.shop_id='$UShop'"); 
    }else if($GetType=="nags")
    {
           $sql = mysqli_query($con, "SELECT i.id Iid,i.invoice_id IinvoiceId,i.item_id IitemId,i.total_items ITotalItems, i.item_rate IitemRate,i.item_quantity IitemQty,i.item_total IitemTotal,i.item_discount IitemDiscount,i.cust_id IcustId,i.cust_name ICustName,i.total_price ITotalPrice,i.date_time IDateTime,i.due_date IDueDate , p.id Pid,p.design_no PDNo,p.quantity Pqty,p.total_qty POrigQty,p.design_pic PDPic,p.meter PMeter FROM was_invoice i , was_package p where i.date_time > DATE_SUB(NOW(), INTERVAL $FilterDay $FilterYear) and i.item_id=p.id and i.type='$GetType' and p.id='$GetId' and i.shop_id='$UShop'"); 
    }

     

}
// else{
// $sql = mysqli_query($con, "SELECT * FROM was_accounts a where a.status = 'open' and a.total > 0 and a.shop_id='$UShop'");

// }
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $Sid = $row["Iid"];
             $SInvoiceId = $row["IinvoiceId"];
             $StotalItems = $row["ITotalItems"];
             $Sitemid = $row["IitemId"];
             $Sitemrate = $row["IitemRate"];
             $SitemQty = $row["IitemQty"];
             $SitemTotal = $row["IitemTotal"];
             $SitemDiscount = $row["IitemDiscount"];
             
             $ScustId = $row["IcustId"];
             $ScustName = $row["ICustName"];

             $SdateTime = $row["IDateTime"];
             $SdueDate = $row["IDueDate"];
             
             $Pid = $row["Pid"];
             $PDesignNo = $row["PDNo"];
             $PQuantity = $row["Pqty"];
             $PorignalQty = $row["POrigQty"];
             $PDesignPic = $row["PDPic"];
             $PMeter = $row["PMeter"];

             $time = strtotime($SdateTime);
             $Dt = date("d-m-y g:i A", $time);

             $timedue = strtotime($SdueDate);
             $DtDue = date("d-m-y g:i A", $timedue);

             if($GetType=='products')
             {
             	$PDesignPic="uploads/products/$PDesignPic";
             }else
             {
             	$PDesignPic="uploads/nags/$PDesignPic";
             }


 if(isset($GetTypeFrom))
 {
 $sqlTotalSale = mysqli_query($con, "SELECT sum(i.item_quantity) as total, sum(i.item_total) as TotalPrice  FROM was_invoice i, was_product p where i.date_time > DATE_SUB(NOW(), INTERVAL $FilterDay $FilterYear) and i.item_id=p.id and i.type='$GetType' AND p.type='$GetTypeFrom' and p.shop_id='$UShop'");
 }else
 {
     $sqlTotalSale = mysqli_query($con, "SELECT sum(item_quantity) as total, sum(item_total) as TotalPrice FROM was_invoice where date_time > DATE_SUB(NOW(), INTERVAL $FilterDay $FilterYear) and item_id='$Sitemid' and type='$GetType' and shop_id='$UShop'");
 }
 $productCount = mysqli_num_rows($sqlTotalSale); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sqlTotalSale)){ 
             $Total = $row["total"];
             $TotalPrice = $row["TotalPrice"];
         }
     }

     if(isset($GetTypeFrom))
     {
        $text = "<a href='show.php?id=$Pid&showt=product' target='_blank' class='btn btn-primary'>($GetTypeFrom - $PDesignNo )</a> - <a href='invoice_show.php?id=$SInvoiceId&type=producs' class='btn btn-success' title='Click to See Detials' target='_blank'>$SInvoiceId</a> To <a href='acc_data.php?id=$ScustId' class='btn btn-info' title='Click to See Detials' target='_blank'>$ScustName</a>";
        $PDesignNo = $GetTypeFrom;
     }else
     {
        $text = "  <a href='invoice_show.php?id=$SInvoiceId&type=producs' class='btn btn-success' title='Click to See Detials' target='_blank'>$SInvoiceId</a> To <a href='acc_data.php?id=$ScustId' class='btn btn-info' title='Click to See Detials' target='_blank'>$ScustName</a>";

     }

            if($GetType=="products")
            {
                 $show_list .= "<tr>
                                                <td>$Dt</td>
                                                <td>$text</td>
                                                <td>$SitemQty</td>
                                                <td>$Sitemrate</td>
                                                <td class='text-danger'> $SitemTotal</td>
                                                <td>  <button class='btn btn-info m-b-sm'><i class='fa fa-money'></i> $TotalPrice .00 Rs</button> </td>
                                            </tr>";

            }else
            {
                 if(isset($GetTypeFrom))
                 {
                    $sqlTotalSale = mysqli_query($con, "SELECT i.item_rate as total,p.design_no as id FROM was_invoice i, was_package p where i.item_id=p.id and i.type='$GetType' AND p.type='$GetTypeFrom' and p.shop_id='$UShop'");

                 }else
                 {
                    $sqlTotalSale = mysqli_query($con, "SELECT i.item_rate as total,p.design_no as id FROM was_invoice i, was_package p where i.item_id=p.id and i.type='$GetType'   and p.shop_id='$UShop'");
                 }
                     $Total = 0;
                     $productCount = mysqli_num_rows($sqlTotalSale); // count the output amount
                    if ($productCount > 0) {
                        while($row = mysqli_fetch_array($sqlTotalSale)){ 
                                 $IitemRate = $row["total"];
                                 $Itemid = $row["id"];
                                 $Total += $IitemRate;
                                 // echo $Total." - $Itemid<hr/>";



                             }
                         }else
                         {
                            $Total=0;
                         }

                 $show_list .= "<tr>
                                                <td>$Dt</td>
                                                <td>$text</td>
                                                <td>$SitemQty</td>
                                                <td>$Sitemrate</td>
                                                <td class='text-danger'> $SitemTotal</td>
                                                <td>  <button class='btn btn-info m-b-sm'><i class='fa fa-money'></i> $Total Mtr</button> </td>
                                            </tr>";
            }
    }
} else {
    $show_list = "You have no Shop! Yet Please Add One";
}

include('header.php');
?>

            
            <div class="page-inner">
                <div class="page-title">
                    <h3>Sales of <a href='show.php?id=<? echo $Pid; ?>&showt=<? echo $GetType; ?>' target='_blank'><? echo $PDesignNo ?></a> </h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                                <div class="panel-heading">
                                    <h4 class="panel-title">Sales Data Of Design # : <a href='show.php?id=<? echo $Pid; ?>&showt=<? echo $GetType; ?>' target='_blank'><? echo $PDesignNo ?> </a><span class='text-info'>Total Qty Sold = <? echo $Total; ?></span></h4>
                                     <div class="text-right">
                                    <form action="<? echo $locate ?>?id=<? echo $GetId; ?>&type=<? echo $GetType; ?>&advancedFilter=1">
                                    <select  id="id" name="id" class="hidden">
                                        <option value="<? echo $Pid; ?>"></option>
                                    </select>

                                    <select  id="type" name="type" class="hidden">
                                        <option value="products"></option>
                                    </select>

                                        <select  id="filterday" name="filterday">
                                        <option value="1">
                                            1
                                        </option> <option value="2">
                                            2
                                        </option> <option value="3">
                                            3
                                        </option> <option value="4">
                                            4
                                        </option> <option value="5">
                                            5
                                        </option> <option value="6">
                                            6
                                        </option>  <option value="7">
                                            7
                                        </option>  <option value="8">
                                            8
                                        </option> <option value="9">
                                            9
                                             </option>
                                    </select>
                                    -
                                    <select id="filteryear" name="filteryear">
                                        <option value="day">
                                            Day
                                        </option>
                                        <option value="week">
                                            Week
                                        </option>
                                        <option value="month">
                                            Month
                                        </option>
                                        <option value="year">
                                            Year
                                        </option>
                                    </select>
                                    <button class="btn btn-info" type="submit">Search</button>

                                    </form>
                                    </div>
                                </div>
                                <div class="panel-body">
                               <!--     <button type="button" class="btn btn-success m-b-sm" data-toggle="modal" data-target="#myModal">Add New Nag</button> -->
                                    <!-- Modal -->
                                   
                                      
                                    <div class="table-responsive">
<script type="text/javascript">
 

  $(window).load(function(){
   function show_popup(){
      $("#clickit").click();
   };
   window.setTimeout( show_popup, 500 ); // 5 seconds
})
</script>
                                        <table id="example" class="display table table-condensed" style="width: 100%; cellspacing: 0;">
                                        <thead>
                                            <tr>
                                                <th id="clickit">Date</th>
                                                <th>Invoice#</th>
                                                <th>Order Qty</th>
                                                <th>Qty Rate</th>
                                                <th>Sale</th>
                                                <th>Revenue Till <? echo "$FilterDay - $FilterYear"; ?> </th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                                <th>Date</th>
                                               <th>Invoice#</th>
                                                <th>Order Qty</th>
                                                <th>Qty Rate</th>
                                                <th>Sale</th>
                                                <th>Revenue Till <? echo "$FilterDay - $FilterYear"; ?> </th>
                                            </tr>
                                        </tfoot>
                                        <tbody>
                                            <?php echo $show_list; ?>
                                           
                                        </tbody>
                                       </table>  
                                    </div>
                                </div>
                            </div>

                            </div>

                            </div>
                       
                        
                    </div><!-- Row -->
                </div><!-- Main Wrapper -->
                <div class="page-footer">
                    <p class="no-s">2017 &copy; Developed by WeareSpecialists.</p>
                </div>
            </div><!-- Page Inner -->
        </main><!-- Page Content -->
        <nav class="cd-nav-container" id="cd-nav">
            <header>
                <h3>Navigation</h3>
                <a href="#0" class="cd-close-nav">Close</a>
            </header>
            <? include("footer_nav.php"); ?>
           
        </nav>
        <div class="cd-overlay"></div>


         <script type="text/javascript">
                                                function delete_nag(del)
                                                {
                                                    var r = confirm("Are you Sure You want To Delete This !");
                                                     if (r == true) {
                                                     window.location.href = "accounts.php?yesdelete="+del;
                                                    } else {
                                                         txt = "You pressed Cancel!";
                                                    }
                                                }
                                                function show_nag(show)
                                                {
                                                    
                                                     window.location.href = "acc_data.php?id="+show+"&showt=shop";
                                                }
                                                function edit_shop(show)
                                                {
                                                    
                                                     window.location.href = "add_account.php?updateid="+show;
                                                }
                                                  function add_note(show)
                                                {
                                                    
                                                     window.location.href = "notes.php?id="+show+"&showt=accounts";
                                                }
                                                 function add_data(show)
                                                {
                                                    
                                                     window.location.href = "add_acc_data.php?id="+show+"&showt=accounts";
                                                }
         </script>

<!-- <script type="text/javascript">
  jQuery(function(){
   jQuery('#filldetails').click();
});

  function chng()
  {
elms=document.getElementById("mm");
at =elms.getAttribute("aria-sort");

if(at="ascending"){
      elms.setAttribute("aria-sort")="descending"; alert(at); 
}

             if ( document.getElementById("mm").classList.contains('sorting_asc') )
             {
                document.getElementById("mm").classList.remove('sorting_asc');
                document.getElementById("mm").classList.add('sorting_desc');

             }


  }
</script> -->
        <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
        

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
        <script src="assets/plugins/jquery-mockjax-master/jquery.mockjax.js"></script>
        <script src="assets/plugins/moment/moment.js"></script>
        <script src="assets/plugins/datatables/js/jquery.datatables.min.js"></script>
        <script src="assets/plugins/x-editable/bootstrap3-editable/js/bootstrap-editable.js"></script>
        <script src="assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
        <script src="assets/js/modern.min.js"></script>

        <script src="assets/js/pages/table-data.js"></script>
        
    </body>
</html>