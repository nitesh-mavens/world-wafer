<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\LanguageSetting $languageSetting
 */
?>
<div class="wrapper-content-inner">
    <div class="row animated fadeInDown">
    
    <div class="m-t-md">

                           <div class="top-buttons pull-right">
                           <ul>
                           <li class="btn btn-sm btn-white new-button"><i class="fa fa-pencil"></i><?= $this->Html->link(__('Edit Language Settings'), ['action' => 'edit', $languageSetting->id]) ?></li>
                           <!--li class="btn btn-sm btn-white new-button"><i class="fa fa-trash-o"></i><?= $this->Form->postLink(__('Delete Language Settings'), ['action' => 'delete', $languageSetting->id], ['confirm' => __('Are you sure you want to delete # {0}?', $languageSetting->id)]) ?></li-->
                           <li class="btn btn-sm btn-white new-button"><i class="fa fa-list"></i><?= $this->Html->link(__('List Language Settings'), ['action' => 'index']) ?></li>
                           <li class="btn btn-sm btn-white new-button"><i class="fa fa-wrench"></i><?= $this->Html->link(__('New Language Settings'), ['action' => 'add']) ?></li>
                           </ul>
                          
                          
                                 
                                    </div>

                                   



                                </div>
    
   
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h3><?=  h($languageSetting->language_variable) ?></h3>
                    
                </div>
                <div class="ibox-content">
                    
    
    <table class="table">
        <tr>
            <th scope="row"><?= __('Language Variable') ?></th>
            <td><?= h($languageSetting->language_variable) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= __('English Language') ?></th>
            <td><?= h($languageSetting->lang_eng)   ?></td>
        </tr>
        <tr>
        <th scope="row"><?= __('Japanese Language') ?></th>
        <td><?= h($languageSetting->lang_jap) ?></td>
        </tr>
    </table>
    
    

                </div>
            </div>
        </div>
    </div>
</div>

