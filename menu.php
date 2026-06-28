<ul class="menu accordion-menu">
                        
                       <?php 

                        $check = check(0,1,2);
                       if($check){
                         $show = checkValidity("<li><a href='index.php' class='waves-effect waves-button'><span class='menu-icon glyphicon glyphicon-home'></span><p>Dashboard</p></a></li>",$check);
                         echo $show;
                        }

                        $check = check(0,0,0);
                       if($check){
                         $show = checkValidity("<li class='droplink'><a href='#' class='waves-effect waves-button'><span class='menu-icon glyphicon glyphicon-th'></span><p>General</p><span class='arrow'></span></a>
                        <ul class='sub-menu'>

                                <li class='droplink'><a href='#'><p>Users</p><span class='arrow'></span></a>
                                    <ul class='sub-menu'>
                                        <li><a href='users.php'>Show Users</a></li>
                                        <li><a href='user_add.php'>Add User</a></li>
                                    </ul>
                                </li>
                                <li class='droplink'><a href='#'><p>Shops</p><span class=arrow></span></a>
                                    <ul class='sub-menu'>
                                        <li><a href='shops.php'>Show Shops</a></li>
                                        <li><a href='add_shop.php'>Add Shop</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>",$check);
                         echo $show;
                        }

                        $check = check(0,1,0);
                       if($check){
                         $show = checkValidity("<li class='droplink'><a href='#' class='waves-effect waves-button'><span class='menu-icon glyphicon glyphicon-user'></span><p>Users</p>
                       <span class='arrow'></span></a>
                       <ul class='sub-menu'>
                                <li ><a href='users.php'><p>All Users</p></a></li>
                                <li ><a href='user_add.php'><p>Add Users</p></a></li>
                            </ul>
                        </li>",$check);
                         echo $show;
                        }

                        $check = check(0,1,0);
                        $datecheck = date('Y-m-d'); 
                       if($check){
                         $show = checkValidity("<li class='droplink'><a href='#' class='waves-effect waves-button'><span class='menu-icon glyphicon glyphicon-book'></span><p>CashBook</p>
                       <span class='arrow'></span></a>
                       <ul class='sub-menu'>
                                <li ><a href='roznama.php?id=0&date=$datecheck'><p>Show Roznama</p></a></li>
                                <li ><a href='add_roznama.php'><p>Add Roznama</p></a></li> 
                                <li ><a href='add_cashbook.php'><p>Add CashBook</p></a></li> 
                                <li ><a href='add_cashbook_multi.php'><p>Add Multi CashBook</p></a></li> 
                                <li ><a href='trail_bal_page.php'><p>Trial Balance</p></a></li> 
                                <li ><a href='roznama_check_go.php'><p>Roznama Account</p></a></li> 
                            </ul>
                        </li>",$check);
                         echo $show;
                        }

                        $check = check(0,1,2);
                       if($check){
                         $show = checkValidity("<li class='droplink'><a href='#' class='waves-effect waves-button'><span class='menu-icon glyphicon glyphicon-usd'></span><p>Invoice</p>
                       <span class='arrow'></span></a>
                       <ul class='sub-menu'>
                                <li ><a href='invoices.php'><p>All Invoices</p></a></li>
                                <li ><a href='add_invoice.php'><p>Add Invoice</p></a></li>
                                <li ><a href='add_bill.php'><p>Add Nag Bill Emb</p></a></li>
                                <li ><a href='add_bill_pack.php'><p>Add Nag Bill Pack</p></a></li>
                                <li ><a href='add_product_bill.php'><p>Add Product Bill</p></a></li>
                                <li ><a href='return_page.php'><p>Return Invoice</p></a></li>
                            </ul>
                        </li>",$check);
                         echo $show;
                        }

                        $check = check(0,1,2);
                       if($check){
                         $show = checkValidity("<li class='droplink'><a href='#' class='waves-effect waves-button'><span class='menu-icon glyphicon glyphicon-repeat'></span><p>Wapsi </p>
                       <span class='arrow'></span></a>
                       <ul class='sub-menu'>
                                <li ><a href='wapsi.php'><p>All Wapsi</p></a></li>
                                <li ><a href='wapsi.php?nagtype=kurta'><p>Kurta Wapsi</p></a></li>
                                <li ><a href='wapsi.php?nagtype=3piece'><p>3Piece Wapsi</p></a></li>
                                <li ><a href='wapsi.php?type=Damage'><p>Damage Pieces</p></a></li>
                            </ul>
                        </li>",$check);
                         echo $show;
                        }

                        $check = check(0,1,0);
                       if($check){
                         $show = checkValidity("<li class='droplink'><a href='#' class='waves-effect waves-button'><span class='menu-icon glyphicon glyphicon-tags'></span><p>Sales</p>
                       <span class='arrow'></span></a>
                       <ul class='sub-menu'>
                                <li ><a href='sales.php?type=products&filterday=9&filteryear=year'><p>Product Sales</p></a></li>
                                <li ><a href='sales.php?type=nags&filterday=9&filteryear=year'><p>Nag Sales</p></a></li>
                                <li ><a href='sales_prodtype.php?type=products&filterday=9&filteryear=year'><p>Product Type Sales</p></a></li>
                            </ul>
                        </li>",$check);
                         echo $show;
                        }

                        $check = check(0,1,2);
                       if($check){
                         $show = checkValidity("<li class='droplink'><a href='#' class='waves-effect waves-button'><span class='menu-icon glyphicon glyphicon-folder-open'></span><p>Accounts</p>
                       <span class='arrow'></span></a>
                       <ul class='sub-menu'>
                                <li ><a href='accounts.php'><p>All Open Accounts</p></a></li>
                                <li ><a href='add_account.php'><p>Add New Account</p></a></li>
                            </ul>
                        </li>",$check);
                         echo $show;
                        }

                        $check = check(0,1,0);
                       if($check){
                         $show = checkValidity("<li class='droplink'><a href='#' class='waves-effect waves-button'><span class='menu-icon glyphicon glyphicon-road'></span><p> Vouchers</p>
                       <span class='arrow'></span></a>
                       <ul class='sub-menu'>
                                <li ><a href='mill_vouchers.php?type=notApproved'><p>Mill Vouchers</p></a></li>
                                <li ><a href='add_mill_voucher.php'><p>Add Mill Vouchers</p></a></li>
                                <li ><a href='emb_vouchers.php?type=notApproved'><p>Emb Vouchers</p></a></li>
                                <li ><a href='add_emb_voucher.php'><p>Add Emb Vouchers</p></a></li>
                            </ul>
                        </li>",$check);
                         echo $show;
                        }



                         $check = check(0,1,2);
                       if($check){
                         $show = checkValidity("<li class='droplink'><a href='#' class='waves-effect waves-button'><span class='menu-icon glyphicon glyphicon-tag'></span><p>Products</p>
                       <span class='arrow'></span></a>
                       <ul class='sub-menu'>
                                <li ><a href='products.php?start=true'><p>All Products</p></a></li>
                                <li ><a href='products.php?filter=1'><p>Sold Products</p></a></li>
                                <li ><a href='products.php?recievestatus=1'><p>All Ready Made Products</p></a></li>
                                <li ><a href='add_product.php'><p>Add Ready Made Products</p></a></li>
                            </ul>
                        </li>",$check);
                         echo $show;
                        }




                        $check = check(0,1,0);
                       if($check){
                         $show = checkValidity("<li class='droplink'><a href='#' class='waves-effect waves-button'><span class='menu-icon glyphicon glyphicon-th-large'></span><p>Package</p>
                       <span class='arrow'></span></a>
                       <ul class='sub-menu'>
                                <li ><a href='packages.php?start=true'><p>Show Packages</p></a></li>
                                <li ><a href='add_package.php'><p>Add Package</p></a></li> 
                            </ul>
                        </li>",$check);
                         echo $show;
                        }

                        $check = check(0,1,0);
                       if($check){
                         $show = checkValidity("<li class='droplink'><a href='#' class='waves-effect waves-button'><span class='menu-icon glyphicon glyphicon-cloud'></span><p>Nags</p>
                       <span class='arrow'></span></a>
                       <ul class='sub-menu'>
                                <li ><a href='nags.php?filter=notready'><p>Ready for Embroidery</p></a></li>
                                <li ><a href='nags.php?filter=ready'><p>Ready for Packing</p></a></li>
                                
                                <li ><a href='add_nag.php'><p>Add Ready Made Nags</p></a></li>
                                <li ><a href='direct_shortage.php?showt=nags'><p>Direct Shortage</p></a></li>
                                <li ><a href='accounts_emb_pack.php'><p>Emb/Pack Accounts</p></a></li>
                            </ul>
                        </li>",$check);
                         echo $show;
                        }

                        $check = check(0,1,0);
                       if($check){
                         $show = checkValidity("<li class='droplink'><a href='#' class='waves-effect waves-button'><span class='menu-icon glyphicon glyphicon-edit'></span><p>Slips</p>
                       <span class='arrow'></span></a>
                       <ul class='sub-menu'>
                                <li ><a href='slips.php?start=true'><p>Show Slips </p></a></li>
                                <li ><a href='add_slips.php'><p>Add Slip</p></a></li>
                                <li ><a href='slips_print_list.php?type=embroidery'><p>Print Slips List</p></a></li>
                                <li ><a href='add_bulk_slips.php?type=send'><p>Add Bulk Sending Slips</p></a></li>
                                <li ><a href='add_bulk_slips.php?type=recieve'><p>Add Bulk Recieving Slips</p></a></li>
                            </ul>
                        </li>",$check);
                         echo $show;
                        }

                        $check = check(0,1,0);
                       if($check){
                         $show = checkValidity("<li class='droplink'><a href='#' class='waves-effect waves-button'><span class='menu-icon glyphicon glyphicon-list-alt'></span><p>Packing Slips</p>
                       <span class='arrow'></span></a>
                       <ul class='sub-menu'>
                                <li ><a href='packing_slips.php?start=true'><p>Show Slips </p></a></li>
                                <li ><a href='add_packing_slips.php'><p>Add Slip</p></a></li>
                                <li ><a href='slips_print_list.php?type=packing'><p>Print Slips List</p></a></li>
                                <li ><a href='add_bulk_pack_slips.php?type=send'><p>Add Bulk Send Slips</p></a></li>
                                <li ><a href='add_bulk_pack_slips.php?type=recieve'><p>Add Bulk Recieve Slips</p></a></li>
                            </ul>
                        </li>",$check);
                         echo $show;
                        }

                        

                        
?>

                    </ul>