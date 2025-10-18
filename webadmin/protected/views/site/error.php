<?php
$this->pageTitle=Yii::app()->name . ' - Error';
$this->breadcrumbs=array(
	'Error',
);
?>

<div class="col-md-12 not-found text-center">
   <div class="error-500">
     <?php echo $code; ?>
   </div>
</div>
<div class="col-md-4 col-md-offset-4 not-found text-center">
   <div class="content">
      <h3><?php echo At::lang('Oops! Something went wrong'); ?></h3>
      <p>
        <?php echo CHtml::encode($message); ?>
      </p>
      <div class="btn-group">
        <a onClick="history.go(-1);" class="btn btn-danger"><i class="fa fa-chevron-left"></i> <?php echo At::lang('Go Back'); ?></a>
        <a href="<?php echo Yii::app()->homeUrl; ?>" class="btn btn-default"><?php echo At::lang('Dashboard'); ?></a>
      </div>
   </div>
</div>