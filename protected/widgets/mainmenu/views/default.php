<?php  
 $this->widget('LightMenu', array(
	'firstItemCssClass'=>'first',
	'lastItemCssClass'=>'last',
	'linkLabelWrapper'=>'span',
	'activateParents'=>true,
	'activateItems'=>true,
	'activeCssClass'=>'active',
	'htmlOptions'=>array('class'=>$params->get('ulclass')),
	'submenuHtmlOptions'=>array('class'=>'submenu'),
	'id'=>$params->get('ulid','main-menu'),
	'items'=>$menu,
	));