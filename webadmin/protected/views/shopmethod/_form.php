<?php
/* @var $this ShopmethodController */
/* @var $model ShopMethod */
/* @var $form CActiveForm */
?>

<div class="content">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'adminForm',
	'htmlOptions'=>array('name'=>'adminForm','class'=>'form-horizontal row-fluid'),
	'enableAjaxValidation'=>false,
)); ?>

	<?php echo $form->errorSummary($model,null,null,array('class'=>'alert alert-danger')); ?>

	<div class="form-group">
		<?php echo $form->labelEx($model,'title',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textField($model,'title',array('class'=>'form-control','placeholder'=>'Tên phương thức thanh toán','size'=>60,'maxlength'=>255)); ?>
        		<?php echo $form->error($model,'title'); ?>
        </div>
	</div>

	<div class="form-group">
		<?php echo $form->labelEx($model,'state',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
               	<div class="make-switch " data-on="success" data-off="danger" data-on-label="<?php echo At::lang('ON'); ?>" data-off-label="<?php echo  At::lang('OFF'); ?>">
		<?php echo $form->checkBox($model,'state'); ?>		</div>
        		<?php echo $form->error($model,'state'); ?>
        </div>
	</div>

	<div class="form-group">
		<?php echo $form->labelEx($model,'content',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
                <?php        $this->widget('ext.ACKEditor.ACKEditor', array(
						'model'=>$model,
						'attribute'=>'content',
			));
         ?>        		<?php echo $form->error($model,'content'); ?>
        </div>
	</div>
<?php 	/*
	<div class="form-group">
		<?php echo $form->labelEx($model,'method_price',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textField($model,'method_price',array('class'=>'form-control','placeholder'=>'Enter method_price')); ?>
        		<?php echo $form->error($model,'method_price'); ?>
        </div>
	</div>

 <div class="form-group">
		<?php echo $form->labelEx($model,'currency',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textField($model,'currency',array('class'=>'form-control','placeholder'=>'Enter currency','size'=>50,'maxlength'=>50)); ?>
        		<?php echo $form->error($model,'currency'); ?>
        </div>
	</div>

	<div class="form-group">
		<?php echo $form->labelEx($model,'ordering',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textField($model,'ordering',array('class'=>'form-control','placeholder'=>'Enter ordering')); ?>
        		<?php echo $form->error($model,'ordering'); ?>
        </div>
	</div>
 */ ?>
	<div class="form-actions row-fluid">
    <div class="span3 visible-desktop"></div>
      <div class="span7 ">
		<a class="btn btn-danger" href="<?php echo $this->createUrl('admin');?>"><i class="fa fa-reply"></i> <?php echo At::lang('Cancel');?></a>
		<?php echo CHtml::submitButton(At::lang('Save'),array('class'=>'btn btn-primary'));?>
        
	</div>
    </div>

<?php $this->endWidget(); ?>

</div><!-- form -->