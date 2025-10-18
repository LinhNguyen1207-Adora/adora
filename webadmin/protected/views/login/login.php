<?php
/* @var $this LoginController */

$this->breadcrumbs=array(
	'Login'=>array('/login'),
	'Login',
);
At::cs()->registerScript('userloginforcus','$(".usernamelogin").focus()');
?>
<section id="login" class="visible">
  <div class="container">
      <div class="row">
          <div class="col-md-4 col-md-offset-4">
              <div class="login-box-plain">
                  <h2 class="bigintro"><?php echo At::lang('Sign In'); ?></h2>
                  <div class="divide-20"></div>
                  <?php 
$form=$this->beginWidget('CActiveForm', array(
	'id'=>'user-login-form loginform',
	'htmlOptions'=>array('class'=>'form-vertical'),
	'enableAjaxValidation'=>false,
)); 
?>
 <?php if($form->error($model,"password")):?>
          <div class="alert alert-block alert-danger fade in">
              <a aria-hidden="true" href="#" data-dismiss="alert" class="close">×</a>
                  <p></p><h4><?php echo At::lang('Login Error'); ?></h4>
                  <?php echo $form->error($model,'password'); ?>
          </div>
          <?php endif; ?>
                    <div class="form-group">
                      <?php echo $form->labelEx($model,'username',array('class'=>'control-label')); ?>
                      <i class="fa fa-envelope"></i>
                      <?php echo $form->textField($model,'username',array('class'=>'form-control usernamelogin','placeholder'=>At::lang('Username or Email'))); ?>
                    </div>
                    <div class="form-group"> 
                      <?php echo $form->labelEx($model,'password',array('class'=>'control-label')); ?>
                      <i class="fa fa-lock"></i>
                      <?php echo $form->passwordField($model,'password',array('class'=>'form-control','placeholder'=>At::lang('Password'))); ?>
                    </div>
                    <div class="form-actions">
                      <label class="checkbox"><?php echo $form->checkBox($model,'rememberMe',array('class'=>'uniform')); ?>  <?php echo At::lang('Remember me next time'); ?></label>
                      <button type="submit" class="btn btn-danger"><?php echo At::lang('Login'); ?></button>
                    </div>
                  <?php $this->endWidget(); ?>
              </div>
          </div>
      </div>
  </div>
</section>