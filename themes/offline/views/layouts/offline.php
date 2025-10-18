<?php
Yii::app()->clientScript->registerCoreScript('jquery');
$sitename = At::cf()->get('sitename');
$now = time();
$startDate = strtotime(Yii::app()->config->get('dateupdate'));
$endDate = strtotime(Yii::app()->config->get('countdown'));


?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
 <meta charset="utf-8">
    <title><?php echo $sitename;?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
<style type="text/css">
html {height: 100%;}
body { font:normal 13px/1.8em Arial, Helvetica, sans-serif; color:#555; }
</style>
<link rel="stylesheet" href="<?php  echo Yii::app()->theme->baseUrl.'/assets/'; ?>jbclock.css" type="text/css" media="all">
<script type="text/javascript" src="<?php  echo Yii::app()->theme->baseUrl.'/assets/'; ?>jbclock.js"></script>
                <script type="text/javascript">
            $(document).ready(function(){
                JBCountDown({
                    secondsColor : "#ffdc50",
                    secondsGlow  : "none",
                    
                    minutesColor : "#9cdb7d",
                    minutesGlow  : "none",
                    
                    hoursColor   : "#378cff",
                    hoursGlow    : "none",
                    
                    daysColor    : "#ff6565",
                    daysGlow     : "none",
                    
                    startDate   : "<?php  echo $startDate; ?>",
                    endDate     : "<?php  echo $endDate; ?>",
                    now         : "<?php  echo $now; ?>",
                    seconds     : "07"
                });
            });
        </script>
</head>
<body>
<?php echo $content; ?>
</body>
</html>