<?php
/* @var $this ShopproductController */
/* @var $model ShopProduct */

$this->breadcrumbs=array(
	'Shop Products'=>array('admin'),
	'Create',
);

$this->menu=array(
	array('label'=>'Manage ShopProduct', 'url'=>array('admin')),
);
?>
<?php 
At::cs()->registerCssFile(ROOT_URL.'/media/jqueryUpload/css/jquery.fileupload.css');
?>
<script src="<?php echo ROOT_URL.'/media/jqueryUpload/'; ?>js/tmpl.min.js"></script>
<script src="<?php echo ROOT_URL.'/media/jqueryUpload/'; ?>js/load-image.all.min.js"></script>
<script src="<?php echo ROOT_URL.'/media/jqueryUpload/'; ?>js/canvas-to-blob.min.js"></script>
<script src="<?php echo ROOT_URL.'/media/jqueryUpload/'; ?>js/jquery.iframe-transport.js"></script>
<script src="<?php echo ROOT_URL.'/media/jqueryUpload/'; ?>js/jquery.fileupload.js"></script>
<script src="<?php echo ROOT_URL.'/media/jqueryUpload/'; ?>js/jquery.fileupload-process.js"></script>
<script src="<?php echo ROOT_URL.'/media/jqueryUpload/'; ?>js/jquery.fileupload-image.js"></script>
<script src="<?php echo ROOT_URL.'/media/jqueryUpload/'; ?>js/jquery.fileupload-validate.js"></script>
<script src="<?php echo ROOT_URL.'/media/jqueryUpload/'; ?>js/jquery.fileupload-ui.js"></script>
<div class="row">
    <div class="col-md-12">
        <div class="box border">
            <div class="box-title">
                <h4><i class="fa fa-bars"></i> <?php echo $this->pageTitle; ?></h4>
            </div>
            <div class="box-body">
                <div class="divide-20"></div>
                <div class="boxeruplaodmulti">
        	<br/>
            <div class="uploadboxer">
            	<div id="fileupload" >
                      <div class="fileupload-buttonbar">
                        <div class="fileupload-buttons">
                        	<a href="<?php echo At::url('shopproduct/exportimage'); ?>" class="btn btn-pink">Xuất DS file ảnh</a> 
                            <span class="fileinput-button  btn btn-success">
                                <span>Chọn ảnh sản phẩm...</span>
                                <input type="file" name="files[]" multiple>
                            </span>
                            <button type="submit" class="btn btn-primary green start">
                                <i class="fa fa-upload"></i> 
                                <span>Start upload</span>
                            </button>
                            <button type="reset" class="btn btn-warning red cancel">
                                <i class="fa fa-ban-circle"></i>
                                <span>Cancel upload</span>
                            </button>
                            <span class="fileupload-process"></span>
                        </div>
                        <div class="fileupload-progress fade" style="display:none">
                            <div class="progress" role="progressbar" aria-valuemin="0" aria-valuemax="100"></div>
                            <div class="progress-extended">&nbsp;</div>
                        </div>
                    </div>
                    <table role="presentation" class="table table-hover">
                        <tbody class="files"></tbody>
                    </table>
                   
                    </div>
            </div>
        </div>
                
            </div>
        </div>
    </div>
</div>
<script id="template-upload" type="text/x-tmpl">
{% for (var i=0, file; file=o.files[i]; i++) { %}
    <tr class="template-upload fade">
        <td>
            <span class="preview"></span>
        </td>
        <td>
            <p class="size">Processing...</p>
            <div class="progress progress-striped progress-success active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><div class="bar progress-bar progress-bar-success" style="width:0%;"></div></div>
        </td>
        <td>
            {% if (!i && !o.options.autoUpload) { %}
                <button class="btn btn-primary start" disabled>
                    <i class="fa fa-upload"></i>
                    <span>Start</span>
                </button>
            {% } %}
            {% if (!i) { %}
                <button class="btn btn-danger cancel">
                    <i class="fa fa-ban-circle"></i>
                    <span>Cancel</span>
                </button>
            {% } %}
        </td>
    </tr>
{% } %}
</script>
<script id="template-download" type="text/x-tmpl">
{% for (var i=0, file; file=o.files[i]; i++) { %}
    <tr class="template-download fade">
        <td>
            <span class="preview">
			 <img src="<?php echo ROOT_URL; ?>data/{%=file.image%}" width="64" height="64" />
			</span>
        </td>
        <td>
            <span class="size">{%=o.formatFileSize(file.size)%}</span>
        </td>
        <td>
            {% if (file.msg) { %}
                <div class="text-info">{%=file.msg%}</div>
            {% } %}
        </td>
    </tr>
{% } %}
</script>
<script>
$(function () {
    'use strict';
     $('#fileupload').fileupload({
        url: '<?php echo At::url('shopproduct/upfileshareimg'); ?>',
        dataType: 'json',
        autoUpload: false,
        acceptFileTypes: /(\.|\/)(gif|jpe?g|png)$/i,
        maxFileSize: 10000000,
		paramName: 'file',
        previewMaxWidth: 64,
        previewMaxHeight: 64,
        previewCrop: true,
		sequentialUploads: 1
    }).on('fileuploadadd', function (e, data) {
		
    }).on('fileuploadprocessalways', function (e, data) {
       
    }).on('fileuploadprogressall', function (e, data) {
        
    }).on('fileuploaddone', function (e, data) {
        $.each(data.result.files, function (index, file) {
			 if(file.image){
				
			 }
		 });
    }).on('fileuploadfail', function (e, data) {
        
    }).prop('disabled', !$.support.fileInput).parent().addClass($.support.fileInput ? undefined : 'disabled');
});

function removefile(id){
   if(confirm("Ảnh này sẽ được xóa khỏi hệ thống và không thể khôi phục lại được")){
	   $.ajax({ url:"<?php echo Yii::app()->createUrl('shopproduct/removeimage'); ?>", type:"POST", dataType:"JSON", data:{id:id}, success: function(data){
		   $('#imageattachid_'+id).remove();
		   }
	   });
	   
   }
}
function deleteChildProduct(id){
	if(confirm("Bạn có chắc xóa sản phẩm con này")){
		jQuery.ajax({
		   type: "POST",
		   url: "<?php echo Yii::app()->createUrl('shopproduct/removechildproduct'); ?>",
		   data:{id:id},
		   success: function(data){
			$("#trchildid_"+id).remove();
		   }
		 });
	}
}

</script>