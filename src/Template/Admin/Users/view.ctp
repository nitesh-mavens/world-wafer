<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Recipe $recipe
 */
?>
<div class="wrapper-content-inner">
    <div class="row animated fadeInDown">
    
    <div class="m-t-md">

                           <div class="top-buttons pull-right">
                           <ul>
                           <li class="btn btn-sm btn-white new-button"><i class="fa fa-pencil"></i><?= $this->Html->link(__($this->Custom->langSettings('USER_EDIT_TITLE',$setlanguage)), ['action' => 'edit', $user->id]) ?></li>
                           <li class="btn btn-sm btn-white new-button"><i class="fa fa-trash-o"></i><?= $this->Form->postLink(__($this->Custom->langSettings('USER_VIEW_TITLE_DELETE',$setlanguage)), ['action' => 'delete', $user->id], ['confirm' => __('Are you sure you want to delete # {0}?', $user->id)]) ?></li>
                           <li class="btn btn-sm btn-white new-button"><i class="fa fa-list"></i><?= $this->Html->link(__($this->Custom->langSettings('USER_VIEW_TITLE_LISTING',$setlanguage)), ['action' => 'index']) ?></li>
                           <li class="btn btn-sm btn-white new-button"><i class="fa fa-wrench"></i><?= $this->Html->link(__($this->Custom->langSettings('USER_VIEW_TITLE_ADD',$setlanguage)), ['action' => 'add']) ?></li>
                           </ul>
                          
                          
                                 
                                    </div>

                                   



                                </div>
    
   
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h3><?=  h($user->first_name).' '.h($user->last_name) ?></h3>
                    
                </div>
                <div class="ibox-content">
                    
    
    <table class="table">
        <tr>
            <th scope="row"><?= $this->Custom->langSettings('USER_FIELD_PHONE',$setlanguage) ?></th>
            <td><?= h($user->phone) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->langSettings('USER_FIELD_EMAIL',$setlanguage) ?></th>
            <td><?= $user->email?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->langSettings('USER_FIELD_FIRST',$setlanguage) ?></th>
            <td><?= $user->first_name?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->langSettings('USER_FIELD_LAST',$setlanguage) ?></th>
            <td><?= h($user->last_name) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->langSettings('USER_FIELD_USER_ROLE',$setlanguage) ?></th>
            <td><?= h($this->Custom->modify($user->user_role->role)) ?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?></th>
            <td><?= h(($user->status == 0) ? "Active" : "Inactive")   ?></td>
        </tr>
        <tr>
            <th scope="row"><?= $this->Custom->langSettings('USER_FIELD_SIVIEW',$setlanguage) ?></th>
            <td><?= h($user->siview_userid) ?></td>
        </tr>
    </table>
    
    

                </div>
            </div>
        </div>
    </div>
</div>

