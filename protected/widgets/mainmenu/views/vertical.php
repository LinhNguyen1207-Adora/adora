<?php  
 $this->widget('zii.widgets.CMenu', array(
	'firstItemCssClass'=>'first',
	'lastItemCssClass'=>'last',
	'linkLabelWrapper'=>'span',
	'activateParents'=>true,
	'activateItems'=>true,
	'activeCssClass'=>'active',
	'htmlOptions'=>array('class'=>'nav nav-pills nav-stacked'),
	'submenuHtmlOptions'=>array('class'=>'submenu'),
	'id'=>$params->get('ulid','main-menu'),
		'items'=>$menu,
	));