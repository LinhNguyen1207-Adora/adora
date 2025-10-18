<div class="row">
<?php 
	foreach($datas as $data):
$img = $data->images; 
if(empty($img)){ $img =  Helper::getImage($data->introtext.$data->fulltext); }
 ?>
	  <div class="<?php echo $numcolumn; ?> itemnew">
		<div class="inner">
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