<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "nags.php";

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
        if (isset($_GET['ready'])) 
        {
            $ready = $_GET['ready'];

            if($ready=="1")
            {
             $sql_item = mysqli_query($con, "SELECT * FROM was_read_package p where p.id ='$id_to_delete' and p.shop_id='$UShop'");

            }else
            {
             $sql_item = mysqli_query($con, "SELECT * FROM was_package p where p.id ='$id_to_delete' and p.shop_id='$UShop'");

            }
            $productCount = mysqli_num_rows($sql_item); // count the output amont
                if ($productCount > 0) 
                {
                while($row = mysqli_fetch_array($sql_item)){ 
                 $id = $row["id"];
                 $user_id = $row["user_id"];
                 $shop_id = $row["shop_id"];
                 $design_no = $row["design_no"];
                 $old_designno = $row["old_designno"];
                 $old_nagtitle = $row["old_nagtitle"];
                 $mill_name = $row["mill_name"];
                 $meter = $row["meter"];
                 $type = $row["type"];
                 $quantity = $row["quantity"];
                 $total_qty = $row["total_qty"];
                 $price = $row["price"];
                 $receipt_photo = $row["receipt_photo"];
                 $design_pic = $row["design_pic"];
                 $brand_pic = $row["brand_pic"];
                 $date_time = $row["date_time"];
                 $qty_details = $row["qty_details"];
                 $notes = $row["notes"];
                 $package_status = $row["package_status"];
                 $date = date('Y-m-d H:i:s');
                 


                 $sql = "INSERT INTO was_package_delete (nag_id,user_id,shop_id, design_no,old_designno,old_nagtitle , mill_name, meter, type, quantity,total_qty , price, receipt_photo,design_pic ,brand_pic , date_time,qty_details,notes,package_status,nagtype) VALUES('$id','$uid','$shop_id','$design_no','$old_designno','$old_nagtitle','$mill_name','$meter','$type','$quantity','$total_qty','$price','$receipt_photo','$design_pic','$brand_pic','$date','$qty_details','$notes','$package_status','pack')";

                        if($con->query($sql)===true){
                           $sql = mysqli_query($con,"DELETE FROM was_read_package WHERE id='$id_to_delete' LIMIT 1") or die (mysqli_error($con));

                        }else {
                            echo "$sql".$con->error;
                            echo "Delete Failed please contact developer thanks ! ";exit();

                        }

                    }
                } else {
                   echo "Major problem while deleteing please contact developer thanks ! ";exit();
                }
            // unlink the image from server
            // Remove The Pic -------------------------------------------\
            // chng in 11 november 2017
            if (isset($_GET['picid'])) {
                $id_to_delete = $_GET['picid'];
                if($id_to_delete!="null.jpg")
                {
                        $pictodelete = ("uploads/nags/$id_to_delete");
                if (file_exists($pictodelete)) {
                        unlink($pictodelete);
                    }
                }
            }
             header("location: $locate?filter=ready&show=Delete Sucessfully");exit();
        }else
        {
                $sql_item = mysqli_query($con, "SELECT * FROM was_package p where p.id ='$id_to_delete' and p.shop_id='$UShop'");
                $productCount = mysqli_num_rows($sql_item); // count the output amont
                if ($productCount > 0) 
                {
                    while($row = mysqli_fetch_array($sql_item))
                    { 
                     $id = $row["id"];
                     $user_id = $row["user_id"];
                     $shop_id = $row["shop_id"];
                     $design_no = $row["design_no"];
                     $old_designno = $row["old_designno"];
                     $old_nagtitle = $row["old_nagtitle"];
                     $mill_name = $row["mill_name"];
                     $meter = $row["meter"];
                     $type = $row["type"];
                     $quantity = $row["quantity"];
                     $total_qty = $row["total_qty"];
                     $oldQty = $quantity;
                     $oldTotalQty= $total_qty;
                     $price = $row["price"];
                     $receipt_photo = $row["receipt_photo"];
                     $design_pic = $row["design_pic"];
                     $brand_pic = $row["brand_pic"];
                     $date_time = $row["date_time"];
                     $qty_details = $row["qty_details"];
                     $notes = $row["notes"];
                     $package_status = $row["package_status"];
                     $date = date('Y-m-d H:i:s');
                     


                     $sql = "INSERT INTO was_package_delete (id,user_id,shop_id, design_no,old_designno,old_nagtitle , mill_name, meter, type, quantity,total_qty , price, receipt_photo,design_pic ,brand_pic , date_time,qty_details,notes,package_status,nagtype) VALUES('$id','$uid','$shop_id','$design_no','$old_designno','$old_nagtitle','$mill_name','$meter','$type','$quantity','$total_qty','$price','$receipt_photo','$design_pic','$brand_pic','$date','$qty_details','$notes','$package_status','emb')";

                            if($con->query($sql)===true){
                                     $sql = mysqli_query($con,"DELETE FROM was_package WHERE id='$id_to_delete' LIMIT 1") or die (mysqli_error($con));

                            }else {
                                $sql_item = mysqli_query($con, "SELECT * FROM was_package_delete p where p.id ='$id_to_delete' and p.shop_id='$UShop'");
                                $productCount = mysqli_num_rows($sql_item); // count the output amont
                                if ($productCount > 0) 
                                {
                                    while($row = mysqli_fetch_array($sql_item))
                                    { 
                                         $id = $row["id"];
                                         $quantity = $row["quantity"];
                                         $total_qty = $row["total_qty"]; 
                                         $leftQty = (int)$quantity+(int)$oldQty;
                                         $leftTotalQty = (int)$total_qty+(int)$oldTotalQty;
                                         $sqlUpdate = "UPDATE was_package_delete set quantity='$leftQty',total_qty='$leftTotalQty' where id='$id_to_delete' "; 
                                         $sqlUpdate1 = "UPDATE was_package set package_status='delete' where id='$id_to_delete'"; 
                                        if ($con->query($sqlUpdate) === TRUE && $con->query($sqlUpdate1) === TRUE   ) {
                                        }else{
                                    echo "$sqlUpdate".$con->error;
                                            echo "<br/><br/>".$sqlUpdate;die();

                                        }
                                     }
                                 }else{
                                    echo "$sql_item".$con->error;
                                    echo "<br/><br/> Delete Failed please contact developer thanks ! ";exit();
                                 }
                            }

                    }
                } else {
                   echo "Major problem while deleteing please contact developer thanks ! ";exit();
                }
                // unlink the image from server
                // Remove The Pic -------------------------------------------\
                // chng in 11 november 2017
                if (isset($_GET['picid'])) {
                    $id_to_delete = $_GET['picid'];
                    if($id_to_delete!="null.jpg")
                    {
                            $pictodelete = ("uploads/nags/$id_to_delete");
                    if (file_exists($pictodelete)) {
                            unlink($pictodelete);
                        }
                    }
                }
                 header("location: $locate?filter=notready&show=Delete Sucessfully");exit();
        }
   
}
$createSlip = 0; $deleteType = 0; $page = " Emb Nags "; $deleteok = false;
$WHERE = " AND n.package_status <> 'delete'";
$filterArr = array();
if(isset($_GET['extraFilter'])){
    $filterArr['extraFilter'] = $_GET['extraFilter'];
}
if(isset($_GET['id']))
{
    $id = $_GET['id'];
    $filterArr['id'] = $_GET['id'];
    $Nags_list = "";
    $Query = "SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty, a.id Millid ,n.receipt_photo Drecipt FROM was_package n, was_users u, was_accounts a where n.mill_name=a.id and n.user_id= u.id and n.id='$id' and n.shop_id='$UShop' $WHERE"; 
}else if(isset($_GET['filterday']))
{
    $FilterDay = $_GET['filterday'];
    $FilterYear = $_GET['filteryear'];
    $filterArr['filterday'] = $_GET['filterday'];
    $filterArr['filteryear'] = $_GET['filteryear'];
    $Nags_list = "";
    // $Query = " ";
    $Query ="SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid FROM was_package n, was_users u, was_accounts a where n.date_time > DATE_SUB(NOW(), INTERVAL $FilterDay $FilterYear) and n.mill_name=a.id and n.user_id= u.id and n.shop_id='$UShop'  $WHERE";
}else if(isset($_GET['filter']))
{
    $custom = $_GET['filter'];
    $filterArr['filter'] = $_GET['filter'];
    $filterArr['waiting'] = (isset($_GET['waiting'])) ? $_GET['waiting'] : 0; 
    $Nags_list = "";
    if($custom=="ready")
    {
        if(isset($_GET['start']))
        {
            $filterArr['start'] = $_GET['start'];
               $page = " Packing Nags - 100";
                $deleteType = 1;
                $createSlip = 1;
            $Query = "SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid FROM was_read_package n, was_users u, was_accounts a where n.mill_name=a.id and n.user_id= u.id and n.shop_id='$UShop'  $WHERE ORDER BY n.id DESC LIMIT 100";
        }else
        {
            $page = " Packing Nags ";
                $deleteType = 1;
                $createSlip = 1;
            // $Query = " ";
            $Query = "SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid FROM was_read_package n, was_users u, was_accounts a where n.mill_name=a.id and n.user_id= u.id and n.shop_id='$UShop'  $WHERE";
        }
       
    }else
    {
        if(isset($_GET['start']))
        {
            $filterArr['start'] = $_GET['start'];
              $page = " Embroidery Nags - 100";

            $Query = "SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid FROM was_package n, was_users u, was_accounts a where n.mill_name=a.id and n.user_id= u.id and n.shop_id='$UShop'  $WHERE ORDER BY n.id DESC LIMIT 100";
        }else
        {
           $page = " Embroidery Nags ";
           $Query = "SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid FROM was_package n, was_users u, was_accounts a where n.mill_name=a.id and n.user_id= u.id and n.shop_id='$UShop'  $WHERE";
        }


        
    }
}else if(isset($_GET['filterbyname']))
{
    $custom = $_GET['filterbyname'];
            $filterArr['filterbyname'] = $_GET['filterbyname'];
    $Nags_list = "";
        $Query = "SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid FROM was_package n, was_users u, was_accounts a where n.mill_name=a.id and n.user_id= u.id and n.shop_id='$UShop' and n.mill_name = '$custom'  $WHERE ";
}else if(isset($_GET['type']))
{
            $filterArr['type'] = $_GET['type'];
    $custom = $_GET['type'];
    $Nags_list = "";
    if($custom=='emb')
    {
        $deleteok = true;
        $Query = "SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid 
            FROM was_package_delete n
            INNER JOIN was_users u ON u.id = n.user_id
            LEFT JOIN was_accounts a ON a.id = n.mill_name
            where  n.shop_id='$UShop' and n.nagtype ='$custom'  $WHERE";
    }else if($custom=='pack')
    {
        $deleteok = true;
        $Query = "SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid FROM was_package_delete n, was_users u, was_accounts a where n.mill_name=a.id and n.user_id = u.id and n.shop_id='$UShop' and n.nagtype ='$custom'  $WHERE";
    }else
    {

        $deleteok = false;
        $Query ="SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid FROM was_package n, was_users u, was_accounts a where n.mill_name=a.id and n.user_id = u.id and n.shop_id='$UShop' and n.type ='$custom'  $WHERE";
    }
}
else{

    $Nags_list = "";
    $Query = "SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid FROM was_package n, was_users u, was_accounts a where n.mill_name=a.id and n.user_id = u.id and n.shop_id='$UShop'  $WHERE";
  
}
// echo $Query;die();
 
include('header.php');
?>

            
            <div class="page-inner">
                <div class="page-title">
                    <h3>Nag/Package Details - <? echo $page; ?></h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                                <div class="panel-heading">
                                    <h4 class="panel-title">View All - <? echo $page; ?></h4>
                                     <div class="text-right">
                                    <form action="nags.php?advancedFilter=1">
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
                                    <button type="button" class="btn btn-info m-b-sm" onclick="window.location.href = 'nags.php?extraFilter=on&filter=<?=(isset($filterArr['filter']))?$filterArr['filter']:'ready'?>'">Show All</button>
                                    <button type="button" class="btn btn-warning m-b-sm" onclick="window.location.href = 'nags.php?type=mixkurti'">MixKurti</button>
                                    <button type="button" class="btn btn-success m-b-sm" onclick="window.location.href = 'nags.php?filter=ready'">All Ready For Packing</button>
                                    <button type="button" class="btn btn-success m-b-sm" onclick="window.location.href = 'nags.php?filter=notready'">All Ready for Embroidery</button>
                                    <button type="button" class="btn btn-danger m-b-sm" onclick="window.location.href = 'nags.php?type=emb'">Delete Embroidery</button>
                                    <button type="button" class="btn btn-danger m-b-sm" onclick="window.location.href = 'nags.php?type=pack'">Ready for Embroidery</button>
                                    <button type="button" class="btn btn-info m-b-sm" onclick="window.location.href = 'nags.php?extraFilter=on&filter=notready&waiting=1'">Waiting Embroidery </button>
                                    <button type="button" class="btn btn-info m-b-sm" onclick="window.location.href = 'nags.php?extraFilter=on&filter=ready&waiting=1'">Waiting Packing </button>
                                    <!-- Modal -->
                                               <form id="add-row-form" name="entry1_form" action="add_package.php" method="post" enctype="multipart/form-data">
                                    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                    <h4 class="modal-title" id="myModalLabel">Modal title</h4>
                                                </div>
                                                <div class="modal-body">
                                                       <div class="form-group">
                                            <label class="control-label">Design No</label>
                                           
                                            <input type="text" id="design_no" name="design_no" placeholder="Example:- D-22" class="form-control">
                                                
                                            
                                    </div>
                                    <div class="form-group">
                                            <label class="control-label">Mill Name</label>
                                            <input type="text" id="mill_name" name="mill_name" placeholder="Mill Name" class="form-control"> 
                                    </div>

                                        <div class="form-group col-md-4">
                                            <label for="exampleInputEmail1" class="control-label">Quantity</label>
                                            <input type="number" name="Quantity" class="form-control" id="Quantity" placeholder="Enter Quantity "> 
                                        </div>

                                         <div class="form-group col-md-4">
                                            <label for="exampleInputEmail1" class="control-label">Meter</label>
                                            <input type="number" name="meter" class="form-control" id="meter" placeholder="Enter Meter ">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="exampleInputEmail1" class="control-label">Type</label>
                                            <select class="form-control m-b-sm" id="nag_type" name="nag_type">
                                                <option value="Kurta">
                                                    Kurta
                                                </option>
                                                <option value="three_piece">
                                                    3 Piece
                                                </option>
                                            </select>
                                        </div>
                                       
    <div class="input-group form-group col-md-5">
    <input class="btn-file" type="file" name="fileToUpload" id="fileToUpload">
   

               
            </div>
          

                                             <div class="form-group">
                                  
                                            
                                             </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                                      <input type="submit" value="Add This +" name="submit"  class="btn btn-success btn-addon m-b-sm">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                                    </form>
                                    <div class="table-responsive">
                                        <table id="example" class="display table table-condensed" style="width: 100%; cellspacing: 0;">
                                        <thead>
                                            <tr>
                                                <th id="clickit">No</th>
                                                <th  >Date</th>
                                                <th>Design#</th>
                                                <th>Added By</th>
                                                <th>Mill Name</th>
                                                <th>Quantity</th>
                                                <th>OldDesign</th>
                                                <th>Recipt</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                                <th>No</th>
                                                <th>Date</th>
                                                <th>Design#</th>
                                                <th>Added By</th>
                                                <th>Mill Name</th>
                                                <th>Qty</th>
                                                <th>OldDesign</th>
                                                <th>Recipt</th>
                                            </tr>
                                        </tfoot>
                                        <tbody>
                                           
                                        </tbody>
                                       </table>  
<script type="text/javascript">
 $(document).ready( function () {
    loadData();
       } );

  $(window).load(function(){
   function show_popup(){
      $("#clickit").click();
   };
   window.setTimeout( show_popup, 100 ); // 5 seconds
});
  function loadData(req=0)
  {
    if(req==0)
    {
        var reqFilter = <?=json_encode($filterArr);?>;
    }else{
        var reqFilter = req;

    }
       $('#example').dataTable( {
         "processing": true,
         "retrieve": true,
        "ajax": {
            "url": "app/nags_model.php",
            "type": "GET", 
            data: reqFilter,
        },
        "language": {
              "emptyTable": "Please Wait ... Data Load Ho Rha hey "
            },
        "columns": [
            { "title": "No",             "data": "1" },
           { "title": "Date",           "data": "2" },
           { "title": "Design#",        "data": "3" },
           { "title": "Added BY",       "data": "4" },
           { "title": "Mill Name",      "data": "5" },
           { "title": "Qty",            "data": "6" },
           { "title": "Old Design",     "data": "7" },    
           { "title": "Recipt",         "data": "8" }
        ]
       } );
  }
</script>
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
                                                     var link = "nags.php?yesdelete="+del;
                                                     window.open(link);
                                                    } else {
                                                         txt = "You pressed Cancel!";
                                                    }
                                                }
                                                function delete_ready_nag(del)
                                                {
                                                    var r = confirm("Are you Sure You want To Delete This !");
                                                     if (r == true) {
                                                     var link = "nags.php?yesdelete="+del+"&ready=1";
                                                     window.open(link);
                                                    } else {
                                                         txt = "You pressed Cancel!";
                                                    }
                                                }
                                                function show_nag(show)
                                                {

                                                    
                                                     var link = "show.php?id="+show+"&showt=nags";
                                                     window.open(link);
                                                }
                                                function show_nag_pack(show)
                                                {
                                                    
                                                     var link = "show.php?id="+show+"&showt=packnags";
                                                     window.open(link);
                                                }

                                                function qty_update(show)
                                                {
                                                    
                                                     var link = "nag_qty.php?id="+show+"&showt=nags";
                                                     window.open(link);
                                                }
                                                function qty_update_pack(show)
                                                {
                                                    
                                                     var link = "nag_qty.php?id="+show+"&showt=packnags";
                                                     window.open(link);
                                                }
                                                function shortage_update(show)
                                                {
                                                    
                                                     var link = "nag_shortage.php?id="+show+"&showt=nags";
                                                     window.open(link);
                                                }
                                                function shortage_update_pack(show)
                                                {
                                                    
                                                     var link = "nag_shortage.php?id="+show+"&showt=packnags";
                                                     window.open(link);
                                                }
                                                function story_nag(show)
                                                {
                                                    
                                                     var link = "nag_story.php?id="+show+"&showt=nags";
                                                     window.open(link);
                                                }
                                                 function add_note(show)
                                                {
                                                    
                                                     var link = "notes.php?id="+show+"&showt=nags";
                                                     window.open(link);
                                                }
         </script>


        <script src="assets/js/jquery.min.js"></script>
        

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
        <script src="assets/plugins/datatables/js/jquery.datatables.js"></script>
        <script src="assets/plugins/x-editable/bootstrap3-editable/js/bootstrap-editable.js"></script>
        <script src="assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
        <script src="assets/js/modern.min.js"></script>

        <script src="assets/js/pages/table-data.js"></script>
        
    </body>
</html>