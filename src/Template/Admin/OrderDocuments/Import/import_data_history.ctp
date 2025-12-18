<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Site $site
 */

 $html = $this->Custom->import_log_grid(
     'order_documents',
     [
         'controller'=>'OrderDocuments',
         'action' => 'viewDataImportHistory'
     ],
     [
         'sr_no' => $this->Custom->getLangSettings('COMMON_SR_NO',$langarray),
         'sheet_name' => $this->Custom->getLangSettings('SHEET_NAME',$langarray),
         'uploaded_at' => $this->Custom->getLangSettings('UPLOADED_AT',$langarray),
         'actions' => $this->Custom->getLangSettings('COMMON_ACTIONS',$langarray)
     ],0
    );
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">

        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                <h5><?= $this->Custom->getLangSettings('IMPORT_HISTORY',$langarray) ?></h5>
                </div>
                <div class="ibox-content">
                    <?=$html;?>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
   $(document).on('click','.rollbackbtn',function(){
      var id = $(this).attr("data-id");
      var modulee = $(this).attr("data-mod");
      var link = $(this).attr("data-link");
        $.ajax({
            type: "POST",
            url: base_url + "admin/OrderDocuments/checkRollback/"+id,
            data: "module="+modulee,
            dataType: 'json',
            success: function(data)
            {
                if(data.msg == "exist")
                {   
                swal({
                    text: "Rolling back this data will disable all the imports done after this.Are you sure you want to rollback?",
                    icon: "info",
                    buttons: true,
                })
                .then(function(willChange){
                    // $('table > tbody  > tr').each(function() { 
                    // var self = $(this);
                    // var dataid =  self.find("td:eq(2)").attr("data-id");
                    // if(dataid > id) {
                    //     console.log("ji");
                   // var link = self.find("td:eq(2)").attr("data-link");
                    console.log(link);
                    // }
                    // });
                    if(willChange) {
                        window.location.href = link; 
                    }

                });
                
                }
                else {
                    swal({
                    text: "Are you sure you want to rollback?",
                    icon: "info",
                    buttons: true,
                    })
                    .then(function(willChange){
                        if(willChange) {
                        window.location.href = link; 
                        }

                    });
                }
            }
        })
    });

</script>
