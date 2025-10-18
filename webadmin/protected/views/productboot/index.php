<?php
Yii::app()->clientScript->registerCoreScript('jquery');

/* $str = "Hot, si&#234;u dự &#225;n c&#225;ch Q1 2p, view s&#244;ng, gi&#225; từ 1,3 tỷ, chiết khấu 13%, số lượng c&#243; hạn";
echo html_entity_decode($str, ENT_COMPAT); // Will only convert double quotes
echo "<br>";
echo html_entity_decode($str, ENT_QUOTES); // Converts double and single quotes
echo "<br>";
echo html_entity_decode($str, ENT_NOQUOTES); // Does not convert any quotes */
?>


<?php //echo ini_get('open_basedir'); ?><br>
<?php //var_dump( ini_get('safe_mode')); ?>
<!--  FORM -->
<div class="row">
    <div class="col-md-12">
        <div class="box border">
                    <div class="box-title">
                        <h4><i class="fa fa-bars"></i> <?php echo $this->pageTitle; ?></h4>
                    </div>
                    <div class="box-body">
                    <?php for($i=1;$i<=28;$i++): ?>
                    	<a onClick="if(confirm('Chay du lieu tu dong')){getLink('2017-11-<?php echo $i; ?>');}" class="btn btn-danger">2017-11-<?php echo $i; ?></a> 
                        <?php endfor; ?>    
	                   
                    	<table class="table">
                        	<thead>
                            	<tr>
                                	<th>Get Link</th>
                                    <th>Process Link</th>
                                </tr>
                            </thead>
                        	<tr>
                            	<td>
                                <div id="loadconent" style="width: 500px;height: 300px;overflow: auto;padding-left: 50px;">
                                  <ol id="loadresponser">
                                  </ol>
                                 </div>
                                </td>
                                <td>
                                <div id="loadconent2" style="width: 500px;height: 300px;overflow: auto;padding-left: 50px;">
                                  <ol id="loadresponser2">
                                    
                                  </ol>
                                 </div>
                                </td>
                            </tr>
                        </table>
                    
                    
                    </div>
                </div>
    </div>
</div>
<script>
	function getLink(i)
	{
		$.ajax({
			type: 'GET',
			url: '<?php  echo At::url('productboot/loadproduct'); ?>',
			data:{d:i},
			dataType: 'json',
			success: function(ret){
				if(ret.error == 0){
					$('#loadresponser').append(ret.msg);
					$('#loadconent').animate({scrollTop:$('#loadconent').prop("scrollHeight")},100);
				//	setTimeout(function(){getLink(1)},10000);
				}else{
				//	setTimeout(function(){getLink(1)},60000);
					$('#loadresponser').append(ret.msg);
					$('#loadconent').animate({scrollTop:$('#loadconent').prop("scrollHeight")},100);
					
				}
			}
		});
	}
	
	function getAutoBoot(i)
	{
		$.ajax({
			type: 'GET',
			url: '<?php  echo At::url('realboot/autoinsert'); ?>',
			dataType: 'json',
			error: function(){
				//getAutoBoot(3);
			},
			success: function(ret){
				if(ret.error == 0){
					$('#loadresponser2').append(ret.msg);
					$('#loadconent2').animate({scrollTop:$('#loadconent').prop("scrollHeight")},100);
					setTimeout(function(){getAutoBoot(1)},100*(Math.floor((Math.random() * 10) + 1)));
				}else{
					setTimeout(function(){getAutoBoot(1)},10000);
					$('#loadresponser2').append(ret.msg);
					$('#loadconent2').animate({scrollTop:$('#loadconent').prop("scrollHeight")},100);
				}
			}
		});	
	}
</script>
