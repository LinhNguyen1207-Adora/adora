<?php  
$baseUrl = Yii::app()->theme->baseUrl;
Yii::app()->clientScript->registerCoreScript('jquery');
 ?><!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8">
	<meta charset="utf-8">
    <meta name="robots" content="noindex, nofollow" />
	<title><?php echo CHtml::encode($this->pageTitle); ?></title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1, user-scalable=no">
	<!--[if lt IE 9]>
	<script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
	<script src="http://css3-mediaqueries-js.googlecode.com/svn/trunk/css3-mediaqueries.js"></script>
	<![endif]-->
	<link rel="stylesheet" type="text/css" href="<?php echo $baseUrl ?>/css/template.css">
	<link rel="stylesheet" type="text/css"  href="<?php echo $baseUrl ?>/css/responsive.css">
	<link rel="stylesheet" href="<?php echo $baseUrl ?>/font-awesome/css/font-awesome.min.css">
</head>
<body>	
	<!-- PAGE -->
	<section id="page">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="divide-100"></div>
				</div>
			</div>
			<div class="row">
				<?php echo $content; ?>
			 </div>
		</div>
	</section>
	
</body>
</html>