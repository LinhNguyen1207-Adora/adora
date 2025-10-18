<div class="content-list">
		<h4><?php echo CHtml::link(CHtml::encode($data->title), $data->url); ?></h4>
	<div class="content">
		<?php
			$this->beginWidget('CMarkdown', array('purifyOutput'=>true));
			echo $data->introtext;
			$this->endWidget();
		?>
	</div>
	
    
<?php 
$this->renderPartial('_tags',array('tags'=>$data->tagLinks));
?> 
</div>