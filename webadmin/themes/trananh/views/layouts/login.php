<?php  
$baseUrl = Yii::app()->theme->baseUrl;
Yii::app()->clientScript->registerCoreScript('jquery');
 ?><!DOCTYPE html>
<html lang="<?php echo Yii::app()->language; ?>">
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
    <link rel="stylesheet" type="text/css" href="<?php echo $baseUrl ?>/js/uniform/css/uniform.default.min.css" />
</head>
<body class="login">	
	<!-- PAGE -->
	<section id="page">
    	<?php echo $content; ?>
	</section>
	<!--/PAGE -->
    <script src="<?php echo $baseUrl ?>/js/bootstrap.min.js"></script>
	<script type="text/javascript" src="<?php echo $baseUrl ?>/js/uniform/jquery.uniform.min.js"></script>
    <script type="text/javascript">
	$(document).ready(function(e) {
        $(".uniform").uniform();
    });
	</script>
</body>
</html>