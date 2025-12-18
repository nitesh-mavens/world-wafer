<?php   	 
	$reorder = (int)$order->duplicate_order_id;
    $img_url = $site_url."img/";
    $sites_with_status = $this->Custom->get_all_sites_with_status_of_order($order->id);
	$last_index = count($sites_with_status)-1;
	$first_site = !empty($sites_with_status)?trim($sites_with_status[0]['site_name']):'';
	$last_site = !empty($sites_with_status)?trim($sites_with_status[$last_index]['site_name']):'';
	$sites_with_status = array_chunk($sites_with_status,3,false);
	$has_process_qual = $order->process_qual_check;
	//echo '<pre>'; print_r($sites_with_status); exit;
	
	// $new_array = [];
	// $rc = 0;
	// $ic= 0;
	// $first_site = !empty($sites_with_status)?trim($sites_with_status[0]['site_name']):'';
	// $last_site = '';
	// foreach($sites_with_status as $k=>$v){
	// 	$new_array[$rc][$ic] = $v;
	// 	$last_site = trim($v['site_name']);
				 
	// 	if($rc==0 && $ic==2){
	// 		$ic=0;
	// 		$rc++;
	// 	}else if($rc>0 && $ic==1){
	// 		$ic=0;
	// 		$rc++;
	// 	}else{
	// 		$ic++;
	// 	}
		
		 
		
	// }
	// $sites_with_status = $new_array; 
     
?>
<div class="clearfix"></div>
 
<div class="row transportBox">
	<div class="col-md-12">
    <!-- <div class="heading-strip">Multi-site process view</div> -->
    <div class="main-box">
      <div class="inner-panel">
      <?php
	  $transport_to_site_by = '';
	  $x=0;
	  $row_count = count($sites_with_status);
      foreach($sites_with_status as $k=>$v){
		$current_row = $k+1;  
        $box_count = count($v);
        ?>
        <div <?=$k==0?'':' class="inner-2"';?>>
        <?php foreach($v as $kk=>$vv){			 
			$cost_key_index = $x.'site-'.$vv['current_site_id'];
			$vv['cost_data'] = isset($vv['order_cost_data'][$cost_key_index])?$vv['order_cost_data'][$cost_key_index]:[];
			?>
          <?php $rData =  $this->Custom->site_single_box($vv,$current_row, $row_count, $kk,$box_count,$img_url,$transport_to_site_by,$first_site,$last_site,$reorder,$has_process_qual);
          $transport_to_site_by = $rData['transport_to_site_by'];
          echo $rData['html'];
          ?>
        <?php $x++;} ?> 
        <div class="clearfix"></div> 
        </div>
        <?php 
      }
      ?>
       
         
      </div>
    </div>
  </div>
  </div>
  <div class="clearfix"></div>
  <style>

    /** Transport sites status box in edit order page */

 .transportBox .main-box {
 	background-color: #f4f5f7;
 	border-radius: 5px;
 	position: relative;
 	overflow: hidden;
 	padding-bottom: 30px;
 	top: -15px;
 	max-height: 100%;
 }

 .transportBox .heading-strip {
 	background-color: #fefefe;
 	border-radius: 5px;
 	padding: 10px;
 	margin: 0 12px;
 	position: relative;
 	z-index: 9;
 	width: 98%;
 	box-shadow: 0 2px 5px #dfdfdf;
 }

 .transportBox .inner-panel {
 	float: left;
 	width: 100%;
 	top: 60px;
 	margin-top: 60px;
 }

 .transportBox .box1 {
 	background-color: #fff;
 	border-radius: 5px;
 	position: relative;
 	min-height: 302px;
 	overflow: hidden;
 	padding-top: 43px;
 }

 .transportBox .box-heading-strip {
 	background-color: #fefefe;
 	border-radius: 5px;
 	padding: 10px;
 	margin: 0 7px;
 	position: absolute;
 	color: #68696d;
 	font-weight: 600;
 	z-index: 9;
 	top: -20px;
 	width: 85%;
 	box-shadow: 0 2px 5px #dfdfdf;
 }

 .transportBox .step-bar-vertical {
 	position: relative;
 }

 .transportBox .StepProgress {
 	position: relative;
 	padding-left: 45px;
 	list-style: none;
 }

 .transportBox .StepProgress::before {
 	display: inline-block;
 	content: '';
 	position: absolute;
 	top: 3px;
 	left: 28px;
 	width: 10px;
 	height: 100%;
 	border-left: 2px solid #CCC;
 }

 .transportBox .StepProgress-item {
 	position: relative;
 	counter-increment: list;
 	font-size: 13px;
 	color: #7d7d7d;
 }

 .transportBox .StepProgress-item:not(:last-child) {
 	padding-bottom: 20px;
 }

 .transportBox .StepProgress-item::before {
 	display: inline-block;
 	content: '';
 	position: absolute;
 	left: -17px;
 	height: 100%;
 	width: 10px;
 	top: 4px;
 }

 .transportBox .StepProgress-item::after {
 	content: '';
 	display: inline-block;
 	position: absolute;
 	top: 3px;
 	left: -22px;
 	width: 12px;
 	height: 12px;
 	border: 2px solid #CCC;
 	border-radius: 50%;
 	background-color: #ccc;
 }

 .transportBox .StepProgress-item:last-child {
 	position: relative;
 	bottom: 0px;
 	height: 11px;
 }

 .transportBox .StepProgress-item.is-done::before {
 	border-left: 2px solid #72bc3f;
 }

 .transportBox .StepProgress-item.is-done::after {
 	color: #FFF;
 	text-align: center;
 	border: 2px solid #72bc3f;
 	background-color: #72bc3f;
 } 
 .transportBox .StepProgress-item.is-done-pro::before {
 	border-left: 2px solid #8fe38f;
 }

 .transportBox .StepProgress-item.is-done-pro::after {
 	color: #FFF;
 	text-align: center;
 	border: 2px solid #8fe38f;
 	background-color: #8fe38f;
 }

 .transportBox .StepProgress-item.current::before {
 	border-left: 2px solid green;
 }

 .transportBox .StepProgress-item.current::after {
 	content: counter(list);
 	padding-top: 1px;
 	width: 19px;
 	height: 18px;
 	top: -4px;
 	left: -40px;
 	font-size: 14px;
 	text-align: center;
 	color: green;
 	border: 2px solid green;
 	background-color: white;
 }

 .transportBox .StepProgress strong {
 	display: block;
 	font-weight: normal;
 }

 .transportBox .tool-tip-box {
 	padding: 0px;
 }

 .transportBox .tool-tip-box-3 {
 	padding-left: 0px;
 }

 .transportBox .tool-tip-box p {
 	font-weight: bold;
 	font-size: 12px;
 	text-align: center;
 	margin-left: -6px;
 }

 .transportBox .tool-tip-box-3 img {
 	position: relative;
 	top: 127px;
 }

 .transportBox .inner-2 {
 	position: relative;
 	margin-top: 50px;
 }
 .transportBox .processed_by_info {
 	width:24px; height:24px; line-height:24px; color:#fff; font-size:18px; border-radius:100%; overflow:hidden; background:#00a9e0; cursor:pointer;
 }

 .transportBox .tool-tip-box p div.popover{
 	text-align:center;
	font-size:14px!important; 
 }

 /** //Transport sites status box in edit order page */
 </style>   