<div class="col-md-12" style="padding:0px;">
        <!-- BOX -->
        <div class="box border red" style="border-radius: 0px;">
            <div class="box-title">
                <h4><i class="fa fa-bars"></i> <?php echo $this->pageTitle; ?></h4>
            </div>
            <div class="box-body">
              <div class="content">
<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'form-send-email-form',
	'htmlOptions'=>array('name'=>'adminForm','class'=>'form-horizontal row-fluid'),
	'enableAjaxValidation'=>false,
)); ?>
	<?php echo $form->errorSummary($model,null,null,array('class'=>'alert alert-danger')); ?>
<?php if(Yii::app()->user->hasFlash('sendemail')): ?>
<div class="alert alert-success">
	<?php echo Yii::app()->user->getFlash('sendemail'); ?>
</div>
<?php endif; ?>
<?php if(Yii::app()->user->hasFlash('sendemail_error')): ?>
<div class="alert alert-danger">
	<?php echo Yii::app()->user->getFlash('sendemail_error'); ?>
</div>
<?php endif; ?>

	<div class="form-group">
		<?php echo $form->labelEx($model,'toemail',array('class'=>'col-sm-2 control-label')); ?>
		<div class="col-sm-9">
		<?php echo $form->textField($model,'toemail',array('class'=>'form-control','size'=>60,'maxlength'=>255,'placeholder'=>At::lang('Enter email'))); ?>
		<?php echo $form->error($model,'toemail'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'subject',array('class'=>'col-sm-2 control-label')); ?>
		<div class="col-sm-9">
		<?php echo $form->textField($model,'subject',array('class'=>'form-control','size'=>60,'maxlength'=>255,'placeholder'=>At::lang('Enter subject'))); ?>
		<?php echo $form->error($model,'subject'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'content',array('class'=>'col-sm-2 control-label')); ?>
		<div class="col-sm-9">
		<?php echo $form->textArea($model,'content',array('class'=>'form-control','rows'=>5,'size'=>60,'maxlength'=>255,'placeholder'=>At::lang('Enter message'))); ?>
		<?php echo $form->error($model,'content'); ?>
        </div>
	</div>
    <div class="form-actions row-fluid">
    <div class="span3 visible-desktop"></div>
      <div class="span7 text-center">
		<?php echo CHtml::submitButton(At::lang('Submit'),array('class'=>'btn btn-info'));?>
	</div>
    </div>
<?php $this->endWidget(); ?>

</div><!-- form -->
</div>
            </div>
        </div>
        <!-- /BOX -->
</div>
