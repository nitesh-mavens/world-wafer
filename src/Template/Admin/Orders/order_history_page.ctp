<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order[]|\Cake\Collection\CollectionInterface $orders
 */
use Cake\Core\Configure;
use Cake\Routing\Router;

?>
<style>
.table-scroll-y.chg-hgt {
  max-height: 715px;
}
</style>
<?php if(!empty($order_history) && count($order_history) > 1){ ?>
            
                <?php 
                $history_version_access = Configure::read('history_version_access');
                if (in_array($user_main_role_id, $history_version_access)) { ?>
                <div class="row">
                    <div class="ibox">
                        <div class="ibox-title">
                            <h5>Order History</h5>
                        </div>
                        <div class="ibox-content line-height">
                            <div class="table-scroll-y chg-hgt">
                                <table class="table modify-table">
                            <thead>
                              <tr>
                                <th width="40%">Modified On</th>
                                <th width="20%">Modified By</th>
                                <th width="20%">Comment</th>
                                <th width="15%">Version Code</th>
                                <?php 
                                    if(Configure::read('order_rollback') == '0'){ ?>
                                        <th width="5%">Roll Back</th>
                                    <?php }
                                ?>
                                
                              </tr>
                            </thead>
                            <tbody>
                            <?php
                            $recentOrderhistory = '';
                            $i = count($order_history);
                            $order_history_list1 = $order_history;
                            $j = $i-1;
                            $i = $i;
                            foreach($order_history as $k => $orderhistory){
                                if($k != 0){
                               
                                if($k == 1){
                                    $recentOrderhistory = $orderhistory['id'];
                                }
                                $n = $k-1;
                                $data = '';
                                
                                $date = ($order_history_list1[$n]['created'])? $order_history_list1[$n]['created']->i18nFormat('yyyy-MM-dd HH:mm:ss') : ' ';
                                $data = ($order_history_list1[$n]['modified_by'])? $allUsers[$order_history_list1[$n]['modified_by']]: '------------------';
                                
                                $time = '';
                                if($date != ''){
                                    $datetime = new DateTime($date);
                                    $date = $datetime->format('m-d-Y');
                                    $time = $datetime->format('h:i:s A');
                                }else{
                                    $date = '-------';
                                    $time = '-------';
                                }


                                if (empty($data)) {
                                    $data = "System";
                                } else {
                                    $data;
                                }
                                
                                ?>
                                                        
         
                              <tr>
                                <td><strong><i class="fa fa-calendar-check-o" aria-hidden="true"></i> <?= $date ?></strong> &nbsp; <i class="fa fa-clock-o" aria-hidden="true"></i> <?= $time ?></td>
                                <td><?= $data ?></td>
                                <td><?= $orderhistory['rollback_comments']; ?></td>
                                <td><?= $this->Html->link(__('Version '.$i), ['action' => 'history',$orderhistory['order_id'],$orderhistory['id']], ['escape' => false]) ?></td>

                                <td>
                                    <?php 
                                        if(Configure::read('order_rollback') == '0'){
                                            
                                            if($k == 1){
                                                echo $this->Html->link(__('<i  class="fa fa-history" aria-hidden="true" data-id="' . $orderhistory['id'] . '" title="' . $orderhistory['rollback_comments'] . '"></i>'), ['action' => 'rollback_history', $orderhistory['order_id'], $orderhistory['id'], $i], ['escape' => false, 'class' => 'rollback_alert']);

                                            }

                                            // if($orderhistory['is_rolled_back'] == '2'){
    
                                            //  echo  $this->Html->link(__('<i class="fa fa-info" aria-hidden="true" data-id="'.$orderhistory['id'].'" title="'.$orderhistory['rollback_comments'].'"></i>'), ['action' => '#'], ['escape' => false]);
    
                                            // }
                                            if ($orderhistory['is_rolled_back'] == '1') {
    
                                              echo $this->Html->link(__('<i class="fa fa-info" aria-hidden="true" data-id="'.$orderhistory['id'].'" title="'.$orderhistory['rollback_comments'].'"></i>'), ['action' => '#'], ['escape' => false]);
    
                                             }
                                            //else{
                                            //     if(empty($orderhistory['rollback_comments'])){
                                            //         $orderhistory['rollback_comments'] = 'Rollback';    
                                            //     }
                                            // }
                                        }
                                    ?>
                                </td>
                              </tr>
                            
                                <!--h5><span><?= $data ?> : </span><?= $this->Html->link(__('Version-'.$i), ['action' => 'history',$orderhistory['order_id'],$orderhistory['id']], ['escape' => false]) ?></h5-->
                                <?php
                                $i--;
                                }
                            }
                        ?>
                            </tbody>
                           </table>
                            </div>
                        </div>
                    </div>
                </div>    
                    <?php };?>
                
             <?php };?>
