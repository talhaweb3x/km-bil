<?php
include('../connect_to_mysql.php') ;
include('../session.php');

$createSlip = 0; $deleteType = 0; $page = " Emb Nags "; $deleteok = $isShowNagQtyDetails    = false;
$WHERE = " AND n.package_status <> 'delete'";
if(isset($_GET['extraFilter'])){
    $isShowNagQtyDetails = true;
}
if(isset($_GET['id']))
{
    $id = $_GET['id'];
    $Nags_list = "";
    $Query = "SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty, a.id Millid ,n.receipt_photo Drecipt 
    FROM was_package n
    LEFT JOIN was_users u ON n.user_id= u.id
    LEFT JOIN was_accounts a ON n.mill_name=a.id
    where   n.id='$id' and n.shop_id='$UShop' $WHERE"; 
}else if(isset($_GET['filterday']))
{
    $FilterDay = $_GET['filterday'];
    $FilterYear = $_GET['filteryear'];
    $Nags_list = "";
    // $Query = " ";
    $Query ="SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid 
    FROM was_package n 
    LEFT JOIN was_users u ON n.user_id= u.id
    LEFT JOIN was_accounts a ON n.mill_name=a.id
    where n.date_time > DATE_SUB(NOW(), INTERVAL $FilterDay $FilterYear) and n.shop_id='$UShop'  $WHERE";
}else if(isset($_GET['filter']))
{
    $custom = $_GET['filter'];
    $waiting = (isset($_GET['waiting'])) ? $_GET['waiting'] : 0;
    $Nags_list = "";
    if($custom=="ready")
    {
        if(isset($_GET['start']))
        {
               $page = " Packing Nags - 100";
                $deleteType = 1;
                $createSlip = 1;
            $Query = "SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid 
            FROM was_read_package n
            LEFT JOIN was_users u ON n.user_id= u.id
            LEFT JOIN was_accounts a ON n.mill_name=a.id
            where n.shop_id='$UShop'  $WHERE ORDER BY n.id DESC LIMIT 100";
        }else if($waiting == "1")
        {
            $Query ="SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid 
            FROM was_read_package n 
            LEFT JOIN was_users u ON n.user_id= u.id
            LEFT JOIN was_accounts a ON n.mill_name=a.id
            JOIN nag_qty_details nqd ON n.id = nqd.nag_id
            where  n.shop_id='$UShop'  AND nqd.status  = 'active' AND nqd.qty_left <> '0' and nqd.slip_for='embroidery' $WHERE";
            $isShowNagQtyDetails = true;
        }else
        {
            $page = " Packing Nags ";
                $deleteType = 1;
                $createSlip = 1;
            // $Query = " ";
            $Query = "SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid FROM was_read_package n
            LEFT JOIN was_users u ON n.user_id= u.id
            LEFT JOIN was_accounts a ON n.mill_name=a.id
            where n.shop_id='$UShop'  $WHERE";
        }
       
    }else
    {
        if(isset($_GET['start']))
        {
              $page = " Embroidery Nags - 100";

            $Query = "SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid 
            FROM was_package n 
            LEFT JOIN was_users u ON n.user_id= u.id
            LEFT JOIN was_accounts a ON n.mill_name=a.id
            where n.shop_id='$UShop'  $WHERE ORDER BY n.id DESC LIMIT 100";
        }else if($waiting == "1")
        {
            $Query ="SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid 
            FROM was_package n 
            LEFT JOIN was_users u ON n.user_id= u.id
            LEFT JOIN was_accounts a ON n.mill_name=a.id
            JOIN nag_qty_details nqd ON n.id = nqd.nag_id 
            where  n.shop_id='$UShop' AND nqd.status  = 'active'  AND nqd.qty_left <> '0' and nqd.slip_for='embroidery' $WHERE";
            $isShowNagQtyDetails = true;
        }else
        {
           $page = " Embroidery Nags ";
           $Query = "SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid 
           FROM was_package n 
            LEFT JOIN was_users u ON n.user_id= u.id
            LEFT JOIN was_accounts a ON n.mill_name=a.id
            where n.shop_id='$UShop'  $WHERE";
        }


        
    }
}else if(isset($_GET['filterbyname']))
{
    $custom = $_GET['filterbyname'];
    $Nags_list = "";
        $Query = "SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid 
        FROM was_package n 
        LEFT JOIN was_users u ON n.user_id= u.id
        LEFT JOIN was_accounts a ON n.mill_name=a.id
        where  n.shop_id='$UShop' and n.mill_name = '$custom'  $WHERE ";
}else if(isset($_GET['type']))
{
    $custom = $_GET['type'];
    $Nags_list = "";
    if($custom=='emb')
    {
        $deleteok = true;
        $Query = "SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid 
            FROM was_package_delete n
            INNER JOIN was_users u ON n.user_id= u.id
            LEFT JOIN was_accounts a ON n.mill_name=a.id
            where  n.shop_id='$UShop' and n.nagtype ='$custom'  $WHERE";
    }else if($custom=='pack')
    {
        $deleteok = true;
        $Query = "SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid 
        FROM was_package_delete n 
        LEFT JOIN was_users u ON n.user_id= u.id
        LEFT JOIN was_accounts a ON n.mill_name=a.id
        where n.shop_id='$UShop' and n.nagtype ='$custom'  $WHERE";
    }else
    {

        $deleteok = false;
        $Query ="SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid 
        FROM was_package n 
        LEFT JOIN was_users u ON n.user_id= u.id
        LEFT JOIN was_accounts a ON n.mill_name=a.id
        where  n.shop_id='$UShop' and n.type ='$custom'  $WHERE";
    }
}
else{

    $Nags_list = "";
    
    $Query = "SELECT n.old_designno OldDNo,n.total_qty total_qty,n.id Did,n.design_pic Dpic, u.full_name UName,n.date_time Dtime,n.design_no Dno,a.name Dmill,n.type Dtype,n.quantity DQty,n.receipt_photo Drecipt, a.id Millid FROM was_package n
            LEFT JOIN was_users u ON u.id = n.user_id
            LEFT JOIN was_accounts a ON a.id = n.mill_name
            where n.shop_id='$UShop'  $WHERE LIMIT 300";
}
// echo $Query;die();
$arr = array();
$sql = mysqli_query($con, $Query);
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){
             $id = $row["Did"];
             $UFullName = $row["UName"];
             $Date = $row["Dtime"];
             $DesignNo = $row["Dno"];
             $DesignPic = $row["Dpic"];
             $total_qty = $row["total_qty"];
             $MillName = $row["Dmill"];
             $Millid = $row["Millid"];
             $OldDesignNo = $row["OldDNo"];
             $Type = $row["Dtype"];
             $Qty = $row["DQty"];
             $Recipt_Photo = $row["Drecipt"];
             $time = strtotime($Date);
             $Dt = date("d-m-y g:i A", $time);

             $usedQuantity = $total_qty - $Qty;

             if($deleteType==1)
             {
                $DELThis = "onclick='delete_ready_nag($id);'";
             }else
             {
                $DELThis = "onclick='delete_nag($id);'";

             }

             if($Qty<=0)
             {
                                 $NagStatus = "<span class='text-danger'>Done</span>";

             }else
             {
                                 $NagStatus = "<span class='text-info'>Ready</span>";

             }
             if($OldDesignNo=="0")
             {
                $readymadeStatus = "<span class='text-warning'>Custom</span>";
                $showNAgLink = "";
             }else{
                                               
                $readymadeStatus = "";
                $showNAgLink = " <li><a href='javascript:;' onclick='show_nag($id);'><i class='fa fa-search'></i>View</a></li>";
             }


 
// $createSlip =1;
if(!$deleteok)
{
             if($Qty>=0)
             {
                if($createSlip!=1)
                {
                    $checkList =  $checkListItems = $ClDt = $style = " ";
                    if($isShowNagQtyDetails)
                    {
                        $sqlNagQty = mysqli_query($con, "SELECT * From nag_qty_details n where n.shop_id='$UShop' and n.slip_for='embroidery' and n.qty_left<>'0' and n.status='active' and n.nag_id='$id' ORDER BY n.id LIMIT 1");  

                        $productCount = mysqli_num_rows($sqlNagQty); // count the output amount
                        if ($productCount > 0) 
                        {
                            $itemCount = 0;
                            $ClQtyBtnColor = "btn-danger";
                            while($row = mysqli_fetch_array($sqlNagQty))
                            { 
                                    if($itemCount > 0)
                                    {
                                        $ClQtyBtnColor = "btn-success";
                                    }
                                    $CLdate = $row["date_time"];
                                     $Cltime = strtotime($CLdate);
                                     $ClDt = date("d-m-y g:i A", $Cltime);
                                     $CLcompanyName = $row["company_name"];
                                     $CLqty = $row["qty"];
                                     $CLSlipType = $row["slip_type"];
                                     $CLqtyLeft = $row["qty_left"];
                                     $CLCode = $row["code"];

                                     
                                     $NagStatus = "<span class='text-warning'>In Process</span>";

                                      if($CLSlipType=="send")
                                      {
                                        // Extra Query Part Merge
                                         $ExpDate = $row["date_time"];
                                         $ExpStatus = $row["status"];
                                         $ExpSlip = $row["slip_for"];
                                         $ExpSlipType = $row["slip_type"];
                                         $time = strtotime($ExpDate);

                                         if($time < strtotime('-7 day') && $ExpStatus == "active" && $ExpSlip == "embroidery" ) 
                                         {
                                           $style= "style='background-color: rgb(239, 146, 146);'";
                                         }else
                                         {
                                          $style= "";
                                         }
                                         // Extra Query Part Merge
                                         $checkListItems .="    <li><a href='#'>$CLcompanyName (<span class='text-danger'>$CLqty Pieces </span>)</a> - $CLCode </li>  ";
                                      }else
                                      {
                                    
                                         $checkListItems .="    <li><a href='#'>$CLcompanyName (<span class='text-warning'>$CLqtyLeft Pieces LEFT </span>)</a> - $CLCode</li>  ";
                                      }

                                      $itemCount ++ ;
                            }
                             $checkList = " | <div class='btn-group m-b-sm'>  <button type='button' class='btn ".$ClQtyBtnColor." dropdown-toggle' data-toggle='dropdown' aria-expanded='false'> <i class='fa fa-shield'></i>  $CLcompanyName - ($CLqtyLeft Pieces) <span class='caret'></span> </button>  <ul class='dropdown-menu' role='menu'>";
                             $checkList .= $checkListItems;

                             $checkList.=" <li class='divider'></li>
                                            </ul>
                                            </div>";
                        }  
                    }
                     $returnArr = array(
                        "1" =>  " <span $style > $id </span>", 
                        "2" => "$Dt  <br /> <span class='text-warning'>$ClDt</span>", 
                        "3" => "<a href='uploads/nags/$DesignPic' class='btn btn-success' title='Click to See Picture' target='_blank'><i class='fa fa-picture-o'></i> $DesignNo </a><br/><img src='uploads/nags/".$DesignPic."' style='width:190px' /> <br/> $NagStatus ", 
                        "4" => "$UFullName <br/> $readymadeStatus", 
                        "5" => "<a href='comp_data.php?id=$Millid'  target='_blank' class='btn btn-primary'>$MillName</a>", 
                        "6" => "$usedQuantity - $total_qty = $Qty", 
                        "7" => "$OldDesignNo", 
                        "8" => "<div class='btn-group m-b-sm'>
                                            
                                          <button type='button' class='btn btn-primary dropdown-toggle' data-toggle='dropdown' aria-expanded='false'>
                                              <i class='fa fa-gears'></i>  Action <span class='caret'></span>
                                            </button>
                                            <ul class='dropdown-menu' role='menu'>
                                                <li><a href='javascript:;' onclick='show_nag($id);'><i class='fa fa-search'></i>View</a></li>
                                                <li><a href='javascript:;' onclick='qty_update($id);'><i class='fa fa-thumbs-up'></i> Update</button></a></li>
                                                <li><a href='javascript:;' onclick='shortage_update($id);'><i class='fa fa-thumbs-up'></i>Direct Shortage</button></a></li>
                                                <li><a href='javascript:;' $DELThis><i class='fa fa-thumbs-down'></i> Delete</button></a></li>
                                                <li><a href='javascript:;' onclick='add_note($id);'><i class='fa fa-file-archive-o'></i> Add Note</button></a></li>
                                                <li class='divider'></li>
                                            </ul>
                                            </div>|
                                            <button class='btn btn-info m-b-sm' onclick='story_nag($id)'><i class='fa fa-area-chart'></i> Story</button> | 
                                             <div class='btn-group m-b-sm'>
                                            
                                          <button type='button' class='btn btn-warning dropdown-toggle' data-toggle='dropdown' aria-expanded='false'>
                                              <i class='fa fa-gears'></i>  Slips <span class='caret'></span>
                                            </button>
                                            <ul class='dropdown-menu' role='menu'>
                                                <li><a href='add_slips.php?sending=$id' target='_blank'><i class='fa fa-file-archive-o'></i>Create Sending Slip</a></li>
                                                <li><a href='add_slips.php?recieving=$id' target='_blank'><i class='fa fa-file-archive-o'></i> Recieving Slip</button></a></li>
                                                <li class='divider'></li>
                                            </ul>
                                            </div>
                                             $checkList", 
                    );  
                
                 }else // for packing nag
                 { 
                    $checkList =  $checkListItems = $ClDt = $style = " ";
                    if($isShowNagQtyDetails)
                    {
                        $sqlNagQty = mysqli_query($con, "SELECT * From nag_qty_details n where n.shop_id='$UShop' and n.slip_for='packing' and n.qty_left<>'0' and n.status='active' and n.nag_id='$id' ORDER BY n.id LIMIT 1"); 
                        $productCount = mysqli_num_rows($sqlNagQty); // count the output amount
                        if ($productCount > 0) {
                          $checkList .= " | <div class='btn-group m-b-sm'>  <button type='button' class='btn btn-danger dropdown-toggle' data-toggle='dropdown' aria-expanded='false'> <i class='fa fa-shield'></i>  Company <span class='caret'></span> </button>  <ul class='dropdown-menu' role='menu'>";
                            while($row = mysqli_fetch_array($sqlNagQty))
                            { 
                                     $CLdate = $row["date_time"];
                                     $Cltime = strtotime($CLdate);
                                     $ClDt = date("d-m-y g:i A", $Cltime);
                                     $CLcompanyName = $row["company_name"];
                                     $CLqty = $row["qty"];
                                     $CLSlipType = $row["slip_type"];
                                     $CLqtyLeft = $row["qty_left"];
                                     $CLCode = $row["code"];
                                     $NagStatus = "<span class='text-warning'>In Process</span>";

                                      if($CLSlipType=="send")
                                      {
                                         // Extra Query Part Merge
                                        $ExpDate = $row["date_time"];
                                         $ExpStatus = $row["status"];
                                         $ExpSlip = $row["slip_for"];
                                         $ExpSlipType = $row["slip_type"];
                                         $time = strtotime($ExpDate);

                                         if($time < strtotime('-7 day') && $ExpStatus == "active"  ) {
                                           $style= "style='background-color: rgb(239, 146, 146);'";
                                         }else
                                         {
                                          $style= "";
                                         }
                                         // Extra Query Part Merge

                                         $checkListItems .="    <li><a href='#'>$CLcompanyName (<span class='text-danger'>$CLqty Pieces </span>)</a>  - $CLCode </li>  ";
                                      }else
                                      {
                                    
                                         $checkListItems .="    <li><a href='#' class='text-default'>$CLcompanyName (<span class='text-danger'>$CLqtyLeft Pieces LEFT </span>)</a> - $CLCode </li>  ";
                                      }

                             }

                             $checkList = " | <div class='btn-group m-b-sm'>  <button type='button' class='btn btn-danger dropdown-toggle' data-toggle='dropdown' aria-expanded='false'> <i class='fa fa-shield'></i>  $CLcompanyName - ($CLqtyLeft Pieces) <span class='caret'></span> </button>  <ul class='dropdown-menu' role='menu'>";

                             $checkList .= $checkListItems;
                             $checkList.=" <li class='divider'></li>
                                            </ul>
                                            </div>";
                         }   // for getting data of company 
                    } 
                    
                             $returnArr = array(
                                "1" =>  " <span $style > $id </span>", 
                                "2" => "$Dt <br /> <span class='text-warning'>$ClDt</span> ", 
                                "3" => "<a href='uploads/nags/$DesignPic' class='btn btn-success' title='Click to See Picture' target='_blank'><i class='fa fa-picture-o'></i> $DesignNo </a><br/><img src='uploads/nags/".$DesignPic."' style='width:190px' /> <br/> $NagStatus", 
                                "4" => "$UFullName <br/> $readymadeStatus", 
                                "5" => "<a href='comp_data.php?id=$Millid' class='btn btn-primary'>$MillName</a>", 
                                "6" => "$usedQuantity - $total_qty = $Qty", 
                                "7" => "$OldDesignNo", 
                                "8" => " <div class='btn-group m-b-sm'>
                                                
                                              <button type='button' class='btn btn-primary dropdown-toggle' data-toggle='dropdown' aria-expanded='false'>
                                                  <i class='fa fa-gears'></i>  Action <span class='caret'></span>
                                                </button>
                                                <ul class='dropdown-menu' role='menu'>
                                                    <li><a href='javascript:;' onclick='show_nag_pack($id);'><i class='fa fa-search'></i>View</a></li>
                                                    <li><a href='javascript:;' onclick='qty_update_pack($id);'><i class='fa fa-thumbs-up'></i> Update</button></a></li>
                                                    <li><a href='javascript:;' onclick='shortage_update_pack($id);'><i class='fa fa-thumbs-up'></i>Direct Shortage</button></a></li>
                                                    <li><a href='javascript:;' $DELThis><i class='fa fa-thumbs-down'></i> Delete</button></a></li>
                                                    <li><a href='javascript:;' onclick='add_note($id);'><i class='fa fa-file-archive-o'></i> Add Note</button></a></li>
                                                    <li class='divider'></li>
                                                </ul>
                                                </div>| <button class='btn btn-info m-b-sm' onclick='story_nag($id)'><i class='fa fa-area-chart'></i> Story</button> |  <div class='btn-group m-b-sm'>
                                                
                                              <button type='button' class='btn btn-warning dropdown-toggle' data-toggle='dropdown' aria-expanded='false'>
                                                  <i class='fa fa-gears'></i>  Slips <span class='caret'></span>
                                                </button>
                                                <ul class='dropdown-menu' role='menu'>
                                                    <li><a href='add_packing_slips.php?sending=$id'><i class='fa fa-file-archive-o'></i>Create Sending Slip</a></li>
                                                    <li><a href='add_packing_slips.php?recieving=$id'><i class='fa fa-file-archive-o'></i> Recieving Slip</button></a></li>
                                                    <li class='divider'></li>
                                                </ul>
                                                </div>  
                                                $checkList", 
                            );  
                             
                 }//end packing nag 
                                        

                                        
               
             }else
             {
                $returnArr = array(
                    "1" =>  " <span > $id </span>", 
                    "2" => "$Dt  ", 
                    "3" => "<a href='uploads/nags/$DesignPic' class='btn btn-success' title='Click to See Picture' target='_blank'><i class='fa fa-picture-o'></i> $DesignNo </a> <br/><img src='uploads/nags/".$DesignPic."' style='width:190px' /> ", 
                    "4" => "$UFullName", 
                    "5" => "<a href='comp_data.php?id=$Millid' class='btn btn-primary'>$MillName</a>", 
                    "6" => "$Qty", 
                    "7" => "$OldDesignNo", 
                    "8" => " <div class='btn-group m-b-sm'>
                              <button type='button' class='btn btn-primary dropdown-toggle' data-toggle='dropdown' aria-expanded='false'>
                                  <i class='fa fa-gears'></i>  Action <span class='caret'></span>
                                </button>
                                <ul class='dropdown-menu' role='menu'>
                                    <li><a href='javascript:;' onclick='show_nag($id);'><i class='fa fa-search'></i>View</a></li>
                                    <li><a href='javascript:;' onclick='qty_update($id);'><i class='fa fa-thumbs-up'></i> Update</button></a></li>
                                    <li><a href='javascript:;' $DELThis><i class='fa fa-thumbs-down'></i> Delete</button></a></li>
                                    <li><a href='javascript:;' onclick='add_note($id);'><i class='fa fa-file-archive-o'></i> Add Note</button></a></li>
                                    <li class='divider'></li>
                                </ul>
                                </div>| <button class='btn btn-info m-b-sm' onclick='story_nag($id)'><i class='fa fa-area-chart'></i> Story</button>", 
                );
                 

             }


 }//delete wala 
 else
 {
    $returnArr = array(
        "1" =>  " <span > $id </span>", 
        "2" => "$Dt  ", 
        "3" => "<a href='uploads/nags/$DesignPic' class='btn btn-success' title='Click to See Picture' target='_blank'><i class='fa fa-picture-o'></i> $DesignNo </a> ", 
        "4" => "$UFullName", 
        "5" => "<a href='comp_data.php?id=$Millid' class='btn btn-primary'>$MillName</a>", 
        "6" => "$Qty", 
        "7" => "$OldDesignNo", 
        "8" => " <button class='btn btn-danger' onclick='alert('This product is deleted');';>Deleted</button>", 
    );
 }    

$arr[] = $returnArr;
    }
} else {
    $returnArr = array(
        "1" => " ", 
        "2" => " ", 
        "3" =>  "Sorry", 
        "4" => " No ", 
        "5" => "Data", 
        "6" => "Found", 
        "7" => $sql, 
        "8" => $con->error, 
    );
    $arr[] = $returnArr;
    
    $Nags_list = "You have no Nags in Store Yet Please Add One";
}

echo json_encode(array("data"=>$arr));
;