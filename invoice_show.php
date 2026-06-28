<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "invoice_show.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);


if (isset($_GET['show'])) {
$error = $_GET['show'];
    echo "<script type='text/javascript'>alert('$error!')</script>";

}


// Delete Item Question to Admin, and Delete Product if they choose
if (isset($_GET['yesdelete'])) {
    // remove item from system and delete its picture
    // delete from database
    $id_to_delete = $_GET['yesdelete'];
    $sql = mysqli_query($con,"DELETE FROM was_invoice WHERE id='$id_to_delete' LIMIT 1") or die (mysqli_error($con));
    // unlink the image from server
    // Remove The Pic -------------------------------------------
    
    header("location: $locate"); 
    exit();
}
//$sql = mysqli_query($con, "SELECT * FROM was_invoice a where a.date_time like '2017-08-19%' and a.account_id = '$targetId'  and a.shop_id='$UShop'");

$Name = "Nothing Found";
$show_list = "";
if(isset($_GET['id']))
{
    $targetId = $_GET['id'];
$sql = mysqli_query($con, "SELECT * FROM was_invoice a where a.invoice_id = '$targetId' and a.shop_id='$UShop' ORDER BY a.id ASC");

}else if(isset($_GET['filterday']))
{
    $FilterDay = $_GET['filterday'];
    $FilterYear = $_GET['filteryear'];
    $targetId = $_GET['filterid'];
    $sql = mysqli_query($con, "SELECT * FROM was_invoice a where a.date_time > DATE_SUB(NOW(), INTERVAL $FilterDay $FilterYear) and a.account_id = '$targetId' and a.shop_id='$UShop' ORDER BY a.date_time ASC");
}else if(isset($_GET['filterdate']))
{
    $FilterDate = $_GET['filterdate'];
     $day = mysqli_real_escape_string($con, $_POST['day']);
    $month = mysqli_real_escape_string($con, $_POST['month']);
    $year = mysqli_real_escape_string($con, $_POST['year']);

    $FilterDate = $year."-".$month."-".$day ; 

    $targetId = $_GET['filterid'];
    $sql = mysqli_query($con, "SELECT * FROM was_invoice a where a.date_time like '$FilterDate%' and a.account_id = '$targetId'  and a.shop_id='$UShop' ORDER BY a.date_time ASC");
}else{
    header("location: accounts.php?show=Account is not selected please select account");
    exit();
}

   
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $Sid = $row["id"];
             $SInvoiceId = $row["invoice_id"];
             $SinvoiceType = $row["type"];
             $SitemName = $row["item_name"];
             $StotalItems = $row["total_items"];
             $Sitemid = $row["item_id"];
             $Sitemrate = $row["item_rate"];
             $SitemQty = $row["item_quantity"];
             $SitemTotal = $row["item_total"];
             $SitemDiscount = $row["item_discount"];
             $StotalPrice = $row["total_price"];
             $StotalDiscount = $row["total_discount"];
             $SpayAmount = $row["pay_amount"];
             $SamountToPay = $row["amount_to_pay"];
             $ScustId = $row["cust_id"];
             $ScustName = $row["cust_name"];
             $SsubTotal = $row["sub_total"];
             $Sstatus = $row["status"];
             $SdateTime = $row["date_time"];
             $SdueDate = $row["due_date"];
             $Snotes = $row["notes"];
             $Suserid = $row["user_id"];
             $SshopId = $row["shop_id"];
             $SuserName = $row["cust_name"];
             $SshopName = $row["shop_name"];
             $SpandiName = $row["pandi_name"];

             $time = strtotime($SdateTime);
             $SCurrentDate = date("d-m-y", $time);

             $stime = strtotime($SdueDate);
             $SCurrentDueDate = date("d-m-y", $stime);
 $show = $_GET['type'];

             if($Sstatus=='paid')
             {
             $StatusPic = "<img src='uploads/paid.png' width='50%' >";

             }else 
             {
             $StatusPic = " ";
             }
                $itemshow ="  <td>$Sitemrate (PKR) </td>  <td>$SitemTotal (PKR) </td>";

             if($show=="producs")
             {
                $link="show.php?id=$Sitemid&showt=product";

             }else if($show=="nags")
             {
                $link="show.php?id=$Sitemid&showt=nags";

             }else if($show=="wapsi_bill")
             {
                $link="wapsi.php?id=$Sitemid&showt=nags";

             }else if($show=="return-product")
             {
                $link="show.php?id=$Sitemid&showt=product";

             }else if($show=="return-nags")
             {
                $link="show.php?id=$Sitemid&showt=nags";

             }

             $show_list .= "<tr>
                                                        <td><a href='$link' >$SitemName </a></td>
                                                        <td class='itemqtylist'>$SitemQty</td>
                                                      $itemshow
                                                    </tr>";
    }
} else {
    $show_list = "There is not Data Found ";
}

include('header.php');
?>
<style type="text/css">
  .page-horizontal-bar.page-sidebar-fixed.page-header-fixed .page-inner{
padding: 25px 0 50px;
  }
</style>
            
            <div class="page-inner">
               
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                                <div class="panel-heading">
                                   
                                    
                                </div>
                                <?  $show = $_GET['type'];
                                 if($show=="producs" || $show=="return-product")
                                {?>
                            <div class="panel-body">
                                    <div class="row">
                                        <div class="col-md-4 pull-left">
                                            <h2 class="m-b-md"><b><? echo $Shop_Name; ?></b></h2>
                                            
                                                <table class="table table-bordered form_table ">
                                            <thead>
                                            <tr>
                                            <th><strong>Party Name</strong></th>  
                                            <th><strong>Pandi : </strong></th> 
                                            </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <th><a href="<?=($SinvoiceType == "ProductBill")?'comp_data':'acc_data'?>.php?id=<? echo $ScustId; ?>" title='Click to Show ' target="_blank"><? echo $SuserName; ?></a>  </th>
                                                    <th><? echo $SpandiName; ?></th>
                                                </tr>
                                            </tbody>
                                            </table>
                                           
                                        </div>
                                        <div class="col-md-4 pull-right">
                                            <h1>INVOICE</h1>
                                            <table class="table table-bordered form_table ">
                                            <thead>
                                            <tr>
                                                <th>Issue Date</th>
                                                <th>Invoice #</th>
                                                <!-- <th>Due Date</th> -->
                                            </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <th><? echo $SCurrentDate; ?></th>
                                                    <th><? echo $SInvoiceId; ?></th>
                                                    <!-- <th><? echo $SCurrentDueDate; ?></th> -->
                                                </tr>
                                            </tbody>
                                            </table>
                                        </div>
                          
                                        <div class="col-md-12">
                                            <table class="table table-striped">
                                            <colgroup>
                                        <col class="col-md-4">
                                        <col class="col-md-2">
                                        <col class="col-md-2">
                                        <col class="col-md-2">
                                        <col class="col-md-2">

                                    </colgroup>
                                                <thead>
                                                    <tr>
                                                        <th>Item </th>
                                                        <th>Quantity</th>
                                                        <th>Rate</th>
                                                        <th>Amount(Rs)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    
                                                    <?php echo $show_list; ?>
                                                </tbody>
                                            </table>
                                            
                                        </div>
                                     <div class="col-md-12 col-xs-12 col-sm-12">
                                           <div class="col-md-6 col-xs-6 col-sm-6">
                                            <p onclick="CalculateTotalNoOfItemS();" style="font-size: 20px;"> <u><b> Total No Of Items : </b> </u><span id='totalnoofitems'></span> </p>

                                           </div>
                                           <div class="col-md-6 col-xs-6 col-sm-6">
                                            <p style="font-size: 20px;">  <u><b> Total No Of Qty : </b></u> <span id='totalnoofqty'></span> </p>

                                           </div>
                          </div>
                                       <div class="col-md-12">
                                       <table class="table table-striped">
                                    <colgroup>
                                        <col class="col-md-4">
                                        <col class="col-md-8">
                                       

                                    </colgroup>
                                        
                                        <tbody>
                                         <tr >
                                             <th ><h3>Thank you !</h3>
                                            <p><? echo $Snotes; ?>.</p>
                                            </th>
                                             <th>
                                             <div class="text-right">
                                             <div class="col-md-3 col-xs-3 col-sm-3">
                                             <h4 class="no-m m-t-sm">Subtotal (PKR) <hr/>
                                                <? echo $SsubTotal; ?>.00</h4>
                                             </div>
                                             <div class="col-md-3 col-xs-3 col-sm-3">
                                             <h4 class="no-m m-t-sm text-info">Discount (PKR) <hr/>
                                                <? echo $StotalDiscount; ?>.00</h4>
                                             </div>
                                             <div class="col-md-3 col-xs-3 col-sm-3 text-success">
                                             <h4 class="no-m m-t-sm">Pay Amount (PKR) <hr/>
                                                <? echo $SpayAmount; ?>.00</h4>
                                             </div>
                                             <div class="col-md-3 col-xs-3 col-sm-3">
                                             <h4 class="no-m m-t-sm text-danger">Baqaya (PKR) <hr/>
                                                <? echo $SamountToPay; ?>.00 </h4>
                                             </div>

                                               
                                                </div>
                                             </th>
                                         </tr>  
                                               
                                                                         </tbody>
                                    </table>
                                        
 <button type="button" class="btn btn-default hidden-print" onclick="window.print();"><i class="fa fa-print"></i> Print</button>
                                        </div>

                                    </div><!--row-->
                                </div>
                                <?
                                }else if($show=="nags" || $show=="return-nags" || $show=="wapsi_bill")
                                { ?>
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-md-4 pull-left">
                                            <h2 class="m-b-md"><b><? echo $Shop_Name; ?></b></h2>
                                            
                                                <table class="table table-bordered form_table ">
                                            <thead>
                                            <tr>
                                            <th><strong>Party Name</strong></th>  
                                            <th><strong>Pandi : </strong></th> 
                                            </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <th><a href="acc_data.php?id=<? echo $ScustId; ?>" title='Click to Show ' target="_blank"><? echo $SuserName; ?></a>  </th>
                                                    <th><? echo $SpandiName; ?></th>
                                                </tr>
                                            </tbody>
                                            </table>
                                           
                                        </div>
                                        <div class="col-md-4 pull-right">
                                            <h1>INVOICE</h1>
                                            <table class="table table-bordered form_table ">
                                            <thead>
                                            <tr>
                                            <th>Issue Date</th>
                                            <th>Invoice #</th>
                                            <!-- <th>Due Date</th> -->
                                            </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <th><? echo $SCurrentDate; ?></th>
                                                    <th><? echo $SInvoiceId; ?></th>
                                                    <!-- <th><? echo $SCurrentDueDate; ?></th> -->
                                                </tr>
                                            </tbody>
                                            </table>
                                        </div>
                       <div class="col-md-12">
                                           <div class="col-md-6">
                                            <p onclick="CalculateTotalNoOfItemS();" style="font-size: 20px;"> <u><b> Total No Of Items : </b> </u><span id='totalnoofitems'></span> </p>

                                           </div>
                                           <div class="col-md-6">
                                            <p style="font-size: 20px;">  <u><b> Total No Of Qty : </b></u> <span id='totalnoofqty'></span> </p>

                                           </div>
                          </div>
                                        <div class="col-md-12">
                                            <table class="table table-striped">
                                            <colgroup>
                                        <col class="col-md-4">
                                        <col class="col-md-2">
                                        <col class="col-md-2">
                                        <col class="col-md-2">
                                        <col class="col-md-2">

                                    </colgroup>
                                                <thead>
                                                    <tr>
                                                        <th>Item </th>
                                                        <th>Quantity</th>
                                                        <th>Meter</th>
                                                        <th>Amount(Rs)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    
                                                    <?php echo $show_list; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        
                                       <div class="col-md-12">
                                       <table class="table table-striped">
                                    <colgroup>
                                        <col class="col-md-6">
                                        <col class="col-md-6">
                                       

                                    </colgroup>
                                        
                                        <tbody>
                                         <tr >
                                             <th ><h3>Thank you !</h3>
                                            <p><? echo $Snotes; ?>.</p>
                                            </th>
                                             <th>
                                             <!-- <div class="text-right">
                                                <h4 class="no-m m-t-sm">Subtotal (PKR) </h4>
                                                <h2 class="no-m"><? echo $SsubTotal; ?>.00</h2>
                                               |
                                                <h4 class="no-m m-t-sm">Discount (PKR) </h4>
                                                <h2 class="no-m"><? echo $StotalDiscount; ?>.00</h2>
                                               |
                                                <h4 class="no-m m-t-sm">Total Amount (PKR) </h4>
                                                <h2 class="no-m"><? echo $SitemTotal; ?>.00</h2>
                                                |
                                                <h4 class="no-m m-t-md text-success">Pay Amount (PKR) </h4>
                                                <h1 class="no-m text-success"><? echo $SpayAmount; ?>.00</h1>
                                               |
                                                <h4 class="no-m m-t-sm">Amount to Pay ( Baqaya ) (PKR) </h4>
                                                <h2 class="no-m text-danger"><? echo $SamountToPay; ?>.00</h2>
                                                </div> -->
                                                 <div class="text-right">
                                             <div class="col-md-3">
                                             <h4 class="no-m m-t-sm">Subtotal (PKR) <hr/>
                                                <? echo $SsubTotal; ?>.00</h4>
                                             </div>
                                             <div class="col-md-3">
                                             <h4 class="no-m m-t-sm text-info">Discount (PKR) <hr/>
                                                <? echo $StotalDiscount; ?>.00</h4>
                                             </div>
                                             <div class="col-md-3 text-success">
                                             <h4 class="no-m m-t-sm">Pay Amount (PKR) <hr/>
                                                <? echo $SpayAmount; ?>.00</h4>
                                             </div>
                                             <div class="col-md-3">
                                             <h4 class="no-m m-t-sm text-danger">Baqaya (PKR) <hr/>
                                                <? echo $SamountToPay; ?>.00 </h4>
                                             </div>

                                               
                                                </div>
                                             </th>
                                         </tr>  
                                               
                                                                         </tbody>
                                    </table>
                                        

                                        </div>

                                    </div><!--row-->
                                </div>
                                <?
                                }else if($show=="wapsi_bill")
                                { ?>
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-md-4 pull-left">
                                            <h2 class="m-b-md"><b><? echo $Shop_Name; ?></b></h2>
                                            
                                                <table class="table table-bordered form_table ">
                                            <thead>
                                            <tr>
                                            <th><strong>Party Name</strong></th>  
                                            <th><strong>Pandi : </strong></th> 
                                            </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <th><a href="comp_data.php?id=<? echo $ScustId; ?>" title='Click to Show ' target="_blank"><? echo $SuserName; ?></a>  </th>
                                                    <th><? echo $SpandiName; ?></th>
                                                </tr>
                                            </tbody>
                                            </table>
                                           
                                        </div>
                                        <div class="col-md-4 pull-right">
                                            <h1>Wapsi Bill</h1>
                                            <table class="table table-bordered form_table ">
                                            <thead>
                                            <tr>
                                            <th>Issue Date</th>
                                            <th>Wapsi-Bill #</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <th><? echo $SCurrentDate; ?></th>
                                                    <th><? echo $SInvoiceId; ?></th>
                                                </tr>
                                            </tbody>
                                            </table>
                                        </div>
                       <div class="col-md-12">
                                           <div class="col-md-6">
                                            <p onclick="CalculateTotalNoOfItemS();" style="font-size: 20px;"> <u><b> Total No Of Items : </b> </u><span id='totalnoofitems'></span> </p>

                                           </div>
                                           <div class="col-md-6">
                                            <p style="font-size: 20px;">  <u><b> Total No Of Qty : </b></u> <span id='totalnoofqty'></span> </p>

                                           </div>
                          </div>           
                                        <div class="col-md-12">
                                            <table class="table table-striped">
                                            <colgroup>
                                        <col class="col-md-4">
                                        <col class="col-md-3">
                                        <col class="col-md-3">
                                        <col class="col-md-2">

                                    </colgroup>
                                                <thead>
                                                    <tr>
                                                        <th>Item </th>
                                                        <th>Quantity</th>
                                                        <th>Meter | Rate</th>
                                                        <th>Total</th>
                                                       
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    
                                                    <?php echo $show_list; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                      <div class="col-md-12">
                                       <table class="table table-striped">
                                    <colgroup>
                                        <col class="col-md-6">
                                        <col class="col-md-6">
                                       

                                    </colgroup>
                                        
                                        <tbody>
                                         <tr >
                                             <th ><h3>Thank you !</h3>
                                            <p><? echo $Snotes; ?>.</p>
                                            </th>
                                             <th>
                                             <!-- <div class="text-right">
                                                <h4 class="no-m m-t-sm">Subtotal (PKR) </h4>
                                                <h2 class="no-m"><? echo $SsubTotal; ?>.00</h2>
                                               |
                                                <h4 class="no-m m-t-sm">Discount (PKR) </h4>
                                                <h2 class="no-m"><? echo $StotalDiscount; ?>.00</h2>
                                               |
                                                <h4 class="no-m m-t-sm">Total Amount (PKR) </h4>
                                                <h2 class="no-m"><? echo $SitemTotal; ?>.00</h2>
                                                |
                                                <h4 class="no-m m-t-md text-success">Pay Amount (PKR) </h4>
                                                <h1 class="no-m text-success"><? echo $SpayAmount; ?>.00</h1>
                                               |
                                                <h4 class="no-m m-t-sm">Amount to Pay ( Baqaya ) (PKR) </h4>
                                                <h2 class="no-m text-danger"><? echo $SamountToPay; ?>.00</h2>
                                                </div> -->
                                                 <div class="text-right">
                                             <div class="col-md-3">
                                             <h4 class="no-m m-t-sm">Subtotal (PKR) <hr/>
                                                <? echo $SsubTotal; ?>.00</h4>
                                             </div>
                                             <div class="col-md-3">
                                             <h4 class="no-m m-t-sm text-info">Discount (PKR) <hr/>
                                                <? echo $StotalDiscount; ?>.00</h4>
                                             </div>
                                             <div class="col-md-3 text-success">
                                             <h4 class="no-m m-t-sm">Pay Amount (PKR) <hr/>
                                                <? echo $SpayAmount; ?>.00</h4>
                                             </div>
                                             <div class="col-md-3">
                                             <h4 class="no-m m-t-sm text-danger">Baqaya (PKR) <hr/>
                                                <? echo $SamountToPay; ?>.00 </h4>
                                             </div>

                                               
                                                </div>
                                             </th>
                                         </tr>  
                                               
                                                                         </tbody>
                                    </table>
                                        

                                        </div>

                                    </div><!--row-->
                                </div>
                                <?
                                }
                                ?>

                                            <button type="button" class="btn btn-default hidden-print" onclick="window.print();"><i class="fa fa-print"></i> Print</button>
                            </div>

                            </div>

                            </div>
                       
                        
                    </div><!-- Row -->
                </div><!-- Main Wrapper -->
                <div class="page-footer">
                  <? include("footer.php"); ?>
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
                                                    
                                                     window.location.href = "show_account.php?id="+show+"&showt=shop";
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
          function CalculateTotalNoOfItemS()
           {
            var elmsNo = document.querySelectorAll("[class='itemqtylist']");
            var elmsNoQty = document.querySelectorAll("[class='itemqtylist']");
             var total_no_of_items = document.getElementById("totalnoofitems");
             var total_no_of_qty = document.getElementById("totalnoofqty");
             var totalQty=0;
            for(var i=0; i<elmsNoQty.length; i++)
            {
            totalQty += +elmsNoQty[i].innerHTML;
              
            }
            var total = (elmsNoQty.length);
            total_no_of_items.innerHTML =  total ;
            total_no_of_qty.innerHTML =  totalQty ;

           }
         </script>
<script type="text/javascript">
  jQuery(function(){
   CalculateTotalNoOfItemS();
 });
</script>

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