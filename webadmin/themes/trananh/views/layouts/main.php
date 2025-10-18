<?php  
$baseUrl = Yii::app()->theme->baseUrl;
Yii::app()->clientScript->registerCoreScript('jquery');
Yii::app()->clientScript->registerCoreScript('jquery.ui');
 ?><!DOCTYPE html>
<html lang="<?php echo Yii::app()->language; ?>">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8">
	<meta charset="utf-8">
    <meta name="robots" content="noindex, nofollow" />
	<title><?php echo CHtml::encode($this->pageTitle); ?></title>
<?php /* <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1, user-scalable=no">  */ ?>
	<!--[if lt IE 9]>
	<script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
	<script src="http://css3-mediaqueries-js.googlecode.com/svn/trunk/css3-mediaqueries.js"></script>
	<![endif]-->
	<link rel="stylesheet" type="text/css" href="<?php echo $baseUrl ?>/css/template.css">
	<link rel="stylesheet" type="text/css"  href="<?php echo $baseUrl ?>/css/themes/default.css">
	<link rel="stylesheet" type="text/css"  href="<?php echo $baseUrl ?>/css/responsive.css">
	<link rel="stylesheet" href="<?php echo $baseUrl ?>/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo $baseUrl ?>/js/uniform/css/uniform.default.min.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo $baseUrl ?>/js/gritter/css/jquery.gritter.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo $baseUrl ?>/js/bootstrap-switch/bootstrap-switch.min.css" />
    <style>
	.cur{cursor:pointer;}
	</style>
</head>
<body>
	<!-- HEADER -->
	<header class="navbar clearfix " id="header">
		<div class="container">
				<div class="navbar-brand">
					<!-- COMPANY LOGO -->
					<a href="<?php echo BASE_URL; ?>">
						<img src="<?php echo $baseUrl; ?>/img/logo/logo.png" alt="Thiết kế web Trần Ánh" class="img-responsive" height="30" width="120" title="Trần Ánh: Thiết kế web" />
					</a>
					<!-- /COMPANY LOGO -->
					<!-- SIDEBAR COLLAPSE -->
					<div id="sidebar-collapse" class="sidebar-collapse btn">
						<i class="fa fa-bars" 
							data-icon1="fa fa-bars" 
							data-icon2="fa fa-bars" ></i>
					</div>
					<!-- /SIDEBAR COLLAPSE -->
				</div>
				<!-- NAVBAR LEFT -->
				<ul class="nav navbar-nav pull-right " id="navbar-left">
					<li class="dropdown">
						<a href="<?php echo ROOT_URL; ?>" target="_blank" class="team-status-toggle dropdown-toggle tip-bottom" data-toggle="tooltip">
							<i class="fa fa-desktop"></i>
							<span class="name"><?php echo At::lang('View site'); ?></span>
						</a>
					</li>
                    <?php if(!Yii::app()->user->isGuest): ?>
					<li class="dropdown">
						<a href="#" class="dropdown-toggle" data-toggle="dropdown">
							<i class="fa fa-user"></i>
							<span class="name"><?php echo Yii::app()->user->name; ?></span>
                            <i class="fa fa-angle-down"></i>
						</a>
                        <ul class="dropdown-menu">
							<li><a href="<?php echo Yii::app()->createUrl('user/profile'); ?>"><i class="fa fa-user"></i> <?php echo At::lang('My Profile','User'); ?></a></li>
							<li><a href="<?php echo Yii::app()->createUrl('user/update',array('id'=>Yii::app()->user->id)); ?>"><i class="fa fa-cog"></i> <?php echo At::lang('Account Settings','User') ?></a></li>
							<li><a href="<?php echo Yii::app()->createUrl('login/logout'); ?>"><i class="fa fa-power-off"></i> <?php echo At::lang('Log Out'); ?></a></li>
						</ul>
					</li>
                    <?php endif; ?>
				</ul>
				<!-- /NAVBAR LEFT -->
				
		</div>
		
	</header>
	<!--/HEADER -->
	
	<!-- PAGE -->
	<section id="page">
				<!-- SIDEBAR -->
				<div id="sidebar" class="sidebar">
					<div class="sidebar-menu nav-collapse">
						<!-- SIDEBAR MENU -->
                        <?php $this->widget('SlideBar'); ?>
						<!-- /SIDEBAR MENU -->
					</div>
				</div>
				<!-- /SIDEBAR -->
		<div id="main-content">
			<div class="container">
				<div class="row">
					<div id="content" class="col-lg-12">
						<!-- PAGE HEADER-->
						<div class="row">
							<div class="col-sm-12">
								<div class="page-header">
									<!-- STYLER -->
									
									<!-- /STYLER -->
									<!-- BREADCRUMBS -->
                                    <?php 
								$this->widget('zii.widgets.CBreadcrumbs', array(
        'links'=>$this->breadcrumbs,
        'homeLink'=>'<li><i class="fa fa-home"></i> <a href="'.Yii::app()->homeUrl.'">'.At::lang('Dashboard').'</a></li>',
        'tagName'=>'ul',
        'separator'=>'',
        'activeLinkTemplate'=>'<li><a href="{url}">{label}</a></li>',
        'inactiveLinkTemplate'=>'<li><span>{label}</span></li>',
        'htmlOptions'=>array ('class'=>'breadcrumb')
    ));
									 ?>
									
									<!-- /BREADCRUMBS -->
									<div class="clearfix">
										<h3 class="content-title pull-left"><?php echo $this->pageTitle; ?></h3>
									</div>
                                    <?php 
	$this->widget('ext.flash.Flash',array('keys'=>array('success','error','info')));
?>
								</div>
							</div>
						</div>
						<!-- /PAGE HEADER -->
                        <div class="row">
							<div class="col-sm-12">
                            <?php echo $content; ?>
                            </div>
                        </div>
                        <!-- /CONTENT -->
					</div>
				</div>
			</div>
		</div>
	</section>
	<!--/PAGE -->
	<!-- BOOTSTRAP -->
	<script src="<?php echo $baseUrl; ?>/js/bootstrap.min.js"></script>
	<!-- SLIMSCROLL -->
	<script type="text/javascript" src="<?php echo $baseUrl; ?>/js/jQuery-slimScroll-1.3.0/jquery.slimscroll.min.js"></script>
	<script type="text/javascript" src="<?php echo $baseUrl; ?>/js/jQuery-slimScroll-1.3.0/slimScrollHorizontal.min.js"></script>
	<!-- COOKIE -->
	<script type="text/javascript" src="<?php echo $baseUrl; ?>/js/jQuery-Cookie/jquery.cookie.min.js"></script>
    <script type="text/javascript" src="<?php echo $baseUrl ?>/js/uniform/jquery.uniform.min.js"></script>
    <script type="text/javascript" src="<?php echo $baseUrl ?>/js/gritter/js/jquery.gritter.min.js"></script>
    <script type="text/javascript" src="<?php echo $baseUrl ?>/js/bootstrap-switch/bootstrap-switch.min.js"></script>
    
    
	<!-- CUSTOM SCRIPT -->
	<script src="<?php echo $baseUrl; ?>/js/script.js"></script>
    <script src="<?php echo $baseUrl; ?>/js/core.js"></script>
	<script>
		jQuery(document).ready(function() {		
			App.setPage("fixed_header_sidebar");   //Set current page
			App.init(); //Initialise plugins and elements
		});
	</script>
	<!-- /JAVASCRIPTS -->
</body>
</html>