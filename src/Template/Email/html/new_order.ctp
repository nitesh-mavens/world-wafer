<?php
use Cake\Core\Configure;
$markupSiteValue = Configure::read('markup_site_value');
$tiaSite = Configure::read('tia_site_id');
$redo_work_enable = Configure::read('redo_order_email_work_enable');
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */
?>
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta name="viewport" content="width=device-width" />
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
        <title><?= $this->fetch('title') ?></title>
        <style>
			/* -------------------------------------
    GLOBAL
    A very basic CSS reset
------------------------------------- */
* {
    margin: 0;
    padding: 0;
    font-family: "Helvetica Neue", "Helvetica", Helvetica, Arial, sans-serif;
    box-sizing: border-box;
    font-size: 14px;
}

img {
    max-width: 100%;
}

body {
    -webkit-font-smoothing: antialiased;
    -webkit-text-size-adjust: none;
    width: 100% !important;
    height: 100%;
    line-height: 1.6;
}

/* Let's make sure all tables have defaults */
table td {
    vertical-align: top;
}

/* -------------------------------------
    BODY & CONTAINER
------------------------------------- */
body {
    background-color: rgb(246, 246, 246);
}

.body-wrap {
    background-color: rgb(246, 246, 246);
    width: 100%;
}

.container {
    display: block !important;
    max-width: 600px !important;
    margin: 0 auto !important;
    /* makes it centered */
    clear: both !important;
}

.content {
    max-width: 600px;
    margin: 0 auto;
    display: block;
    padding: 20px;
}

/* -------------------------------------
    HEADER, FOOTER, MAIN
------------------------------------- */
.main {
    background: #fff;
    border: 1px solid #e9e9e9;
    border-radius: 3px;
}

.content-wrap {
    padding: 20px;
}

.content-block {
    padding: 0 0 30px;
}

.header {
    width: 100%;
    margin-bottom: 20px;
}

.footer {
    width: 100%;
    clear: both;
    color: #999;
    padding: 20px;
}
.footer a {
    color: #999;
}
.footer p, .footer a, .footer unsubscribe, .footer td {
    font-size: 12px;
}

/* -------------------------------------
    TYPOGRAPHY
------------------------------------- */
h1, h2, h3 {
    font-family: "Helvetica Neue", Helvetica, Arial, "Lucida Grande", sans-serif;
    color: #000;
    margin: 40px 0 0;
    line-height: 1.2;
    font-weight: 400;
}

h1 {
    font-size: 32px;
    font-weight: 500;
}

h2 {
    font-size: 24px;
}

h3 {
    font-size: 18px;
}

h4 {
    font-size: 14px;
    font-weight: 600;
}

p, ul, ol {
    margin-bottom: 10px;
    font-weight: normal;
}
p li, ul li, ol li {
    margin-left: 5px;
    list-style-position: inside;
}

/* -------------------------------------
    LINKS & BUTTONS
------------------------------------- */
.liveemails b{
    color: #000000 !important;
}
a {
    color: #78be20;
    text-decoration: underline;
}
.liveemails a {
    color: #000000;
 } 
.btn-primary {
    text-decoration: none;
    color: #FFF;
    background-color: #78be20;
    border: solid #78be20;
    border-width: 5px 10px;
    line-height: 2;
    font-weight: bold;
    text-align: center;
    cursor: pointer;
    display: inline-block;
    border-radius: 5px;
    text-transform: capitalize;
}

/* -------------------------------------
    OTHER STYLES THAT MIGHT BE USEFUL
------------------------------------- */
.last {
    margin-bottom: 0;
}

.first {
    margin-top: 0;
}

.aligncenter {
    text-align: center;
}

.alignright {
    text-align: right;
}

.alignleft {
    text-align: left;
}

.clear {
    clear: both;
}



.link-color { color: #00a9e0 !important;}


/* -------------------------------------
    RESPONSIVE AND MOBILE FRIENDLY STYLES
------------------------------------- */
@media only screen and (max-width: 640px) {
    h1, h2, h3, h4 {
        font-weight: 600 !important;
        margin: 20px 0 5px !important;
    }

    h1 {
        font-size: 22px !important;
    }

    h2 {
        font-size: 18px !important;
    }

    h3 {
        font-size: 16px !important;
    }

    .container {
        width: 100% !important;
    }

    .content, .content-wrap {
        padding: 10px !important;
    }

}
</style>
    </head>

    <body>
<?php if(isset($test_emails) && trim($test_emails)!=''){?>
        <div style="width:100%">
            <div class="liveemails" style="width:600px; margin:10px auto; background:#ccc; color:#000; padding:10px;">
                 <?=$test_emails;?>
            </div>
        </div>
        <?php } ?>
        <table class="body-wrap">
            <tr>
                <td></td>
                <td class="container" width="600">
                    <div class="content">
						<table  cellpadding="0" cellspacing="0" width="100%">
							<tr>
                                <td align="center">
                                    <img src="<?php echo $site_url.'img/site-logo.png'; ?>" alt="" width="160" class="img-responsive"/>
                                </td>
                            </tr>

                            <tr>
                                <td align="center" height="40px"> </td>
                            </tr>
						</table>

                        <table class="main" width="100%" cellpadding="0" cellspacing="0" style="color:#737373;  line-height: 24px;">
                            <tr>
                                <td class="content-wrap" style="background:#ffffff;">
                                    <table  cellpadding="0" cellspacing="0" width="100%">

                                        <tr>
                                            <td class="">
                                                <h3 style="color:#5e5e5e;  font-size: 22px; margin-bottom: 10px;">
                                                    <?php echo $template_title; ?></h3>
                                            </td>
                                        </tr>



                                        <tr>
                                            <td class="content-block">
                                               

                                                <table  cellpadding="0" cellspacing="0" width="100%" style="background:#f8f8f8; padding: 20px; margin: 20px 0px;">
													<tr>
														<td class=""> <h3 style="color:#5e5e5e;  font-size: 16px; margin:0 0 10px; text-transform: uppercase;">
                                                     <?php echo $template_msg; ?></h3>  </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;"> Requestor</td>
                                                        <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;"><?php echo $userdata->first_name . " " . $userdata->last_name; ?> </td>
                                                    </tr>

                                                    <tr>
                                                        <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;">Organization</td>
                                                        <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;"><?php echo $buname; ?>  </td>
                                                    </tr>

                                                    <tr>
                                                        <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;"> Department</td>
                                                        <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;"> <?php echo $departname; ?> </td>
                                                    </tr>
                                                    <?php if(!empty($orderdata->request_id)) { ?>
                                                    <tr>
                                                        <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;"> Order Request Id</td>
                                                        <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;"><?= ($orderdata->request_id) ? $orderdata->request_id : ""; ?> </td>
                                                    </tr>
                                                    <?php } 
                                                    
                                                    if(!empty($orderdata->redo_request_id)) { ?>
                                                    <tr>
                                                        <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;"> Previous Request Id</td>
                                                        <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;"><?= ($orderdata->redo_request_id) ? $orderdata->redo_request_id : ""; ?> </td>
                                                    </tr>
                                                    <?php }

                                                    if($orderdata->type_flag == 1) { ?>
                                                    <tr>
                                                        <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;"> Previous Request Id</td>
                                                        <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;"><?= ( $orderdata->order_duplicate_id->request_id) ?  $orderdata->order_duplicate_id->request_id : ""; ?> </td>
                                                    </tr>
                                                    <?php }
                                                     if($type == 'redo') {
                                                        ?>
                                                         <tr>
                                                            <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;"> Redo Reason</td>
                                                            <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;">
                                                                <?= (!empty($redo_reason)) ?  $redo_reason : ""; ?> 
                                                            </td>
                                                        </tr> 
                                                        <?php
                                                         }  
                                                   
                                                    if(!empty($orderdata->status)) { ?>
                                                    <tr>
                                                        <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;">Order Status</td>
                                                        <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;"><?php echo $this->Custom->modify($orderdata->status); ?>  </td>
                                                    </tr>
                                                   <?php }  if(!empty($orderdata->program)) { ?>
                                                    <tr>
                                                        <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;"> Order Title</td>
                                                        <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;"> <?php echo $orderdata->program; ?> </td>
                                                    </tr>
                                                   <?php }  
                                                   if($type = 'redo' && $redo_work_enable == 1){
                                                    
                                                        // foreach($orderCost as $kk => $vv) {
                                                            ?>
                                                        <!-- <tr> -->
                                                        <!-- <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;"> <?php
                                                        //  echo $all_sites[$kk]."Total Cost " 
                                                         ?></td>
                                                        <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;"> -->
                                                        <?php 
                                                        // echo $vv['currency_symbol']."0"."00";
                                                         ?> 
                                                    <!-- </td>
                                                        </tr> -->
                                                        <?php 
                                                        //  }                                                   
                                                 
                                              



                                                    if(!empty($wafer_cost)) { ?>
                                                        <tr>
                                                           <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;"> <?php echo $wafer_cost['label'] ?></td>
                                                           <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;"><?php echo $wafer_cost['cost']; ?> </td>
                                                       </tr>
                                                      <?php }
                                                      
                                                       if(!empty($orderCost)) {
                                                           foreach($orderCost as $kk => $vv) {
                                                               $markupLabel = in_array($kk,$tiaSite) ? "Management Cost ":"Mark Up "; 
                                                               if(isset($vv['totalProcesCost'])) { ?>
   
                                                           <tr>
                                                           <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;"> <?php echo $all_sites[$kk]." Processig Cost" ?></td>
                                                           <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;"><?php echo $vv['currency_symbol']."0"."00"; ?> </td>
                                                       </tr>
                                                        <?php   }
   
                                                            if(isset($vv['mark_up'])) { ?>
   
                                                           <tr>
                                                           <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;"> <?php echo $all_sites[$kk]."  ".$markupLabel." " .$markupSiteValue[$kk]."%" ?></td>
                                                           <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;"><?php echo  $vv['currency_symbol']."0."."00"; ?> </td>
                                                       </tr>
                                                        <?php   }
   
                                                       }
                                                   
                                                   }
                                                   }else{
                                                    if(!empty($wafer_cost)) { ?>
                                                        <tr>
                                                           <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;"> <?php echo $wafer_cost['label'] ?></td>
                                                           <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;"><?php echo $wafer_cost['cost']; ?> </td>
                                                       </tr>
                                                      <?php }
                                                      
                                                       if(!empty($orderCost)) {
                                                           foreach($orderCost as $kk => $vv) {
                                                               $markupLabel = in_array($kk,$tiaSite) ? "Management Cost ":"Mark Up "; 
                                                               if(isset($vv['totalProcesCost'])) { ?>
   
                                                           <tr>
                                                           <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;"> <?php echo $all_sites[$kk]." Processig Cost" ?></td>
                                                           <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;"><?php echo $vv['currency_symbol'].$vv['totalProcesCost']; ?> </td>
                                                       </tr>
                                                        <?php   }
   
                                                            if(isset($vv['mark_up'])) { ?>
   
                                                           <tr>
                                                           <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;"> <?php echo $all_sites[$kk]."  ".$markupLabel." " .$markupSiteValue[$kk]."%" ?></td>
                                                           <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;"><?php echo  $vv['currency_symbol']. $vv['mark_up']; ?> </td>
                                                       </tr>
                                                        <?php   }
   
                                                       }
                                                   
                                                   }
                                                   }
                                                  
                                                    /*if(!empty($orderProcessingCost)) { 
                                                        $i = 1;
                                                        $dataString = '';
                                                        foreach($orderProcessingCost as $k=>$orderProcessing){ 
                                                            $string = ''; 
                                                            if($i > 1){ 
                                                                $dataString .= '<br>'.$k.' Processig Cost : '.$orderProcessing;
                                                            }else{
                                                                $dataString = $k.' Processig Cost : '.$orderProcessing;
                                                            }
                                                            $i++;
                                                        }
                                                    ?>
                                                    <tr>
                                                        <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;"> Order Cost</td>
                                                        <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;"><?php echo $dataString; ?> </td>
                                                    </tr>
                                                    <?php }*/ /* if(!empty($orderdata->priority_class)) { ?>
                                                    <tr>
                                                        <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;">Order Priority Class</td>
                                                        <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;"><?php echo $orderdata->priority_class; ?>  </td>
                                                    </tr>
                                                    <?php }  if(!empty($orderdata->internal_priority)) { ?>
                                                    <tr>
                                                        <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;"> Order Internal Priority</td>
                                                        <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;"> <?php echo $orderdata->internal_priority; ?> </td>
                                                    </tr>
                                                    <?php }  if(!empty($orderdata->external_priority)) { ?>
                                                    <tr>
                                                        <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;"> Order External Priority</td>
                                                        <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;"> <?php echo $orderdata->external_priority; ?> </td>
                                                    </tr>
                                                    <?php } */ if(!empty($orderdata->wafer_count)) { ?>
                                                   <tr>
                                                        <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;">Order Wafer Quantity</td>
                                                        <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;"> <?php echo $orderdata->wafer_count; ?> </td>
                                                    </tr>
                                                    <?php }  /*if(!empty($orderdata->wafer_type)) { ?>
                                                   <tr>
                                                        <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;"> Wafer Type</td>
                                                        <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;"> <?php echo $orderdata->wafer_type; ?> </td>
                                                    </tr>
                                                    <?php }*/ if(!empty($orderdata->confidential_level)) { ?>
                                                   <tr>
                                                        <td class="" width="30%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px; font-weight: bold;"> Confidential Level</td>
                                                        <td class="" width="70%" style="border-bottom:1px solid rgb(227, 227, 227); padding: 5px;"> <?php echo $confidential_level[$orderdata->confidential_level]; ?> </td>
                                                    </tr>
                                                    <?php } ?>
                                                    <tr>
                                                        <td align="center" height="40px"> </td>
                                                    </tr>

                                                </table>
                                            </td>
                                        </tr>

										<tr>
                                            <td class="content-block" align="center">
                                                <?php /* 
                                                    <a href="<?php echo $approve_link; ?>" class="btn btn-primary" type="button" style="background:rgb(120, 190, 45); color:rgb(255, 255, 255); border:none; padding:10px 20px;">Approve</a>
                                                    <a href="<?php echo $deny_link; ?>" class="btn btn-primary" type="button" style="background:rgb(237, 85, 101); color:rgb(255, 255, 255); border:none; padding:10px 20px;">Deny</a>
                                                */?>
                                                
                                                <a href="<?php echo $confirm_url; ?>" class="btn btn-primary" type="button" style="background:rgb(120, 190, 45); color:rgb(255, 255, 255); border:none; padding:10px 20px;">Go To Order</a>
                                                
                                            </td>
                                        </tr>

										<tr>
                                            <td align="center" height="40px"> </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                        <div class="footer">
                            <table width="100%">
                                <tr>
                                    <td class="aligncenter content-block"> You've received this email because you requested an  <a href="#" class="">tel.com</a> account with this email address. If you didn't intend to. You can ignore this email--the account hasn't been created yet.

                                        <br> <br>
                                                Having trouble with that button? Copy and paste this link into your browser.
                                                <?php /* 
                                                    <p>Approve Link : <a class="link-color" href="<?php echo $approve_link; ?>"><?php echo $approve_link; ?></a></p>
                                                    <p>Deny Link : <a class="link-color" href="<?php echo $deny_link; ?>"><?php echo $deny_link; ?></a></p>
                                                */ ?>                                                
                                                <p>Confirm Link : <a class="link-color" href="<?php echo $confirm_url; ?>"><?php echo $confirm_url; ?></a></p>
                                                </td>
                                                </tr>
                                                </table>
                                                </div></div>
                                                </td>
                                                <td></td>
                                                </tr>
                                                </table>

                                                </body>
                                                </html>
