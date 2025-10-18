<?php
/* @var $this UserController */
/* @var $model User */
$this->breadcrumbs=array(
	At::lang('Users'),
);
$this->menu=array(
);
?>
 <!-- EXPORT TABLES -->
<div class="row">
    <div class="col-md-12">
        <!-- BOX -->
        <div class="box border orange">
            <div class="box-title">
                <h4><i class="fa fa-table"></i> <?php echo $this->pageTitle; ?></h4>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="dataTables_header clearfix">
                    <div class="col-md-12">
                        <p class="btn-toolbar ">
                        	<a class="btn btn-inverse" href="<?php echo $this->createUrl('downloaduser'); ?>"><i class="fa fa-download"></i> <?php echo At::lang('Download Users'); ?></a>
                            <a class="btncreate btn btn-info" href="<?php echo $this->createUrl('create'); ?>"><i class="fa fa-plus"></i> <?php echo At::lang('Add new'); ?></a>
                            <a class="btncopy disabled btn btn-warning"><i class="fa fa-copy"></i> <?php echo At::lang('Copy'); ?></a>
                          <a class="btndelete disabled btn btn-danger " onClick="if (document.adminForm.boxchecked.value==0){alert('<?php echo At::lang('Please first make a selection from the list'); ?>');}else{ Trananh.submitconfirm('<?php echo $this->createUrl('deleteall'); ?>','<?php echo At::lang('Are you sure? Delete selection from list.'); ?>')}"><i class="fa fa-trash-o"></i> <?php echo At::lang('Delete'); ?></a>
                        </p>
                      </div>
                  </div>
              </div>
<?php $this->widget('AtCGridView', array(
	'id'=>'user-grid',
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
			'name'=>'name',
			'type'=>'raw',
			'value'=>'CHtml::link($data->name,array("update","id"=>$data->id))',
			'filter'=>CHtml::activetextField($model,'name',array('class'=>'form-control input-sm','placeholder'=>At::lang('Name'),'style'=>'width:150px;')),
		),
		/* array(
			'name'=>'username',
			'type'=>'raw',
			'filter'=>CHtml::activetextField($model,'username',array('class'=>'form-control input-sm','placeholder'=>At::lang('Username'),'style'=>'width:110px;')),
		), */
		array(
			'name'=>'email',
			'type'=>'raw',
			'filter'=>CHtml::activetextField($model,'email',array('class'=>'form-control input-sm','placeholder'=>At::lang('Email'),'style'=>'width:150px;')),
		),
		array(
			'name'=>'phone',
			'type'=>'raw',
			'filter'=>CHtml::activetextField($model,'phone',array('class'=>'form-control input-sm','placeholder'=>At::lang('Phone'),'style'=>'width:110px;')),
		),
		
		/* array(
			'name'=>'id',
			'type'=>'raw',
			'filter'=>CHtml::activetextField($model,'id',array('class'=>'form-control input-sm','placeholder'=>At::lang('User ID'),'style'=>'width:90px;')),
			'htmlOptions'=>array('class'=>'hidden-xs','style'=>'text-align:center; width:100px;',),
			'headerHtmlOptions'=>array('class'=>'hidden-xs'),
		), */
		array(
			'name'=>'registerdate',
			'type'=>'raw',
			'filter'=>false,
		),
		/* array(
			'name'=>'lastvisitdate',
			'type'=>'raw',
			'filter'=>false,
		), */
		array(
			'name'=>'block',
			'type'=>'raw',
			'value'=>array($this,'getBlock'),
			'filter'=>false,
			'htmlOptions'=>array('class'=>'hidden-xs','style'=>'text-align:center;',),
			'headerHtmlOptions'=>array('class'=>'hidden-xs'),
		),
	//	'password',
		/*
		'block',
		'sendemail',
		'registerdate',
		'lastvisitdate',
		'activation',
		'params',
		'lastresettime',
		'resetcount',
		'avatar',
		'provinceid',
		'districtid',
		'wardid',
		'address',
		'addresstype',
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