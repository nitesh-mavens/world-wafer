<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User[]|\Cake\Collection\CollectionInterface $users
 */
use Cake\Core\Configure;

$siteurl = $this->Custom->siteurl();
$id = $this->request->session()->read('Auth.User.id');
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<style>
    .table.ticker {
        height: 200px !important;
        overflow: hidden;
        margin: 0;
        padding: 0;
    }

</style>
<!-- <div class="dashboard_dummy">
<h2><?= $this->Custom->langSettings('DASHOBARD_DUMMY_HEADING', $setlanguage) ?>
</h2>
<h4>
(<?= $this->Custom->langSettings('DASHOBARD_DUMMY_SUBHEADING', $setlanguage) ?>)
</h4>
</div> -->

<!--Chat box html   -->
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<?= $this->Html->css('chatbox.css') ?>
<?php //pr($data);?>
    
<div class="wrapper wrapper-content dashborad-main">
    <div class="ibox ibox-dashboard-search">                
        <div class="ibox-content">
            <?= $this->Form->create(null, ['class' => 'form-inline text-center','id' => 'searchForm','type'=>'get']) ?>  
                <?php if(in_array($user_main_role_id,array(2,5,1))):?>                      
                <div class="form-group more-padd">
                    <?=$this->Form->control('sites_id',['options'=>$sitesArr, 'class'=>'form-control', 'label'=>false, 'empty'=>'All', 'default'=>$filterSite])?>
                </div>                        
                <?php endif; ?>
                <div class="form-group">                                  
                    <div class="input-group  more-padd">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control" value="<?= $search_from ?>" placeholder="From" id="search_from" name="search_from" autocomplete="false">
                    </div>
                </div>
                <div class="form-group">                                  
                    <div class="input-group  more-padd">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control" value="<?= $search_to ?>" placeholder="To" id="search_to" name="search_to" autocomplete="false">
                    </div>
                </div>
                <button class="btn btn-primary" name="submit" value="submit" id="search_filter" type="submit">Search</button>
                <button class="btn btn-primary" name="clear" value="clear" id="search_filter" type="submit">Clear</button>                      
            <?= $this->Form->end() ?>
        </div>
    </div>
    <div class="row">
    <?php 
    foreach ($sitesArr as $mkey => $mvalue) { 
        if($mkey == $filterSite ||$filterSite == ''){ ?>
           <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $mvalue ?></h5>
                    <div class="ibox-tools">
                        <a class="collapse-link">
                            <i class="fa fa-chevron-up"></i>
                        </a>
                    </div>
                </div>
                <div class="ibox-content">
                    <div class="col-lg-6">
                        <div class="row">
                            <div class="col-lg-5 col-md-6">
                                <div class="ibox float-e-margins">
                                    <div class="ibox-title">
                                        <h5>Total Orders</h5>
                                        <div class="ibox-tools">
                                            <!--- <a class="collapse-link">
                                                <i class="fa fa-chevron-up"></i>
                                            </a>--->
                                        </div>
                                    </div>
                                    <div class="ibox-content">
                                        <h1 class="no-margins total-odr"> <i class="fa fa-file-text-o"></i> <?= (isset($data[$mkey]['total_orders']) && !empty($data[$mkey]['total_orders'])) ? $data[$mkey]['total_orders'] : "0";?></h1>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-7 col-md-6">
                                <div class="ibox float-e-margins miniutes-box-main">
                                    <div class="ibox-title">
                                        <!--span class="label label-info pull-right">Monthly</span-->
                                        <h5>Average Completion Time Of Orders</h5>
                                        <div class="ibox-tools">
                                        <!--- <a class="collapse-link">
                                                <i class="fa fa-chevron-up"></i>
                                            </a>--->
                                        </div>
                                    </div>
                                    <div class="ibox-content">
                                        <h1 class="no-margins total-odr"> <i class="fa fa-clock-o" aria-hidden="true"></i> <?= (isset($averageOrderCompleteTime[$mkey]) && !empty($averageOrderCompleteTime[$mkey]))? $this->Custom->convertSeconds($averageOrderCompleteTime[$mkey]): '0';?></h1>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="ibox float-e-margins">
                                    <div class="ibox-title">
                                        <h5>Orders Count On Each Status</h5>
                                        <div class="ibox-tools">
                                            <a class="collapse-link">
                                                <i class="fa fa-chevron-up"></i>
                                            </a>

                                        </div>
                                    </div>
                                    <div class="ibox-content">
                                        <table class="table table-hover no-margins">
                                            <thead>
                                            <tr>
                                                <th>Status</th>
                                                <th>Count</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                if(isset($data[$mkey]) && !empty($data[$mkey])){
                                                    $pending_order = Configure::read('pending_order');
                                                    $processing_order = Configure::read('processing_order');
                                                    $completed_order = Configure::read('completed_order');
                                                    $cancelled_order = Configure::read('cancelled_order');
                                                    $html = '';
                                                    foreach($data[$mkey] as $k=>$order){
                                                        $status = strtoupper(str_replace("_"," ",$k));
                                                        if(in_array($k, $pending_order)){
                                                            $class = 'label label-pending';
                                                        } else if(in_array($k,$processing_order)){
                                                            $class = 'label label-processing';
                                                        } else if(in_array($k,$completed_order)){
                                                            $class = 'label label-primary';
                                                        } else if(in_array($k,$cancelled_order)){
                                                            $class = 'label label-cancelled';
                                                        } else{
                                                            $class = '';
                                                        }
                                                        if($k != 'total_orders'){
                                                            $html .= '<tr><td><small class="'.$class.' '.$k.'_class">'.$status.'</small></td><td><small class="'.$class.' '.$k.'_class">'.$order.'</small></td></tr>';
                                                        }
                                                    }
                                                }else{
                                                    $html = '<tr><td colspan="3">No Records Found</td></tr>'; 
                                                }
                                                ?>
                                                <?=$html?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="ibox float-e-margins">
                            <div class="ibox-title">
                                <h5>Average Waiting Time On Each Status</h5>
                                <div class="ibox-tools">
                                    <a class="collapse-link">
                                        <i class="fa fa-chevron-up"></i>
                                    </a>

                                </div>
                            </div>
                            <div class="ibox-content">
                                <table class="table table-hover no-margins">
                                    <thead>
                                    <tr>
                                        <th>Status</th>
                                        <th>Time</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        
                                        <?php 
                                            if(isset($pending_wafer_service_approval_time_average[$mkey]) && $pending_wafer_service_approval_time_average[$mkey] != 0){ ?>
                                                    <tr><td><small class="label label-pending pending_wafer_service_approval_class">PENDING WAFER SERVICE APPROVAL</small></td><td><small class="label label-pending pending_wafer_service_approval_class"><?=  ($pending_wafer_service_approval_time_average[$mkey] != "")? $this->Custom->convertSeconds($pending_wafer_service_approval_time_average[$mkey]):"0";?></small></td></tr>
                                            <?php }
                                        ?>
                                        <?php 
                                            if(isset($pending_manager_approval_time_average[$mkey]) && $pending_manager_approval_time_average[$mkey] != 0){ ?>
                                                    <tr><td><small class="label label-pending pending_manager_approval_class">PENDING MANAGER APPROVAL</small></td><td><small class="label label-pending pending_manager_approval_class"><?=  ($pending_manager_approval_time_average[$mkey] != "")? $this->Custom->convertSeconds($pending_manager_approval_time_average[$mkey]):"0";?></small></td></tr>
                                            <?php }
                                        ?>
                                        <?php 
                                            if(isset($generating_quotation_time_average[$mkey]) && $generating_quotation_time_average[$mkey] != 0){ ?>
                                               
                                                    <tr>
                                                    <td><small class="label label-pending generating_quotation_class">GENERATING QUOTATION</small></td>
                                                    <td><small class="label label-pending generating_quotation_class"><?= ($generating_quotation_time_average[$mkey] != "")? $this->Custom->convertSeconds($generating_quotation_time_average[$mkey]):"0"; ?></small></td></tr>
                                            <?php }
                                        ?>
                                        <?php 
                                            if(isset($pending_po_time_average[$mkey]) && $pending_po_time_average[$mkey] != 0){ ?>
                                               
                                                    <tr>
                                                    <td><small class="label label-pending pending_po_class">PENDING PO</small></td>
                                                    <td><small class="label label-pending pending_po_class"><?= ($pending_po_time_average[$mkey] != "")? $this->Custom->convertSeconds($pending_po_time_average[$mkey]):"0"; ?></small></td></tr>
                                            <?php }
                                        ?>
                                        <?php 
                                            if(isset($pending_start_time_average[$mkey]) && $pending_start_time_average[$mkey] != 0){ ?>
                                                    <tr>
                                                    
                                                    <td><small class="label label-pending pending_start_class">PENDING START</small></td>
                                                    <td><small class="label label-pending pending_start_class"><?= ($pending_start_time_average[$mkey] != "")? $this->Custom->convertSeconds($pending_start_time_average[$mkey]):"0"; ?></small></td></tr>
                                            <?php }
                                        ?>
                                        <?php 
                                            if(isset($send_wafer_time_average[$mkey]) && $send_wafer_time_average[$mkey] != 0){ ?>
                                                    <tr>
                                                    
                                                    <td><small class="label label-pending send_wafer_class">SEND WAFER</small></td>
                                                    <td><small class="label label-pending send_wafer_class"><?= ($send_wafer_time_average[$mkey] != "")? $this->Custom->convertSeconds($send_wafer_time_average[$mkey]):"0"; ?></small></td></tr>
                                            <?php }
                                        ?>
                                        <?php 
                                            if(isset($processing_time_average[$mkey]) && $processing_time_average[$mkey] != 0){ ?>
                                                
                                                    <tr>
                                                    <td><small class="label label-processing processing_class">PROCESSING</small></td>
                                                    <td><small class="label label-processing processing_class"></i><?= ($processing_time_average[$mkey] != "")? $this->Custom->convertSeconds($processing_time_average[$mkey]):"0"; ?></small></td></tr>
                                            <?php }
                                        ?>
                                        <?php 
                                            if(isset($complete_processing_time_average[$mkey]) && $complete_processing_time_average[$mkey] != 0){ ?>
                                                
                                                    <tr>
                                                    <td><small class="label label-processing complete_processing_class">COMPLETE PROCESSING</small></td>
                                                    <td><small class="label label-processing complete_processing_class"></i><?= ($complete_processing_time_average[$mkey] != "")? $this->Custom->convertSeconds($complete_processing_time_average[$mkey]):"0"; ?></small></td></tr>
                                            <?php }
                                        ?>
                                        <?php 
                                            if(isset($pending_shipping_time_average[$mkey]) && $pending_shipping_time_average[$mkey] != 0){ ?>
                                                    <tr>
                                                    <td><small class="label label-primary pending_shipping_class">PENDING SHIPPING</small></td>
                                                    <td><small class="label label-primary pending_shipping_class"><?= ($pending_shipping_time_average[$mkey] != "")? $this->Custom->convertSeconds($pending_shipping_time_average[$mkey]):"0"; ?></small></td></tr>
                                            <?php }
                                        ?>
                                        <?php 
                                            if(isset($shipped_time_average[$mkey]) && $shipped_time_average[$mkey] != 0){ ?>
                                                <tr>
                                                    
                                                    <td><small class="label label-primary shipped_class">SHIPPED</small></td>
                                                    <td><small class="label label-primary shipped_class"><?= ($shipped_time_average[$mkey] != "")? $this->Custom->convertSeconds($shipped_time_average[$mkey]):"0"; ?></small></td></tr>
                                            <?php }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }else{ ?>
            
        <?php } ?>
        
    <?php } ?>
    <?php if(!empty($news)):?>
    <div class="col-lg-6">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h5><?= $this->Custom->langSettings('NEWS_ANNOUNCEMENT',$setlanguage) ?></h5>
                <div class="ibox-tools">
                    <?=$this->Html->link( 'View All', ['controller'=>'NewsAnnouncements', 'action'=>'allnews'], ['class' => 'collapse-link', 'target' => '_blank'] );?>
                    <a class="collapse-link">
                        <i class="fa fa-chevron-up"></i>
                    </a>
                </div>
            </div>
            
            <div class="ibox-content">
                <table class="table table-hover no-margins ticker" id="ticker_01">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Title</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody >
                            <?php if(!empty($news)):?>
                            <?php foreach($news as $key=>$val):?>
                            <tr>
                                <th><?=date('m-d-Y', strtotime($val['date']))?></th>
                                <th><?=ucwords($val['title'])?></th>
                                <th><?=$val['description']?></th>
                            </tr>
                            <?php endforeach; ?>
                            <script>
                                function tick3(){
                                    $('#ticker_01 tbody tr:first').animate({
                                        'opacity':0
                                    }, 200, function () {
                                        $(this).appendTo(
                                            $('#ticker_01 tbody')
                                        ).css('opacity', 1);
                                    });
                                }
                                setInterval(function(){ tick3 () }, 2000);
                            </script>
                        <?php else: ?>
                            <tr>
                                <th colspan="3">No Data Avaliable Yet!!!</th>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
        </div>
    </div>
    <?php endif; ?>
    </div>
</div>
<div class="popup-box chat-popup popup-box-on main" id="qnimate" style="display:none" >
    <div class="popup-head">
        <div class="popup-head-left pull-left">
           
            <!--img  src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADIAAAAyCAYAAAAeP4ixAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAADsMAAA7DAcdvqGQAAASuSURBVGhD7ZpZyFdFGIe/yooWCi1B224iKMMMEyIsBAlaoJWiRXKBjEJaIKKrumhRW4iCsqK6iCIioohWumghKgLLiIQuMrXCNtvLitbnOTUwHM//nJn5L1/K94MHnf85M+c9Z7b3fecbm9B2rANhIdwDL8En8C38Db/BN/A+PAHXw/GwG/wvNAUuhdWgwblsgYfhBNgBRq59YSX8AMGor+Fx8MXmwwGwByiNnAyHw5lwI7wJf0Co/y6cBSORBl0IX4EP/wuegdNgZ8jVfnA1rIfwQg7Lw2Bo2gc0OjzwaZgFg5AfYTFsAtv+BS6CgetQ2AA+5DM4FVK1O+z47387tRfcCfa0z7oPdoKBaA5sBht+BaZBLzn0ToK7YS38CNYTV7EH4Qjo0unwPVjvKdgF+tIM+BJs8FFoa1ADncDB8F64FF8BLhhtOhLsfev47OKecU58DDb0CLQ1ZK99B7HBXfwKy6Gt3UMgfMhb/CFXDpEwsV+Gtp5wLwlfroQHoE1Hg5PfeXOKP+RoKfiQz6FtTih36bpxuRwHbboEvM/ecT9KkmM3TO6U1elDiI0q4SHo0rPgvS4kSboJrOA+0SU3tNigUlzRunQwOMR+B+dOqxzvLpmOx5n+0KFjoMmwXP6EFM/APcb7u+bV2GXgjSm9oY6F2KB+2Bu6dBDYI/ZM6/1vg42mrg6DehGNmwQpCnPFBalRvq03ONFTHUCdu9igUj6CVJ0H1vGFGqXT5g2PVaU0+RXd2GKjSngRUuWq6pwyhGj84PeCjS6rSulaA3XDcrkBcvQeWG92VarpVfDivKqULr9mbFQJF0COdJms5zDbSp+CF/evSmnyXrs5NqqE1FUy6Dqw3jVVqaYQtuYkBI6C2KBS3oEchW3i1qpUkxfcCHM0FWKDSjGzkqMlYL1VVakm13Iv5uoNiI0qwTRSjgyDrXdXVaopxBOGmzkybg8xQwn2Rm7QdCVYd0VVqsnQ1ItGhbnyi8bGpeLH2xVydTtY//KqVJMrhxdzEgtB+j0hq5hD49BIUHBTTq5KNbkpeTF3cwoyPxUb2YVetkm8XBm9hqFsmnYrmbb04utVKV+6KzkT35WnRIYX1l9XlRq0J/wMpjGn+0OBUveVt6BU14JtmCzvKdMu3uSqUKLwtboofRGH1QdgG+aXe+pE8Cbd6tT4IFZqxKjTVyInt/W1rzV76RuHZXiRP2QqZDu6MAmuV5AjbQtz0Ix/p84Fb9aJdN6kyL3gKjAEjQ1uw0MfI8xUnQ/WM2mY5A/65q+Ble7whxaZ3L4NQvqoBA+JLoa2GNxgKmTqfaFkubt7mtSU3fOB+jqD8LFiwumVR3Lx+PfDhqznc/+Vs2SkaGXdCFcjX0DfJj6lGhYOu7NB+Ux/+wK6sp49dT/YiPMlBF6jxDjFf83gz4VimbwOfs144QZ9DvQtX+ZJaHrIsLEnBnpAarxwMzQ9bFg4J/oaTm06AzxqaHrwIHkeTJAPVa7pOmwhNB4kGyE3NdS3TJe6qrn+NxmVg2csRnvj+icdHkX4RwQvwE/QZGgTHnd7aKMXm3p8PTLpMZvGXAAmzwxlTcWKroxf3VA6Jwk4oW1QY2P/ANttdsxdJ2yfAAAAAElFTkSuQmCC"-->
           <?php echo $current_username; ?></div>
             <!--div class="popup-head-right pull-right">
                <i id="remove" class="fa fa-close pull-right" style="font-size:24px;cursor:pointer"></i>
            </div-->  
            <div class="popup-head-right pull-right">
                <i id="removeClass" class="fa fa-minus pull-right" style="font-size:24px;cursor:pointer"></i>
            </div>
    </div>
    <div class="popup-messages">
     <div class="direct-chat-messages">
        <?php 
        
        if(empty($messages))
        { ?>
           <div class="usermessages" style="margin-top: -28px">
                  <div class="direct-chat-text">
                  No conversation found
                </div>
          </div>
  <?php }else{

        foreach ($messages as $key => $value) {  
            
            $user = $this->Custom->getCurrentUser($value['sender_id']);
            $date=explode(" ", $value['created_on']);  ?>
        <div id="<?php echo $value['id']; ?>" class="chat-div" <?php if($current_user_id==$value['sender_id']) echo 'style="background: #0077a2"'; else echo 'style="background: #00a9e0"'; ?>>
            <div class="chat-box-single-line">
                <abbr class="timestamp"><?php echo date('d F, Y', strtotime($date[0])); ?></abbr>
            </div>


            <!-- Message. Default to the left -->
            <div class="direct-chat-msg doted-border">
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
                
                <!--img height="30px" width="30px" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADIAAAAyCAYAAAAeP4ixAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAADsMAAA7DAcdvqGQAAASuSURBVGhD7ZpZyFdFGIe/yooWCi1B224iKMMMEyIsBAlaoJWiRXKBjEJaIKKrumhRW4iCsqK6iCIioohWumghKgLLiIQuMrXCNtvLitbnOTUwHM//nJn5L1/K94MHnf85M+c9Z7b3fecbm9B2rANhIdwDL8En8C38Db/BN/A+PAHXw/GwG/wvNAUuhdWgwblsgYfhBNgBRq59YSX8AMGor+Fx8MXmwwGwByiNnAyHw5lwI7wJf0Co/y6cBSORBl0IX4EP/wuegdNgZ8jVfnA1rIfwQg7Lw2Bo2gc0OjzwaZgFg5AfYTFsAtv+BS6CgetQ2AA+5DM4FVK1O+z47387tRfcCfa0z7oPdoKBaA5sBht+BaZBLzn0ToK7YS38CNYTV7EH4Qjo0unwPVjvKdgF+tIM+BJs8FFoa1ADncDB8F64FF8BLhhtOhLsfev47OKecU58DDb0CLQ1ZK99B7HBXfwKy6Gt3UMgfMhb/CFXDpEwsV+Gtp5wLwlfroQHoE1Hg5PfeXOKP+RoKfiQz6FtTih36bpxuRwHbboEvM/ecT9KkmM3TO6U1elDiI0q4SHo0rPgvS4kSboJrOA+0SU3tNigUlzRunQwOMR+B+dOqxzvLpmOx5n+0KFjoMmwXP6EFM/APcb7u+bV2GXgjSm9oY6F2KB+2Bu6dBDYI/ZM6/1vg42mrg6DehGNmwQpCnPFBalRvq03ONFTHUCdu9igUj6CVJ0H1vGFGqXT5g2PVaU0+RXd2GKjSngRUuWq6pwyhGj84PeCjS6rSulaA3XDcrkBcvQeWG92VarpVfDivKqULr9mbFQJF0COdJms5zDbSp+CF/evSmnyXrs5NqqE1FUy6Dqw3jVVqaYQtuYkBI6C2KBS3oEchW3i1qpUkxfcCHM0FWKDSjGzkqMlYL1VVakm13Iv5uoNiI0qwTRSjgyDrXdXVaopxBOGmzkybg8xQwn2Rm7QdCVYd0VVqsnQ1ItGhbnyi8bGpeLH2xVydTtY//KqVJMrhxdzEgtB+j0hq5hD49BIUHBTTq5KNbkpeTF3cwoyPxUb2YVetkm8XBm9hqFsmnYrmbb04utVKV+6KzkT35WnRIYX1l9XlRq0J/wMpjGn+0OBUveVt6BU14JtmCzvKdMu3uSqUKLwtboofRGH1QdgG+aXe+pE8Cbd6tT4IFZqxKjTVyInt/W1rzV76RuHZXiRP2QqZDu6MAmuV5AjbQtz0Ix/p84Fb9aJdN6kyL3gKjAEjQ1uw0MfI8xUnQ/WM2mY5A/65q+Ble7whxaZ3L4NQvqoBA+JLoa2GNxgKmTqfaFkubt7mtSU3fOB+jqD8LFiwumVR3Lx+PfDhqznc/+Vs2SkaGXdCFcjX0DfJj6lGhYOu7NB+Ux/+wK6sp49dT/YiPMlBF6jxDjFf83gz4VimbwOfs144QZ9DvQtX+ZJaHrIsLEnBnpAarxwMzQ9bFg4J/oaTm06AzxqaHrwIHkeTJAPVa7pOmwhNB4kGyE3NdS3TJe6qrn+NxmVg2csRnvj+icdHkX4RwQvwE/QZGgTHnd7aKMXm3p8PTLpMZvGXAAmzwxlTcWKroxf3VA6Jwk4oW1QY2P/ANttdsxdJ2yfAAAAAElFTkSuQmCC"-->
               <div class="usermessages" style="margin-top: -28px">
                   <div class="direct-chat-info clearfix">
                    <span class="direct-chat-name pull-left"><?php 

                       if($current_user_id==$value['sender_id'])  
                           echo "You";
                       else 
                          echo $value['first_name']." ".$value['last_name']; 

                      echo " (".$value['request_id'].")"; echo ($value['group_id']>0) ? '@Group' : '';
                      ?></span>
                  </div>

                  <div class="direct-chat-text">
                    <?php echo $value['message']; ?>

                    <i title="reply" orderid="<?php echo $value['order_id']; ?>" senderid="<?php echo $current_user_id; ?>" groupid="<?php echo $value['group_id']; ?>" messageid="<?php echo $value['id']; ?>" style="cursor:pointer;" class="fa fa-reply fa-2x replybtn" ></i>
                </div>

                <?php foreach ($value['replies'] as $replieskey => $repliesvalue) {  $datereplies=explode(" ", $repliesvalue['created_on']);  ?>  
                <div id ="reply-<?php echo $repliesvalue['id']; ?>" class="direct-chat-text-replies">
                  <?php  echo "<b>".$repliesvalue['first_name']." ".$repliesvalue['last_name']."</b> :- ";  echo $repliesvalue['message']; 
                   //echo "<br><small><i>".date('h:i A', strtotime($datereplies[1]))." ".date('d F, Y', strtotime($datereplies[0]))."</small></i>"; ?>
              </div>   
              <?php } ?>

          </div>
          <div class="direct-chat-info clearfix">
            <span class="direct-chat-timestamp pull-right"><?php echo date('h:i A', strtotime($date[1])); ?></span>

        </div>
        <div class="direct-chat-info clearfix">
        </div>
        <!-- /.direct-chat-text -->
    </div>
    <!-- /.direct-chat-msg -->
</div>
<?php } } ?>
<!--div id="dialog" class="reply-dialog" style="display: none; " align="center">  
   <span style="text-align:left;color:white" id="replystatus"></span> 
    <textarea style="width: 100%;" id='replytxt'></textarea>
    <input type="hidden" id="groupid" />
    <input type="hidden" id="senderid" />
    <input type="hidden" id="messageid" />
    <input type="hidden" id="orderid" />
    <button id="sendreply" type="button" class="btn btn-info btn-xs copyLotbtn">Send</button> 
</div-->
</div>
</div>
</div>
<div class="popup-box chat-popup popup-box-on mini" id="qnimate">
    <div class="popup-head">
        <div class="popup-head-left pull-left">
           <!--img  src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADIAAAAyCAYAAAAeP4ixAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAADsMAAA7DAcdvqGQAAASuSURBVGhD7ZpZyFdFGIe/yooWCi1B224iKMMMEyIsBAlaoJWiRXKBjEJaIKKrumhRW4iCsqK6iCIioohWumghKgLLiIQuMrXCNtvLitbnOTUwHM//nJn5L1/K94MHnf85M+c9Z7b3fecbm9B2rANhIdwDL8En8C38Db/BN/A+PAHXw/GwG/wvNAUuhdWgwblsgYfhBNgBRq59YSX8AMGor+Fx8MXmwwGwByiNnAyHw5lwI7wJf0Co/y6cBSORBl0IX4EP/wuegdNgZ8jVfnA1rIfwQg7Lw2Bo2gc0OjzwaZgFg5AfYTFsAtv+BS6CgetQ2AA+5DM4FVK1O+z47387tRfcCfa0z7oPdoKBaA5sBht+BaZBLzn0ToK7YS38CNYTV7EH4Qjo0unwPVjvKdgF+tIM+BJs8FFoa1ADncDB8F64FF8BLhhtOhLsfev47OKecU58DDb0CLQ1ZK99B7HBXfwKy6Gt3UMgfMhb/CFXDpEwsV+Gtp5wLwlfroQHoE1Hg5PfeXOKP+RoKfiQz6FtTih36bpxuRwHbboEvM/ecT9KkmM3TO6U1elDiI0q4SHo0rPgvS4kSboJrOA+0SU3tNigUlzRunQwOMR+B+dOqxzvLpmOx5n+0KFjoMmwXP6EFM/APcb7u+bV2GXgjSm9oY6F2KB+2Bu6dBDYI/ZM6/1vg42mrg6DehGNmwQpCnPFBalRvq03ONFTHUCdu9igUj6CVJ0H1vGFGqXT5g2PVaU0+RXd2GKjSngRUuWq6pwyhGj84PeCjS6rSulaA3XDcrkBcvQeWG92VarpVfDivKqULr9mbFQJF0COdJms5zDbSp+CF/evSmnyXrs5NqqE1FUy6Dqw3jVVqaYQtuYkBI6C2KBS3oEchW3i1qpUkxfcCHM0FWKDSjGzkqMlYL1VVakm13Iv5uoNiI0qwTRSjgyDrXdXVaopxBOGmzkybg8xQwn2Rm7QdCVYd0VVqsnQ1ItGhbnyi8bGpeLH2xVydTtY//KqVJMrhxdzEgtB+j0hq5hD49BIUHBTTq5KNbkpeTF3cwoyPxUb2YVetkm8XBm9hqFsmnYrmbb04utVKV+6KzkT35WnRIYX1l9XlRq0J/wMpjGn+0OBUveVt6BU14JtmCzvKdMu3uSqUKLwtboofRGH1QdgG+aXe+pE8Cbd6tT4IFZqxKjTVyInt/W1rzV76RuHZXiRP2QqZDu6MAmuV5AjbQtz0Ix/p84Fb9aJdN6kyL3gKjAEjQ1uw0MfI8xUnQ/WM2mY5A/65q+Ble7whxaZ3L4NQvqoBA+JLoa2GNxgKmTqfaFkubt7mtSU3fOB+jqD8LFiwumVR3Lx+PfDhqznc/+Vs2SkaGXdCFcjX0DfJj6lGhYOu7NB+Ux/+wK6sp49dT/YiPMlBF6jxDjFf83gz4VimbwOfs144QZ9DvQtX+ZJaHrIsLEnBnpAarxwMzQ9bFg4J/oaTm06AzxqaHrwIHkeTJAPVa7pOmwhNB4kGyE3NdS3TJe6qrn+NxmVg2csRnvj+icdHkX4RwQvwE/QZGgTHnd7aKMXm3p8PTLpMZvGXAAmzwxlTcWKroxf3VA6Jwk4oW1QY2P/ANttdsxdJ2yfAAAAAElFTkSuQmCC"-->
           <?php echo $current_username; ?></div>
            <!--div class="popup-head-right pull-right">
                <i id="remove1" class="fa fa-close pull-right" style="font-size:24px;cursor:pointer"></i>
            </div-->
            <div class="popup-head-right pull-right">
                <i id="expandClass" class="fa fa-plus pull-right" style="font-size:24px;cursor:pointer"></i>
            </div>
    </div>
</div>
<!-- <script>$.noConflict(true)</script>    
-->
<?php 
    if($min_date != ""){
        $min_date = date('Y-m-d', strtotime($min_date)); 
    }
?>
<script type="text/javascript">
    $(document).ready(function(){
        $("#search_from").datepicker({ autoclose: true,todayHighlight: true,format: 'yyyy-mm-dd',changeYear: true }).on('changeDate', dateChanged);
        $("#search_to").datepicker({ autoclose: true,todayHighlight: true,format: 'yyyy-mm-dd',minDate: "<?php //echo $min_date;?>"}).on('changeDate', dateChange);
        $('#search_from').datepicker('setEndDate', new Date("<?php echo $search_to;?>"));
        $('#search_to').datepicker('setStartDate', new Date("<?php echo $search_from;?>")); 
    
    });
    
    function dateChange(ev) {
        console.log(ev.date);
       $('#search_from').datepicker('setEndDate', ev.date);        
    }
    function dateChanged(ev) {
       $('#search_to').datepicker('setStartDate', ev.date);        
    }
    var stopRequest = false;
    window.base_url = '<?= $this->Url->build('/', true); ?>';
    $(function () {
        $("#dialog").dialog({
            modal: true,
            autoOpen: false,
            title: '',
            width: 300,
            height: 150,
                    open: function(event, ui){
                    $(this).parent().find('.ui-dialog-titlebar .rply').remove();
                    $(this).parent().find('.ui-dialog-titlebar').append('<h5 class="rply"><i class="fa fa-share" aria-hidden="true"></i> Send Reply</h5>');
                }
        });

        $('.direct-chat-messages').on('click','.replybtn', function(){        
            stopRequest = true;
            var parent = $(this).parent(); 
            var dialoglength = $(document).find('#dialog').length;            
            if(dialoglength){                
                $(document).find('.direct-chat-text .reply-dialog').hide();
                $('.replybtn').show(100);
            }        
            if(parent.find('#dialog').length){
                parent.find('.reply-dialog').show(100);            
            }else{
                $('<div id="dialog" class="reply-dialog" align="center"><span style="text-align:left;color:#00a9e0" id="replystatus"></span><textarea style="width: 100%;margin-bottom: 2px;" id="replytxt"></textarea><input type="hidden" id="groupid" /><input type="hidden" id="senderid" /><input type="hidden" id="messageid" /><input type="hidden" id="orderid" /><button id="sendreply" type="button" class="btn btn-info btn-xs copyLotbtn">Send</button></div><div class="clearfix"></div>').appendTo(parent);
            }


            parent.find('#dialog #replytxt').focus();
            groupid = $(this).attr('groupid');
            senderid = $(this).attr('senderid');
            messageid = $(this).attr('messageid');
            orderid = $(this).attr('orderid');
            $('#groupid').val(groupid); 
            $('#senderid').val(senderid); 
            $('#messageid').val(messageid);
            $('#orderid').val(orderid);
            $(this).hide(300);
        });

        $(document).click(function(event) {         ;
            //console.log($(event.target));
            if(!$(event.target).closest('.direct-chat-text').length) {
                if($('.reply-dialog').is(":visible")) {                
                    $(document).find('.direct-chat-text .reply-dialog').hide();
                    $('.replybtn').show(300);
                    stopRequest = false;
                }
            }        
        });
        //    $(document).on("blur","#replytxt",function(e){
        //        $(document).find('.direct-chat-text #dialog').remove();
        //    });


    });

    $(function(){
        $(document).on("click" , "#sendreply" ,function () {      
            var groupid  = $('#groupid').val(); 
            var senderid = $('#senderid').val(); 
            var replytxt = $('#replytxt').val();
            var orderid  = $('#orderid').val();           
                       
            var stack_holders = 1;  // 1 for sent mail to stackholder else 0
            if(replytxt != ""){
                
                $(this).prop('disabled', true);
                
                $.ajax({
                    method: "POST",
                    url: base_url + "/admin/dashboard/messagereply/"+ stack_holders,
                    data: {group_id:groupid, sender_id:senderid, order_id:orderid,message:replytxt},
                    success: function (data) {
                        if(data==1)
                        {
                            $('#replystatus').html('message sent successfully.');
                            setTimeout(function() {
                                $('#replystatus').html('');
                                $('#replytxt').val('');
                                $('#dialog').hide();
                                stopRequest = false;
                                $('.replybtn').show(300);
                                //$('#dialog').dialog('close');
                            }, 1000);

                            getlatestmessage();
                            return true;
                        }    
                        $('#replystatus').html('something went wrong, please try again after some time.');
                        //location.reload();
                        //$('#changeorderstatus').html(data);
                        //$("#changeorderstatus").modal('show');
                    },
                    complete: function() {                       
                        $(this).prop('disabled', false); 
                    }
                });
            }            
        });
        $("#addClass").click(function () {
            $('#qnimate').addClass('popup-box-on');
        });
        $('#expandClass').click(function(){
            $('.main').show('1000');
            $('.mini').hide();
        })    
        $('#remove').click(function(){
            $('.chat-popup').hide();
            //$('#qnimate').removeClass('popup-box-on');
        })
        $('#remove1').click(function(){
            $('.chat-popup.mini').hide();
            //$('#qnimate').removeClass('popup-box-on');
        })
        $("#removeClass").click(function () {
            $('.main').hide('1000');
            $('.mini').css('display','block');
            //$('.popup-box-on').hide();
            //$('#qnimate').removeClass('popup-box-on');
        });
    })

    function getlatestmessage() {
        setTimeout(getlatestmessage, 7000);
        
        if(stopRequest){
            return false;
        }       
        //alert("Doing something here");
        var messageid=$('.chat-div').eq(0).attr('id');
        $.ajax({
            method: "POST",
            url: base_url + "/admin/dashboard/getlatestmessage",
            data: {id:messageid},
            success: function (data){
                if(data)
                { 
                   if(data!=0)
                   { 
                     $(".direct-chat-messages").html(data)
                   }
                           //$('#replystatus').html('message sent successfully.');
                           return true;
               }
           }
        });        
    }
    window.onload = function () {
      getlatestmessage(); //Make sure the function fires as soon as the page is loaded

    }

    $('.toggle').click(function(e) {
        e.preventDefault();

        var $this = $(this);

        if ($this.next().hasClass('show')) {
            $this.next().removeClass('show');
            $this.next().slideUp(350);
        } else {
            $this.parent().parent().find('li .inner').removeClass('show');
            $this.parent().parent().find('li .inner').slideUp(350);
            $this.next().toggleClass('show');
            $this.next().slideToggle(350);
        }
    });
</script>


















 <!--div class="row">
                    <div class="col-lg-3">
                        <div class="ibox float-e-margins">
                            <div class="ibox-title">
                                <span class="label label-success pull-right">Monthly</span>
                                <h5>Income</h5>
                            </div>
                            <div class="ibox-content">
                                <h1 class="no-margins">40 886,200</h1>
                                <div class="stat-percent font-bold text-success">98% <i class="fa fa-bolt"></i></div>
                                <small>Total income</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="ibox float-e-margins">
                            <div class="ibox-title">
                                <span class="label label-info pull-right">Annual</span>
                                <h5>Orders</h5>
                            </div>
                            <div class="ibox-content">
                                <h1 class="no-margins">275,800</h1>
                                <div class="stat-percent font-bold text-info">20% <i class="fa fa-level-up"></i></div>
                                <small>New orders</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="ibox float-e-margins">
                            <div class="ibox-title">
                                <span class="label label-primary pull-right">Today</span>
                                <h5>visits</h5>
                            </div>
                            <div class="ibox-content">
                                <h1 class="no-margins">106,120</h1>
                                <div class="stat-percent font-bold text-navy">44% <i class="fa fa-level-up"></i></div>
                                <small>New visits</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="ibox float-e-margins">
                            <div class="ibox-title">
                                <span class="label label-danger pull-right">Low value</span>
                                <h5>User activity</h5>
                            </div>
                            <div class="ibox-content">
                                <h1 class="no-margins">80,600</h1>
                                <div class="stat-percent font-bold text-danger">38% <i class="fa fa-level-down"></i></div>
                                <small>In first month</small>
                            </div>
                        </div>
            </div>
        </div>
        <div class="row">
                    <div class="col-lg-12">
                        <div class="ibox float-e-margins">
                            <div class="ibox-title">
                                <h5>Orders</h5>
                                <div class="pull-right">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-xs btn-white active">Today</button>
                                        <button type="button" class="btn btn-xs btn-white">Monthly</button>
                                        <button type="button" class="btn btn-xs btn-white">Annual</button>
                                    </div>
                                </div>
                            </div>
                            <div class="ibox-content">
                                <div class="row">
                                <div class="col-lg-9">
                                    <div class="flot-chart">
                                        <div class="flot-chart-content" id="flot-dashboard-chart"></div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <ul class="stat-list">
                                        <li>
                                            <h2 class="no-margins">2,346</h2>
                                            <small>Total orders in period</small>
                                            <div class="stat-percent">48% <i class="fa fa-level-up text-navy"></i></div>
                                            <div class="progress progress-mini">
                                                <div style="width: 48%;" class="progress-bar"></div>
                                            </div>
                                        </li>
                                        <li>
                                            <h2 class="no-margins ">4,422</h2>
                                            <small>Orders in last month</small>
                                            <div class="stat-percent">60% <i class="fa fa-level-down text-navy"></i></div>
                                            <div class="progress progress-mini">
                                                <div style="width: 60%;" class="progress-bar"></div>
                                            </div>
                                        </li>
                                        <li>
                                            <h2 class="no-margins ">9,180</h2>
                                            <small>Monthly income from orders</small>
                                            <div class="stat-percent">22% <i class="fa fa-bolt text-navy"></i></div>
                                            <div class="progress progress-mini">
                                                <div style="width: 22%;" class="progress-bar"></div>
                                            </div>
                                        </li>
                                        </ul>
                                    </div>
                                </div>
                                </div>

                            </div>
                        </div>
                    </div>


                <div class="row">
                    <div class="col-lg-4">
                        <div class="ibox float-e-margins">
                            <div class="ibox-title">
                                <h5>Messages</h5>
                                <div class="ibox-tools">
                                    <a class="collapse-link">
                                        <i class="fa fa-chevron-up"></i>
                                    </a>
                                    <a class="close-link">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="ibox-content ibox-heading">
                                <h3><i class="fa fa-envelope-o"></i> New messages</h3>
                                <small><i class="fa fa-tim"></i> You have 22 new messages and 16 waiting in draft folder.</small>
                            </div>
                            <div class="ibox-content">
                                <div class="feed-activity-list">

                                    <div class="feed-element">
                                        <div>
                                            <small class="pull-right text-navy">1m ago</small>
                                            <strong>Monica Smith</strong>
                                            <div>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum</div>
                                            <small class="text-muted">Today 5:60 pm - 12.06.2014</small>
                                        </div>
                                    </div>

                                    <div class="feed-element">
                                        <div>
                                            <small class="pull-right">2m ago</small>
                                            <strong>Jogn Angel</strong>
                                            <div>There are many variations of passages of Lorem Ipsum available</div>
                                            <small class="text-muted">Today 2:23 pm - 11.06.2014</small>
                                        </div>
                                    </div>

                                    <div class="feed-element">
                                        <div>
                                            <small class="pull-right">5m ago</small>
                                            <strong>Jesica Ocean</strong>
                                            <div>Contrary to popular belief, Lorem Ipsum</div>
                                            <small class="text-muted">Today 1:00 pm - 08.06.2014</small>
                                        </div>
                                    </div>

                                    <div class="feed-element">
                                        <div>
                                            <small class="pull-right">5m ago</small>
                                            <strong>Monica Jackson</strong>
                                            <div>The generated Lorem Ipsum is therefore </div>
                                            <small class="text-muted">Yesterday 8:48 pm - 10.06.2014</small>
                                        </div>
                                    </div>


                                    <div class="feed-element">
                                        <div>
                                            <small class="pull-right">5m ago</small>
                                            <strong>Anna Legend</strong>
                                            <div>All the Lorem Ipsum generators on the Internet tend to repeat </div>
                                            <small class="text-muted">Yesterday 8:48 pm - 10.06.2014</small>
                                        </div>
                                    </div>
                                    <div class="feed-element">
                                        <div>
                                            <small class="pull-right">5m ago</small>
                                            <strong>Damian Nowak</strong>
                                            <div>The standard chunk of Lorem Ipsum used </div>
                                            <small class="text-muted">Yesterday 8:48 pm - 10.06.2014</small>
                                        </div>
                                    </div>
                                    <div class="feed-element">
                                        <div>
                                            <small class="pull-right">5m ago</small>
                                            <strong>Gary Smith</strong>
                                            <div>200 Latin words, combined with a handful</div>
                                            <small class="text-muted">Yesterday 8:48 pm - 10.06.2014</small>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-8">

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="ibox float-e-margins">
                                    <div class="ibox-title">
                                        <h5>User project list</h5>
                                        <div class="ibox-tools">
                                            <a class="collapse-link">
                                                <i class="fa fa-chevron-up"></i>
                                            </a>
                                            <a class="close-link">
                                                <i class="fa fa-times"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="ibox-content">
                                        <table class="table table-hover no-margins">
                                            <thead>
                                            <tr>
                                                <th>Status</th>
                                                <th>Date</th>
                                                <th>User</th>
                                                <th>Value</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr>
                                                <td><small>Pending...</small></td>
                                                <td><i class="fa fa-clock-o"></i> 11:20pm</td>
                                                <td>Samantha</td>
                                                <td class="text-navy"> <i class="fa fa-level-up"></i> 24% </td>
                                            </tr>
                                            <tr>
                                                <td><span class="label label-warning">Canceled</span> </td>
                                                <td><i class="fa fa-clock-o"></i> 10:40am</td>
                                                <td>Monica</td>
                                                <td class="text-navy"> <i class="fa fa-level-up"></i> 66% </td>
                                            </tr>
                                            <tr>
                                                <td><small>Pending...</small> </td>
                                                <td><i class="fa fa-clock-o"></i> 01:30pm</td>
                                                <td>John</td>
                                                <td class="text-navy"> <i class="fa fa-level-up"></i> 54% </td>
                                            </tr>
                                            <tr>
                                                <td><small>Pending...</small> </td>
                                                <td><i class="fa fa-clock-o"></i> 02:20pm</td>
                                                <td>Agnes</td>
                                                <td class="text-navy"> <i class="fa fa-level-up"></i> 12% </td>
                                            </tr>
                                            <tr>
                                                <td><small>Pending...</small> </td>
                                                <td><i class="fa fa-clock-o"></i> 09:40pm</td>
                                                <td>Janet</td>
                                                <td class="text-navy"> <i class="fa fa-level-up"></i> 22% </td>
                                            </tr>
                                            <tr>
                                                <td><span class="label label-primary">Completed</span> </td>
                                                <td><i class="fa fa-clock-o"></i> 04:10am</td>
                                                <td>Amelia</td>
                                                <td class="text-navy"> <i class="fa fa-level-up"></i> 66% </td>
                                            </tr>
                                            <tr>
                                                <td><small>Pending...</small> </td>
                                                <td><i class="fa fa-clock-o"></i> 12:08am</td>
                                                <td>Damian</td>
                                                <td class="text-navy"> <i class="fa fa-level-up"></i> 23% </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="ibox float-e-margins">
                                    <div class="ibox-title">
                                        <h5>Small todo list</h5>
                                        <div class="ibox-tools">
                                            <a class="collapse-link">
                                                <i class="fa fa-chevron-up"></i>
                                            </a>
                                            <a class="close-link">
                                                <i class="fa fa-times"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="ibox-content">
                                        <ul class="todo-list m-t small-list">
                                            <li>
                                                <a href="#" class="check-link"><i class="fa fa-check-square"></i> </a>
                                                <span class="m-l-xs todo-completed">Buy a milk</span>

                                            </li>
                                            <li>
                                                <a href="#" class="check-link"><i class="fa fa-square-o"></i> </a>
                                                <span class="m-l-xs">Go to shop and find some products.</span>

                                            </li>
                                            <li>
                                                <a href="#" class="check-link"><i class="fa fa-square-o"></i> </a>
                                                <span class="m-l-xs">Send documents to Mike</span>
                                                <small class="label label-primary"><i class="fa fa-clock-o"></i> 1 mins</small>
                                            </li>
                                            <li>
                                                <a href="#" class="check-link"><i class="fa fa-square-o"></i> </a>
                                                <span class="m-l-xs">Go to the doctor dr Smith</span>
                                            </li>
                                            <li>
                                                <a href="#" class="check-link"><i class="fa fa-check-square"></i> </a>
                                                <span class="m-l-xs todo-completed">Plan vacation</span>
                                            </li>
                                            <li>
                                                <a href="#" class="check-link"><i class="fa fa-square-o"></i> </a>
                                                <span class="m-l-xs">Create new stuff</span>
                                            </li>
                                            <li>
                                                <a href="#" class="check-link"><i class="fa fa-square-o"></i> </a>
                                                <span class="m-l-xs">Call to Anna for dinner</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="ibox float-e-margins">
                                    <div class="ibox-title">
                                        <h5>Transactions worldwide</h5>
                                        <div class="ibox-tools">
                                            <a class="collapse-link">
                                                <i class="fa fa-chevron-up"></i>
                                            </a>
                                            <a class="close-link">
                                                <i class="fa fa-times"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="ibox-content">

                                        <div class="row">
                                            <div class="col-lg-6">
                                                <table class="table table-hover margin bottom">
                                                    <thead>
                                                    <tr>
                                                        <th style="width: 1%" class="text-center">No.</th>
                                                        <th>Transaction</th>
                                                        <th class="text-center">Date</th>
                                                        <th class="text-center">Amount</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td class="text-center">1</td>
                                                        <td> Security doors
                                                            </td>
                                                        <td class="text-center small">16 Jun 2014</td>
                                                        <td class="text-center"><span class="label label-primary">$483.00</span></td>

                                                    </tr>
                                                    <tr>
                                                        <td class="text-center">2</td>
                                                        <td> Wardrobes
                                                        </td>
                                                        <td class="text-center small">10 Jun 2014</td>
                                                        <td class="text-center"><span class="label label-primary">$327.00</span></td>

                                                    </tr>
                                                    <tr>
                                                        <td class="text-center">3</td>
                                                        <td> Set of tools
                                                        </td>
                                                        <td class="text-center small">12 Jun 2014</td>
                                                        <td class="text-center"><span class="label label-warning">$125.00</span></td>

                                                    </tr>
                                                    <tr>
                                                        <td class="text-center">4</td>
                                                        <td> Panoramic pictures</td>
                                                        <td class="text-center small">22 Jun 2013</td>
                                                        <td class="text-center"><span class="label label-primary">$344.00</span></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-center">5</td>
                                                        <td>Phones</td>
                                                        <td class="text-center small">24 Jun 2013</td>
                                                        <td class="text-center"><span class="label label-primary">$235.00</span></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-center">6</td>
                                                        <td>Monitors</td>
                                                        <td class="text-center small">26 Jun 2013</td>
                                                        <td class="text-center"><span class="label label-primary">$100.00</span></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="col-lg-6">
                                                <div id="world-map" style="height: 300px;"></div>
                                            </div>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>


                </div>
            -->