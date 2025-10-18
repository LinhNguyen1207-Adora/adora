<?php
/* @var $this StatisticsController */

$this->breadcrumbs=array(
	'Statistics',
	'All traffic source',
);
$baseUrl = Yii::app()->theme->baseUrl;

?>
<style>
.a_maxw{display: block;
    overflow: hidden;
    max-width: 343px;
    text-overflow: ellipsis;
    padding-right: 20px;}
.tablegridview{max-height:300px; overflow-y:scroll;}
.tabletrafficsource{font-size:12px;}
</style>
<!-- ROW 2 -->
<div class="row">
    <div class="col-md-6">
        <!-- BOX -->
        <div class="box border orange">
            <div class="box-title">
                <h4><i class="fa fa-signal"></i> Trong ngày</h4>
            </div>
            <div class="box-body">
            	<div class="tablegridview">
              	<table class="table table-hover tabletrafficsource">
                	<thead>
                    	<th>STT</th>
                        	<th>Link</th>
                            <th>Lượng traffic</th>
                    </thead>
                    <tbody>
                    <?php foreach($all_indays as $i=>$item): ?>
                    	<tr>
                        	<td><?php echo $i+1; ?></td>
                        	<td><a class="a_maxw" target="_blank" href="<?php echo $item['link']; ?>"><?php echo $item['link']; ?></a></td>
                            <td class="text-center"><?php echo $item['traficcount']; ?></td>
                        </tr>
                     <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
        <!-- /BOX -->
    </div>
    <div class="col-md-6">
        <!-- BOX -->
        <div class="box border inverse">
            <div class="box-title">
                <h4><i class="fa fa-bar-chart-o"></i> Trong tuần</h4>
            </div>
            <div class="box-body">
               <div class="tablegridview">
              	<table class="table table-hover tabletrafficsource">
                	<thead>
                    	<th>STT</th>
                        	<th>Link</th>
                            <th>Lượng traffic</th>
                    </thead>
                    <tbody>
                    <?php foreach($all_inweeks as $i=>$item): ?>
                    	<tr>
                        	<td><?php echo $i+1; ?></td>
                        	<td><a class="a_maxw" target="_blank" href="<?php echo $item['link']; ?>"><?php echo $item['link']; ?></a></td>
                            <td class="text-center"><?php echo $item['traficcount']; ?></td>
                        </tr>
                     <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
        <!-- /BOX -->
    </div>
</div>
<!-- /ROW 2 -->
<div class="separator"></div>
