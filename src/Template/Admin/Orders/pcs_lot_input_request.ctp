<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Department $department
 */
use Cake\Core\Configure;
use Cake\Routing\Router;
  //echo "<pre>"; print_r($orders); exit;
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('LOT_REQUEST_LISTING',$langarray) ?></h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                    <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
           
                    <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_WAFER_COUNT',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUESTER',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('LOT_REQUEST_ID',$langarray) ?></th>                                
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('COMMON_ACTIONS',$langarray) ?></th>
                            </tr>
                        </thead>
                        <tbody>
         <?php   $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
         $count =  count($lotrequests);
         if(!empty($count >0 )){
            $url =  Router::url('/', true);
            // print_r($Users); exit;
          foreach ($lotrequests as $lotrequest): ?>
          <?php
            $orderInfo = $this->Custom->getOrderInfo($lotrequest['order_id']);
            // $lotarr = array_column($orderInfo['pr_lot_requests'] , 'lotid');
            
            $status = $lotrequest['request_status'];
            if($lotrequest['is_submitted'] == 1 && $lotrequest['is_completed'] == null && $lotrequest['lotbuildby_id'] == 0) {
                $status = "Submitted";
            }
            if($lotrequest['is_submitted'] == 1 && $lotrequest['is_completed'] == null && $lotrequest['lotbuildby_id'] > 0) {
                $status = "Completed in Wip";
            } 
            if($lotrequest['is_completed'] == 1) {
                $status = "Completed";
            }  
              ?> 
            <tr>
                <td><?= h($orderInfo['request_id']) ?></td>
                <td><?= h($orderInfo['program']) ?></td>
                <td><?= h($lotrequest['no_of_wafers_to_enter']) ?></td>
                <td><?= h($Users[$lotrequest['created_by']]) ?></td>
                <td><?= h($lotrequest['lotid']) ?></td>
                <td><?= h($this->Custom->modify($status)) ?></td>
                <td class="actions">
                   <a href="<?php echo "$url"."production/lot-requests/view/".$lotrequest['id'] ?>"><i class="fa fa-eye" aria-hidden="true" title="View"></i></a>
                </td>
            </tr>
            <?php $i++; 
            endforeach; }else{?><tr><td colspan="11">No record found</td></tr><?php } ?>
                        </tbody>
                       <tfoot>
                        <tr>
                            <td colspan="12">
                                <ul class="pagination pull-right"></ul>
                            </td>
                        </tr>
                        </tfoot>
                    </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

