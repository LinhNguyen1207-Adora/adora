<?php 
$this->setMetaKey($model->metakey);
$this->setMetaDesc($model->metadesc);
 ?>
<div class="page-item page-item-content">
	<?php if(trim($params->get('header_text',''))): ?>
    <div class="page-header-text">
    	<p class="bg-warning">
        	<?php echo $params->get('header_text',''); ?>
        </p>
    </div>
    <?php endif; ?>
	<div class="page-header">
		<h2><?php echo $model->title;?></h2>
	</div>
    <div class="page-content-inner">
    	<strong><?php echo $model->introtext;?></strong>
		<?php echo $model->fulltext;?>	    	
    </div>
    <?php if(trim($params->get('footer_text',''))): ?>
    <div class="page-footer-text">
    	<p class="bg-warning">
        	<?php echo $params->get('footer_text',''); ?>
        </p>
    </div>
    <?php endif; ?>
<?php 
if($params->get('showtags',0))
	$this->renderPartial('_tags',array('tags'=>$model->tagLinks));
?>
</div>