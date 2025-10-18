<div id="slicksliderbanner<?php echo $this->id; ?>" class="bnslicksliders" >
    <?php foreach($banners as $key=>$banner): ?>
    <div class="slitem">
    	<a href="<?php echo $banner->link; ?>" title="<?php echo $banner->title; ?>">
        <img class="_img" src="<?php echo $banner->image; ?>" alt="<?php echo $banner->title; ?>"/>
        </a>
    </div>
    <?php endforeach; ?>      
</div>