<?php
/* @var $this CategoriesController */
/* @var $model Categories */

$this->breadcrumbs=array(
	At::lang('Categories','Categories')=>array('admin'),
	At::lang('Edit language'),
);

$this->menu=array(
	array('label'=>At::lang('New'), 'url'=>array('create'), 'linkOptions'=>array('class'=>'btn btn-success')),
	array('label'=>At::lang('Save'), 
				'linkOptions'=>array(
							'class'=>'btn btn-success',
							'onclick'=>'SubmitAdminForm("");')),
	array('label'=>At::lang('Cancel'), 'url'=>array('admin'), 'linkOptions'=>array('class'=>'btn btn-danger')),
);
?>
<div class="row">
    <div class="col-md-12">
        <div class="box border">
                    <div class="box-title">
                        <h4><i class="fa fa-bars"></i> <?php echo $post->title; ?></h4>
                    </div>
                    <div class="box-body">
                        <div class="row">
                              <div class="dataTables_header clearfix">
                              <div class="col-md-12">
                                  <p class="btn-toolbar">
                                      <a class="btn btn-danger" href="<?php echo $this->createUrl('admin'); ?>"><i class="fa fa-back"></i> <?php echo At::lang('Back'); ?> danh sách SP</a>  
                                      <a class="btn btn-primary" onClick="Trananh.submitbutton();"><i class="fa fa-save"></i> <?php echo At::lang('Save'); ?></a>
                                  </p>
                                </div>
                            </div>
                        </div>
                        <div class="divide-20"></div>

						<div class="form-CategoriesLang"> 

							<?php $form=$this->beginWidget('CActiveForm', array( 
                                'id'=>'adminForm',
								'htmlOptions'=>array('name'=>'adminForm','class'=>'form-horizontal row-fluid'),
                                'enableAjaxValidation'=>false,
                            )); ?>
                            
                                <?php echo $form->errorSummary($model,null,null,array('class'=>'alert alert-danger')); ?>              
                                <div class="form-group">
									<?php echo $form->labelEx($model,'title',array('class'=>'col-sm-2 control-label')); ?>
                                    <div class="col-sm-9">
                                    <?php echo $form->textField($model,'title',array('class'=>'form-control','size'=>60,'maxlength'=>255,'placeholder'=>'Nhập tiêu đề tiếng ->'.$language_text)); ?>
                                    <?php echo $form->error($model,'title'); ?>
                                    </div>
                                </div>
                           
                                <div class="form-group"> 
                                    <?php echo $form->labelEx($model,'language',array('class'=>'col-md-2 control-label')); ?>
                                    <div class="col-md-10"> 
                                        <?php echo $form->hiddenField($model,'language'); ?><span><?php echo $language_text; ?></span>
                                        <?php echo $form->error($model,'language'); ?>
                                    </div> 
                                </div> 

                            
                                <div class="form-group">

		<?php echo $form->labelEx($model,'introtext',array('class'=>'col-sm-2 control-label')); ?>

        <div class="col-sm-9">

                <?php        $this->widget('ext.ACKEditor.ACKEditor', array(

						'model'=>$model,

						'attribute'=>'introtext',

			));

         ?>        		<?php echo $form->error($model,'introtext'); ?>

        </div>

	</div>

	<div class="form-group">

		<?php echo $form->labelEx($model,'content',array('class'=>'col-sm-2 control-label')); ?>

        <div class="col-sm-9">

                <?php        $this->widget('ext.ACKEditor.ACKEditor', array(

						'model'=>$model,

						'attribute'=>'content',

			));

         ?>        		<?php echo $form->error($model,'content'); ?>

        </div>

	</div>

    <div class="form-group">

		<?php echo $form->labelEx($model,'promotion',array('class'=>'col-sm-2 control-label')); ?>

        <div class="col-sm-9">

                <?php        $this->widget('ext.ACKEditor.ACKEditor', array(

						'model'=>$model,

						'attribute'=>'promotion',

			));

         ?>        		<?php echo $form->error($model,'promotion'); ?>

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

                            
                            
                               <div class="form-actions row-fluid">
    <div class="span3 visible-desktop"></div>
      <div class="span7 ">
      	<a class="btn btn-danger" href="<?php echo $this->createUrl('admin');?>"><i class="fa fa-reply"></i> <?php echo At::lang('Cancel');?></a>
		<?php echo CHtml::submitButton(At::lang('Save'),array('class'=>'btn btn-primary'));?>
        <?php if(!$model->isNewRecord): ?>
        <a href="<?php echo $this->createUrl('removelanguage',array('id'=>$model->id)); ?>" class="btn btn-warning"><i class="fa fa-trash-o"></i> Xóa bản dịch này</a>
        <?php endif; ?>
	</div>
    </div>
                             <?php echo $form->hiddenField($model,'post_id'); ?>
                            <?php $this->endWidget(); ?>
                            
                            </div>
                    </div>
                </div>
    </div>
</div>