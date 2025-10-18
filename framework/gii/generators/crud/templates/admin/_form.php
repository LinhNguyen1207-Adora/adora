<?php
/**
 * The following variables are available in this template:
 * - $this: the CrudCode object
 */
?>
<?php echo "<?php\n"; ?>
/* @var $this <?php echo $this->getControllerClass(); ?> */
/* @var $model <?php echo $this->getModelClass(); ?> */
/* @var $form CActiveForm */
?>

<div class="content">

<?php echo "<?php \$form=\$this->beginWidget('CActiveForm', array(
	'id'=>'adminForm',
	'htmlOptions'=>array('name'=>'adminForm','class'=>'form-horizontal row-fluid'),
	'enableAjaxValidation'=>false,
)); ?>\n"; ?>

	<?php echo "<?php echo \$form->errorSummary(\$model,null,null,array('class'=>'alert alert-danger')); ?>\n"; ?>

<?php
foreach($this->tableSchema->columns as $column)
{
	if($column->autoIncrement)
		continue;
?>
	<div class="form-group">
		<?php echo "<?php echo ".$this->generateActiveLabel($this->modelClass,$column)."; ?>\n"; ?>
        <div class="col-sm-9">
        <?php if($column->name==='state'): ?>
       	<div class="make-switch " data-on="success" data-off="danger" data-on-label="<?php echo "<?php echo "; ?>At::lang('ON'); <?php echo "?>"; ?>" data-off-label="<?php echo "<?php echo "; ?> At::lang('OFF'); <?php echo "?>";  ?>">
		<?php echo "<?php echo"; ?> $form->checkBox($model,'state'); <?php echo "?>"; ?>
		</div>
        <?php elseif(in_array($column->name,array('content','introtext','fulltext','description'))): ?>
        <?php echo "<?php"; ?>
        $this->widget('ext.ACKEditor.ACKEditor', array(
						'model'=>$model,
						'attribute'=>'<?php echo $column->name; ?>',
			));
         <?php echo "?>"; ?>
        <?php else: ?>
		<?php echo "<?php echo ".$this->generateActiveField($this->modelClass,$column)."; ?>\n"; ?>
        <?php endif; ?>
		<?php echo "<?php echo \$form->error(\$model,'{$column->name}'); ?>\n"; ?>
        </div>
	</div>

<?php
}
?>
	<div class="form-actions row-fluid">
    <div class="span3 visible-desktop"></div>
      <div class="span7 ">
		<a class="btn btn-danger" href="<?php echo "<?php"; ?> echo $this->createUrl('admin');?>"><i class="fa fa-reply"></i> <?php echo "<?php"; ?> echo At::lang('Cancel');?></a>
		<?php echo "<?php"; ?> echo CHtml::submitButton(At::lang('Save'),array('class'=>'btn btn-primary'));?>
        
	</div>
    </div>

<?php echo "<?php \$this->endWidget(); ?>\n"; ?>

</div><!-- form -->