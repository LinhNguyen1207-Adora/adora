<?php 
At::cs()->registerCoreScript('jquery');
$themeUrl =  At::themeAssets(true);
$sitename = At::cf()->get('sitename');
At::cs()->registerScriptFile($themeUrl.'/js/script.js?v=1.4',CClientScript::POS_END);
At::cs()->registerScriptFile(ROOT_URL.'/media/js/shop.js?v='.time(),CClientScript::POS_END);
At::cs()->registerScriptFile($themeUrl.'/bootstrap/js/bootstrap.min.js');
At::cs()->registerScriptFile($themeUrl.'/js/zeynep/jquery.zeynep.min.js',CClientScript::POS_END);
At::cs()->registerScriptFile(ROOT_URL.'/media/js/lazyload.min.js',CClientScript::POS_END);
Yii::app()->clientScript->registerScriptFile(BASE_URL.'/media/slick/slick.min.js',  CClientScript::POS_END );
$cssdefaultpage = '
:root{ 
--bgcolor: #'.Yii::app()->config->get('bgcolordefault').'; 
--txtcolor: #'.Yii::app()->config->get('textcolordefault').';
--menucolor: #'.Yii::app()->config->get('maincolordefault').';
--pagetitlecolor: #'.Yii::app()->config->get('colorpagetitle').'; 
--bgfootercolor: #'.Yii::app()->config->get('bgfootercolor').'; 
--bgsubfootercolor: #'.Yii::app()->config->get('bgsubfootercolor').'; 
--bgtoolbarcolor: #'.Yii::app()->config->get('bgtoolbarcolor').'; 
}
';
$cssdefaultpage.=Yii::app()->config->get('cssmodified');
Yii::app()->clientScript->registerCss('cssdefaultpage',$cssdefaultpage);
?><!DOCTYPE html>
<html lang="<?php echo Yii::app()->language; ?>">
<head>
<meta charset="utf-8">
	<base href="<?php echo At::root(); ?>/" />
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="audience" content="general" />
    <meta name="resource-type" content="document" />
    <meta name="abstract" content="<?php echo $sitename; ?>" />
    <meta name="classification" content="<?php echo $sitename; ?>" />
    <meta name="distribution" content="Global" />
    <meta name="revisit-after" content="1 days" />
    <meta name="theme-color" content="#<?php echo Yii::app()->config->get('maincolordefault'); ?>"/>
	<title><?php echo $this->pageTitle;?></title>
     <?php if(!empty(Yii::app()->config->get('fontfilepath'))): ?>
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
   <link href="<?php echo Yii::app()->config->get('fontfilepath'); ?>&display=swap" rel="stylesheet">
   <?php endif; ?>
    <link type="image/x-icon" rel="shortcut icon" href="media/favicon/favicon.ico"/>
	<link rel="apple-touch-icon" href="media/favicon/apple-touch-icon.png" />
    <link rel="apple-touch-icon" sizes="57x57" href="media/favicon/apple-touch-icon-57x57-precomposed.png" />
    <link rel="apple-touch-icon" sizes="72x72" href="media/favicon/apple-touch-icon-72x72-precomposed.png" />
    <link rel="apple-touch-icon" sizes="76x76" href="media/favicon/apple-touch-icon-76x76-precomposed.png" />
    <link rel="apple-touch-icon" sizes="114x114" href="media/favicon/apple-touch-icon-114x114-precomposed.png" />
    <link rel="apple-touch-icon" sizes="120x120" href="media/favicon/apple-touch-icon-120x120-precomposed.png" />
    <link rel="apple-touch-icon" sizes="144x144" href="media/favicon/apple-touch-icon-144x144-precomposed.png" />
    <link rel="apple-touch-icon" sizes="152x152" href="media/favicon/apple-touch-icon-152x152-precomposed.png" />
    <link rel="stylesheet" type="text/css" href="<?php echo $themeUrl; ?>/bootstrap/css/bootstrap.min.css" />
    <link href="<?php echo $themeUrl; ?>/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="<?php echo $themeUrl; ?>/css/main.css?v=7.6" />
<?php if(!empty(Yii::app()->config->get('fontgooglecss'))): ?>
<style>
body{<?php echo Yii::app()->config->get('fontgooglecss'); ?>}
</style>
<?php endif; ?>
</head>
<body class="<?php echo Yii::app()->controller->id .' '. Yii::app()->controller->action->id; ?>">
<div id="fb-root"></div>
	<div class="search-full-destop">
  <div class="search-eveland js-box-search">
    <div class="drawer-search-top">
      <h3 class="drawer-search-title">Tìm kiếm</h3>
    </div>
	<?php echo CHtml::beginForm(array('shopproduct/search'),'get'); ?>
<div class="form-search">
	<div class="_inner">
        <?php //echo CHtml::dropdownList('c','',ShopCategories::getOptions(),array('class'=>'drcat')); ?>
        <input type="text" name="q" value="" placeholder="Nhập từ khóa bạn cần tìm?" class="input_search form-control" required />
        <button type="submit" class="btnsearch btn btn-warning"><i class="fa fa-search"></i> <span class="_text">Tìm</span></button>
    </div>
</div>
<?php echo CHtml::endForm(); ?>
    <div class="drawer_back">
      <a href="javascript:void(0)" class="close-search js-drawer-close set-16-svg">
        Đóng <i class="fa fa-times"></i>
      </a>
    </div>
    <div class="result_prod js_productSearchResults"><div class="js_search_results row"></div></div>
  </div>
  <div class="bg_search_box">
  </div>
</div>
<div id="mainmenumobile" class="zeynep">
	<div class="logoswipxs">
		<a class="logo_swipe" href="<?php echo ROOT_URL; ?>" title="<?php echo $sitename; ?>">
        <img src="<?php echo ROOT_URL.'/'.Yii::app()->config->get('mainlogo'); ?>?v=1" alt="<?php echo $sitename; ?>" class="_img" />
        </a>
   </div>
   <div id="swipemenumobile"><?php  Template::loadModule('menu',false); ?></div>
	<div class="mbmnsubact">
		<a href="<?php echo At::url('shoporder/managers'); ?>" title="Kiểm tra đơn hàng của bạn" class="btn btn-info btn-block" style="border-radius: 0px;">Kiểm tra đơn hàng</a>
	</div>
</div>
	<h1 class="sr-only"><?php echo $this->pageTitle; ?></h1>
	<header id="header" class="fixtop" >
   		<div class="bartop">
			<div class="container">
				<div class="row">
					<div class="col-xs-12 col-sm-6 col-md-6 hidden-xs">
						<?php Template::loadModule('topleft'); ?>
					</div>
					<div class="col-xs-12 col-sm-6 col-md-6">
						<?php Template::loadModule('topright'); ?>
					</div>
				</div>
			</div>
		</div>
    	<div class="header_mid">
        	<div class="container">
				<div class="tophead">
					
					
					<div class="head_logo">
						<a href="<?php echo At::root(); ?>" title="<?php echo $sitename; ?>" class="logo">
                        <img src="<?php echo Yii::app()->config->get('mainlogo'); ?>" alt="<?php echo $sitename; ?>" title="<?php echo $sitename; ?>" />
                     </a>
					</div>
					<div class="head_mid hidden-xs">
						<div class="head_mind_main">
							<div class="head_hotline">
								<?php Template::loadModule('hotline'); ?>
							</div>
							<div class="head_filter">
								<?php Template::loadModule('search',false); ?>
							</div>
						</div>
						
					</div>
					<div class="head_cart">
						<?php Template::loadModule('shoppingcart',false); ?>
					</div>
					<div class="btnactsearch visible-xs">
					<a class="js-search-destop btn-searchbox" ><i class="fa fa-search"></i> <span class="_txt ">Tìm</span></a>
					
				</div>
					<div class="boxmobileact visible-xs visible-sm">
							<div class="actmobilemn">
								<a class="btn-open-menu"><i class="fa fa-bars"></i> <span class="_txt ">Menu</span></a>
							</div>
						</div>
				</div>
				
                
            </div>
            
        </div>
		<div class="header_menu hidden-xs">
			<div class="container">
				<div id="main_menu">
					<?php Template::loadModule('menu',false); ?>
				</div>
			</div>
		</div>
    </header>
	<section class="main_warraper">
		<div class="main-content colcontent">
			<?php echo $content; ?>
		</div>
	</section>
	<?php if(Template::countModule('homeshipping')): ?>
 <div class="section_homeshipping">
	 <div class="container">
		 <div class="row">
 	<?php Template::loadModule('homeshipping'); ?>
			 </div>
	</div>
</div>
<?php endif; ?>
    <footer id="footer" class="section_footer">
			<div class="footertop">
				<div class="container">
					<div class="row">
						<?php Template::loadModule('footertop'); ?>
					</div>
				</div>
				
			</div>
			<div class="copyright">
				<?php Template::loadModule('copyright'); ?>
			</div>
    </footer>
    
 
<?php echo Yii::app()->config->get('Google.Analytics'); ?>
<div class="zeynep-overlay"></div>
<script type="text/javascript">
$(document).ready(function(e) {
	$(".lazyload").lazyload();
});
</script>
</body>
</html>
<?php //Yii::app()->controller->widget('ext.onscrolltop.onscrolltop'); ?>
<?php //Yii::app()->controller->widget('ext.notification.ohsnap'); ?>
<?php  $this->widget('ext.loading.LoadingWidget'); ?>
<?php Yii::app()->controller->widget('ext.notify.Notify'); ?>
<?php $this->widget('ext.scrolla_animation.ScrollaAnimation');?>
