<style>
.page-news-content{padding: 10px 10px;}
._item{border-top: 1px solid #DFDFDF;}
._item h3{padding: 5px;margin: 0px;background: #F7F7F7;}
</style>
<div class="page-item-news">
	<div class="heading">
    	<h2><?php echo $this->pageTitle; ?></h2>
    </div>
    <div class="page-news-content">
    	<?php foreach($news as $data): ?>
        	<div class="_item">
            	<h3><a href="<?php echo $data->url; ?>" title="<?php echo CHtml::encode($data->title); ?>"><?php echo $data->title; ?></a></h3>
                <div class="_content">
                <p><?php echo Helper::takeShortText($data->introtext.$data->fulltext,50); ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
