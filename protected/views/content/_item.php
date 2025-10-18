<div class="col-sm-6">
    <div class="boxhctigem">
        <div class="bximgitem">
            <a href="<?php echo $data->url; ?>" title="<?php echo $data->title; ?>">
                    <?php 
                    $img = $data->images; 
                    if(empty($img)){ $img =  Helper::getImage($data->fulltext); }
                    $alt = Helper::toSlug($data->title,' ');
                     ?>
                     <img src="<?php echo $img; ?>" alt="<?php echo $alt; ?>" title="<?php echo $data->title; ?>" />
                </a>
        </div>
        <div class="content-news-home">
            <h2><a href="<?php echo $data->url; ?>" title="<?php echo $data->title; ?>"><?php echo $data->title; ?></a></h2>
             <div class="_content">
                <p><time style="font-size: 13px; padding-right: 10px;color: #818181;"><i class="fa fa-clock-o"></i> <?php echo date('d/m/Y',strtotime($data->modified)); ?></time>
                    <?php echo Helper::takeShortText($data->introtext.$data->fulltext,34); ?>
                </p>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>