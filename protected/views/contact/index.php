<?php
$this->breadcrumbs=array(
	Yii::t('contact','Contact'),
);
?>
<div class="page-item page-contact-item">
    <div class="page-header ">
        <h2 class="pane-toggler"><span><?php  echo $pageheading; ?></span></h2>
    </div>
<?php if($params->get('showgmap')): ?>
<div class="show-map-contact" style="margin:20px 0px;">
 	<div class="clearfix">    
      <div id="map-canvas" >
      <?php echo $params->get('mapcode'); ?>
      </div>
    </div>
     <div class="clearfix"></div>
</div>
<?php endif; ?>
<?php if(Yii::app()->user->hasFlash('contact')): ?>
<div class="alert alert-success">
	<?php echo Yii::app()->user->getFlash('contact'); ?>
</div>
<?php endif; ?>
<div class="panel_contact_form">
<div class="row no-padding no-margin">
	<div class="col-md-6">
    <?php if($content_contact): ?>
    <div class="content-more-contact">
    <?php echo $content_contact->fulltext; ?>
    </div>
    <?php else: ?>
<style>
	.contact_line{display: flex;}
	.contact_line .control-label{width: 100px; text-align: left; font-weight: normal;}
	.contact_line .contact_line_info{font-weight: bold;}
</style>
    	<div class="form-horizontal">
        	<?php $name = $params->get('name'); if(!empty($name)): ?>
              <div class="contact_line">
                <label class="control-label"><?php echo At::lang('Contact','contact'); ?></label>
                <div class="contact_line_info">
                  <p class="form-control-static"><?php echo $params->get('name'); ?></p>
                </div>
              </div>
             <?php endif; ?>
             <?php $mobile = $params->get('mobile'); if(!empty($mobile)): ?>
              <div class="contact_line">
                <label class="control-label"><?php echo At::lang('Mobile','contact'); ?></label>
                <div class="contact_line_info">
                  <p class="form-control-static"><?php echo $params->get('mobile'); ?></p>
                </div>
              </div>
             <?php endif; ?>
             <?php $telephone = $params->get('telephone'); if(!empty($telephone)): ?>
              <div class="contact_line">
                <label class="control-label"><?php echo At::lang('Telephone','contact'); ?></label>
                <div class="contact_line_info">
                  <p class="form-control-static"><?php echo $params->get('telephone'); ?></p>
                </div>
              </div>
             <?php endif; ?>
             <?php $fax = $params->get('fax'); if(!empty($fax)): ?>
              <div class="contact_line">
                <label class="control-label"><?php echo At::lang('Fax','contact'); ?></label>
                <div class="contact_line_info">
                  <p class="form-control-static"><?php echo $params->get('fax'); ?></p>
                </div>
              </div>
             <?php endif; ?>
             <?php $address = $params->get('address');  if(!empty($address)): ?>
              <div class="contact_line">
                <label class="control-label"><?php echo At::lang('Address','contact'); ?></label>
                <div class="contact_line_info">
                  <p class="form-control-static"><?php echo $params->get('address'); ?></p>
                </div>
              </div>
             <?php endif; ?>
    	</div>
   <?php endif; ?>
    </div>
    <div class="col-md-6">
        <div id="contact-form" class="form contact-form">
        <?php $form=$this->beginWidget('CActiveForm',array('htmlOptions'=>array('class'=>'form-horizontal'))); ?>
        <?php echo $form->errorSummary($model,$header=null,$footer=null,$htmlOptions=array('class'=>'alert alert-danger')); ?>
       <div class="form-group">
        	<?php echo $form->labelEx($model,'name',array('class'=>'sr-only control-label')); ?>
           	<div class="input-group">
		        <div class="input-group-addon"><i class="fa fa-user"></i></div>
				<?php echo $form->textField($model,'name',array('class'=>'form-control','placeholder'=>'Nhập tên liên hệ ...')); ?>
            </div>
        </div>
			 <div class="form-group">
        	<?php echo $form->labelEx($model,'phone',array('class'=>'sr-only control-label')); ?>
           	<div class="input-group">
		        <div class="input-group-addon"><i class="fa fa-phone"></i></div>
				<?php echo $form->textField($model,'phone',array('class'=>'form-control','placeholder'=>'Số điện thoại liên hệ ...')); ?>
            </div>
        </div>
        
         <div class="form-group">
        	<?php echo $form->labelEx($model,'email',array('class'=>'sr-only control-label')); ?>
            <div class="input-group">
		        <div class="input-group-addon"><i class="fa fa-envelope"></i></div>
				<?php echo $form->textField($model,'email',array('class'=>'form-control','placeholder'=>'Nhập email của bạn ...')); ?>
            </div>
        </div>
        
          <div class="form-group">
        	<?php echo $form->labelEx($model,'body',array('class'=>'sr-only control-label')); ?>
            <div class="input-group">
		        <div class="input-group-addon"><i class="fa fa-edit"></i></div>
		          <?php echo $form->textArea($model,'body',array('rows'=>6, 'cols'=>50, 'class'=>'form-control','placeholder'=>'Nội dung liên hệ')); ?>
            </div>
        </div>
        <div class="form-group submit text-right">
                <button class="btn btn-lg btn-info" type="submit">GỬI LIÊN HỆ <i class="fa fa-paper-plane"></i></button>
        </div>
    
    <?php $this->endWidget(); ?>
        
        </div><!-- form -->
    </div>
</div>
</div>
</div>
