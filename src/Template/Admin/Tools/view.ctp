<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Tool $tool
 */
?>

<div class="wrapper-content-inner">
    <div class="row animated fadeInDown">
    
    <div class="m-t-md">

                           <div class="top-buttons pull-right">
                           <ul>
                           <li class="btn btn-sm btn-white new-button"><i class="fa fa-pencil"></i><?= $this->Html->link($this->Custom->langSettings('TOOL_EDIT_TITLE',$setlanguage), ['action' => 'edit', $tool->id]) ?></li>
                           <li class="btn btn-sm btn-white new-button"><i class="fa fa-trash-o"></i><?= $this->Form->postLink($this->Custom->langSettings('TOOL_VIEW_TITLE_DELETE',$setlanguage), ['action' => 'delete', $tool->id], ['confirm' => __('Are you sure you want to delete # {0}?', $tool->id)]) ?></li>
                           <li class="btn btn-sm btn-white new-button"><i class="fa fa-list"></i><?= $this->Html->link($this->Custom->langSettings('TOOL_VIEW_TITLE_LISTING',$setlanguage), ['action' => 'index']) ?></li>
                           <li class="btn btn-sm btn-white new-button"><i class="fa fa-wrench"></i><?= $this->Html->link($this->Custom->langSettings('TOOL_VIEW_TITLE_ADD',$setlanguage), ['action' => 'add']) ?></li>
                           </ul>
                          
                          
                                 
                                    </div>

                                   



                                </div>
    
   
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h3><?= h($tool->tool_name) ?></h3>
                    
                </div>
                <div class="ibox-content">
                    
    
    <table class="table">
        <tr>
            <th class="no-border" scope="row"><?= $this->Custom->langSettings('COMMON_SR_NO',$setlanguage) ?></th>
            <td class="no-border"><?= h($tool->tool_manufacturer) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->langSettings('TOOL_FIELD_TOOL_NAME',$setlanguage) ?></th>
            <td><?= h($tool->tool_name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->langSettings('TOOL_FIELD_HEX_ID',$setlanguage) ?></th>
            <td><?= h($tool->hex_id) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->langSettings('TOOL_FIELD_ORGANIZATION',$setlanguage) ?></th>
            <td><?= h($tool->business_unit->name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->langSettings('TOOL_FIELD_AREA',$setlanguage) ?></th>
            <td><?= h($tool->area) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->langSettings('TOOL_FIELD_APPLICATION',$setlanguage) ?></th>
            <td><?= h($tool->application) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->langSettings('TOOL_FIELD_TOOL_TYPE',$setlanguage) ?></th>
            <td><?= h(($tool->tool_type == 0) ? "FEOL" : (($tool->tool_type == 1) ? "BEOL" : "BOTH")) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->langSettings('TOOL_FIELD_PROCESSING_TIME',$setlanguage) ?></th>
            <td><?= h($tool->processing_time." Minutes") ?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->langSettings('TOOL_FIELD_WAIT_TIME',$setlanguage) ?></th>
            <td><?= h($tool->wait_time." Minutes") ?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->langSettings('TOOL_FIELD_PROCESS_TYPE',$setlanguage) ?></th>
            <td><?= h($tool->process_type->process_type) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->langSettings('TOOL_FIELD_COST',$setlanguage) ?></th>
            <td><?= $this->Number->format($tool->cost) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?></th>
            <td><?= ($tool->status == 0) ? __('Active') : __('Inactive'); ?></td>
        </tr>
        
        <tr>
            <th scope="row"><?= $this->Custom->langSettings('TOOL_FIELD_PROCESSES',$setlanguage) ?></th>
            <td><?= h($tool->processes); ?></td>
        </tr>
        
        <tr>
            <th scope="row"><?= $this->Custom->langSettings('TOOL_FIELD_MEMO',$setlanguage) ?></th>
            <td><?=h($tool->Memo); ?></td>
        </tr>
    </table>
    
    

                </div>
            </div>
        </div>
    </div>
</div>






