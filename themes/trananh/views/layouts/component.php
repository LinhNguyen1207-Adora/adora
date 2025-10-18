<?php 
At::cs()->registerCoreScript('jquery');
$themeUrl =  At::themeAssets(true);
 ?><!doctype html>
<html>
<head>
<meta charset="utf-8">
    <title><?php echo CHtml::encode($this->pageTitle); ?></title>
	<link type="image/x-icon" rel="shortcut icon" href="/favicon.ico"/>
    <link rel="stylesheet" type="text/css" href="<?php echo $themeUrl; ?>/bootstrap/css/bootstrap.min.css" />
    <link href="<?php echo $themeUrl; ?>/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="<?php echo $themeUrl; ?>/css/main.css" />
</head>

<body>
<?php echo $content; ?>
</body>
</html>