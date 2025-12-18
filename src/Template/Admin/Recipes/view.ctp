<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Recipe $recipe
 */
use Cake\Core\Configure;
?>
<div class="wrapper-content-inner">
    <div class="row animated fadeInDown">
    
    <div class="m-t-md">

                           <div class="top-buttons pull-right">
                           <ul>
                           <li class="btn btn-sm btn-white new-button"><i class="fa fa-pencil"></i><?= $this->Html->link(__($this->Custom->getLangSettings('RECIPE_VIEW_TITLE_EDIT',$langarray)), ['action' => 'edit', $recipe->id]) ?></li>
                           <li class="btn btn-sm btn-white new-button"><i class="fa fa-trash-o"></i><?= $this->Form->postLink(__($this->Custom->getLangSettings('RECIPE_VIEW_TITLE_DELETE',$langarray)), ['action' => 'delete', $recipe->id], ['confirm' => __('Are you sure you want to delete # {0}?', $recipe->id)]) ?></li>
                           <li class="btn btn-sm btn-white new-button"><i class="fa fa-list"></i><?= $this->Html->link(__($this->Custom->getLangSettings('RECIPE_VIEW_TITLE_LISTING',$langarray)), ['action' => 'index']) ?></li>
                           <li class="btn btn-sm btn-white new-button"><i class="fa fa-wrench"></i><?= $this->Html->link(__($this->Custom->getLangSettings('RECIPE_VIEW_TITLE_ADD',$langarray)), ['action' => 'add']) ?></li>
                           </ul>
                          
                          
                                 
                                    </div>

                                   



                                </div>
    
   
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h3><?=  h($recipe->recipe_name) ?></h3>
                    
                </div>
                <div class="ibox-content">
                    
    
    <table class="table">
          <tr>
            <th scope="row">
                <?= $this->Custom->getLangSettings('RECIPE_FIELD_NAME',$langarray) ?></th>
            <td><?= h($recipe->recipe_name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->getLangSettings('RECIPE_FIELD_TOOL',$langarray) ?>
               </th>
            <td><?= $recipe->has('tool') ? $this->Html->link($recipe->tool->tool_name, ['controller' => 'Tools', 'action' => 'view', $recipe->tool->id]) : '' ?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE',$langarray) ?></th>
            <td><?=  h(($recipe->recipe_type == 0) ? "FEOL" : (($recipe->recipe_type == 1) ? "BEOL" : "BOTH"))  ?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) ?></th>
            <td><?= h($recipe->recipeid) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->getLangSettings('RECIPE_FIELD_ROUTE_ID',$langarray) ?></th>
            <td><?= h($recipe->routeid) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?></th>
            <td><?= h(($recipe->status == 0) ? "Active" : "Inactive")   ?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->getLangSettings('COMMON_CREATED_DATE',$langarray) ?></th>
            <td><?= h($recipe->created) ?></td>
        </tr>

    </table>
    
    

                </div>
            </div>
        </div>
    </div>
</div>
