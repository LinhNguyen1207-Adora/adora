<?php
/* @var $this AddressController */
/* @var $model Address */

$this->breadcrumbs=array(
	'Addresses'=>array('admin'),
	'Manage',
);

$this->menu=array(
	array('label'=>'List Address', 'url'=>array('index')),
	array('label'=>'Create Address', 'url'=>array('create')),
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
	'id'=>'address-grid',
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
			'name'=>'code',
			'type'=>'raw',
			'value'=>'CHtml::link($data->code,array("update","id"=>$data->id))',
			'filter'=>CHtml::activetextField($model,'code',array('class'=>'form-control input-sm','placeholder'=>At::lang('Code ...'),)),
			'htmlOptions'=>array('class'=>'hidden-xs','style'=>'text-align:center; width:120px;',),
			'headerHtmlOptions'=>array('class'=>'hidden-xs'),
		),
		array(
			'name'=>'name',
			'type'=>'raw',
			'value'=>array($this,'nameAddress'),
			'filter'=>CHtml::activetextField($model,'name',array('class'=>'form-control input-sm','placeholder'=>At::lang('Tên địa chỉ ..'),)),
			'htmlOptions'=>array('class'=>'','style'=>'',),
			'headerHtmlOptions'=>array('class'=>''),
		),
		array(
			'name'=>'state',
			'type'=>'raw',
			'value'=>array($this,'getState'),
		//	'value'=>'Helper::Published($data->state);',
		//	'filter'=>Helper::Published(),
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
			'name'=>'parent_id',
			'type'=>'raw',
			'value'=>'$data->parent_name',
			'filter'=>CHtml::activedropdownList($model,'parent_id',Address::provinces(),array('class'=>'form-control input-sm','empty'=>At::lang('[-- Select Province --]'))),
			'htmlOptions'=>array('class'=>'','style'=>'',),
			'headerHtmlOptions'=>array('class'=>''),
		),
		
		/*
		'parent_id',
		'lft',
		'rgt',
		'state',
		'region',
		'ip',
		'map_latlng',
		'ordering',
		'image',
		'old_id',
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
