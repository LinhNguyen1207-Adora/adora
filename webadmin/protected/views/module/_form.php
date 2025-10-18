<?php
/* @var $this ModuleController */
/* @var $model Module */
/* @var $form CActiveForm */


?>

<div class="content">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'adminForm',
	'htmlOptions'=>array('name'=>'adminForm','class'=>'form-horizontal row-fluid'),
	'enableAjaxValidation'=>false,
)); ?>

	<?php echo $form->errorSummary($model); ?>
<div class="row">
	<div class="col-md-8">
    	<div class="form-group">
			<?php echo $form->labelEx($model,'title',array('class'=>'col-sm-2 control-label')); ?>
            <div class="col-sm-9">
            <?php echo $form->textField($model,'title',array('class'=>'form-control','size'=>60,'maxlength'=>100)); ?>
            <?php echo $form->error($model,'title'); ?>
            </div>
        </div>
        <div class="form-group">
			<?php echo $form->labelEx($model,'showtitle',array('class'=>'col-sm-2 control-label')); ?>
            <div class="col-sm-5">
            <?php //echo $form->dropdownList($model,'showtitle',Helper::State(),array('class'=>'form-control')); ?>
             <div class="make-switch " data-on="success" data-off="danger" data-on-label="<?php echo At::lang('Yes'); ?>" data-off-label="<?php echo At::lang('No'); ?>">
		<?php echo $form->checkBox($model,'showtitle'); ?>
		</div>
            <?php echo $form->error($model,'showtitle'); ?>
            </div>
        </div>
    
        <div class="form-group">
            <?php echo $form->labelEx($model,'position',array('class'=>'col-sm-2 control-label')); ?>
            <div class="col-sm-5">
            <?php echo $form->dropdownList($model,'position',Yii::app()->params['positions'],array('class'=>'form-control')); ?>
            <?php echo $form->error($model,'position'); ?>
            </div>
        </div>
        <div class="form-group">
            <?php echo $form->labelEx($model,'published',array('class'=>'col-sm-2 control-label')); ?>
            <div class="col-sm-5">
            <?php //echo $form->dropdownList($model,'published',Helper::Published(),array('class'=>'form-control')); ?>
             <div class="make-switch " data-on="success" data-off="danger" data-on-label="<?php echo At::lang('ON'); ?>" data-off-label="<?php echo At::lang('OFF'); ?>">
		<?php echo $form->checkBox($model,'published'); ?>
		</div>
            <?php echo $form->error($model,'published'); ?>
            </div>
        </div>
        
        <div class="form-group">
			<?php echo $form->labelEx($model,'ordering',array('class'=>'col-sm-2 control-label')); ?>
            <div class="col-sm-5">
            <?php echo $form->textField($model,'ordering',array('class'=>'form-control')); ?>
            <?php echo $form->error($model,'ordering'); ?>
            </div>
        </div>
        
    	<?php if($model->module =='custom'): ?>
    	<div class="form-group">
		<?php echo $form->labelEx($model,'content',array('class'=>'col-sm-2 control-label')); ?>
            <div class="col-sm-12">
            <?php //echo $form->textArea($model,'content',array('class'=>'form-control','rows'=>6, 'cols'=>50)); ?>
            <?php 
			$this->widget('ext.ACKEditor.ACKEditor', array(
						'model'=>$model,
						'attribute'=>'content',
			)); 
			 ?>
            <?php echo $form->error($model,'content'); ?>
            </div>
        </div>
        <?php endif; ?>
    
    </div>
    <div class="col-md-4">
        <div class="panel-group" id="accordion">
              <div class="panel panel-danger">
                 <div class="panel-heading">
                    <h3 class="panel-title"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapseOne"><i class="fa fa-bell"></i> <?php echo At::lang('Module Params'); ?></a> </h3>
                 </div>
                 <div id="collapseOne" class="panel-collapse collapse in">
                    <div class="panel-body">
                    <?php Menu::loadFormParams('protected'.DS.'widgets'.DS.$model->module.DS.$model->module.'.xml',$model->params); ?>
                    </div>
                 </div>
              </div>
              <div class="panel panel-primary">
                 <div class="panel-heading">
                    <h3 class="panel-title"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo"><i class="fa fa-wrench"></i> <?php echo At::lang('Module Config'); ?></a> </h3>
                 </div>
                 <div id="collapseTwo" class="panel-collapse collapse">
                    <div class="panel-body">
                    <?php 
						$lRegister = new LRegistry;
						$lRegister->loadJson($model->params);
					?>
                    <div class="form-group">
					<label class="col-lg-12"><?php echo At::lang('Module Class sfx'); ?></label>
					<div class="col-lg-12">
                    <input type="text" name="params[moduleclass_sfx]" value="<?php echo $lRegister->get('moduleclass_sfx',''); ?>" class="form-control" />
         			</div></div>
                    
                    </div>
                 </div>
              </div>
              
           </div>
    </div>
</div>
	

	


	<div class="form-actions">
    <div class="span3 visible-desktop"></div>
      <div class="span7 ">
		<button class="btn btn-primary"><i class="fa fa-save"></i> <?php echo At::lang('Save'); ?></button>
        <a class="btn btn-danger" href="<?php echo $this->createUrl('admin');?>"><i class="fa fa-reply"></i> <?php echo At::lang('Cancel');?></a>
	</div>
    </div>
<?php echo $form->hiddenField($model,'module',array('class'=>'form-control','size'=>50,'maxlength'=>50)); ?>
<?php $this->endWidget(); ?>

</div><!-- form -->