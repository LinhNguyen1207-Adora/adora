<!-- EXPORT TABLES -->
<div class="row">
    <div class="col-md-12">
        <!-- BOX -->
        <div class="box border red chat-window">
            <div class="box-title">
                <h4><i class="fa fa-comments"></i> <?php echo $this->pageTitle; ?></h4>
            </div>
            <div class="box-body big">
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
		<?php echo $form->labelEx($model,'subject',array('class'=>'col-sm-2 control-label')); ?>
		<div class="col-sm-9">
		<?php echo $form->textField($model,'subject',array('class'=>'form-control','size'=>60,'maxlength'=>255,'placeholder'=>At::lang('Enter subject'))); ?>
		<?php echo $form->error($model,'subject'); ?>
        </div>
	</div>

    <div class="form-group">
		<?php echo $form->labelEx($model,'content',array('class'=>'control-label col-sm-2')); ?>
		<div class="col-sm-9">
		<?php 
			$this->widget('ext.ACKEditor.ACKEditor', array(
						'model'=>$model,
						'attribute'=>'content',
			)); 
		?>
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

</div>
   
                
            </div>
        </div>
        <!-- /BOX -->
    </div>
</div>
<!-- /EXPORT TABLES -->
