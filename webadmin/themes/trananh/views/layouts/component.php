<?php $baseUrl = Yii::app()->theme->baseUrl; ?><!DOCTYPE html>

<html class="" lang="en">

<head>

<meta charset="utf-8">

<meta name="robots" content="noindex, nofollow" />

<title><?php  echo $this->pageTitle; ?></title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta name="description" content="">

<meta name="author" content="">

<link rel="shortcut icon" href="css/images/favicon.png">

<link rel="stylesheet" type="text/css" href="<?php echo $baseUrl ?>/css/template.css">

<link rel="stylesheet" type="text/css"  href="<?php echo $baseUrl ?>/css/themes/default.css">

<!-- Le styles -->

</head>



<body>

        <?php echo $content; ?>

</body>

</html>

