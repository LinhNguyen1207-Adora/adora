<?php
/**
 * The following variables are available in this template:
 * - $this: the CrudCode object
 */
?>
<?php echo "<?php\n"; ?>
/* @var $this <?php echo $this->getControllerClass(); ?> */
/* @var $model <?php echo $this->getModelClass(); ?> */

<?php
$label=$this->pluralize($this->class2name($this->modelClass));
echo "\$this->breadcrumbs=array(
	'$label'=>array('admin'),
	'Manage',
);\n";
?>

$this->menu=array(
	array('label'=>'List <?php echo $this->modelClass; ?>', 'url'=>array('index')),
	array('label'=>'Create <?php echo $this->modelClass; ?>', 'url'=>array('create')),
);

?>

<!-- EXPORT TABLES -->
<div class="row">
    <div class="col-md-12">
        <!-- BOX -->
        <div class="box border">
            <div class="box-title">
                <h4><i class="fa fa-table"></i> <?php echo "<?php"; ?> echo $this->pageTitle; ?></h4>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="dataTables_header clearfix">
                    <div class="col-md-12">
                        <p class="btn-toolbar ">
                            <a class="btncreate btn btn-info" href="<?php echo "<?php"; ?> echo $this->createUrl('create'); ?>"><i class="fa fa-plus"></i> <?php echo "<?php"; ?> echo At::lang('Add new'); ?></a>
                            <a class="btncopy disabled btn btn-warning" onClick="if (document.adminForm.boxchecked.value==0){alert('<?php echo "<?php"; ?> echo At::lang('Please first make a selection from the list'); ?>');}else{ Trananh.submitaction('<?php echo "<?php"; ?> echo $this->createUrl('copy'); ?>')}"><i class="fa fa-copy"></i> <?php echo "<?php"; ?> echo At::lang('Copy'); ?></a>
                          <a class="btndelete disabled btn btn-danger " onClick="if (document.adminForm.boxchecked.value==0){alert('<?php echo "<?php"; ?> echo At::lang('Please first make a selection from the list'); ?>');}else{ Trananh.submitconfirm('<?php echo "<?php"; ?> echo $this->createUrl('deleteall'); ?>','<?php echo "<?php"; ?> echo At::lang('Are you sure? Delete selection from list.'); ?>')}"><i class="fa fa-trash-o"></i> <?php echo "<?php"; ?> echo At::lang('Delete'); ?></a>
                        </p>
                      </div>
                  </div>
              </div>
<?php echo "<?php"; ?> $this->widget('AtCGridView', array(
	'id'=>'<?php echo $this->class2id($this->modelClass); ?>-grid',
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
<?php
$count=0;
foreach($this->tableSchema->columns as $column)
{
	if(++$count==7)
		echo "\t\t/*\n";
//	echo "\t\t'".$column->name."',\n";
	echo "\t\t array(\n";
	echo "\t\t\t 'name'=>'".$column->name."',\n";
	echo "\t\t\t 'type'=>'raw',\n";
	if($column->name == 'state'){
		echo "\t\t\t 'value'=>array(\$this,'getState'),\n";
	}else if($column->name == 'title'){
		echo "\t\t\t 'value'=>'CHtml::link(\$data->title,array(\"update\",\"id\"=>\$data->id))',\n";	
	}else if($column->name == 'ordering'){
		echo "\t\t\t 'value'=>array(\$this,'getOrdering'),\n";
	}else{
		echo "\t\t\t 'value'=>'\$data->".$column->name."',\n";
	}
	if($column->name == 'state'){
		echo "\t\t\t 'filter'=>CHtml::activedropdownList(\$model,'state',Helper::Published(),array('class'=>'form-control input-sm','empty'=>' --- ')),\n";
	}else{
		echo "\t\t\t 'filter'=>CHtml::activetextField(\$model,'".$column->name."',array('class'=>'form-control input-sm','placeholder'=>'---',)),\n";
	}
	echo "\t\t\t 'htmlOptions'=>array('class'=>''),\n";
	echo "\t\t\t 'headerHtmlOptions'=>array('class'=>''),\n";
	echo "\t\t ),\n";
}
if($count>=7)
	echo "\t\t*/\n";
?>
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
