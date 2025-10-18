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
//Yii::app()->clientScript->registerScriptFile($baseUrl.'/js/flot/jquery.flot.pie.min.js');
//Yii::app()->clientScript->registerScriptFile($baseUrl.'/js/flot/jquery.flot.stack.min.js');
//Yii::app()->clientScript->registerScriptFile($baseUrl.'/js/flot/jquery.flot.crosshair.min.js');

?>						
<!-- ROW 2 -->
<div class="row">
    <div class="col-md-6">
        <!-- BOX -->
        <div class="box border orange">
            <div class="box-title">
                <h4><i class="fa fa-signal"></i> <?php echo At::lang('All visit monthly'); ?></h4>
            </div>
            <div class="box-body">
                <figure class="chart" id="chart_allmonth" style="min-width:250px"></figure>
            </div>
        </div>
        <!-- /BOX -->
    </div>
    <div class="col-md-6">
        <!-- BOX -->
        <div class="box border inverse">
            <div class="box-title">
                <h4><i class="fa fa-bar-chart-o"></i> <?php echo At::lang('Monthly'); ?></h4>
            </div>
            <div class="box-body">
                <figure class="chart" id="chart_monthly" style="min-width:250px"></figure>
            </div>
        </div>
        <!-- /BOX -->
    </div>
</div>
<!-- /ROW 2 -->
<div class="separator"></div>
<script>
$(document).ready(function(e) {
  $("<div id='tooltip'></div>").css({
			position: "absolute",
			display: "none",
			border: "1px solid #fdd",
			padding: "2px",
			"background-color": "#fee",
			opacity: 0.80
		}).appendTo("body");
		
var month_visits=<?php echo CJavaScript::encode($month_visits); ?>;
$.plot($("#chart_allmonth"),[{data:month_visits,label:"<?php echo At::lang('Month'); ?>"}],{series:{lines:{show:!0,lineWidth:2,fill:!0,fillColor:{colors:[{opacity:.05},{opacity:.01}]}},points:{show:true},shadowSize:2,grow:{active:!0,duration:1500}},grid:{hoverable:!0,clickable:!0,tickColor:"#eee",borderWidth:0},colors:["#D9534F"],xaxis:{ticks:11,tickDecimals:0},yaxis:{ticks:11,tickDecimals:0}});

$("#chart_allmonth").bind("plothover",function(event, pos, item){
	if (item) {
		  var month = item.datapoint[0].toFixed(0),
			  visit = item.datapoint[1].toFixed(0);
		  $("#tooltip").html(item.series.label + " " + month + " <?php echo At::lang('Visit'); ?> " + visit)
			  .css({top: item.pageY+5, left: item.pageX+5})
			  .fadeIn(200);
	  } else {
		  $("#tooltip").hide();
	  }
});

var monthly_visits=<?php echo CJavaScript::encode($monthly_visits); ?>;
$.plot($("#chart_monthly"),[{data:monthly_visits,label:"<?php echo At::lang('Day'); ?>"}],{series:{lines:{show:!0,lineWidth:2,fill:!0,fillColor:{colors:[{opacity:.05},{opacity:.01}]}},points:{show:!0},shadowSize:2,grow:{active:!0,duration:1500}},grid:{hoverable:!0,clickable:!0,tickColor:"#eee",borderWidth:0},colors:["#5E87B0"],xaxis:{ticks:11,tickDecimals:0},yaxis:{ticks:11,tickDecimals:0}});

$("#chart_monthly").bind("plothover",function(event, pos, item){
	if (item) {
		  var day = item.datapoint[0].toFixed(0),
			  visit = item.datapoint[1].toFixed(0);
		  $("#tooltip").html(item.series.label + " " + day + " <?php echo At::lang('Visit'); ?> " + visit)
			  .css({top: item.pageY+5, left: item.pageX+5})
			  .fadeIn(200);
	  } else {
		  $("#tooltip").hide();
	  }
});
	
});

</script>