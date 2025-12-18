<?php 
use Cake\Core\Configure;
use Cake\Routing\Router;
?>
<div id="redoOrderInfoModal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Redo Order Info</h4>
            </div>
            <div class="modal-body">
                <div class="modal-container">                    
                    <div class="tab-content col-md-12">
                        <div class="row">
                            <div class="table-responsive">
                                <table id = "searchHistoryTable" class="table table-striped">
                                <thead>
                                <tr>
                                    <th>Order Info</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                
                                <tr>
                                <td class = 'request_id'></td>
                                <td class = 'view_link'></td></tr>
                                <tr><td class = 'site'></td></tr>
                                <tr><td class = 'title'></td></tr>
                                <tr><td class = 'wafer_count'></td></tr>
                                <tr><td class = 'requestor'></td></tr>
                                <tr><td class = 'engineer'></td></tr>
                               
                                </tbody>
                                </table>
                            </div>
                        </div>
                    </div><!-- tab content --> 
               </div><!-- end of container -->
            </div>
        </div>
    </div>
</div>
