<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Roles[]|\Cake\Collection\CollectionInterface $role
 */
use Cake\Core\Configure;
?>
  <?php $user = $this->request->session()->read('Auth.User');  ?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
           
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('ROLES_TITLE',$langarray) ?></h5>
                </div>
                <div class="ibox-content">
                   <div class="table-responsive">
                    <table class="footable table table-striped table-bordered table-hover" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                            <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('ROLES',$langarray) ?></th>
                            <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->getLangSettings('COMMON_ACTIONS',$langarray) ?><?= $this->Custom->getLangSettings('COMMON_ACTIONS', $textlangarray) ?></th>
                            </tr>
                        </thead>
                        <tbody>
                        
                        <?php foreach($role as $role):?>
            <tr>
                <td><?php  echo $role['role']; ?></td>
                <td class="actions">
                <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'index-actions', $role['id']],['escape'=>false]) ?>
                  </td>
                
            </tr>
            <?php  endforeach; ?>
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
