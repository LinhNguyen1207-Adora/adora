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
$nameColumn=$this->guessNameColumn($this->tableSchema->columns);
$label=$this->pluralize($this->class2name($this->modelClass));
echo "\$this->breadcrumbs=array(
	'$label'=>array('admin'),
	'Update',
);\n";
?>

$this->menu=array(
	array('label'=>'Create <?php echo $this->modelClass; ?>', 'url'=>array('create')),
	array('label'=>'Manage <?php echo $this->modelClass; ?>', 'url'=>array('admin')),
);
?>

<!--  FORM -->
<div class="row">
    <div class="col-md-12">
        <div class="box border">
                    <div class="box-title">
                        <h4><i class="fa fa-bars"></i> <?php echo "<?php"; ?> echo $this->pageTitle; ?></h4>
                    </div>
                    <div class="box-body">
                        <div class="row">
                              <div class="dataTables_header clearfix">
                              <div class="col-md-12">
                                  <p class="btn-toolbar">
                                  	<a class="btn btn-info" href="<?php echo "<?php"; ?> echo $this->createUrl('create'); ?>"><i class="fa fa-plus"></i> <?php echo "<?php"; ?> echo At::lang('Add new'); ?></a>
                                    
                                      <a class="btn btn-primary" onClick="Trananh.submitbutton();"><i class="fa fa-save"></i> <?php echo "<?php"; ?> echo At::lang('Save'); ?></a>
                                      <a class="btn btn-warning" onClick="Trananh.submitaction('<?php echo "<?php"; ?> echo $this->createUrl('apply',array('id'=>$model->id)); ?>');"><i class="fa fa-clipboard"></i> <?php echo "<?php"; ?> echo At::lang('Apply'); ?></a>
                                      <a class="btn btn-danger" href="<?php echo "<?php"; ?> echo $this->createUrl('admin'); ?>"><i class="fa fa-ban"></i> <?php echo "<?php"; ?> echo At::lang('Cancel'); ?></a>  
                                  </p>
                                </div>
                            </div>
                        </div>
                        <div class="divide-20"></div>
<?php echo "<?php \$this->renderPartial('_form', array('model'=>\$model)); ?>\n"; ?>
                    </div>
                </div>
    </div>
</div>
<!-- / FORM -->   
