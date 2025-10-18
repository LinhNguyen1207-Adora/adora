<div class="tags-list tag-clouds">
<ul>
<?php  
if($params->get('showtagconent',1)){
	foreach($tags_content as $tag=>$weight)
	{
		$link=CHtml::link(CHtml::encode($tag), array('content/index','tag'=>$tag));
		echo CHtml::tag('li', array(
			'class'=>'tag',
		), $link);
	}
}
?>
    </ul>
</div>
