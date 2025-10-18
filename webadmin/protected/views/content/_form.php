<?php
/* @var $this ContentController */
/* @var $model Content */
/* @var $form CActiveForm */
Yii::app()->clientScript->registerScriptFile(BASE_URL.'/ckfinder/ckfinder.js');
Yii::app()->clientScript->registerScriptFile(ROOT_URL.'media/js/ajaxupload.js');
?>
<script type="text/javascript">
function SetFileField( field, fileUrl )
{
 document.getElementById( field ).value = fileUrl ;
}
function BrowseServer(field)
{
  CKFinder.popup( '../../', null, null, function(url) {SetFileField(field, url)} ) ;
}
</script>
<!-- SAMPLE BOX CONFIGURATION MODAL FORM-->
			<div class="modal fade" id="addnewcategory" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
				<div class="modal-dialog">
				  <div class="modal-content">
                  <form name="addnewcategory">
					<div class="modal-header">
					  <h4 class="modal-title"><?php echo At::lang('Add new category'); ?></h4>
					</div>
					<div class="modal-body">
					  <div class="form-group">
						  <label class="col-sm-3 control-label" for="newcategoryname"><?php echo At::lang('New category name'); ?></label>
                          <div class="col-sm-8">
                          <input type="text" name="category_name" id="newcategoryname" class="form-control" value="" placeholder="<?php echo At::lang('Enter category name'); ?>" />
                          </div>
                      </div>
					</div>
					<div class="modal-footer">
					  <button type="button" class="btn btn-danger btn-red" id="canceladdnew"><i class="fa fa-times"></i> <?php echo At::lang('Close'); ?></button>
                      <?php
$ajax['dataType'] = 'json';
$ajax['beforeSend']='js:function(e){
	if($("#newcategoryname").val()=="")
	{
		$("#newcategoryname").focus();
		alert("'.At::lang('Please enter new category name').'");
		return false;
	}
}';
$ajax['success']='js:function(data){
	if(data.error==0){
		$("#Content_catid").html(data.html).focus();
		$("#addnewcategory").modal("hide");
	}else{
		alert(data.html);
		return false;
	}
}';
					   echo CHtml::ajaxSubmitButton(At::lang('Save'),Yii::app()->createUrl('categories/addnew'),$ajax,array('class'=>'btn btn-info')); ?>
					</div>
                    </form>
				  </div>
				</div>
			  </div>
			<!-- /SAMPLE BOX CONFIGURATION MODAL FORM-->
<div class="widget-content nopadding">
<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'adminForm',
	'htmlOptions'=>array('name'=>'adminForm','class'=>'form-horizontal row-fluid'),
	'enableAjaxValidation'=>false,
)); ?>
	<?php $error =  $form->errorSummary($model); ?>
    	<?php  if($error): ?>
    <div class="alert alert-error alert-block">
        <a class="close" data-dismiss="alert" href="#">×</a>
        <?php  echo $error; ?>        
	</div>
	<?php  endif; ?>   
      
    <div class="form-group">
		<?php echo $form->labelEx($model,'title',array('class'=>'col-sm-2 control-label')); ?>
		<div class="col-sm-9">
		<?php echo $form->textField($model,'title',array('class'=>'form-control','size'=>60,'maxlength'=>255,'placeholder'=>At::lang('Enter title'))); ?>
		<?php echo $form->error($model,'title'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'alias',array('class'=>'col-sm-2 control-label')); ?>
		<div class="col-sm-9">
		<?php echo $form->textField($model,'alias',array('class'=>'form-control','size'=>60,'maxlength'=>255,'placeholder'=>At::lang('Enter alias'))); ?>
		<?php echo $form->error($model,'alias'); ?>
        </div>
	</div>
	<div class="form-group">
		<?php echo $form->labelEx($model,'catid',array('class'=>'control-label col-sm-2')); ?>
		<div class="col-sm-4">   
        <?php 
		$categorys = CMap::mergeArray(Categories::getOptions(),array('addnew'=>At::lang('=> Add new category')));
Yii::app()->clientScript->registerScript('scriptaddmorecategory','
Trananh.addNewCategory=function(t){
	if(t.value=="addnew"){
	 	$("#addnewcategory").modal("show");
		$("#Content_catid").val(0);
		$("#newcategoryname").focus();
		
	}
};
$("#canceladdnew").click(function(){
	$("#addnewcategory").modal("hide");
	$("#Content_catid").val(0);
});
',CClientScript::POS_END);	
		 ?>
		<?php echo $form->dropdownList($model,'catid',$categorys,array('class'=>'form-control','onchange'=>'Trananh.addNewCategory(this);')); ?>
		<?php echo $form->error($model,'catid'); ?>
        </div>
	</div>
    
    <div class="form-group">
		<?php echo $form->labelEx($model,'state',array('class'=>'control-label col-sm-2')); ?>
		<div class="col-sm-4">
		<?php //echo $form->dropdownList($model,'state',Helper::Published(),array('class'=>'form-control')); ?>
        <div class="make-switch " data-on="success" data-off="danger" data-on-label="<?php echo At::lang('ON'); ?>" data-off-label="<?php echo At::lang('OFF'); ?>">
		<?php echo $form->checkBox($model,'state'); ?>
		</div>
		<?php echo $form->error($model,'state'); ?>
        </div>
	</div>
    
    <div class="form-group">
		<?php echo $form->labelEx($model,'featured',array('class'=>'control-label col-sm-2')); ?>
		<div class="col-sm-4">
		<?php //echo $form->dropdownList($model,'featured',Helper::State(),array('class'=>'form-control')); ?>
        <div class="make-switch " data-on="success" data-off="danger" data-on-label="<?php echo At::lang('Yes'); ?>" data-off-label="<?php echo At::lang('No'); ?>">
		<?php echo $form->checkBox($model,'featured'); ?>
		</div>
		<?php echo $form->error($model,'featured'); ?>
        </div>
	</div>
     <div class="form-group">
		<?php echo $form->labelEx($model,'images',array('class'=>'control-label col-sm-2')); ?>
		<div class="col-sm-9">
        	<div class="row">
            	<div class="col-xs-6">
		<?php echo $form->textField($model,'images',array('class'=>'form-control')); ?>
        		</div>
                <div class="col-xs-2">
                <a onClick="BrowseServer('<?php echo CHtml::activeId($model,'images'); ?>');" class="btn btn-info"><?php echo At::lang('Select image','Content'); ?></a>
        		</div>
	        </div>
		<?php echo $form->error($model,'images'); ?>
        </div>
	</div>
    
    <div class="form-group">
		<?php echo $form->labelEx($model,'introtext',array('class'=>'control-label col-sm-2')); ?>
		<div class="col-sm-9">
        <?php echo $form->textArea($model,'introtext',array('class'=>'form-control','rows'=>3, 'cols'=>50,'placeholder'=>At::lang('Enter introtext'))); ?>
		<?php echo $form->error($model,'introtext'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'fulltext',array('class'=>'control-label col-sm-2')); ?>
		<div class="col-sm-9">
		<?php 
			$this->widget('ext.ACKEditor.ACKEditor', array(
						'model'=>$model,
						'attribute'=>'fulltext',
			)); 
		?>
		<?php echo $form->error($model,'fulltext'); ?>
			<div class="admediaeditor" style="padding-top: 5px;">
				<a id="uploadimage"  class="btn btn-success">Tải nhiều ảnh <i class="fa fa-picture-o"></i></a>
			
			</div>
			<div id="status_upload"></div>
        </div>
	</div>
	
	<div class="form-group">
		<?php echo $form->labelEx($model,'metakey',array('class'=>'control-label col-sm-2')); ?>
		<div class="col-sm-9">
		<?php echo $form->textArea($model,'metakey',array('class'=>'form-control','rows'=>3, 'cols'=>50,'placeholder'=>At::lang('Enter keyword SEO'))); ?>
		<?php echo $form->error($model,'metakey'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'metadesc',array('class'=>'control-label col-sm-2')); ?>
		<div class="col-sm-9">
		<?php echo $form->textArea($model,'metadesc',array('class'=>'form-control','rows'=>3, 'cols'=>50,'placeholder'=>At::lang('Enter description keyword SEO'))); ?>
		<?php echo $form->error($model,'metadesc'); ?>
        </div>
	</div>
    
    <div class="form-group">
		<?php echo $form->labelEx($model,'tags',array('class'=>'control-label col-sm-2')); ?>
		<div class="col-sm-9">
		<?php //echo $form->textField($model,'tags',array('class'=>'span8','size'=>60,'maxlength'=>128)); ?>
         <?php $this->widget('CAutoComplete', array(
			'model'=>$model,
			'attribute'=>'tags',
			'url'=>array('suggestTags'),
			'multiple'=>true,
			'htmlOptions'=>array('class'=>'form-control','placeholder'=>At::lang('Enter tag SEO: tag1, tag2, tag3, ..')),
		)); ?>
        <p class="hint"><?php echo Yii::t('admin','Please separate different tags with commas.');?></p>
		<?php echo $form->error($model,'tags'); ?>
        </div>
	</div>
    <div class="form-group">
    	<label class="control-label col-sm-2"><?php echo At::lang('Category Order','Content'); ?></label>
        <div class="col-sm-9">
        <?php 
		$orthers = $model->categories;
		 ?>
        	<a onClick="$('.showordercatgory').toggle();" class="btn btn-yellow btn-icon input-block-level"><i class="fa fa-download"></i> <?php echo At::lang('Select Order category','Content'); ?> <span class="label label-right label-success"><?php echo count($orthers); ?></span></a>
        	<div class="showordercatgory" style="display:none;">
        	<?php echo CHtml::checkBoxList('catidorder',$orthers,Categories::getOptions(),array()); ?>
            </div>
        </div>
    </div>
    <div class="form-group">
    	<label class="control-label col-sm-2"><?php echo At::lang('Params','Content'); ?></label>
        <div class="col-sm-9">
        	<a onClick="$('.showparams').toggle();" class="btn btn-info btn-icon input-block-level"><i class="fa fa-bell"></i> <?php echo At::lang('Configuration Params','Content'); ?></a>
        	<div class="showparams" style="display:none;">
            	<label><input type="checkbox" name="params['showtags']"  /> Show Tag & Keyword</label>
                <label><input type="checkbox" name="params['article_comment']"/> Bình luận bài viết</label>
            </div>
        </div>
    </div>
    
	<div class="form-actions row-fluid">
    <div class="span3 visible-desktop"></div>
      <div class="span7 ">
      	<a class="btn btn-danger" href="<?php echo $this->createUrl('admin');?>"><i class="fa fa-reply"></i> <?php echo At::lang('Cancel');?></a>
		<?php echo CHtml::submitButton(At::lang('Save'),array('class'=>'btn btn-primary'));?>
        
	</div>
    </div>
<?php $this->endWidget(); ?>
</div>
<script type="text/javascript">
$(function(){
  var btnUpload=jQuery('#uploadimage');
  var status=jQuery('#status_upload');
  new AjaxUpload(btnUpload, {
	  action: '<?php echo Yii::app()->createUrl('content/upload',array('id'=>($model->id)?$model->id:0));?>',
	  name: 'uploadfile',
	  onSubmit: function(file, ext){
		   if (! (ext && /^(jpg|png|jpeg|gif|)$/.test(ext))){ 
			  // extension is not allowed 
			  status.text('Chỉ được tải ảnh JPG, PNG or GIF (^ _ ^)');
			  alert('Chỉ được upload file ảnh dạng JPG, PNG or GIF');
			  return false;
		  }
		  status.text('Quá trình tải ảnh lên web...');
	  },
	  onComplete: function(file, response){
		 
		  status.text('');
		  ckeditorAddHtml(response);
	  }
  });
});
function ckeditorAddHtml(html){
	
	CKEDITOR.instances.<?php echo CHtml::activeId($model,'fulltext'); ?>.insertHtml(html);
}
</script>