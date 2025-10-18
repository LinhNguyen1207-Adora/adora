<style>
	.user_frm_register{width: 320px; margin: 0px auto; background: #f5f5f5; border-radius: 5px; box-shadow: 1px 1px 2px #ccc; padding: 10px; margin-top: 30px;  margin-bottom: 30px;}
	.user_frm_register .page-heading{}
	.user_frm_register .page-heading h2{margin: 0px; padding: 0px; text-align: center; font-size: 24px; text-transform: uppercase;color: #f00;
    padding-bottom: 10px;}
	.user_frm_register .page-heading .txtintro{font-size: 13px; text-align: center; margin-bottom: 20px;}
	.user_frm_register .errorMessage{font-size: 12px; color: #f00;padding-top: 2px;}
	.bxvericode{    text-align: center; padding-top: 5px;}
	.bxvericode a{background: #efefef;display: inline-block;padding: 5px 6px;border-radius: 5px;font-size: 13px;color: #000;border: 1px solid #ccc;}
</style>
<div class="page-item">
	<div class="user_frm_register">
		<div class="page-heading">
			<h2>ĐĂNG KÝ</h2>
			<div class="txtintro">Tạo tại khoản ngay hôm nay</div>
		</div>
	<?php $form=$this->beginWidget('CActiveForm', array(
		'id'=>'user-registration-form',
		'enableAjaxValidation'=>true,
		'htmlOptions'=>array(
			'class'=>'form-u-regit',
			'role'=>'form',
		),
	)); ?>
		<?php echo $form->errorSummary($model,null,null,array('class'=>'alert alert-danger')); ?>
		<div class="form-group">
			<?php echo $form->labelEx($model,'name',array('class'=>'sr-only')); ?>
			<div class="input-group">
			  <div class="input-group-addon"><i class="fa fa-user"></i></div>
			  <?php echo $form->textField($model,'name',array('class'=>'form-control','placeholder'=>'Nhập tên của bạn')); ?>
			</div>
			<?php echo $form->error($model,'name'); ?>
		</div>

		<div class="form-group">
			<?php echo $form->labelEx($model,'phone',array('class'=>'sr-only')); ?>
			<div class="input-group">
			  <div class="input-group-addon"><i class="fa fa-phone"></i></div>
			  <?php echo $form->textField($model,'phone',array('class'=>'form-control','placeholder'=>'Nhập SĐT của bạn')); ?>
			</div>
			<?php echo $form->error($model,'phone'); ?>
		</div>
		<div class="form-group">
			<?php echo $form->labelEx($model,'email',array('class'=>'sr-only')); ?>
			<div class="input-group">
			  <div class="input-group-addon"><i class="fa fa-envelope-o"></i></div>
			  <?php echo $form->textField($model,'email',array('class'=>'form-control','placeholder'=>'Nhập email (nếu có)')); ?>
			</div>
			<?php echo $form->error($model,'email'); ?>
		</div>
		<div class="form-group">
			<?php echo $form->labelEx($model,'password',array('class'=>'sr-only')); ?>
			<div class="input-group">
			  <div class="input-group-addon"><i class="fa fa-shield"></i></div>
			  <?php echo $form->passwordField($model,'password',array('class'=>'form-control','placeholder'=>'Nhập mật khẩu ít nhất 5 ký tự')); ?>
			</div>
			<?php echo $form->error($model,'password'); ?>
		</div>
		<div class="form-group">
			<?php echo $form->labelEx($model,'verifyCode',array('class'=>'sr-only')); ?>
			<div class="input-group">
			  <div class="input-group-addon"><i class="fa fa-lock"></i></div>
			  <?php echo $form->textField($model,'verifyCode',array('size'=>4,'class'=>'form-control','placeholder'=>'Nhập mã hiển thị bên dưới')); ?>
			</div>
			<?php echo $form->error($model,'verifyCode'); ?>
			<div class="bxvericode">
			<?php $this->widget('CCaptcha',array(
				'captchaAction'=>'user/captcha',
			)); ?>
			</div>
		</div>
		<div class="form-group">
		 <div class="text-center">
			<button type="submit" class="btn btn-success btn-block" >ĐĂNG KÝ NGAY</button>
			</div>
		</div>

	<?php $this->endWidget(); ?>
		<div class="text-center loginuser">
			<p>Bạn đã có tài khoản? <a href="<?php echo At::url('user/login');?>" rel="nofollow" >Đăng nhập</a></p>
		</div>
	</div>

</div>