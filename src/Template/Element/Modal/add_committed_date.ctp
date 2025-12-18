<?php 
use Cake\Core\Configure;
use Cake\Routing\Router;
?>
<div id="addDateModal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Add Committed Delivery Date</h4>
            </div>
            <div class="modal-body">
                <div class="modal-container">                    
                    <div class="tab-content col-md-12">
                        <div class="row">
                        <?= $this->Form->create(null,['url'=>Router::url(['controller'=>'orders','action'=>'orderSaveCommittedDate'],true), 'class' => 'form-horizontal','id' => 'savedateform']) ?>
                        <div class="col-md-8" id="data_1">
                            <div class="input-group date more-padd">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                    <?php /*<input type="text" class="form-control" value="<?php echo $committed_delivery_date; ?>"  placeholder="Please Select" name="committed_delivery_date">*/ ?>
                                    <?php echo $this->Form->control('committed_delivery_date', ['type'=>"text", "placeholder"=>"Please Select", "value"=>"", 'class' => 'form-control com_date', 'label' => false,'id'=>'committed_delivery_date']); ?>
                                </div>
                            </div>
                            <input type = "hidden" name="id_for_comm_date" id = "id_for_comm_date" value="">
                            <div class="col-md-2">
                            <?php if($view_only != 2){ ?>
                                <div class="text-center"><button type="submit" id="savesearch" class="btn btn-info btn-md"><?= $this->Custom->getLangSettings('COMMON_SUBMIT', $langarray); ?></button></div>
                                <?php } ?>
                            </div>
                            <?= $this->Form->end() ?>
                        </div>
                    </div><!-- tab content --> 
               </div><!-- end of container -->
            </div>
        </div>
    </div>
</div>

<div id="addDateModalFromStatus" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg"> 
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Add Committed Delivery Date</h4>
            </div>
            <div class="modal-body">
                <div class="modal-container">                    
                    <div class="tab-content col-md-12">
                        <div class="row">
                        <?= $this->Form->create(null,['url'=>Router::url(['controller'=>'orders','action'=>'orderSaveCommittedDateFromStatus'],true), 'class' => 'form-horizontal','id' => 'savedateformfromstatus']) ?>
                        <div class="col-md-8" id="data_1">
                            <div class="input-group date more-padd">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                    <?php /*<input type="text" class="form-control" value="<?php echo $committed_delivery_date; ?>"  placeholder="Please Select" name="committed_delivery_date">*/ ?>
                                    <?php echo $this->Form->control('committed_delivery_date', ['type'=>"text", "placeholder"=>"Please Select", "value"=>"", 'class' => 'form-control com_date', 'label' => false,'id'=>'committed_delivery_date']); ?>
                                </div>
                            </div>
                            <input type = "hidden" name="id_for_comm_date_from_status" id = "id_for_comm_date_from_status" value="">
                            <input type="hidden" name="order_id_from_order_status" id="order_id_from_order_status" value="">
                            <input type="hidden" name="status_from_order_status" id="status_from_order_status" value="">
                            <input type="hidden" name="current_site_id_from_order_status" id="current_site_id_from_order_status" value="">
                            <input type="hidden" name="site_id_from_order_status" id="site_id_from_order_status" value="">
                            <input type="hidden" name="transport_level_from_order_status" id="transport_level_from_order_status" value="">
                            <input type="hidden" name="transport_to_site_level_from_order_status" id="transport_to_site_level_from_order_status" value="">
                            <input type="hidden" name="last_transport_site_from_order_status" id="last_transport_site_from_order_status" value="">
                            <input type="hidden" name="total_transport_level_from_order_status" id="total_transport_level_from_order_status" value="">
                            <div class="col-md-2">
                            <?php if($view_only != 2){ ?>
                                <div class="text-center"><button type="submit" id="savesearch" class="btn btn-info btn-md"><?= $this->Custom->getLangSettings('COMMON_SUBMIT', $langarray); ?></button></div>
                                <?php } ?>
                            </div>
                            <?= $this->Form->end() ?>
                        </div>
                    </div><!-- tab content --> 
               </div><!-- end of container -->
            </div>
        </div>
    </div>
</div>