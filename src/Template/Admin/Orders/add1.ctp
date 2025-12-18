<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 */
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Add Order <small></small></h5>
                </div>
                <div class="ibox-content">

                    <?= $this->Form->create($order, ['class' => 'form-horizontal']) ?>

                    <form method="get" class="form-horizontal">
                        <div class="row">                  
                    <div class="col-md-6">
                        <div class="form-group"><label class="col-lg-12 control-label">Wafer Count</label>
                        <div class="col-lg-12"><?php echo $this->Form->control('wafer_count', ['class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group"><label class="col-lg-12 control-label">Program</label>
                        <div class="col-lg-12"><?php echo $this->Form->control('program', ['class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>                    
                    </div>
                    
                    <div class="hr-line-dashed"></div>
                    
                    <div class="row">                  
                    <div class="col-md-6">
                        <div class="form-group"><label class="col-lg-12 control-label">Project</label>
                        <div class="col-lg-12"><?php echo $this->Form->control('project', ['class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <?php
                        $accessLevel = array(
                        '1'=>'Individual Level',
                        '2' =>'Department Level',
                        '3'=> 'Business Unit Level',
                        '4'=> 'TEL Level',
                        '5'=> 'External Level'
                            );
                        ?>
                        <div class="form-group"><label class="col-lg-12 control-label">Access Level</label>
                        <div class="col-lg-12"><?php echo $this->Form->control('priority_class', ['options'=>$accessLevel,'class' => 'form-control', 'label' => false,'empty'=>'Please Select']); ?></div>
                        </div>
                    </div>                    
                    </div>
                    <div class="hr-line-dashed"></div>
                    
                    <div class="row">                  
                    <div class="col-md-6">
                        <div class="form-group"><label class="col-lg-12 control-label">Internal Priority</label>
                        <div class="col-lg-12"><?php echo $this->Form->control('internal_priority', ['options'=>array(0=>'Normal ', 1=>'Medium',2=>'High'),'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group"><label class="col-lg-12 control-label">External Priority</label>
                        <div class="col-lg-12"><?php echo $this->Form->control('external_priority', ['options'=>array(0=>'Normal ', 1=>'Medium',2=>'High'),'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>                    
                    </div>
                    
                    <div class="hr-line-dashed"></div>
                    
                    <div class="row">                  
                    <div class="col-md-6">
                        <div class="form-group"><label class="col-lg-12 control-label">Coat Check</label>
                        <div class="col-lg-12"><?php echo $this->Form->control('coat_check', ['class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group"><label class="col-lg-12 control-label">Engineer In Charge</label>
                        <div class="col-lg-12"><?php echo $this->Form->control('engineer_in_charge', ['options'=>$users,'class' => 'form-control', 'label' => false,'empty'=>'Please Select']); ?></div>
                        </div>
                    </div>                    
                    </div>
                    
                    <div class="hr-line-dashed"></div>
                    
                    <div class="row">                  
                    <div class="col-md-6">
                        <div class="form-group"><label class="col-lg-12 control-label">Wafer Type</label>
                        <div class="col-lg-12"><?php echo $this->Form->control('wafer_type', ['options'=>array(),'class' => 'form-control', 'label' => false,'empty'=>'Please Select']); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                        <div class="col-lg-12"><?php echo $this->Form->control('witness_wafer', ['type'=>'checkbox', 'label' => 'Witness Wafer']); ?></div>
                        </div>
                    </div>                    
                    </div>
                    
                    <div class="hr-line-dashed"></div>
                    
                    <div class="row">                  
                    <div class="col-md-6">
                        <div class="form-group"><label class="col-lg-12 control-label">Financial Asset Flag</label>
                        <div class="col-lg-12"><?php echo $this->Form->control('financial_asset_flag', ['options'=>array(0=>'NO', 1=>'YES'),'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group"><label class="col-lg-12 control-label">Profit Asset Flag</label>
                        <div class="col-lg-12"><?php echo $this->Form->control('profit_asset_flag', ['options'=>array(0=>'NO', 1=>'YES'),'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>                    
                    </div>
                    
                    <div class="hr-line-dashed"></div>
                    
                    <div class="row">                  
                    <div class="col-md-6">
                        <div class="form-group"><label class="col-lg-12 control-label">Expidite Flag</label>
                        <div class="col-lg-12"><?php echo $this->Form->control('expidite_flag', ['options'=>array(0=>'NO', 1=>'YES'),'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group"><label class="col-lg-12 control-label">Confidential Level</label>
                        <div class="col-lg-12"><?php echo $this->Form->control('confidential_level', ['options'=>array('business_unit'=>'Business Unit', 'department'=>'Department', 'public'=>'Public', 'TEL'=>'TEL'),'class' => 'form-control', 'label' => false]); ?></div>
                                </div>
                    </div>                    
                    </div>
                    
                    <div class="hr-line-dashed"></div>
                    
                    <div class="row">                  
                    <div class="col-md-6">
                        <div class="form-group"><label class="col-lg-12 control-label">Wafer Provided By</label>
                        <div class="col-lg-12"><?php echo $this->Form->control('wafer_provided_by', ['options'=>$bu,'class' => 'form-control', 'label' => false]); ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        &nbsp;
                    </div>                    
                    </div>
                    
                    <div class="hr-line-dashed"></div>
                    
                        <div id="order-placement">
                            
                            <div class="ibox-content no-border">

                                <div class="table-responsive">
                                    <div class="tableActionBar text-right"><div class="lotLabelDiv"><div class="lotNumber">Lot 1</div></div><div class="tableAction"><button type="button" class="btn btn-info btn-md copyLotbtn" >Copy Lot</button>&nbsp;<button type="button" class="btn btn-info btn-md addLotbtn" >Add Lot</button></div></div>
                                    <table class="table table-striped table-bordered table-hover dataTables-example">
                                        <thead>
                                            <tr>
                                                <th>Recipe/Slot</th>
                                                <?php 
                                                for($i=1;$i<=25;$i++)
                                                {
                                                    echo '<th>'.$i.'</th>';
                                                }
                                                ?>
                                                <th>Action</th>
                                            </tr>
                                            <tr>
                                                <th>Wafer ID</th>
                                                <?php 
                                                for($i=1;$i<=25;$i++)
                                                {
                                                    echo '<td><input type="text" name="wafer'.$i.'[]" size="1"/></td>';
                                                }
                                                ?>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody class="sortable">
                                            <tr>
                                                <td class="addRecipe"><input type="hidden" name="recipe[]" value="0"/>Add Recipe</td>
                                                <?php 
                                                for($i=1;$i<=25;$i++)
                                                {
                                                     echo '<td><div class="i-checks"><label><input class="slotCheckbox" type="checkbox" name="slot'.$i.'[]"/></label><div></td>';
                                                }
                                                ?>
                                                <td class="actions">
                                 
                                        <a href="javascript:void(0)"><i class="fa fa-copy" aria-hidden="true" title="Copy"></i></a>
                                        <a href="javascript:void(0)"><i class="fa fa-remove" aria-hidden="true" title="Remove"></i></a>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                
                                
                                
                            </div>
                            
                           


                        </div>




                        <div class="form-group">
                            <div class="col-sm-6 col-sm-offset-2">
                    <?php echo $this->Html->link('Cancel', array('controller' => 'orders', 'action' => 'index'), array('class' => 'btn btn-white'));?>
                                <?php echo $this->Form->button('Add Order', ['class' => 'btn btn-primary']); ?>
                            </div>
                        </div>
                        <?= $this->Form->end() ?>
                </div>
            </div>
        </div></div>
</div>
<?= $this->element('Modal/add_recipe') ?>
