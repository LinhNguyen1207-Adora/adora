<?php
/* @var $this UserController */
/* @var $model User */
/* @var $form CActiveForm */
?>

<div class="widget-content nopadding">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'adminForm',
	'htmlOptions'=>array('name'=>'adminForm','class'=>'form-horizontal row-fluid'),
	'enableAjaxValidation'=>false,
)); ?>

	<?php $error =  $form->errorSummary($model,null,null,array('class'=>'alert alert-danger')); ?>
    <?php  if($error): ?>
    <div class="alert alert-error alert-block">
        <a class="close" data-dismiss="alert" href="#">×</a>
        <?php  echo $error; ?>        
	</div>
	<?php  endif; ?> 

	<div class="form-group">
		<?php echo $form->labelEx($model,'name',array('class'=>'col-sm-2 control-label')); ?>
		<div class="col-sm-5">
		<?php echo $form->textField($model,'name',array('class'=>'form-control','size'=>60,'maxlength'=>255,'placeholder'=>At::lang('Enter fullname'))); ?>
		<?php echo $form->error($model,'name'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'username',array('class'=>'col-sm-2 control-label')); ?>
		<div class="col-sm-5">
		<?php echo $form->textField($model,'username',array('class'=>'form-control','size'=>60,'maxlength'=>255,'placeholder'=>At::lang('Enter Username'))); ?>
		<?php echo $form->error($model,'username'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'email',array('class'=>'col-sm-2 control-label')); ?>
		<div class="col-sm-5">
		<?php echo $form->textField($model,'email',array('class'=>'form-control','size'=>60,'maxlength'=>255,'placeholder'=>At::lang('Enter email'))); ?>
		<?php echo $form->error($model,'email'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'password',array('class'=>'col-sm-2 control-label')); ?>
		<div class="col-sm-5">
		<?php echo $form->passwordField($model,'password',array('class'=>'form-control','size'=>60,'maxlength'=>255,'placeholder'=>At::lang('Enter password'))); ?>
		<?php echo $form->error($model,'password'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'phone',array('class'=>'col-sm-2 control-label')); ?>
		<div class="col-sm-5">
		<?php echo $form->textField($model,'phone',array('class'=>'form-control','size'=>60,'maxlength'=>255,'placeholder'=>At::lang('Enter phone number'))); ?>
		<?php echo $form->error($model,'phone'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'block',array('class'=>'control-label col-sm-2')); ?>
		<div class="col-sm-4">
		<?php //echo $form->dropdownList($model,'block',Helper::Published(),array('class'=>'form-control')); ?>
        <div class="make-switch " data-on="danger" data-off="success" data-on-label="<?php echo At::lang('ON'); ?>" data-off-label="<?php echo At::lang('OFF'); ?>">
		<?php echo $form->checkBox($model,'block'); ?>
		</div>
		<?php echo $form->error($model,'block'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'usertype',array('class'=>'control-label col-sm-2')); ?>
		<div class="col-sm-4">
		<?php //echo $form->dropdownList($model,'state',Helper::Published(),array('class'=>'form-control')); ?>
        <div class="make-switch " data-on="success" data-off="danger" data-on-label="<?php echo At::lang('ON'); ?>" data-off-label="<?php echo At::lang('OFF'); ?>">
		<?php echo $form->checkBox($model,'usertype'); ?>
		</div>
		<?php echo $form->error($model,'usertype'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'avatar',array('class'=>'col-sm-2 control-label')); ?>
		<div class="col-sm-9">
		<input type="file" name="imgavata" />
		<?php echo $form->error($model,'avatar'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'provinceid',array('class'=>'col-sm-2 control-label')); ?>
		<div class="col-sm-4">
		<?php //echo $form->dropdownList($model,'provinceid',Address::provinces(),array('class'=>'form-control')); ?>
        <?php echo $form->dropdownList($model,'provinceid',Address::provinces(),array('class'=>'form-control','onchange'=>'$.fn.changeProvinceRegister(this.value);')); ?>
		<?php echo $form->error($model,'provinceid'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'districtid',array('class'=>'col-sm-2 control-label')); ?>
		<div class="col-sm-4">
		<?php //echo $form->textField($model,'districtid',array('class'=>'form-control','size'=>60,'maxlength'=>255,'placeholder'=>At::lang('Enter phone number'))); ?>
        <?php echo $form->dropdownList($model,'districtid',Address::getDistricts($model->provinceid),array('class'=>'form-control','empty'=>At::lang('[-- Select district --]'),'onchange'=>'$.fn.changeDistrictRegister(this.value);')); ?>
		<?php echo $form->error($model,'districtid'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'wardid',array('class'=>'col-sm-2 control-label')); ?>
		<div class="col-sm-4">
		<?php //echo $form->textField($model,'wardid',array('class'=>'form-control','size'=>60,'maxlength'=>255,'placeholder'=>At::lang('Enter phone number'))); ?>
         <?php echo $form->dropdownList($model,'wardid',Address::getChildrens($model->districtid),array('class'=>'form-control','empty'=>At::lang('[-- Select ward --]'))); ?>
		<?php echo $form->error($model,'wardid'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'address',array('class'=>'col-sm-2 control-label')); ?>
		<div class="col-sm-5">
		<?php echo $form->textField($model,'address',array('class'=>'form-control','size'=>60,'maxlength'=>255,'placeholder'=>At::lang('No.'))); ?>
		<?php echo $form->error($model,'address'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'addresstype',array('class'=>'col-sm-2 control-label')); ?>
		<div class="col-sm-3">
		<?php echo $form->dropdownList($model,'addresstype',User::getAddressType(), array('class'=>'form-control')); ?>
		<?php echo $form->error($model,'addresstype'); ?>
        </div>
	</div>



<div class="form-actions row-fluid">
    <div class="span3 visible-desktop"></div>
      <div class="span7 ">	
        <a class="btn btn-danger" href="<?php echo $this->createUrl('admin');?>"><i class="fa fa-reply"></i> <?php echo At::lang('Cancel');?></a>
        <?php echo CHtml::submitButton(At::lang('Save'),array('class'=>'btn btn-primary'));?>
	</div>
    </div>
<?php $this->endWidget(); ?>

</div><!-- form -->
<?php 

Yii::app()->clientScript->registerScript('jsregisteruser','

$.fn.changeProvinceRegister = function($id){
	$.ajax({
		url:"'.Yii::app()->createUrl('address/loaddistrict').'",
		type:"GET",
		dataType:"json",
		data:{ajax:1,id:$id},
		success:function(data){
			$("#User_districtid").html(data).focus();
			$("#User_wardid").html("<option>----------</option>");
		}
		
	});
};
$.fn.changeDistrictRegister = function($id){
	$.ajax({
		url:"'.Yii::app()->createUrl('address/loadward').'",
		type:"GET",
		dataType:"json",
		data:{ajax:1,id:$id},
		success:function(data){
			$("#User_wardid").html(data).focus();
		}
		
	});
};


',CClientScript::POS_LOAD);
?>