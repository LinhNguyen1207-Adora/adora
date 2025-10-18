<?php 
$this->breadcrumbs=array(
	At::lang('Roles','permission')=>array('roles'),
	At::lang('Tasks','permission')=>array('tasks'),
	At::lang('Operations','permission')=>array('operations'),
	'Generate AuthItem',
);
?>
<style>
.exists{background:#999; color:#FFF;}
</style>
<div class="row">
    <div class="col-md-12">
        <!-- BOX -->
        <div class="box border lite">
            <div class="box-title">
                <h4><i class="fa fa-ambulance"></i> Generate Authitem</h4>
            </div>
            <div class="box-body">
            	<div class="row">
                    <div class="dataTables_header clearfix">
                    <div class="col-md-12">
                        <p class="btn-toolbar ">
                        	<a class="btn btn-primary" href="<?php echo $this->createUrl('assignment/index'); ?>"><i class="fa fa-bell"></i> <?php echo At::lang('Assignment'); ?></a>
                        	<a class="btn btn-grey" href="<?php echo $this->createUrl('generate'); ?>"><i class="fa fa-key"></i> <?php echo At::lang('Generate'); ?></a>
                            <a class="btn btn-warning" href="<?php echo $this->createUrl('roles'); ?>"><i class="fa fa-heart"></i> <?php echo At::lang('Roles'); ?></a>
                            <a class="btn btn-success" href="<?php echo $this->createUrl('tasks'); ?>"><i class="fa fa-tasks"></i> <?php echo At::lang('Tasks'); ?></a>
                            <a class="btn btn-info" href="<?php echo $this->createUrl('operations'); ?>"><i class="fa fa-plus"></i> <?php echo At::lang('Operations'); ?></a>
                        </p>
                      </div>
                  </div>
              </div>
              <div class="alert alert-success">
              <?php echo At::lang('Please select which items you wish to generate.','permission'); ?>
              </div>
              <?php $form=$this->beginWidget('CActiveForm'); ?>
                
                    <table class="table table-bordered">
    
                        <tbody>
    
                            <?php $this->renderPartial('_generateItems', array(
                                'model'=>$model,
                                'form'=>$form,
                                'items'=>$items,
                                'existingItems'=>$existingItems,
                                'displayModuleHeadingRow'=>true,
                                'basePathLength'=>strlen(Yii::app()->basePath),
                            )); ?>
    
                        </tbody>
    
                    </table>
                    <?php echo CHtml::submitButton('Generate',array('class'=>'btn btn-danger')); ?>
                <?php $this->endWidget(); ?>
            </div>
        </div>
        <!-- /BOX -->
    </div>
</div>
<!-- /EXPORT TABLES -->