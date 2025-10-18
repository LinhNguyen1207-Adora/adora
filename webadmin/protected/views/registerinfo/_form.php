<?php
/* @var $this RegisterinfoController */
/* @var $model Registerinfos */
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
		<?php echo $form->labelEx($model,'name',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textField($model,'name',array('class'=>'form-control','placeholder'=>'Enter name','size'=>60,'maxlength'=>128)); ?>
        		<?php echo $form->error($model,'name'); ?>
        </div>
	</div>

	<div class="form-group">
		<?php echo $form->labelEx($model,'address',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textField($model,'address',array('class'=>'form-control','placeholder'=>'Enter address','size'=>60,'maxlength'=>255)); ?>
        		<?php echo $form->error($model,'address'); ?>
        </div>
	</div>

	<div class="form-group">
		<?php echo $form->labelEx($model,'phone',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textField($model,'phone',array('class'=>'form-control','placeholder'=>'Enter phone','size'=>50,'maxlength'=>50)); ?>
        		<?php echo $form->error($model,'phone'); ?>
        </div>
	</div>

	<div class="form-group">
		<?php echo $form->labelEx($model,'email',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textField($model,'email',array('class'=>'form-control','placeholder'=>'Enter email','size'=>60,'maxlength'=>128)); ?>
        		<?php echo $form->error($model,'email'); ?>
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

	<div class="form-group">
		<?php echo $form->labelEx($model,'website',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textField($model,'website',array('class'=>'form-control','placeholder'=>'Enter website','size'=>60,'maxlength'=>255)); ?>
        		<?php echo $form->error($model,'website'); ?>
        </div>
	</div>

	<div class="form-group">
		<?php echo $form->labelEx($model,'created',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textField($model,'created',array('class'=>'form-control','placeholder'=>'Enter created')); ?>
        		<?php echo $form->error($model,'created'); ?>
        </div>
	</div>

	<div class="form-group">
		<?php echo $form->labelEx($model,'catid',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textField($model,'catid',array('class'=>'form-control','placeholder'=>'Enter catid')); ?>
        		<?php echo $form->error($model,'catid'); ?>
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

	<div class="form-actions row-fluid">
    <div class="span3 visible-desktop"></div>
      <div class="span7 ">
		<a class="btn btn-danger" href="<?php echo $this->createUrl('admin');?>"><i class="fa fa-reply"></i> <?php echo At::lang('Cancel');?></a>
		<?php echo CHtml::submitButton(At::lang('Save'),array('class'=>'btn btn-primary'));?>
        
	</div>
    </div>

<?php $this->endWidget(); ?>

</div><!-- form -->