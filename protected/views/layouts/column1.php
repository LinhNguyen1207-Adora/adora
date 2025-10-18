<?php $this->beginContent('/layouts/main'); ?>
<div class="container">
	<?php if(Template::countModule('slideshow')): ?>
	<div class="row">
    	<div class="slideshow-w">
        	<?php Template::loadModule('slideshow'); ?>
        </div>
    	<div class="clear"></div>
    </div>
    <div class="spacer10"></div>
    <?php endif; ?>
    <div class="component-inner">
	    <?php echo $content; ?>
    </div>
</div>
<?php $this->endContent(); ?>