<?php 
Yii::app()->clientScript->registerCssFile(BASE_URL.'/media/treeview/jquery.treeview.css');
Yii::app()->clientScript->registerScriptFile(BASE_URL.'/media/treeview/jquery.cookie.js');
Yii::app()->clientScript->registerScriptFile(BASE_URL.'/media/treeview/jquery.treeview.js');
 ?>
<div class="page-item <?php echo $pageclass; ?>">
	<?php if($showpagetitle): ?>
	<div class="page-header">
		<h2><i class="fa fa-sitemap"></i> <?php echo (!empty($pageheading)?$pageheading:$this->pageTitle);?></h2>
	</div>
    <?php endif; ?>
    <div class="page-item-contents-inner">
 <?php 
  $this->widget('zii.widgets.CMenu', array(
	'firstItemCssClass'=>'first',
	'lastItemCssClass'=>'last',
	'linkLabelWrapper'=>'span',
	'activateParents'=>true,
	'activateItems'=>true,
	'activeCssClass'=>'active',
	'htmlOptions'=>array('class'=>$params->get('ulclass')),
	'submenuHtmlOptions'=>array('class'=>'submenu'),
	'id'=>'menutree',
	'items'=>$menu,
	));
  ?>
    </div>
</div>
<script>
$(document).ready(function(e) {
  
	$("#menutree").treeview({
		persist: "location",
		collapsed: false,
		unique: true
	});
	
});
</script>