<?php 
$this->breadcrumbs=array(
	Yii::t("user","Login") => array('user/login'),
	At::lang('Change Password','User'),
);
?>
<div id="page-changpass" class="page-item">
	<div class="page-heading">
    	<h2><i class="fa fa-lock"></i> <?php echo At::lang('Change Password','User'); ?></h2>
    </div>

<div class="form">
<?php echo CHtml::beginForm('','post',array('class'=>'form-horizontal')); ?>

	<?php echo CHtml::errorSummary($form,null,null,array('class'=>'alert alert-danger')); ?>
	
	<div class="form-group">
	<?php echo CHtml::activeLabelEx($form,'password',array('class'=>'col-lg-3 control-label')); ?>
    <div class="col-lg-6">
	<?php echo CHtml::activePasswordField($form,'password',array('class'=>'form-control','placeholder'=>'Nhập mật khẩu mới ...')); ?>
    </div>
	</div>
	
	<div class="form-group">
	<?php echo CHtml::activeLabelEx($form,'verifyPassword',array('class'=>'col-lg-3 control-label')); ?>
    <div class="col-lg-6">
	<?php echo CHtml::activePasswordField($form,'verifyPassword',array('class'=>'form-control','placeholder'=>'Nhập lại mật khẩu ...')); ?>
    </div>
	</div>
	<div class="form-group">
    	<div class="col-lg-offset-3 col-lg-5">
        	<button class="btn btn-danger"><i class="fa fa-chevron-right"></i> <?php echo At::lang('Update Password','User'); ?></button>
    	</div>
    </div>

<?php echo CHtml::endForm(); ?>
</div><!-- form -->
</div>