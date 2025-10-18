<?php 
Yii::app()->clientScript->registerScriptFile(BASE_URL.'/media/Croppie/croppie.min.js',CClientScript::POS_END);
Yii::app()->clientScript->registerCssFile(BASE_URL.'/media/Croppie/croppie.css');
 ?>
 <style>
 .upload-demo-wrap {width: 355px; height: 463px;}
 </style>
 <div class="page-item">
 	<div class="page-heading">

    	<h2><i class="fa fa-image"></i> <?php echo $this->pageTitle; ?></h2>

    </div>
<div id="warraperupload">
<div style="width:960px; height:960px; background:url('<?php echo ROOT_URL.'/data/images/1.png'; ?>'); padding-top: 14px;padding-left: 303px;">

<div class="upload-demo-wrap"><div id="upload-demo"></div></div>
</div>
 <div class="actions">
 <a class="btn file-btn">
 <label>
 Chọn Ảnh: <input type="file" id="upload" value="Choose a file" accept="image/*" />
</label>    
</a>
                                
<button class="upload-result btn btn-warning">Tạo Hình ảnh</button>
</div>
<div class="upload-msg"></div>
</div>    
</div>                      
<script>
function demoUpload() {
		var $uploadCrop;

		function readFile(input) {
 			if (input.files && input.files[0]) {
	            var reader = new FileReader();
	            
	            reader.onload = function (e) {
					$('.upload-demo').addClass('ready');
	            	$uploadCrop.croppie('bind', {
	            		url: e.target.result
	            	}).then(function(){
	            		console.log('jQuery bind complete');
	            	});
	            	
	            };
	            
	            reader.readAsDataURL(input.files[0]);
	        }
	        else {
		        alert("Trình duyệt bạn không hỗ trợ chức năng này.");
		    }
		};

		$uploadCrop = $('#upload-demo').croppie({
			viewport: {
				width: 355,
				height: 463,
				type: 'square'
			},
			enableExif: true
		});

		$('#upload').on('change', function () { readFile(this); });
		$('.upload-result').on('click', function (ev) {
			$uploadCrop.croppie('result', {
				type: 'base64',
				size: 'viewport'
			}).then(function (resp) {
				$.ajax({url:"<?php echo At::url('site/saveimage'); ?>",type:"POST",data:{b64:resp}, beforeSend: function(e){Loading.show();},dataType:"html",success: function(html){
					Loading.hide();
					$('#warraperupload').html(html);
				}
				});
			});
		});
	}
$(document).ready(function(e) {
    	demoUpload();
});
</script>
<script type="text/javascript">+function(){var width=screen.width;var mdBreakpoint=768;var scale=Math.floor(width/mdBreakpoint*100)/100;if(width < 768){document.getElementById('viewport').setAttribute('content','width=device-width, initial-scale='+scale+', minimum-scale='+scale);}}();</script>