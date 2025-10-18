<div class="list-category-image-thumb">
<ul class="list-article-thumb">
	<?php foreach($models as $model): ?>
    <?php $img = $model->images;
	if(empty($img)){
		$img = Helper::getImage($model->fulltext);
	}
	 ?>
    <li>
    	<div class="itemcat">
        <a href="<?php echo $model->url; ?>" title="<?php echo CHtml::encode($model->title); ?>">
        <img src="<?php echo $img; ?>" alt="<?php echo CHtml::encode($model->title); ?>" style="width:<?php echo $width_thumb; ?>; height:<?php echo $height_thumb; ?>;" />
        <h2><?php echo $model->title; ?></h2>
        <span class="date-push"><?php echo date('d-m-Y',strtotime($model->created)); ?></span>
        <div class="clearfix"></div>
        </a>
        </div>
    </li>
    <?php endforeach; ?>
</ul>
</div>