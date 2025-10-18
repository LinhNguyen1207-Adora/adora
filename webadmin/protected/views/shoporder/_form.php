<?php
/* @var $this ShoporderController */
/* @var $model ShopOrder */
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
	<div class="col-sm-6">
    	<div class="form-group">
			<?php echo $form->labelEx($model,'fullname',array('class'=>'col-sm-3 control-label')); ?>
            <div class="col-sm-7">
                    <?php echo $form->textField($model,'fullname',array('class'=>'form-control','placeholder'=>'Enter fullname','size'=>60,'maxlength'=>100)); ?>
                    <?php echo $form->error($model,'fullname'); ?>
            </div>
        </div>
    
        <div class="form-group">
            <?php echo $form->labelEx($model,'email',array('class'=>'col-sm-3 control-label')); ?>
            <div class="col-sm-7">
                    <?php echo $form->textField($model,'email',array('class'=>'form-control','placeholder'=>'Enter email','size'=>60,'maxlength'=>100)); ?>
                    <?php echo $form->error($model,'email'); ?>
            </div>
        </div>
    
        <div class="form-group">
            <?php echo $form->labelEx($model,'phone',array('class'=>'col-sm-3 control-label')); ?>
            <div class="col-sm-7">
                    <?php echo $form->textField($model,'phone',array('class'=>'form-control','placeholder'=>'Enter phone','size'=>50,'maxlength'=>50)); ?>
                    <?php echo $form->error($model,'phone'); ?>
            </div>
        </div>
    
        <div class="form-group">
            <?php echo $form->labelEx($model,'state',array('class'=>'col-sm-3 control-label')); ?>
            <div class="col-sm-7">
                    <?php echo $form->dropdownList($model,'state',Helper::getState(),array('class'=>'form-control','placeholder'=>'Enter status')); ?>
                    <?php echo $form->error($model,'state'); ?>
            </div>
        </div>
    <div class="form-group">
			<?php echo $form->labelEx($model,'shipping_price',array('class'=>'col-sm-3 control-label')); ?>
            <div class="col-sm-7">
                    <?php echo $form->textField($model,'shipping_price',array('class'=>'form-control','placeholder'=>'Nhập phí vận chuyển')); ?>
                    <?php echo $form->error($model,'shipping_price'); ?>
            </div>
        </div>
        <div class="form-group">
            <?php echo $form->labelEx($model,'note',array('class'=>'col-sm-3 control-label')); ?>
            <div class="col-sm-7">
                    <?php echo $form->textArea($model,'note',array('class'=>'form-control','placeholder'=>'Enter note','rows'=>6, 'cols'=>50)); ?>
                    <?php echo $form->error($model,'note'); ?>
            </div>
        </div>
    </div>
    <div class="col-sm-6">
    	<div class="form-group">
			<?php echo $form->labelEx($model,'province',array('class'=>'col-sm-4 control-label')); ?>
            <div class="col-sm-7">
                    <?php echo $form->dropdownList($model,'province',Address::provinces(),array('class'=>'form-control','onchange'=>'$.fn.changeProvinceRegister(this.value);')); ?>
                    <?php echo $form->error($model,'province'); ?>
            </div>
        </div>
    
        <div class="form-group">
            <?php echo $form->labelEx($model,'district',array('class'=>'col-sm-4 control-label')); ?>
            <div class="col-sm-7">
                   <?php echo $form->dropdownList($model,'district',Address::getDistricts($model->province),array('class'=>'form-control','empty'=>At::lang('[-- Select district --]'),'onchange'=>'$.fn.changeDistrictRegister(this.value);')); ?>
                    <?php echo $form->error($model,'district'); ?>
            </div>
        </div>
    
        <div class="form-group">
            <?php echo $form->labelEx($model,'ward',array('class'=>'col-sm-4 control-label')); ?>
            <div class="col-sm-7">
                <?php echo $form->dropdownList($model,'ward',Address::getChildrens($model->district),array('class'=>'form-control','empty'=>At::lang('[-- Select ward --]'))); ?>
                    <?php echo $form->error($model,'ward'); ?>
            </div>
        </div>
    
    	<div class="form-group">
            <?php echo $form->labelEx($model,'address_num',array('class'=>'col-sm-4 control-label')); ?>
            <div class="col-sm-7">
                    <?php echo $form->textField($model,'address_num',array('class'=>'form-control','placeholder'=>'Số nhà','size'=>60,'maxlength'=>300)); ?>
                    <?php echo $form->error($model,'address_num'); ?>
            </div>
        </div>
        <div class="form-group">
            <?php echo $form->labelEx($model,'address',array('class'=>'col-sm-4 control-label')); ?>
            <div class="col-sm-7">
                    <?php echo $form->textField($model,'address',array('class'=>'form-control','placeholder'=>'Enter address','size'=>60,'maxlength'=>300)); ?>
                    <?php echo $form->error($model,'address'); ?>
            </div>
        </div>
    
        <div class="form-group">
            <?php echo $form->labelEx($model,'addresstype',array('class'=>'col-sm-4 control-label')); ?>
            <div class="col-sm-7">
                    <?php echo $form->dropdownList($model,'addresstype',Helper::addressType(),array('class'=>'form-control','placeholder'=>'Enter addresstype')); ?>
                    <?php echo $form->error($model,'addresstype'); ?>
            </div>
        </div>
        <div class="form-group">
			<?php echo $form->labelEx($model,'method_id',array('class'=>'col-sm-4 control-label')); ?>
            <div class="col-sm-7">
                    <?php echo $form->dropdownList($model,'method_id',ShopMethod::getOptions(),array('class'=>'form-control','placeholder'=>'Enter method_id')); ?>
                    <?php echo $form->error($model,'method_id'); ?>
            </div>
        </div>
        
        <div class="form-group">
			<?php echo $form->labelEx($model,'total_price',array('class'=>'col-sm-4 control-label')); ?>
            <div class="col-sm-7">
                    <p class="form-control-static"><?php echo Helper::onFormatPrice($model->total_price,''); ?> + <?php echo Helper::onFormatPrice($model->shipping_price,''); ?> = <?php echo Helper::onFormatPrice($model->total_price + $model->shipping_price,''); ?></p>
            </div>
        </div>
    </div>
</div>
	
	
	<div class="form-actions row-fluid">
    <div class="span3 visible-desktop"></div>
      <div class="span7 ">
		<a class="btn btn-danger" href="<?php echo $this->createUrl('admin');?>"><i class="fa fa-reply"></i> DS đơn hàng</a>
		<?php echo CHtml::submitButton('Lưu cập nhật',array('class'=>'btn btn-primary'));?>
        
	</div>
    </div>
<?php $this->endWidget(); ?>
</div><!-- form -->