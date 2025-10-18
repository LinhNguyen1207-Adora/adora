<?php
/* @var $this CategoriesController */
/* @var $model Categories */
/* @var $form CActiveForm */
?>

<div class="content">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'adminForm',
	'htmlOptions'=>array('name'=>'adminForm','class'=>'form-horizontal row-fluid'),
	'enableAjaxValidation'=>false,
)); 
?>
	<?php echo $form->errorSummary($model); ?>
    
	<div class="form-group">
		<?php echo $form->labelEx($model,'title',array('class'=>'col-sm-2 control-label')); ?>
		<div class="col-sm-9">
		<?php echo $form->textField($model,'title',array('class'=>'form-control','size'=>60,'maxlength'=>255,'placeholder'=>At::lang('Category name'))); ?>
		<?php echo $form->error($model,'title'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'alias',array('class'=>'col-sm-2 control-label')); ?>
		<div class="col-sm-9">
		<?php echo $form->textField($model,'alias',array('class'=>'form-control','size'=>60,'maxlength'=>255,'placeholder'=>At::lang('Category alias'))); ?>
		<?php echo $form->error($model,'alias'); ?>
        </div>
	</div>
    
    <div class="form-group">
		<?php echo $form->labelEx($model,'parent_id',array('class'=>'col-sm-2 control-label')); ?>
		<div class="col-sm-4">
		<?php echo $form->dropdownList($model,'parent_id',Categories::getOptions(),array('class'=>'form-control')); ?>
		<?php echo $form->error($model,'parent_id'); ?>
        </div>
	</div>
    
    <div class="form-group">
		<?php echo $form->labelEx($model,'state',array('class'=>'col-sm-2 control-label')); ?>
		<div class="col-sm-4">
		<?php echo $form->dropdownList($model,'state',Helper::Published(),array('class'=>'form-control')); ?>
		<?php echo $form->error($model,'state'); ?>
        </div>
	</div>
    
    <div class="form-group">
		<?php echo $form->labelEx($model,'ordering',array('class'=>'col-sm-2 control-label')); ?>
		<div class="col-sm-4">
		<?php echo $form->textField($model,'ordering',array('class'=>'form-control','size'=>60,'maxlength'=>255,)); ?>
		<?php echo $form->error($model,'ordering'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'description',array('class'=>'control-label col-sm-2')); ?>
		<div class="col-sm-9">
		<?php 
			$this->widget('ext.ACKEditor.ACKEditor', array(
						'model'=>$model,
						'attribute'=>'description',
			)); 
		?>
		<?php echo $form->error($model,'description'); ?>
        </div>
	</div>


	<div class="form-group">
		<?php echo $form->labelEx($model,'metakey',array('class'=>'control-label col-sm-2')); ?>
		<div class="col-sm-9">
		<?php echo $form->textArea($model,'metakey',array('class'=>'form-control','rows'=>3, 'cols'=>50,'placeholder'=>At::lang('Enter keyword SEO'))); ?>
		<?php echo $form->error($model,'metakey'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'metadesc',array('class'=>'control-label col-sm-2')); ?>
		<div class="col-sm-9">
		<?php echo $form->textArea($model,'metadesc',array('class'=>'form-control','rows'=>3, 'cols'=>50,'placeholder'=>At::lang('Enter description keyword SEO'))); ?>
		<?php echo $form->error($model,'metadesc'); ?>
        </div>
	</div>

    
    <div class="form-group">
		<?php echo $form->labelEx($model,'tags',array('class'=>'control-label col-sm-2')); ?>
		<div class="col-sm-9">
		<?php //echo $form->textField($model,'tags',array('class'=>'span8','size'=>60,'maxlength'=>128)); ?>
         <?php $this->widget('CAutoComplete', array(
			'model'=>$model,
			'attribute'=>'tags',
			'url'=>array('suggestTags'),
			'multiple'=>true,
			'htmlOptions'=>array('class'=>'form-control','placeholder'=>At::lang('Enter tag SEO: tag1, tag2, tag3, ..')),
		)); ?>
        <p class="hint"><?php echo Yii::t('admin','Please separate different tags with commas.');?></p>
		<?php echo $form->error($model,'tags'); ?>
        </div>
	</div>
	<div class="form-group">
<?php 
$lRegister = new LRegistry;
$lRegister->loadJson($model->params);

 ?>
    	<label class="control-label col-sm-2"><?php echo At::lang('Params'); ?></label>
        <div class="col-sm-9">
        	<a onClick="$('.showparams').toggle();" class="btn btn-info btn-icon input-block-level"><i class="fa fa-bell"></i> <?php echo At::lang('Configuration Params'); ?></a>
        	<div class="showparams" style="display:none;">
            	<div class="form-group">
					<label class="control-label col-sm-2"><?php echo At::lang('Color'); ?></label>
                    <div class="col-sm-4">
                    	<input type="text" name="params[color]" class="form-control" value="<?php echo $lRegister->get('color'); ?>"/>
                    </div>
                </div>
                <div class="form-group">
					<label class="control-label col-sm-2"><?php echo At::lang('Layout'); ?></label>
                    <div class="col-sm-4">
                    	<input type="text" name="params[layout]" class="form-control" value="<?php echo $lRegister->get('layout'); ?>"/>
                    </div>
                </div>
            </div>
        </div>
    </div>
	<div class="form-actions">
    <div class="span3 visible-desktop"></div>
      <div class="span7 ">
		<a class="btn btn-danger" href="<?php echo $this->createUrl('admin');?>"><?php echo At::lang('Cancel');?></a>
		<?php echo CHtml::submitButton(At::lang('Save'),array('class'=>'btn btn-success'));?>
        
	</div>
    </div>

<?php $this->endWidget(); ?>
</div>