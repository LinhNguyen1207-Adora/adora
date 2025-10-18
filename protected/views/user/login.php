<style>
	.user_frm_login{width: 320px; margin: 0px auto; background: #f5f5f5; border-radius: 5px; box-shadow: 1px 1px 2px #ccc; padding: 10px;margin-top: 30px;  margin-bottom: 30px;}
	.user_frm_login .page-heading{}
	.user_frm_login .page-heading h2{margin: 0px; padding: 0px; text-align: center; font-size: 24px; text-transform: uppercase;color: #f00; padding-bottom: 10px;}
	.user_frm_login .page-heading .txtintro{font-size: 13px; text-align: center; margin-bottom: 20px;}
	.user_frm_login .errorMessage{color: #f00; font-size: 13px;padding-top: 5px;}
</style>
<div class="page-item">
	<div class="user_frm_login">
		<div class="page-heading">
			<h2>ĐĂNG NHẬP</h2>
			<div class="txtintro">Chào bạn. Hãy nhập sđt bạn đã đăng ký</div>
		</div>
		<div class="user-frm-login-input">
	<?php $form=$this->beginWidget('CActiveForm', array(
		'id'=>'login-form',
		'enableAjaxValidation'=>false,
		'htmlOptions'=>array('role'=>'form')
	)); ?>
	<div class="form-group">
			<?php echo $form->labelEx($model,'username',array('class'=>'sr-only')); ?>
			<div class="input-group">
			  <div class="input-group-addon"><i class="fa fa-phone"></i></div>
			  <?php echo $form->textField($model,'username',array('class'=>'form-control','placeholder'=>'Nhập SĐT/Email bạn đã đăng ký')); ?>
			</div>
			<?php echo $form->error($model,'username'); ?>
		</div>
	  <div class="form-group">
		<?php echo $form->labelEx($model,'password',array('class'=>'sr-only')); ?>
		  <div class="input-group">
			  <div class="input-group-addon"><i class="fa fa-lock"></i></div>
			<?php echo $form->passwordField($model,'password',array('class'=>'form-control','placeholder'=>'Nhập mật khẩu của bạn')); ?>
			  </div>
			<?php echo $form->error($model,'password'); ?>
	  </div>
	  
		<div class="form-group">
			<button type="submit" class="btn btn-success btn-block">ĐĂNG NHẬP</button>
		</div>
	<div>

	</div>
	<?php $this->endWidget(); ?>
		</div>
		<div class="text-center forgotpass">
			<p><a href="<?php echo At::url('user/forgotpassword');?>" rel="nofollow" >Bạn quên mật khẩu?</a></p>
		</div>
		<div class="text-center registeruser">
			<p>Chưa có tài khoản? <a href="<?php echo At::url('user/register');?>" rel="nofollow" >Đăng ký ngay</a></p>
		</div>
	</div>
</div>