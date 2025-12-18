<?php 
use Cake\Core\Configure;
?>

<div id="saveflow" class="modal fade" role="dialog">
<div class="modal-dialog modal-lg modal-width">
        <div class="modal-content">
            <?= $this->Form->create(null, ['url' => ['controller' => 'orders', 'action' => 'downloadcsvFlow'], 'class' => 'form-horizontal', 'id' => 'saveflowname', 'type' => 'post']) ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title new">Save Flow</h4>
            </div>
            <div class="modal-body">
                <div class="form-group other_doc_name" >
                    <label class="col-lg-4 control-label">Flow File Name</label>
                    <div class="col-lg-6">
                        <?php echo $this->Form->control('flow_name', ['id' => 'flow_name', 'class' => 'form-control', 'label' => false,'placeholder' => "Flow Name"]); ?>
                        <input type="hidden" name="order_id" id="order_id_flow" value="">
                    </div>
                </div>
            </div>   
            <div class="modal-footer">
                <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SUBMIT', $langarray), ['class' => 'btn btn-primary flow_save_buton', 'type' => 'submit',  'id' => 'submit']); ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>