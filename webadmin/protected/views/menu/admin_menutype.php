<?php
/* @var $this MenuController */
/* @var $model Menu */

$this->breadcrumbs=array(
	At::lang('Menus')=>array('menutype'),
	At::lang('Manage'),
);

$this->menu=array(
	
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
                            <a class="btncreate btn btn-info" href="<?php echo $this->createUrl('addmenutype'); ?>"><i class="fa fa-plus"></i> <?php echo At::lang('Add new menu'); ?></a>
                          <a class="btndelete disabled btn btn-danger " onClick="if (document.adminForm.boxchecked.value==0){alert('<?php echo At::lang('Please first make a selection from the list'); ?>');}else{ Trananh.submitconfirm('<?php echo $this->createUrl('deletemenutype'); ?>','<?php echo At::lang('Are you sure? Delete selection from list.'); ?>')}"><i class="fa fa-trash-o"></i> <?php echo At::lang('Delete'); ?></a>
                        </p>
                      </div>
                  </div>
              </div>
<?php $this->widget('AtCGridView', array(
	'id'=>'menu-grid',
	'dataProvider'=>$model->search_menutype(),
//	'filter'=>$model,
    'filterCssClass'=>'hidden-xs',
	'columns'=>array(
    	array(
			  'class'=>'AtCheckBoxColumn',   
			  'selectableRows'=>2,
			  'id'=>'cid',
         ),
		array(
			'name'=>'title',
			'type'=>'raw',
			'value'=>'CHtml::link($data->title,array("menu/admin","menutype"=>$data->menutype));',
		),
		'alias',
		array(
			'header'=>At::lang('Menu Childs'),
			'type'=>'raw',
			'value'=>array($this,'countMenuChild'),
		),
	//	'published',
	//	'parent_id',
	//	'ordering',

		array(
			'class'=>'AtCButtonColumn',
			'template'=>'{update}',
			'updateButtonUrl'=>'array("menu/editmenutype","id"=>$data->id)'
		),
	),
)); ?>
            </div>
        </div>
        <!-- /BOX -->
    </div>
</div>
<!-- /EXPORT TABLES -->
