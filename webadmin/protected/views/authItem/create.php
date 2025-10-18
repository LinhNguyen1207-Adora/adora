<?php 
$this->breadcrumbs=array(
	At::lang('Roles','permission')=>array('roles'),
	At::lang('Tasks','permission')=>array('tasks'),
	At::lang('Operations','permission')=>array('operations'),
);
 ?>
<div class="row">
    <div class="col-md-12">
        <div class="box border">
                    <div class="box-title">
                        <h4><i class="fa fa-bars"></i> <?php echo At::lang('Create :type','permission', array(':type'=>Permission::getAuthItemTypeName($_GET['type']),	)); ?></h4>
                    </div>
                    <div class="box-body">
                        <div class="row">
                              <div class="dataTables_header clearfix">
                              <div class="col-md-12">
                                  <p class="btn-toolbar">
                                      <a class="btn btn-danger" href="<?php echo Yii::app()->user->returnUrl; ?>"><i class="fa fa-reply"></i> <?php echo At::lang('Back'); ?></a>
                                      <a class="btn btn-primary" onClick="Trananh.submitbutton();"><i class="fa fa-save"></i> <?php echo At::lang('Save'); ?></a>
                                  </p>
                                </div>
                            </div>
                        </div>
                        <div class="divide-20"></div>
                        <?php $this->renderPartial('_form', array('model'=>$formModel)); ?>
                    </div>
                </div>
    </div>
</div>