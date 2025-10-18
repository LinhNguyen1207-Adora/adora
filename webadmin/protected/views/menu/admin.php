<?php
/* @var $this MenuController */
/* @var $model Menu */

$this->breadcrumbs=array(
	At::lang('Manage'),
);

$this->menu=array(

);
$count_home = Menu::model()->count(array('condition'=>'home = 1 AND published = 1'));
?>
<?php if($count_home != 1): ?>
<div class="alert alert-danger"><?php echo At::lang('Error setting defult menu home {menu_count} menu','webbase',array('{menu_count}'=>$count_home)); ?></div>
<?php endif; ?>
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
                            <a class="btncreate btn btn-info" href="<?php echo $this->createUrl('selectmenuitem',array('menutype'=>$menutype)); ?>"><i class="fa fa-plus"></i> <?php echo At::lang('Add new menu item'); ?></a>
                            <a class="btncopy disabled btn btn-warning" onClick="if (document.adminForm.boxchecked.value==0){alert('<?php echo At::lang('Please first make a selection from the list'); ?>');}else{ Trananh.submitaction('<?php echo $this->createUrl('copy',array('menutype'=>$menutype)); ?>')}"><i class="fa fa-copy"></i> <?php echo At::lang('Copy'); ?></a>
                          <a class="btndelete disabled btn btn-danger " onClick="if (document.adminForm.boxchecked.value==0){alert('<?php echo At::lang('Please first make a selection from the list'); ?>');}else{ Trananh.submitconfirm('<?php echo $this->createUrl('deleteall',array('menutype'=>$menutype)); ?>','<?php echo At::lang('Are you sure? Delete selection from list.'); ?>')}"><i class="fa fa-trash-o"></i> <?php echo At::lang('Delete'); ?></a>
                        </p>
                      </div>
                  </div>
              </div>
<?php $this->widget('AtCGridView', array(
	'id'=>'menu-grid',
	'dataProvider'=>$model->search(),
//	'filter'=>$model,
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
			'value'=>array($this,'getTitleMenu'),
		),
		array(
			'name'=>'parent_id',
			'type'=>'raw',
			'value'=>array($this,'getParentMenu')
		),
		array(
			'name'=>'published',
			'type'=>'raw',
			'value'=>array($this,'getPublished'),
		//	'value'=>'Helper::Published($data->state);',
		//	'filter'=>Helper::Published(),
			'filter'=>CHtml::activedropdownList($model,'published',Helper::Published(),array('class'=>'form-control input-sm','empty'=>' --- ')),
			'htmlOptions'=>array('class'=>'hidden-xs','style'=>'text-align:center;',),
			'headerHtmlOptions'=>array('class'=>'hidden-xs'),
		),
//		'home',
		array(
			'name'=>'home',
			'type'=>'raw',
			'value'=>array($this,'getHomeMenu'),
//			'filter'=>CHtml::activedropdownList($model,'published',Helper::Published(),array('class'=>'form-control input-sm','empty'=>' --- ')),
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
	//	'ordering',
		/*
		'type',
		
		'browserNav',
		'img',
		'params',
		'lft',
		'rgt',
		'home',
		'language',
		'create_time',
		'update_time',
		'metakey',
		'metadesc',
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
