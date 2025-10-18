<?php
/* @var $this MenuController */
/* @var $model Menu */
/* @var $form CActiveForm */
$this->widget('application.extensions.magnificpopup.MagnificPopup', array(
			'target'=>'#loadselectarticle, #changemenuitem',
			'config'=>array('type'=>'iframe'),
			)
		);
?>
<script>
function addChangeMenu(ctr,act){
	parent.jQuery.magnificPopup.close();
	$("#idcontroller").val(ctr);
	$("#idaction").val(act);
	<?php if(!$model->isNewRecord): ?>
	Trananh.submitaction('<?php echo Yii::app()->createUrl('menu/apply',array('id'=>$model->id)); ?>');
	<?php endif; ?>
}
</script>
<div class="content">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'adminForm',
	'htmlOptions'=>array('name'=>'adminForm','class'=>'form-horizontal row-fluid'),
	'enableAjaxValidation'=>false,
)); ?>
<div class="row">
	<div class="col-md-8">
	<?php echo $form->errorSummary($model); ?>

	<div class="form-group">
		<?php echo $form->labelEx($model,'title',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
		<?php echo $form->textField($model,'title',array('class'=>'form-control','size'=>60,'maxlength'=>255)); ?>
		<?php echo $form->error($model,'title'); ?>
        </div>
	</div>

	<div class="form-group">
		<?php echo $form->labelEx($model,'alias',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
		<?php echo $form->textField($model,'alias',array('class'=>'form-control','size'=>60,'maxlength'=>255)); ?>
		<?php echo $form->error($model,'alias'); ?>
        </div>
	</div>
    
	<?php if($model->type == 'link'): ?>
	<div class="form-group">
		<?php echo $form->labelEx($model,'link',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        	<div class="row">
            	<div class="col-xs-7">
		<?php echo $form->textField($model,'link',array('class'=>'form-control','size'=>60,'maxlength'=>1024,'placeholder'=>'http://domain.com')); ?>
		<?php echo $form->error($model,'link'); ?>
        		</div>
                <?php if(!$model->isNewRecord): ?>
                <div class="col-xs-2">
                	<a href="<?php echo At::url('menu/loadmenuitem'); ?>" id="changemenuitem" class="btn btn-warning mini"><?php echo At::lang('Change Menu'); ?></a>
                </div>
                <?php endif; ?>
        	</div>
        </div>
        <?php echo $form->hiddenField($model,'ctrl',array('class'=>'form-control','id'=>'idcontroller')); ?>
        <?php echo $form->hiddenField($model,'act',array('class'=>'form-control','id'=>'idaction')); ?>
	</div>
    <?php else: ?>
    <div class="form-group">
        <?php echo $form->labelEx($model,'ctrl',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        	<div class="row">
            	<div class="col-xs-3">
			        <?php echo $form->textField($model,'ctrl',array('class'=>'form-control','readonly'=>'readonly','size'=>50,'maxlength'=>50,'id'=>'idcontroller')); ?>
            	</div>
                <div class="col-xs-3">
			        <?php echo $form->textField($model,'act',array('class'=>'form-control','readonly'=>'readonly','size'=>50,'maxlength'=>50,'id'=>'idaction')); ?>
            	</div>
                <?php if(!$model->isNewRecord): ?>
                <div class="col-xs-2">
                	<a href="<?php echo At::url('menu/loadmenuitem'); ?>" id="changemenuitem" class="btn btn-warning mini"><?php echo At::lang('Change Menu'); ?></a>
                </div>
                <?php endif; ?>
        	</div>
      
        </div>
    </div>
    <?php endif; ?>

	<div class="form-group">
		<?php echo $form->labelEx($model,'published',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-4">
		<?php //echo $form->dropdownList($model,'published',Helper::Published(),array('class'=>'form-control')); ?>
         <div class="make-switch " data-on="success" data-off="danger" data-on-label="<?php echo At::lang('ON'); ?>" data-off-label="<?php echo At::lang('OFF'); ?>">
		<?php echo $form->checkBox($model,'published'); ?>
		</div>
		<?php echo $form->error($model,'published'); ?>
        </div>
	</div>
<?php 
$menu_parents = Menu::getOptions($model->menutype,$model->id);
/* if(!$model->isNewRecord){
	if(isset($menu_parents[$model->id])){
		unset($menu_parents[$model->id]);
	}
}

 */ ?>
	<div class="form-group">
		<?php echo $form->labelEx($model,'parent_id',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-4">
		<?php echo $form->dropdownList($model,'parent_id',$menu_parents,array('class'=>'form-control',)); ?>
		<?php echo $form->error($model,'parent_id'); ?>
        </div>
	</div>


	<div class="form-group">
		<?php echo $form->labelEx($model,'browserNav',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-4">
		<?php echo $form->dropdownList($model,'browserNav',Helper::browserNav(),array('class'=>'form-control',)); ?>
		<?php echo $form->error($model,'browserNav'); ?>
        </div>
	</div>

	<div class="form-group">
		<?php echo $form->labelEx($model,'img',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
		<?php echo $form->fileField($model,'img',array('class'=>'form-file')); ?>
		<?php echo $form->error($model,'img'); ?>
        </div>
	</div>



	<div class="form-group">
		<?php echo $form->labelEx($model,'home',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-4">
		<?php //echo $form->dropdownList($model,'home',Helper::Published(),array('class'=>'form-control')); ?>
         <div class="make-switch " data-on="success" data-off="danger" data-on-label="<?php echo At::lang('Yes'); ?>" data-off-label="<?php echo At::lang('No'); ?>">
		<?php echo $form->checkBox($model,'home'); ?>
		</div>
		<?php echo $form->error($model,'home'); ?>
        </div>
	</div>

	<div class="form-group">
		<?php echo $form->labelEx($model,'ordering',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-2">
		<?php echo $form->textField($model,'ordering',array('class'=>'form-control')); ?>
		<?php echo $form->error($model,'ordering'); ?>
        </div>
	</div>
    

	<div class="form-group">
		<?php echo $form->labelEx($model,'metakey',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
		<?php echo $form->textArea($model,'metakey',array('class'=>'form-control','rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($model,'metakey'); ?>
        </div>
	</div>

	<div class="form-group">
		<?php echo $form->labelEx($model,'metadesc',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
		<?php echo $form->textArea($model,'metadesc',array('class'=>'form-control','rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($model,'metadesc'); ?>
        </div>
	</div>

	<div class="form-group">
     <div class="col-sm-offset-2 col-sm-9">
		<?php echo CHtml::submitButton(At::lang('Save'),array('class'=>'btn btn-primary'));?>
        <a class="btn btn-danger" href="<?php echo $this->createUrl('admin',array('menutype'=>$model->menutype));?>"><?php echo At::lang('Cancel');?></a>
	</div>
    </div>
    </div>
    <div class="col-md-4">
        <div class="panel-group" id="accordion">
              <div class="panel panel-danger">
                 <div class="panel-heading">
                    <h3 class="panel-title"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapseOne"><i class="fa fa-heart"></i> <?php echo At::lang('Menu Params'); ?></a> </h3>
                 </div>
                 <div id="collapseOne" class="panel-collapse collapse in">
                    <div class="panel-body">
                    <?php if($model->type =='link'): ?>
    <?php else: ?>
    	<?php Menu::loadFormParams('protected'.DS.'views'.DS.$model->ctrl.DS.$model->act.'.xml',$model->params); ?>
    <?php endif; ?>
                    </div>
                 </div>
              </div>
              <div class="panel panel-primary">
                 <div class="panel-heading">
                    <h3 class="panel-title"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo"><i class="fa fa-wrench"></i> <?php echo At::lang('Menu Config'); ?></a> </h3>
                 </div>
                 <div id="collapseTwo" class="panel-collapse collapse">
                    <div class="panel-body">
                    <?php 
						$lRegister = new LRegistry;
						$lRegister->loadJson($model->params);
					?>
                    <div class="form-group">
					<label class="col-lg-12"><?php echo At::lang('Document Title'); ?></label>
					<div class="col-lg-12">
                    <input type="text" name="params[pagetitle]" value="<?php echo $lRegister->get('pagetitle',''); ?>" class="form-control" placeholder="<?php echo At::lang('Enter dcoument title'); ?>" />
         			</div></div>
                    <div class="form-group">
					<label class="col-lg-12"><?php echo At::lang('Show Page Title'); ?></label>
					<div class="col-lg-12">
					<?php echo CHtml::dropDownList("params[showpagetitle]",$lRegister->get('showpagetitle',0),Helper::State(), array('class'=>'form-control'));	 ?>
         			</div></div>
                    <div class="form-group">
					<label class="col-lg-12"><?php echo At::lang('Page Heading'); ?></label>
					<div class="col-lg-12">
                    <input type="text" name="params[pageheading]" value="<?php echo $lRegister->get('pageheading',''); ?>" class="form-control" placeholder="<?php echo At::lang('Enter page heading title'); ?>" />
         			</div></div>
                    <hr />
                    <div class="form-group">
					<label class="col-lg-12"><?php echo At::lang('Menu Class'); ?></label>
					<div class="col-lg-12">
                    <input type="text" name="params[menuclass]" value="<?php echo $lRegister->get('menuclass',''); ?>" class="form-control" />
         			</div></div>
                    <div class="form-group">
					<label class="col-lg-12"><?php echo At::lang('Item Class'); ?></label>
					<div class="col-lg-12">
                    <input type="text" name="params[itemclass]" value="<?php echo $lRegister->get('itemclass',''); ?>" class="form-control" />
         			</div></div>
                    <div class="form-group">
					<label class="col-lg-12"><?php echo At::lang('Page Class'); ?></label>
					<div class="col-lg-12">
                    <input type="text" name="params[pageclass]" value="<?php echo $lRegister->get('pageclass',''); ?>" class="form-control" />
         			</div></div>
                    <div class="form-group">
					<label class="col-lg-12"><?php echo At::lang('Icon Menu'); ?></label>
					<div class="col-lg-12">
                    <input type="text" name="params[icon]" value="<?php echo $lRegister->get('icon',''); ?>" class="form-control"  placeholder="Icon menu: fa-bar"/>
         			</div></div>
                    
                    <div class="form-group">
					<label class="col-lg-12"><?php echo At::lang('Layout [not using]'); ?></label>
					<div class="col-lg-12">
                    <?php echo CHtml::dropdownList("params[layout]",$lRegister->get('layout',''),Template::themeLayout(),array('class'=>'form-control')); ?>
         			</div></div>
                    
                    </div>
                 </div>
              </div>
              
           </div>
    </div>
</div>
<?php $this->endWidget(); ?>

</div><!-- form -->