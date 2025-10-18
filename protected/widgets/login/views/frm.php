 <?php  if($isguest): ?>
<div class="widget-form-login">
<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'widget-login-form',
	'enableAjaxValidation'=>true,
	'action'=>Yii::app()->createUrl('user/login'),
	'htmlOptions'=>array('role'=>'form','class'=>'frm-login-widget')
)); ?>
  <div class="form-group">
    <?php echo $form->labelEx($model,'username',array('class'=>'sr-only')); ?>
    <div class="input-group">
      <div class="input-group-addon"><i class="fa fa-user"></i></div>
		<?php echo $form->textField($model,'username',array('class'=>'form-control','placeholder'=>At::lang('Enter email','User'))); ?>
    </div>
		<?php echo $form->error($model,'username'); ?>
  </div>
  <div class="form-group">
    <?php echo $form->labelEx($model,'password',array('class'=>'sr-only')); ?>
     <div class="input-group">
      <div class="input-group-addon"><i class="fa fa-lock"></i></div>
		<?php echo $form->passwordField($model,'password',array('class'=>'form-control','placeholder'=>At::lang('Enter password','User'))); ?>
     </div>
		<?php echo $form->error($model,'password'); ?>
  </div>
  <div class="checkbox">
    <label>
      <?php echo $form->checkBox($model,'rememberMe'); ?> <?php echo At::lang('Remember me next time','User'); ?>
    </label>
  </div>
	<div class="row submit">
		<button type="submit" class="btn btn-danger btn-login"><?php echo At::lang('Sign In','User'); ?></button>
	</div>

<?php $this->endWidget(); ?>
	<div class="widget-login-more">
    	<ul class="unstyled">
        	<li>
            	<a href="<?php echo At::url('user/forgotpassword');?>" rel="nofollow" ><?php echo At::lang('Forgot your password?','User'); ?></a>
            </li>
            <li>
            	<a href="<?php echo At::url('user/register');?>" rel="nofollow"><?php echo At::lang('Create an account','User'); ?></a>
            </li>
        </ul>
    </div>
</div>
<?php else: ?>
<div id="form-logout">
	<div class="user-login-name">
	<span><?php  echo At::lang('Hi','User'); ?>: </span><?php echo Yii::app()->user->name; ?>
    </div>
	<ul class="list-unstyled user-list-action">
    	<li class="user-profile">
        	<i class="fa fa-user"></i> <a href="<?php echo At::url('user/profile'); ?>"><?php echo At::lang('My profile','User'); ?></a>
        </li>
        <li class="user-logout-act">
        	<i class="fa fa-power-off"></i> <a href="<?php echo At::url('user/logout'); ?>"><?php echo At::lang('Logout','User'); ?></a>
        </li>
    </ul>
</div>
<?php endif; ?>
