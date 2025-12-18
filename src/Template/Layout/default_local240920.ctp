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
$msgcount = $this->Custom->messageCount();
$siteurl = $this->Custom->siteurl();
//$siteurl = $this->Custom->homeurl();
$controller = ($this->request->params['controller']) ? $this->request->params['controller'] : "";
$action = ($this->request->params['action']) ? $this->request->params['action'] : "";
$menuClass = '';
if (($controller == 'Orders') && ($action == 'add' || $action == 'edit'  || $action == 'reorder')) {
    //$menuClass = "mini-navbar";
}
//echo $user_main_role_id;
//print_r($user_permissions);
//$user_permissions = $this->Custom->get_user_permissions();
// print_r($user_permissions); die();
//echo '<pre>';print_r($result);
?>
<!DOCTYPE html>
<html>
    <head>
        <?= $this->Html->charset() ?>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>
            <?= "Global Wafer Service" ?>
        </title>
        <?= $this->Html->meta('icon') ?>
        <?= $this->Html->css('plugins/summernote/summernote.css') ?>
        <?= $this->Html->css('plugins/summernote/summernote-bs3.css') ?>
        <?= $this->Html->css('bootstrap.min.css') ?>
        <?= $this->Html->css('animate.css') ?>
        <?= $this->Html->css('style.css') ?>
        <?= $this->Html->css(['print.css'],['media'=>'print']) ?>
        <?= $this->Html->css('font-awesome/css/font-awesome.css') ?>
        <?= $this->Html->css('custom.css') ?>
        <?= $this->Html->css('icofont.css') ?>
        <?= $this->fetch('meta') ?>
        <?= $this->fetch('css') ?>
        <?= $this->fetch('script') ?>

        <?= $this->Html->css('plugins/chosen/bootstrap-chosen.css') ?>
        <!-- FooTable -->
        <?= $this->Html->css('plugins/footable/footable.core.css') ?>
        <?= $this->Html->css('plugins/select2/select2.min.css') ?>
        <?= $this->Html->css('plugins/datapicker/datepicker3.css') ?>
        

        <!--jQuery Tab CSS-->
        <?= $this->Html->css('jquery-ui.css') ?>
        <?= $this->Html->script('jquery-3.1.1.min.js') ?>
        <?= $this->Html->script('jdenticon1.8.0.js') ?>
    </head>
    <style>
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
</style>
    <body class="<?= $menuClass; ?>">
        <?php
        $id = $this->request->session()->read('Auth.User.id');
        $search_history = $this->request->session()->read('search_history');
        $user = $this->request->session()->read('Auth.User');
        //$user = $this->request->session()->read('Auth.User'); 
        ?>
        <div id="wrapper">
            <nav class="navbar-default navbar-static-side" role="navigation">
                <div class="sidebar-collapse">

                    <a class="navbar-brand admin-logo" href="#">
                    
                    <!--img class="pull-left" src="http://securedstaging.com/worldwafer/img/admin-logo.svg" width="46"/--> 
                   
                    
                    <!--?= $this->Html->image('admin-logo.svg', array('class' => 'pull-left','width' => 46)) ?-->

                   <?= $this->Html->image('admin-logo-text.png', array('class' => 'text-logo','width' => 68)) ?>
                   <!--img class="pull-left text-logo " src="http://securedstaging.com/worldwafer/img/admin-logo-text.png" width="70"/--> 
                
                    <div style="clear:both;"></div>
                     </a>
                     
                     


                    <ul class="nav metismenu" id="side-menu">

                        <li class="nav-header">
                            <div class="dropdown profile-element"> <span>
                                    <?php
                                        if (!empty($user['profile_picture'])) {
                                            $filename = $siteurl . 'img/uploads/profile/' . $user['profile_picture'];
                                            if(file_exists(WWW_ROOT . 'img/uploads/profile/' .$user['profile_picture'])){
                                            echo '<img src="'.$filename.'" width="48">';
                                            }
                                            else {
                                            ?>
                                            <canvas width="48" height="48" data-jdenticon-value="<?= $user['first_name'] . " " . $user['last_name'] ?>"></canvas>
                                            <?php                                                   
                                            }
                                        }
                                        else
                                        {
                                    ?>
                                    <canvas width="48" height="48" data-jdenticon-value="<?= $user['first_name'] . " " . $user['last_name'] ?>"></canvas>
                                    <?php       
                                        }
                                     ?>
                                </span>
                                <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                                    <span class="clear"> <span class="block m-t-xs"> <strong class="font-bold"><?= $user['first_name'] . " " . $user['last_name'] ?></strong>
                                        </span> <span class="text-muted text-xs block padding"> <b class="caret"></b></span> </span> </a>
                                <ul class="dropdown-menu animated fadeInRight m-t-xs">
                                    <li><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_CHANGE_PASSWORD', $setlanguage)), ['controller' => 'Users', 'action' => 'changePassword']) ?></li>    
                                    <li><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_EDIT_PROFILE', $setlanguage)), ['controller' => 'Users', 'action' => 'editProfile']) ?></li>    
                                    <li>  <?= $this->Html->link(__($this->Custom->langSettings('HEADER_LOGOUT', $setlanguage)), ['controller' => 'Users', 'action' => 'logout'], ['escape' => false]) ?></li>
                                </ul>
                            </div>

                        </li>
                        <li class="<?php
                        if (($this->request->params['controller'] == 'Home') && ($this->request->params['action'] == 'index')) {
                            echo "active selected_li";
                        }
                        ?>">
                                <?= $this->Html->link(__('<i class="fa fa-home"></i> <span class="nav-label">' . $this->Custom->langSettings('SIDEBAR_MENU_HOME', $setlanguage) . '</span>'), ['controller' => 'Home', 'action' => 'index'], ['escape' => false]) ?>

                        </li> 
                        <?php if (in_array($user_main_role_id, Configure::read('document_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['document_access'] == "1")) { ?> 
                            <li class="<?php
                            if (($this->request->params['controller'] == 'Documents')) {
                                echo "active";
                            }
                            ?>">
                                <a href="#"><i class="fa fa-files-o"></i> <span class="nav-label"><?= $this->Custom->langSettings('SIDEBAR_MENU_DOCUMENT', $setlanguage) ?> </span> <span class="fa arrow"></span> </a>
                                <ul class="nav nav-second-level collapse">
                                    <li class="<?php
                                    if (($controller == 'Documents') && ($action == 'add')) {
                                        echo "selected_li";
                                    }
                                    ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_DOCUMENT_ADD', $setlanguage)), ['controller' => 'Documents', 'action' => 'add']) ?></li>
                                    <li class="<?php
                                    if (($controller == 'Documents') && ($action == 'index')) {
                                        echo "selected_li";
                                    }
                                    ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_DOCUMENT_MANAGE', $setlanguage)), ['controller' => 'Documents', 'action' => 'index']) ?></li>

                                </ul>
                            </li>
                            <!--li>
                                <a href="#"><i class="fa fa-random"></i> <span class="nav-label"><?= $this->Custom->langSettings('SIDEBAR_MENU_MTA', $setlanguage) ?></a>

                            </li-->
                        <?php } else { ?>
                            <li class="<?php
                            if (($this->request->params['controller'] == 'Documents')) {
                                echo "active selected_li";
                            }
                            ?>"> <?= $this->Html->link(__('<i class="fa fa-files-o"></i><span class="nav-label">' . $this->Custom->langSettings('SIDEBAR_MENU_DOCUMENT', $setlanguage) . '</span>'), ['controller' => 'Documents', 'action' => 'index'], ['escape' => false]) ?></li>

                        <?php } ?>
                        <?php if(in_array($user_main_role_id, Configure::read('manage_permission_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['manage_permission_access'] == "1")):?>
                            <li class="<?php
                        if (($this->request->params['controller'] == 'Permission') && ($this->request->params['action'] == 'index')) {
                            echo "active selected_li";
                        }
                        ?>">
                            <?= $this->Html->link(__('<i class="fa fa-lock"></i> <span class="nav-label">' . $this->Custom->langSettings('MANAGE_PERMISSION', $setlanguage) . '</span>'), ['controller' => 'Permission', 'action' => 'index'], ['escape' => false]) ?>
                        </li>
                        <?php endif;?>
                        <li class="<?php
                        if (($this->request->params['controller'] == 'Messages') && ($this->request->params['action'] == 'index')) {
                            echo "active selected_li";
                        }
                        ?>">
                                <?= $this->Html->link(__('<i class="fa fa-envelope-o"></i> <span class="nav-label">' . $this->Custom->langSettings('SIDEBAR_MENU_MESSAGES', $setlanguage) . '</span>'), ['controller' => 'Messages', 'action' => 'index'], ['escape' => false]) ?>

                        </li>

                        <li class="<?php
                            if (($this->request->params['controller'] == 'NewsAnnouncements')) {
                                echo "active";
                            }
                            
                            ?>">
                            <a href="#"><i class="fa fa-newspaper-o"></i> <span class="nav-label"><?= $this->Custom->langSettings('NEWS_ANNOUNCEMENT', $setlanguage) ?> </span> <span class="fa arrow"></span> </a>
                            <ul class="nav nav-second-level collapse">
                            <?php if (in_array($user_main_role_id, Configure::read('add_news_announcement_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['add_news_announcement_access'] == "1")) {
                            ?> <li class="<?php
                            if (($controller == 'NewsAnnouncements') && ($action == 'add')) {
                                echo "selected_li";
                            } ?>"><?= $this->Html->link(__($this->Custom->langSettings('NEWS_ANNOUNCEMENT_ADD', $setlanguage)), ['controller' => 'NewsAnnouncements', 'action' => 'add']) ?></li> <?php
                            } ?>
                            <?php // if (in_array($user['user_role_id'], Configure::read('view_news_announcement_access'))) {
                            ?> <li class="<?php
                            if (($controller == 'NewsAnnouncements') && ($action == 'index')) {

                             echo "selected_li";
                            }
                        ?>"><?= $this->Html->link(__($this->Custom->langSettings('NEWS_ANNOUNCEMENT_VIEW', $setlanguage)), ['controller' => 'NewsAnnouncements', 'action' => 'index']) ?></li> <?php
                       // }
                        ?> </ul></li>
                        <li class="<?php
                        if (($this->request->params['controller'] == 'Orders')) {
                            echo "active";
                        }
                        ?>">
                            <a href="#"><i class="fa fa-file-text-o"></i> <span class="nav-label"><?= $this->Custom->langSettings('SIDEBAR_MENU_ORDER', $setlanguage) ?></span><span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level collapse">
                                <li class="<?php
                                if (($controller == 'Orders') && ($action == 'add')) {
                                    echo "selected_li";
                                }
                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_CREATE_ORDER', $setlanguage)), ['controller' => 'Orders', 'action' => 'add']) ?></li>
<!--                                <li class="<?php
                                if (($controller == 'Orders') && ($action == 'addExisting')) {
                                    echo "selected_li";
                                }
                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('CREATE_EXISTING_ORDER', $setlanguage)), ['controller' => 'Orders', 'action' => 'addExisting']) ?></li>-->
                                <li class="<?php
                                if (($controller == 'Orders') && ($action == 'addExistingProcessFlow')) {
                                    echo "selected_li";
                                }
                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('CREATE_EXISTING_PROCESS_FLOW_ORDER', $setlanguage)), ['controller' => 'Orders', 'action' => 'addExistingProcessFlow']) ?></li>
                                <li class="<?php
                                $order_refer_url = '';
                                if(!empty($search_history)){
                                    if(isset($search_history['order_listing']) && !empty($search_history['order_listing'])){
                                        $order_refer_url = $search_history['order_listing'];
                                    }
                                }
                                if (($controller == 'Orders') && ($action == 'index')) {
                                    echo "selected_li";
                                }
                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_MANAGE_ORDER', $setlanguage)), ['controller' => 'Orders', 'action' => 'index','?' => $order_refer_url]) ?> </li>
                                 <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['export_menu_access'] == "1")) : ?>
                                <li class="<?php
                                $export_order_refer_url = '';
                                if(!empty($search_history)){
                                    if(isset($search_history['export_order_listing']) && !empty($search_history['export_order_listing'])){
                                        $export_order_refer_url = $search_history['export_order_listing'];
                                    }
                                }                                       
                                        if (($controller == 'Orders') && ($action == 'ordersExport')) {
                                            echo "selected_li";
                                        }
                                        ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_ORDER_EXPORT', $setlanguage)), ['controller' => 'Orders', 'action' => 'ordersExport','?' => $export_order_refer_url]) ?>  
                                    </li>

                                <?php endif;?>
                                <?php if (in_array($user_main_role_id, Configure::read('monthly_report_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['order_manage_access'] == "1")) : ?>
                                    <li class="<?php
                                $monthly_report_order_refer_url = '';
                                if(!empty($search_history)){
                                    if(isset($search_history['monthly_report_order_listing']) && !empty($search_history['monthly_report_order_listing'])){
                                        $monthly_report_order_refer_url = $search_history['monthly_report_order_listing'];
                                    }
                                }
                                        if (($controller == 'Orders') && ($action == 'ordersReport')) {
                                            echo "selected_li";
                                        }
                                        ?>"><?= $this->Html->link(__($this->Custom->langSettings('ORDERS_REPORT', $setlanguage)), ['controller' => 'Orders', 'action' => 'ordersReport','?' => $monthly_report_order_refer_url]) ?> 
                                    </li>
                                    <?php endif;?>
                                    <?php if (in_array($user_main_role_id, Configure::read('monthly_report_manage_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['order_manage_access'] == "1")) : ?>
                                    <li class="<?php
                                        if (($controller == 'Orders') && ($action == 'monthlyReportManage')) {
                                            echo "selected_li";
                                        }
                                        ?>"><?= $this->Html->link(__($this->Custom->langSettings('MONTHLY_REPORT_MANAGE', $setlanguage)), ['controller' => 'Orders', 'action' => 'monthlyReportManage']) ?> 
                                    </li> 
                                <?php endif; ?>
                            </ul>
                        </li>
                        <!--li class="<?php
                        if (($this->request->params['controller'] == 'Tickets') && ($this->request->params['action'] == 'index')) {
                            echo "active selected_li";
                        }
                        ?>">
                                <?= $this->Html->link(__('<i class="fa fa-ticket"></i> <span class="nav-label">' . $this->Custom->langSettings('SIDEBAR_MENU_TICKETS', $setlanguage) . '</span>'), ['controller' => 'Tickets', 'action' => 'index'], ['escape' => false]) ?>

                        </li-->
                        <?php
                    if (in_array($user_main_role_id, Configure::read('settings_access')) || (isset($user_permissions) && !empty($user_permissions)  && ($user_permissions['docs_category_access'] == "1" || $user_permissions['language_access'] == "1" ||$user_permissions['smtp_access'] == "1" || $user_permissions['testserver_emails_access'] == "1"))) {
                        if (($this->request->params['controller'] == 'DocumentsCategory')  || ($this->request->params['controller'] == 'LanguageSettings') || $this->request->params['action']=="smtpSetting" || $this->request->params['action']=="testServerEmails") {
                            $class = "active";
                        } else {
                            $class = "";
                        }
                        ?>

                        <?php
                        if (in_array($user_main_role_id, Configure::read('docs_category_access'))  || in_array($user_main_role_id, Configure::read('language_access')) || in_array($user_main_role_id, Configure::read('smtp_access')) || (isset($user_permissions) && !empty($user_permissions)  && ($user_permissions['docs_category_access'] == "1" || $user_permissions['language_access'] == "1" || $user_permissions['smtp_access'] == "1" || $user_permissions['testserver_emails_access'] == "1"))) { ?>
                        <li class="<?= $class ?>">
                            <a href="#"><i class="fa fa-cogs"></i> <span class="nav-label"><?= $this->Custom->langSettings('SIDEBAR_MENU_SETTINGS', $setlanguage) ?> </span><span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level collapse">
                                <?php if (in_array($user_main_role_id, Configure::read('docs_category_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['docs_category_access'] == "1")) : ?>
                                    <li class="<?php
                                    if (($this->request->params['controller'] == 'DocumentsCategory')) {
                                        echo "active";
                                    }
                                    ?>">
                                        <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_DOCUMENT_CATEGORY', $setlanguage) ?><span class="fa arrow"></span></a>
                                        <ul class="nav nav-third-level">
                                            <li  class="<?php
                                            if (($controller == 'DocumentsCategory') && ($action == 'add')) {
                                                echo "selected_li";
                                            }
                                            ?>">
                                                     <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_DOCUMENT_CATEGORY_ADD', $setlanguage)), ['controller' => 'DocumentsCategory', 'action' => 'add']) ?>
                                            </li>
                                            <li  class="<?php
                                            if (($controller == 'DocumentsCategory') && ($action == 'index')) {
                                                echo "selected_li";
                                            }
                                            ?>"> 
                                                     <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_DOCUMENT_CATEGORY_MANAGE', $setlanguage)), ['controller' => 'DocumentsCategory', 'action' => 'index']) ?> 
                                            </li>
                                            <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['export_menu_access'] == "1")) : ?>
                                                <li  class="<?php
                                                if (($controller == 'DocumentsCategory') && ($action == 'documentCategoryExport')) {
                                                    echo "selected_li";
                                                }
                                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_DOCUMENT_CATEGORY_EXPORT', $setlanguage)), ['controller' => 'DocumentsCategory', 'action' => 'documentCategoryExport']) ?> 
                                                </li>
                                            <?php endif; ?>

                                        </ul>
                                    </li>
                                <?php endif; ?>

                                <?php if (in_array($user_main_role_id, Configure::read('language_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['language_access'] == "1")) : ?>
                                    <?php // if (in_array($user['user_role_id'], Configure::read('language_setting_access'))) { ?>
                                    <li class="<?php
                                    if (($this->request->params['controller'] == 'LanguageSettings') && ($this->request->params['action'] == 'index')) {
                                        echo "selected_li";
                                    }
                                    ?>">
                                            <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_LANGUAGE_SETTINGS', $setlanguage)), ['controller' => 'LanguageSettings', 'action' => 'index']) ?>
                                    </li>
                                    <?php /* if (in_array($user['user_role_id'], Configure::read('export_menu_access'))) : ?>
                                        <li  class="<?php
                                        if (($controller == 'LanguageSettings') && ($action == 'languageSettingExport')) {
                                            echo "selected_li";
                                        }
                                        ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_LANGUAGE_SETTINGS_EXPORT', $setlanguage)), ['controller' => 'LanguageSettings', 'action' => 'languageSettingExport']) ?> 
                                        </li>
                                        <?php endif; */ ?>
                                <?php // } ?>
                                    <?php endif; ?>
                                    <?php   if (in_array($user_main_role_id, Configure::read('smtp_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['smtp_access'] == "1")) { ?>
                                    <li class="<?php
                                    if (($this->request->params['controller'] == 'Users') && ($this->request->params['action'] == 'smtpSetting')) {
                                        echo "selected_li";
                                    }
                                    ?>">
                                            <?= $this->Html->link($this->Custom->langSettings('SMTP_FIELD_SETTINGS', $setlanguage), ['controller' => 'Users', 'action' => 'smtp_setting']);?>
                                    </li>

                                    <?php } ?>
                                    <?php   if (in_array($user_main_role_id, Configure::read('testserver_emails_access'))  || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['testserver_emails_access'] == "1")) { ?>
                                    <li class="<?php
                                    if (($this->request->params['controller'] == 'Users') && ($this->request->params['action'] == 'testServerEmails')) {
                                        echo "selected_li";
                                    }
                                    ?>">
                                            <?= $this->Html->link($this->Custom->langSettings('SIDEBAR_MENU_TESTSERVER_EMAILS', $setlanguage), ['controller' => 'Users', 'action' => 'testServerEmails']);?>
                                    </li>
                                    <?php }  ?>
                                    <!--li>
                                                <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_PROVIDER_ORGANIZATION', $setlanguage) ?><span class="fa arrow"></span> </a>

                                                <ul class="nav nav-third-level">
                                                    <li>
                                                        <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_PROVIDER_ORGANIZATION_ADD', $setlanguage) ?></a>
                                                    </li>
                                                    <li>
                                                        <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_PROVIDER_ORGANIZATION_MANAGE', $setlanguage) ?></a>
                                                    </li>
                                                </ul>


                                            </li-->
                            </ul>
                        </li>
                    <?php  } 
                    }
                    ?>
                        <?php
                        if (in_array($user_main_role_id, Configure::read('organization_settings_access')) || (isset($user_permissions) && !empty($user_permissions)  && ($user_permissions['bu_access'] == "1" || $user_permissions['departments_access'] == "1" || $user_permissions['measurement_type_access'] == "1" || $user_permissions['measurement_type_values_access'] == "1"|| $user_permissions['bu_manage_access'] == "1"|| $user_permissions['process_type_manage_access'] == "1"|| $user_permissions['process_flow_access'] == "1"|| $user_permissions['process_params_manage_access'] == "1"|| $user_permissions['process_values_manage_access'] == "1"|| $user_permissions['recipes_access'] == "1"|| $user_permissions['sites_access'] == "1"|| $user_permissions['shipping_menu_access'] == "1"|| $user_permissions['tool_area_access'] == "1"|| $user_permissions['tools_access'] == "1"|| $user_permissions['wafer_type_view_access'] == "1" || $user_permissions['wafer_type_access'] == "1"))) {
                            if (($this->request->params['controller'] == 'ProcessFlow') || ($this->request->params['controller'] == 'ShippingCharges') || ($this->request->params['controller'] == 'RecipeGroups') || ($this->request->params['controller'] == 'Recipes') || ($this->request->params['controller'] == 'Tools') || ($this->request->params['controller'] == 'ProcessType') || ($this->request->params['controller'] == 'ProcessParameters') || ($this->request->params['controller'] == 'ProcessParameterValues') || ($this->request->params['controller'] == 'ToolsArea') || ($this->request->params['controller'] == 'WaferTypes') || ($this->request->params['controller'] == 'MeasurementType') || ($this->request->params['controller'] == 'MeasurementTypeValues') || ($this->request->params['controller'] == 'BusinessUnits') || ($this->request->params['controller'] == 'Departments') 
                             || ($this->request->params['controller'] == 'Sites') 
                             || ($this->request->params['controller'] == 'Bu')  ) 
                            
                            {
                                $class = "active";
                            } else {
                                $class = "";
                            }
                            ?>


                            <li  class="<?= $class ?>">
                                <a href="#"><i class="fa fa-cog"></i> <span class="nav-label"><?= $this->Custom->langSettings('COMMON_ORGANIZATION_SETTINGS', $setlanguage) ?> </span><span class="fa arrow"></span></a>
                                <ul class="nav nav-second-level collapse">
                                <?php /** BusinessUnits Menu- chahat */ ?>
                                <?php  if (in_array($user_main_role_id, Configure::read('bu_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['bu_access'] == "1")) : ?>
                                        <li class="<?php
                                        if (($this->request->params['controller'] == 'Bu')) {
                                            echo "active";
                                        }
                                        ?>">
                                            <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_BU', $setlanguage) ?> <span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                            <li  class="<?php
                                                if (($controller == 'Bu') && ($action == 'add')) {
                                                    echo "selected_li";
                                                }
                                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_BU_ADD', $setlanguage)), ['controller' => 'Bu', 'action' => 'add']) ?></li>
                                           
                                       
                                        <li  class="<?php
                                        $bu_refer_url = '';
                                        if(!empty($search_history)){
                                            if(isset($search_history['bu_listing']) && !empty($search_history['bu_listing'])){
                                                $bu_refer_url = $search_history['bu_listing'];
                                            }
                                        }
                                        if (($controller == 'Bu') && ($action == 'index')) {
                                            echo "selected_li";
                                        }
                                        ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_BU_MANAGE', $setlanguage)), ['controller' => 'Bu', 'action' => 'index','?' => $bu_refer_url]) ?> 
                                        </li>
                                        <?php /* if (in_array($user_main_role_id, Configure::read('export_menu_access'))) : ?>
                                        <li  class="<?php
                                        if (($controller == 'Bu') && ($action == 'buExport')) {
                                            echo "selected_li";
                                        }
                                        ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_BU_EXPORT', $setlanguage)), ['controller' => 'Bu', 'action' => 'buExport']) ?> 
                                        </li>
                                        <?php endif; */ ?>
                                    </ul>
                                </li><?php endif;  ?>
                                <!-- Departments menu -->
                                <?php if (in_array($user_main_role_id, Configure::read('departments_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['departments_access'] == "1")) : ?>
                                        <li class="<?php
                                        if (($this->request->params['controller'] == 'Departments')) {
                                            echo "active";
                                        }
                                        ?>">
                                            <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_DEPARTMENT', $setlanguage) ?> <span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <li>
                                                <li  class="<?php
                                                if (($controller == 'Departments') && ($action == 'add')) {
                                                    echo "selected_li";
                                                }
                                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_DEPARTMENT_ADD', $setlanguage)), ['controller' => 'Departments', 'action' => 'add']) ?></li>
                                            </li>
                                        <li>
                                        <li  class="<?php
                                        $department_refer_url = '';
                                        if(!empty($search_history)){
                                            if(isset($search_history['department_listing']) && !empty($search_history['department_listing'])){
                                                $department_refer_url = $search_history['department_listing'];
                                            }
                                        }
                                        if (($controller == 'Departments') && ($action == 'index')) {
                                            echo "selected_li";
                                        }
                                        ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_DEPARTMENT_MANAGE', $setlanguage)), ['controller' => 'Departments', 'action' => 'index','?' => $department_refer_url]) ?> 
                                        </li>
                                        <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['export_menu_access'] == "1")) : ?>
                                        <li  class="<?php
                                        if (($controller == 'Departments') && ($action == 'departmentsExport')) {
                                            echo "selected_li";
                                        }
                                        ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_CUSTOMER_DEPARTMENTS_EXPORT', $setlanguage)), ['controller' => 'Departments', 'action' => 'departmentsExport']) ?> 
                                        </li>
                                        <?php endif; ?>
                                    </ul>
                                </li><?php endif; ?>
                                
                                <?php  if (in_array($user_main_role_id, Configure::read('measurement_type_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['measurement_type_access'] == "1")) : ?>
                                        <li class="<?php
                                        if (($this->request->params['controller'] == 'MeasurementType')) {
                                            echo "active";
                                        }
                                        ?>">
                                            <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_MEASUREMENT_TYPE', $setlanguage)  ?><span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <?php if (in_array($user_main_role_id, Configure::read('measurement_type_access'))|| (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['measurement_type_access'] == "1")) : ?>
                                                    <li class="<?php
                                                    if (($controller == 'MeasurementType') && ($action == 'add')) {
                                                        echo "selected_li";
                                                    }
                                                    ?>">
                                                    <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_ADD', $setlanguage)), ['controller' => 'MeasurementType', 'action' => 'add']) ?></li>
                                                <?php endif; ?>
                                                <li class="<?php
                                                if (($controller == 'MeasurementType') && ($action == 'index')) {
                                                    echo "selected_li";
                                                }
                                                ?>"> <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_LISTING', $setlanguage)), ['controller' => 'MeasurementType', 'action' => 'index']) ?></li>
                                                
                                                <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['export_menu_access'] == "1")) : ?>
                                                    <li class="<?php
                                                    if (($controller == 'MeasurementType') && ($action == 'measurementTypeExport')) {
                                                        echo "selected_li";
                                                    }
                                                    ?>"> <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_EXPORT', $setlanguage)), ['controller' => 'MeasurementType', 'action' => 'measurementTypeExport']) ?>
                                                    </li>
                                                <?php endif; ?>
                                            </ul>
                                        </li>

                                    <?php endif; ?>
                                    
                                      <?php  if (in_array($user_main_role_id, Configure::read('measurement_type_values_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['measurement_type_values_access'] == "1")) : ?>
                                        <li class="<?php
                                        if (($this->request->params['controller'] == 'MeasurementTypeValues')) {
                                            echo "active";
                                        }
                                        ?>">
                                            <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_VALUES', $setlanguage)  ?><span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <?php if (in_array($user_main_role_id, Configure::read('measurement_type_values_access'))|| (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['measurement_type_values_access'] == "1")) : ?>
                                                    <li class="<?php
                                                    if (($controller == 'MeasurementTypeValues') && ($action == 'add')) {
                                                        echo "selected_li";
                                                    }
                                                    ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_VALUES_ADD', $setlanguage)), ['controller' => 'MeasurementTypeValues', 'action' => 'add']) ?></li>
                                                <?php endif; ?>
                                                <li class="<?php
                                                if (($controller == 'MeasurementTypeValues') && ($action == 'index')) {
                                                    echo "selected_li";
                                                }
                                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_VALUES_LISTING', $setlanguage)), ['controller' => 'MeasurementTypeValues', 'action' => 'index']) ?></li>
                                                
                                                <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['export_menu_access'] == "1")) : ?>
                                                    <li class="<?php
                                                        if (($controller == 'MeasurementTypeValues') && ($action == 'measurementTypeValueExport')) {
                                                            echo "selected_li";
                                                        }
                                                        ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_VALUE_EXPORT', $setlanguage)), ['controller' => 'MeasurementTypeValues', 'action' => 'measurementTypeValueExport']) ?>
                                                    </li>
                                                <?php endif; ?>
                                                
                                            </ul>
                                        </li>

                                    <?php endif;  ?>
                                
                                
                                
                                <?php /** to be hidden for the time being "Measurement Start"*/?>  
                                     
                                     <?php /* if (in_array($user['user_role_id'], Configure::read('measurement_type_access')) || in_array($user['user_role_id'], Configure::read('measurement_type_values_access'))) : 
                                        if (($this->request->params['controller'] == 'MeasurementType')  || ($this->request->params['controller'] == 'MeasurementTypeValues')) {
                                        $iclass = "active";
                                        } else {
                                        $iclass = "";
                                        }
                                        ?>        
                                        <li class="<?= $iclass ?>"> 
                                 <a href="#"><?= $this->Custom->langSettings('MEASUREMENT_TITLE', $setlanguage) ?><span class="fa arrow"></span></a>
                                 <ul class="nav nav-third-level collapse">
                                <?php  if (in_array($user['user_role_id'], Configure::read('measurement_type_access'))) :  ?>
                                             <li class="<?php
                                             if (($this->request->params['controller'] == 'MeasurementType')) {
                                                 echo "active";
                                             }
                                             ?>">
                                                 <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_MEASUREMENT_TYPE', $setlanguage)  ?><span class="fa arrow"></span></a>
                                                 <ul class="nav nav-fourth-level">
                                                     <?php if (in_array($user['user_role_id'], Configure::read('measurement_type_access'))) : ?>
                                                         <li class="<?php
                                                         if (($controller == 'MeasurementType') && ($action == 'add')) {
                                                             echo "selected_li";
                                                         }
                                                         ?>">
                                                         <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_ADD', $setlanguage)), ['controller' => 'MeasurementType', 'action' => 'add']) ?></li>
                                                     <?php endif; ?>
                                                     <li class="<?php
                                                     if (($controller == 'MeasurementType') && ($action == 'index')) {
                                                         echo "selected_li";
                                                     }
                                                     ?>"> <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_LISTING', $setlanguage)), ['controller' => 'MeasurementType', 'action' => 'index']) ?></li>
                                                     
                                                     <?php if (in_array($user['user_role_id'], Configure::read('export_menu_access'))) : ?>
                                                         <li class="<?php
                                                         if (($controller == 'MeasurementType') && ($action == 'measurementTypeExport')) {
                                                             echo "selected_li";
                                                         }
                                                         ?>"> <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_EXPORT', $setlanguage)), ['controller' => 'MeasurementType', 'action' => 'measurementTypeExport']) ?>
                                                         </li>
                                                     <?php endif; ?>
                                                </ul>
                                             </li> 
     
                                         <?php endif; ?>
                                         
                                         <?php if (in_array($user['user_role_id'], Configure::read('measurement_type_values_access'))) : ?>
                                             <li class="<?php
                                             if (($this->request->params['controller'] == 'MeasurementTypeValues')) {
                                                 echo "active";
                                             }
                                             ?>">
                                                 <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_VALUES', $setlanguage)  ?><span class="fa arrow"></span></a>
                                                 <ul class="nav nav-fourth-level">
                                                     <?php if (in_array($user['user_role_id'], Configure::read('measurement_type_values_access'))) : ?>
                                                         <li class="<?php
                                                         if (($controller == 'MeasurementTypeValues') && ($action == 'add')) {
                                                             echo "selected_li";
                                                         }
                                                         ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_VALUES_ADD', $setlanguage)), ['controller' => 'MeasurementTypeValues', 'action' => 'add']) ?></li>
                                                     <?php endif; ?>
                                                     <li class="<?php
                                                     if (($controller == 'MeasurementTypeValues') && ($action == 'index')) {
                                                         echo "selected_li";
                                                     }
                                                     ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_VALUES_LISTING', $setlanguage)), ['controller' => 'MeasurementTypeValues', 'action' => 'index']) ?></li>
                                                     
                                                     <?php if (in_array($user['user_role_id'], Configure::read('export_menu_access'))) : ?>
                                                         <li class="<?php
                                                             if (($controller == 'MeasurementTypeValues') && ($action == 'measurementTypeValueExport')) {
                                                                 echo "selected_li";
                                                             }
                                                             ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_VALUE_EXPORT', $setlanguage)), ['controller' => 'MeasurementTypeValues', 'action' => 'measurementTypeValueExport']) ?>
                                                         </li>
                                                     <?php endif; ?>
                                                    
                                                 </ul>
                                             </li>
                                             <?php endif; ?>
                                             </ul>
                                             </li> 
                                         <?php endif;  */ ?>
                                          <?php /** Measurement end */ ?> 
                                    <?php   if (in_array($user_main_role_id, Configure::read('bu_manage_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['bu_manage_access'] == "1")) { ?>
                                    <li class="<?php
                                        if (($this->request->params['controller'] == 'BusinessUnits')) {
                                            echo "active";
                                        }
                                        ?>">
                                            <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_CUSTOMER_ORGANIZATION', $setlanguage) ?> <span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <li>
                                                <li  class="<?php
                                                if (($controller == 'BusinessUnits') && ($action == 'add')) {
                                                    echo "selected_li";
                                                }
                                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_CUSTOMER_ORGANIZATION_ADD', $setlanguage)), ['controller' => 'BusinessUnits', 'action' => 'add']) ?></li>
                                        </li>
                                        <li>
                                        <li  class="<?php
                                        if (($controller == 'BusinessUnits') && ($action == 'index')) {
                                            echo "selected_li";
                                        }
                                        ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_CUSTOMER_ORGANIZATION_MANAGE', $setlanguage)), ['controller' => 'BusinessUnits', 'action' => 'index']) ?> 
                                        </li>
                                        <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['export_menu_access'] == "1")) : ?>
                                        <li  class="<?php
                                        if (($controller == 'BusinessUnits') && ($action == 'businessUnitExport')) {
                                            echo "selected_li";
                                        }
                                        ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_CUSTOMER_ORGANIZATION_EXPORT', $setlanguage)), ['controller' => 'BusinessUnits', 'action' => 'businessUnitExport']) ?> 
                                        </li>
                                        <?php endif; ?>
                                    </ul>
                                </li> 
                                <?php } ?>
                                <!-- Process Area -->
                                <?php if (in_array($user_main_role_id, Configure::read('process_type_manage_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['process_type_manage_access'] == "1")) : ?>
                                        <li class="<?php
                                        if (($this->request->params['controller'] == 'ProcessType')) {
                                            echo "active";
                                        }
                                        ?>">
                                            <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_PROCESS_TYPE', $setlanguage) ?><span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <?php if (in_array($user_main_role_id, Configure::read('process_type_manage_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['process_type_manage_access'] == "1")) : ?>
                                                    <li class="<?php
                                                    if (($controller == 'ProcessType') && ($action == 'add')) {
                                                        echo "selected_li";
                                                    }
                                                    ?>">
                                                            <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_PROCESS_TYPE_ADD', $setlanguage)), ['controller' => 'ProcessType', 'action' => 'add']) ?>
                                                    </li>
                                                <?php endif; ?>
                                                <li class="<?php
                                                if (($controller == 'ProcessType') && ($action == 'index')) {
                                                    echo "selected_li";
                                                }
                                                ?>">
                                                        <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_PROCESS_TYPE_MANAGE', $setlanguage)), ['controller' => 'ProcessType', 'action' => 'index']) ?>
                                                </li>
                                                <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && isset($user_permissions) && !empty($user_permissions)   && $user_permissions['export_menu_access'] == "1")) : ?>
                                                    <li class="<?php
                                                    if (($controller == 'ProcessType') && ($action == 'processTypeExport')) {
                                                        echo "selected_li";
                                                    }
                                                    ?>">
                                                            <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_PROCESS_TYPE_EXPORT', $setlanguage)), ['controller' => 'ProcessType', 'action' => 'processTypeExport']) ?>
                                                    </li>
                                                <?php endif;?>

                                            </ul>
                                        </li>

                                    <?php endif; ?>
                                    <!-- Process Flow-->
                                    <?php if (in_array($user_main_role_id, Configure::read('process_flow_access')) || (isset($user_permissions) && isset($user_permissions) && isset($user_permissions) && !empty($user_permissions)    && $user_permissions['process_flow_access'] == "1")) : ?>
                                        <li class="<?php
                                        if (($this->request->params['controller'] == 'ProcessFlow')) {
                                            echo "active";
                                        }
                                        ?>">
                                            <a href="#"><!--span class="nav-label"--><?= $this->Custom->langSettings('SIDEBAR_MENU_PROCESS_FLOW', $setlanguage) ?> <!--/span--> <span class="fa arrow"></span> </a>
                                            <ul class="nav nav-third-level">

                                                <li class="<?php
                                                if (($controller == 'ProcessFlow') && ($action == 'add')) {
                                                    echo "selected_li";
                                                }
                                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('PROCESS_FLOW_ADD_TITLE', $setlanguage)), ['controller' => 'ProcessFlow', 'action' => 'add']) ?></li>
                                                <li class="<?php
                                                if (($controller == 'ProcessFlow') && ($action == 'index')) {
                                                    echo "selected_li";
                                                }
                                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_MANAGE_PROCESS_FLOW', $setlanguage)), ['controller' => 'ProcessFlow', 'action' => 'index']) ?> </li>
                                                <?php /* if (in_array($user['user_role_id'], Configure::read('export_menu_access'))) : ?>
                                                    <li class="<?php
                                                        if (($controller == 'RecipeGroups') && ($action == 'recipeGroupExport')) {
                                                            echo "selected_li";
                                                        }
                                                        ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_RECIPE_GROUP_EXPORT', $setlanguage)), ['controller' => 'RecipeGroups', 'action' => 'recipeGroupExport']) ?> 
                                                    </li>
                                                
                                                <?php endif; */?>
                                            </ul>
                                        </li>
                                    <?php endif; ?>
                                    <!-- Process Parameter-->
                                    <?php if (in_array($user_main_role_id, Configure::read('process_params_manage_access')) || (isset($user_permissions) && isset($user_permissions) && !empty($user_permissions)   && $user_permissions['process_params_manage_access'] == "1")) : ?>
                                        <li class="<?php
                                        if (($this->request->params['controller'] == 'ProcessParameters')) {
                                            echo "active";
                                        }
                                        ?>">
                                            <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_PROCESS_PARAMETER', $setlanguage) ?><span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <?php if (in_array($user_main_role_id, Configure::read('process_params_manage_access')) || (isset($user_permissions) && isset($user_permissions) && !empty($user_permissions)   && $user_permissions['process_params_manage_access'] == "1")) : ?>
                                                    <li class="<?php
                                                    if (($controller == 'ProcessParameters') && ($action == 'add')) {
                                                        echo "selected_li";
                                                    }
                                                    ?>">
                                                            <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_PROCESS_PARAMETER_ADD', $setlanguage)), ['controller' => 'ProcessParameters', 'action' => 'add']) ?>
                                                    </li>
                                                <?php endif; ?>
                                                <li class="<?php
                                                $proc_param_url = '';
                                                if(!empty($search_history)){
                                                    if(isset($search_history['proc_param_listing']) && !empty($search_history['proc_param_listing'])){
                                                        $proc_param_url = $search_history['proc_param_listing'];
                                                    }
                                                }
                                                if (($controller == 'ProcessParameters') && ($action == 'index')) {
                                                    echo "selected_li";
                                                }
                                                ?>">
                                                        <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_PROCESS_PARAMETER_MANAGE', $setlanguage)), ['controller' => 'ProcessParameters', 'action' => 'index','?' => $proc_param_url]) ?> 
                                                </li>
                                                <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && isset($user_permissions) && !empty($user_permissions)   && $user_permissions['export_menu_access'] == "1")) : ?>
                                                    <li class="<?php
                                                    if (($controller == 'ProcessParameters') && ($action == 'processParameterExport')) {
                                                        echo "selected_li";
                                                    }
                                                    ?>">
                                                            <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_PROCESS_PARAMETER_EXPORT', $setlanguage)), ['controller' => 'ProcessParameters', 'action' => 'processParameterExport']) ?> 
                                                    </li>
                                                <?php endif;?>
                                            </ul>
                                        </li>
                                    <?php endif; ?>
                                    <!-- Process parameter value-->
                                    <?php if (in_array($user_main_role_id, Configure::read('process_values_manage_access')) || (isset($user_permissions) && isset($user_permissions) && !empty($user_permissions)   && $user_permissions['process_values_manage_access'] == "1")) : ?>
                                        <li class="<?php
                                        if (($this->request->params['controller'] == 'ProcessParameterValues')) {
                                            echo "active";
                                        }
                                        ?>">
                                            <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_PARAMETER_VALUES', $setlanguage) ?><span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <?php if (in_array($user_main_role_id, Configure::read('process_values_manage_access')) || (isset($user_permissions) && isset($user_permissions) && !empty($user_permissions)   && $user_permissions['process_values_manage_access'] == "1")) : ?>
                                                    <li class="<?php
                                                    if (($controller == 'ProcessParameterValues') && ($action == 'add')) {
                                                        echo "selected_li";
                                                    }
                                                    ?>">
                                                            <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_PARAMETER_VALUES_ADD', $setlanguage)), ['controller' => 'ProcessParameterValues', 'action' => 'add']) ?>
                                                    </li>
                                                <?php endif; ?>
                                                <li class="<?php
                                                $pro_par_val_url = '';
                                                if(!empty($search_history)){
                                                    if(isset($search_history['pro_par_val_listing']) && !empty($search_history['pro_par_val_listing'])){
                                                        $pro_par_val_url = $search_history['pro_par_val_listing'];
                                                    }
                                                }
                                                if (($controller == 'ProcessParameterValues') && ($action == 'index')) {
                                                    echo "selected_li";
                                                }
                                                ?>">
                                                        <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_PARAMETER_VALUES_MANAGE', $setlanguage)), ['controller' => 'ProcessParameterValues', 'action' => 'index','?' => $pro_par_val_url]) ?> 
                                                </li>
                                                <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['export_menu_access'] == "1")) : ?>
                                                    <li class="<?php
                                                    if (($controller == 'ProcessParameterValues') && ($action == 'processParameterValueExport')) {
                                                        echo "selected_li";
                                                    }
                                                    ?>">
                                                            <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_PROCESS_PARAMETER_VALUES_EXPORT', $setlanguage)), ['controller' => 'ProcessParameterValues', 'action' => 'processParameterValueExport']) ?> 
                                                    </li>
                                                <?php endif;?>
                                            </ul>
                                        </li>

                                    <?php endif; ?>                                    
                                    <!-- Recipes -->
                                    <?php if (in_array($user_main_role_id, Configure::read('recipes_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['recipes_access'] == "1")) : ?>
                                        <li class="<?php
                                        if (($this->request->params['controller'] == 'Recipes')) {
                                            echo "active";
                                        }
                                        ?>">
                                            <a href="#"><!--span class="nav-label"--><?= $this->Custom->langSettings('SIDEBAR_MENU_RECIPES', $setlanguage) ?> <!--/span--> <span class="fa arrow"></span> </a>
                                            <ul class="nav nav-third-level">

                                                <li class="<?php
                                                if (($controller == 'Recipes') && ($action == 'add')) {
                                                    echo "selected_li";
                                                }
                                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_RECIPES_ADD', $setlanguage)), ['controller' => 'Recipes', 'action' => 'add']) ?></li>
                                                <li class="<?php
                                                $recipes_url = '';
                                                if(!empty($search_history)){
                                                    if(isset($search_history['recipes_listing']) && !empty($search_history['recipes_listing'])){
                                                        $recipes_url = $search_history['recipes_listing'];
                                                    }
                                                }
                                                if (($controller == 'Recipes') && ($action == 'index')) {
                                                    echo "selected_li";
                                                }
                                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_RECIPES_MANAGE', $setlanguage)), ['controller' => 'Recipes', 'action' => 'index','?' => $recipes_url]) ?> </li>
                                                
                                                <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['export_menu_access'] == "1")) : ?>
                                                <li class="<?php
                                                if (($controller == 'Recipes') && ($action == 'recipesExport')) {
                                                    echo "selected_li";
                                                }
                                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_RECIPES_EXPORT', $setlanguage)), ['controller' => 'Recipes', 'action' => 'recipesExport']) ?></li>
                                                <?php endif; ?>
                                                
                                            </ul>
                                        </li>
                                    <?php endif; ?>
                                <?php /** Site Menu- chahat */ ?>
                                <?php  if (in_array($user_main_role_id, Configure::read('sites_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['sites_access'] == "1")) : ?>
                                        <li class="<?php
                                        if (($this->request->params['controller'] == 'Sites')) {
                                            echo "active";
                                        }
                                        ?>">
                                            <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_SITES', $setlanguage) ?> <span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                            <li  class="<?php
                                                if (($controller == 'Sites') && ($action == 'add')) {
                                                    echo "selected_li";
                                                }
                                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_SITES_ADD', $setlanguage)), ['controller' => 'Sites', 'action' => 'add']) ?></li>
                                           
                                       
                                        <li  class="<?php
                                        if (($controller == 'Sites') && ($action == 'index')) {
                                            echo "selected_li";
                                        }
                                        ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_SITES_MANAGE', $setlanguage)), ['controller' => 'Sites', 'action' => 'index']) ?> 
                                        </li>
                                        
                                    </ul>
                                </li><?php endif;  ?>
                                
                                <?php if (in_array($user_main_role_id, Configure::read('shipping_menu_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['shipping_menu_access'] == "1")) { ?>
                                    <li class="<?php
                                    if (($this->request->params['controller'] == 'ShippingCharges')) {
                                        echo "active";
                                    }
                                    ?>">
                                        <a href="#"><?= $this->Custom->langSettings('SHIPPING_CHARGE_FIELD', $setlanguage) ?> <span class="fa arrow"></span></a>
                                        <ul class="nav nav-third-level">
                                        <?php if (in_array($user_main_role_id, Configure::read('add_shipping_charge_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['shipping_menu_access'] == "1")) { ?>
                                            <li  class="<?php
                                            if (($controller == 'ShippingCharges') && ($action == 'add')) {
                                                echo "selected_li";
                                            }
                                            ?>">
                                                     <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_SHIPPING_ADD', $setlanguage)), ['controller' => 'ShippingCharges', 'action' => 'add']) ?>
                                            </li>
                                        <?php } ?>
                                            <li  class="<?php
                                            if (($controller == 'ShippingCharges') && ($action == 'index')) {
                                                echo "selected_li";
                                            }
                                            ?>">
                                                     <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_SHIPPING_MANAGE', $setlanguage)), ['controller' => 'ShippingCharges', 'action' => 'index']) ?> 
                                            </li>


                                        </ul>
                                    </li>

                                <?php } ?>
                                
                                <?php /*if (in_array($user['user_role_id'], Configure::read('shipping_menu_access'))) { ?>
                                    <li class="<?php
                                    if (($this->request->params['controller'] == 'ShippingCharges')) {
                                        echo "active selected_li";
                                    }
                                    ?>"> <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_SHIPPING_MANAGE', $setlanguage) . '</span>'), ['controller' => 'ShippingCharges', 'action' => 'index'], ['escape' => false]) ?></li>

                                <?php } */?>
                                
                                
                                
                                    
                                        
                                    
                                        

                                        
                                    <?php /*if (in_array($user['user_role_id'], Configure::read('recipes_group_access'))) : ?>
                                        <li class="<?php
                                        if (($this->request->params['controller'] == 'RecipeGroups')) {
                                            echo "active";
                                        }
                                        ?>">
                                            <a href="#"><!--span class="nav-label"--><?= $this->Custom->langSettings('SIDEBAR_MENU_RECIPE_GROUPS', $setlanguage) ?> <!--/span--> <span class="fa arrow"></span> </a>
                                            <ul class="nav nav-third-level">

                                                <li class="<?php
                                                if (($controller == 'RecipeGroups') && ($action == 'add')) {
                                                    echo "selected_li";
                                                }
                                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_RECIPE_GROUPS_ADD', $setlanguage)), ['controller' => 'RecipeGroups', 'action' => 'add']) ?></li>
                                                <li class="<?php
                                                if (($controller == 'RecipeGroups') && ($action == 'index')) {
                                                    echo "selected_li";
                                                }
                                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_RECIPES_GROUPS_MANAGE', $setlanguage)), ['controller' => 'RecipeGroups', 'action' => 'index']) ?> </li>
                                                <?php if (in_array($user['user_role_id'], Configure::read('export_menu_access'))) : ?>
                                                    <li class="<?php
                                                        if (($controller == 'RecipeGroups') && ($action == 'recipeGroupExport')) {
                                                            echo "selected_li";
                                                        }
                                                        ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_RECIPE_GROUP_EXPORT', $setlanguage)), ['controller' => 'RecipeGroups', 'action' => 'recipeGroupExport']) ?> 
                                                    </li>
                                                
                                                <?php endif;?>
                                            </ul>
                                        </li>
                                    <?php endif; */ ?>
                                    
                                    
                                  
                                        
                                    <?php if (in_array($user_main_role_id, Configure::read('tool_area_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['tool_area_access'] == "1")) : ?>
                                        <li class="<?php
                                        if (($this->request->params['controller'] == 'ToolsArea')) {
                                            echo "active";
                                        }
                                        ?>">
                                            <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_TOOL_AREA', $setlanguage) ?><span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <li  class="<?php
                                                if (($controller == 'ToolsArea') && ($action == 'add')) {
                                                    echo "selected_li";
                                                }
                                                ?>">
                                                         <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_TOOL_AREA_ADD', $setlanguage)), ['controller' => 'ToolsArea', 'action' => 'add']) ?>
                                                </li>
                                               <li class="<?php
                                                $toolsarea_url = '';
                                                if(!empty($search_history)){
                                                    if(isset($search_history['toolsarea_listing']) && !empty($search_history['toolsarea_listing'])){
                                                        $toolsarea_url = $search_history['toolsarea_listing'];
                                                    }
                                                }
                                                if (($controller == 'ToolsArea') && ($action == 'index')) {
                                                    echo "selected_li";
                                                }
                                                ?>">
                                                <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_TOOL_AREA_MANAGE', $setlanguage)), ['controller' => 'ToolsArea', 'action' => 'index','?' => $toolsarea_url]) ?> 
                                                </li>
                                                
                                                <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['export_menu_access'] == "1")) : ?>
                                                <li  class="<?php
                                                    if (($controller == 'ToolsArea') && ($action == 'toolAreaExport')) {
                                                        echo "selected_li";
                                                    }
                                                    ?>">
                                                             <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_TOOLS_AREA_EXPORT', $setlanguage)), ['controller' => 'ToolsArea', 'action' => 'toolAreaExport']) ?> 
                                                    </li>
                                                <?php endif; ?>

                                            </ul>
                                        </li>  
                                    <?php endif; ?>
                                        
                                    <?php if (in_array($user_main_role_id, Configure::read('tools_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['tools_access'] == "1")) : ?>
                                        <li class="<?php
                                        if (($this->request->params['controller'] == 'Tools')) {
                                            echo "active";
                                        }
                                        ?>">
                                            <a href="#"><!--span class="nav-label"--><?= $this->Custom->langSettings('SIDEBAR_MENU_TOOLS', $setlanguage) ?><!--/span--> <span class="fa arrow"></span> </a>
                                            <ul class="nav nav-third-level">

                                                <li class="<?php
                                                if (($controller == 'Tools') && ($action == 'add')) {
                                                    echo "selected_li";
                                                }
                                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_TOOLS_ADD', $setlanguage)), ['controller' => 'Tools', 'action' => 'add']) ?></li>
                                                <li class="<?php
                                                $tool_url = '';
                                                if(!empty($search_history)){
                                                    if(isset($search_history['tool_listing']) && !empty($search_history['tool_listing'])){
                                                        $tool_url = $search_history['tool_listing'];
                                                    }
                                                }
                                                if (($controller == 'Tools') && ($action == 'index')) {
                                                    echo "selected_li";
                                                }
                                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_TOOLS_MANAGE', $setlanguage)), ['controller' => 'Tools', 'action' => 'index','?' => $tool_url]) ?></li>
                                                <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['export_menu_access'] == "1")) : ?>
                                                <li class="<?php
                                                if (($controller == 'Tools') && ($action == 'toolExport')) {
                                                    echo "selected_li";
                                                }
                                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_TOOl_EXPORT', $setlanguage)), ['controller' => 'Tools', 'action' => 'toolExport']) ?></li>
                                                <?php endif; ?>
                                            </ul>
                                        </li>
                                    <?php endif; ?>
                                        
                                    <?php if (in_array($user_main_role_id, Configure::read('wafer_type_view_access')) || (isset($user_permissions) && !empty($user_permissions)  && ($user_permissions['wafer_type_view_access'] == "1" || $user_permissions['wafer_type_access'] == "1"))) : ?>
                                        <li class="<?php
                                        if (($this->request->params['controller'] == 'WaferTypes')) {
                                            echo "active";
                                        }
                                        ?>">
                                            <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_WAFER_TYPE', $setlanguage) ?> <span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                            <?php if (in_array($user_main_role_id, Configure::read('wafer_type_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['wafer_type_access'] == "1")) : ?>
                                                <li  class="<?php
                                                if (($controller == 'WaferTypes') && ($action == 'add')) {
                                                    echo "selected_li";
                                                }
                                                ?>">
                                                         <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_WAFER_TYPE_ADD', $setlanguage)), ['controller' => 'WaferTypes', 'action' => 'add']) ?>
                                                </li>
                                                <?php endif; ?>
                                                <li  class="<?php
                                                if (($controller == 'WaferTypes') && ($action == 'index')) {
                                                    echo "selected_li";
                                                }
                                                ?>">
                                                         <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_WAFER_TYPE_MANAGE', $setlanguage)), ['controller' => 'WaferTypes', 'action' => 'index']) ?> 
                                                </li>
                                                <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['export_menu_access'] == "1")) : ?>
                                                <li  class="<?php
                                                    if (($controller == 'WaferTypes') && ($action == 'waferTypeExport')) {
                                                        echo "selected_li";
                                                    }
                                                    ?>">
                                                    <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_WAFER_TYPE_EXPORT', $setlanguage)), ['controller' => 'WaferTypes', 'action' => 'waferTypeExport']) ?> 
                                                </li>
                                                <?php endif; ?>

                                            </ul>
                                        </li>

                                    <?php endif; ?>
                                    
                            <!--li>
                                <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_TIME_ESTIMATION_SETTINGS', $setlanguage) ?></a></li-->


                        </ul>
                        </li>
                    <?php } ?>
                        <li class="<?php
                        if (($this->request->params['controller'] == 'Dashboard') && ($this->request->params['action'] == 'index')) {
                            echo "active selected_li";
                        }
                        ?>">
                                <?= $this->Html->link(__('<i class="fa fa-th-large"></i> <span class="nav-label">' . $this->Custom->langSettings('SIDEBAR_MENU_DASHBOARD', $setlanguage) . '</span>'), ['controller' => 'Dashboard', 'action' => 'index'], ['escape' => false]) ?>    
                        </li>
                        <?php // if (in_array($user['user_role_id'], Configure::read('add_news_announcement_access')) || in_array($user['user_role_id'], Configure::read('view_news_announcement_access')) ) : ?>
                         
                        <?php // endif;  ?>
                        <?php /* if ($user['user_role_id'] == 5) { ?> 
                            <li class="<?php
                            if (($this->request->params['controller'] == 'NewsAnnouncements')) {
                                echo "active";
                            }
                            ?>">
                                <a href="#"><i class="fa fa-files-o"></i> <span class="nav-label"><?= $this->Custom->langSettings('NEWS_ANNOUNCEMENT', $setlanguage) ?> </span> <span class="fa arrow"></span> </a>
                                <ul class="nav nav-second-level collapse">
                                    <li class="<?php
                                    if (($controller == 'NewsAnnouncements') && ($action == 'add')) {
                                        echo "selected_li";
                                    }
                                    ?>"><?= $this->Html->link(__($this->Custom->langSettings('NEWS_ANNOUNCEMENT_ADD', $setlanguage)), ['controller' => 'NewsAnnouncements', 'action' => 'add']) ?></li>
                                    <li class="<?php
                                    if (($controller == 'NewsAnnouncements') && ($action == 'index')) {
                                        echo "selected_li";
                                    }
                                    ?>"><?= $this->Html->link(__($this->Custom->langSettings('NEWS_ANNOUNCEMENT', $setlanguage)), ['controller' => 'NewsAnnouncements', 'action' => 'index']) ?></li>

                                </ul>
                            </li>
                            <!--li>
                                <a href="#"><i class="fa fa-random"></i> <span class="nav-label"><?= $this->Custom->langSettings('SIDEBAR_MENU_MTA', $setlanguage) ?></a>

                            </li-->
                        <?php } else { ?>
                            <li class="<?php
                            if (($this->request->params['controller'] == 'NewsAnnouncements')) {
                                echo "active selected_li";
                            }
                            ?>"> <?= $this->Html->link(__('<i class="fa fa-files-o"></i><span class="nav-label">' . $this->Custom->langSettings('NEWS_ANNOUNCEMENT', $setlanguage) . '</span>'), ['controller' => 'NewsAnnouncements', 'action' => 'index'], ['escape' => false]) ?></li>

                        <?php } */?>
                       
                         <?php if (in_array($user_main_role_id, Configure::read('average_access'))) : ?>
                        <!--li class="<?php
                        if (($this->request->params['controller'] == 'WaitingTime') && ($this->request->params['action'] == 'index')) {
                            echo "active selected_li";
                        }
                        ?>">
                                <?= $this->Html->link(__('<i class="fa fa-clock-o"></i> <span class="nav-label">' . $this->Custom->langSettings('AVERAGE_WAITING_TIME_FIELD', $setlanguage) . '</span>'), ['controller' => 'WaitingTime', 'action' => 'index'], ['escape' => false]) ?>

                        </li-->
                         <?php endif;  ?>




                        <?php if (in_array($user_main_role_id, Configure::read('user_manage_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['user_manage_access'] == "1")) : ?>
                            <li class="<?php
                            if (($this->request->params['controller'] == 'Users') && $this->request->params['action']!="smtpSetting" && $this->request->params['action']!="testServerEmails") {
                                echo "active";
                            }
                            ?>">
                                <a href="#"><i class="fa fa-user-o"></i> <span class="nav-label"><?= $this->Custom->langSettings('SIDEBAR_MENU_USER', $setlanguage) ?></span> <span class="fa arrow"></span> </a>
                                <ul class="nav nav-second-level collapse">
                                    <li class="<?php
                                    if (($controller == 'Users') && ($action == 'add')) {
                                        echo "selected_li";
                                    }
                                    ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_USER_ADD', $setlanguage)), ['controller' => 'Users', 'action' => 'add']) ?></li>
                                    <li class="<?php
                                    $user_url = '';
                                    if(!empty($search_history)){
                                        if(isset($search_history['user_listing']) && !empty($search_history['user_listing'])){
                                            $user_url = $search_history['user_listing'];
                                        }
                                    }
                                    
                                    if (($controller == 'Users') && ($action == 'index')) {
                                        echo "selected_li";
                                    }
                                    ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_USER_MANAGE', $setlanguage)), ['controller' => 'Users', 'action' => 'index','?' => $user_url]) ?></li>
                                    <?php if (in_array($user_main_role_id, Configure::read('export_menu_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['export_menu_access'] == "1")) : ?>
                                    <li class="<?php
                                    if (($controller == 'Users') && ($action == 'userExport')) {
                                        echo "selected_li";
                                    }
                                    ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_USERS_EXPORT', $setlanguage)), ['controller' => 'Users', 'action' => 'userExport']) ?></li>
                                     <?php endif; ?>
                                </ul>
                            </li>
                        <?php endif; ?>
                        <?php if(in_array($user_main_role_id, Configure::read('user_permission_change_access'))):?>
                        <?php if(in_array($user_main_role_id, Configure::read('manage_permission_access')) || (isset($user_permissions) && !empty($user_permissions)  && $user_permissions['manage_permission_access'] == "1")):?>
                            <li class="<?php
                        if (($this->request->params['controller'] == 'Permission') && ($this->request->params['action'] == 'user-permission')) {
                            echo "active selected_li";
                        }
                        ?>">
                            <?= $this->Html->link(__('<i class="fa fa-unlock"></i> <span class="nav-label">' . $this->Custom->langSettings('MANAGE_USER_PERMISSION', $setlanguage) . '</span>'), ['controller' => 'Permission', 'action' => 'user-permission'], ['escape' => false]) ?>
                        </li>
                        <?php endif;?>
                        <?php endif;?>
                   
                    
                    </ul>

                </div>
            </nav>

            <div id="page-wrapper" class="gray-bg">
                <div class="row border-bottom">
                    <nav class="navbar navbar-static-top blue-bg" role="navigation" style="margin-bottom: 0; <?php echo defined('TEST_SERVER')? ' background-color:#777 !important;':''; ?>">
                        <div class="navbar-header">
                            <a class="navbar-minimalize minimalize-styl-2 btn btn-primary " href="#"><i class="fa fa-bars"></i> </a>
                        </div>
                        
                        <ul class="nav navbar-top-links navbar-right">
                            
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
                                        $notifications = $this->Custom->notificationsCount();
                                        $notifications_count = $this->Custom->notificationsTotalCount();
                                        if ($msgcount > 0 && $msgcount != 0) {
                                            echo $msgcount;
                                        }
                                        ?></span>
                                </a>

                                <ul class="dropdown-menu dropdown-messages ajax_messages">
                                    
                                    <?php 
                                    if(count($msgcounts) > 0 && !empty($msgcounts)){
                                    if (count($msgcounts[0]) > 0) { ?>
                                    
                                        <?php
                                        if (!empty($msgcounts[0])) {
                                            foreach ($msgcounts[0] as $msgcou) {
                                                if($msgcou['group_id'] && $msgcou['group_id'] != 0){
                                                    $request_id = $msgcou['request_id'].' @ Group';
                                                }else{
                                                    $request_id = $msgcou['request_id'];
                                                }
                                                if(in_array($msgcou['id'],$msgcounts[1]) ){
                                                    ?>
                                                    <li>
                                                    <div class="dropdown-messages-box">
                                                        <!--a href="profile.html" class="pull-left">
                                                            <img alt="image" class="img-circle" src="img/a7.jpg">
                                                        </a-->
                                                        <div class="media-body">
                                                            <small class="pull-right " data-order="<?php echo $msgcou['id']; ?>" data-notify="<?php echo $msgcou['id']; ?>" data-user="<?php echo $user['id']; ?>"><?= $this->Html->link("View Message", ['controller' => 'messages', 'action' => 'index'],['class' => 'view_mesg']) ?></small>
                                                            <strong>You have new message from-<?php echo $request_id; ?></strong><strong> By <?php echo $msgcou['sender_name']; ?></strong>. <br>
                                                            <small class="text-muted"><?php echo $msgcou['created']; ?></small>
                                                            <input type="hidden" name="order_id" value ="<?= $msgcou['order_id'] ?>">
                                                            <input type="hidden" name="group_id" value ="<?= $msgcou['group_id'] ?>">
                                                            <input type="hidden" name="request_id" value ="<?= $request_id ?>">
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="divider"></li>
                                                    <?php
                                                }else{
                                                    ?>
                                                <li class="background">
                                                    <div class="dropdown-messages-box">
                                                        <!--a href="profile.html" class="pull-left">
                                                            <img alt="image" class="img-circle" src="img/a7.jpg">
                                                        </a-->
                                                        <div class="media-body">
                                                            <small class="pull-right " data-order="<?php echo $msgcou['id']; ?>" data-notify="<?php echo $msgcou['id']; ?>" data-user="<?php echo $user['id']; ?>"><?= $this->Html->link("View Message", ['controller' => 'messages', 'action' => 'index'],['class' => 'view_mesg']) ?></small>
                                                            <strong>You have new message from-<?php echo $request_id; ?></strong><strong> By <?php echo $msgcou['sender_name']; ?></strong>. <br>
                                                            <small class="text-muted"><?php echo $msgcou['created']; ?></small>
                                                            <input type="hidden" name="order_id" value ="<?= $msgcou['order_id'] ?>">
                                                            <input type="hidden" name="group_id" value ="<?= $msgcou['group_id'] ?>">
                                                            <input type="hidden" name="request_id" value ="<?= $request_id ?>">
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
                                    <?php }} ?>
                                </ul> <!-- messages drop down html end here -->
                            </li>
                            <li class="dropdown">
                                <a class="dropdown-toggle count-info" data-toggle="dropdown" href="<?php echo $siteurl; ?>admin/messages">
                                    <i class="fa fa-bell"></i>  <span class="label label-warning noti_count"><?php
                                        $notifications = $this->Custom->notificationsCount();
                                        $notifications_count = $this->Custom->notificationsTotalCount();

                                        if (count($notifications_count) > 0) {
                                            echo count($notifications_count);
                                        }
                                        ?></span>
                                </a>

                                <ul class="dropdown-menu dropdown-messages notification_ajax_messages">
<?php if (count($notifications) > 0) { ?>
    <?php
    if (!empty($notifications)) {
        foreach ($notifications as $notification) {
            //pr($notification);
            $msg = "";
            if ($notification['action'] == 'order_update') {
                $msg = " Modified By ";
            } else if ($notification['action'] == 'status_update') {
                if(!empty($notification['comments'])){ $msg = " ".$this->Custom->modify($notification['comments'])." By "; } else { $msg = " Status Update By "; }
            } else if ($notification['action'] == 'required_document') {
                $msg = " Required Document Add By ";
            } else if ($notification['action'] == 'document_update') {
                $msg = " Document Updated By ";
            }else if ($notification['action'] == 'new_order') {
                $msg = " New Order Created By ";
            }else if($notification['action'] == 'new_account'){
                $msg = " New Account By ";
            }else if($notification['action'] == 'tool_update'){
                if($notification['comments'] == 'Add'){
                    $msg = " Added By ";
                }else{
                    $msg = " Updated By ";
                }
                
            }else if($notification['action'] == 'recipe_update'){
                $msg = " Updated By ";
            }else {
                    $msg = " ".$this->Custom->modify($notification['action'])." By ";
             }
            ?>
                                                <li>
                                                    <div class="dropdown-messages-box">
                                                        <!--a href="profile.html" class="pull-left">
                                                            <img alt="image" class="img-circle" src="img/a7.jpg">
                                                        </a-->
                                                        <div class="media-body">
                                                            <?php if($notification['action'] == 'recipe_update'){?>
                                                                <small class="pull-right recipe_notification" data-order="<?php echo $notification['recipe_id']; ?>" data-notify="<?php echo $notification['id']; ?>" data-user="<?php echo $user['id']; ?>">
                                                                <?= $this->Html->link("View Recipe", ['controller' => 'recipes', 'action' => 'edit', $notification['recipe_id']]) ?>
                                                            <?php }else if($notification['action'] == 'tool_update'){?>
                                                                <small class="pull-right tool_notification" data-order="<?php echo $notification['tool_id']; ?>" data-notify="<?php echo $notification['id']; ?>" data-user="<?php echo $user['id']; ?>">
                                                                <?= $this->Html->link("View Tool", ['controller' => 'tools', 'action' => 'edit', $notification['tool_id']]) ?>
                                                            <?php }else if($notification['action'] == 'new_account'){?>
                                                                <small class="pull-right account_notification" data-order="<?php echo $notification['user']['id']; ?>" data-notify="<?php echo $notification['id']; ?>" data-user="<?php echo $user['id']; ?>">
                                                                <?= $this->Html->link("View Users", ['controller' => 'users', 'action' => 'index']) ?>
                                                            <?php }else{ ?>
                                                                <small class="pull-right order_notification" data-order="<?php echo $notification['order_id']; ?>" data-notify="<?php echo $notification['id']; ?>" data-user="<?php echo $user['id']; ?>">
                                                                <?= $this->Html->link("View Order", ['controller' => 'orders', 'action' => 'view', $notification['order_id']]) ?>
                                                            <?php } ?>
                                                            </small>
                                                            
                                                            
                                                            <?php if($notification['action'] == 'recipe_update'){ ?>
                                                                <strong>#Recipe- <?php echo $notification['recipe']['recipeid']; ?></strong><?php echo $msg; ?><strong><?php echo $notification['user']['first_name']; ?></strong>. <br>
                                                            <?php }else if($notification['action'] == 'tool_update'){ ?>
                                                                <strong>#Tool- <?php echo $notification['tool']['tool_name']; ?></strong><?php echo $msg; ?><strong><?php echo $notification['user']['first_name']; ?></strong>. <br>
                                                            <?php }else if($notification['action'] == 'new_account'){ ?>
                                                                <strong>#Email-<?php echo $notification['user']['email']; ?></strong><?php echo $msg; ?><strong><?php echo $notification['user']['first_name']; ?></strong>. <br>
                                                            <?php }else{ ?>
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
                                    <?php } ?>
                                </ul>

                            </li>
                            <?php if(isset($userRolesAssign) && !empty($userRolesAssign) && sizeof($userRolesAssign) > 1):?>
                            <li>
                             <a class="language-font" data-toggle="dropdown" href="#">Role's <span class="caret"></span></a>

                            <ul class="dropdown-menu roles_multiple">
                                <?php foreach($userRolesAssign as $roles):?>
                                <li><a href="#" data-attr="<?=$roles['id']?>" class="change_role <?=($selectedRole == $roles['id']) ? 'selected' : ''?>"><?=$roles['role']?></a></li>
                                <?php endforeach;?>
                            </ul>
                        
                            </li>
                            <?php endif; ?>
                            <li>
                             <a class="language-font" data-toggle="dropdown" href="#">Language <span class="caret"></span></a>

                            <ul class="dropdown-menu language">
                                <li><a href="#" data-attr="lang_eng" class="change_language"><img src=<?= $siteurl . "img/Us-Flag-Icon.png" ?> />English</a>

                                </li>
                                <li><a href="#" data-attr="lang_jap" class="change_language"><img src=<?= $siteurl . "img/Japan-Flag-icon.png" ?> />Japnese</a>

                                </li>

                            </ul>
                        
                            </li>

                            <li>

                                <?= $this->Html->link(__('<i class="fa fa-sign-out"></i>' . $this->Custom->langSettings('HEADER_LOGOUT', $setlanguage)), ['controller' => 'Users', 'action' => 'logout'], ['escape' => false]) ?>

                            </li>
                        </ul>

                        <!--<ul class="languagepicker roundborders pull-right">
                          <a href="#nl"><li><img src="/worldwafer/img/Us-Flag-Icon.png"/>English</li></a>
                      <a href="#en"><li>Japnese</li></a>
                  </ul>-->


                        <div id="Menu"></div>

                    </nav>
                </div>
                <div class="wrapper wrapper-content">
                    <?= $this->Flash->render() ?>
                    <?= $this->fetch('content') ?>
                </div>
                <div class="footer">
                    <div class="pull-right">

                    </div>
                    <div>
                        <strong>© 2014-2018. </strong> Copyright Global Wafer Service. All Rights Reserved.
                    </div>
                </div>
            </div>
            <input type="hidden" value="<?php echo $id; ?>" class="current_user" data-name="<?= $user['first_name'].' '.$user['last_name']?>">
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
        <div id="loading" style="display:none">
            <?= $this->Html->image('loading.gif', array('alt' => 'Loading...', 'id' => 'loading-image')); ?>
        </div>
        <div class="api-loading" style="display:none">
            <?= $this->Html->image('loading.gif', array('alt' => 'Loading...', 'id' => 'api-loading-image')); ?>
        </div>
<?= $this->Html->css('chatbox.css') ?>
        <!-- Mainly scripts -->
        <?= $this->Html->script('socket.io.js') ?>

        <?= $this->Html->script('bootstrap.min.js') ?>
        <?= $this->Html->script('plugins/metisMenu/jquery.metisMenu.js') ?>
        <?= $this->Html->script('plugins/slimscroll/jquery.slimscroll.min.js') ?>


        <!-- FooTable -->
        <?= $this->Html->script('plugins/footable/footable.all.min.js') ?>
        <!-- Chosen -->
        <?= $this->Html->script('plugins/chosen/chosen.jquery.js') ?>
        <?= $this->Html->script('chat.js') ?>

        <!-- Flot -->
        <?= $this->Html->script('plugins/flot/jquery.flot.js') ?>
        <?= $this->Html->script('plugins/flot/jquery.flot.tooltip.min.js') ?>
        <?= $this->Html->script('plugins/flot/jquery.flot.spline.js') ?>
        <?= $this->Html->script('plugins/flot/jquery.flot.resize.js') ?>
        <?= $this->Html->script('plugins/flot/jquery.flot.pie.js') ?>
        <?= $this->Html->script('plugins/flot/jquery.flot.symbol.js') ?>
        <?= $this->Html->script('plugins/metisMenu/jquery.metisMenu.js') ?>
        <?= $this->Html->script('plugins/flot/jquery.flot.time.js') ?>

        <!-- Peity -->
        <?= $this->Html->script('plugins/peity/jquery.peity.min.js') ?>
        <?= $this->Html->script('demo/peity-demo.js') ?>

        <!-- Custom and plugin javascript -->
        <?= $this->Html->script('inspinia.js') ?>
        <?= $this->Html->script('plugins/pace/pace.min.js') ?>

        <!-- jQuery UI -->
        <?= $this->Html->script('plugins/jquery-ui/jquery-ui.min.js') ?>

        <!-- Jvectormap -->
        <?= $this->Html->script('plugins/jvectormap/jquery-jvectormap-2.0.2.min.js') ?>
        <?= $this->Html->script('plugins/jvectormap/jquery-jvectormap-world-mill-en.js') ?>

        <!-- EayPIE -->
        <?= $this->Html->script('plugins/easypiechart/jquery.easypiechart.js') ?>

        <!-- Sparkline -->
        <?= $this->Html->script('plugins/sparkline/jquery.sparkline.min.js') ?>
        <!-- Sparkline demo data  -->
        <?= $this->Html->script('demo/sparkline-demo.js') ?>
        <?= $this->Html->script('plugins/select2/select2.full.min.js') ?>

        <?= $this->Html->script('plugins/bootstrap-tagsinput/bootstrap-tagsinput.js') ?>
        <!--For sortable or drag-drop function-->
        <?= $this->Html->script('jquery-ui.js') ?>
        <?= $this->Html->script('order.js') ?>
        <?= $this->Html->script('sweetalert.js') ?>
        <!-- Data picker -->
        <?= $this->Html->script('plugins/datapicker/bootstrap-datepicker.js') ?>
        <?= $this->Html->script('plugins/summernote/summernote.min.js') ?>
        <script>
            var total_popups = 0;
            
            //arrays of popups ids
            var popups = [];
            $(document).on('click','.view_mesg',function(e){
                e.preventDefault();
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
//                            console.log(total_popups);
//                            for(iii; iii < total_popups.length; iii++)
//                            {
//                                alert(total_popups.length);
//                                if(total_popups[iii] != undefined)
//                                {
//                                    var element =document.getElementById('mesganimate_'+total_popups[iii]);
//                                    console.log(element);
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
            window.base_url_admin = '<?= $this->Url->build('/', true); ?>admin/';
            $(document).ready(function () {

                $(".tabs").tabs();
                $('.subtabs').tabs();
                $(".select2").select2({
                    placeholder: "Please select",
                    allowClear: true
                });
                
                showHideLogo();     

            });
            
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
                //console.log(popups);
                //return false;
                for(var iii = 0; iii < popups.length; iii++)
                {
                    //console.log('mesganimate_'+popups[iii]);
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
                //console.log(popups);
                //return false;
                for(var iii = 0; iii < popups.length; iii++)
                {
                    //console.log('mesganimate_'+popups[iii]);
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
                //console.log(popups);
                //return false;
                for(var iii = 0; iii < popups.length; iii++)
                {
                    //console.log('mesganimate_'+popups[iii]);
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
                            //console.log('mesganimate_'+popups[iii]);
                            var element = document.getElementById('mesganimate_'+popups[iii]);
                            //console.log(element);
                            element.style.right = right + "px";
                            right = right + 290;
                            element.style.display = "block";
    //                        console.log($(document).find('.newcolorul #'+popups[iii]+'').length);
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
                            console.log(popups[jjj]);
                            html += '<li><a href="#" class="re-open" id='+popups[jjj]+'>'+title+'</a><i class="fa fa-times pull-right closemini" id='+popups[jjj]+' aria-hidden="true"></i></li>';

                        }
                    }
                    //console.log(html);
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
            window.base_url = '<?= $this->Url->build('/', true); ?>';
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
            var nonTrackableAjaxURL = ["admin/dashboard/getlatestmessage","admin/orders/messagelisting","admin/orders/groupmembers","admin/orders/add","admin/recipes/add","admin/messages","admin/orders/view","admin/orders/notificationsTotalCount","admin/orders/notificationsCount","admin/users/getUserInfo","admin/orders/ajaxGetUserBussinessUnit"];
            var caseMatched = 0;
            $(document).ajaxSend(function( event, jqxhr, settings ){
                caseMatched = 0
                console.log(settings.url);
                $.each(nonTrackableAjaxURL, function (key, value) {
                    if (settings.url.toLowerCase().indexOf(value.toLowerCase()) >= 0)
                    {
                        caseMatched = 1;
                    }
                });
                if (caseMatched == 0)
                {
//                    console.log(event.target.URL);
                    $("#loading").show();
                }
            }).ajaxComplete(function () {
                $("#loading").hide();
            }).ajaxError(function () {
                $("#loading").hide();
            });
            $(document).ready(function () {
                $('input').attr('autocomplete', 'false');
            });
        </script>

    </body>
</html>