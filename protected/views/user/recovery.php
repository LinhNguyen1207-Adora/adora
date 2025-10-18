<style>
	.user_frm_login{width: 320px; margin: 0px auto; background: #f5f5f5; border-radius: 5px; box-shadow: 1px 1px 2px #ccc; padding: 10px;margin-top: 30px;  margin-bottom: 30px;}
	.user_frm_login .page-heading{}
	.user_frm_login .page-heading h2{margin: 0px; padding: 0px; text-align: center; font-size: 24px; text-transform: uppercase;color: #f00; padding-bottom: 10px;}
	.user_frm_login .page-heading .txtintro{font-size: 13px; text-align: center; margin-bottom: 20px;}
	.user_frm_login .errorMessage{color: #f00; font-size: 13px;}
	.inputresovery{min-height: 150px;}
</style>
<div class="page-item">
	<div class="user_frm_login">
		<div class="page-heading">
			<h2>QUÊN MẬT KHẨU</h2>
			<div class="txtintro">Hãy nhập địa chỉ email đã đăng ký</div>
		</div>
		<div class="user-frm-login-input inputresovery">
			<?php if(Yii::app()->user->hasFlash('recoveryMessage')): ?>
<div class="success">
<?php echo Yii::app()->user->getFlash('recoveryMessage'); ?>
</div>
<?php else: ?>
			<?php echo CHtml::beginForm(); ?>
				<?php echo CHtml::errorSummary($form,null,null,array('class'=>'alert alert-danger')); ?>

				<div class="form-group">
					<?php echo CHtml::activeLabel($form,'email',array('class'=>'sr-only')); ?>
					<div class="input-group">
				  <div class="input-group-addon"><i class="fa fa-envelope-o"></i></div>
				  <?php echo CHtml::activeTextField($form,'email',array('class'=>'form-control', 'placeholder'=>At::lang('Enter email','User'))) ?>
				</div>

				</div>

				<div class="form-group">
				<div class="text-center">
				<button type="submit" class="btn btn-danger recovery-button"><i class="fa fa-refresh"></i> <?php echo At::lang('Send new password','User'); ?></button>
					</div>
				</div>
			<?php echo CHtml::endForm(); ?>
			<hr>
			<div class="text-center loginuser">
				<p>Bạn đã có tài khoản? <a href="<?php echo At::url('user/login');?>" rel="nofollow" >Đăng nhập</a></p>
			</div>
			<div class="text-center registeruser">
				<p>Chưa có tài khoản? <a href="<?php echo At::url('user/register');?>" rel="nofollow" >Đăng ký ngay</a></p>
			</div>
			
			<?php endif; ?>
		</div>
		
	</div>
</div>