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

$cakeDescription = 'CakePHP: the rapid development php framework';
//$session = $this->request->session();
//echo $session->read('User.id');
//pr($session);
$msgcount = $this->Custom->messageCount();
$siteurl = $this->Custom->siteurl();
$controller = ($this->request->params['controller']) ? $this->request->params['controller'] : "";
$action = ($this->request->params['action']) ? $this->request->params['action'] : "";
$menuClass = '';
if (($controller == 'Orders') && ($action == 'add' || $action == 'edit'  || $action == 'reorder')) {
    $menuClass = "mini-navbar";
}
//echo '<pre>';print_r($result);
?>
<!DOCTYPE html>
<html>
    <head>
        <?= $this->Html->charset() ?>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>
            <?= "Wafer World" ?>
        </title>
        <?= $this->Html->meta('icon') ?>
        <?= $this->Html->css('bootstrap.min.css') ?>
        <?= $this->Html->css('animate.css') ?>
        <?= $this->Html->css('style.css') ?>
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
        <?= $this->Html->css('plugins/summernote/summernote.css') ?>
        <?= $this->Html->css('plugins/summernote/summernote-bs3.css') ?>

        <!--jQuery Tab CSS-->
        <?= $this->Html->css('jquery-ui.css') ?>
        <?= $this->Html->script('jquery-3.1.1.min.js') ?>
    </head>
    <body class="<?= $menuClass; ?>">
        <?php $user = $this->request->session()->read('Auth.User'); ?>
        <div id="wrapper">
            <nav class="navbar-default navbar-static-side" role="navigation">
                <div class="sidebar-collapse">

                    <a class="navbar-brand admin-logo" href="#">
                    
                    <!--img class="pull-left" src="http://securedstaging.com/worldwafer/img/admin-logo.svg" width="46"/--> 
                   
                    
                    <?= $this->Html->image('admin-logo.svg', array('class' => 'pull-left','width' => 46)) ?>
                    
                   <?= $this->Html->image('admin-logo-text.png', array('class' => 'pull-left text-logo','width' => 70)) ?>
                   <!--img class="pull-left text-logo " src="http://securedstaging.com/worldwafer/img/admin-logo-text.png" width="70"/--> 
                
                    <div style="clear:both;"></div>
                     </a>
                     
                     


                    <ul class="nav metismenu" id="side-menu">

                        <li class="nav-header">
                            <div class="dropdown profile-element"> <span>
                                    <?= $this->Html->image('profile_small.jpg', array('class' => 'img-circle')) ?>
                                </span>
                                <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                                    <span class="clear"> <span class="block m-t-xs"> <strong class="font-bold"><?= $user['first_name'] . " " . $user['last_name'] ?></strong>
                                        </span> <span class="text-muted text-xs block"> <b class="caret"></b></span> </span> </a>
                                <ul class="dropdown-menu animated fadeInRight m-t-xs">
                                    <li><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_CHANGE_PASSWORD', $setlanguage)), ['controller' => 'Users', 'action' => 'changePassword']) ?></li>    
                                    <li><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_EDIT_PROFILE', $setlanguage)), ['controller' => 'Users', 'action' => 'editProfile']) ?></li>    
                                    <li>  <?= $this->Html->link(__($this->Custom->langSettings('HEADER_LOGOUT', $setlanguage)), ['controller' => 'Users', 'action' => 'logout'], ['escape' => false]) ?></li>
                                </ul>
                            </div>

                        </li>
                        <li class="<?php
                        if (($this->request->params['controller'] == 'Dashboard') && ($this->request->params['action'] == 'index')) {
                            echo "active selected_li";
                        }
                        ?>">
                                <?= $this->Html->link(__('<i class="fa fa-th-large"></i> <span class="nav-label">' . $this->Custom->langSettings('SIDEBAR_MENU_DASHBOARD', $setlanguage) . '</span>'), ['controller' => 'Dashboard', 'action' => 'index'], ['escape' => false]) ?>    
                        </li>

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
                                <li class="<?php
                                if (($controller == 'Orders') && ($action == 'index')) {
                                    echo "selected_li";
                                }
                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_MANAGE_ORDER', $setlanguage)), ['controller' => 'Orders', 'action' => 'index']) ?> </li>
                            </ul>
                        </li>

                        <li class="<?php
                        if (($this->request->params['controller'] == 'Messages') && ($this->request->params['action'] == 'index')) {
                            echo "active selected_li";
                        }
                        ?>">
                                <?= $this->Html->link(__('<i class="fa fa-envelope-o"></i> <span class="nav-label">' . $this->Custom->langSettings('SIDEBAR_MENU_MESSAGES', $setlanguage) . '</span>'), ['controller' => 'Messages', 'action' => 'index'], ['escape' => false]) ?>

                        </li>
                        <?php if (in_array($user['user_role_id'], Configure::read('document_access'))) { ?> 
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


                        <?php if (in_array($user['user_role_id'], Configure::read('user_manage_access'))) : ?>
                            <li class="<?php
                            if (($this->request->params['controller'] == 'Users')) {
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
                                    if (($controller == 'Users') && ($action == 'index')) {
                                        echo "selected_li";
                                    }
                                    ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_USER_MANAGE', $setlanguage)), ['controller' => 'Users', 'action' => 'index']) ?></li>

                                </ul>
                            </li>
                        <?php endif; ?>
                        <?php
                        if (in_array($user['user_role_id'], Configure::read('organization_settings_access'))) {
                            if (($this->request->params['controller'] == 'Recipes') || ($this->request->params['controller'] == 'Tools') || ($this->request->params['controller'] == 'ProcessType') || ($this->request->params['controller'] == 'ProcessParameters') || ($this->request->params['controller'] == 'ProcessParameterValues') || ($this->request->params['controller'] == 'ToolsArea') || ($this->request->params['controller'] == 'WaferTypes') || ($this->request->params['controller'] == 'MeasurementType') || ($this->request->params['controller'] == 'MeasurementTypeValues') || ($this->request->params['controller'] == 'Departments')) {
                                $class = "active";
                            } else {
                                $class = "";
                            }
                            ?>


                            <li class="<?= $class ?>">
                                <a href="#"><i class="fa fa-cog"></i> <span class="nav-label"><?= $this->Custom->langSettings('COMMON_ORGANIZATION_SETTINGS', $setlanguage) ?> </span><span class="fa arrow"></span></a>
                                <ul class="nav nav-second-level collapse">
                                    <?php if (in_array($user['user_role_id'], Configure::read('tools_access'))) : ?>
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
                                                if (($controller == 'Tools') && ($action == 'index')) {
                                                    echo "selected_li";
                                                }
                                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_TOOLS_MANAGE', $setlanguage)), ['controller' => 'Tools', 'action' => 'index']) ?></li>

                                            </ul>
                                        </li>
                                    <?php endif; ?>
                                    <?php if (in_array($user['user_role_id'], Configure::read('recipes_access'))) : ?>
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
                                                if (($controller == 'Recipes') && ($action == 'index')) {
                                                    echo "selected_li";
                                                }
                                                ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_RECIPES_MANAGE', $setlanguage)), ['controller' => 'Recipes', 'action' => 'index']) ?> </li>

                                            </ul>
                                        </li>
                                    <?php endif; ?>

                                    <?php if (in_array($user['user_role_id'], Configure::read('process_type_manage_access'))) : ?>
                                        <li class="<?php
                                        if (($this->request->params['controller'] == 'ProcessType')) {
                                            echo "active";
                                        }
                                        ?>">
                                            <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_PROCESS_TYPE', $setlanguage) ?><span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <?php if (in_array($user['user_role_id'], Configure::read('process_type_manage_access'))) : ?>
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


                                            </ul>
                                        </li>

                                    <?php endif; ?>
                                    <?php if (in_array($user['user_role_id'], Configure::read('process_params_manage_access'))) : ?>
                                        <li class="<?php
                                        if (($this->request->params['controller'] == 'ProcessParameters')) {
                                            echo "active";
                                        }
                                        ?>">
                                            <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_PROCESS_PARAMETER', $setlanguage) ?><span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <?php if (in_array($user['user_role_id'], Configure::read('process_params_manage_access'))) : ?>
                                                    <li class="<?php
                                                    if (($controller == 'ProcessParameters') && ($action == 'add')) {
                                                        echo "selected_li";
                                                    }
                                                    ?>">
                                                            <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_PROCESS_PARAMETER_ADD', $setlanguage)), ['controller' => 'ProcessParameters', 'action' => 'add']) ?>
                                                    </li>
                                                <?php endif; ?>
                                                <li class="<?php
                                                if (($controller == 'ProcessParameters') && ($action == 'index')) {
                                                    echo "selected_li";
                                                }
                                                ?>">
                                                        <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_PROCESS_PARAMETER_MANAGE', $setlanguage)), ['controller' => 'ProcessParameters', 'action' => 'index']) ?> 
                                                </li>


                                            </ul>
                                        </li>
                                    <?php endif; ?>
                                    <?php if (in_array($user['user_role_id'], Configure::read('process_values_manage_access'))) : ?>
                                        <li class="<?php
                                        if (($this->request->params['controller'] == 'ProcessParameterValues')) {
                                            echo "active";
                                        }
                                        ?>">
                                            <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_PARAMETER_VALUES', $setlanguage) ?><span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <?php if (in_array($user['user_role_id'], Configure::read('process_values_manage_access'))) : ?>
                                                    <li class="<?php
                                                    if (($controller == 'ProcessParameterValues') && ($action == 'add')) {
                                                        echo "selected_li";
                                                    }
                                                    ?>">
                                                            <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_PARAMETER_VALUES_ADD', $setlanguage)), ['controller' => 'ProcessParameterValues', 'action' => 'add']) ?>
                                                    </li>
                                                <?php endif; ?>
                                                <li class="<?php
                                                if (($controller == 'ProcessParameterValues') && ($action == 'index')) {
                                                    echo "selected_li";
                                                }
                                                ?>">
                                                        <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_PARAMETER_VALUES_MANAGE', $setlanguage)), ['controller' => 'ProcessParameterValues', 'action' => 'index']) ?> 
                                                </li>


                                            </ul>
                                        </li>

                                    <?php endif; ?>
                                   <?php if (in_array($user['user_role_id'], Configure::read('process_values_manage_access'))) : ?>
                                        <li class="<?php
                                        if (($this->request->params['controller'] == 'MeasurementType')) {
                                            echo "active";
                                        }
                                        ?>">
                                            <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_MEASUREMENT_TYPE', $setlanguage)  ?><span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <?php if (in_array($user['user_role_id'], Configure::read('process_values_manage_access'))) : ?>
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


                                            </ul>
                                        </li>

                                    <?php endif; ?>
                                   <?php if (in_array($user['user_role_id'], Configure::read('process_values_manage_access'))) : ?>
                                        <li class="<?php
                                        if (($this->request->params['controller'] == 'MeasurementTypeValues')) {
                                            echo "active";
                                        }
                                        ?>">
                                            <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_MEASUREMENT_TYPE_VALUES', $setlanguage)  ?><span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <?php if (in_array($user['user_role_id'], Configure::read('process_values_manage_access'))) : ?>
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


                                            </ul>
                                        </li>

                                    <?php endif; ?>
                                    <?php if (in_array($user['user_role_id'], Configure::read('tool_area_access'))) : ?>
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
                                                <li  class="<?php
                                                if (($controller == 'ToolsArea') && ($action == 'index')) {
                                                    echo "selected_li";
                                                }
                                                ?>">
                                                         <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_TOOL_AREA_MANAGE', $setlanguage)), ['controller' => 'ToolsArea', 'action' => 'index']) ?> 
                                                </li>


                                            </ul>
                                        </li>  
                                    <?php endif; ?>
                                    <?php if (in_array($user['user_role_id'], Configure::read('wafer_type_access'))) : ?>
                                        <li class="<?php
                                        if (($this->request->params['controller'] == 'WaferTypes')) {
                                            echo "active";
                                        }
                                        ?>">
                                            <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_WAFER_TYPE', $setlanguage) ?> <span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">
                                                <li  class="<?php
                                                if (($controller == 'WaferTypes') && ($action == 'add')) {
                                                    echo "selected_li";
                                                }
                                                ?>">
                                                         <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_WAFER_TYPE_ADD', $setlanguage)), ['controller' => 'WaferTypes', 'action' => 'add']) ?>
                                                </li>
                                                <li  class="<?php
                                                if (($controller == 'WaferTypes') && ($action == 'index')) {
                                                    echo "selected_li";
                                                }
                                                ?>">
                                                         <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_WAFER_TYPE_MANAGE', $setlanguage)), ['controller' => 'WaferTypes', 'action' => 'index']) ?> 
                                                </li>


                                            </ul>
                                        </li>

                                    <?php endif; ?>
                                    <?php if (in_array($user['user_role_id'], Configure::read('super_admin_access'))) { ?>
                                        <li class="<?php
                                        if (($this->request->params['controller'] == 'ShippingCharges')) {
                                            echo "active";
                                        }
                                        ?>">
                                            <a href="#"><?= $this->Custom->langSettings('SHIPPING_CHARGE_FIELD', $setlanguage) ?> <span class="fa arrow"></span></a>
                                            <ul class="nav nav-third-level">

                                                <li  class="<?php
                                                if (($controller == 'ShippingCharges') && ($action == 'add')) {
                                                    echo "selected_li";
                                                }
                                                ?>">
                                                         <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_SHIPPING_ADD', $setlanguage)), ['controller' => 'ShippingCharges', 'action' => 'add']) ?>
                                                </li>
                                                <li  class="<?php
                                                if (($controller == 'ShippingCharges') && ($action == 'index')) {
                                                    echo "selected_li";
                                                }
                                                ?>">
                                                         <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_SHIPPING_MANAGE', $setlanguage)), ['controller' => 'ShippingCharges', 'action' => 'index']) ?> 
                                                </li>


                                            </ul>
                                        </li>

                                    <?php } if (in_array($user['user_role_id'], Configure::read('shipping_menu_access'))) { ?>
                                        <li class="<?php
                                        if (($this->request->params['controller'] == 'ShippingCharges')) {
                                            echo "active selected_li";
                                        }
                                        ?>"> <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_SHIPPING_MANAGE', $setlanguage) . '</span>'), ['controller' => 'ShippingCharges', 'action' => 'index'], ['escape' => false]) ?></li>

                                    <?php } ?>

                                    <?php if (in_array($user['user_role_id'], Configure::read('departments_access'))) : ?>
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
                                        if (($controller == 'Departments') && ($action == 'index')) {
                                            echo "selected_li";
                                        }
                                        ?>"><?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_DEPARTMENT_MANAGE', $setlanguage)), ['controller' => 'Departments', 'action' => 'index']) ?> 
                                        </li>
                                    </ul>
                                </li><?php endif; ?>
                            <!--li>
                                <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_TIME_ESTIMATION_SETTINGS', $setlanguage) ?></a></li-->


                        </ul>
                        </li>
                    <?php } ?>

                    <?php
                    if (in_array($user['user_role_id'], Configure::read('settings_access'))) {
                        if (($this->request->params['controller'] == 'DocumentsCategory') || ($this->request->params['controller'] == 'LanguageSettings')) {
                            $class = "active";
                        } else {
                            $class = "";
                        }
                        ?>


                        <li class="<?= $class ?>">
                            <a href="#"><i class="fa fa-cogs"></i> <span class="nav-label"><?= $this->Custom->langSettings('SIDEBAR_MENU_SETTINGS', $setlanguage) ?> </span><span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level collapse">
                                <?php if (in_array($user['user_role_id'], Configure::read('docs_category_access'))) : ?>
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


                                        </ul>
                                    </li>
                                <?php endif; ?>

                                <?php if (in_array($user['user_role_id'], Configure::read('language_access'))) : ?>
                                    <li class="<?php
                                    if (($this->request->params['controller'] == 'LanguageSettings') || ($this->request->params['action'] == 'index')) {
                                        echo "active";
                                    }
                                    ?>">
                                            <?= $this->Html->link(__($this->Custom->langSettings('SIDEBAR_MENU_LANGUAGE_SETTINGS', $setlanguage)), ['controller' => 'LanguageSettings', 'action' => 'index']) ?>
                                    </li>


                                    <!--li>
                                        <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_ORGANIZATION_SETTINGS', $setlanguage) ?><span class="fa arrow"></span></a>

                                        <ul class="nav nav-third-level">
                                            <li>
                                                <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_CUSTOMER_ORGANIZATION', $setlanguage) ?><span class="fa arrow"></span> </a>
                                                <ul class="nav nav-third-level">
                                                    <li>
                                                        <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_CUSTOMER_ORGANIZATION_ADD', $setlanguage) ?></a>
                                                    </li>
                                                    <li>
                                                        <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_CUSTOMER_ORGANIZATION', $setlanguage) ?></a>
                                                    </li>
                                                </ul>

                                            </li>
                                            <li>
                                                <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_PROVIDER_ORGANIZATION', $setlanguage) ?><span class="fa arrow"></span> </a>

                                                <ul class="nav nav-third-level">
                                                    <li>
                                                        <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_PROVIDER_ORGANIZATION_ADD', $setlanguage) ?></a>
                                                    </li>
                                                    <li>
                                                        <a href="#"><?= $this->Custom->langSettings('SIDEBAR_MENU_PROVIDER_ORGANIZATION_MANAGE', $setlanguage) ?></a>
                                                    </li>
                                                </ul>


                                            </li>
                                        </ul>

                                    </li-->
                                <?php endif; ?>
                            </ul>
                        </li>
                    <?php } ?>
                    </ul>

                </div>
            </nav>

            <div id="page-wrapper" class="gray-bg">
                <div class="row border-bottom">
                    <nav class="navbar navbar-static-top blue-bg" role="navigation" style="margin-bottom: 0">
                        <div class="navbar-header">
                            <a class="navbar-minimalize minimalize-styl-2 btn btn-primary " href="#"><i class="fa fa-bars"></i> </a>
                        </div>
                        <div class="btn-group language-button pull-right"> <a class="btn btn-primary dropdown-toggle " data-toggle="dropdown" href="#">Language <span class="caret"></span></a>

                            <ul class="dropdown-menu language">
                                <li><a href="#" data-attr="lang_eng" class="change_language"><img src=<?= $siteurl . "img/Us-Flag-Icon.png" ?> />English</a>

                                </li>
                                <li><a href="#" data-attr="lang_jap" class="change_language"><img src=<?= $siteurl . "img/Japan-Flag-icon.png" ?> />Japnese</a>

                                </li>

                            </ul>
                        </div>
                        <ul class="nav navbar-top-links navbar-right">
                            <li>
                                <span class="m-r-sm text-muted welcome-message"><?= $this->Custom->langSettings('HEADER_TITLE', $setlanguage) ?></span>
                            </li>
                            <li class="dropdown"><?php
                                $msgcount = $this->Custom->messageCount();
                                if ($msgcount > 0) {
                                    ?>
                                    <?= $this->Html->link(__('<i class="fa fa-envelope"></i>  <span class="label label-warning">' . $msgcount . '</span>'), ['controller' => 'Messages', 'action' => 'index'], ['escape' => false, 'class' => 'dropdown-toggle count-info']) ?>
                                <?php } else { ?>
                                    <?= $this->Html->link(__('<i class="fa fa-envelope"></i>  <span class="label label-warning"></span>'), ['controller' => 'Messages', 'action' => 'index'], ['escape' => false, 'class' => 'dropdown-toggle count-info']) ?>  
                                <?php } ?>    
                            </li>
                            <li class="dropdown">
                                <a class="dropdown-toggle count-info" data-toggle="dropdown" href="http://localhost/world-wafer/admin/messages">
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
            } else {
                    $msg = " ".$this->Custom->modify($notification['action'])." By ";
             }
            ?>
                                                <li>
                                                    <div class="dropdown-messages-box">
                                                        <!--a href="profile.html" class="pull-left">
                                                            <img alt="image" class="img-circle" src="img/a7.jpg">
                                                        </a-->
                                                        <div class="media-body">
                                                            <small class="pull-right order_notification" data-order="<?php echo $notification['order_id']; ?>" data-notify="<?php echo $notification['id']; ?>" data-user="<?php echo $user['id']; ?>"><?= $this->Html->link("View Order", ['controller' => 'orders', 'action' => 'view', $notification['order_id']]) ?></small>
                                                            <strong>#Order-<?php echo $notification['order']['request_id']; ?></strong><?php echo $msg; ?><strong><?php echo $notification['user']['first_name']; ?></strong>. <br>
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
                        <strong>Copyright</strong> Example Company &copy; 2014-2018
                    </div>
                </div>
            </div>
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

        <div id="loading" style="display:none">
            <?= $this->Html->image('loading.gif', array('alt' => 'Loading...', 'id' => 'loading-image')); ?>
        </div>

        <!-- Mainly scripts -->

        <?= $this->Html->script('bootstrap.min.js') ?>
        <?= $this->Html->script('plugins/metisMenu/jquery.metisMenu.js') ?>
        <?= $this->Html->script('plugins/slimscroll/jquery.slimscroll.min.js') ?>


        <!-- FooTable -->
        <?= $this->Html->script('plugins/footable/footable.all.min.js') ?>
        <!-- Chosen -->
        <?= $this->Html->script('plugins/chosen/chosen.jquery.js') ?>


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

        <!-- Data picker -->
        <?= $this->Html->script('plugins/datapicker/bootstrap-datepicker.js') ?>
        <?= $this->Html->script('plugins/summernote/summernote.min.js') ?>
        <script>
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
            $('.chosen-select').chosen({width: "100%"});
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
            });
        </script>

        <script>
            var reloadXML = setInterval(function () {
                notificationajax1();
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
                    }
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
            var nonTrackableAjaxURL = ["admin/orders/messagelisting","admin/orders/groupmembers","admin/orders/add","admin/recipes/add","admin/messages","admin/orders/view","admin/orders/notificationsTotalCount","admin/orders/notificationsCount"];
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
        </script>

    </body>
</html>
