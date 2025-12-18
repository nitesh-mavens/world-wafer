<?php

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
use Cake\Core\Configure;

$cakeDescription = 'Global Wafer Service';
//$session = $this->request->session();
//echo $session->read('User.id');
//pr($session);
//$msgcount = $this->Custom->messageCount();
$siteurl = $this->Custom->siteurl();
//$siteurl = $this->Custom->homeurl();
$controller = ($this->request->params['controller']) ? $this->request->params['controller'] : "";
$action = ($this->request->params['action']) ? $this->request->params['action'] : "";
$menuClass = '';
if (($controller == 'Orders') && ($action == 'add' || $action == 'edit' || $action == 'reorder')) {
    //$menuClass = "mini-navbar";
}
//echo $user_main_role_id;
//print_r($user_permissions);
//$user_permissions = $this->Custom->get_user_permissions();
// print_r($user_permissions); die();
//echo '<pre>';print_r($result);
//echo $controller; exit;
?>
<!DOCTYPE html>
<html>
    <head>
        <?=$this->Html->charset()?>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>
            <?="Global Wafer Service"?>
        </title>
        <?=$this->Html->meta('icon')?>
        <?=$this->Html->css('plugins/summernote/summernote.css')?>
        <?=$this->Html->css('plugins/summernote/summernote-bs3.css')?>
        <?=$this->Html->css('bootstrap.min.css')?>
        <?=$this->Html->css('animate.css')?>
        <?=$this->Html->css('style.css')?>
        <?=$this->Html->css(['print.css'], ['media' => 'print'])?>
        <?=$this->Html->css('font-awesome/css/font-awesome.css')?>
        <?=$this->Html->css('custom.css')?>
        <?=$this->Html->css('icofont.css')?>
        <?=$this->fetch('meta')?>
        <?=$this->fetch('css')?>
        <?=$this->fetch('script')?>

        <?=$this->Html->css('plugins/chosen/bootstrap-chosen.css')?>
        <!-- FooTable -->
        <?=$this->Html->css('plugins/footable/footable.core.css')?>
        <?=$this->Html->css('plugins/select2/select2.min.css')?>
        <?=$this->Html->css('plugins/datapicker/datepicker3.css')?>


        <!--jQuery Tab CSS-->
        <?=$this->Html->css('jquery-ui.css')?>
        <?=$this->Html->script('jquery-3.1.1.min.js')?>
        <?=$this->Html->script('jdenticon1.8.0.js')?>
    </head>
    <style>
        /* Rounded sliders */
.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
}
.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 24px;
}

.switch input { 
  opacity: 0;
  width: 0;
  height: 0;
}
.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}
.slider:before {
  position: absolute;
  content: "";
  height: 22px;
width: 22px;
left: 0px;
bottom: 1px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}

input:checked + .slider {
  background-color: #78be2d;
}
input:checked + .slider:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
}
        .top-notification {
            background-color: #efdd09b8;
            border-color: #d6b500;
            position: relative;
            padding: 0.5rem 0.75rem;
            border: 0.0625rem solid transparent;
            border-radius: 0.25rem;
            font-size: 2rem;
            line-height: 1.5rem;
            color: #7b723c;
            text-align: center;
        }
    .popup-bottom{
        /*margin: 392px 0 0 0;*/
        width: 100%;
        background-color: #3da9e0;
        padding: 10px;
        border-radius: 3px;
    }
    .mesg_text{
        padding: 4px;
        width: 75%;
        background-color: #eaecf0;
        border-radius: 3px;
        border: none;
    }

    .mesg_text_button{
        padding: 4px;
        width: 14%;
        border-radius: 8px;
        color: #3da9e0;
    }
    .change_role.selected{
        background : green !important;
    }
    .change_role{
        background : grey;
    }
    .roleshow{
         padding: 5px 0 0 1px;
    font-size: 12px;
    font-weight: 600;
    color: #eea23a;
    margin: 0;
}
/* span.hold-alert-msg {
    background: linear-gradient(45deg, #a857fd,#00e0b7,  #2e22e1);
} */
span.hold-alert-msg {
    position: relative;
    display: flex;
    background: linear-gradient(45deg, #e95a5f, #ff2a2a, #d54747);
    background-size: 200% 200%;
    animation: gradientShift 5s infinite alternate ease-in-out;
    padding: 6px 15px;
    border-radius: 30px;
    margin-right: 10px;
    color: white;
    overflow: hidden;
    z-index: 1;
    align-items: center;
    gap: 10px;
}

/* Glass reflection overlay */
span.hold-alert-msg::before {
  content: '';
  position: absolute;
  top: -50%;
  left: -75%;
  width: 200%;
  height: 200%;
  background: linear-gradient(
    120deg,
    transparent,
    rgba(255, 255, 255, 0.4),
    transparent
  );
  transform: rotate(25deg);
  animation: glassReflection 3s infinite ease-in-out;
  pointer-events: none;
  z-index: 2;
}


.warning-icon {
  width: 30px;
  height: 30px;
  background-color: #facc15; /* Yellow */
  color: black;
  font-weight: bold;
  font-size: 20px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 0 5px #facc15a0;
  animation: pulse-warning 1.5s infinite ease-in-out;
}

@keyframes pulse-warning {
  0%, 100% {
    transform: scale(1);
    box-shadow: 0 0 5px #facc15a0;
  }
  50% {
    transform: scale(1.1);
    box-shadow: 0 0 10px #facc15;
  }
}


/* Animate gradient position */
@keyframes gradientShift {
  0% {
    background-position: 0% 50%;
  }
  50% {
    background-position: 100% 50%;
  }
  100% {
    background-position: 0% 50%;
  }
}

/* Animate glass reflection sweep */
@keyframes glassReflection {
  0% {
    transform: translateX(-100%) rotate(25deg);
  }
  50% {
    transform: translateX(100%) rotate(25deg);
  }
  100% {
    transform: translateX(100%) rotate(25deg);
  }
}
</style>
    <body class="<?=$menuClass;?>">
        <?php
$id = $this->request->session()->read('Auth.User.id');
$search_history = $this->request->session()->read('search_history');
$user = $this->request->session()->read('Auth.User');
$sites = $this->Custom->getSites();
$selectedSites = $this->Custom->getRequestorSite($user['id']);
$super_admin_access = Configure::read('site_modal_access');
$userrole_id = $this->request->session()->read('user_main_role_id');
//$user = $this->request->session()->read('Auth.User');
?>
<!--        <div class="top-notification" role="alert">
            Internet Explorer <i class="fa fa-internet-explorer"></i> browser no logger supported. For better user experience either user Microsoft Edge <i class="fa fa-edge"></i> or Google Chrome <i class="fa fa-chrome"></i> browser.
        </div>-->


        <div id="wrapper">
            <nav class="navbar-default navbar-static-side" role="navigation">
                <div class="sidebar-collapse">

                    <a class="navbar-brand admin-logo" href="#">

                    <!--img class="pull-left" src="http://securedstaging.com/worldwafer/img/admin-logo.svg" width="46"/-->


                    <!--?= $this->Html->image('admin-logo.svg', array('class' => 'pull-left','width' => 46)) ?-->

                   <?=$this->Html->image('admin-logo-text.png', array('class' => 'text-logo', 'width' => 68))?>
                   <!--img class="pull-left text-logo " src="http://securedstaging.com/worldwafer/img/admin-logo-text.png" width="70"/-->

                    <div style="clear:both;"></div>
                     </a>




                    <ul class="nav metismenu" id="side-menu">

                        <li class="nav-header">
                            <div class="dropdown profile-element"> <span>
                                    <?php
if (!empty($user['profile_picture'])) {
    $filename = $siteurl . 'img/uploads/profile/' . $user['profile_picture'];
    if (file_exists(WWW_ROOT . 'img/uploads/profile/' . $user['profile_picture'])) {
        echo '<img src="' . $filename . '" width="48">';
    } else {
        ?>
                                            <canvas width="48" height="48" data-jdenticon-value="<?=$user['first_name'] . " " . $user['last_name']?>"></canvas>
                                            <?php
}
} else {
    ?>
                                    <canvas width="48" height="48" data-jdenticon-value="<?=$user['first_name'] . " " . $user['last_name']?>"></canvas>
                                    <?php
}
?>
                                </span>
                                <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                                    <span class="clear"> <span class="block m-t-xs"> <strong class="font-bold"><?=$user['first_name'] . " " . $user['last_name']?></strong>
                                        </span> <span class="text-muted text-xs block padding"> <b class="caret"></b></span> </span> </a>
                                        
                                    
                                        
                                <ul class="dropdown-menu animated fadeInRight m-t-xs">
                                    <!--<li><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_CHANGE_PASSWORD', $langarray)), ['controller' => 'Users', 'action' => 'changePassword'])?></li>-->
                                    <li><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_EDIT_PROFILE', $langarray)), ['controller' => 'Users', 'action' => 'editProfile'])?></li>
                                    <!-- <li>  <?=$this->Html->link(__($this->Custom->getLangSettings('HEADER_LOGOUT', $langarray)), ['controller' => 'Users', 'action' => 'logout'], ['escape' => false])?></li> -->
                                </ul>
                            </div>
                            <p class="roleshow">
                                <?php echo $this->Custom->getuserrolebyid($userrole_id); ?></p>     
                        </li>
                        <?php if (!in_array($user_main_role_id, Configure::read('manage_home_access'))) {?>
                            <li class="<?php
if (($this->request->params['controller'] == 'Home') && ($this->request->params['action'] == 'index')) {
    echo "active selected_li";
}
    ?>">
                                <?=$this->Html->link(__('<i class="fa fa-home"></i> <span class="nav-label">' . $this->Custom->getLangSettings('SIDEBAR_MENU_HOME', $langarray) . '</span>'), ['controller' => 'Home', 'action' => 'index'], ['escape' => false])?>

                        </li>
                       <?php } else {?>
                            <li class="<?php
if (($this->request->params['controller'] == 'Home')) {
    echo "active";
}?>">
                                <a href="#"><i class="fa fa-home"></i> <span class="nav-label"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_HOME', $langarray)?> </span> <span class="fa arrow"></span> </a>
                                <ul class="nav nav-second-level collapse">
                                    <li class="<?php
if (($this->request->params['controller'] == 'Home') && ($this->request->params['action'] == 'index')) {
    echo "active selected_li";
}?>">
                                        <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_HOME', $langarray)), ['controller' => 'Home', 'action' => 'index'], ['escape' => false])?>
                                    </li>
                                    <li class="<?php
if (($controller == 'Home') && ($action == 'manageHome')) {
    echo "selected_li";
}
    ?>"><?=$this->Html->link("Manage Home", ['controller' => 'Home', 'action' => 'manageHome'])?></li>
                                </ul>
                            </li>
                       <?php }?>

                        <?php if (in_array($user_main_role_id, Configure::read('document_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['document_access'] == "1")) {?>
                            <li class="<?php
if (($this->request->params['controller'] == 'Documents')) {
    echo "active";
}
    ?>">
                                <a href="#"><i class="fa fa-files-o"></i> <span class="nav-label"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_DOCUMENT', $langarray)?> </span> <span class="fa arrow"></span> </a>
                                <ul class="nav nav-second-level collapse">
                                    <li class="<?php
if (($controller == 'Documents') && ($action == 'add')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_DOCUMENT_ADD', $langarray)), ['controller' => 'Documents', 'action' => 'add'])?></li>
                                    <li class="<?php
if (($controller == 'Documents') && ($action == 'index')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_DOCUMENT_MANAGE', $langarray)), ['controller' => 'Documents', 'action' => 'index'])?></li>

                                </ul>
                            </li>
                            <!--li>
                                <a href="#"><i class="fa fa-random"></i> <span class="nav-label"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_MTA', $langarray)?></a>

                            </li-->
                        <?php } else {?>
                            <li class="<?php
if (($this->request->params['controller'] == 'Documents')) {
    echo "active selected_li";
}
    ?>"> <?=$this->Html->link(__('<i class="fa fa-files-o"></i><span class="nav-label">' . $this->Custom->getLangSettings('SIDEBAR_MENU_DOCUMENT', $langarray) . '</span>'), ['controller' => 'Documents', 'action' => 'index'], ['escape' => false])?></li>

                        <?php }?>
                        <?php if (in_array($user_main_role_id, Configure::read('manage_permission_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['manage_permission_access'] == "1")): ?>
                            <li class="<?php
if (($this->request->params['controller'] == 'Permission') && ($this->request->params['action'] == 'index')) {
    echo "active selected_li";
}
?>">
                            <?=$this->Html->link(__('<i class="fa fa-lock"></i> <span class="nav-label">' . $this->Custom->getLangSettings('MANAGE_PERMISSION', $langarray) . '</span>'), ['controller' => 'Permission', 'action' => 'index'], ['escape' => false])?>
                        </li>
                        <?php endif;?>
                        <li class="<?php
if (($this->request->params['controller'] == 'Messages') && ($this->request->params['action'] == 'index')) {
    echo "active selected_li";
}
?>">
                                <?=$this->Html->link(__('<i class="fa fa-envelope-o"></i> <span class="nav-label">' . $this->Custom->getLangSettings('SIDEBAR_MENU_MESSAGES', $langarray) . '</span>'), ['controller' => 'Messages', 'action' => 'index'], ['escape' => false])?>

                        </li>

                        <li class="<?php
if (($this->request->params['controller'] == 'NewsAnnouncements')) {
    echo "active";
}

?>">
                            <a href="#"><i class="fa fa-newspaper-o"></i> <span class="nav-label"><?=$this->Custom->getLangSettings('NEWS_ANNOUNCEMENT', $langarray)?> </span> <span class="fa arrow"></span> </a>
                            <ul class="nav nav-second-level collapse">
                            <?php if (in_array($user_main_role_id, Configure::read('add_news_announcement_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['add_news_announcement_access'] == "1")) {
    ?> <li class="<?php
if (($controller == 'NewsAnnouncements') && ($action == 'add')) {
        echo "selected_li";
    }?>"><?=$this->Html->link(__($this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_ADD', $langarray)), ['controller' => 'NewsAnnouncements', 'action' => 'add'])?></li> <?php
}?>
                            <?php // if (in_array($userrole_id, Configure::read('view_news_announcement_access'))) {
?> <li class="<?php
if (($controller == 'NewsAnnouncements') && ($action == 'index')) {

    echo "selected_li";
}
?>"><?=$this->Html->link(__($this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_VIEW', $langarray)), ['controller' => 'NewsAnnouncements', 'action' => 'index'])?></li> <?php
// }
?> </ul></li>
                        <li class="<?php
if (($this->request->params['controller'] == 'Orders') || ($this->request->params['controller'] == 'CostCalculator') || ($this->request->params['controller'] == 'OrdersImport')) {
    echo "active";
}
?>">
                            <a href="#"><i class="fa fa-file-text-o"></i> <span class="nav-label"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_ORDER', $langarray)?></span><span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level collapse">
                            <?php if (in_array($user_main_role_id, Configure::read('save_searched_data_access'))): ?>
                            <li class="<?php
if (($controller == 'Orders') && ($action == 'orderSaveAdvancedSearch')) {
    echo "selected_li";
}
?>"><?=$this->Html->link(__($this->Custom->getLangSettings('ADVANCE_SEARCH_LISTING', $langarray)), ['controller' => 'Orders', 'action' => 'orderSaveAdvancedSearch'])?>
                            </li>
                            <?php endif;?>
                            <?php if (in_array($user_main_role_id, Configure::read('cost_calculator_access'))): ?>
                                <li class="<?php
if (($this->request->params['controller'] == 'CostCalculator')) {
    echo "active";
}?>">
                                    <a href="#"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_COST_CALCULATOR', $langarray)?><span class="fa arrow"></span></a>
                                    <ul class="nav nav-third-level">
                                        <li class="<?php
if (($controller == 'CostCalculator') && ($action == 'add')) {
    echo "selected_li";
}?>">
                                            <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_COST_CALCULATOR_ADD', $langarray)), ['controller' => 'CostCalculator', 'action' => 'add'])?>
                                        </li>
                                        <li class="<?php
if (($controller == 'CostCalculator') && ($action == 'index')) {
    echo "selected_li";
}?>">
                                                <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_COST_CALCULATOR_MANAGE', $langarray)), ['controller' => 'CostCalculator', 'action' => 'index'])?>
                                        </li>
                                    </ul>
                                </li>
                                <?php endif;?>
                                <li class="<?php
if (($controller == 'Orders') && ($action == 'add')) {
    echo "selected_li";
}
?>"><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_CREATE_ORDER', $langarray)), ['controller' => 'Orders', 'action' => 'add'])?>
                                </li>
<!--                                <li class="<?php
if (($controller == 'Orders') && ($action == 'addExisting')) {
    echo "selected_li";
}
?>"><?=$this->Html->link(__($this->Custom->getLangSettings('CREATE_EXISTING_ORDER', $langarray)), ['controller' => 'Orders', 'action' => 'addExisting'])?></li>-->
                                <li class="<?php
$order_processflow_url = '';
if (!empty($search_history)) {
    if (isset($search_history['order_processflow_listing']) && !empty($search_history['order_processflow_listing'])) {
        $order_processflow_url = $search_history['order_processflow_listing'];
    }
}
if (($controller == 'Orders') && ($action == 'addExistingProcessFlow')) {
    echo "selected_li";
}
?>">
                                    <?=$this->Html->link(__($this->Custom->getLangSettings('CREATE_EXISTING_PROCESS_FLOW_ORDER', $langarray)),
    ['controller' => 'Orders', 'action' => 'addExistingProcessFlow', '?' => $order_processflow_url])?>
                                </li>
<li class="<?php
if (($controller == 'Orders') && ($action == 'pcsLotInputRequest')) {
    echo "selected_li";
}
?>">
<?=$this->Html->link(__($this->Custom->getLangSettings('LOT_REQUEST_LISTING', $langarray)),
    ['controller' => 'Orders', 'action' => 'pcsLotInputRequest'])?>
                                </li>                               
<?php if (in_array($user_main_role_id, Configure::read('monthly_report_manage_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['order_manage_access'] == "1")): ?>
                                        <li class="<?php
if (($controller == 'Orders') && ($action == 'monthlyReportManage')) {
    echo "selected_li";
}
?>"><?=$this->Html->link(__($this->Custom->getLangSettings('MONTHLY_REPORT_MANAGE', $langarray)), ['controller' => 'Orders', 'action' => 'monthlyReportManage'])?>
                                        </li>
                                <?php endif;?>
                                <li class="<?php
$order_refer_url = '';
if (!empty($search_history)) {
    if (isset($search_history['order_listing']) && !empty($search_history['order_listing'])) {
        $order_refer_url = $search_history['order_listing'];
    }
}
if (($controller == 'Orders') && ($action == 'index')) {
    echo "selected_li";
}?>">
                                    <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_MANAGE_ORDER', $langarray)), ['controller' => 'Orders', 'action' => 'index', '?' => $order_refer_url])?>
                                </li>
<?php $hide_munu = 1;
if($hide_munu == 0){
?>                                

                <li class="<?php
                        $order_refer_url = '';
                        if (!empty($search_history)) {
                            if (isset($search_history['order_listing']) && !empty($search_history['order_listing'])) {
                                $order_refer_url = $search_history['order_listing'];
                            }
                        }
                        if (($controller == 'Orders') && ($action == 'duplicate-index')) {
                            echo "selected_li";
                        }?>">
                        <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_NEW_MANAGE_ORDER', $langarray)), ['controller' => 'Orders', 'action' => 'duplicate-index', '?' => $order_refer_url])?>
                </li>
<?php
}
?>    
                                <?php if (in_array($user_main_role_id, Configure::read('monthly_report_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['order_manage_access'] == "1")): ?>
                                    <li class="<?php
$monthly_report_order_refer_url = '';
if (!empty($search_history)) {
    if (isset($search_history['monthly_report_order_listing']) && !empty($search_history['monthly_report_order_listing'])) {
        $monthly_report_order_refer_url = $search_history['monthly_report_order_listing'];
    }
}
if (($controller == 'Orders') && ($action == 'ordersReport')) {
    echo "selected_li";
}
?>">
                                        <?=$this->Html->link(__($this->Custom->getLangSettings('ORDERS_REPORT', $langarray)), ['controller' => 'Orders', 'action' => 'ordersReport', '?' => $monthly_report_order_refer_url])?>
                                    </li>
                                    <li class="<?php
$monthly_nonbillback_report_order_refer_url = '';
if (!empty($search_history)) {
    if (isset($search_history['monthly_nonbillback_report_order_listing']) && !empty($search_history['monthly_nonbillback_report_order_listing'])) {
        $monthly_nonbillback_report_order_refer_url = $search_history['monthly_nonbillback_report_order_listing'];
    }
}
if (($controller == 'Orders') && ($action == 'ordersReportNonbillback')) {
    echo "selected_li";
}
?>">
                                        <?=$this->Html->link(__($this->Custom->getLangSettings('ORDERS_REPORT_NONBILLBACK', $langarray)), ['controller' => 'Orders', 'action' => 'ordersReportNonbillback', '?' => $monthly_nonbillback_report_order_refer_url])?>
                                    </li>

                                    <li class="<?php
$monthly_report_site_refer_url = '';
if (!empty($search_history)) {
    if (isset($search_history['monthly_report_site_listing']) && !empty($search_history['monthly_report_site_listing'])) {
        $monthly_report_site_refer_url = $search_history['monthly_report_site_listing'];
    }
}
if (($controller == 'Orders') && ($action == 'ordersReportSite')) {
    echo "selected_li";
}
?>">
                                        <?=$this->Html->link(__($this->Custom->getLangSettings('ORDERS_REPORT_SITE', $langarray)), ['controller' => 'Orders', 'action' => 'ordersReportSite', '?' => $monthly_report_site_refer_url])?>
                                    </li>
                                    <li class="<?php
$monthly_graph_report_site_refer_url = '';
if (!empty($search_history)) {
    if (isset($search_history['monthly_graph_report_site_listing']) && !empty($search_history['monthly_graph_report_site_listing'])) {
        $monthly_graph_report_site_refer_url = $search_history['monthly_graph_report_site_listing'];
    }
}
if (($controller == 'Orders') && ($action == 'ordersGraph')) {
    echo "selected_li";
}
?>">
                                        <!-- <?=$this->Html->link(__($this->Custom->getLangSettings('ORDERS_REPORT_WAFER_GRAPH', $langarray)), ['controller' => 'Orders', 'action' => 'ordersGraph', '?' => $monthly_graph_report_site_refer_url])?>  -->
                                    </li>
                                <?php endif;?>
                                <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['order_manage_access'] == "1")): ?>
                                <li class="<?php
                                $export_order_refer_url = '';
                                if (!empty($search_history)) {
                                    if (isset($search_history['export_order_listing']) && !empty($search_history['export_order_listing'])) {
                                        $export_order_refer_url = $search_history['export_order_listing'];
                                    }
                                }
                                if (($controller == 'Orders') && ($action == 'ordersExport')) {
                                    echo "selected_li";
                                }
                                ?>">
                                    <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_ORDER_EXPORT', $langarray)), ['controller' => 'Orders', 'action' => 'ordersExport', '?' => $export_order_refer_url])?>
                                </li>
                                <?php endif;?>
                                <?php if (in_array($user_main_role_id, Configure::read('import_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['order_manage_access'] == "1")): ?>
                                <li  class="<?php
if (($controller == 'OrdersImport') && ($action == 'import')) {
    echo "selected_li";
}
?>">
                                    <?=$this->Html->link(__($this->Custom->getLangSettings('IMPORT_ORDERS', $langarray)), ['controller' => 'OrdersImport', 'action' => 'import'])?>
                                </li>
                                <li class="<?php
if (($controller == 'Orders') && ($action == 'statusGraph')) {
    echo "selected_li";
}
?>">
                                        <?=$this->Html->link(__($this->Custom->getLangSettings('ORDERS_STATUS_GRAPH', $langarray)), ['controller' => 'Orders', 'action' => 'status-graph'])?>
                                </li>
                                <li class="<?php
if (($controller == 'Orders') && ($action == 'processStepGraph')) {
    echo "selected_li";
}
?>">
                                        <?=$this->Html->link(__($this->Custom->getLangSettings('ORDERS_PROCESS_STEP_GRAPH', $langarray)), ['controller' => 'Orders', 'action' => 'processStepGraph'])?>
                                </li>
                                <li  class="priority_order_excel1">
                                    <?=$this->Html->link(__($this->Custom->getLangSettings('PRIORITY_ORDERS_EXCEL', $langarray)), ['controller' => 'Orders', 'action' => 'priorityOrders'])?>
                                </li>
                                <?php endif;?>
                                <?php if (in_array($user_main_role_id, Configure::read('sample_requests_access'))): ?>
                                    <li class="sample_requests <?php
$sample_request_refer_url = '';
if (!empty($search_history)) {
    if (isset($search_history['samplerequest_listing']) && !empty($search_history['samplerequest_listing'])) {
        $sample_request_refer_url = $search_history['samplerequest_listing'];
    }
}
if (($controller == 'Orders') && ($action == 'sampleRequest')) {
    echo "selected_li";
}
?>">
                                        <?=$this->Html->link(__($this->Custom->getLangSettings('SW_SAMPLE_REQUESTS', $langarray)), ['controller' => 'Orders', 'action' => 'sampleRequest', '?' => $sample_request_refer_url])?>
                                    </li>
                                <?php endif;?>
                            </ul>
                        </li>
                        <!--li class="<?php
if (($this->request->params['controller'] == 'Tickets') && ($this->request->params['action'] == 'index')) {
    echo "active selected_li";
}
?>">
                                <?=$this->Html->link(__('<i class="fa fa-ticket"></i> <span class="nav-label">' . $this->Custom->getLangSettings('SIDEBAR_MENU_TICKETS', $langarray) . '</span>'), ['controller' => 'Tickets', 'action' => 'index'], ['escape' => false])?>

                        </li-->
                        <?php
if (in_array($user_main_role_id, Configure::read('settings_access')) || (isset($user_permissions) && !empty($user_permissions) && ($user_permissions['docs_category_access'] == "1" || $user_permissions['language_access'] == "1" || $user_permissions['smtp_access'] == "1" || $user_permissions['testserver_emails_access'] == "1" || $user_permissions['order_documents_access'] == "1"))) {
    if (($this->request->params['controller'] == 'DbUpdate') || ($this->request->params['controller'] == 'DocumentsCategory') || ($this->request->params['controller'] == 'Users') || ($this->request->params['controller'] == 'OrderDocuments') || ($this->request->params['controller'] == 'LanguageSettings') || $this->request->params['action'] == "smtpSetting" || $this->request->params['action'] == "testServerEmails" || $this->request->params['action'] == "ImecSettings" || $this->request->params['action'] == "index") {
        $class = "active";
    } else {
        $class = "";
    }
    ?>

                        <?php
if (in_array($user_main_role_id, Configure::read('docs_category_access')) || in_array($user_main_role_id, Configure::read('language_access')) || in_array($user_main_role_id, Configure::read('order_documents_access')) || in_array($user_main_role_id, Configure::read('smtp_access')) || (isset($user_permissions) && !empty($user_permissions) && ($user_permissions['docs_category_access'] == "1" || $user_permissions['language_access'] == "1" || $user_permissions['smtp_access'] == "1" || $user_permissions['testserver_emails_access'] == "1" || $user_permissions['smtp_access'] == "1" || $user_permissions['order_documents_access'] == "1"))) {?>
                        <li class="<?=$class?>">
                            <a href="#"><i class="fa fa-cogs"></i> <span class="nav-label"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_SETTINGS', $langarray)?> </span><span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level collapse">
                                <?php if (in_array($user_main_role_id, Configure::read('docs_category_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['docs_category_access'] == "1")): ?>
                                    <li class="<?php
if (($this->request->params['controller'] == 'DocumentsCategory')) {
        echo "active";
    }
        ?>">
                                        <a href="#"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_DOCUMENT_CATEGORY', $langarray)?><span class="fa arrow"></span></a>
                                        <ul class="nav nav-third-level">
                                            <li  class="<?php
if (($controller == 'DocumentsCategory') && ($action == 'add')) {
            echo "selected_li";
        }
        ?>">
                                                     <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_DOCUMENT_CATEGORY_ADD', $langarray)), ['controller' => 'DocumentsCategory', 'action' => 'add'])?>
                                            </li>
                                            <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['docs_category_access'] == "1")): ?>
                                                <li  class="<?php
if (($controller == 'DocumentsCategory') && ($action == 'documentCategoryExport')) {
            echo "selected_li";
        }
        ?>">

                                                <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_DOCUMENT_CATEGORY_EXPORT', $langarray)), ['controller' => 'DocumentsCategory', 'action' => 'documentCategoryExportNew'])?>
                                                </li>
                                                <?php if (Configure::read('is_export_excel') == 1): ?>
                                                <li>
                                                <?=$this->Html->link(__('Export Document Categories'), ['controller' => 'DocumentsCategory', 'action' => 'documentCategoryExportNew'])?>
                                                </li>
                                            <?php endif;
        endif;?>
                                            <li  class="<?php
if (($controller == 'DocumentsCategory') && ($action == 'index')) {
            echo "selected_li";
        }
        ?>">
                                                     <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_DOCUMENT_CATEGORY_MANAGE', $langarray)), ['controller' => 'DocumentsCategory', 'action' => 'index'])?>
                                            </li>
                                        </ul>
                                    </li>
                                <?php endif;?>
                                <li class="<?php
if (($this->request->params['controller'] == 'OrderDocuments')) {
            echo "active";
        }?>">
                                        <a href="#"><?=$this->Custom->getLangSettings('ORDER_DOCUMENTS', $langarray)?><span class="fa arrow"></span></a>
                                        <ul class="nav nav-third-level">
                                            <?php if (in_array($user_main_role_id, Configure::read('order_documents_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['order_documents_access'] == "1")): ?>
                                                <li class="<?php
if (($controller == 'OrderDocuments') && ($action == 'add')) {
            echo "selected_li";
        }
        ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('DOCUMENT_CREATE_TITLE', $langarray)), ['controller' => 'OrderDocuments', 'action' => 'add'])?>
                                                </li>
                                                <?php if (in_array($userrole_id, Configure::read('export_menu_access'))): ?>
                                                    <li class="<?php if (($controller == 'OrderDocuments') && ($action == 'export')) {echo "selected_li";}?>">
                                                        <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_DOCUMENT_NAME_EXPORT', $langarray)), ['controller' => 'OrderDocuments', 'action' => 'OrderDocumentsExportNew'])?>
                                                    </li>
                                                    <?php if (Configure::read('is_export_excel') == 1): ?>
                                                    <li>
                                                        <?=$this->Html->link(__('Export Document Name'), ['controller' => 'OrderDocuments', 'action' => 'OrderDocumentsExportNew'])?>
                                                    </li>
                                                    <?php endif;
        endif;
        if (in_array($userrole_id, Configure::read('import_menu_access'))): ?>
                                                    <li  class="<?php if (($controller == 'OrderDocuments') && ($action == 'import-data')) {echo "selected_li";}?>">
                                                        <?=$this->Html->link(__($this->Custom->getLangSettings('IMPORT_DOCUMENT_NAME', $langarray)), ['controller' => 'OrderDocuments', 'action' => 'import-data'])?>
                                                    </li>

                                                <?php endif;?>

                                                <li class="<?php
if (($controller == 'OrderDocuments') && ($action == 'index')) {
            echo "selected_li";
        }
        ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_DOCUMENT_NAME_MANAGE', $langarray)), ['controller' => 'OrderDocuments', 'action' => 'index'])?>
                                            </li>
                                            <?php endif;?>
                                        </ul>
                                </li>
                                <?php if (in_array($user_main_role_id, Configure::read('language_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['language_access'] == "1")): ?>
                                    <?php // if (in_array($userrole_id, Configure::read('language_setting_access'))) { ?>

                                    <!-- BOC- Language menu for live-->
                                    <!-- <li class="<?php
if (($this->request->params['controller'] == 'LanguageSettings') && ($this->request->params['action'] == 'index')) {
            echo "selected_li";
        }
        ?>">
                                            <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_LANGUAGE_SETTINGS', $langarray)), ['controller' => 'LanguageSettings', 'action' => 'index'])?>
                                    </li> -->
                                    <?php /* if (in_array($userrole_id, Configure::read('export_menu_access'))) : ?>
        <li  class="<?php
        if (($controller == 'LanguageSettings') && ($action == 'languageSettingExport')) {
        echo "selected_li";
        }
        ?>"><?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_LANGUAGE_SETTINGS_EXPORT', $langarray)), ['controller' => 'LanguageSettings', 'action' => 'languageSettingExport']) ?>
        </li>
        <?php endif; */?>
                                        <!-- EOC- language menu for live -->

                                        <!-- BOC- language menu for test server -->
                                        <li class="<?php
if (($this->request->params['controller'] == 'LanguageSettings')) {
            echo "active";
        }
        ?>">
                                        <a href="#"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_LANGUAGE_SETTINGS', $langarray)?><span class="fa arrow"></span></a>
                                        <ul class="nav nav-third-level">
                                            <?php if (in_array($userrole_id, Configure::read('export_menu_access'))): ?>
                                                <li  class="<?php
if (($controller == 'LanguageSettings') && ($action == 'languageSettingExport')) {
            echo "selected_li";
        }
        ?>">
                                                <!--?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_LANGUAGE_SETTINGS_EXPORT', $langarray)), ['controller' => 'LanguageSettings', 'action' => 'languageSettingExport']) ?-->
                                                <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_LANGUAGE_SETTINGS_EXPORT', $langarray)), ['controller' => 'LanguageSettings', 'action' => 'languageSettingExportNew'])?>
                                                </li>
                                                <?php if (Configure::read('is_export_excel') == 1): ?>
                                                <li><?=$this->Html->link(__('Export Language Settings'), ['controller' => 'LanguageSettings', 'action' => 'languageSettingExportNew'])?>
                                                </li>
                                                <?php endif;
        endif;?>
                                                <?php if (in_array($userrole_id, Configure::read('import_menu_access'))): ?>
                                                <li  class="<?php
if (($controller == 'LanguageSettings') && ($action == 'import')) {
            echo "selected_li";
        }
        ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('IMPORT_LANGUAGE_SETTINGS', $langarray)), ['controller' => 'LanguageSettings', 'action' => 'import'])?></li>

                                            <?php endif;?>
                                            <li  class="<?php
if (($controller == 'LanguageSettings') && ($action == 'index')) {
            echo "selected_li";
        }
        ?>">
                                                <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_LANGUAGE_SETTINGS_MANAGE', $langarray)), ['controller' => 'LanguageSettings', 'action' => 'index'])?>
                                            </li>
                                        </ul>
                                    </li>
                                <!-- EOC- language menu for test server -->


                                <?php // } ?>
                                    <?php endif;?>

                                    <?php if (in_array($user_main_role_id, Configure::read('smtp_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['smtp_access'] == "1")) {?>
                                    <li class="<?php
if (($this->request->params['controller'] == 'Users') && ($this->request->params['action'] == 'smtpSetting')) {
            echo "selected_li";
        }
            ?>">
                                            <?=$this->Html->link($this->Custom->getLangSettings('SMTP_FIELD_SETTINGS', $langarray), ['controller' => 'Users', 'action' => 'smtp_setting']);?>
                                    </li>

                                    <?php }?>
                                    <?php  if (in_array($user_main_role_id, Configure::read('testserver_emails_access'))  || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['testserver_emails_access'] == "1")) { ?>
        <li class="<?php
        if (($this->request->params['controller'] == 'Users') && ($this->request->params['action'] == 'testServerEmails')) {
        echo "selected_li";
        }
        ?>">
        <?= $this->Html->link($this->Custom->getLangSettings('SIDEBAR_MENU_TESTSERVER_EMAILS', $langarray), ['controller' => 'Users', 'action' => 'testServerEmails']);?>
        </li>
        <?php } ?>

        <?php
        $imec_setting = Configure::read('IMAC_SETTINGS');
        if ($imec_setting == 0) {?>
            <li class="<?php
            if (($this->request->params['controller'] == 'Users') && ($this->request->params['action'] == 'ImecSettings')) {
                        echo "selected_li";
                    }
                        ?>">
            <?=$this->Html->link($this->Custom->getLangSettings('IMEC_SETTINGS_TITLE', $langarray), ['controller' => 'Users', 'action' => 'ImecSettings']);?>
        </li>
        <?php }?>
        
        
       <?php
        $test_db = Configure::read('DB_UPDATE_INTERFACE');
        if($test_db == '0'){
            if (in_array($user_main_role_id, Configure::read('super_admin_access'))){ ?>  
        <li class="<?php
        if (($this->request->params['controller'] == 'DbUpdate') && ($this->request->params['action'] == 'index')) {
                    echo "selected_li";
                }
                ?>">
        <?=$this->Html->link($this->Custom->getLangSettings('testserver_db_update', $langarray), ['controller' => 'DbUpdate', 'action' => 'index']);?>
    </li>
        <?php } } ?>





                                    <!--li>
                                                <a href="#"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_PROVIDER_ORGANIZATION', $langarray)?><span class="fa arrow"></span> </a>

                                                <ul class="nav nav-third-level">
                                                    <li>
                                                        <a href="#"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_PROVIDER_ORGANIZATION_ADD', $langarray)?></a>
                                                    </li>
                                                    <li>
                                                        <a href="#"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_PROVIDER_ORGANIZATION_MANAGE', $langarray)?></a>
                                                    </li>
                                                </ul>


                                            </li-->
                            </ul>
                        </li>
                    <?php }
}
?>
                        <?php
if (in_array($user_main_role_id, Configure::read('organization_settings_access')) || (isset($user_permissions) && !empty($user_permissions) && ($user_permissions['bu_access'] == "1" || $user_permissions['departments_access'] == "1" || $user_permissions['measurement_type_access'] == "1" || $user_permissions['measurement_type_values_access'] == "1" || $user_permissions['bu_manage_access'] == "1" || $user_permissions['process_type_manage_access'] == "1" || $user_permissions['process_flow_access'] == "1" || $user_permissions['process_params_manage_access'] == "1" || $user_permissions['process_values_manage_access'] == "1" || $user_permissions['recipes_access'] == "1" || $user_permissions['sites_access'] == "1" || $user_permissions['shipping_menu_access'] == "1" || $user_permissions['tool_area_access'] == "1" || $user_permissions['tools_access'] == "1" || $user_permissions['wafer_type_view_access'] == "1" || $user_permissions['wafer_type_access'] == "1"))) {
    if (($this->request->params['controller'] == 'ProcessFlow') || ($this->request->params['controller'] == 'ShippingCharges') || ($this->request->params['controller'] == 'RecipeGroups') || ($this->request->params['controller'] == 'Recipes') || ($this->request->params['controller'] == 'Tools') || ($this->request->params['controller'] == 'ProcessType') || ($this->request->params['controller'] == 'ProcessParameters') || ($this->request->params['controller'] == 'ProcessParameterValues') || ($this->request->params['controller'] == 'Synonyms') || ($this->request->params['controller'] == 'ToolsArea') || ($this->request->params['controller'] == 'WaferTypes') || ($this->request->params['controller'] == 'MeasurementType') || ($this->request->params['controller'] == 'MeasurementTypeValues') || ($this->request->params['controller'] == 'BusinessUnits') || ($this->request->params['controller'] == 'Departments')
        || ($this->request->params['controller'] == 'Sites')
        || ($this->request->params['controller'] == 'Bu')
        || ($this->request->params['controller'] == 'BusinessLotTurn')
        || ($this->request->params['controller'] == 'BusinessEuvTools')
        || ($this->request->params['controller'] == 'Tags') ) {
        $class = "active";
    } else {
        $class = "";
    }
    ?>


        <li  class="<?=$class?>">
            <a href="#"><i class="fa fa-cog"></i> <span class="nav-label"><?=$this->Custom->getLangSettings('COMMON_ORGANIZATION_SETTINGS', $langarray)?> </span><span class="fa arrow"></span></a>
            <ul class="nav nav-second-level collapse">
            <?php /** BusinessUnits Menu- chahat */?>
            <?php if (in_array($user_main_role_id, Configure::read('bu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['bu_access'] == "1")): ?>
            <li class="<?php
            if (($this->request->params['controller'] == 'Bu')) {
                echo "active";
            }
            ?>">
            <a href="#"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_BU', $langarray)?> <span class="fa arrow"></span></a>
            <ul class="nav nav-third-level">
            <li  class="<?php
            if (($controller == 'Bu') && ($action == 'add')) {
                echo "selected_li";
            }
            ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_BU_ADD', $langarray)), ['controller' => 'Bu', 'action' => 'add'])?>
                                            </li>



                <?php if (in_array($user_main_role_id, Configure::read('export_menu_access'))): ?>
                         <li  class="<?php
                if (($controller == 'Bu') && ($action == 'export-data')) {
                        echo "selected_li";
                    }
                    ?>">
                                            <!--?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_BU_EXPORT', $langarray)), ['controller' => 'Bu', 'action' => 'export-data']) ?-->
                                            <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_BU_EXPORT', $langarray)), ['controller' => 'Bu', 'action' => 'buExportNew'])?>
                                            </li>
                                            <?php if (Configure::read('is_export_excel') == 1): ?>
                                            <li><?=$this->Html->link(__('Export Business Units'), ['controller' => 'Bu', 'action' => 'buExportNew'])?>
                                            </li>
                                            <?php endif;
                    endif;?>
                                            <?php if (in_array($user_main_role_id, Configure::read('import_menu_access'))): ?>
                                            <li  class="<?php
                    if (($controller == 'Bu') && ($action == 'import-data')) {
                            echo "selected_li";
                        }
                    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('IMPORT_BU', $langarray)), ['controller' => 'Bu', 'action' => 'import-data'])?>
                                            </li>
                                            <?php endif;?>
                                            <li  class="<?php
                        $bu_refer_url = '';
                            if (!empty($search_history)) {
                                if (isset($search_history['bu_listing']) && !empty($search_history['bu_listing'])) {
                                    $bu_refer_url = $search_history['bu_listing'];
                                }
                            }
                            if (($controller == 'Bu') && ($action == 'index')) {
                                echo "selected_li";
                            }
                            ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_BU_MANAGE', $langarray)), ['controller' => 'Bu', 'action' => 'index', '?' => $bu_refer_url])?>
                                        </li>

                                    </ul>
        </li><?php endif;?>


        <?php if (Configure::read('BU_SETTINGS') == 0):
            if (in_array($user_main_role_id, Configure::read('super_admin_access'))):
            ?>                   
        <li class="<?php
            if (($this->request->params['controller'] == 'BusinessLotTurn')) {
                echo "active";
            }
            ?>">
            <a href="#"><?=$this->Custom->getLangSettings('BUSINESS_SETTING_LOT_TURN', $langarray)?> <span class="fa arrow"></span></a>
            <ul class="nav nav-third-level">
                <li>
                    <li  class="<?php
                        if (($controller == 'BusinessSettings') && ($action == 'EVU')) {
                            echo "selected_li";
                        }
                        ?>">
                        <?=$this->Html->link(__($this->Custom->getLangSettings('ADD_BUSINESS_LOT_TURN', $langarray)), ['controller' => 'BusinessLotTurn', 'action' => 'add'])?>
                    </li>
                </li>
                <li>
                    <li  class="<?php
                        if (($controller == 'BusinessLotTurn') && ($action == 'index')) {
                            echo "selected_li";
                        }
                        ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('BUSINESS_SETTING_LOT_TURN_MANAGE', $langarray)), ['controller' => 'BusinessLotTurn', 'action' => 'index'])?>
                    </li>
                </li>
                
            </ul>
        </li>

        <li class="<?php
            if (($this->request->params['controller'] == 'BusinessEuvTools')) {
                echo "active";
            }
            ?>">
            <a href="#"><?=$this->Custom->getLangSettings('BUSINESS_SETTING_EVU_TOOL', $langarray)?> <span class="fa arrow"></span></a>
            <ul class="nav nav-third-level">
                <li>
                    <li  class="<?php
                        if (($controller == 'BusinessEuvTools') && ($action == 'index')) {
                            echo "selected_li";
                        }
                        ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('BUSINESS_SETTING_EUV_TOOL_MANAGE', $langarray)), ['controller' => 'BusinessEuvTools', 'action' => 'index'])?>
                    </li>
                </li>
                <li>
                    <li  class="<?php
                        if (($controller == 'BusinessEuvTools') && ($action == 'EVU')) {
                            echo "selected_li";
                        }
                        ?>">
                        <?=$this->Html->link(__($this->Custom->getLangSettings('BUSINESS_SETTING_EUV_TOOL_ADD', $langarray)), ['controller' => 'BusinessEuvTools', 'action' => 'add'])?>
                    </li>
                </li>
            </ul>
        </li> 
        <?php
        endif; 
         endif; 
        ?>               

                                <!-- Departments menu -->
                                <?php if (in_array($user_main_role_id, Configure::read('departments_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['departments_access'] == "1")): ?>
                                        <li class="<?php
if (($this->request->params['controller'] == 'Departments')) {
        echo "active";
    }
    ?>">
                                            <a href="#"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_DEPARTMENT', $langarray)?> <span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <li>
                                                <li  class="<?php
if (($controller == 'Departments') && ($action == 'add')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_DEPARTMENT_ADD', $langarray)), ['controller' => 'Departments', 'action' => 'add'])?></li>
                                            </li>
                                        <li>
                                        <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['departments_access'] == "1")): ?>
                                        <li  class="<?php
if (($controller == 'Departments') && ($action == 'departmentsExport')) {
        echo "selected_li";
    }
    ?>">
                                        <!--?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_CUSTOMER_DEPARTMENTS_EXPORT', $langarray)), ['controller' => 'Departments', 'action' => 'departmentsExport']) ?-->
                                        <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_CUSTOMER_DEPARTMENTS_EXPORT', $langarray)), ['controller' => 'Departments', 'action' => 'departmentsExportNew'])?>
                                        </li>
                                        <?php if (Configure::read('is_export_excel') == 1): ?>
                                        <li>
                                            <?=$this->Html->link(__('Export Departments'), ['controller' => 'Departments', 'action' => 'departmentsExportNew'])?>
                                        </li>
                                        <?php endif;
    endif;?>
                                        <?php if (in_array($user_main_role_id, Configure::read('import_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['departments_access'] == "1")): ?>
                                        <li  class="<?php
if (($controller == 'Departments') && ($action == 'import')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('IMPORT_DEPARTMENT', $langarray)), ['controller' => 'Departments', 'action' => 'import'])?></li>
                                        <?php endif;?>
                                        <li  class="<?php
$department_refer_url = '';
    if (!empty($search_history)) {
        if (isset($search_history['department_listing']) && !empty($search_history['department_listing'])) {
            $department_refer_url = $search_history['department_listing'];
        }
    }
    if (($controller == 'Departments') && ($action == 'index')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_DEPARTMENT_MANAGE', $langarray)), ['controller' => 'Departments', 'action' => 'index', '?' => $department_refer_url])?>
                                        </li>
                                    </ul>
                                </li>
                                <?php endif;?>

                                <?php if (in_array($user_main_role_id, Configure::read('measurement_type_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['measurement_type_access'] == "1")): ?>
                                        <li class="<?php
if (($this->request->params['controller'] == 'MeasurementType')) {
        echo "active";
    }
    ?>">
                                            <a href="#"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE', $langarray)?><span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <?php if (in_array($user_main_role_id, Configure::read('measurement_type_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['measurement_type_access'] == "1")): ?>
                                                    <li class="<?php
if (($controller == 'MeasurementType') && ($action == 'add')) {
        echo "selected_li";
    }
    ?>">
                                                    <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_ADD', $langarray)), ['controller' => 'MeasurementType', 'action' => 'add'])?></li>
                                                <?php endif;?>
                                                <li class="<?php
if (($controller == 'MeasurementType') && ($action == 'index')) {
        echo "selected_li";
    }
    ?>"> <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_LISTING', $langarray)), ['controller' => 'MeasurementType', 'action' => 'index'])?></li>

                                                <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['measurement_type_access'] == "1")): ?>
                                                    <li class="<?php
if (($controller == 'MeasurementType') && ($action == 'measurementTypeExport')) {
        echo "selected_li";
    }
    ?>">
                                                    <!--?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_EXPORT', $langarray)), ['controller' => 'MeasurementType', 'action' => 'measurementTypeExport']) ?-->
                                                    <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_EXPORT', $langarray)), ['controller' => 'MeasurementType', 'action' => 'measurementTypeExportNew'])?>
                                                    </li>
                                                    <?php if (Configure::read('is_export_excel') == 1): ?>
                                                    <li>
                                                    <?=$this->Html->link(__('Export Measurement Type'), ['controller' => 'MeasurementType', 'action' => 'measurementTypeExportNew'])?>
                                                    </li>
                                                <?php endif;
    endif;?>
                                                <?php if (in_array($user_main_role_id, Configure::read('import_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['measurement_type_access'] == "1")): ?>
                                                <li  class="<?php
if (($controller == 'MeasurementType') && ($action == 'import')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('IMPORT_MEASUREMENT_TYPE', $langarray)), ['controller' => 'MeasurementType', 'action' => 'import'])?>
                                                    </li>
                                                   <?php endif;?>
                                            </ul>
                                        </li>

                                    <?php endif;?>

                                      <?php if (in_array($user_main_role_id, Configure::read('measurement_type_values_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['measurement_type_values_access'] == "1")): ?>
                                        <li class="<?php
if (($this->request->params['controller'] == 'MeasurementTypeValues')) {
        echo "active";
    }
    ?>">
                                            <a href="#"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_VALUES', $langarray)?><span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <?php if (in_array($user_main_role_id, Configure::read('measurement_type_values_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['measurement_type_values_access'] == "1")): ?>
                                                    <li class="<?php
if (($controller == 'MeasurementTypeValues') && ($action == 'add')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_VALUES_ADD', $langarray)), ['controller' => 'MeasurementTypeValues', 'action' => 'add'])?></li>
                                                <?php endif;?>
                                                <li class="<?php
if (($controller == 'MeasurementTypeValues') && ($action == 'index')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_VALUES_LISTING', $langarray)), ['controller' => 'MeasurementTypeValues', 'action' => 'index'])?></li>

                                                <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['measurement_type_values_access'] == "1")): ?>
                                                    <li class="<?php
if (($controller == 'MeasurementTypeValues') && ($action == 'measurementTypeValueExport')) {
        echo "selected_li";
    }
    ?>">
                                                        <!--?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_VALUE_EXPORT', $langarray)), ['controller' => 'MeasurementTypeValues', 'action' => 'measurementTypeValueExport']) ?-->
                                                        <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_VALUE_EXPORT', $langarray)), ['controller' => 'MeasurementTypeValues', 'action' => 'measurementTypeValueExportNew'])?>
                                                    </li>
                                                    <?php if (Configure::read('is_export_excel') == 1): ?>
                                                    <li>
                                                    <?=$this->Html->link(__('Export Measurement Type Value'), ['controller' => 'MeasurementTypeValues', 'action' => 'measurementTypeValueExportNew'])?>
                                                    </li>
                                                <?php endif;
    endif;?>
                                                <?php if (in_array($user_main_role_id, Configure::read('import_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['measurement_type_values_access'] == "1")): ?>
                                                <li  class="<?php
if (($controller == 'MeasurementTypeValues') && ($action == 'import')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('IMPORT_MEASUREMENT_TYPE_VALUES', $langarray)), ['controller' => 'MeasurementTypeValues', 'action' => 'import'])?>
                                                    </li>
                                                 <?php endif;?>
                                            </ul>
                                        </li>

                                    <?php endif;?>



                                <?php /** to be hidden for the time being "Measurement Start"*/?>

                                     <?php /* if (in_array($userrole_id, Configure::read('measurement_type_access')) || in_array($userrole_id, Configure::read('measurement_type_values_access'))) :
    if (($this->request->params['controller'] == 'MeasurementType')  || ($this->request->params['controller'] == 'MeasurementTypeValues')) {
    $iclass = "active";
    } else {
    $iclass = "";
    }
    ?>
    <li class="<?= $iclass ?>">
    <a href="#"><?= $this->Custom->getLangSettings('MEASUREMENT_TITLE', $langarray) ?><span class="fa arrow"></span></a>
    <ul class="nav nav-third-level collapse">
    <?php  if (in_array($userrole_id, Configure::read('measurement_type_access'))) :  ?>
    <li class="<?php
    if (($this->request->params['controller'] == 'MeasurementType')) {
    echo "active";
    }
    ?>">
    <a href="#"><?= $this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE', $langarray)  ?><span class="fa arrow"></span></a>
    <ul class="nav nav-fourth-level">
    <?php if (in_array($userrole_id, Configure::read('measurement_type_access'))) : ?>
    <li class="<?php
    if (($controller == 'MeasurementType') && ($action == 'add')) {
    echo "selected_li";
    }
    ?>">
    <?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_ADD', $langarray)), ['controller' => 'MeasurementType', 'action' => 'add']) ?></li>
    <?php endif; ?>
    <li class="<?php
    if (($controller == 'MeasurementType') && ($action == 'index')) {
    echo "selected_li";
    }
    ?>"> <?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_LISTING', $langarray)), ['controller' => 'MeasurementType', 'action' => 'index']) ?></li>

    <?php if (in_array($userrole_id, Configure::read('export_menu_access'))) : ?>
    <li class="<?php
    if (($controller == 'MeasurementType') && ($action == 'measurementTypeExport')) {
    echo "selected_li";
    }
    ?>"> <?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_EXPORT', $langarray)), ['controller' => 'MeasurementType', 'action' => 'measurementTypeExport']) ?>
    </li>
    <?php endif; ?>
    </ul>
    </li>

    <?php endif; ?>

    <?php if (in_array($userrole_id, Configure::read('measurement_type_values_access'))) : ?>
    <li class="<?php
    if (($this->request->params['controller'] == 'MeasurementTypeValues')) {
    echo "active";
    }
    ?>">
    <a href="#"><?= $this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_VALUES', $langarray)  ?><span class="fa arrow"></span></a>
    <ul class="nav nav-fourth-level">
    <?php if (in_array($userrole_id, Configure::read('measurement_type_values_access'))) : ?>
    <li class="<?php
    if (($controller == 'MeasurementTypeValues') && ($action == 'add')) {
    echo "selected_li";
    }
    ?>"><?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_VALUES_ADD', $langarray)), ['controller' => 'MeasurementTypeValues', 'action' => 'add']) ?></li>
    <?php endif; ?>
    <li class="<?php
    if (($controller == 'MeasurementTypeValues') && ($action == 'index')) {
    echo "selected_li";
    }
    ?>"><?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_VALUES_LISTING', $langarray)), ['controller' => 'MeasurementTypeValues', 'action' => 'index']) ?></li>

    <?php if (in_array($userrole_id, Configure::read('export_menu_access'))) : ?>
    <li class="<?php
    if (($controller == 'MeasurementTypeValues') && ($action == 'measurementTypeValueExport')) {
    echo "selected_li";
    }
    ?>"><?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_VALUE_EXPORT', $langarray)), ['controller' => 'MeasurementTypeValues', 'action' => 'measurementTypeValueExport']) ?>
    </li>
    <?php endif; ?>

    </ul>
    </li>
    <?php endif; ?>
    </ul>
    </li>
    <?php endif;  */?>
                                          <?php /** Measurement end */?>
                                    <?php if (in_array($user_main_role_id, Configure::read('bu_manage_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['bu_manage_access'] == "1")) {?>
                                    <li class="<?php
if (($this->request->params['controller'] == 'BusinessUnits')) {
        echo "active";
    }
        ?>">
                                            <a href="#"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_CUSTOMER_ORGANIZATION', $langarray)?> <span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <li>
                                                <li  class="<?php
if (($controller == 'BusinessUnits') && ($action == 'add')) {
            echo "selected_li";
        }
        ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_CUSTOMER_ORGANIZATION_ADD', $langarray)), ['controller' => 'BusinessUnits', 'action' => 'add'])?></li>
                                        </li>
                                        <li>
                                        <li  class="<?php
if (($controller == 'BusinessUnits') && ($action == 'index')) {
            echo "selected_li";
        }
        ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_CUSTOMER_ORGANIZATION_MANAGE', $langarray)), ['controller' => 'BusinessUnits', 'action' => 'index'])?>
                                        </li>
                                        <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['bu_manage_access'] == "1")): ?>
                                        <li  class="<?php
if (($controller == 'BusinessUnits') && ($action == 'businessUnitExport')) {
            echo "selected_li";
        }
        ?>">
                                        <!--?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_CUSTOMER_ORGANIZATION_EXPORT', $langarray)), ['controller' => 'BusinessUnits', 'action' => 'businessUnitExport']) ?-->
                                        <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_CUSTOMER_ORGANIZATION_EXPORT', $langarray)), ['controller' => 'BusinessUnits', 'action' => 'businessUnitExportNew'])?>
                                        </li>
                                        <?php if (Configure::read('is_export_excel') == 1): ?>
                                        <li>
                                        <?=$this->Html->link(__('Export Organizations'), ['controller' => 'BusinessUnits', 'action' => 'businessUnitExportNew'])?>
                                        </li>
                                        <?php endif;
        endif;?>
                                        <?php if (in_array($user_main_role_id, Configure::read('import_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['bu_manage_access'] == "1")): ?>
                                        <li  class="<?php
if (($controller == 'BusinessUnits') && ($action == 'import')) {
            echo "selected_li";
        }
        ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('IMPORT_ORGANIZATION', $langarray)), ['controller' => 'BusinessUnits', 'action' => 'import'])?>
                                        </li>
                                       <?php endif;?>
                                    </ul>
                                </li>
                                <?php }?>
                                <!-- Process Area -->
                                <?php if (in_array($user_main_role_id, Configure::read('process_type_manage_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['process_type_manage_access'] == "1")): ?>
                                        <li class="<?php
if (($this->request->params['controller'] == 'ProcessType')) {
        echo "active";
    }
    ?>">
                                            <a href="#"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_PROCESS_TYPE', $langarray)?><span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <?php if (in_array($user_main_role_id, Configure::read('process_type_manage_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['process_type_manage_access'] == "1")): ?>
                                                    <li class="<?php
if (($controller == 'ProcessType') && ($action == 'add')) {
        echo "selected_li";
    }
    ?>">
                                                            <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_PROCESS_TYPE_ADD', $langarray)), ['controller' => 'ProcessType', 'action' => 'add'])?>
                                                    </li>
                                                <?php endif;?>
                                                <li class="<?php
$processtype_url = '';
    if (!empty($search_history)) {
        if (isset($search_history['processtype_listing']) && !empty($search_history['processtype_listing'])) {
            $processtype_url = $search_history['processtype_listing'];
        }
    }
    if (($controller == 'ProcessType') && ($action == 'index')) {
        echo "selected_li";
    }
    ?>">
                                                        <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_PROCESS_TYPE_MANAGE', $langarray)), ['controller' => 'ProcessType', 'action' => 'index', '?' => $processtype_url])?>
                                                </li>
                                                <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && isset($user_permissions) && !empty($user_permissions) && $user_permissions['process_type_manage_access'] == "1")): ?>
                                                    <li class="<?php
if (($controller == 'ProcessType') && ($action == 'processTypeExport')) {
        echo "selected_li";
    }
    ?>">
                                                            <!--?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_PROCESS_TYPE_EXPORT', $langarray)), ['controller' => 'ProcessType', 'action' => 'processTypeExport']) ?-->
                                                            <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_PROCESS_TYPE_EXPORT', $langarray)), ['controller' => 'ProcessType', 'action' => 'processTypeExportNew'])?>
                                                    </li>
                                                    <?php if (Configure::read('is_export_excel') == 1): ?>
                                                    <li>
                                                        <?=$this->Html->link(__('Export Process Area'), ['controller' => 'ProcessType', 'action' => 'processTypeExportNew'])?>
                                                    </li>
                                                <?php endif;
    endif;?>
                                                <?php if (in_array($user_main_role_id, Configure::read('import_menu_access')) || (isset($user_permissions) && isset($user_permissions) && !empty($user_permissions) && $user_permissions['process_type_manage_access'] == "1")): ?>
                                                    <li  class="<?php
if (($controller == 'ProcessType') && ($action == 'import')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('IMPORT_PROCESS_TYPE', $langarray)), ['controller' => 'ProcessType', 'action' => 'import'])?>
                                                    </li>
                                                 <?php endif;?>

                                            </ul>
                                        </li>

                                    <?php endif;?>

                                    <!-- Process Parameter-->
                                    <?php if (in_array($user_main_role_id, Configure::read('process_params_manage_access')) || (isset($user_permissions) && isset($user_permissions) && !empty($user_permissions) && $user_permissions['process_params_manage_access'] == "1")): ?>
                                        <li class="<?php
if (($this->request->params['controller'] == 'ProcessParameters')) {
        echo "active";
    }
    ?>">
                                            <a href="#"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_PROCESS_PARAMETER', $langarray)?><span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <?php if (in_array($user_main_role_id, Configure::read('process_params_manage_access')) || (isset($user_permissions) && isset($user_permissions) && !empty($user_permissions) && $user_permissions['process_params_manage_access'] == "1")): ?>
                                                    <li class="<?php
if (($controller == 'ProcessParameters') && ($action == 'add')) {
        echo "selected_li";
    }
    ?>">
                                                            <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_PROCESS_PARAMETER_ADD', $langarray)), ['controller' => 'ProcessParameters', 'action' => 'add'])?>
                                                    </li>
                                                <?php endif;?>
                                                <li class="<?php
$proc_param_url = '';
    if (!empty($search_history)) {
        if (isset($search_history['proc_param_listing']) && !empty($search_history['proc_param_listing'])) {
            $proc_param_url = $search_history['proc_param_listing'];
        }
    }
    if (($controller == 'ProcessParameters') && ($action == 'index')) {
        echo "selected_li";
    }
    ?>">
                                                        <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_PROCESS_PARAMETER_MANAGE', $langarray)), ['controller' => 'ProcessParameters', 'action' => 'index', '?' => $proc_param_url])?>
                                                </li>
                                                <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && isset($user_permissions) && !empty($user_permissions) && $user_permissions['process_params_manage_access'] == "1")): ?>
                                                    <li class="<?php
if (($controller == 'ProcessParameters') && ($action == 'processParameterExport')) {
        echo "selected_li";
    }
    ?>">
                                                            <!--?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_PROCESS_PARAMETER_EXPORT', $langarray)), ['controller' => 'ProcessParameters', 'action' => 'processParameterExport']) ?-->
                                                            <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_PROCESS_PARAMETER_EXPORT', $langarray)), ['controller' => 'ProcessParameters', 'action' => 'processParameterExportNew'])?>
                                                    </li>
                                                    <?php if (Configure::read('is_export_excel') == 1): ?>
                                                    <li>
                                                    <?=$this->Html->link(__('Export Process Parameters'), ['controller' => 'ProcessParameters', 'action' => 'processParameterExportNew'])?>
                                                    </li>
                                                <?php endif;
    endif;?>
                                                    <?php if (in_array($user_main_role_id, Configure::read('import_menu_access')) || (isset($user_permissions) && isset($user_permissions) && !empty($user_permissions) && $user_permissions['process_params_manage_access'] == "1")): ?>
                                                 <li  class="<?php
if (($controller == 'ProcessParameters') && ($action == 'import')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('IMPORT_PROCESS_PARAMETER', $langarray)), ['controller' => 'ProcessParameters', 'action' => 'import'])?></li>
                                                <?php endif;?>
                                            </ul>
                                        </li>
                                    <?php endif;?>
                                    <!-- Process parameter value-->
                                    <?php if (in_array($user_main_role_id, Configure::read('process_values_manage_access')) || (isset($user_permissions) && isset($user_permissions) && !empty($user_permissions) && $user_permissions['process_values_manage_access'] == "1")): ?>
                                        <li class="<?php
if (($this->request->params['controller'] == 'ProcessParameterValues')) {
        echo "active";
    }
    ?>">
                                            <a href="#"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_PARAMETER_VALUES', $langarray)?><span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <?php if (in_array($user_main_role_id, Configure::read('process_values_manage_access')) || (isset($user_permissions) && isset($user_permissions) && !empty($user_permissions) && $user_permissions['process_values_manage_access'] == "1")): ?>
                                                    <li class="<?php
if (($controller == 'ProcessParameterValues') && ($action == 'add')) {
        echo "selected_li";
    }
    ?>">
                                                            <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_PARAMETER_VALUES_ADD', $langarray)), ['controller' => 'ProcessParameterValues', 'action' => 'add'])?>
                                                    </li>
                                                <?php endif;?>
                                                <li class="<?php
$pro_par_val_url = '';
    if (!empty($search_history)) {
        if (isset($search_history['pro_par_val_listing']) && !empty($search_history['pro_par_val_listing'])) {
            $pro_par_val_url = $search_history['pro_par_val_listing'];
        }
    }
    if (($controller == 'ProcessParameterValues') && ($action == 'index')) {
        echo "selected_li";
    }
    ?>">
                                                        <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_PARAMETER_VALUES_MANAGE', $langarray)), ['controller' => 'ProcessParameterValues', 'action' => 'index', '?' => $pro_par_val_url])?>
                                                </li>
                                                <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['process_values_manage_access'] == "1")): ?>
                                                    <li class="<?php
if (($controller == 'ProcessParameterValues') && ($action == 'processParameterValueExport')) {
        echo "selected_li";
    }
    ?>">
                                                            <!--?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_PROCESS_PARAMETER_VALUES_EXPORT', $langarray)), ['controller' => 'ProcessParameterValues', 'action' => 'processParameterValueExport']) ?-->
                                                            <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_PROCESS_PARAMETER_VALUES_EXPORT', $langarray)), ['controller' => 'ProcessParameterValues', 'action' => 'processParameterValueExportNew'])?>
                                                    </li>
                                                    <?php if (Configure::read('is_export_excel') == 1): ?>
                                                    <li>
                                                    <?=$this->Html->link(__('Export Process Parameter Values'), ['controller' => 'ProcessParameterValues', 'action' => 'processParameterValueExportNew'])?>
                                                    </li>
                                                <?php endif;
    endif;?>
                                                <?php if (in_array($user_main_role_id, Configure::read('import_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['process_values_manage_access'] == "1")): ?>
                                                <li  class="<?php
if (($controller == 'ProcessParameterValues') && ($action == 'import')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('IMPORT_PROCESS_PARAMETER_VALUES', $langarray)), ['controller' => 'ProcessParameterValues', 'action' => 'import'])?></li>
                                                   <?php endif;?>
                                            </ul>
                                        </li>

                                    <?php endif;?>
                                    <!-- Recipes -->
                                    <?php if (in_array($user_main_role_id, Configure::read('recipes_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['recipes_access'] == "1")): ?>
                                        <li class="<?php
if (($this->request->params['controller'] == 'Recipes')) {
        echo "active";
    }
    ?>">
                                            <a href="#"><!--span class="nav-label"--><?=$this->Custom->getLangSettings('SIDEBAR_MENU_RECIPES', $langarray)?> <!--/span--> <span class="fa arrow"></span> </a>
                                            <ul class="nav nav-third-level">

                                                <li class="<?php
if (($controller == 'Recipes') && ($action == 'add')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_RECIPES_ADD', $langarray)), ['controller' => 'Recipes', 'action' => 'add'])?></li>
                                                <li class="<?php
$recipes_url = '';
    if (!empty($search_history)) {
        if (isset($search_history['recipes_listing']) && !empty($search_history['recipes_listing'])) {
            $recipes_url = $search_history['recipes_listing'];
        }
    }
    if (($controller == 'Recipes') && ($action == 'index')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_RECIPES_MANAGE', $langarray)), ['controller' => 'Recipes', 'action' => 'index', '?' => $recipes_url])?> </li>

                                                <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['recipes_access'] == "1")): ?>
                                                <li class="<?php
if (($controller == 'Recipes') && ($action == 'export-data')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_RECIPES_EXPORT', $langarray)), ['controller' => 'Recipes', 'action' => 'export-data'])?></li>
                                                <?php endif;?>
                                                <?php if (in_array($user_main_role_id, Configure::read('import_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['recipes_access'] == "1")): ?>
                                                <li class="<?php
if (($controller == 'Recipes') && ($action == 'import-data')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('IMPORT_RECIPES', $langarray)), ['controller' => 'Recipes', 'action' => 'import-data'])?></li>
                                               <?php endif;?>
                                            </ul>
                                        </li>
                                    <?php endif;?>
                                    <?php if (in_array($user_main_role_id, Configure::read('shipping_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['shipping_menu_access'] == "1")) {?>
                                    <li class="<?php
if (($this->request->params['controller'] == 'ShippingCharges')) {
        echo "active";
    }
        ?>">
                                        <a href="#"><?=$this->Custom->getLangSettings('SHIPPING_CHARGE_FIELD', $langarray)?> <span class="fa arrow"></span></a>
                                        <ul class="nav nav-third-level">
                                        <?php if (in_array($user_main_role_id, Configure::read('add_shipping_charge_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['shipping_menu_access'] == "1")) {?>
                                            <li  class="<?php
if (($controller == 'ShippingCharges') && ($action == 'add')) {
            echo "selected_li";
        }
            ?>">
                                                     <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_SHIPPING_ADD', $langarray)), ['controller' => 'ShippingCharges', 'action' => 'add'])?>
                                            </li>
                                        <?php }?>
                                            <li  class="<?php
if (($controller == 'ShippingCharges') && ($action == 'index')) {
            echo "selected_li";
        }
        ?>">
                                                     <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_SHIPPING_MANAGE', $langarray)), ['controller' => 'ShippingCharges', 'action' => 'index'])?>
                                            </li>
                                        <?php if (in_array($user_main_role_id, Configure::read('export_menu_access'))) {?>
                                            <li  class="<?php
if (($controller == 'ShippingCharges') && ($action == 'ShippingChargesExport')) {
            echo "selected_li";
        }
            ?>">
                                                <!--?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_SHIPPING_EXPORT', $langarray)), ['controller' => 'ShippingCharges', 'action' => 'ShippingChargesExport']) ?-->
                                                <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_SHIPPING_EXPORT', $langarray)), ['controller' => 'ShippingCharges', 'action' => 'ShippingChargesExportNew'])?>
                                            </li>
                                            <?php if (Configure::read('is_export_excel') == 1) {?>
                                            <li>
                                            <?=$this->Html->link(__('Export Shipping Charges'), ['controller' => 'ShippingCharges', 'action' => 'ShippingChargesExportNew'])?>
                                        </li>
                                        <?php }}?>
                                        <?php if (in_array($user_main_role_id, Configure::read('add_shipping_charge_access')) || in_array($user_main_role_id, Configure::read('import_menu_access'))) {?>
                                            <li  class="<?php
if (($controller == 'ShippingCharges') && ($action == 'import')) {
            echo "selected_li";
        }
            ?>">
                                                     <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_SHIPPING_IMPORT', $langarray)), ['controller' => 'ShippingCharges', 'action' => 'import'])?>
                                            </li>
                                        <?php }?>

                                        </ul>
                                    </li>

                                <?php }?>
                                <?php /** Site Menu- chahat */?>
                                <?php if (in_array($user_main_role_id, Configure::read('sites_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['sites_access'] == "1")): ?>
                                        <li class="<?php
if (($this->request->params['controller'] == 'Sites')) {
        echo "active";
    }
    ?>">
                                            <a href="#"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_SITES', $langarray)?> <span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                            <li  class="<?php
if (($controller == 'Sites') && ($action == 'add')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_SITES_ADD', $langarray)), ['controller' => 'Sites', 'action' => 'add'])?></li>


                                        <li  class="<?php
if (($controller == 'Sites') && ($action == 'index')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_SITES_MANAGE', $langarray)), ['controller' => 'Sites', 'action' => 'index'])?>
                                        </li>

                                    </ul>
                                </li><?php endif;?>
                                <!-- Standard Process Flow-->
                                <?php if (in_array($user_main_role_id, Configure::read('process_flow_access')) || (isset($user_permissions) && isset($user_permissions) && isset($user_permissions) && !empty($user_permissions) && $user_permissions['process_flow_access'] == "1")): ?>
                                        <li class="<?php
if (($this->request->params['controller'] == 'ProcessFlow')) {
        echo "active";
    }
    ?>">
                                            <a href="#"><!--span class="nav-label"--><?=$this->Custom->getLangSettings('SIDEBAR_MENU_PROCESS_FLOW', $langarray)?> <!--/span--> <span class="fa arrow"></span> </a>
                                            <ul class="nav nav-third-level">

                                                <li class="<?php
if (($controller == 'ProcessFlow') && ($action == 'add')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('PROCESS_FLOW_ADD_TITLE', $langarray)), ['controller' => 'ProcessFlow', 'action' => 'add'])?></li>
                                                <li class="<?php
$processflow_url = '';
    if (!empty($search_history)) {
        if (isset($search_history['processflow_listing']) && !empty($search_history['processflow_listing'])) {
            $processflow_url = $search_history['processflow_listing'];
        }
    }
    if (($controller == 'ProcessFlow') && ($action == 'index')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_MANAGE_PROCESS_FLOW', $langarray)), ['controller' => 'ProcessFlow', 'action' => 'index', '?' => $processflow_url])?></li>
                                                <?php /* if (in_array($userrole_id, Configure::read('export_menu_access'))) : ?>
    <li class="<?php
    if (($controller == 'RecipeGroups') && ($action == 'recipeGroupExport')) {
    echo "selected_li";
    }
    ?>"><?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_RECIPE_GROUP_EXPORT', $langarray)), ['controller' => 'RecipeGroups', 'action' => 'recipeGroupExport']) ?>
    </li>

    <?php endif; */?>
                                            </ul>
                                        </li>
                                    <?php endif;?>

                                <?php /*if (in_array($userrole_id, Configure::read('shipping_menu_access'))) { ?>
    <li class="<?php
    if (($this->request->params['controller'] == 'ShippingCharges')) {
    echo "active selected_li";
    }
    ?>"> <?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_SHIPPING_MANAGE', $langarray) . '</span>'), ['controller' => 'ShippingCharges', 'action' => 'index'], ['escape' => false]) ?></li>

    <?php } */?>









                                    <?php /*if (in_array($userrole_id, Configure::read('recipes_group_access'))) : ?>
    <li class="<?php
    if (($this->request->params['controller'] == 'RecipeGroups')) {
    echo "active";
    }
    ?>">
    <a href="#"><!--span class="nav-label"--><?= $this->Custom->getLangSettings('SIDEBAR_MENU_RECIPE_GROUPS', $langarray) ?> <!--/span--> <span class="fa arrow"></span> </a>
    <ul class="nav nav-third-level">

    <li class="<?php
    if (($controller == 'RecipeGroups') && ($action == 'add')) {
    echo "selected_li";
    }
    ?>"><?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_RECIPE_GROUPS_ADD', $langarray)), ['controller' => 'RecipeGroups', 'action' => 'add']) ?></li>
    <li class="<?php
    if (($controller == 'RecipeGroups') && ($action == 'index')) {
    echo "selected_li";
    }
    ?>"><?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_RECIPES_GROUPS_MANAGE', $langarray)), ['controller' => 'RecipeGroups', 'action' => 'index']) ?> </li>
    <?php if (in_array($userrole_id, Configure::read('export_menu_access'))) : ?>
    <li class="<?php
    if (($controller == 'RecipeGroups') && ($action == 'recipeGroupExport')) {
    echo "selected_li";
    }
    ?>"><?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_RECIPE_GROUP_EXPORT', $langarray)), ['controller' => 'RecipeGroups', 'action' => 'recipeGroupExport']) ?>
    </li>

    <?php endif;?>
    </ul>
    </li>
    <?php endif; */?>
                                    <li class="<?php
if (($this->request->params['controller'] == 'Synonyms')) {
        echo "active";
    }
    ?>">
                                            <a href="#"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_PARAMETER_VALUES_SYNONYMS', $langarray)?><span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <li class="<?php
if (($controller == 'Synonyms') && ($action == 'add')) {
        echo "selected_li";
    }
    ?>">
                                                <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_PROCESS_PARAMETER_VALUES_SYNONYMS_ADD', $langarray)), ['controller' => 'Synonyms', 'action' => 'add'])?>
                                                </li>
                                                <li  class="<?php
$synonym_refer_url = '';
    if (!empty($search_history)) {
        if (isset($search_history['synonym_listing']) && !empty($search_history['synonym_listing'])) {
            $synonym_refer_url = $search_history['synonym_listing'];
        }
    }
    if (($controller == 'Synonyms') && ($action == 'index')) {
        echo "selected_li";
    }
    ?>">
                                                        <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_PROCESS_PARAMETER_VALUES_SYNONYMS_MANAGE', $langarray)), ['controller' => 'Synonyms', 'action' => 'index', '?' => $synonym_refer_url])?> </li>
                                                <?php if (in_array($userrole_id, Configure::read('export_menu_access'))): ?>
                                                <li class="<?php
if (($controller == 'Synonyms') && ($action == 'export-data')) {
        echo "selected_li";
    }
    ?>">
                                                <!--?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_PROCESS_PARAMETER_VALUES_SYNONYMS_EXPORT', $langarray)), ['controller' => 'Synonyms', 'action' => 'export-data']) ?-->
                                                <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_PROCESS_PARAMETER_VALUES_SYNONYMS_EXPORT', $langarray)), ['controller' => 'Synonyms', 'action' => 'synonymsExportNew'])?>
                                                </li>
                                                <?php if (Configure::read('is_export_excel') == 1): ?>
                                                <li>
                                                <?=$this->Html->link(__('Export Synonyms Process Parameter Value'), ['controller' => 'Synonyms', 'action' => 'synonymsExportNew'])?>
                                                </li>
                                                <?php endif;
    endif;?>
                                                <?php if (in_array($userrole_id, Configure::read('import_menu_access'))): ?>
                                                <li class="<?php
if (($controller == 'Synonyms') && ($action == 'import-data')) {
        echo "selected_li";
    }
    ?>">
                                                <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_PROCESS_PARAMETER_VALUES_SYNONYMS_IMPORT', $langarray)), ['controller' => 'Synonyms', 'action' => 'import-data'])?>
                                                </li>
                                                 <?php endif;?>
                                            </ul>
                                        </li>
                                        <?php if (Configure::read('tag_enable') == 0) {?>

                                            <li class="<?php
if (($this->request->params['controller'] == 'Tags')) {
        echo "active";
    }
        ?>">
                                            <a href="#"><!--span class="nav-label"--><?=$this->Custom->getLangSettings('SIDEBAR_MENU_TAGS_ADD', $langarray)?><!--/span--> <span class="fa arrow"></span> </a>
                                            <ul class="nav nav-third-level">

                                                <li class="<?php
if (($controller == 'Tags') && ($action == 'add')) {
            echo "selected_li";
        }
        ?>">
                                                <?=$this->Html->link(__($this->Custom->getLangSettings('ADD_NEW_TAG', $langarray)), ['controller' => 'Tags', 'action' => 'add'])?></li>
                                                <li class="<?php
if (($controller == 'Tags') && ($action == 'addOrders')) {
            echo "selected_li";
        }
        ?>">

                                                <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_TAG_ADD_ORDERS', $langarray)), ['controller' => 'Tags', 'action' => 'addOrders'], ['class' => 'addtagorder'])?>
                                                </li>
                                                <li class="<?php
$tool_url = '';
        if (!empty($search_history)) {
            if (isset($search_history['tags_listing']) && !empty($search_history['tags_listing'])) {
                $tool_url = $search_history['tags_listing'];
            }
        }
        if (($controller == 'Tags') && ($action == 'index')) {
            echo "selected_li";
        }
        ?>">
                                                <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_TAGS_MANAGE', $langarray)), ['controller' => 'Tags', 'action' => 'index', '?' => $tool_url])?></li>





                                                <li class="<?php
if (($controller == 'Tags') && ($action == 'tagExport')) {
            echo "selected_li";
        }
        ?>">

                                                <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_TAG_EXPORT', $langarray)), ['action' => '#'], ['class' => 'tagExport'])?>
                                                </li>


                                                <?php if (in_array($user_main_role_id, Configure::read('import_menu_access'))): ?>

                                                <li  class="<?php
if (($controller == 'Tags') && ($action == 'import')) {
            echo "selected_li";
        }
        ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('IMPORT_TAGS', $langarray)), ['controller' => 'Tags', 'action' => 'import'])?></li>

                                                 <?php endif;?>


                                            </ul>
                                        </li>
                                     <?php }?>

                                    <?php if (in_array($user_main_role_id, Configure::read('tool_area_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['tool_area_access'] == "1")): ?>
                                        <li class="<?php
if (($this->request->params['controller'] == 'ToolsArea')) {
        echo "active";
    }
    ?>">
                                            <a href="#"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_TOOL_AREA', $langarray)?><span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <li  class="<?php
if (($controller == 'ToolsArea') && ($action == 'add')) {
        echo "selected_li";
    }
    ?>">
                                                         <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_TOOL_AREA_ADD', $langarray)), ['controller' => 'ToolsArea', 'action' => 'add'])?>
                                                </li>
                                               <li class="<?php
$toolsarea_url = '';
    if (!empty($search_history)) {
        if (isset($search_history['toolsarea_listing']) && !empty($search_history['toolsarea_listing'])) {
            $toolsarea_url = $search_history['toolsarea_listing'];
        }
    }
    if (($controller == 'ToolsArea') && ($action == 'index')) {
        echo "selected_li";
    }
    ?>">
                                                <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_TOOL_AREA_MANAGE', $langarray)), ['controller' => 'ToolsArea', 'action' => 'index', '?' => $toolsarea_url])?>
                                                </li>

                                                <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['tool_area_access'] == "1")): ?>
                                                <li  class="<?php
if (($controller == 'ToolsArea') && ($action == 'toolAreaExport')) {
        echo "selected_li";
    }
    ?>">
                                                        <!--?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_TOOLS_AREA_EXPORT', $langarray)), ['controller' => 'ToolsArea', 'action' => 'toolAreaExport']) ?-->
                                                        <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_TOOLS_AREA_EXPORT', $langarray)), ['controller' => 'ToolsArea', 'action' => 'toolAreaExportNew'])?>
                                                    </li>
                                                    <?php if (Configure::read('is_export_excel') == 1): ?>
                                                    <li>
                                                    <?=$this->Html->link(__('Export Tool Areas'), ['controller' => 'ToolsArea', 'action' => 'toolAreaExportNew'])?>
                                                </li>
                                                <?php endif;
    endif;?>
                                                <?php if (in_array($user_main_role_id, Configure::read('import_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['tool_area_access'] == "1")): ?>
                                                <li  class="<?php
if (($controller == 'ToolsArea') && ($action == 'import')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('IMPORT_TOOLS_AREA', $langarray)), ['controller' => 'ToolsArea', 'action' => 'import'])?></li>
                                                <?php endif;?>
                                            </ul>
                                        </li>
                                    <?php endif;?>

                                    <?php if (in_array($user_main_role_id, Configure::read('tools_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['tools_access'] == "1")): ?>
                                        <li class="<?php
if (($this->request->params['controller'] == 'Tools')) {
        echo "active";
    }
    ?>">
                                            <a href="#"><!--span class="nav-label"--><?=$this->Custom->getLangSettings('SIDEBAR_MENU_TOOLS', $langarray)?><!--/span--> <span class="fa arrow"></span> </a>
                                            <ul class="nav nav-third-level">

                                                <li class="<?php
if (($controller == 'Tools') && ($action == 'add')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_TOOLS_ADD', $langarray)), ['controller' => 'Tools', 'action' => 'add'])?></li>
                                                <li class="<?php
$tool_url = '';
    if (!empty($search_history)) {
        if (isset($search_history['tool_listing']) && !empty($search_history['tool_listing'])) {
            $tool_url = $search_history['tool_listing'];
        }
    }
    if (($controller == 'Tools') && ($action == 'index')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_TOOLS_MANAGE', $langarray)), ['controller' => 'Tools', 'action' => 'index', '?' => $tool_url])?></li>
                                                <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['tools_access'] == "1")): ?>
                                                <li class="<?php
if (($controller == 'Tools') && ($action == 'toolExport')) {
        echo "selected_li";
    }
    ?>">
                                                <!--?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_TOOl_EXPORT', $langarray)), ['controller' => 'Tools', 'action' => 'toolExport']) ?-->
                                                <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_TOOl_EXPORT', $langarray)), ['action' => '#'], ['class' => 'toolExport'])?>
                                                </li>
                                                <?php if (Configure::read('is_export_excel') == 1): ?>
                                                <li>
                                                <?=$this->Html->link(__('Export Tools'), ['controller' => 'Tools', 'action' => 'toolExportNew'], ['class' => 'toolExport'])?>
                                                </li>
                                                <?php endif;
    endif;?>
                                                <?php if (in_array($user_main_role_id, Configure::read('import_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['tools_access'] == "1")): ?>
                                                <li  class="<?php
if (($controller == 'Tools') && ($action == 'import')) {
        echo "selected_li";
    }
    ?>"><?=$this->Html->link(__($this->Custom->getLangSettings('IMPORT_TOOLS', $langarray)), ['controller' => 'Tools', 'action' => 'import'])?></li>
                                                 <?php endif;?>
                                            </ul>
                                        </li>
                                    <?php endif;?>




                                    <?php if (in_array($user_main_role_id, Configure::read('wafer_type_view_access')) || (isset($user_permissions) && !empty($user_permissions) && ($user_permissions['wafer_type_view_access'] == "1" || $user_permissions['wafer_type_access'] == "1"))): ?>
                                        <li class="<?php
if (($this->request->params['controller'] == 'WaferTypes')) {
        echo "active";
    }
    ?>">
                                            <a href="#"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_WAFER_TYPE', $langarray)?> <span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                            <?php if (in_array($user_main_role_id, Configure::read('wafer_type_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['wafer_type_access'] == "1")): ?>
                                                <li  class="<?php
$wafer_refer_url = '';
    if (!empty($search_history)) {
        if (isset($search_history['wafer_listing']) && !empty($search_history['wafer_listing'])) {
            $wafer_refer_url = $search_history['wafer_listing'];
        }
    }

    if (($controller == 'WaferTypes') && ($action == 'add')) {
        echo "selected_li";
    }
    ?>">
                                                         <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_WAFER_TYPE_ADD', $langarray)), ['controller' => 'WaferTypes', 'action' => 'add'])?>
                                                </li>
                                                <?php endif;?>
                                                <li  class="<?php
if (($controller == 'WaferTypes') && ($action == 'index')) {
        echo "selected_li";
    }
    ?>">
                                                         <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_WAFER_TYPE_MANAGE', $langarray)), ['controller' => 'WaferTypes', 'action' => 'index', '?' => $wafer_refer_url])?>
                                                </li>
                                                <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['wafer_type_access'] == "1")): ?>
                                                <li  class="<?php
if (($controller == 'WaferTypes') && ($action == 'waferTypeExport')) {
        echo "selected_li";
    }
    ?>">
                                                    <!--?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_WAFER_TYPE_EXPORT', $langarray)), ['controller' => 'WaferTypes', 'action' => 'waferTypeExport']) ?-->
                                                    <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_WAFER_TYPE_EXPORT', $langarray)), ['controller' => 'WaferTypes', 'action' => 'waferTypeExportNew'])?>
                                                </li>
                                                <?php if (Configure::read('is_export_excel') == 1): ?>
                                                <li>
                                                <?=$this->Html->link(__('Export Wafer Types'), ['controller' => 'WaferTypes', 'action' => 'waferTypeExportNew'])?>
                                                </li>
                                                <?php endif;
    endif;?>
                                                    <?php if (in_array($user_main_role_id, Configure::read('import_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['wafer_type_access'] == "1")): ?>
                                                <li  class="<?php
if (($controller == 'WaferTypes') && ($action == 'import')) {
        echo "selected_li";
    }
    ?>">
                                                    <?=$this->Html->link(__($this->Custom->getLangSettings('IMPORT_WAFER_TYPE', $langarray)), ['controller' => 'WaferTypes', 'action' => 'import'])?>
                                                </li>
                                              <?php endif;?>
                                            </ul>
                                        </li>

                                    <?php endif;?>

                            <!--li>
                                <a href="#"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_TIME_ESTIMATION_SETTINGS', $langarray)?></a></li-->


                        </ul>
                        </li>
                    <?php }?>
                        <li class="<?php
if (($this->request->params['controller'] == 'Dashboard') && ($this->request->params['action'] == 'index')) {
    echo "active selected_li";
}
$stats_url = '';
if (!empty($search_history)) {
    if (isset($search_history['stats']) && !empty($search_history['stats'])) {
        $stats_url = $search_history['stats'];
    }
}
?>">
                        <?=$this->Html->link(__('<i class="fa fa-th-large"></i> <span class="nav-label">' . $this->Custom->getLangSettings('SIDEBAR_MENU_DASHBOARD', $langarray) . '</span>'), ['controller' => 'Dashboard', 'action' => 'index', '?' => $stats_url], ['escape' => false])?>
                        </li>
                        <?php // if (in_array($userrole_id, Configure::read('add_news_announcement_access')) || in_array($userrole_id, Configure::read('view_news_announcement_access')) ) : ?>

                        <?php // endif;  ?>
                        <?php /* if ($userrole_id == 5) { ?>
<li class="<?php
if (($this->request->params['controller'] == 'NewsAnnouncements')) {
echo "active";
}
?>">
<a href="#"><i class="fa fa-files-o"></i> <span class="nav-label"><?= $this->Custom->getLangSettings('NEWS_ANNOUNCEMENT', $langarray) ?> </span> <span class="fa arrow"></span> </a>
<ul class="nav nav-second-level collapse">
<li class="<?php
if (($controller == 'NewsAnnouncements') && ($action == 'add')) {
echo "selected_li";
}
?>"><?= $this->Html->link(__($this->Custom->getLangSettings('NEWS_ANNOUNCEMENT_ADD', $langarray)), ['controller' => 'NewsAnnouncements', 'action' => 'add']) ?></li>
<li class="<?php
if (($controller == 'NewsAnnouncements') && ($action == 'index')) {
echo "selected_li";
}
?>"><?= $this->Html->link(__($this->Custom->getLangSettings('NEWS_ANNOUNCEMENT', $langarray)), ['controller' => 'NewsAnnouncements', 'action' => 'index']) ?></li>

</ul>
</li>
<!--li>
<a href="#"><i class="fa fa-random"></i> <span class="nav-label"><?= $this->Custom->getLangSettings('SIDEBAR_MENU_MTA', $langarray) ?></a>

</li-->
<?php } else { ?>
<li class="<?php
if (($this->request->params['controller'] == 'NewsAnnouncements')) {
echo "active selected_li";
}
?>"> <?= $this->Html->link(__('<i class="fa fa-files-o"></i><span class="nav-label">' . $this->Custom->getLangSettings('NEWS_ANNOUNCEMENT', $langarray) . '</span>'), ['controller' => 'NewsAnnouncements', 'action' => 'index'], ['escape' => false]) ?></li>

<?php } */?>

                         <?php if (in_array($user_main_role_id, Configure::read('average_access'))): ?>
                        <!--li class="<?php
if (($this->request->params['controller'] == 'WaitingTime') && ($this->request->params['action'] == 'index')) {
    echo "active selected_li";
}
?>">
                                <?=$this->Html->link(__('<i class="fa fa-clock-o"></i> <span class="nav-label">' . $this->Custom->getLangSettings('AVERAGE_WAITING_TIME_FIELD', $langarray) . '</span>'), ['controller' => 'WaitingTime', 'action' => 'index'], ['escape' => false])?>

                        </li-->
                         <?php endif;?>




                        <?php if (in_array($user_main_role_id, Configure::read('user_manage_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['user_manage_access'] == "1")): ?>
                            <li class="<?php
if (($this->request->params['controller'] == 'Users') && $this->request->params['controller'] == 'UserLogs' && $this->request->params['action'] != "smtpSetting" && $this->request->params['action'] != "testServerEmails") {
    echo "active";
}
?>">
                                <a href="#"><i class="fa fa-user-o"></i> <span class="nav-label"><?=$this->Custom->getLangSettings('SIDEBAR_MENU_USER', $langarray)?></span> <span class="fa arrow"></span> </a>
                                <ul class="nav nav-second-level collapse">
                                    <!-- <li class="<?php
if (($controller == 'Users') && ($action == 'add')) {
    echo "selected_li";
}
?>"><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_USER_ADD', $langarray)), ['controller' => 'Users', 'action' => 'add'])?></li> -->
                                    <li class="<?php
$user_url = '';
if (!empty($search_history)) {
    if (isset($search_history['user_listing']) && !empty($search_history['user_listing'])) {
        $user_url = $search_history['user_listing'];
    }
}

if (($controller == 'Users') && ($action == 'index')) {
    echo "selected_li";
}
?>"><?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_USER_MANAGE', $langarray)), ['controller' => 'Users', 'action' => 'index', '?' => $user_url])?></li>
                                    <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['user_manage_access'] == "1")): ?>
                                    <li class="<?php
                                        if (($controller == 'Users') && ($action == 'userExport')) {
                                            echo "selected_li";
                                        }
                                        ?>">

                                    <?=$this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_USERS_EXPORT', $langarray)), ['controller' => 'Users', 'action' => 'userExportNew'])?>
                                </li>
                                    <?php if (Configure::read('is_export_excel') == 1): ?>
                                    <li>
                                    <?=$this->Html->link(__('Export Users'), ['controller' => 'Users', 'action' => 'userExportNew'])?>
                                </li>
                                     <?php endif; ?>

                                <li>
                                    <?=$this->Html->link(__('Users Logs'), ['controller' => 'user-logs', 'action' => 'index'])?>
                                </li>


                               <?php  endif;?>
                                </ul>
                            </li>
                        <?php endif;?>
                        <?php if (in_array($user_main_role_id, Configure::read('user_permission_change_access'))): ?>
                        <?php if (in_array($user_main_role_id, Configure::read('manage_permission_access')) || (isset($user_permissions) && !empty($user_permissions) && $user_permissions['manage_permission_access'] == "1")): ?>
                            <li class="<?php
if (($this->request->params['controller'] == 'Permission') && ($this->request->params['action'] == 'userPermission')) {
    echo "active selected_li";
}
?>">
                            <?=$this->Html->link(__('<i class="fa fa-unlock"></i> <span class="nav-label">' . $this->Custom->getLangSettings('MANAGE_USER_PERMISSION', $langarray) . '</span>'), ['controller' => 'Permission', 'action' => 'userPermission'], ['escape' => false])?>
                        </li>
                        <?php endif;?>
                        <?php endif;?>


                    </ul>

                </div>
            </nav>

            <div id="page-wrapper" class="gray-bg">
                <div class="row border-bottom">
                    <nav class="navbar navbar-static-top blue-bg" role="navigation" style="margin-bottom: 0; <?php echo defined('TEST_SERVER') ? ' background-color:#777 !important;' : ''; ?>">
                        <div class="navbar-header">
                            <a class="navbar-minimalize minimalize-styl-2 btn btn-primary " href="#"><i class="fa fa-bars"></i> </a>
                        </div>

                        <ul class="nav navbar-top-links navbar-right">
                        <?php
                        
                        
                        if($view_only == 2){
                        ?>
                         <li><span class="hold-alert-msg">
                            <div class="warning-icon">!</div>
                            <?= configure::read('view_only_message') ?></span>
                        </li>
                        <label class="switch">
                        <input type="checkbox" id="toggleSwitch" checked>
                        <span class="slider round"></span>
                        </label>
                        <?php }else{?>
                        <label class="switch">
                        <input type="checkbox" id="toggleSwitch">
                        <span class="slider round"></span>
                        </label>
                        <?php                        
                        }?>
                            <li class="dropdown" id="messdropdown"><?php
$msgcounts = $this->Custom->messageTotalCount();

$msgcount = $this->Custom->messageCount();
/*if ($msgcount > 0) {
?>
<?= $this->Html->link(__('<i class="fa fa-envelope"></i>  <span class="label label-warning">' . $msgcount . '</span>'), ['controller' => 'Messages', 'action' => 'index'], ['escape' => false, 'class' => 'dropdown-toggle count-info']) ?>
<?php } else { ?>
<?= $this->Html->link(__('<i class="fa fa-envelope"></i>  <span class="label label-warning"></span>'), ['controller' => 'Messages', 'action' => 'index'], ['escape' => false, 'class' => 'dropdown-toggle count-info']) ?>
<?php }*/

?>

                                <!-- messages drop down html start here -->
    <a class="dropdown-toggle count-info" data-toggle="dropdown" href="<?php echo $siteurl; ?>admin/messages">
        <i class="fa fa-envelope"></i>  <span class="label label-warning mess_counts"><?php
//$notifications = $this->Custom->notificationsCount();
//$notifications_count = $this->Custom->notificationsTotalCount();
if ($msgcount > 0 && $msgcount != 0) {
    echo $msgcount;
}
?></span>
                                </a>

                                <ul class="dropdown-menu dropdown-messages ajax_messages">

                                    <?php
if (count($msgcounts) > 0 && !empty($msgcounts)) {
    if (count($msgcounts[0]) > 0) {?>

                                        <?php
if (!empty($msgcounts[0])) {
        foreach ($msgcounts[0] as $msgcou) {
            if ($msgcou['group_id'] && $msgcou['group_id'] != 0) {
                $request_id = $msgcou['request_id'] . ' @ Group';
            } else {
                $request_id = $msgcou['request_id'];
            }
            if (in_array($msgcou['id'], $msgcounts[1])) {
                ?>
                                                    <li>
                                                    <div class="dropdown-messages-box">
                                                        <!--a href="profile.html" class="pull-left">
                                                            <img alt="image" class="img-circle" src="img/a7.jpg">
                                                        </a-->
                                                        <div class="media-body">
                                                            <small class="pull-right " data-order="<?php echo $msgcou['id']; ?>" data-notify="<?php echo $msgcou['id']; ?>" data-user="<?php echo $user['id']; ?>"><?=$this->Html->link("View Message", ['controller' => 'messages', 'action' => 'index'], ['class' => 'view_mesg'])?></small>
                                                            <strong>You have new message from-<?php echo $request_id; ?></strong><strong> By <?php echo $msgcou['sender_name']; ?></strong>. <br>
                                                            <small class="text-muted"><?php echo $msgcou['created']; ?></small>
                                                            <input type="hidden" name="order_id" value ="<?=$msgcou['order_id']?>">
                                                            <input type="hidden" name="group_id" value ="<?=$msgcou['group_id']?>">
                                                            <input type="hidden" name="request_id" value ="<?=$request_id?>">
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="divider"></li>
                                                    <?php
} else {
                ?>
                                                <li class="background">
                                                    <div class="dropdown-messages-box">
                                                        <!--a href="profile.html" class="pull-left">
                                                            <img alt="image" class="img-circle" src="img/a7.jpg">
                                                        </a-->
                                                        <div class="media-body">
                                                            <small class="pull-right " data-order="<?php echo $msgcou['id']; ?>" data-notify="<?php echo $msgcou['id']; ?>" data-user="<?php echo $user['id']; ?>"><?=$this->Html->link("View Message", ['controller' => 'messages', 'action' => 'index'], ['class' => 'view_mesg'])?></small>
                                                            <strong>You have new message from-<?php echo $request_id; ?></strong><strong> By <?php echo $msgcou['sender_name']; ?></strong>. <br>
                                                            <small class="text-muted"><?php echo $msgcou['created']; ?></small>
                                                            <input type="hidden" name="order_id" value ="<?=$msgcou['order_id']?>">
                                                            <input type="hidden" name="group_id" value ="<?=$msgcou['group_id']?>">
                                                            <input type="hidden" name="request_id" value ="<?=$request_id?>">
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="divider"></li>
                                                <?php
}
            ?>

                                                <?php
}
    }
        ?>
                                    <?php }}?>
                                </ul> <!-- messages drop down html end here -->
                            </li>
                            <li class="dropdown">
                                <a class="dropdown-toggle count-info" data-toggle="dropdown" href="<?php echo $siteurl; ?>admin/messages">
                                    <i class="fa fa-bell"></i>  <span class="label label-warning noti_count"><?php
$notifications = $this->Custom->notificationsCount();
$notifications_count = $this->Custom->notificationsTotalCount();

if (($notifications_count) > 0) {
    echo ($notifications_count);
}
?></span>
                                </a>

                                <ul class="dropdown-menu dropdown-messages notification_ajax_messages">
<?php if (count($notifications) > 0) {?>
    <?php
if (!empty($notifications)) {
    foreach ($notifications as $notification) {
        //pr($notification);
        $msg = "";
        if ($notification['action'] == 'order_update') {
            $msg = " Modified By ";
        } else if ($notification['action'] == 'status_update') {
            if (!empty($notification['comments'])) {$msg = " " . $this->Custom->modify($notification['comments']) . " By ";} else { $msg = " Status Update By ";}
        } else if ($notification['action'] == 'required_document') {
            $msg = " Required Document Add By ";
        } else if ($notification['action'] == 'document_update') {
            $msg = " Document Updated By ";
        } else if ($notification['action'] == 'new_order') {
            $msg = " New Order Created By ";
        } else if ($notification['action'] == 'new_account') {
            $msg = " New Account By ";
        } else if ($notification['action'] == 'tool_update') {
            if ($notification['comments'] == 'Add') {
                $msg = " Added By ";
            } else {
                $msg = " Updated By ";
            }

        } else if ($notification['action'] == 'recipe_update') {
            $msg = " Updated By ";
        } else {
            $msg = " " . $this->Custom->modify($notification['action']) . " By ";
        }
        ?>
                                                <li>
                                                    <div class="dropdown-messages-box">
                                                        <!--a href="profile.html" class="pull-left">
                                                            <img alt="image" class="img-circle" src="img/a7.jpg">
                                                        </a-->
                                                        <div class="media-body">
                                                            <?php if ($notification['action'] == 'recipe_update') {?>
                                                                <small class="pull-right recipe_notification" data-order="<?php echo $notification['recipe_id']; ?>" data-notify="<?php echo $notification['id']; ?>" data-user="<?php echo $user['id']; ?>">
                                                                <?=$this->Html->link("View Recipe", ['controller' => 'recipes', 'action' => 'edit', $notification['recipe_id']])?>
                                                            <?php } else if ($notification['action'] == 'tool_update') {?>
                                                                <small class="pull-right tool_notification" data-order="<?php echo $notification['tool_id']; ?>" data-notify="<?php echo $notification['id']; ?>" data-user="<?php echo $user['id']; ?>">
                                                                <?=$this->Html->link("View Tool", ['controller' => 'tools', 'action' => 'edit', $notification['tool_id']])?>
                                                            <?php } else if ($notification['action'] == 'new_account') {?>
                                                                <small class="pull-right account_notification" data-order="<?php echo $notification['user']['id']; ?>" data-notify="<?php echo $notification['id']; ?>" data-user="<?php echo $user['id']; ?>">
                                                                <?=$this->Html->link("View Users", ['controller' => 'users', 'action' => 'index'])?>
                                                            <?php } else {?>
                                                                <small class="pull-right order_notification" data-order="<?php echo $notification['order_id']; ?>" data-notify="<?php echo $notification['id']; ?>" data-user="<?php echo $user['id']; ?>">
                                                                <?=$this->Html->link("View Order", ['controller' => 'orders', 'action' => 'view', $notification['order_id']])?>
                                                            <?php }?>
                                                            </small>


                                                            <?php if ($notification['action'] == 'recipe_update') {?>
                                                                <strong>#Recipe- <?php echo $notification['recipe']['recipeid']; ?></strong><?php echo $msg; ?><strong><?php echo $notification['user']['first_name']; ?></strong>. <br>
                                                            <?php } else if ($notification['action'] == 'tool_update') {?>
                                                                <strong>#Tool- <?php echo $notification['tool']['tool_name']; ?></strong><?php echo $msg; ?><strong><?php echo $notification['user']['first_name']; ?></strong>. <br>
                                                            <?php } else if ($notification['action'] == 'new_account') {?>
                                                                <strong>#Email-<?php echo $notification['user']['email']; ?></strong><?php echo $msg; ?><strong><?php echo $notification['user']['first_name']; ?></strong>. <br>
                                                            <?php } else {?>
                                                                <strong>#Order-<?php echo $notification['order']['request_id']; ?></strong><?php echo $msg; ?><strong><?php echo $notification['user']['first_name']; ?></strong>. <br>
                                                            <?php }?>
                                                                <small class="text-muted"><?php echo $notification['created_on']; ?></small>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="divider"></li>
                                                <?php
}
}
    ?>
                                    <?php }?>
                                </ul>

                            </li>
                            <?php if (isset($userRolesAssign) && !empty($userRolesAssign) && sizeof($userRolesAssign) > 1): ?>
                            <li>
                             <a class="language-font" data-toggle="dropdown" href="#">Role's <span class="caret"></span></a>

                            <ul class="dropdown-menu roles_multiple">
                                <?php foreach ($userRolesAssign as $roles): 
                                    $rquester_role ='';
                                    if(isset($roles['role'])){
                                        $rolearr = explode('_', $roles['role']);
                                        if(isset($rolearr[0])){
                                           $rquester_role.=ucFirst($rolearr[0]);
                                        }
                                        if(isset($rolearr[1])){
                                           $rquester_role.=' '.ucFirst($rolearr[1]);
                                        } 
                                        if(isset($rolearr[2])){
                                           $rquester_role.=' '.ucFirst($rolearr[2]);
                                        }
                                    }
                                    ?>
                                <li><a href="#" data-attr="<?=$roles['id']?>" class="change_role <?=($selectedRole == $roles['id']) ? 'selected' : ''?>"><?=$rquester_role?></a></li>
                                <?php endforeach;?>
                            </ul>

                            </li>
                            <?php endif;?>
                            <li>
                             <a class="language-font" data-toggle="dropdown" href="#">Language <span class="caret"></span></a>

                            <ul class="dropdown-menu language">
                                <li><a href="#" data-attr="lang_eng" class="change_language"><img src=<?=$siteurl . "img/Us-Flag-Icon.png"?> />English</a>

                                </li>
                                <li><a href="#" data-attr="lang_jap" class="change_language"><img src=<?=$siteurl . "img/Japan-Flag-icon.png"?> />Japanese</a>

                                </li>

                            </ul>

                            </li>

                            <!-- <li>

                                <?=$this->Html->link(__('<i class="fa fa-sign-out"></i>' . $this->Custom->getLangSettings('HEADER_LOGOUT', $langarray)), ['controller' => 'Users', 'action' => 'logout'], ['escape' => false])?>

                            </li> -->
                        </ul>

                        <!--<ul class="languagepicker roundborders pull-right">
                          <a href="#nl"><li><img src="/worldwafer/img/Us-Flag-Icon.png"/>English</li></a>
                      <a href="#en"><li>Japanese</li></a>
                  </ul>-->


                        <div id="Menu"></div>

                    </nav>
                </div>
                <div class="wrapper wrapper-content">
                    <?=$this->Flash->render()?>
                    <?=$this->fetch('content')?>
                </div>
                <div class="footer">
                    <div class="pull-right">

                    </div>
                    <div>
                        <strong>© 2024-2025. </strong> Copyright Global Wafer Service. All Rights Reserved.
                    </div>
                </div>
            </div>
            <input type="hidden" value="<?php echo $id; ?>" class="current_user" data-name="<?=$user['first_name'] . ' ' . $user['last_name']?>">
            <!--            <div id="right-sidebar">
                            <div class="sidebar-container">

                                <ul class="nav nav-tabs navs-3">

                                    <li class="active"><a data-toggle="tab" href="#tab-1">
                                            Notes
                                        </a></li>
                                    <li><a data-toggle="tab" href="#tab-2">
                                            Projects
                                        </a></li>
                                    <li class=""><a data-toggle="tab" href="#tab-3">
                                            <i class="fa fa-gear"></i>
                                        </a></li>
                                </ul>

                                <div class="tab-content">


                                    <div id="tab-1" class="tab-pane active">

                                        <div class="sidebar-title">
                                            <h3> <i class="fa fa-comments-o"></i> Latest Notes</h3>
                                            <small><i class="fa fa-tim"></i> You have 10 new message.</small>
                                        </div>

                                        <div>

                                            <div class="sidebar-message">
                                                <a href="#">
                                                    <div class="pull-left text-center">
                                                        <img alt="image" class="img-circle message-avatar" src="#">

                                                        <div class="m-t-xs">
                                                            <i class="fa fa-star text-warning"></i>
                                                            <i class="fa fa-star text-warning"></i>
                                                        </div>
                                                    </div>
                                                    <div class="media-body">

                                                        There are many variations of passages of Lorem Ipsum available.
                                                        <br>
                                                        <small class="text-muted">Today 4:21 pm</small>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="sidebar-message">
                                                <a href="#">
                                                    <div class="pull-left text-center">
                                                        <img alt="image" class="img-circle message-avatar" src="#">
                                                    </div>
                                                    <div class="media-body">
                                                        The point of using Lorem Ipsum is that it has a more-or-less normal.
                                                        <br>
                                                        <small class="text-muted">Yesterday 2:45 pm</small>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="sidebar-message">
                                                <a href="#">
                                                    <div class="pull-left text-center">
                                                        <img alt="image" class="img-circle message-avatar" src="#">

                                                        <div class="m-t-xs">
                                                            <i class="fa fa-star text-warning"></i>
                                                            <i class="fa fa-star text-warning"></i>
                                                            <i class="fa fa-star text-warning"></i>
                                                        </div>
                                                    </div>
                                                    <div class="media-body">
                                                        Mevolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).
                                                        <br>
                                                        <small class="text-muted">Yesterday 1:10 pm</small>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="sidebar-message">
                                                <a href="#">
                                                    <div class="pull-left text-center">
                                                        <img alt="image" class="img-circle message-avatar" src="#">
                                                    </div>

                                                    <div class="media-body">
                                                        Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the
                                                        <br>
                                                        <small class="text-muted">Monday 8:37 pm</small>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="sidebar-message">
                                                <a href="#">
                                                    <div class="pull-left text-center">
                                                        <img alt="image" class="img-circle message-avatar" src="#">
                                                    </div>
                                                    <div class="media-body">

                                                        All the Lorem Ipsum generators on the Internet tend to repeat.
                                                        <br>
                                                        <small class="text-muted">Today 4:21 pm</small>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="sidebar-message">
                                                <a href="#">
                                                    <div class="pull-left text-center">
                                                        <img alt="image" class="img-circle message-avatar" src="#">
                                                    </div>
                                                    <div class="media-body">
                                                        Renaissance. The first line of Lorem Ipsum, "Lorem ipsum dolor sit amet..", comes from a line in section 1.10.32.
                                                        <br>
                                                        <small class="text-muted">Yesterday 2:45 pm</small>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="sidebar-message">
                                                <a href="#">
                                                    <div class="pull-left text-center">
                                                        <img alt="image" class="img-circle message-avatar" src="#">

                                                        <div class="m-t-xs">
                                                            <i class="fa fa-star text-warning"></i>
                                                            <i class="fa fa-star text-warning"></i>
                                                            <i class="fa fa-star text-warning"></i>
                                                        </div>
                                                    </div>
                                                    <div class="media-body">
                                                        The standard chunk of Lorem Ipsum used since the 1500s is reproduced below.
                                                        <br>
                                                        <small class="text-muted">Yesterday 1:10 pm</small>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="sidebar-message">
                                                <a href="#">
                                                    <div class="pull-left text-center">
                                                        <img alt="image" class="img-circle message-avatar" src="#">
                                                    </div>
                                                    <div class="media-body">
                                                        Uncover many web sites still in their infancy. Various versions have.
                                                        <br>
                                                        <small class="text-muted">Monday 8:37 pm</small>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>

                                    </div>

                                    <div id="tab-2" class="tab-pane">

                                        <div class="sidebar-title">
                                            <h3> <i class="fa fa-cube"></i> Latest projects</h3>
                                            <small><i class="fa fa-tim"></i> You have 14 projects. 10 not completed.</small>
                                        </div>

                                        <ul class="sidebar-list">
                                            <li>
                                                <a href="#">
                                                    <div class="small pull-right m-t-xs">9 hours ago</div>
                                                    <h4>Business valuation</h4>
                                                    It is a long established fact that a reader will be distracted.

                                                    <div class="small">Completion with: 22%</div>
                                                    <div class="progress progress-mini">
                                                        <div style="width: 22%;" class="progress-bar progress-bar-warning"></div>
                                                    </div>
                                                    <div class="small text-muted m-t-xs">Project end: 4:00 pm - 12.06.2014</div>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#">
                                                    <div class="small pull-right m-t-xs">9 hours ago</div>
                                                    <h4>Contract with Company </h4>
                                                    Many desktop publishing packages and web page editors.

                                                    <div class="small">Completion with: 48%</div>
                                                    <div class="progress progress-mini">
                                                        <div style="width: 48%;" class="progress-bar"></div>
                                                    </div>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#">
                                                    <div class="small pull-right m-t-xs">9 hours ago</div>
                                                    <h4>Meeting</h4>
                                                    By the readable content of a page when looking at its layout.

                                                    <div class="small">Completion with: 14%</div>
                                                    <div class="progress progress-mini">
                                                        <div style="width: 14%;" class="progress-bar progress-bar-info"></div>
                                                    </div>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#">
                                                    <span class="label label-primary pull-right">NEW</span>
                                                    <h4>The generated</h4>
                                                    <div class="small pull-right m-t-xs">9 hours ago</div>
                                                    There are many variations of passages of Lorem Ipsum available.
                                                    <div class="small">Completion with: 22%</div>
                                                    <div class="small text-muted m-t-xs">Project end: 4:00 pm - 12.06.2014</div>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#">
                                                    <div class="small pull-right m-t-xs">9 hours ago</div>
                                                    <h4>Business valuation</h4>
                                                    It is a long established fact that a reader will be distracted.

                                                    <div class="small">Completion with: 22%</div>
                                                    <div class="progress progress-mini">
                                                        <div style="width: 22%;" class="progress-bar progress-bar-warning"></div>
                                                    </div>
                                                    <div class="small text-muted m-t-xs">Project end: 4:00 pm - 12.06.2014</div>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#">
                                                    <div class="small pull-right m-t-xs">9 hours ago</div>
                                                    <h4>Contract with Company </h4>
                                                    Many desktop publishing packages and web page editors.

                                                    <div class="small">Completion with: 48%</div>
                                                    <div class="progress progress-mini">
                                                        <div style="width: 48%;" class="progress-bar"></div>
                                                    </div>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#">
                                                    <div class="small pull-right m-t-xs">9 hours ago</div>
                                                    <h4>Meeting</h4>
                                                    By the readable content of a page when looking at its layout.

                                                    <div class="small">Completion with: 14%</div>
                                                    <div class="progress progress-mini">
                                                        <div style="width: 14%;" class="progress-bar progress-bar-info"></div>
                                                    </div>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#">
                                                    <span class="label label-primary pull-right">NEW</span>
                                                    <h4>The generated</h4>
                                                    <div class="small pull-right m-t-xs">9 hours ago</div>
                                                    There are many variations of passages of Lorem Ipsum available.
                                                    <div class="small">Completion with: 22%</div>
                                                    <div class="small text-muted m-t-xs">Project end: 4:00 pm - 12.06.2014</div>
                                                </a>
                                            </li>

                                        </ul>

                                    </div>

                                    <div id="tab-3" class="tab-pane">

                                        <div class="sidebar-title">
                                            <h3><i class="fa fa-gears"></i> Settings</h3>
                                            <small><i class="fa fa-tim"></i> You have 14 projects. 10 not completed.</small>
                                        </div>

                                        <div class="setings-item">
                                            <span>
                                                Show notifications
                                            </span>
                                            <div class="switch">
                                                <div class="onoffswitch">
                                                    <input type="checkbox" name="collapsemenu" class="onoffswitch-checkbox" id="example">
                                                    <label class="onoffswitch-label" for="example">
                                                        <span class="onoffswitch-inner"></span>
                                                        <span class="onoffswitch-switch"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="setings-item">
                                            <span>
                                                Disable Chat
                                            </span>
                                            <div class="switch">
                                                <div class="onoffswitch">
                                                    <input type="checkbox" name="collapsemenu" checked class="onoffswitch-checkbox" id="example2">
                                                    <label class="onoffswitch-label" for="example2">
                                                        <span class="onoffswitch-inner"></span>
                                                        <span class="onoffswitch-switch"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="setings-item">
                                            <span>
                                                Enable history
                                            </span>
                                            <div class="switch">
                                                <div class="onoffswitch">
                                                    <input type="checkbox" name="collapsemenu" class="onoffswitch-checkbox" id="example3">
                                                    <label class="onoffswitch-label" for="example3">
                                                        <span class="onoffswitch-inner"></span>
                                                        <span class="onoffswitch-switch"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="setings-item">
                                            <span>
                                                Show charts
                                            </span>
                                            <div class="switch">
                                                <div class="onoffswitch">
                                                    <input type="checkbox" name="collapsemenu" class="onoffswitch-checkbox" id="example4">
                                                    <label class="onoffswitch-label" for="example4">
                                                        <span class="onoffswitch-inner"></span>
                                                        <span class="onoffswitch-switch"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="setings-item">
                                            <span>
                                                Offline users
                                            </span>
                                            <div class="switch">
                                                <div class="onoffswitch">
                                                    <input type="checkbox" checked name="collapsemenu" class="onoffswitch-checkbox" id="example5">
                                                    <label class="onoffswitch-label" for="example5">
                                                        <span class="onoffswitch-inner"></span>
                                                        <span class="onoffswitch-switch"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="setings-item">
                                            <span>
                                                Global search
                                            </span>
                                            <div class="switch">
                                                <div class="onoffswitch">
                                                    <input type="checkbox" checked name="collapsemenu" class="onoffswitch-checkbox" id="example6">
                                                    <label class="onoffswitch-label" for="example6">
                                                        <span class="onoffswitch-inner"></span>
                                                        <span class="onoffswitch-switch"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="setings-item">
                                            <span>
                                                Update everyday
                                            </span>
                                            <div class="switch">
                                                <div class="onoffswitch">
                                                    <input type="checkbox" name="collapsemenu" class="onoffswitch-checkbox" id="example7">
                                                    <label class="onoffswitch-label" for="example7">
                                                        <span class="onoffswitch-inner"></span>
                                                        <span class="onoffswitch-switch"></span>
                                                    </label>
                                                </div>
                                            </div>process-parameter-values
                                        </div>

                                        <div class="sidebar-content">
                                            <h4>Settings</h4>
                                            <div class="small">
                                                I belive that. Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                                                And typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s.
                                                Over the years, sometimes by accident, sometimes on purpose (injected humour and the like).
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>



                        </div>-->
        </div>
        <div class="chatboxex">
            <div class="dropup postion-mesg" id="postion-mesg">
                <button class="btn btn-default dropdown-toggle newcolor" id="newcolor" type="button" data-toggle="dropdown"><i class="fa fa-comments" aria-hidden="true"></i></button>
                <ul class="dropdown-menu dropdown-menu-right" id="newcolorul">
                </ul>
        </div>


        </div>


        <?php 
        $controller =  $this->request->params['controller'];
        $action =  $this->request->params['action'];
        if($action != 'completedordersnew' && $action != 'cancelledordersnew'){ ?>
        <div id="loading" style="display:none">
            <?=$this->Html->image('loading.gif', array('alt' => 'Loading...', 'id' => 'loading-image'));?>
        </div>
        
        <?php }
        ?>
        <div id="loadingOrders" style="display:none">
            <?=$this->Html->image('loading.gif', array('alt' => 'Loading...', 'id' => 'loading-image'));?>
        </div>
        <div class="api-loading" style="display:none">
            <?=$this->Html->image('loading.gif', array('alt' => 'Loading...', 'id' => 'api-loading-image'));?>
        </div>
        <div class="loadingCost" style="display:none">
            <?=$this->Html->image('loading.gif', array('alt' => 'Loading...', 'id' => 'loading-cost-image'));?>
        </div>
        <!-- Modal to select site in case of tool export-->
<div id="selectsite" class="modal fade in" role="dialog" style="display:none">
    <div class="modal-dialog modal-lg modal-width">
        <div class="modal-content">
            <?=$this->Form->create(null, ['url' => ['controller' => 'Tools', 'action' => 'toolExportNew'], 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'id' => 'sampledocumentform', 'type' => 'post'])?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title new">Select Site</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="col-lg-4 control-label">Select Site</label>
                    <div class="col-lg-6">
                        <?php
if (!isset($disabled)) {$disabled = '';}
?>
                    <select name = "site_id" id = "site_id" class="form-control" <?=$disabled?>>
                    <option value = "all" >All</option>;
                        <?php foreach ($sites as $key => $val) {?>
                            <?php $sel = ($key == $selectedSites) ? "selected" : ""?>
                        <option <?php echo $sel; ?> value = <?=$key?> > <?=$val?> </option>;
                        <?php }?>
                    </select>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SUBMIT', $langarray), ['class' => 'btn btn-primary submit_doc', 'id' => 'submit']); ?>
            </div>
            <?=$this->Form->end()?>
        </div>
    </div>
</div> <!--end of site selection modal -->


<!-- Modal to select site in case of tool export-->
<div id="selectsitetag" class="modal fade in" role="dialog" style="display:none">
    <div class="modal-dialog modal-lg modal-width">
        <div class="modal-content">
            <?=$this->Form->create(null, ['url' => ['controller' => 'Tags', 'action' => 'tagExport'], 'enctype' => 'multipart/form-data', 'class' => 'form-horizontal', 'id' => 'sampledocumentform', 'type' => 'post'])?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title new">Select Site</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="col-lg-4 control-label">Select Site</label>
                    <div class="col-lg-6">
                    <select name = "site_id" id = "site_id" class="form-control" <?=$disabled?>>
                    <option value = "all" >All</option>;
                        <?php foreach ($sites as $key => $val) {?>
                            <?php $sel = ($key == $selectedSites) ? "selected" : ""?>
                        <option <?php echo $sel; ?> value = <?=$key?> > <?=$val?> </option>;
                        <?php }?>
                    </select>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SUBMIT', $langarray), ['class' => 'btn btn-primary submit_doc', 'id' => 'submit']); ?>
            </div>
            <?=$this->Form->end()?>
        </div>
    </div>
</div> <!--end of site selection modal -->


<?=$this->Html->css('chatbox.css')?>
        <!-- Mainly scripts -->
        <?=$this->Html->script('socket.io.js')?>

        <?=$this->Html->script('bootstrap.min.js')?>
        <?=$this->Html->script('plugins/metisMenu/jquery.metisMenu.js')?>
        <?=$this->Html->script('plugins/slimscroll/jquery.slimscroll.min.js')?>


        <!-- FooTable -->
        <?=$this->Html->script('plugins/footable/footable.all.min.js')?>
        <!-- Chosen -->
        <?=$this->Html->script('plugins/chosen/chosen.jquery.js')?>
        <?=$this->Html->script('chat.js')?>

        <!-- Flot -->
        <?=$this->Html->script('plugins/flot/jquery.flot.js')?>
        <?=$this->Html->script('plugins/flot/jquery.flot.tooltip.min.js')?>
        <?=$this->Html->script('plugins/flot/jquery.flot.spline.js')?>
        <?=$this->Html->script('plugins/flot/jquery.flot.resize.js')?>
        <?=$this->Html->script('plugins/flot/jquery.flot.pie.js')?>
        <?=$this->Html->script('plugins/flot/jquery.flot.symbol.js')?>
        <?=$this->Html->script('plugins/metisMenu/jquery.metisMenu.js')?>
        <?=$this->Html->script('plugins/flot/jquery.flot.time.js')?>

        <!-- Peity -->
        <?=$this->Html->script('plugins/peity/jquery.peity.min.js')?>
        <?=$this->Html->script('demo/peity-demo.js')?>

        <!-- Custom and plugin javascript -->
        <?=$this->Html->script('inspinia.js')?>
        <?=$this->Html->script('plugins/pace/pace.min.js')?>

        <!-- jQuery UI -->
        <?=$this->Html->script('plugins/jquery-ui/jquery-ui.min.js')?>

        <!-- Jvectormap -->
        <?=$this->Html->script('plugins/jvectormap/jquery-jvectormap-2.0.2.min.js')?>
        <?=$this->Html->script('plugins/jvectormap/jquery-jvectormap-world-mill-en.js')?>

        <!-- EayPIE -->
        <?=$this->Html->script('plugins/easypiechart/jquery.easypiechart.js')?>

        <!-- Sparkline -->
        <?=$this->Html->script('plugins/sparkline/jquery.sparkline.min.js')?>
        <!-- Sparkline demo data  -->
        <?=$this->Html->script('demo/sparkline-demo.js')?>
        <?=$this->Html->script('plugins/select2/select2.full.min.js')?>

        <?=$this->Html->script('plugins/bootstrap-tagsinput/bootstrap-tagsinput.js')?>
        <!--For sortable or drag-drop function-->
        <?=$this->Html->script('jquery-ui.js')?>
        <?php
/** Site ID Matrix to hide sites after selection of TIA (In multisite) */
$multisite_sites_array = Configure::read('multisite_matrix_to_hide_sites_after_tia');
$multisite_tia_id = isset($multisite_sites_array['tia_id']) ? $multisite_sites_array['tia_id'] : 0;
$multisite_hide_id = isset($multisite_sites_array['hide_ids']) ? $multisite_sites_array['hide_ids'] : 0;
echo '<script>
                    var ms_tia = "' . $multisite_tia_id . '";
                    var ms_hide = "' . $multisite_hide_id . '";
                </script>';
/** //Site ID Matrix to hide sites after selection of TIA (In multisite) */
?>
        <?=$this->Html->script('order.js')?>
        <?=$this->Html->script('sweetalert.js')?>
        <!-- Data picker -->
        <?=$this->Html->script('plugins/datapicker/bootstrap-datepicker.js')?>
        <?=$this->Html->script('plugins/summernote/summernote.min.js')?>
        <script>
            var total_popups = 0;

            //arrays of popups ids
            var popups = [];
            $(document).on('click','.view_mesg',function(e){
                e.preventDefault();
                //return false;
                var group = '';
                $this = $(this);
                var order_id = $(this).closest("div.media-body").find("input[name='order_id']").val();
                var group_id = $(this).closest("div.media-body").find("input[name='group_id']").val();
                var request_id = $(this).closest("div.media-body").find("input[name='request_id']").val();
                var mid = $(this).closest("div.media-body").find(".pull-right ").attr('data-order');
                var mess_counts = $('.mess_counts').text();
                $("#messdropdown").removeClass("open");
                $.ajax({
                    type: "post",
                    url: base_url + "admin/messages/messagelisting1/"+order_id+"/"+group_id,
                    data: {id:order_id,mid:mid,repeat:'repeat'},
                    success: function (data) {
                        if (data != "")
                        {
//                            if(mess_counts == 1){
//                                $('.mess_counts').text('');
//                            }else{
//                                $('.mess_counts').text(mess_counts - 1);
//                            }

                            if(group_id != 0 && group_id != undefined){
                                group = '_'+group_id;
                            }
                            //$this.parent().parent().parent().parent().next(".divider").hide();
                            //$this.closest("li").hide('100');
                            html = '<div class="popup-chat-box chat-popup popup-box-on chat_'+order_id+group+'" id="mesganimate_'+order_id+group+'" ><div class="popup-head"><div class="popup-head-left pull-left"></div><div class="popup-head-right pull-right"><i id="close-chat-box" class="fa fa-times pull-right" style="font-size:24px;cursor:pointer"></i></div></div><div class="popup-messages"><div class="direct-chat-message"></div></div><p class="chat-feedback"></p><div class="clearfix"></div><div class="popup-bottom"><input tyupe="text" name="mesg_text" class="mesg_text"><input type="button" name="send" value="Send" class="mesg_text_button"><input type="hidden" name="order_id" class="order_id" value=""><input type="hidden" name="group_id" class="group_id" value=""></div></div>';
                            chat_popup(order_id+group,html);
//                            var width = window.innerWidth;
//                            var iii = 0;
//                            var right = 480;
//                            //console.log(total_popups);
//                            for(iii; iii < total_popups.length; iii++)
//                            {
//                                alert(total_popups.length);
//                                if(total_popups[iii] != undefined)
//                                {
//                                    var element =document.getElementById('mesganimate_'+total_popups[iii]);
//                                    //console.log(element);
//                                    element.style.right = right + "px";
//                                    //right = right + 320;
//                                    //element.style.display = "block";
//                                }
//                            }
//                            total_popups.unshift(order_id+group);
//                            $(document).find('.chatboxex').append(html);
                            //$(document).find('#mesganimate').addClass('main chat_'+order_id+group+'' );
                            $('.chat_'+order_id+group+'').find(".popup-head-left").text(request_id);
                            $('.chat_'+order_id+group+'').find("input[name='order_id']").val(order_id);
                            $('.chat_'+order_id+group+'').find("input[name='group_id']").val(group_id);
                            $('.chat_'+order_id+group+'').find(".direct-chat-message").html(data);
                            //$(".popup-messages").stop().animate({ scrollTop: $(".popup-messages")[0].scrollHeight}, 1000);
                            $('.chat_'+order_id+group+' .popup-messages').scrollTop($('.chat_'+order_id+group+' .popup-messages')[0].scrollHeight);
                            messagesajax1();
                        }
                    }
                });
                return false;
            })
            window.base_url_admin = '<?=$this->Url->build('/', true);?>admin/';
            $(document).ready(function () {

                $(".tabs").tabs();
                $('.subtabs').tabs();
                $(".select2").select2({
                    placeholder: "Please select",
                    allowClear: true
                });

                $(".select21").select2({
                    //matcher: matchCustom,
                 });


                showHideLogo();

            });
            function matchCustom(params, data) {
                // If there are no search terms, return all of the data
                if ($.trim(params.term) === '') {
                return data;
                }

                // Do not display the item if there is no 'text' property
                if (typeof data.text === 'undefined') {
                return null;
                }

                // `params.term` should be the term that is used for searching
                // `data.text` is the text that is displayed for the data object
                if (data.text.indexOf(params.term) > -1 || data.element.getAttribute('data-syn').indexOf(params.term) > -1) {
                var matchedData = $.extend({}, data, true);

                // You can return matched objects from here
                return matchedData;
                }

                // Return `null` if the term should not be displayed
                return null;
            }

            $(document).on('click','#close-chat-box',function(){
                var id = $(this).closest(".popup-chat-box").attr("id");
                if(id != undefined && id != ''){
                    close_chat_popup(id);
                }
            });

            //this function can remove a array element.
            Array.remove = function(array, from, to) {
                var rest = array.slice((to || from) + 1 ||array.length);
                array.length = from < 0 ? array.length + from : from;
                return array.push.apply(array, rest);
            };

            function close_chat_popup(id)
            {
                ////console.log(popups);
                //return false;
                for(var iii = 0; iii < popups.length; iii++)
                {
                    ////console.log('mesganimate_'+popups[iii]);
                    //return false;
                    if(id == 'mesganimate_'+popups[iii])
                    {
                        Array.remove(popups, iii);

                        //document.getElementById(id).style.display ="none";
                        document.getElementById(id).remove();
                        calculate_chat_popups();

                        return;
                    }
                }
            }

            function close_mini_chat_popup(id)
            {
                ////console.log(popups);
                //return false;
                for(var iii = 0; iii < popups.length; iii++)
                {
                    ////console.log('mesganimate_'+popups[iii]);
                    //return false;
                    if(id == popups[iii])
                    {
                        Array.remove(popups, iii);

                        //document.getElementById(id).style.display ="none";
                        document.getElementById(id).remove();
                        document.getElementById('mesganimate_'+id).remove();
                        calculate_chat_popups();
                        return;
                    }
                }
            }

            function open_chat_popup(id)
            {
                ////console.log(popups);
                //return false;
                for(var iii = 0; iii < popups.length; iii++)
                {
                    ////console.log('mesganimate_'+popups[iii]);
                    //return false;
                    if(id == popups[iii])
                    {
                        Array.remove(popups, iii);
                        popups.unshift(id);
                        //document.getElementById(id).style.display ="none";
                        //document.getElementById(id).remove();
                        calculate_chat_popups();

                        return;
                    }
                }
            }

            function chat_popup(id, html)
            {

                for(var iii = 0; iii < popups.length; iii++)
                {
                    //already registered. Bring it to front.
                    if(id == popups[iii])
                    {
                        Array.remove(popups, iii);

                        popups.unshift(id);

                        calculate_chat_popups();


                        return;
                    }
                }

                $(document).find('.chatboxex').append(html);

                popups.unshift(id);

                calculate_chat_popups();

            }

            function calculate_chat_popups()
            {
                var width = window.innerWidth;

                if(width < 540)
                {
                    total_popups = 0;
                }
                else
                {
                    //width = width - 200;
                    //320 is width of a single popup box
                    total_popups = parseInt(width/330);
                }
                display_popups();

            }

            function display_popups()
            {
                var right = 5;

                var iii = 0;


                var html = '';
                if(total_popups != 0 && total_popups > 0){
                    for(iii; iii < total_popups; iii++)
                    {
                        if(popups[iii] != undefined)
                        {
                            ////console.log('mesganimate_'+popups[iii]);
                            var element = document.getElementById('mesganimate_'+popups[iii]);
                            ////console.log(element);
                            element.style.right = right + "px";
                            right = right + 290;
                            element.style.display = "block";
    //                        //console.log($(document).find('.newcolorul #'+popups[iii]+'').length);
    //                        if($(document).find('#newcolorul').length > 0){
    //                            $('#'+popups[iii]+'').remove();
    //                        };
                        }
                    }

                    for(var jjj = iii; jjj < popups.length; jjj++)
                    {
                        $(document).find('#newcolorul').html('');
                        var title = '';
                        var chatcontbox = document.getElementById('postion-mesg');
                        chatcontbox.style.right = right + "px";
                        var chatcont = document.getElementById('newcolor');
                        chatcont.style.display = "block";
                        var element = document.getElementById('mesganimate_'+popups[jjj]);
                        element.style.display = "none";
                        if($(document).find('#newcolorul').length > 0){
                            title = $('#mesganimate_'+popups[jjj]).find('.pull-left').text();
                            //console.log(popups[jjj]);
                            html += '<li><a href="#" class="re-open" id='+popups[jjj]+'>'+title+'</a><i class="fa fa-times pull-right closemini" id='+popups[jjj]+' aria-hidden="true"></i></li>';

                        }
                    }
                    ////console.log(html);
                    if(html != ''){
                        $(document).find('#newcolorul').append(html);
                    }
                    if(popups.length <= total_popups){
                        var chatcont = document.getElementById('newcolor');
                        chatcont.style.display = "none";
                        $(document).find('#newcolorul').html('');
                    }
                }else{

                    for(var iii; iii < popups.length; iii++){
                        $(document).find('#newcolorul').html('');
                        var element = document.getElementById('mesganimate_'+popups[iii]);
                        element.style.display = "none";
                        var chatcont = document.getElementById('newcolor');
                        chatcont.style.display = "none";
                    }

                }

            }

            $(document).on('click','.closemini',function(){
                var id =  $(this).attr('id');
                close_mini_chat_popup(id);
            });

            $(document).on('click','.re-open',function(){
                var id = $(this).attr('id');
                open_chat_popup(id);
                $(this).remove();
            });
            window.addEventListener("resize", calculate_chat_popups);
            window.addEventListener("load", calculate_chat_popups)

$(document).on('click', '.navbar-header', function (e) {
showHideLogo();
});
function showHideLogo()
{
if($("body").hasClass("mini-navbar"))
                {
                $(".text-logo").hide();
                }
                else
                {
                $(".text-logo").show();
                }
}

        </script>

        <!-- Page-Level Scripts -->
        <script>
            $('.chosen-select').chosen({width: "100%",search_contains:true});
        </script>

        <script>
            $(document).ready(function () {               
                $('#data_1 .input-group.date').datepicker({
                    format: "yyyy-mm-dd",
                    todayBtn: "linked",
                    keyboardNavigation: false,
                    forceParse: false,
                    calendarWeeks: true,
                    autoclose: true
                });
            });

        </script>
        <script type="text/javascript">
            window.base_url = '<?=$this->Url->build('/', true);?>';
        </script>


        <script>
            $(document).ready(function () {
                $(document).on('click', '.change_language', function (e) {
                    e.preventDefault();
                    var language = $(this).attr("data-attr");
                    $.ajax({
                        type: "post",
                        url: base_url + "admin/users/language",
                        data: 'lang=' + language,
                        success: function (data) {
                            if (data != "")
                            {
                                location.reload();
                            }
                        }
                    });
                });
                $(document).on('click', '.change_role', function (e) {
                    e.preventDefault();
                    var role = $(this).attr("data-attr");
                    window.location.href = base_url + "admin/users/rolechange/"+role;
                    // $.ajax({
                    //     type: "post",
                    //     url: base_url + "admin/users/rolechange",
                    //     data: 'role=' + role,
                    //     success: function (data) {
                    //         if (data != "")
                    //         {
                    //             location.reload();
                    //         }
                    //     }
                    // });
                });
            });
        </script>

        <script>
            $(document).ready(function () {

                $(document).on('click', '.order_notification a', function (e) {
                    e.preventDefault();
                    var notification_id = parseInt($(this).parents().attr("data-notify"));
                    var userid = parseInt($(this).parents().attr("data-user"));
                    var orderid = parseInt($(this).parents().attr("data-order"));

                    $.ajax({
                        type: "post",
                        url: base_url + "admin/orders/notifications",
                        data: 'notification_id=' + notification_id + '&read_by=' + userid,
                        success: function (data) {
                            window.location.href = base_url + "admin/orders/view/" + orderid;
                        }
                    });
                });

                $(document).on('click', '.account_notification a', function (e) {
                    e.preventDefault();
                    var notification_id = parseInt($(this).parents().attr("data-notify"));
                    var userid = parseInt($(this).parents().attr("data-user"));
                    var newuserid = parseInt($(this).parents().attr("data-order"));

                    $.ajax({
                        type: "post",
                        url: base_url + "admin/orders/notifications",
                        data: 'notification_id=' + notification_id + '&read_by=' + userid,
                        success: function (data) {
                            window.location.href = base_url + "admin/users/edit/" + newuserid;
                        }
                    });
                });
                $(document).on('click', '.tool_notification a', function (e) {
                    e.preventDefault();
                    var notification_id = parseInt($(this).parents().attr("data-notify"));
                    var userid = parseInt($(this).parents().attr("data-user"));
                    var newuserid = parseInt($(this).parents().attr("data-order"));

                    $.ajax({
                        type: "post",
                        url: base_url + "admin/orders/notifications",
                        data: 'notification_id=' + notification_id + '&read_by=' + userid,
                        success: function (data) {
                            window.location.href = base_url + "admin/tools/edit/" + newuserid;
                        }
                    });
                });
                $(document).on('click', '.recipe_notification a', function (e) {
                    e.preventDefault();
                    var notification_id = parseInt($(this).parents().attr("data-notify"));
                    var userid = parseInt($(this).parents().attr("data-user"));
                    var newuserid = parseInt($(this).parents().attr("data-order"));

                    $.ajax({
                        type: "post",
                        url: base_url + "admin/orders/notifications",
                        data: 'notification_id=' + notification_id + '&read_by=' + userid,
                        success: function (data) {
                            window.location.href = base_url + "admin/recipes/edit/" + newuserid;
                        }
                    });
                });
            });
        </script>

        <script>
            var reloadXML = setInterval(function () {
                messagesajax1();
            }, 30000);
            function messagesajax1(){
                $.ajax({
                    type: "POST",
                    url: base_url + 'admin/orders/messageCount/',
                    success: function(data){
                        var messages = parseInt($(".mess_counts").text());
                        if(isNaN(messages)){
                            var messages = 0;
                        }

                        if(isNaN(parseInt(data))){
                            var confirmdata = 0;
                        }
                        else
                        {
                            var confirmdata = parseInt(data);
                        }
                        if (messages != confirmdata)
                        {
                            if(confirmdata == 0){
                                $(".mess_counts").text('');
                            }else{
                                $(".mess_counts").text(confirmdata);
                            }

                            messagesajax();
                        }

                    },
                    global: false,
                })
            }
            function messagesajax() {
                $.ajax({
                    type: "POST",
                    url: base_url + 'admin/orders/messageTotalCount/',
                    success: function (data) {
                        if(data != ''){
                            $(".ajax_messages").html(data);
                        }else{
                            $(".ajax_messages").html('');
                        }
                        div
                    },
                    global: false,
                });
            }
            var reloadXML = setInterval(function () {
                notificationajax1();
                //notificationajax();
            }, 30000);

            function notificationajax1() {
                $.ajax({
                    type: "POST",
                    url: base_url + 'admin/orders/notificationsTotalCount/',
                    success: function (data) {
                        var notifications = parseInt($(".noti_count").text());
                        if(isNaN(notifications)){
                        var notifications = 0;
                        }

                        if(isNaN(parseInt(data))){
                            var confirmdata = 0;
                        }
                        else
                        {
                            var confirmdata = parseInt(data);
                        }

                        if (notifications != confirmdata)
                        {
                            $(".noti_count").text(confirmdata);
                            notificationajax();
                        }
                    },
                    global: false,
                });
            }
            function notificationajax() {
                $.ajax({
                    type: "POST",
                    url: base_url + 'admin/orders/notificationsCount/',
                    success: function (data) {
                        $(".notification_ajax_messages").html(data);
                    }
                });
            }
            //To show ajax processing sign//
            var nonTrackableAjaxURL = ["admin/dashboard/getlatestmessage","admin/orders/messagelisting","admin/orders/groupmembers","admin/orders/add","admin/recipes/add","admin/messages","admin/orders/view","admin/orders/notificationsTotalCount","admin/orders/notificationsCount","admin/users/getUserInfo","admin/orders/ajaxGetUserBussinessUnit","admin/orders/listing-ajax","admin/orders/new-listing-ajax","admin/orders/listing-ajax-pro","admin/orders/getRedoData"];
            var caseMatched = 0;
            $(document).ajaxSend(function( event, jqxhr, settings ){
                caseMatched = 0
                //console.log(settings.url);  
                $.each(nonTrackableAjaxURL, function (key, value) {
                    if (settings.url.toLowerCase().indexOf(value.toLowerCase()) >= 0)
                    {
                        caseMatched = 1;
                    }
                });
                if (caseMatched == 0)
                {
//                    //console.log(event.target.URL);
                    $("#loading").show();
                }
            }).ajaxComplete(function () {
                $("#loading").hide();
            }).ajaxError(function (event, jqXHR, options, exception) {
                $("#loading").hide();
                
                var msg = '';
                if (jqXHR.status === 0) {
                    msg = 'Not connect.\n Verify Network.';
                } else if (jqXHR.status == 404) {
                    msg = 'Requested page not found. [404]';
                } else if (jqXHR.status == 500) {
                    msg = 'Internal Server Error [500].';
                } else if (jqXHR.status == 403) {
                    msg = 'Unauthorized [403].';
                } else if (exception === 'timeout') {
                    msg = 'Time out error.';
                } else if (exception === 'abort') {
                    msg = 'Ajax request aborted.';
                } else {
                    msg = 'Uncaught Error.\n' + jqXHR.responseText;
                }
                // swal({
                //     text: msg + ' Please refresh the page',
                //     icon: "error"
                // })

            });
            $(document).ready(function () {
                $('input').attr('autocomplete', 'false');
                $('[data-toggle="popover"]').popover();
            });
            

            $(document).on('click','.priority_order_excel', function(e){
                e.preventDefault();

                swal({
                    text: "Are you sure you want to download Priortiy Orders Excel File ?",
                    icon: "info",
                    buttons: true,
                })
                .then(function(willChange){
                    if (willChange) {

                        $.ajax({
                            //type: "post",
                            url: base_url + "/admin/orders/download-pending-start-orders/",
                            dataType: 'json',
                            //data: 'recipeArray=' + recipeArray,
                            success: function (data) {
                                //alert(data.status);
                               if(data.status == 'success'){
                                    window.location.href = base_url + "admin/orders/download-pending-start-orders/";
                                }
                                else{
                                    swal({
                                        text: "No Priortiy Orders Found.",
                                        icon: "info"
                                    })
                                }
                            }
                        });
                    }
                });
            });
            //To display model for sitewise tool export (only in case of superadmin)
            $(document).on('click','.toolExport', function(e){
                e.preventDefault()
                var user_role = <?php echo $userrole_id; ?>;
                var access_permission = <?php echo $super_admin_access; ?>;

                if(user_role == access_permission){
                    e.preventDefault();
                    $('#selectsite').modal('show');
                }else{
                    $export = base_url + "admin/tools/toolExportNew/";
                    window.location.href = $export;
                }

            });

            $(document).on('click','.tagExport', function(e){
                e.preventDefault()
                // var user_role = <?php echo $userrole_id; ?>;
                // var access_permission = <?php echo $super_admin_access; ?>;

                // if(user_role == access_permission){
                    e.preventDefault();
                    $('#selectsitetag').modal('show');
                // }else{
                //     $export = base_url + "admin/tools/toolExportNew/";
                //     window.location.href = $export;
                // }

            });

        $(document).ready(function() {
            var currentState = $('#toggleSwitch').prop('checked');

            $('#toggleSwitch').change(function() {
                var newState = $(this).prop('checked');
                var value = newState ? 2 : 1; 
                swal({
                    title: "Are you sure?",
                    text: "Are you sure you want to make GWS view only.",
                    icon: "warning",
                    buttons: ["No", "Yes"], 
                    dangerMode: true,
                }).then((willChange) => {
                    if (willChange) {
                        $.ajax({
                            type: "POST",
                            url: base_url + "admin/sites/viewOnly/" + value,
                            data: { checkbox_value: value },
                            dataType: 'json',
                            success: function (data) {
                                if (data.status === 'success') {
                                    swal("success", "GWS View Successfully Changed", "success");
                                    location.reload(); 
                                } else {
                                    swal("Error", "Something went wrong. Please try again.", "error");
                                }
                            },
                            error: function(xhr, status, error) {
                                swal("Error", "An error occurred: " + error, "error");
                            }
                        });
                    } else {
                        $(this).prop('checked', currentState);
                    }
                });
            });
        });
        </script>
        <style>
        .popover-title {

            background: #00a9e0;
            color: #fff;
            font-size: 11px;
            text-align: center;
            margin-top: 0 !important;
            padding: 3px 14px;
        }
        .popover-content {

            padding: 3px 5px;
            font-size: 11px;
        }
        </style>
    </body>
</html>