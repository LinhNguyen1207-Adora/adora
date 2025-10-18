<div class="ct_slick_slider">
    <div id="contentslider<?php echo $this->id; ?>" class="content_slider">
        <?php foreach($models as $model): ?>
        <?php $img = $model->images;
        if(empty($img)){
            $img = Helper::getImage($model->fulltext);
        }
         ?>
        
        	<div class="itemslider">
				<div class="bxinner">
        	<div class="bximg">
            	<a href="<?php echo $model->url; ?>" ><img src="<?php echo $img; ?>" alt="<?php echo $model->title; ?>" title="<?php echo $model->title; ?>" class="_img"/></a>
            </div>
            
            <h2><a href="<?php echo $model->url; ?>" title="<?php echo $model->title; ?>"><?php echo $model->title; ?> </a></h2>
            <div class="_introtext">
            <p><?php echo Helper::takeShortText($model->introtext.$model->fulltext,30); ?></p>
            </div>
            </div>
            </div>
       
        <?php endforeach; ?>
    </div>
<div class="clearfix"></div>
</div>