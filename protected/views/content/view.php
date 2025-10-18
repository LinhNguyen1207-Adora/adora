<div class="page-item page-item-content">
	<div class="page-header">
		<h2><?php echo $model->title;?></h2>
	</div>
    <div class="page-content-inner">
    	<?php if(!empty( $model->introtext)): ?>
    	<strong><?php echo $model->introtext;?></strong>
        <?php endif; ?>
        <div class="fullctartitle">
		<?php echo $model->fulltext;?>	  
        </div>
		
    </div>
<?php $this->renderPartial('_tags',array('tags'=>$model->tagLinks)); ?>
<div class="widget-social">
    <div class="wrap-social-block wrap-social-block_mod-a">
        
    <div class="social-block ">
        <div class="social-block__inner">
            <ul class="social-block__list list-inline">
               <li class="lbshare">
                    <span class="social-block__title">CHIA SẺ</span>
                </li>
                <li>
                    <a title="Chia sẽ qua Facebook" data-toggle="tooltip" class="social_icon facebook" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $model->url; ?>&amp;t=<?php echo $model->title;?>" target="_blank"><i class="fa fa-facebook-square"></i></a>
                </li>
                <li>
                <a title="Chia sẽ qua Twitter" data-toggle="tooltip" class="social_icon twitter" href="https://twitter.com/intent/tweet?original_referer=<?php echo $model->url; ?>&amp;text=<?php echo $model->title;?>&amp;tw_p=tweetbutton&amp;url=<?php echo $model->url; ?>" target="_blank"><i class="fa fa-twitter-square"></i></a>
                </li>
                <li>
                <a title="Chia sẽ qua LinkedIn" href="http://www.linkedin.com/shareArticle?mini=true&amp;url=<?php echo $model->url; ?>" class="social_icon linkedin" target="_blank">
                <i class="fa fa-linkedin-square"></i>
                </a>
                </li>
                <li>
                <a title="Chia sẽ qua Pinterest"  href="javascript:void((function()%7Bvar%20e=document.createElement('script');e.setAttribute('type','text/javascript');e.setAttribute('charset','UTF-8');e.setAttribute('src','http://assets.pinterest.com/js/pinmarklet.js?r='+Math.random()*99999999);document.body.appendChild(e)%7D)());" class="social_icon pinterest">
<i class="fa fa-pinterest-square"></i>
</a>
                </li>
                <li>
                <a title="Chia sẽ qua StumbleUpon" href="http://www.stumbleupon.com/submit?url=<?php echo $model->url; ?>&amp;title=<?php echo $model->title; ?>" target="_blank" class="social_icon stumbleupon">
<i class="fa fa-stumbleupon"></i>
</a>
                </li>
                 <li>
<?php 
At::cs()->registerScriptFile('https://sp.zalo.me/plugins/sdk.js',CClientScript::POS_END);
 ?>
            <div class="zalo-share-button" data-href="" data-oaid="579745863508352884" data-layout="3" data-color="blue" data-customize=false></div>
            </li>
            </ul>
        </div>
    </div>
   </div>
</div>
<div class="mores-article-links">
<div class="row">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    	<div class="widget-more-links">
        	<div class="widget-more-header">
            	<h3>Tin liên quan</h3>
            </div>
            <div class="widget-more-content">
            	 <?php $articles = $model->mores; ?>
            <div class="row">
            	<?php foreach($articles as $article): 
				$img = $article->images;
	if(empty($img)){
		$img = Helper::getImage($article->fulltext);
	}
				?>
				
                <div class="col-xs-12 col-sm-6 col-md-6 relatedPost">
					<div class="newsPost">
						<a href="<?php echo $article->url; ?>" class="newsImage">
							<div class="newsPost-thumb wrap-next-image">
								<img alt="<?php echo $article->title; ?>" src="<?php echo $img; ?>">
							</div>
						</a>
						<div class="newsPost_content">
							<h3 class="title">
								<a href="<?php echo $article->url; ?>"><?php echo $article->title; ?></a>
							</h3>
							<div class="newsPost-wrap">
								<span class="date"><?php echo date('d/m/Y',strtotime($model->modified)); ?></span>
							</div>
						</div>
					</div>
					
                </div>
                <?php endforeach; ?>
            </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>