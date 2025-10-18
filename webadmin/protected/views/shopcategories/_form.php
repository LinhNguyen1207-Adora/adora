<?php

/* @var $this ShopcategoriesController */

/* @var $model ShopCategories */

/* @var $form CActiveForm */

Yii::app()->clientScript->registerScriptFile(BASE_URL.'/ckfinder/ckfinder.js');

?>

<script type="text/javascript">
function SetFileField( field, fileUrl )
{
 document.getElementById( field ).value = fileUrl ;
}
function BrowseServer(field)
{
  CKFinder.popup( '../../', null, null, function(url) {SetFileField(field, url)} ) ;
}
</script>


<div class="content">
<?php $form=$this->beginWidget('CActiveForm', array(

	'id'=>'adminForm',

	'htmlOptions'=>array('name'=>'adminForm','class'=>'form-horizontal row-fluid'),

	'enableAjaxValidation'=>false,

)); ?>



	<?php echo $form->errorSummary($model,null,null,array('class'=>'alert alert-danger')); ?>





	<div class="form-group">

		<?php echo $form->labelEx($model,'title',array('class'=>'col-sm-2 control-label')); ?>

        <div class="col-sm-9">

        		<?php echo $form->textField($model,'title',array('class'=>'form-control','placeholder'=>'Enter title','size'=>60,'maxlength'=>255)); ?>

        		<?php echo $form->error($model,'title'); ?>

        </div>

	</div>



	<div class="form-group">

		<?php echo $form->labelEx($model,'alias',array('class'=>'col-sm-2 control-label')); ?>

        <div class="col-sm-9">

        		<?php echo $form->textField($model,'alias',array('class'=>'form-control','placeholder'=>'Enter alias','size'=>60,'maxlength'=>255)); ?>

        		<?php echo $form->error($model,'alias'); ?>

        </div>

	</div>

    <div class="form-group">

		<?php echo $form->labelEx($model,'title_short',array('class'=>'col-sm-2 control-label')); ?>

        <div class="col-sm-9">

        		<?php echo $form->textField($model,'title_short',array('class'=>'form-control','placeholder'=>'Enter title_short','size'=>60,'maxlength'=>255)); ?>

        		<?php echo $form->error($model,'title_short'); ?>

        </div>

	</div>

    

    <div class="form-group">

		<?php echo $form->labelEx($model,'parent_id',array('class'=>'col-sm-2 control-label')); ?>

        <div class="col-sm-5">

        		<?php echo $form->dropdownList($model,'parent_id',ShopCategories::getOptions(),array('class'=>'form-control',)); ?>

        		<?php echo $form->error($model,'parent_id'); ?>

        </div>

	</div>



	<div class="form-group">

		<?php echo $form->labelEx($model,'state',array('class'=>'col-sm-2 control-label')); ?>

        <div class="col-sm-9">

               	<div class="make-switch " data-on="success" data-off="danger" data-on-label="<?php echo At::lang('ON'); ?>" data-off-label="<?php echo  At::lang('OFF'); ?>">

		<?php echo $form->checkBox($model,'state'); ?>		</div>

        		<?php echo $form->error($model,'state'); ?>

        </div>

	</div>



	

	<div class="form-group">

		<?php echo $form->labelEx($model,'image',array('class'=>'control-label col-sm-2')); ?>

		<div class="col-sm-9">

        	<div class="row">

            	<div class="col-xs-6">

		<?php echo $form->textField($model,'image',array('class'=>'form-control')); ?>

        		</div>

                <div class="col-xs-2">

                <a onClick="BrowseServer('<?php echo CHtml::activeId($model,'image'); ?>');" class="btn btn-info"><?php echo At::lang('Select image','Content'); ?></a>

        		</div>

	        </div>

		<?php echo $form->error($model,'image'); ?>

        </div>

	</div>

    <div class="form-group">

		<?php echo $form->labelEx($model,'image_thumb',array('class'=>'control-label col-sm-2')); ?>

		<div class="col-sm-9">

        	<div class="row">

            	<div class="col-xs-6">

		<?php echo $form->textField($model,'image_thumb',array('class'=>'form-control','placeholder'=>'Ảnh kích thước 64x64px hoặc 128x128px',)); ?>

        		</div>

                <div class="col-xs-2">

                <a onClick="BrowseServer('<?php echo CHtml::activeId($model,'image_thumb'); ?>');" class="btn btn-info"><?php echo At::lang('Select image','Content'); ?></a>

        		</div>

	        </div>

		<?php echo $form->error($model,'image_thumb'); ?>

        </div>

	</div>

	<div class="form-group">

		<?php echo $form->labelEx($model,'ordering',array('class'=>'col-sm-2 control-label')); ?>

        <div class="col-sm-3">

        		<?php echo $form->textField($model,'ordering',array('class'=>'form-control','placeholder'=>'Enter ordering')); ?>

        		<?php echo $form->error($model,'ordering'); ?>

        </div>

	</div>
	<div class="form-group">

		<?php echo $form->labelEx($model,'introtext',array('class'=>'col-sm-2 control-label')); ?>

        <div class="col-sm-9">

             <?php echo $form->textArea($model,'introtext',array('class'=>'form-control','placeholder'=>'Nôi dung giới thiệu','rows'=>4)); ?>

             <?php echo $form->error($model,'introtext'); ?>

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

		<?php echo $form->labelEx($model,'metadesc',array('class'=>'col-sm-2 control-label')); ?>

        <div class="col-sm-9">

        		<?php echo $form->textArea($model,'metadesc',array('class'=>'form-control','placeholder'=>'Enter metadesc','rows'=>6, 'cols'=>50)); ?>

        		<?php echo $form->error($model,'metadesc'); ?>

        </div>

	</div>



	<div class="form-group">

		<?php echo $form->labelEx($model,'metakey',array('class'=>'col-sm-2 control-label')); ?>

        <div class="col-sm-9">

        		<?php echo $form->textArea($model,'metakey',array('class'=>'form-control','placeholder'=>'Enter metakey','rows'=>6, 'cols'=>50)); ?>

        		<?php echo $form->error($model,'metakey'); ?>

        </div>

	</div>



    <div class="form-group">

		<?php echo $form->labelEx($model,'url_more',array('class'=>'col-sm-2 control-label')); ?>

        <div class="col-sm-9">

        		<?php echo $form->textField($model,'url_more',array('class'=>'form-control','placeholder'=>'Nhập liên kết khác','size'=>60,'maxlength'=>255)); ?>

        		<?php echo $form->error($model,'url_more'); ?>

        </div>

	</div>

    <div class="form-group">

		<?php echo $form->labelEx($model,'url_rel',array('class'=>'col-sm-2 control-label')); ?>

        <div class="col-sm-9">

        		<?php echo $form->textField($model,'url_rel',array('class'=>'form-control','placeholder'=>'nofollow','size'=>60,'maxlength'=>255)); ?>

        		<?php echo $form->error($model,'url_rel'); ?>

        </div>

	</div>

        

     <div class="form-group">

		<?php echo $form->labelEx($model,'tmpl',array('class'=>'col-sm-2 control-label')); ?>

        <div class="col-sm-5">

        		<?php echo $form->dropdownList($model,'tmpl',array('grid'=>'Hiển thị dạng Ô','plain'=>'Hiển thị dang trang đơn'),array('class'=>'form-control',)); ?>

        		<?php echo $form->error($model,'tmpl'); ?>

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