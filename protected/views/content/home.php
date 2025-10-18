<div class="page-item homepagect">
	<?php if($showpagetitle): ?>
	<div class="page-header">
		<h2><span><?php echo (!empty($pageheading)?$pageheading:$this->pageTitle); ?></span></h2>
	</div>
    <?php endif; ?>
    <div class="page-item-contents-inner homecontentcom">
  
    	<div class="row">
			 <?php foreach($datas as $data):
$img = $data->images; 
if(empty($img)){ $img =  Helper::getImage($data->introtext.$data->fulltext); }
		 ?>
			  <div class="col-xs-6 col-sm-3 col-md-3">

        <div class="block_first">
            <div class="_img">
        	<a href="<?php echo $data->url; ?>" title="<?php echo $data->title; ?>">
            <img class="lazyload" src="<?php echo $img; ?>" title="<?php echo $data->title; ?>" />
            </a>
            </div>
            <div class="infos">
                <h3 class="title"><a href="<?php echo $data->url; ?>" title="<?php echo $data->title; ?>"><?php echo $data->title; ?></a></a></h3>
                <div class="_desc"><?php echo Helper::takeShortText($data->introtext.' '.$data->fulltext,30); ?></div>
            </div>
        </div>
        </div>

        <?php endforeach; ?>

    	</div>
    </div>
</div>