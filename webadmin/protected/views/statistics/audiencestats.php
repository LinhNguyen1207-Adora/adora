<?php
/* @var $this StatisticsController */

$this->breadcrumbs=array(
	'Statistics',
	'Overview',
);
$baseUrl = Yii::app()->theme->baseUrl;
Yii::app()->clientScript->registerScriptFile($baseUrl.'/js/flot/jquery.flot.min.js');
//Yii::app()->clientScript->registerScriptFile($baseUrl.'/js/flot/jquery.flot.time.min.js');
//Yii::app()->clientScript->registerScriptFile($baseUrl.'/js/flot/jquery.flot.selection.min.js');
//Yii::app()->clientScript->registerScriptFile($baseUrl.'/js/flot/jquery.flot.resize.min.js');
Yii::app()->clientScript->registerScriptFile($baseUrl.'/js/flot/jquery.flot.pie.min.js');
//Yii::app()->clientScript->registerScriptFile($baseUrl.'/js/flot/jquery.flot.stack.min.js');
//Yii::app()->clientScript->registerScriptFile($baseUrl.'/js/flot/jquery.flot.crosshair.min.js');

?>

<!-- ROW 3 -->
<div class="row">
    <div class="col-md-6">
        <!-- BOX -->
        <div class="box border blue">
            <div class="box-title">
                <h4><i class="fa fa-signal"></i> <?php echo At::lang('Device'); ?></h4>
            </div>
            <div class="box-body">
                <figure class="chart" id="pie_chart_device" style="min-width:250px"></figure>
            </div>
        </div>
        <!-- /BOX -->
    </div>
    <div class="col-md-6">
        <!-- BOX -->
        <div class="box border green">
            <div class="box-title">
                <h4><i class="fa fa-bar-chart-o"></i> <?php echo At::lang('Social network'); ?></h4>
            </div>
            <div class="box-body">
                <figure class="chart" id="pie_chart_social" style="min-width:250px"></figure>
            </div>
        </div>
        <!-- /BOX -->
    </div>
</div>
<!-- /ROW 2 -->
<div class="row">
	<div class="col-md-12">
        <!-- BOX -->
        <div class="box border pink">
            <div class="box-title">
                <h4><i class="fa fa-bar-chart-o"></i> <?php echo At::lang('Browser'); ?></h4>
            </div>
            <div class="box-body">
                <figure id="pie_chart_browser" style="min-height:500px; overflow:hidden; min-width:250px"></figure>
            </div>
        </div>
        <!-- /BOX -->
    </div>
</div>
<div class="separator"></div>
<script>
$(document).ready(function(e) {
var pie_browser_chart=<?php echo CJavaScript::encode($pie_browsers); ?>;
$.plot($("#pie_chart_browser"),pie_browser_chart,{series:{pie:{show:true}},colors:["#D9534F","#A8BC7B","#F0AD4E","#70AFC4","#DB5E8C","#FCD76A","#A696CE"]});
var pie_device_chart=<?php echo CJavaScript::encode($devices); ?>;
$.plot($("#pie_chart_device"),pie_device_chart,{series:{pie:{show:!0}},colors:["#D9534F","#A8BC7B","#F0AD4E","#70AFC4","#DB5E8C","#FCD76A","#A696CE"]});

var pie_social_chart=<?php echo CJavaScript::encode($socials); ?>;
$.plot($("#pie_chart_social"),pie_social_chart,{series:{pie:{show:!0}},colors:["#D9534F","#A8BC7B","#F0AD4E","#70AFC4","#DB5E8C","#FCD76A","#A696CE"]});
});

</script>