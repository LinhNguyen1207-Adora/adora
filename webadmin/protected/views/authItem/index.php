<?php
/* @var $this AuthItemController */

$this->breadcrumbs=array(
	'Auth Item',
);
?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>

<p>
	You may change the content of this page by modifying
	the file <tt><?php echo __FILE__; ?></tt>.
</p>
<?php 

$authManager = Yii::app()->getAuthManager();
print_r($authManager->itemTable);
 
 ?>