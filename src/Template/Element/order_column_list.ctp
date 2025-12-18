<div class="row">
    <div class="col-lg-12">
       <div class="ibox float-e-margins">
            <div class="ibox-content">
                <div class="table-responsive">
                    <?= $this->Form->create(null,['class'=>'form-horizontal']) ?>
                    <table class="footable table table-striped table-bordered table-hover" data-filter=#filter>
                        <thead></thead>
                        <tbody>
                            <?php foreach(PERMISSION_ARRAY as $key=>$value):?>
                                <tr>
                                    <td></td>
                                    <td><input type="checkbox" value="" name=""/></td>
                                </tr>
                            <?php endforeach;?>
                        </tbody>
                    </table>
                    <div class="text-right m-t-sm">
                        <?php echo $this->Html->link($this->Custom->langSettings('COMMON_CANCEL',$setlanguage), array('action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('COMMON_CANCEL', $setlanguage)));?>
                        <?php echo $this->Form->button($this->Custom->langSettings('UPDATE_MANAGE_PERMISSION_BUTTON',$setlanguage), ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangHelpTextSettings('UPDATE_MANAGE_PERMISSION_BUTTON', $setlanguage)]); ?>
                    </div>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div>