<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\LanguageSetting[]|\Cake\Collection\CollectionInterface $languageSettings
 */
use Cake\Core\Configure;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
          <?php $user = $this->request->session()->read('Auth.User');  if(in_array($user_main_role_id,Configure::read('language_access'))): ?>
            <div class="top-buttons pull-left">
            <ul class="no-padding">
            <li class="btn btn-sm btn-white new-button"><i class="fa fa-cogs"></i><?= $this->Html->link(__('Add New Language Text'), ['action' => 'add']) ?></li>
            
            </ul>
           </div>
          <?php endif; ?>
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Language Settings Listing</h5>
                </div>

                <div class="ibox-content">
                    <div class="row">
                        <div class="col-sm-6"> </div>
                        <div class="col-sm-6"><div class="filter-search">
                            <label>                  
                                <input type="text" class="form-control input-sm" id="filter" placeholder ="Search">
                            </label></div>
                        </div>
                    </div>




                <div class="table-responsive tableruler">
                        <table id ="allLanguage" class="footable table table-striped table-bordered table-hover m-t-md pull-left" data-page-size="50" data-filter=#filter>
                           
                                <thead>
                                    <tr>
                                        <th scope="col" data-sort-ignore="true"><?= __('Sr.No') ?></th>
                                        <th scope="col" data-sort-ignore="true"><?= __('Language Variable') ?></th>
                                        <th scope="col" data-sort-ignore="true"><?= __('English Title') ?></th>
                                        <th scope="col" data-sort-ignore="true"><?= __('Japanese Title') ?></th>
                                        <?php if(in_array($user_main_role_id,Configure::read('language_access'))): ?>
                                        <th class="actions" scope="col" data-sort-ignore="true">
                                            <?= $this->Custom->getLangSettings('LANGUAGE_SETTINGS_ACTIONS', $langarray) ?>
                                            <?= $this->Custom->getLangSettings('LANGUAGE_SETTINGS_ACTIONS', $textlangarray) ?>
                                        </th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                   <?php  $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 30) + 1 : 1;
                            $count =  count($languageSettings);
                            if(!empty($count >0 )){
                            foreach ($languageSettings as $languageSettings): ?>
                                <tr>
                                    <td><?= $this->Html->link($i, ['controller' => 'language-settings', 'action' => 'view', $languageSettings->id]) ?></td>
                                    <td><?= h($languageSettings->language_variable) ?></td>
                                    <td><?= h($languageSettings->lang_eng) ?></td>
                                    <td><?= h($languageSettings->lang_jap) ?></td>
                                <?php $user = $this->request->session()->read('Auth.User'); if(in_array($user_main_role_id,Configure::read('language_access'))): ?>
                                    <td class="actions">
                                        <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $languageSettings->id],['escape'=>false]) ?>
    <?php //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete', $languageSettings->id], ['escape'=>false,'confirm' => __('Are you sure you want to delete # {0}?', $languageSettings->id)]) ?>
                                    <?php if(in_array($languageSettings->id, $language_setting_history)){
                                         if($valsCount[$languageSettings->id] > 1){
                                            $latestRecordId = $this->Custom->getLatestHistoryRecordId($languageSettings->id,'language_setting_id','LanguageSettingHistory');
                                            //echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$languageSettings->id,$latestRecordId],['escape'=>false , 'class' => 'history']);
                                    } 
                                        }?>
                                    </td>
                                 <?php endif; ?>
                                </tr>
    <?php $i++;
endforeach; }else{?><tr><td colspan="6">No record found</td></tr>
                           <?php } ?>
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
<?= $this->Html->script('plugins/dataTables/datatables.min.js') ?>
<script>
$(document).ready(function () {
    $('.footable').footable(
                        {'ordering' : false});
    // $('#language_setting_filter').css("float", "right");
    // $('#allLanguage').DataTable(
    //             {"bSort": false, "bPaginate": false, "language": {search: "", searchPlaceholder: "Search..."}, }
    //     );
});    

</script>

