<?php $this->beginContent('/layouts/main'); ?>
<div class="container">
    <div class="main-column-3">
        <div class="widget-left">
            <?php  Template::loadModule('left'); ?>
        </div>
        <div class="main-component">
        	 <?php if(Template::countModule('mainslideshow')): ?>
             <div class="main-slideshow-com">
                 <?php Template::loadModule('mainslideshow'); ?>
             </div>
              <?php endif; ?>
        <?php echo $content; ?>
        </div>
        <div class="widget-right">
            <?php  Template::loadModule('right'); ?>
        </div>
        <div class="clear"></div>
    </div>
</div>
<?php $this->endContent(); ?>