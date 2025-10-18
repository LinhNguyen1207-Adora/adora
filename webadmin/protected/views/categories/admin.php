<?php
/* @var $this CategoriesController */
/* @var $model Categories */

$this->breadcrumbs=array(
	At::lang('Categories','Categories')=>array('admin'),
	At::lang('Manage'),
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
                          <a class="btndelete disabled btn btn-danger " onClick="if (document.adminForm.boxchecked.value==0){alert('<?php echo At::lang('Please first make a selection from the list'); ?>');}else{ Trananh.submitconfirm('<?php echo $this->createUrl('deleteall'); ?>','<?php echo At::lang('Are you sure? Delete selection from list.'); ?>')}"><i class="fa fa-trash-o"></i> <?php echo At::lang('Delete'); ?></a>
                        </p>
                      </div>
                  </div>
              </div>
<?php $this->widget('AtCGridView', array(
	'id'=>'categories-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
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
			'value'=>array($this,'getCategoryTitle'),
			'filter'=>CHtml::activetextField($model,'title',array('class'=>'form-control input-sm',)),
		),
		array(
			'name'=>'parent_id',
			'type'=>'raw',
			'value'=>array($this,'parentCategory'),
			'filter'=>CHtml::activedropdownList($model,'parent_id',Categories::getOptions(),array('class'=>'form-control input-sm','empty'=>' --- ')),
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
			'filter'=>CHtml::activetextField($model,'ordering',array('class'=>'form-control input-sm',)),
			'htmlOptions'=>array('class'=>'hidden-xs','style'=>'text-align:center; width:70px;',),
		),
		array(
			'name'=>'id',
			'type'=>'raw',
			'htmlOptions'=>array('class'=>'hidden-xs','style'=>'text-align:center; width:100px;',),
			'headerHtmlOptions'=>array('class'=>'hidden-xs'),
			'filter'=>CHtml::activetextField($model,'id',array('class'=>'form-control input-sm',)),
		),
		/*
		'alias',
		'description',

		
		'tags',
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

