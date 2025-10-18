<?php
/* @var $this ContentController */
/* @var $model Content */

$this->breadcrumbs=array(
	At::lang('Contents','Content')=>array('admin'),
	At::lang('Create'),
);

/* $this->menu=array(
	array('label'=>At::lang('Save'), 
				'linkOptions'=>array(
							'class'=>'btn btn-success',
							'onclick'=>'SubmitAdminForm("");')),
	array('label'=>At::lang('Cancel'), 'url'=>array('admin'), 'linkOptions'=>array('class'=>'btn btn-danger')),
); */
$this->pageTitle = At::lang('Create Content','Content');
?>

<!--  FORM -->
<div class="row">
    <div class="col-md-12">
        <div class="box border">
                    <div class="box-title">
                        <h4><i class="fa fa-bars"></i> <?php echo $this->pageTitle; ?></h4>
                    </div>
                    <div class="box-body">
                        <div class="row">
                              <div class="dataTables_header clearfix">
                              <div class="col-md-12">
                                  <p class="btn-toolbar">
                                      <a class="btn btn-danger" href="<?php echo $this->createUrl('admin'); ?>"><i class="fa fa-reply"></i> <?php echo At::lang('Back'); ?></a>
                                      <a class="btn btn-primary" onClick="Trananh.submitbutton();"><i class="fa fa-save"></i> <?php echo At::lang('Save'); ?></a>
                                  </p>
                                </div>
                            </div>
                        </div>
                        <div class="divide-20"></div>
                        <?php echo $this->renderPartial('_form', array('model'=>$model)); ?>                     
                    </div>
                </div>
    </div>
</div>
<!-- / FORM -->   
