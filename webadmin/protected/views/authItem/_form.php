<div class="form span-12 first">

<?php /* if( $model->scenario==='update' ): ?>

	<h3><?php echo Rights::getAuthItemTypeName($model->type); ?></h3>

<?php endif; */ ?>
	
<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'adminForm',
	'htmlOptions'=>array('name'=>'adminForm','class'=>'form-horizontal row-fluid'),
	'enableAjaxValidation'=>false,
)); ?>

	<div class="form-group">
		<?php echo $form->labelEx($model, 'name',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
		<?php echo $form->textField($model, 'name', array('class'=>'form-control','maxlength'=>255,)); ?>
		<?php echo $form->error($model, 'name'); ?>
		<span class="help-block"><?php echo At::lang('Do not change the name unless you know what you are doing.'); ?></span>
        </div>
	</div>

	<div class="form-group">
		<?php echo $form->labelEx($model, 'description',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
		<?php echo $form->textField($model, 'description', array('maxlength'=>255, 'class'=>'form-control')); ?>
		<?php echo $form->error($model, 'description'); ?>
		<span class="help-block"><?php echo At::lang('A descriptive name for this item.'); ?></span>
        </div>
	</div>

	

		<div class="form-group">
			<?php echo $form->labelEx($model, 'bizRule',array('class'=>'col-sm-2 control-label')); ?>
            <div class="col-sm-9">
			<?php echo $form->textField($model, 'bizRule', array('maxlength'=>255, 'class'=>'form-control')); ?>
			<?php echo $form->error($model, 'bizRule'); ?>
			<span class="help-block"><?php echo At::lang('Code that will be executed when performing access checking.'); ?></span>
            </div>
		</div>

	


		<div class="form-group">
			<?php echo $form->labelEx($model, 'data',array('class'=>'col-sm-2 control-label')); ?>
            <div class="col-sm-9">
			<?php echo $form->textField($model, 'data', array('maxlength'=>255, 'class'=>'form-control')); ?>
			<?php echo $form->error($model, 'data'); ?>
			<span class="help-block"><?php echo At::lang('Additional data available when executing the business rule.'); ?></span>
            </div>
		</div>
	<div class="form-actions row-fluid">
    <div class="span3 visible-desktop"></div>
      <div class="span7 ">
        <a class="btn btn-danger" href="<?php echo Yii::app()->user->returnUrl;?>"><?php echo At::lang('Cancel');?></a>
        <?php echo CHtml::submitButton(At::lang('Save'),array('class'=>'btn btn-primary'));?>
	</div>
    </div>


<?php $this->endWidget(); ?>

</div>