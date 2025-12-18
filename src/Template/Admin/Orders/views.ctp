<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 */
use Cake\Core\Configure;

$user = $this->request->session()->read('Auth.User');
$mta_stat = Configure::read('mta_status');
$lotid_stat = Configure::read('lotid_status');
$classification_stat = Configure::read('classification_status');
$shipping_stat = Configure::read('shipping_status');
$siteurl = $this->Custom->siteurl();
$reg = '';

?>

<style>
    .none{display: none;}
    .classificationright{float:right}
</style>
<div class="wrapper">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Order Views</h5>
                </div>
                <div class="ibox-content">
					<div class="table-responsive">
                    <table class="footable table table-striped table-bordered table-hover" data-page-size="20" data-filter=#filter>
                        <thead>
                            <tr>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('USER_FIELD_FIRST',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('USER_FIELD_LAST',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= __($this->Custom->getLangSettings('USER_FIELD_EMAIL',$langarray)) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= 'Date' ?></th>
                                <!--th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->getLangSettings('COMMON_ACTIONS',$langarray) ?><?= $this->Custom->getLangSettings('COMMON_ACTIONS', $textlangarray) ?></th-->
                            </tr>
                        </thead>
                        <tbody>
                        <?php 
                            $count =  count($order_views);
                            if(!empty($count > 0 )){
                                foreach($order_views as $orderviews){
                                        //pr($orderviews);
                                        ?>
                                            <tr>
                                                <td><?= $orderviews['user']['first_name']?></td>
                                                <td><?= $orderviews['user']['last_name']?></td>
                                                <td><?= $orderviews['user']['email']?></td>
                                                <td><?= $orderviews['created']?></td>
                                                <!--td class="actions"></td-->
                                            </tr>
                                        <?php 
                                }
                            }else{?>
                            <tr><td colspan="6">No record found</td></tr>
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
