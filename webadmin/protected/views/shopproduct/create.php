<?php
/* @var $this ShopproductController */
/* @var $model ShopProduct */
$this->breadcrumbs=array(
	'Shop Products'=>array('admin'),
	'Create',
);
$this->menu=array(
	array('label'=>'Manage ShopProduct', 'url'=>array('admin')),
);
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
                                      
                                  </p>
                                </div>
                            </div>
                        </div>
                    <div class="divide-20"></div>
					<?php $this->renderPartial('_form', array('model'=>$model,'variants'=>$variants)); ?>
                    </div>
                </div>
    </div>
</div>
<!-- / FORM -->   
