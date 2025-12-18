<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */

use Cake\Routing\Router;

?>

<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>EDIT MESSAGE<small></small></h5>
                </div>
                <div class="ibox-content">
                <div class="row">
                        <?= $this->Form->create(null, ['url'=> Router::url(['controller'=>'users','action'=>'editMessage'],true), 'class' => 'form-horizontal', 'id' => 'saveownerform']) ?>
                        <div class="col-sm-4" style="margin-bottom:5px;">
                            <select class="form-control" name="type" id="type">
                                <option value="1">GWS</option>
                                <option value="2">SWS</option>
                            </select>
                        </div>                        
                </div>
                <div class="row" style="margin-left: 5px;">
                <?php
                            echo $this->Form->control('special_comments', [
                                'class' => 'form-control special_comments summernote', 
                                'label' => false,
                                'type' => 'textarea',
                                'value'=>$sites['view_only_message'],
                                'id' => 'special_comments_1'
                            ]);
                        ?>
                </div>
                <div style="float: right;">
                <?php   echo $this->Form->button($this->Custom->langSettings('COMMON_SUBMIT',$setlanguage) , ['class' => 'btn btn-primary','title' =>  $this->Custom->getLangHelpTextSettings('COMMON_SUBMIT', $setlanguage)]); ?>
                </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
     $(document).ready(function() {
        window.base_url = '<?= $this->Url->build('/', true); ?>';

        $(document).on('change', '#type', function () {
            var type = $(this).val();
            $.ajax({
                url: base_url + "admin/users/getMessage",
                type: 'POST',
                data: { type: type },
                success: function(response) {
                    // Set the response content into Summernote
                    $('.special_comments').summernote('code', response.message);
                },
                error: function() {
                    alert("Error fetching message.");
                }
            });
        });


    $('.special_comments').summernote({
        height: 500,
        //width: 750,
        toolbar: [
            ['font', ['bold', 'italic', 'underline']],
            ['fontname', ['fontname']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link']], 
            ['table', ['table']],
        ],
        callbacks: {
            onPaste: function(e) {
                var clipboardData = e.originalEvent.clipboardData;
                var items = clipboardData.items;

                for (var i = 0; i < items.length; i++) {
                    if (items[i].type.indexOf("text/html") !== -1) {
                        items[i].getAsString(function(str) {
                            var parser = new DOMParser();
                            var doc = parser.parseFromString(str, 'text/html');

                            var styleElements = doc.querySelectorAll('style');
                            styleElements.forEach(el => el.remove());

                            var tableElements = doc.querySelectorAll('table');
                            tableElements.forEach(table => {
                                table.style.borderCollapse = 'collapse'; // Maintain table structure
                            });

                            var tdElements = doc.querySelectorAll('td, th');
                            tdElements.forEach(td => {
                                var hasBorder = td.style.border || 
                                                td.style.borderTop || 
                                                td.style.borderRight || 
                                                td.style.borderBottom || 
                                                td.style.borderLeft;

                                if (!hasBorder) {
                                    td.style.border = '1px solid #ccc'; // Default border
                                }

                                if (!td.style.backgroundColor) {
                                    td.style.padding = '5px';
                                }
                            });

                            var sanitizedHtml = doc.body.innerHTML;

                            $('.special_comments').summernote('pasteHTML', sanitizedHtml);
                        });

                        e.preventDefault();
                    }
                }
            }
        }
    });

    });
</script>