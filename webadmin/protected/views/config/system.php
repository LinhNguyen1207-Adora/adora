<?php
/* @var $this ConfigController */

$this->breadcrumbs=array(At::lang('Configuration system'));
$this->widget('application.extensions.fancybox.EFancyBox', array(
			'target'=>'#test_send_email',
			'config'=>array('type'=>'iframe','width'=>'80%','height'=>'80%'),
			)
		);
?>
<div class="row">
    <div class="col-md-12">
        <!-- BOX -->
        <div class="box border orange">
            <div class="box-title">
                <h4><i class="fa fa-cog"></i> <?php echo $this->pageTitle; ?></h4>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="dataTables_header clearfix">
                    <div class="col-md-12">
                        <p class="btn-toolbar ">
                        
                        <a href="<?php echo At::url('public/sendmail'); ?>" id="test_send_email" class="btn btn-danger"><i class="fa fa-envelope"></i> <?php echo At::lang('Check Send Email'); ?></a>
                            <a class="btn btn-success" onClick="Trananh.submitbutton();"><i class="fa fa-save"></i> <?php echo At::lang('Save'); ?></a>
                        </p>
                      </div>
                  </div>
              </div>
              <div class="divide-20"></div>
              <div class="widget-content nopadding">
              <?php echo CHtml::beginForm('','post',array('id'=>'adminForm','name'=>'adminForm','class'=>'form-horizontal row-fluid')); ?>
              
              
              <div class="form-group">
                <label class="col-sm-2 control-label" for="default-mailer"><?php  echo At::lang('Mailer'); ?></label>
                <div class="col-sm-2">
                   <?php  echo CHtml::dropDownList('Configs[mailer]',Yii::app()->config->get('mailer'),array('mail'=>'PHP Mail','sendmail'=>'Send Mail','smtp'=>'SMTP'),array('id'=>'default-mailer','class'=>'form-control')); ?>
                </div>
            </div>
            <div class="form-group">
                 <label class="col-sm-2 control-label" for="default-fromemail"><?php  echo At::lang('From Email'); ?></label>
                  <div class="col-sm-9">
                      <input type="text" name="Configs[fromemail]" id="default-fromemail" class="form-control" value="<?php  echo Yii::app()->config->get('fromemail'); ?>" />
                  </div>
        </div>
        <div class="form-group">
                 <label class="col-sm-2 control-label" for="default-fromname"><?php  echo At::lang('From Name'); ?></label>
                 <div class="col-sm-9">
                      <input type="text" id="default-fromname" class="form-control" name="Configs[fromname]" value="<?php  echo Yii::app()->config->get('fromname'); ?>" />
                  </div>
         </div>
         <div class="form-group">
                 <label class="col-sm-2 control-label" for="default-emailpath"><?php  echo At::lang('Sendmail Path'); ?></label>
                 <div class="col-sm-9">
                      <input type="text" name="Configs[emailpath]" id="default-emailpath" class="form-control" value="<?php  echo Yii::app()->config->get('emailpath'); ?>" />
                  </div>
         </div>
       <div class="form-group">
                 <label class="col-sm-2 control-label" for="default-smtpauth"><?php  echo At::lang('SMTP Authentication'); ?></label>
                 <div class="col-sm-2">
                     <?php  echo CHtml::dropDownList('Configs[smtpauth]',Yii::app()->config->get('smtpauth'),Helper::State(),array('id'=>'default-smtpauth','class'=>'form-control')); ?>
                  </div>
            </div>
            <div class="form-group">
                 <label class="col-sm-2 control-label" for="default-smtpsecure"><?php  echo At::lang('SMTP Security'); ?></label>
                 <div class="col-sm-2">
                     <?php  echo CHtml::dropDownList('Configs[smtpsecure]',Yii::app()->config->get('smtpsecure'),array('none'=>'None','ssl'=>'SSL','tls'=>'TLS'),array('id'=>'default-smtpsecure','class'=>'form-control')); ?>
                  </div>
          </div>
        <div class="form-group">
                 <label class="col-sm-2 control-label" for="default-smtp_port"><?php  echo At::lang('SMTP Port'); ?></label>
                 <div class="col-sm-9">
                      <input type="text" id="default-smtp_port" class="form-control" name="Configs[smtp_port]" value="<?php  echo Yii::app()->config->get('smtp_port'); ?>" />
                  </div>
            </div>
            <div class="form-group">
                 <label class="col-sm-2 control-label" for="default-smtp_user"><?php  echo At::lang('SMTP Username'); ?></label>
                 <div class="col-sm-9">
                      <input type="text" id="default-smtp_user" class="form-control" name="Configs[smtp_user]" value="<?php  echo Yii::app()->config->get('smtp_user'); ?>" />
                  </div>
            </div>
            <div class="form-group">
                 <label class="col-sm-2 control-label" for="default-smtp_pass"><?php  echo At::lang('SMTP Password'); ?></label>
                   <div class="col-sm-9">
                      <input type="password" id="default-smtp_pass" class="form-control" name="Configs[smtp_pass]" value="<?php  echo Yii::app()->config->get('smtp_pass'); ?>" />
                  </div>
            </div>
            <div class="form-group">
                 <label class="col-sm-2 control-label" for="default-smtp_host"><?php  echo At::lang('SMTP Host'); ?></label>
                  <div class="col-sm-9">
                      <input type="text" id="default-smtp_host" class="form-control" name="Configs[smtp_host]" value="<?php  echo Yii::app()->config->get('smtp_host'); ?>" />
                  </div>
            </div>
            
              <?php echo CHtml::endForm(); ?>
              </div>
            </div>
        </div>
        <!-- /BOX -->
    </div>
</div>
<!-- /EXPORT TABLES -->