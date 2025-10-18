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
	'Create',
);\n";
?>

$this->menu=array(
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
                                      <a class="btn btn-danger" href="<?php echo "<?php"; ?> echo $this->createUrl('admin'); ?>"><i class="fa fa-reply"></i> <?php echo "<?php"; ?> echo At::lang('Back'); ?></a>
                                      <a class="btn btn-primary" onClick="Trananh.submitbutton();"><i class="fa fa-save"></i> <?php echo "<?php"; ?> echo At::lang('Save'); ?></a>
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
