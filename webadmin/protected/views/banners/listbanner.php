<?php
/* @var $this BannersController */
/* @var $model Banners */

$this->breadcrumbs=array(
	'Banners'=>array('admin'),
	'List',
);

$this->menu=array(
	array('label'=>'Manage Banners', 'url'=>array('admin')),
);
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

<!--  FORM -->
<div class="row">
    <div class="col-md-12">
        <div class="box border">
                    <div class="box-title">
                        <h4><i class="fa fa-bars"></i> <?php echo $this->pageTitle; ?></h4>
                    </div>
                    <div class="box-body">
                        <div class="row">
                              <div class="dataTables_header clearfix">
                              <div class="col-md-12">
                                  <p class="btn-toolbar">
                                      <a class="btn btn-danger" href="<?php echo $this->createUrl('admin'); ?>"><i class="fa fa-reply"></i> <?php echo At::lang('Back'); ?></a>
                                  </p>
                                </div>
                            </div>
                        </div>
                        <div class="divide-20"></div>
                        <div class="col-sm-6">
                      <?php $this->widget('AtCGridView', array( 
    'id'=>'banners-detail-grid', 
    'dataProvider'=>$list->search(), 
    'filter'=>$list, 
    'filterCssClass'=>'hidden-xs', 
    'columns'=>array( 
        array( 
            'header'=>'STT', 
            'value'=>'$row+1', 
            'filter'=>false, 
            'htmlOptions'=>array('class'=>'hidden-xs','style'=>'text-align:center; width:30px;',), 
            'headerHtmlOptions'=>array('class'=>'hidden-xs'), 
        ), 
        array( 
              'class'=>'AtCheckBoxColumn',    
              'selectableRows'=>2, 
              'id'=>'cid', 
         ), 
       /*   array(
             'name'=>'id',
             'type'=>'raw',
             'value'=>'$data->id',
             'filter'=>CHtml::activetextField($model,'id',array('class'=>'form-control input-sm','placeholder'=>'---',)),
             'htmlOptions'=>array('class'=>''),
             'headerHtmlOptions'=>array('class'=>''),
         ),
         array(
             'name'=>'banner_id',
             'type'=>'raw',
             'value'=>'$data->banner_id',
             'filter'=>CHtml::activetextField($model,'banner_id',array('class'=>'form-control input-sm','placeholder'=>'---',)),
             'htmlOptions'=>array('class'=>''),
             'headerHtmlOptions'=>array('class'=>''),
         ), */
         array(
             'name'=>'title',
             'type'=>'raw',
             'value'=>array($this,'updateBannerDetail'),
             'filter'=>false, //CHtml::activetextField($model,'title',array('class'=>'form-control input-sm','placeholder'=>'---',)),
             'htmlOptions'=>array('class'=>''),
             'headerHtmlOptions'=>array('class'=>''),
         ),
		 array(
             'header'=>'Xóa',
             'type'=>'raw',
             'value'=>array($this,'removeBannerDetail'),
             'filter'=>false, //CHtml::activetextField($model,'title',array('class'=>'form-control input-sm','placeholder'=>'---',)),
             'htmlOptions'=>array('class'=>'text-center','style'=>'width:60px;'),
             'headerHtmlOptions'=>array('class'=>''),
         ),
       /*  array(
             'name'=>'alias',
             'type'=>'raw',
             'value'=>'$data->alias',
             'filter'=>CHtml::activetextField($model,'alias',array('class'=>'form-control input-sm','placeholder'=>'---',)),
             'htmlOptions'=>array('class'=>''),
             'headerHtmlOptions'=>array('class'=>''),
         ),
         array(
             'name'=>'link',
             'type'=>'raw',
             'value'=>'$data->link',
             'filter'=>CHtml::activetextField($model,'link',array('class'=>'form-control input-sm','placeholder'=>'---',)),
             'htmlOptions'=>array('class'=>''),
             'headerHtmlOptions'=>array('class'=>''),
         ),
         array(
             'name'=>'link_rel',
             'type'=>'raw',
             'value'=>'$data->link_rel',
             'filter'=>CHtml::activetextField($model,'link_rel',array('class'=>'form-control input-sm','placeholder'=>'---',)),
             'htmlOptions'=>array('class'=>''),
             'headerHtmlOptions'=>array('class'=>''),
         ),
        
         array(
             'name'=>'cssstyle',
             'type'=>'raw',
             'value'=>'$data->cssstyle',
             'filter'=>CHtml::activetextField($model,'cssstyle',array('class'=>'form-control input-sm','placeholder'=>'---',)),
             'htmlOptions'=>array('class'=>''),
             'headerHtmlOptions'=>array('class'=>''),
         ),
         array(
             'name'=>'image',
             'type'=>'raw',
             'value'=>'$data->image',
             'filter'=>CHtml::activetextField($model,'image',array('class'=>'form-control input-sm','placeholder'=>'---',)),
             'htmlOptions'=>array('class'=>''),
             'headerHtmlOptions'=>array('class'=>''),
         ),
         array(
             'name'=>'image_thumb',
             'type'=>'raw',
             'value'=>'$data->image_thumb',
             'filter'=>CHtml::activetextField($model,'image_thumb',array('class'=>'form-control input-sm','placeholder'=>'---',)),
             'htmlOptions'=>array('class'=>''),
             'headerHtmlOptions'=>array('class'=>''),
         ),
         array(
             'name'=>'video',
             'type'=>'raw',
             'value'=>'$data->video',
             'filter'=>CHtml::activetextField($model,'video',array('class'=>'form-control input-sm','placeholder'=>'---',)),
             'htmlOptions'=>array('class'=>''),
             'headerHtmlOptions'=>array('class'=>''),
         ),
         array(
             'name'=>'audio',
             'type'=>'raw',
             'value'=>'$data->audio',
             'filter'=>CHtml::activetextField($model,'audio',array('class'=>'form-control input-sm','placeholder'=>'---',)),
             'htmlOptions'=>array('class'=>''),
             'headerHtmlOptions'=>array('class'=>''),
         ),
         array(
             'name'=>'introtext',
             'type'=>'raw',
             'value'=>'$data->introtext',
             'filter'=>CHtml::activetextField($model,'introtext',array('class'=>'form-control input-sm','placeholder'=>'---',)),
             'htmlOptions'=>array('class'=>''),
             'headerHtmlOptions'=>array('class'=>''),
         ),
         array(
             'name'=>'content',
             'type'=>'raw',
             'value'=>'$data->content',
             'filter'=>CHtml::activetextField($model,'content',array('class'=>'form-control input-sm','placeholder'=>'---',)),
             'htmlOptions'=>array('class'=>''),
             'headerHtmlOptions'=>array('class'=>''),
         ),
         array(
             'name'=>'params',
             'type'=>'raw',
             'value'=>'$data->params',
             'filter'=>CHtml::activetextField($model,'params',array('class'=>'form-control input-sm','placeholder'=>'---',)),
             'htmlOptions'=>array('class'=>''),
             'headerHtmlOptions'=>array('class'=>''),
         ),
         array(
             'name'=>'created',
             'type'=>'raw',
             'value'=>'$data->created',
             'filter'=>CHtml::activetextField($model,'created',array('class'=>'form-control input-sm','placeholder'=>'---',)),
             'htmlOptions'=>array('class'=>''),
             'headerHtmlOptions'=>array('class'=>''),
         ),
         array(
             'name'=>'created_by',
             'type'=>'raw',
             'value'=>'$data->created_by',
             'filter'=>CHtml::activetextField($model,'created_by',array('class'=>'form-control input-sm','placeholder'=>'---',)),
             'htmlOptions'=>array('class'=>''),
             'headerHtmlOptions'=>array('class'=>''),
         ),
         array(
             'name'=>'modified',
             'type'=>'raw',
             'value'=>'$data->modified',
             'filter'=>CHtml::activetextField($model,'modified',array('class'=>'form-control input-sm','placeholder'=>'---',)),
             'htmlOptions'=>array('class'=>''),
             'headerHtmlOptions'=>array('class'=>''),
         ),
         array(
             'name'=>'modified_by',
             'type'=>'raw',
             'value'=>'$data->modified_by',
             'filter'=>CHtml::activetextField($model,'modified_by',array('class'=>'form-control input-sm','placeholder'=>'---',)),
             'htmlOptions'=>array('class'=>''),
             'headerHtmlOptions'=>array('class'=>''),
         ),
        */
       /*  array( 
            'class'=>'AtCButtonColumn', 
            'template'=>'{update}{delete}', 
        ), */ 
    ), 
)); ?> 
                        </div>
                        <div class="col-sm-6">
                       		<?php $form=$this->beginWidget('CActiveForm', array( 
    'id'=>'adminForm', 
    'htmlOptions'=>array('name'=>'adminForm','class'=>'form-horizontal row-fluid'), 
    'enableAjaxValidation'=>false, 
)); ?>

    <?php echo $form->errorSummary($model,null,null,array('class'=>'alert alert-danger')); ?>
<?php echo $form->hiddenField($model,'banner_id',array('class'=>'form-control','placeholder'=>'Enter banner_id')); ?>
    <div class="form-group"> 
        <?php echo $form->labelEx($model,'title',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9"> 
                <?php echo $form->textField($model,'title',array('class'=>'form-control','placeholder'=>'Enter title','size'=>60,'maxlength'=>255)); ?>
                <?php echo $form->error($model,'title'); ?>
        </div> 
    </div> 

<?php /*     <div class="form-group"> 
        <?php echo $form->labelEx($model,'alias',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9"> 
                <?php echo $form->textField($model,'alias',array('class'=>'form-control','placeholder'=>'Enter alias','size'=>60,'maxlength'=>255)); ?>
                <?php echo $form->error($model,'alias'); ?>
        </div> 
    </div>  */ ?>

    <div class="form-group"> 
        <?php echo $form->labelEx($model,'link',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9"> 
                <?php echo $form->textField($model,'link',array('class'=>'form-control','placeholder'=>'Enter link','size'=>60,'maxlength'=>255)); ?>
                <?php echo $form->error($model,'link'); ?>
        </div> 
    </div> 


    <div class="form-group">
		<?php echo $form->labelEx($model,'image',array('class'=>'control-label col-sm-2')); ?>
		<div class="col-sm-9">
        	<div class="row">
            	<div class="col-xs-6">
		<?php echo $form->textField($model,'image',array('class'=>'form-control','placeholder'=>'Nhập ảnh lớn')); ?>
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
		<?php echo $form->textField($model,'image_thumb',array('class'=>'form-control','placeholder'=>'Nhập ảnh nhỏ')); ?>
        		</div>
                <div class="col-xs-2">
                <a onClick="BrowseServer('<?php echo CHtml::activeId($model,'image_thumb'); ?>');" class="btn btn-info"><?php echo At::lang('Select image','Content'); ?></a>
        		</div>
	        </div>
		<?php echo $form->error($model,'image_thumb'); ?>
        </div>
	</div>
<?php /* 
   <div class="form-group">
		<?php echo $form->labelEx($model,'video',array('class'=>'control-label col-sm-2')); ?>
		<div class="col-sm-9">
        	<div class="row">
            	<div class="col-xs-6">
		<?php echo $form->textField($model,'video',array('class'=>'form-control')); ?>
        		</div>
                <div class="col-xs-2">
                <a onClick="BrowseServer('<?php echo CHtml::activeId($model,'video'); ?>');" class="btn btn-info"><?php echo At::lang('Select Video','Content'); ?></a>
        		</div>
	        </div>
		<?php echo $form->error($model,'video'); ?>
        </div>
	</div>
    <div class="form-group">
		<?php echo $form->labelEx($model,'audio',array('class'=>'control-label col-sm-2')); ?>
		<div class="col-sm-9">
        	<div class="row">
            	<div class="col-xs-6">
		<?php echo $form->textField($model,'audio',array('class'=>'form-control')); ?>
        		</div>
                <div class="col-xs-2">
                <a onClick="BrowseServer('<?php echo CHtml::activeId($model,'audio'); ?>');" class="btn btn-info"><?php echo At::lang('Select MP3','Content'); ?></a>
        		</div>
	        </div>
		<?php echo $form->error($model,'audio'); ?>
        </div>
	</div>
 */ ?>
	<div class="form-group"> 
        <?php echo $form->labelEx($model,'ordering',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9"> 
                <?php echo $form->textField($model,'ordering',array('class'=>'form-control','placeholder'=>'Enter ordering','size'=>20,'maxlength'=>20)); ?>
                <?php echo $form->error($model,'ordering'); ?>
        </div> 
    </div> 
     <div class="form-group"> 
        <?php echo $form->labelEx($model,'link_rel',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9"> 
                <?php echo $form->textField($model,'link_rel',array('class'=>'form-control','placeholder'=>'Enter link_rel','size'=>20,'maxlength'=>20)); ?>
                <?php echo $form->error($model,'link_rel'); ?>
        </div> 
    </div> 

    <div class="form-group"> 
        <?php echo $form->labelEx($model,'cssstyle',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9"> 
                <?php echo $form->textField($model,'cssstyle',array('class'=>'form-control','placeholder'=>'Enter cssstyle','size'=>60,'maxlength'=>255)); ?>
                <?php echo $form->error($model,'cssstyle'); ?>
        </div> 
    </div> 

<?php   /*   <div class="form-group"> 
        <?php echo $form->labelEx($model,'introtext',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9"> 
                <?php        $this->widget('ext.ACKEditor.ACKEditor', array( 
                        'model'=>$model, 
                        'attribute'=>'introtext', 
            )); 
         ?>                <?php echo $form->error($model,'introtext'); ?>
        </div> 
    </div> 

    <div class="form-group"> 
        <?php echo $form->labelEx($model,'content',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9"> 
                <?php        $this->widget('ext.ACKEditor.ACKEditor', array( 
                        'model'=>$model, 
                        'attribute'=>'content', 
            )); 
         ?>                <?php echo $form->error($model,'content'); ?>
        </div> 
    </div>  */ ?>

 <?php   /*  <div class="form-group"> 
        <?php echo $form->labelEx($model,'params',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9"> 
                <?php echo $form->textArea($model,'params',array('class'=>'form-control','placeholder'=>'Enter params','rows'=>6, 'cols'=>50)); ?>
                <?php echo $form->error($model,'params'); ?>
        </div> 
    </div> 

    <div class="form-group"> 
        <?php echo $form->labelEx($model,'created',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9"> 
                <?php echo $form->textField($model,'created',array('class'=>'form-control','placeholder'=>'Enter created')); ?>
                <?php echo $form->error($model,'created'); ?>
        </div> 
    </div> 

    <div class="form-group"> 
        <?php echo $form->labelEx($model,'created_by',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9"> 
                <?php echo $form->textField($model,'created_by',array('class'=>'form-control','placeholder'=>'Enter created_by')); ?>
                <?php echo $form->error($model,'created_by'); ?>
        </div> 
    </div> 

    <div class="form-group"> 
        <?php echo $form->labelEx($model,'modified',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9"> 
                <?php echo $form->textField($model,'modified',array('class'=>'form-control','placeholder'=>'Enter modified')); ?>
                <?php echo $form->error($model,'modified'); ?>
        </div> 
    </div> 

    <div class="form-group"> 
        <?php echo $form->labelEx($model,'modified_by',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9"> 
                <?php echo $form->textField($model,'modified_by',array('class'=>'form-control','placeholder'=>'Enter modified_by')); ?>
                <?php echo $form->error($model,'modified_by'); ?>
        </div> 
    </div> 
 */ ?>
    <div class="form-actions row-fluid"> 
      <div class="span7 text-center"> 
        <a class="btn btn-danger" href="<?php echo $this->createUrl('admin');?>"><i class="fa fa-reply"></i> <?php echo At::lang('Cancel');?></a> 
        <?php echo CHtml::submitButton(At::lang('Save'),array('class'=>'btn btn-primary'));?> 
         
    </div> 
    </div> 

<?php $this->endWidget(); ?>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div>
    </div>
</div>
<!-- / FORM -->   
