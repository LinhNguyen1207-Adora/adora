<?php $this->beginContent('/layouts/main'); ?>
<div class="home_slider">
	<?php  Template::loadModule('homeslider',false); ?>
</div>
<div class="main_component">
<?php echo $content; ?>
</div>
<?php $this->endContent(); ?>