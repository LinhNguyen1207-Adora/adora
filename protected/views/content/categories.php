<?php 
$_col = 2;
$count = count($childs);
$_row = ceil($count/$_col);
$_per = floor(100/$_col);
?>
<div class="page-item-news">
	<?php foreach($childs as $key=>$data): ?>
    <div class="col-md-6">
    	<div class="widget-item-news <?php echo Helper::string2id($data->title); ?>">
        	<div class="wheader">
            	<h2><span><?php echo $data->title; ?></span></h2>
            </div>
            <div class="wcontent">
            	<?php $articles = $data->articles;	 
				
				?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
