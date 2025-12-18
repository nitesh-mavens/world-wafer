<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Site[]|\Cake\Collection\CollectionInterface $sites
 */
?>

<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
          <!--  <div class="top-buttons pull-left">
            <ul class="no-padding">
            <li class="btn btn-sm btn-white new-button"><i class="fa fa-cogs"></i><?= $this->Html->link(__($this->Custom->langSettings('SITE_TITLE_ADD_UNIT',$setlanguage)), ['action' => 'add']) ?></li>
            </ul>
           </div> -->
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('TAGS_LISTING',$setlanguage) ?></h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">

                       <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
                            <div class="row margin-bottom zero-padding">
                                <div class="col-md-4"> 
                                    <?php
                                        if(isset($searchedwafersiteid)){
                                            $searchedwafersiteid =  $searchedwafersiteid;
                                        } else {
                                            $searchedwafersiteid =  '';
                                        }
                                    ?> 
                                    <?php echo $this->Form->control('site_id', ['required'=>false,'multiple' => 'multiple','options'=>$sites,'class' => 'chosen-select sites' ,'value' => $searchedwafersiteid, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                                </div>
                                <div class="col-lg-2 col-md-9 text-right top-margin">
                                    <?php echo $this->Form->button($this->Custom->langSettings('TOOL_LISTING_SEARCH_BUTTON',$setlanguage), ['class'=>"btn btn-primary" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangHelpTextSettings('TOOL_LISTING_SEARCH_BUTTON', $setlanguage)]); ?>
                                    <?php echo $this->Html->link($this->Custom->langSettings('TOOL_LISTING_CLEAR_SEARCH_BUTTON',$setlanguage), array('controller' => 'tags', 'action' => 'index','?'  => ['site_id' => '']), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('TOOL_LISTING_CLEAR_SEARCH_BUTTON', $setlanguage))); ?>
                                </div>
                            </div>
                        <?= $this->Form->end() ?>
           
                    <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('TAG_NAME',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('TAG_FIELD_DESCRIPTION',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('SITE_FIELD_NAME',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->langSettings('SITE_ACTIONS',$setlanguage) ?><?= $this->Custom->langtextSettings('SITE_ACTIONS', $setlanguage) ?></th>
                            </tr>
                        </thead>
                        <tbody>
         <?php   $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
         $count =  count($tags);
         if(!empty($count >0 )){
          foreach ($tags as $tag): ?>
            <tr>
                <td><?= h($tag->tag_name) ?></td>
                <td><?= h($tag->description) ?></td>
                <td><?= h($tag->site->site_name) ?></td>
                
                <?php /*<td><?= h(($site->status == 1) ? "Inactive" : (($site->status == 0) ? "Active" : "Suggested")) ?></td>*/ ?>
                <td class="actions">
                    <?php //$this->Html->link(__('View'), ['action' => 'view', $department->id]) ?>
                    <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $tag->id],['escape'=>false]) ?>
              
                    <?php if($view_only != 2){  echo $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'site_delete','id' => $tag->id]); } ?>
              
              <?php  if(in_array($tag->id, $tag_history)){
                
                        if($valsCount[$tag->id] > 1){
                            $latestRecordId = $this->Custom->getLatestHistoryRecordId($tag->id,'tag_id','TagHistory');
                            echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$tag->id,$latestRecordId],['escape'=>false , 'class' => 'history']); 
                        }
                    }?>
                </td>
            </tr>
            <?php $i++; 
            endforeach; }else{?><tr><td colspan="11">No record found</td></tr><?php } ?>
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
<script>
    $(document).ready(function () {
        $('.footable').footable({'ordering' : false});
        //$('.footable2').footable();
        $(".site_delete").on("click",function(e){
            e.preventDefault();
            var site_id = $(this).attr("id");
            swal({
                text: "Are you sure you want to delete ?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $(this).parents("tr").remove();
                    $.ajax({
                        type: "post",
                        url: base_url + "/admin/tags/delete/" + site_id,
                        //data: 'recipeArray=' + recipeArray,
                        success: function (data) {
                            location.reload();
                        }
                    });
                } 
            });
        }) 
    });
</script>
