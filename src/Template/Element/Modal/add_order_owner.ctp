<?php 
use Cake\Core\Configure;
use Cake\Routing\Router;
?>
<div id="addOwnerModal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Add Owner</h4>
            </div>
            <div class="modal-body">
                <div class="modal-container">                    
                    <div class="tab-content col-md-12">
                        <div class="row">
                        <?= $this->Form->create(null,['url'=>Router::url(['controller'=>'orders','action'=>'orderSaveOwner'],true), 'class' => 'form-horizontal','id' => 'saveownerform']) ?>
                            <div class="col-md-8">
                            <?php echo $this->Form->control('engineer_in_charge', ['options' => $owner_array,'class' => 'form-control ', 'label' => false, 'empty' => 'Please Select']); ?>
                            </div>
                            <input type = "hidden" name="id_for_owner" id = "id_for_owner" value="">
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
