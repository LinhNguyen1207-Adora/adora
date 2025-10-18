<?php
/* @var $this BannerdetailController */
/* @var $model BannersDetail */

$this->breadcrumbs=array(
	'Banners Details'=>array('admin'),
	'Manage',
);

$this->menu=array(
	array('label'=>'List BannersDetail', 'url'=>array('index')),
	array('label'=>'Create BannersDetail', 'url'=>array('create')),
);

?>

<!-- EXPORT TABLES -->
<div class="row">
    <div class="col-md-12">
        <!-- BOX -->
        <div class="box border">
            <div class="box-title">
                <h4><i class="fa fa-table"></i> <?php echo $this->pageTitle; ?></h4>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="dataTables_header clearfix">
                    <div class="col-md-12">
                        <p class="btn-toolbar ">
                            <a class="btncreate btn btn-info" href="<?php echo $this->createUrl('create'); ?>"><i class="fa fa-plus"></i> <?php echo At::lang('Add new'); ?></a>
                            <a class="btncopy disabled btn btn-warning" onClick="if (document.adminForm.boxchecked.value==0){alert('<?php echo At::lang('Please first make a selection from the list'); ?>');}else{ Trananh.submitaction('<?php echo $this->createUrl('copy'); ?>')}"><i class="fa fa-copy"></i> <?php echo At::lang('Copy'); ?></a>
                          <a class="btndelete disabled btn btn-danger " onClick="if (document.adminForm.boxchecked.value==0){alert('<?php echo At::lang('Please first make a selection from the list'); ?>');}else{ Trananh.submitconfirm('<?php echo $this->createUrl('deleteall'); ?>','<?php echo At::lang('Are you sure? Delete selection from list.'); ?>')}"><i class="fa fa-trash-o"></i> <?php echo At::lang('Delete'); ?></a>
                        </p>
                      </div>
                  </div>
              </div>
<?php $this->widget('AtCGridView', array(
	'id'=>'banners-detail-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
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
		
		 array(
			 'name'=>'banner_id',
			 'type'=>'raw',
			 'value'=>array($this,'getCategoryTitle'),
			 'filter'=>CHtml::activedropdownList($model,'banner_id',Banners::getOptions(),array('class'=>'form-control input-sm','empty'=>array(''=>'---'),)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		 array(
			 'name'=>'title',
			 'type'=>'raw',
			 'value'=>'CHtml::link($data->title,array("update","id"=>$data->id))',
			 'filter'=>CHtml::activetextField($model,'title',array('class'=>'form-control input-sm','placeholder'=>'---',)),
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

			'name'=>'state',

			'type'=>'raw',

			'value'=>array($this,'getState'),

			'filter'=>CHtml::activedropdownList($model,'state',Helper::Published(),array('class'=>'form-control input-sm','empty'=>' --- ')),

			'htmlOptions'=>array('class'=>'hidden-xs','style'=>'text-align:center;',),

			'headerHtmlOptions'=>array('class'=>'hidden-xs'),

		),
		  array(
			 'name'=>'ordering',
			 'type'=>'raw',
			 'value'=>array($this,'getOrdering'),
			 'filter'=>CHtml::activetextField($model,'ordering',array('class'=>'form-control input-sm','placeholder'=>'---',)),
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		  array(
			 'name'=>'image',
			 'type'=>'raw',
			 'value'=>array($this,'loadimagefile'),
			 'filter'=>false,
			 'htmlOptions'=>array('class'=>''),
			 'headerHtmlOptions'=>array('class'=>''),
		 ),
		/*
		 array(
			 'name'=>'cssstyle',
			 'type'=>'raw',
			 'value'=>'$data->cssstyle',
			 'filter'=>CHtml::activetextField($model,'cssstyle',array('class'=>'form-control input-sm','placeholder'=>'---',)),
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
		array(
			'class'=>'AtCButtonColumn',
			'template'=>'{update}{delete}',
		),
	),
)); ?>
            </div>
        </div>
        <!-- /BOX -->
    </div>
</div>
<!-- /EXPORT TABLES -->
