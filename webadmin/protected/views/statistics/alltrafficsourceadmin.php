<?php
/* @var $this ContentController */
/* @var $model Content */

$this->breadcrumbs=array(
	At::lang('Contents','Content')=>array('admin'),
	At::lang('Manage'),
);

$this->menu=array(
	array('label'=>At::lang('New'), 'url'=>array('create'), 'linkOptions'=>array('class'=>'btn btn-success')),
	array('label'=>At::lang('Delete'), 
				'linkOptions'=>array(
							'class'=>'btn btn-danger',
							'confirm'=>At::lang('Are you sure?'),
							'onclick'=>'SubmitAdminForm("'.$this->createUrl('deleteAll').'");')),
);
?>
<style>
.itemlisttraffic{
	    white-space: normal;
    font-size: 12px;
    word-wrap: break-word;
    width: 400px;
    display: block;
}
</style>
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
	'id'=>'content-grid',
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
			'name'=>'link',
			'type'=>'raw',
			'value'=>array($this,'linktrafficsource'),
			'filter'=>CHtml::activetextField($model,'link',array('class'=>'form-control input-sm','placeholder'=>At::lang('Nguồn truy cập'),)),
			'htmlOptions'=>array('class'=>'',),
		),
		array(
			'name'=>'mobile',
			'type'=>'raw',
			'value'=>'($data->mobile)?"Yes":"no"',
			'filter'=>false,
			'htmlOptions'=>array('class'=>'hidden-xs','style'=>'text-align:center;',),
		),
		array(
			'name'=>'tablet',
			'type'=>'raw',
			'filter'=>false,
			'value'=>'($data->tablet)?"Yes":"no"',
			'htmlOptions'=>array('class'=>'hidden-xs','style'=>'text-align:center;',),
			'headerHtmlOptions'=>array('class'=>'hidden-xs'),
		),
		array(
			'name'=>'browser',
			'type'=>'raw',
			'value'=>'$data->browser',
			'filter'=>false,
			'htmlOptions'=>array('class'=>'hidden-xs','style'=>'text-align:center;',),
			'headerHtmlOptions'=>array('class'=>'hidden-xs'),
		),
	
		array(
			'name'=>'created',
			'type'=>'raw',
			'value'=>'date("H:i:s / d-m-Y",$data->created)',
		//	'filter'=>Helper::Published(),
			'filter'=>false,
			'htmlOptions'=>array('class'=>'hidden-xs','style'=>'text-align:center;',),
			'headerHtmlOptions'=>array('class'=>'hidden-xs'),
		),
		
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
