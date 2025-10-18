<?php
Yii::app()->clientScript->registerScriptFile(BASE_URL.'/ckfinder/ckfinder.js');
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
<div class="content">
<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'adminForm',
	'htmlOptions'=>array('name'=>'adminForm','class'=>'form-horizontal row-fluid'),
	'enableAjaxValidation'=>false,
)); ?>
	<?php echo $form->errorSummary($model,null,null,array('class'=>'alert alert-danger')); ?>
	<div class="form-group">
		<?php echo $form->labelEx($model,'banner_id',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->dropdownList($model,'banner_id',Banners::getOptions(),array('class'=>'form-control','placeholder'=>'Enter banner_id')); ?>
        		<?php echo $form->error($model,'banner_id'); ?>
        </div>
	</div>
	<div class="form-group">
		<?php echo $form->labelEx($model,'title',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textField($model,'title',array('class'=>'form-control','placeholder'=>'Tên banner','size'=>60,'maxlength'=>255)); ?>
        		<?php echo $form->error($model,'title'); ?>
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
		<?php echo $form->labelEx($model,'image',array('class'=>'control-label col-sm-2')); ?>
		<div class="col-sm-9">
        	<div class="row">
            	<div class="col-xs-6">
		<?php echo $form->textField($model,'image',array('class'=>'form-control','placeholder'=>'Nhập ảnh lớn')); ?>
        		</div>
                <div class="col-xs-2">
                <a onClick="BrowseServer('<?php echo CHtml::activeId($model,'image'); ?>');" class="btn btn-info"><?php echo At::lang('Select image','Content'); ?></a>
        		</div>
	        </div>
		<?php echo $form->error($model,'image'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'image_thumb',array('class'=>'control-label col-sm-2')); ?>
		<div class="col-sm-9">
        	<div class="row">
            	<div class="col-xs-6">
		<?php echo $form->textField($model,'image_thumb',array('class'=>'form-control','placeholder'=>'Nhập ảnh nhỏ')); ?>
        		</div>
                <div class="col-xs-2">
                <a onClick="BrowseServer('<?php echo CHtml::activeId($model,'image_thumb'); ?>');" class="btn btn-info"><?php echo At::lang('Select image','Content'); ?></a>
        		</div>
	        </div>
		<?php echo $form->error($model,'image_thumb'); ?>
        </div>
	</div>
	<div class="form-group">
		<?php echo $form->labelEx($model,'link',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textField($model,'link',array('class'=>'form-control','placeholder'=>'Enter link','size'=>60,'maxlength'=>255)); ?>
        		<?php echo $form->error($model,'link'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'introtext',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textArea($model,'introtext',array('class'=>'form-control','rows'=>2,'placeholder'=>'Đoạn giới thiệu')); ?>
        		<?php echo $form->error($model,'introtext'); ?>
        </div>
	</div>
	<div class="form-actions">
      <div class="text-center ">
		<a class="btn btn-danger" href="<?php echo $this->createUrl('admin');?>"><i class="fa fa-reply"></i> <?php echo At::lang('Cancel');?></a>
		<?php echo CHtml::submitButton(At::lang('Save'),array('class'=>'btn btn-primary'));?>
        
	</div>
    </div>
<?php $this->endWidget(); ?>
</div><!-- form -->