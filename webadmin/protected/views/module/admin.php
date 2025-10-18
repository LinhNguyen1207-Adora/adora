<?php
/* @var $this ModuleController */
/* @var $model Module */

$this->breadcrumbs=array(
	At::lang('Modules')=>array('admin'),
	At::lang('Manage'),
);

$this->menu=array(
	
);

?>

<!-- EXPORT TABLES -->
<div class="row">
    <div class="col-md-12">
        <!-- BOX -->
        <div class="box border primary">
            <div class="box-title">
                <h4><i class="fa fa-table"></i> <?php echo $this->pageTitle; ?></h4>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="dataTables_header clearfix">
                    <div class="col-md-12">
                        <p class="btn-toolbar ">
                            <a class="btncreate btn btn-info" href="<?php echo $this->createUrl('selectmodule'); ?>"><i class="fa fa-plus"></i> <?php echo At::lang('Add new module'); ?></a>
                            <a class="btncopy disabled btn btn-warning" onClick="if (document.adminForm.boxchecked.value==0){alert('<?php echo At::lang('Please first make a selection from the list'); ?>');}else{ Trananh.submitaction('<?php echo $this->createUrl('copy'); ?>')}"><i class="fa fa-copy"></i> <?php echo At::lang('Copy'); ?></a>
                          <a class="btndelete disabled btn btn-danger " onClick="if (document.adminForm.boxchecked.value==0){alert('<?php echo At::lang('Please first make a selection from the list'); ?>');}else{ Trananh.submitconfirm('<?php echo $this->createUrl('deleteall'); ?>','<?php echo At::lang('Are you sure? Delete selection from list.'); ?>')}"><i class="fa fa-trash-o"></i> <?php echo At::lang('Delete'); ?></a>
                        </p>
                      </div>
                  </div>
              </div>
<?php $this->widget('AtCGridView', array(
	'id'=>'module-grid',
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
			'name'=>'title',
			'type'=>'raw',
			'value'=>'CHtml::link($data->title,array("update","id"=>$data->id))',
			'filter'=>CHtml::activetextField($model,'title',array('class'=>'form-control input-sm','placeholder'=>At::lang('Module title'),)),
		),
		array(
			'name'=>'published',
			'type'=>'raw',
			'value'=>array($this,'getPublished'),
			'filter'=>CHtml::activedropdownList($model,'published',Helper::Published(),array('class'=>'form-control input-sm','empty'=>' --- ')),
			'htmlOptions'=>array('class'=>'hidden-xs','style'=>'text-align:center;',),
			'headerHtmlOptions'=>array('class'=>'hidden-xs'),
		),
		array(
			'name'=>'ordering',
			'type'=>'raw',
			'value'=>array($this,'getOrdering'),
			'filter'=>CHtml::activetextField($model,'ordering',array('class'=>'form-control input-sm','placeholder'=>At::lang('Ordering'),'style'=>'width:90px;')),
			'htmlOptions'=>array('class'=>'hidden-xs','style'=>'text-align:center; width:70px;',),
			'headerHtmlOptions'=>array('class'=>'hidden-xs'),
		),
		array(
			'name'=>'position',
			'type'=>'raw',
			'value'=>'(isset(Yii::app()->params["positions"][$data->position]))?Yii::app()->params["positions"][$data->position]:$data->position',
			'filter'=>CHtml::activedropdownList($model,'position',Yii::app()->params['positions'],array('class'=>'form-control input-sm','empty'=>' --- ')),
		),
		array(
			'name'=>'module',
			'type'=>'raw',
			'filter'=>CHtml::activetextField($model,'module',array('class'=>'form-control input-sm','placeholder'=>At::lang('Module'),'style'=>'width:90px;')),
			'htmlOptions'=>array('class'=>'hidden-xs','style'=>'text-align:left; width:100px;',),
			'headerHtmlOptions'=>array('class'=>'hidden-xs'),
		),
		/*
		'update_time',
		'published',
		'module',
		'showtitle',
		'params',
		'language',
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
