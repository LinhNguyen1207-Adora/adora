<?php
/* @var $this SmtpaccountController */
/* @var $model SmtpAccount */
/* @var $form CActiveForm */
?>

<div class="content">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'adminForm',
	'htmlOptions'=>array('name'=>'adminForm','class'=>'form-horizontal row-fluid'),
	'enableAjaxValidation'=>false,
)); ?>

	<?php echo $form->errorSummary($model,null,null,array('class'=>'alert alert-danger')); ?>
<div class="row">
	<div class="col-xs-6">
    	<div class="form-group">
			<?php echo $form->labelEx($model,'title',array('class'=>'col-sm-4 control-label')); ?>
            <div class="col-sm-7">
                    <?php echo $form->textField($model,'title',array('class'=>'form-control','placeholder'=>'Enter title','size'=>60,'maxlength'=>255)); ?>
                    <?php echo $form->error($model,'title'); ?>
            </div>
        </div>
    
        <div class="form-group">
            <?php echo $form->labelEx($model,'from_name',array('class'=>'col-sm-4 control-label')); ?>
            <div class="col-sm-7">
                    <?php echo $form->textField($model,'from_name',array('class'=>'form-control','placeholder'=>'Enter from_name','size'=>60,'maxlength'=>255)); ?>
                    <?php echo $form->error($model,'from_name'); ?>
            </div>
        </div>
    
        <div class="form-group">
            <?php echo $form->labelEx($model,'from_email',array('class'=>'col-sm-4 control-label')); ?>
            <div class="col-sm-7">
                    <?php echo $form->textField($model,'from_email',array('class'=>'form-control','placeholder'=>'Enter from_email','size'=>60,'maxlength'=>255)); ?>
                    <?php echo $form->error($model,'from_email'); ?>
            </div>
        </div>
    
        <div class="form-group">
            <?php echo $form->labelEx($model,'smtp_secure',array('class'=>'col-sm-4 control-label')); ?>
            <div class="col-sm-7">
                    <?php echo $form->dropdownList($model,'smtp_secure',array(
                        'ssl'=>'SSL',
                        'tls'=>'TLS',
                        'none'=>'None'
                    ),array('class'=>'form-control')); ?>
                    <?php echo $form->error($model,'smtp_secure'); ?>
            </div>
        </div>
        
        <div class="form-group">
            <?php echo $form->labelEx($model,'smtp_port',array('class'=>'col-sm-4 control-label')); ?>
            <div class="col-sm-7">
                    <?php echo $form->textField($model,'smtp_port',array('class'=>'form-control','placeholder'=>'Enter smtp_port','size'=>60,'maxlength'=>128)); ?>
                    <?php echo $form->error($model,'smtp_port'); ?>
            </div>
        </div>
    
        <div class="form-group">
            <?php echo $form->labelEx($model,'smtp_username',array('class'=>'col-sm-4 control-label')); ?>
            <div class="col-sm-7">
                    <?php echo $form->textField($model,'smtp_username',array('class'=>'form-control','placeholder'=>'Enter smtp_username','size'=>60,'maxlength'=>255)); ?>
                    <?php echo $form->error($model,'smtp_username'); ?>
            </div>
        </div>
    
        <div class="form-group">
            <?php echo $form->labelEx($model,'smtp_pass',array('class'=>'col-sm-4 control-label')); ?>
            <div class="col-sm-7">
                    <?php echo $form->passwordField($model,'smtp_pass',array('class'=>'form-control','placeholder'=>'Enter smtp_pass','size'=>60,'maxlength'=>255)); ?>
                    <?php echo $form->error($model,'smtp_pass'); ?>
            </div>
        </div>
    
        <div class="form-group">
            <?php echo $form->labelEx($model,'smtp_host',array('class'=>'col-sm-4 control-label')); ?>
            <div class="col-sm-7">
                    <?php echo $form->textField($model,'smtp_host',array('class'=>'form-control','placeholder'=>'Enter smtp_host','size'=>60,'maxlength'=>255)); ?>
                    <?php echo $form->error($model,'smtp_host'); ?>
            </div>
        </div>

    </div>
    <div class="col-xs-6">
    	<div class="form-group">
				<?php echo $form->labelEx($model,'catid',array('class'=>'col-sm-4 control-label')); ?>
                <div class="col-sm-7">
                        <?php echo $form->dropdownList($model,'catid',SmtpAccount::GroupType(),array('class'=>'form-control','placeholder'=>'Enter catid')); ?>
                        <?php echo $form->error($model,'catid'); ?>
                </div>
            </div>
            
            <div class="form-group">
                <?php echo $form->labelEx($model,'replyto',array('class'=>'col-sm-4 control-label')); ?>
                <div class="col-sm-7">
                        <?php echo $form->textField($model,'replyto',array('class'=>'form-control','placeholder'=>'Email trả lời','size'=>60,'maxlength'=>255)); ?>
                        <?php echo $form->error($model,'replyto'); ?>
                </div>
            </div>
            
            <div class="form-group">
                <?php echo $form->labelEx($model,'replyto_name',array('class'=>'col-sm-4 control-label')); ?>
                <div class="col-sm-7">
                        <?php echo $form->textField($model,'replyto_name',array('class'=>'form-control','placeholder'=>'Enter replyto_name','size'=>60,'maxlength'=>255)); ?>
                        <?php echo $form->error($model,'replyto_name'); ?>
                </div>
            </div>
            <div class="form-group">
                <?php echo $form->labelEx($model,'state',array('class'=>'col-sm-4 control-label')); ?>
                <div class="col-sm-7">
                        <div class="make-switch " data-on="success" data-off="danger" data-on-label="<?php echo At::lang('ON'); ?>" data-off-label="<?php echo  At::lang('OFF'); ?>">
                <?php echo $form->checkBox($model,'state'); ?>		</div>
                        <?php echo $form->error($model,'state'); ?>
                </div>
            </div>
        
            <div class="form-group">
                <?php echo $form->labelEx($model,'time_delay',array('class'=>'col-sm-4 control-label')); ?>
                <div class="col-sm-7">
                        <?php echo $form->textField($model,'time_delay',array('class'=>'form-control','placeholder'=>'Enter time_delay','size'=>20,'maxlength'=>20)); ?>
                        <?php echo $form->error($model,'time_delay'); ?>
                </div>
            </div>
        
            <div class="form-group">
                <?php echo $form->labelEx($model,'send_count',array('class'=>'col-sm-4 control-label')); ?>
                <div class="col-sm-7">
                        <?php echo $form->textField($model,'send_count',array('class'=>'form-control','placeholder'=>'Enter send_count','size'=>20,'maxlength'=>20)); ?>
                        <?php echo $form->error($model,'send_count'); ?>
                </div>
            </div>
            <div class="form-group">
                <?php echo $form->labelEx($model,'time_send_last',array('class'=>'col-sm-4 control-label')); ?>
                <div class="col-sm-7">
                        <?php echo $form->textField($model,'time_send_last',array('class'=>'form-control','placeholder'=>'Enter send_count','size'=>20,'maxlength'=>20)); ?>
                        <?php echo $form->error($model,'time_send_last'); ?>
                </div>
            </div>
            
	<div class="form-actions row-fluid">
    <div class="span3 visible-desktop"></div>
      <div class="span7 ">
		<a class="btn btn-danger" href="<?php echo $this->createUrl('admin');?>"><i class="fa fa-reply"></i> <?php echo At::lang('Cancel');?></a>
		<?php echo CHtml::submitButton(At::lang('Save'),array('class'=>'btn btn-primary'));?>
        
	</div>
    </div>
    </div>
</div>
	
	

	

<?php $this->endWidget(); ?>

</div><!-- form -->