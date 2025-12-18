<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ShippingCharge[]|\Cake\Collection\CollectionInterface $shippingCharges
 */
use Cake\Core\Configure;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <?php if (in_array($user_main_role_id, Configure::read('super_admin_access'))) { ?>
           <!-- <div class="top-buttons pull-left">
            <ul class="no-padding">
            <li class="btn btn-sm btn-white new-button"><i class="fa fa-files-o"></i><?= $this->Html->link($this->Custom->getLangSettings('SHIPPING_CHARGE_TITLE',$langarray), ['action' => 'add']) ?></li>
            </ul>
           </div> -->
            <?php } ?>
            <div class="ibox float-e-margins doc-mar-bott">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('SHIPPING_CHARGE_LISTING_TITLE',$langarray) ?></h5>
                </div>
                <div class="ibox-content">
                   <div class="table-responsive">
                    <table class="footable table table-striped table-bordered table-hover" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <!--th scope="col" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('COMMON_SR_NO',$langarray) ?></th-->
                                <th scope="col"><?= $this->Custom->getLangSettings('SHIPPING_CHARGE_FIELD',$langarray) ?></th>
                                 <?php if (in_array($user_main_role_id, Configure::read('super_admin_access'))) { ?>
                                <th scope="col"><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray) ?></th>
                                 <?php } if (in_array($user_main_role_id, Configure::read('shipping_charges_access'))) { ?>
                                <th scope="col" data-hide="phone,tablet" class="actions"><?= $this->Custom->getLangSettings('SHIPPING_CHARGE_ACTIONS',$langarray) ?><?= $this->Custom->getLangSettings('SHIPPING_CHARGE_ACTIONS', $textlangarray) ?></th>
                                <?php } ?>
                            </tr>
                        </thead>
                        <tbody>
      <?php  $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1; foreach ($shippingCharges as $shippingCharge): ?>
            <tr>
                <!--td><?= $i ?></td-->
                <td><?php  echo $shippingCharge->charge; ?></td>
                <?php if (in_array($user_main_role_id, Configure::read('super_admin_access'))) { ?>
                <td><?php  echo $shippingCharge->organization->abbreviated_name;  ?></td>
                <?php } if (in_array($user_main_role_id, Configure::read('shipping_charges_access'))) { ?>
                <td class="actions">
                      
                    <?php //$this->Html->link(__('View'), ['action' => 'view', $document->id]) ?>
                    <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $shippingCharge->id],['escape'=>false]) ?>
                    <?php if (in_array($user_main_role_id, Configure::read('super_admin_access'))) { ?>
                        <?php //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete', $shippingCharge->id], ['escape'=>false,'confirm' => __('Are you sure you want to delete - {0}?', $shippingCharge->charge)]) ?>
                     <?= $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'shipping_del','id' => $shippingCharge->id]) ?>
        
                      <?php } ?>
                <?php if(in_array($shippingCharge->id, $shipping_charge_history)){
                        if($valsCount[$shippingCharge->id] > 1){
                            $latestRecordId = $this->Custom->getLatestHistoryRecordId($shippingCharge->id,'shipping_charge_id','ShippingChargeHistory');
                            echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$shippingCharge->id,$latestRecordId],['escape'=>false , 'class' => 'history']); 
                        }      
                    }?></td>
                <?php } ?>
            </tr>
            <?php $i++; endforeach; ?>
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
<script>
    $(document).ready(function () {
        $('.footable').footable({'ordering' : false});
        //$('.footable2').footable();
        $(".shipping_del").on("click",function(e){
            e.preventDefault();
            var shipping_id = $(this).attr("id");
        
            swal({
                text: "Are you sure you want to delete ?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $(this).parents("tr").remove();
                    $.ajax({
                        type: "post",
                        url: base_url + "/admin/shipping-charges/delete/" + shipping_id,
                        //data: 'recipeArray=' + recipeArray,
                        success: function (data) {
                        }
                    });
                } 
            });
        }) 
    });
</script>