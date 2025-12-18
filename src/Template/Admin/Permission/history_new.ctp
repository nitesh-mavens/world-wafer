<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\BusinessUnit $measurement_type
 */
use Cake\Core\Configure;
$action_array = Configure::read('action_array');
$permission_array = Configure::read('permission_array');
$only_view_key = Configure::read('only_view_access');
?>
<div class="wrapper-content-inner animated fadeInRight"> 
<div class="row">
    <div class="col-lg-12">
       
        <div class="ibox float-e-margins">
            <div class="ibox-title pend-order">
              </div>
            <div class="ibox-content">
                <div class="table-responsive">
               <table class="footable table table-striped table-bordered table-hover" data-page-size="10" data-filter=#filter cellpadding="0" cellspacing="0">
                        <thead>
                            <tr>
                                <th>&nbsp;</th>
                                <?php foreach($action_array as $key=>$value):?>
                                   
                                  <th><?=$value['name']?></th>
                                
                                <?php endforeach;?>
                               </tr>
                        </thead>
                        
                        <tbody>
                            <?php foreach($permission_data as $permission):?>
                         <?php   
                         $datavalue = array_column($data, 'access_name');
                         if (in_array($permission['access_name'], $datavalue)) {
                           $class = "deletedrow";
                         }
                         else {
                             $class = "";
                         }
                        ?>
                        <tr class = "<?php echo $class ?>">
                                    <td>
                                    <?php $value = $permission['access_name'];?>
                                        <?= $permission_array[$value] ?>
                                    </td>
                                    <?php 
                                    foreach($action_array as $rkey=>$rvalue):
                                        $arr = explode(',' ,$permission['permission_action']);
                                    ?>
                                    <?php if (in_array($rkey,$arr))
                                    {
                                        $iclass = "fa fa-check";
                                    }
                                    else{
                                        $iclass = "fa fa-close";
                                    }
                                    ?>
                                    <td>  <i class="<?php echo $iclass; ?>" aria-hidden="true"></i></td>
                                    <?php endforeach;?>
                                </tr>
                            <?php endforeach;?>
                        </tbody>
                    </table>
                    </br></br>
                    <table class="footable table table-striped table-bordered table-hover" data-page-size="10" data-filter=#filter cellpadding="0" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Additional Access</th>
                                <th>View</th>
                                </tr>
                        </thead>
                        
                        <tbody>
                            <?php foreach($permission_view_data as $permission_view):?>
                         <?php   
                         $datavalue = array_column($data, 'access_name');
                         if (in_array($permission_view['access_name'], $datavalue)) {
                           $class = "deletedrow";
                         }
                         else {
                             $class = "";
                         }
                        ?>
                        <tr class = "<?php echo $class ?>">
                                    <td>
                                    <?php $value = $permission_view['access_name'];?>
                                        <?= $permission_array[$value] ?>
                                    </td>
                                     <?php if ($only_view_key == $permission_view['permission_action'])
                                    {
                                        $iclass = "fa fa-check";
                                    }
                                    else{
                                        $iclass = "fa fa-close";
                                    }
                                    ?>
                                    <td>  <i class="<?php echo $iclass; ?>" aria-hidden="true"></i></td>
                                    
                                </tr>
                            <?php endforeach;?>
                        </tbody>
                    </table>
                    
                    
                </div>
            </div>
        </div>
    </div>
</div>   
<div class="row">
        <div class="col-lg-6 ui-sortable">
            <div class="ibox">
                <div class="ibox-title">
                    <h5>Permission History</h5>
                </div>
                <div class="ibox-content line-height">
                    <table class="table modify-table">
                        <thead>
                            <tr>
                                <th width="40%">Modified On</th>
                                <th width="40%">Modified By</th>
                                <th width="20%">Version Code</th>
                            </tr>
                        </thead>
                        <tbody>
                <?php if(!empty($permission_history_list)){
                    $i = count($permission_history_list);
                    foreach($permission_history_list as $k => $historydata){
                       // print_r($historydata['Id']);
                            $n = $k-1;
                            $data = '';
                            $date = '';
                            $date = $permission_history_list[$k]['Created']->i18nFormat('yyyy-MM-dd HH:mm:ss');
                            $data = (isset($allUsers[$permission_history_list[$k]['Created_by']]) && !empty($allUsers[$permission_history_list[$k]['Created_by']]) ? $allUsers[$permission_history_list[$k]['Created_by']] : '');
                         //   print_r($permission_history_list); die();
                            $icon = '';
                            $time = '';
                            if($date != ''){
                                $datetime = new DateTime($date);
                                $date = $datetime->format('m-d-Y');
                                $time = $datetime->format('h:i:s A');
                            }else{
                                $date = '-------';
                                $time = '-------';
                            }
                            
                            if($historyid == $historydata['Id']){
                             //  echo "oo" . $historydata['Id'];
                              //  die();
                                $icon = '<i class="fa fa-eye" aria-hidden="true" title="Currently Viewing"></i>';
                            }
                            ?>
                            <tr>
                                <td><strong><i class="fa fa-calendar-check-o" aria-hidden="true"></i> <?= $date ?></strong> &nbsp; <i class="fa fa-clock-o" aria-hidden="true"></i> <?= $time ?></td>
                                <td><?= $data ?></td>
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history-new',$role_id,$historydata['Id']], ['escape' => false]).' '.$icon?></td>
                            </tr>
                            <!--h5><span><?= 'Updation' ?> : </span><?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$historydata['measurement_type_id'],$historydata['id']], ['escape' => false]).' '.$icon?></h5-->
                            <?php
                            $i--;
                        
                    }
                }?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
    </div>
</div>
