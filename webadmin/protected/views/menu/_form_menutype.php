<div class="content">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'adminForm',
	'htmlOptions'=>array('name'=>'adminForm','class'=>'form-horizontal row-fluid'),
	'enableAjaxValidation'=>false,
)); ?>

	

	<?php echo $form->errorSummary($model); ?>

	
	<div class="form-group">
		<?php echo $form->labelEx($model,'title',array('class'=>'col-sm-3 control-label')); ?>
		<div class="col-sm-7">
		<?php echo $form->textField($model,'title',array('class'=>'form-control')); ?>
		<?php echo $form->error($model,'title'); ?>
        </div>
	</div>

<div class="form-group">
		<?php echo $form->labelEx($model,'menutype',array('class'=>'col-sm-3 control-label')); ?>
		<div class="col-sm-7">
		<?php echo $form->textField($model,'menutype',array('class'=>'form-control')); ?>
		<?php echo $form->error($model,'menutype'); ?>
        </div>
	</div>

	<div class="form-group">
     <div class="col-sm-offset-3 col-sm-9">
		<?php echo CHtml::submitButton(At::lang('Save'),array('class'=>'btn btn-primary'));?>
        <a class="btn btn-danger" href="<?php echo $this->createUrl('menu/menutype');?>"><?php echo At::lang('Cancel');?></a>
	</div>
    </div>

<?php $this->endWidget(); ?>
</div>