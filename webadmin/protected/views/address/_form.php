<?php
/* @var $this AddressController */
/* @var $model Address */
/* @var $form CActiveForm */
?>

<div class="content">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'adminForm',
	'htmlOptions'=>array('name'=>'adminForm','class'=>'form-horizontal row-fluid'),
	'enableAjaxValidation'=>false,
)); ?>

	<?php echo $form->errorSummary($model); ?>

	<div class="form-group">
		<?php echo $form->labelEx($model,'code',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-4">
        		<?php echo $form->textField($model,'code',array('class'=>'form-control')); ?>
        		<?php echo $form->error($model,'code'); ?>
        </div>
	</div>

	<div class="form-group">
		<?php echo $form->labelEx($model,'name',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-4">
        		<?php echo $form->textField($model,'name',array('class'=>'form-control','size'=>60,'maxlength'=>100)); ?>
        		<?php echo $form->error($model,'name'); ?>
        </div>
	</div>

	<div class="form-group">
		<?php echo $form->labelEx($model,'alias',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-4">
        		<?php echo $form->textField($model,'alias',array('class'=>'form-control','size'=>60,'maxlength'=>100)); ?>
        		<?php echo $form->error($model,'alias'); ?>
        </div>
	</div>

	<div class="form-group">
		<?php echo $form->labelEx($model,'parent_id',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-4">
        		<?php echo $form->dropdownList($model,'parent_id',Address::getOptions(),array('class'=>'form-control')); ?>
        		<?php echo $form->error($model,'parent_id'); ?>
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
<?php 
	/* <div class="form-group">
		<?php echo $form->labelEx($model,'region',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textField($model,'region',array('class'=>'form-control')); ?>
        		<?php echo $form->error($model,'region'); ?>
        </div>
	</div>

	<div class="form-group">
		<?php echo $form->labelEx($model,'ip',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textField($model,'ip',array('class'=>'form-control','size'=>60,'maxlength'=>255)); ?>
        		<?php echo $form->error($model,'ip'); ?>
        </div>
	</div>

	<div class="form-group">
		<?php echo $form->labelEx($model,'map_latlng',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textField($model,'map_latlng',array('class'=>'form-control','size'=>60,'maxlength'=>100)); ?>
        		<?php echo $form->error($model,'map_latlng'); ?>
        </div>
	</div>

	<div class="form-group">
		<?php echo $form->labelEx($model,'ordering',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textField($model,'ordering',array('class'=>'form-control')); ?>
        		<?php echo $form->error($model,'ordering'); ?>
        </div>
	</div>

	<div class="form-group">
		<?php echo $form->labelEx($model,'image',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textField($model,'image',array('class'=>'form-control','size'=>60,'maxlength'=>255)); ?>
        		<?php echo $form->error($model,'image'); ?>
        </div>
	</div>

	<div class="form-group">
		<?php echo $form->labelEx($model,'old_id',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textField($model,'old_id',array('class'=>'form-control')); ?>
        		<?php echo $form->error($model,'old_id'); ?>
        </div>
	</div> */
 ?>
	<div class="form-actions row-fluid">
    <div class="span3 visible-desktop"></div>
      <div class="span7 ">
		<a class="btn btn-danger" href="<?php echo $this->createUrl('admin');?>"><i class="fa fa-reply"></i> <?php echo At::lang('Cancel');?></a>
		<?php echo CHtml::submitButton(At::lang('Save'),array('class'=>'btn btn-primary'));?>
        
	</div>
    </div>

<?php $this->endWidget(); ?>

</div><!-- form -->