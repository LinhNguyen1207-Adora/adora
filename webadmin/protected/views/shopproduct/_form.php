<?php
/* @var $this ShopproductController */
/* @var $model ShopProduct */
/* @var $form CActiveForm */
$url_thumb = ROOT_URL.'/data/thumb/';
At::cs()->registerCoreScript('jquery.ui'); 
At::cs()->registerCssFile(ROOT_URL.'/media/jqueryUpload/css/jquery.fileupload.css');
$this->widget('ext.loading.LoadingWidget');
Yii::app()->clientScript->registerScriptFile(ROOT_URL.'media/js/simple.money.format.js');
Yii::app()->clientScript->registerScriptFile(ROOT_URL.'media/js/ajaxupload.js');
$details = ShopImage::model()->findAll(array('condition'=>' product_id = '.(isset($model->id)?$model->id:0)));
?>
<script src="<?php echo ROOT_URL.'/media/jqueryUpload/'; ?>js/tmpl.min.js"></script>
<script src="<?php echo ROOT_URL.'/media/jqueryUpload/'; ?>js/load-image.all.min.js"></script>
<script src="<?php echo ROOT_URL.'/media/jqueryUpload/'; ?>js/canvas-to-blob.min.js"></script>
<script src="<?php echo ROOT_URL.'/media/jqueryUpload/'; ?>js/jquery.iframe-transport.js"></script>
<script src="<?php echo ROOT_URL.'/media/jqueryUpload/'; ?>js/jquery.fileupload.js"></script>
<script src="<?php echo ROOT_URL.'/media/jqueryUpload/'; ?>js/jquery.fileupload-process.js"></script>
<script src="<?php echo ROOT_URL.'/media/jqueryUpload/'; ?>js/jquery.fileupload-image.js"></script>
<script src="<?php echo ROOT_URL.'/media/jqueryUpload/'; ?>js/jquery.fileupload-validate.js"></script>
<script src="<?php echo ROOT_URL.'/media/jqueryUpload/'; ?>js/jquery.fileupload-ui.js"></script>

<style>
	.head1{display: flex;}						
	.head1 .col{font-weight: bold;
    display: table-cell;
    font-size: 12px;
    text-align: center;
    padding: 10px;
    border: 1px solid #ccc;
    text-align: center;}				
	.head1 .n1{width: 12.5%;}			
	.head1 .n2{width: 12.5%;}			
	.head1 .n3{width: 25%;}			
	.head1 .n4{width: 25%;}			
	.head1 .n5{width: 25%;}
	.itemline{display: flex;  margin-bottom: 5px;}
	.itemline .col{border: 1px solid #ccc;}
	.itemline .nameimage{width: 12.5%; text-align: center; padding: 10px; font-weight: bold;}
	.itemline .ctval{width: 87.5%;}
	
	.itemdetail{display: flex;}
	.itemdetail .col{padding: 8px;    border: none;  border-right: 1px solid #ccc;}
	.itemdetail .dtname2{width: 14%;}
	.itemdetail .dtprice{width: 29%;}
	.itemdetail .dtstock{width: 29%;}
	.itemdetail .dtsku{width: 28%;}
	.itemline .ctval .itemdetail{ border-bottom: 1px solid #ccc;}
	.taimagebox{}
	.btnupimage{display: flex; width: 56px;height: 56px; border: 1px solid #ccc; border-radius: 5px; margin: 0px auto;text-align: center;position: relative;overflow: hidden;}
	.btnupimage i{margin: 0px auto;font-size: 23px;margin-top: 27%;}
	.btnupimage input{background: transparent; display: block; width: 100%; height: 100%; position: absolute; top: 0px; opacity: 0;}
	.btnupimage .imgshow{  width: 100%;  object-fit: cover;}
	.btnupimage::before{}
	#imageinsert img{border: 1px solid #525252;margin: 5px 5px;}
	#imagegrid{list-style: none;  margin: 0px;  padding: 0px;display: flex;}
	#imagegrid li{ width: 110px; display: inline-block; text-align: center; margin: 10px;border: 1px solid #dedede; padding-bottom: 5px;}
	#imagegrid li p.name{display: none;}
	#imagegrid li .btn{font-size: 12px; padding: 5px;}
	#imagegrid li .text-info{font-size: 11px;}
	#imagegrid li label{font-size: 11px;}
</style>
<div class="content">
<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'adminForm',
	'htmlOptions'=>array('name'=>'adminForm','class'=>'form-horizontal row-fluid','onsubmit'=>'return checkSubmitProduct(this);'),
	'enableAjaxValidation'=>false,
)); ?>
	<?php echo $form->errorSummary($model,null,null,array('class'=>'alert alert-danger')); ?>
	<?php /* <div class="form-group">
		<?php echo $form->labelEx($model,'page_title',array('class'=>'col-sm-3 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textField($model,'page_title',array('class'=>'form-control','placeholder'=>'Enter page_title','size'=>60,'maxlength'=>255)); ?>
        		<?php echo $form->error($model,'page_title'); ?>
        </div>
	</div> */ ?>
<div class="pageformroduct">
	 <ul class="nav nav-tabs">
             <li class="active">
             	<a href="#maininfo" data-toggle="tab"><i class="fa fa-star "></i> Thông tin sản phẩm</a>
              </li>
              <li>
             	<a href="#productimage" data-toggle="tab"><i class="fa fa-picture-o"></i> Hình ảnh</a>
              </li>
              <li>
             	<a href="#thuoctinhsanpham" data-toggle="tab"><i class="fa fa-bell"></i> Thuộc tính</a>
              </li>
              <li>
             	<a href="#productseo" data-toggle="tab"><i class="fa fa-rss"></i> Thông tin bán hàng</a>
              </li>
              
              
          </ul>
       <div class="tab-content" style="padding-top:20px;">
			<div class="tab-pane active" id="maininfo">
<div class="row">
	<div class="col-sm-12">
		
    	<div class="form-group">
			<?php echo $form->labelEx($model,'title',array('class'=>'col-sm-2 control-label')); ?>
            <div class="col-sm-9">
                    <?php echo $form->textField($model,'title',array('class'=>'form-control','placeholder'=>'Tên tiêu đề sản phẩm bán ...','maxlength'=>255)); ?>
                    <?php echo $form->error($model,'title'); ?>
            </div>
        </div>
<?php /* 
        <div class="form-group hidden-xs">
			<?php echo $form->labelEx($model,'title_short',array('class'=>'col-sm-3 control-label')); ?>
            <div class="col-sm-9">
                    <?php echo $form->textField($model,'title_short',array('class'=>'form-control','placeholder'=>'Enter title','size'=>60,'maxlength'=>255)); ?>
                    <?php echo $form->error($model,'title_short'); ?>
            </div>
        </div>
 */ ?>    
        
    
    	 <div class="form-group">
            <?php echo $form->labelEx($model,'catid',array('class'=>'col-sm-2 control-label')); ?>
            <div class="col-sm-9">
            	<div class="row">
            	<div class="col-sm-6">
                    <?php echo $form->dropdownList($model,'catid',ShopCategories::getOptions(),array('class'=>'form-control')); ?>
                </div>
                
                </div>
                    <?php echo $form->error($model,'catid'); ?>
            </div>
        </div>
    
        
    
     <?php   /*  <div class="form-group">
            <?php echo $form->labelEx($model,'vote',array('class'=>'col-sm-3 control-label')); ?>
            <div class="col-sm-9">
                    <?php echo $form->textField($model,'vote',array('class'=>'form-control','placeholder'=>'Enter vote')); ?>
                    <?php echo $form->error($model,'vote'); ?>
            </div>
        </div> */ ?>
    <div class="row">
		<div class="col-sm-6">
			<div class="form-group">
				<?php echo $form->labelEx($model,'state',array('class'=>'col-sm-4 control-label')); ?>
				<div class="col-sm-8">
						<div class="make-switch " data-on="success" data-off="danger" data-on-label="<?php echo At::lang('ON'); ?>" data-off-label="<?php echo  At::lang('OFF'); ?>">
						<?php echo $form->checkBox($model,'state'); ?>		</div>
						<?php echo $form->error($model,'state'); ?>
				</div>
			</div>
		</div>
		<div class="col-sm-6">
				<div class="form-group">
					<?php echo $form->labelEx($model,'status',array('class'=>'col-sm-3 control-label')); ?>
					<div class="col-sm-6">
							<?php echo $form->dropdownList($model,'status',Helper::productStatus(),array('class'=>'form-control')); ?>
							<?php echo $form->error($model,'status'); ?>
					</div>
				</div>
		</div>
	</div>
        
    <div class="row">
		<div class="col-sm-6">
			<div class="form-group">
				<?php echo $form->labelEx($model,'featured',array('class'=>'col-sm-4 control-label')); ?>
				<div class="col-sm-5">
						<?php echo $form->dropdownList($model,'featured',Helper::State(),array('class'=>'form-control',)); ?>
						<?php echo $form->error($model,'featured'); ?>
				</div>
			</div>
		</div>	
		<div class="col-sm-6">
			<div class="form-group">
					<?php echo $form->labelEx($model,'price_flashsale',array('class'=>'col-sm-3 control-label')); ?>
					<div class="col-sm-8">
							<?php echo $form->textField($model,'price_flashsale',array('class'=>'form-control formatprice','placeholder'=>'Giá Flash Sale')); ?>
							<?php echo $form->error($model,'price_flashsale'); ?>
					</div>
				</div>
		</div>	
	</div>
        
     
    <?php   /*   <div class="form-group">
            <?php echo $form->labelEx($model,'color',array('class'=>'col-sm-3 control-label')); ?>
            <div class="col-sm-9">
                    <?php echo $form->textField($model,'color',array('class'=>'form-control','placeholder'=>'Enter color','size'=>60,'maxlength'=>255)); ?>
                    <?php echo $form->error($model,'color'); ?>
            </div>
        </div>
     */ ?>
<?php /* 
        <div class="form-group hidden-xs">
            <?php echo $form->labelEx($model,'amount',array('class'=>'col-sm-3 control-label')); ?>
            <div class="col-sm-4">
                    <?php echo $form->textField($model,'amount',array('class'=>'form-control','placeholder'=>'Enter amount')); ?>
                    <?php echo $form->error($model,'amount'); ?>
            </div>
        </div>
 */ ?>
    
    <?php   /*   <div class="form-group">
            <?php echo $form->labelEx($model,'warranty',array('class'=>'col-sm-3 control-label')); ?>
            <div class="col-sm-9">
                    <?php echo $form->textField($model,'warranty',array('class'=>'form-control','placeholder'=>'Enter warranty','size'=>60,'maxlength'=>100)); ?>
                    <?php echo $form->error($model,'warranty'); ?>
            </div>
        </div> */ ?>
    
       
    
    
    
    <?php   /*   <div class="form-group">
            <?php echo $form->labelEx($model,'ordering',array('class'=>'col-sm-3 control-label')); ?>
            <div class="col-sm-9">
                    <?php echo $form->textField($model,'ordering',array('class'=>'form-control','placeholder'=>'Enter ordering')); ?>
                    <?php echo $form->error($model,'ordering'); ?>
            </div>
        </div> */ ?>
    
    
<?php /* 
        <div class="form-group">
            <?php echo $form->labelEx($model,'isorder',array('class'=>'col-sm-3 control-label')); ?>
            <div class="col-sm-4">
                   <?php echo $form->dropdownList($model,'isorder',Helper::Published(),array('class'=>'form-control')); ?>
                    <?php echo $form->error($model,'isorder'); ?>
            </div>
        </div>
    
        <div class="form-group">
            <?php echo $form->labelEx($model,'isdetail',array('class'=>'col-sm-3 control-label')); ?>
            <div class="col-sm-4">
                    <?php echo $form->dropdownList($model,'isdetail',Helper::Published(),array('class'=>'form-control')); ?>
                    <?php echo $form->error($model,'isdetail'); ?>
            </div>
        </div>
        */ ?>
      <?php  /*  <div class="form-group">
            <?php echo $form->labelEx($model,'css_style',array('class'=>'col-sm-3 control-label')); ?>
            <div class="col-sm-9">
                    <?php echo $form->textField($model,'css_style',array('class'=>'form-control','placeholder'=>'Enter #FFFFF','size'=>60,'maxlength'=>255)); ?>
                   
                    <?php echo $form->error($model,'css_style'); ?>
            </div>
        </div>  
        <div class="form-group">
		<?php echo $form->labelEx($model,'image_home',array('class'=>'control-label col-sm-3')); ?>
		<div class="col-sm-9">
        	<div class="row">
            	<div class="col-xs-6">
		<?php echo $form->textField($model,'image_home',array('class'=>'form-control')); ?>
        		</div>
                <div class="col-xs-2">
                <a onClick="BrowseServer('<?php echo CHtml::activeId($model,'image_home'); ?>');" class="btn btn-info"><?php echo At::lang('Select image','Content'); ?></a>
        		</div>
	        </div>
		<?php echo $form->error($model,'image_home'); ?>
        </div>
	</div>
*/
 ?>
<?php    /*      <div class="form-group">
		<?php echo $form->labelEx($model,'product_together_intro',array('class'=>'col-sm-3 control-label')); ?>
        <div class="col-sm-9">
              <?php echo $form->textArea($model,'product_together_intro',array('class'=>'form-control','placeholder'=>'Nhập đoạn giới thiệu ...','rows'=>4,)); ?>
              <?php echo $form->error($model,'product_together_intro'); ?>
        </div>
    </div>
	<div class="form-group">
            <?php echo $form->labelEx($model,'product_together',array('class'=>'col-sm-3 control-label')); ?>
            <div class="col-sm-9">
                    <?php echo $form->textField($model,'product_together',array('class'=>'form-control','placeholder'=>'Nhập mã sản phẩm kết hợp: id 1, id 2, id 3, ..','size'=>60,'maxlength'=>255)); ?>
                    <?php echo $form->error($model,'product_together'); ?>
            </div>
        </div>
    <div class="form-group">
            <?php echo $form->labelEx($model,'prices',array('class'=>'col-sm-3 control-label')); ?>
            <div class="col-sm-9">
            	<ul id="listprice" class="list-unstyled">
                	<?php if(empty($model->prices)): ?>
                	<li>
                    	<div class="col-sm-4">
                        	<input type="text" name="prices[]" value="" class="form-control" placeholder="Nhập giá.." />
                        </div>
                        <div class="col-sm-1">
                        <span class="pull-left">/ </span>
                        </div>
                        <div class="col-sm-4">
                        	 <input type="text" name="pricesunit[]" value="" class="form-control" placeholder="20 ml" />
                        </div>
                    	<div class="clear clearfix"></div>
                    </li>
                    <?php else: ?>
                    <?php 
					$prices = CJSON::decode($model->prices);
					$prices_units = CJSON::decode($model->prices_unit);
					 ?>
                     <?php foreach($prices as $key=>$price): ?>
                     <li>
                    	<div class="col-sm-4">
                        	<input type="text" name="prices[]" value="<?php echo $price; ?>" class="form-control" placeholder="Nhập giá.." />
                        </div>
                        <div class="col-sm-1">
                        <span class="pull-left">/ </span>
                        </div>
                        <div class="col-sm-4">
                        	 <input type="text" name="pricesunit[]" value="<?php echo (isset($prices_units[$key])?$prices_units[$key]:''); ?>" class="form-control" placeholder="20 ml" />
                        </div>
                    	<div class="clear clearfix"></div>
                    </li>
                     <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
                <div>
                <a class="btn btn-xs btn-warning" onClick="addMorePrices();">Thêm giá</a>
                </div>
            </div>
        </div>
        <script type="text/javascript">
		function addMorePrices()
		{
			var html = '<li><div class="col-sm-4"><input type="text" name="prices[]" value="" class="form-control" placeholder="Nhập giá.." /></div><div class="col-sm-1"><span class="pull-left">/ </span></div><div class="col-sm-4"><input type="text" name="pricesunit[]" value="" class="form-control" placeholder="20 ml" /></div><div class="clear clearfix"></div></li>';
			$('#listprice').append(html);
		}
		</script> */ ?>
        <div class="row">
			<div class="col-xs-12 col-sm-6">
				<div class="form-group">
				<?php echo $form->labelEx($model,'price',array('class'=>'col-sm-4 control-label')); ?>
				<div class="col-sm-8">
						<?php echo $form->textField($model,'price',array('class'=>'form-control formatprice','placeholder'=>'Giá bán')); ?>
						<?php echo $form->error($model,'price'); ?>
				</div>
			</div>
			</div>
			<div class="col-xs-12 col-sm-6">
				<div class="form-group">
					<?php echo $form->labelEx($model,'price_market',array('class'=>'col-sm-3 control-label')); ?>
					<div class="col-sm-8">
							<?php echo $form->textField($model,'price_market',array('class'=>'form-control formatprice','placeholder'=>'Giá bán thị trường')); ?>
							<?php echo $form->error($model,'price_market'); ?>
					</div>
				</div>
			</div>
		</div>
        
    
        
<script>
function strReplaceAll(string, Find, Replace) {
    try {
        return string.replace( new RegExp(Find, "gi"), Replace );       
    } catch(ex) {
        return string;
    }
}
function insertOptionsProduct()
{
	var len = $('#boxoptionproducts>.row').size();
	var html = $('.itemduplicate').html();
	// html = strReplaceAll(html, 'tuychonsp[colors][0][]','tuychonsp[colors]['+len+'][]');
	var newStr   = html.replace(/[0]/gi, len);
	$('#boxoptionproducts').append('<div class="row">'+newStr+'</div>');
}
$(document).ready(function(e) {
   
	$( document ).on( "click", "a.dleterowitemp", function() {
		$(this).parent().parent().remove();
	});
		
});
</script>
<?php /* 
		<div class="form-group">
            <?php echo $form->labelEx($model,'currency',array('class'=>'col-sm-3 control-label')); ?>
            <div class="col-sm-4">
                    <?php echo $form->dropdownList($model,'currency',Helper::Currency(),array('class'=>'form-control',)); ?>
                    <?php echo $form->error($model,'currency'); ?>
            </div>
        </div>
         */ ?>
        
        
    </div>
</div>
<div class="form-horizontal">
	<div class="form-group">
		<?php echo $form->labelEx($model,'introtext',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
<?php echo $form->textArea($model,'introtext',array('class'=>'form-control','rows'=>5, 'cols'=>50,'placeholder'=>At::lang('Enter introtext'))); ?>
                <?php      /*   $this->widget('ext.ACKEditor.ACKEditor', array(
						'model'=>$model,
						'attribute'=>'introtext',
			)); */
         ?>        		<?php echo $form->error($model,'introtext'); ?>
        </div>
	</div>
	<div class="form-group">
		<?php echo $form->labelEx($model,'content',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
                <?php        $this->widget('ext.ACKEditor.ACKEditor', array(
						'model'=>$model,
						'attribute'=>'content',
			));
         ?>        		<?php echo $form->error($model,'content'); ?>
			<div id="imageinsert">
				<?php foreach($details as $h): ?>
				<a onClick="ckeditorAddHtml('<?php echo $h->image; ?>');"><img src="<?php echo ROOT_URL.'data/thumb/'.$h->image; ?>" width="60" height="60" /></a>
				<?php endforeach; ?>
				
             </div>
			<div class="admediaeditor" style="padding-top: 5px;">
				<a id="uploadimage"  class="btn btn-success">Tải nhiều ảnh <i class="fa fa-picture-o"></i></a>
			
			</div>
			<div id="status_upload"></div>
        </div>
	</div>
<?php /*     <div class="form-group">
		<?php echo $form->labelEx($model,'promotion',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
                <?php        $this->widget('ext.ACKEditor.ACKEditor', array(
						'model'=>$model,
						'attribute'=>'promotion',
			));
         ?>        		<?php echo $form->error($model,'promotion'); ?>
        </div>
	</div> */
 ?>
 <div class="form-group">
		<?php echo $form->labelEx($model,'tags',array('class'=>'control-label col-sm-2')); ?>
		<div class="col-sm-9">
		<?php //echo $form->textField($model,'tags',array('class'=>'span8','size'=>60,'maxlength'=>128)); ?>
         <?php $this->widget('CAutoComplete', array(
			'model'=>$model,
			'attribute'=>'tags',
			'url'=>array('suggestTags'),
			'multiple'=>true,
			'htmlOptions'=>array('class'=>'form-control','placeholder'=>At::lang('Enter tag SEO: tag1, tag2, tag3, ..')),
		)); ?>
        <p class="hint"><?php echo Yii::t('admin','Please separate different tags with commas.');?></p>
		<?php echo $form->error($model,'tags'); ?>
        </div>
	</div> 
    
    <div class="form-group">
		<?php echo $form->labelEx($model,'metakey',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textArea($model,'metakey',array('class'=>'form-control','placeholder'=>'Enter metakey','rows'=>2, 'cols'=>50)); ?>
        		<?php echo $form->error($model,'metakey'); ?>
        </div>
	</div>
	<div class="form-group">
		<?php echo $form->labelEx($model,'metadesc',array('class'=>'col-sm-2 control-label')); ?>
        <div class="col-sm-9">
        		<?php echo $form->textArea($model,'metadesc',array('class'=>'form-control','placeholder'=>'Enter metadesc','rows'=>2, 'cols'=>50)); ?>
        		<?php echo $form->error($model,'metadesc'); ?>
        </div>
	</div>
    
</div>
			</div>
			<div class="tab-pane" id="productimage">
				 <div class="form-group" style="padding-left: 20px;">
					<div id="fileupload" >
								  <div class="fileupload-buttonbar">
									<div class="fileupload-buttons">
										<span class="fileinput-button  btn btn-success">
											<span>Chọn ảnh sản phẩm...</span>
											<input type="file" name="files[]" multiple>
										</span>
										<button type="submit" class="btn btn-primary green start">
											<i class="fa fa-upload"></i> 
											<span>Start upload</span>
										</button>
										<button type="reset" class="btn btn-warning red cancel">
											<i class="fa fa-ban-circle"></i>
											<span>Cancel upload</span>
										</button>
										<span class="fileupload-process"></span>
									</div>
									<div class="fileupload-progress fade" style="display:none">
										<div class="progress" role="progressbar" aria-valuemin="0" aria-valuemax="100"></div>
										<div class="progress-extended">&nbsp;</div>
									</div>
								</div>
								<ul id="imagegrid" class="files">
						<?php $details = ShopImage::model()->findAll(array('condition'=>' product_id = '.(isset($model->id)?$model->id:0),'order'=>'ordering ASC')); ?>
									<?php // $details = ProjectImage::model()->findAll(array('condition'=>'post_id = '.(int)$model->id,'order'=>'ordering ASC, id ASC')); 
									foreach($details as $img): ?>
									<li id="imageattachid_<?php echo $img->id; ?>">
										<div>
											<span class="preview">
											 <img src="<?php echo ROOT_URL.'data/thumb/'.$img->image; ?>" width="64" height="64" />
											</span>
										</div>
										<div>
											<div>
								<label>
								<input type="radio" name="ShopProduct[image]" value="<?php echo $img->image; ?>" <?php if($model->image == $img->image): ?>checked<?php endif; ?>/> Ảnh chính
								</label>
											</div>
											<input type="hidden" name="details[]" value="<?php echo $img->id; ?>" />
										</div>
										<div>
										 
											<a class="btn btn-danger btn-sm" onClick="removefile(<?php echo $img->id; ?>);">Xóa Ảnh</a>
										</div>
									</li>
									<?php endforeach;  ?>
						</ul>
								
						</div>
				
					</div>
			</div>
			<div class="tab-pane" id="thuoctinhsanpham">
				<div class="form-group">
					<?php echo $form->labelEx($model,'code',array('class'=>'col-sm-3 control-label')); ?>
					<div class="col-sm-4">
							<?php echo $form->textField($model,'code',array('class'=>'form-control','placeholder'=>'Mã nhóm sản phẩm','size'=>50,'maxlength'=>50)); ?>
							<?php echo $form->error($model,'code'); ?>
					</div>
				</div>
			
				<div class="form-group">
            <?php echo $form->labelEx($model,'youtube',array('class'=>'col-sm-3 control-label')); ?>
            <div class="col-sm-9">
                    <?php echo $form->textField($model,'youtube',array('class'=>'form-control','placeholder'=>'Enter url','size'=>60,'maxlength'=>255)); ?>
                    <?php echo $form->error($model,'youtube'); ?>
            </div>
        </div>
				<div class="form-group ">
					<?php echo $form->labelEx($model,'isnew',array('class'=>'col-sm-3 control-label')); ?>
					<div class="col-sm-9">
							<?php echo $form->dropdownList($model,'isnew',array(0=>'Không',1=>'Có'),array('class'=>'form-control')); ?>
							<?php echo $form->error($model,'isnew'); ?>
					</div>
				</div>
			
				<div class="form-group ">
					<?php echo $form->labelEx($model,'isseller',array('class'=>'col-sm-3 control-label')); ?>
					<div class="col-sm-9">
						   <?php echo $form->dropdownList($model,'isseller',array(0=>'Không',1=>'Có'),array('class'=>'form-control')); ?>
							<?php echo $form->error($model,'isseller'); ?>
					</div>
				</div>
			
				<div class="form-group ">
					<?php echo $form->labelEx($model,'issaleof',array('class'=>'col-sm-3 control-label')); ?>
					<div class="col-sm-9">
							<?php echo $form->dropdownList($model,'issaleof',array(0=>'Không',1=>'Có'),array('class'=>'form-control')); ?>
							<?php echo $form->error($model,'issaleof'); ?>
					</div>
				</div>
				<div class="form-group ">
					<?php echo $form->labelEx($model,'alias',array('class'=>'col-sm-3 control-label')); ?>
					<div class="col-sm-9">
							<?php echo $form->textField($model,'alias',array('class'=>'form-control','placeholder'=>'Enter alias','size'=>60,'maxlength'=>255)); ?>
							<?php echo $form->error($model,'alias'); ?>
					</div>
				</div>
			</div>
	
			<div class="tab-pane" id="productseo">
				<div id="themphanloaihang" class="form-group ">
					<label class="col-sm-2 control-label">Phân loại hàng</label>
					<div class="col-sm-10">
						<div class="row hidden">
							<div class="col-xs-6">
								<a class="btn btn-warning"><i class="fa fa-plus"></i> Thêm nhóm phân loại</a>
							</div>
							<div class="col-xs-6">
							
							</div>
						</div>
						<div class="row">
							<div class="col-xs-6">
								<p><strong>Nhóm phân loại 1</strong></p>
								<div style="padding: 0px 15px;">
								<div class="form-group">
									<div class="input-group">
										<div class="input-group-addon">Tên</div>
										<input type="text" name="group1[name]" value="" data-maxlength="14" class="form-control ta_input" placeholder="ví dụ: màu sắc v.v." />
										<div class="input-group-addon"><span class="countword">0</span>/14</div>
									</div>
								</div>
								</div>
								<p>
								<textarea id="phanloai1" name="group1[options]" placeholder="Nhập mỗi phân loại trên dòng <?php echo "\n Màu sắc 1\n Màu sắc 2"; ?>" class="form-control" rows="5" onKeyUp="buildForm(this);"></textarea>
								</p>
							</div>
							<div class="col-xs-6">
								<p><strong>Nhóm phân loại 2</strong></p>
								<div style="padding: 0px 15px;">
								<div class="form-group">
									<div class="input-group">
										<div class="input-group-addon">Tên</div>
										<input type="text" name="group2[name]" value="" data-maxlength="14"  class="form-control ta_input" placeholder="ví dụ: size v.v."/>
										<div class="input-group-addon"><span class="countword">0</span>/14</div>
									</div>
								</div>
								</div>
								<p>
								<textarea id="phanloai2" name="group2[options]" placeholder="Nhập mỗi phân loại trên dòng <?php echo "\n Size nhỏ\n Size lớn"; ?>" class="form-control" rows="5" onKeyUp="buildForm(this);"></textarea>
								</p>
							</div>
						</div>
						<div class="row_">
							<div class="form-group-" style="padding-bottom: 10px;">
								<div class="row">
										<div class="col-sm-4">
											<div class="input-group">
												<div class="input-group-addon">Giá</div>
												<input type="text" value="" id="allprice"  class="form-control " placeholder="Nhập giá"/>
												<div class="input-group-addon" style="padding: 0px;"><button type="button" class="btn btn-warning" id="tanggiamgia" style="height: 32px;">Tăng/Giảm</button></div>
											</div>
										</div>
										<div class="col-sm-3">
											<div class="input-group">
												<div class="input-group-addon">Kho hàng</div>
												<input type="text" value="" id="allstock"   class="form-control " placeholder="SL kho"/>
											</div>
										</div>
										<div class="col-sm-3">
											<div class="input-group">
												<div class="input-group-addon">SKU</div>
												<input type="text" value="" id="allsku" maxlength="128" class="form-control " placeholder="Mã SKU"/>
											</div>
										</div>
										<div class="col-sm-2">
											<button type="button" id="appallgchild" class="btn btn-warning">Áp dụng tất cả</button>
										</div>
									</div>
							</div>
						</div>

						<div class="shownhom">
							<div class="head1">
								<div class="col n1" id="group1title">Nhón phân loại 1</div>
								<div class="col n2" id="group2title">Nhón phân loại 2</div>
								<div class="col n3">Giá</div>
								<div class="col n4">Kho hàng</div>
								<div class="col n5">SKU</div>
							</div>
							<div class="bxitems" id="bodyrendervars">
								<?php /*foreach($variants as $color=>$sizes): ?>
								<div class="itemline">
									<div class="col nameimage">
										<p><?php echo $color; ?></p>
										<input type="hidden" name="vars[<?php echo $color; ?>]" value="<?php echo $color; ?>">
										<a class="image_warp_upload">
											<i class="fa fa-picture-o"></i>
										</a>
									</div>
									<div class="col ctval">
										<?php foreach($sizes as $size=>$info): ?>
										<div class="itemdetail">
											<div class="col dtname2">
												<p><?php echo $size; ?></p>
												<input type="hidden" name="vars[<?php echo $color; ?>][<?php echo $size; ?>][image]" value="<?php echo $info['image']; ?>">
												<input type="hidden" name="vars[<?php echo $color; ?>][<?php echo $size; ?>][ordering]" value="<?php echo $info['ordering']; ?>">
												<input type="hidden" name="vars[<?php echo $color; ?>][<?php echo $size; ?>][name]" value="<?php echo $color; ?>">
												<input type="hidden" name="vars[<?php echo $color; ?>][<?php echo $size; ?>][name_sub]" value="<?php echo $size; ?>">
											</div>
											<div class="col dtprice">
												<input type="number" name="vars[<?php echo $color; ?>][<?php echo $size; ?>][price]" value="<?php echo $info['price']; ?>" placeholder="Giá" class="form-control">
											</div>
											<div class="col dtstock">
												<input type="number" name="vars[<?php echo $color; ?>][<?php echo $size; ?>][stock]" value="<?php echo $info['stock']; ?>" placeholder="Số lượng" class="form-control">
											</div>
											<div class="col dtsku">
												<input type="text" name="vars[<?php echo $color; ?>][<?php echo $size; ?>][sku]" value="<?php echo $info['sku']; ?>" placeholder="Mã Sku" class="form-control">
											</div>
										</div>
										<?php endforeach; ?>
									</div>
								</div>
								<?php endforeach;*/ ?>
								<?php 
							//	var_dump($variants);
								
								/*
								<div class="itemline">
									<div class="col nameimage">
										<p>Tên 1</p>
											<input type="hidden" name="vars[Tên 1]" value="Tên 1" />
											Image
									</div>
									<div class="col ctval">
										
										<div class="itemdetail">
											<div class="col dtname2">
											XL
												<input type="hidden" name="vars[Tên 1][XL][title]" value="XL" />
											</div>
											<div class="col dtprice">
												<input type="number" name="vars[Tên 1][XL][price]" value="" placeholder="Giá" class="form-control" />
											</div>
											<div class="col dtstock">
												<input type="number" name="vars[Tên 1][XL][stock]" value="" placeholder="Số lượng" class="form-control" />
											</div>
											<div class="col dtsku">
												<input type="number" name="vars[Tên 1][XL][sku]" value="" placeholder="Mã Sku" class="form-control" />
											</div>
										</div>
									</div>
								</div>
								*/ ?>
							</div>
							
						</div>
					</div>
				</div>
				
			</div>
<?php 
$tiers = ShopTierVariation::getOptions((int)$model->id);
		   
$model_list = ShopVariantList::getOptions((int)$model->id);

?>
<script type="text/javascript">

var tiers_variation = <?php echo CJavaScript::encode($tiers); ?>;
var model_list = <?php echo CJavaScript::encode($model_list); ?>;
	
function hasEmoji(str) {
  var emojiRegex = /([\u2700-\u27BF]|[\uE000-\uF8FF]|\uD83C[\uDC00-\uDFFF]|\uD83D[\uDC00-\uDFFF]|[\u2011-\u26FF]|\uD83E[\uDD10-\uDDFF])/g;
  return emojiRegex.test(str);
}
function removeEmoji(str) {
  var emojiRegex = /([\u2700-\u27BF]|[\uE000-\uF8FF]|\uD83C[\uDC00-\uDFFF]|\uD83D[\uDC00-\uDFFF]|[\u2011-\u26FF]|\uD83E[\uDD10-\uDDFF])/g;
  return str.replace(emojiRegex, '');
}
	
function reBuildForm()
	{
		if(tiers_variation.hasOwnProperty(0))
			{
				var g1 = tiers_variation[0];
				$("input[name='group1[name]']").val(g1['name']);
				$('#group1title').text(g1['name']);
				//var opt = ;
				var opt = Object.values(g1['option']);
				$("textarea[name='group1[options]']").val(opt.join("\n"));
				
				//console.log();
			}
		if(tiers_variation.hasOwnProperty(1))
			{
				var g2 = tiers_variation[1];
				$("input[name='group2[name]']").val(g2['name']);
				$('#group2title').text(g2['name']);
				var opt = Object.values(g2['option']);
				$("textarea[name='group2[options]']").val(opt.join("\n"));
				//console.log(g2);
			}
	}
	$('#tanggiamgia').click(function(e){
		var p_plus = $('#allprice').val();
		if(p_plus == "")
			{
				alert("Bạn chưa nhập giá để tăng hoặc giảm hàng loạt.\n Hãy thêm dấu - (trừ) vào giá nếu giảm giá.");
			}else{
				var n = Number(p_plus);
				if (n < 0) {
					if (confirm("Bạn có chắc chắn muốn GIẢM giá đồng loạt sản phẩm con "+n+" không?")) {
						$('.inallprice').each(function() {
							var value = $(this).val();
							var number = Number(value);
							number = number + n;
							$(this).val(number);
						});
					}
					
				}else{
					if (confirm("Bạn có chắc chắn muốn TĂNG giá đồng loạt sản phẩm con "+n+" không?")) {
						$('.inallprice').each(function() {
							var value = $(this).val();
							var number = Number(value);
							number = number + n;
							$(this).val(number);
						});
						}
				}
			}
	});
	$(document).ready(function() {	
		$('#appallgchild').click(function(e){
			var p = $('#allprice').val();
			if(p != '')
				{
					$('.inallprice').val(p);
				}
			var s = $('#allstock').val();
			if(s != '')
				{
					$('.inallstock').val(s);
				}
			var k = $('#allsku').val();
			if(k != '')
				{
					$('.inallsku').val(k);
				}
		});
		$('.ta_input').on('keyup',function(e){
		 	var maxlength = parseInt($(this).data('maxlength'));
			var v = $(this).val();
			if(hasEmoji(v))
				{
					alert('Dữ liệu vui lòng không nhập ký tự đặc biệt.');
				}
			if(v.length>maxlength)
			{
				$(this).val(v.substr(0,13));
				alert("Số lượng ký tự nhiều hơn quy định.\nVui lòng nhập lại.");
			}
			
			$(this).parent().find('.countword').text(v.length);
		});
		
	
		$(document).on("change", ".btnupimage input[type='file']", function(event) {
		 
			var input = $(this);
			if (input.val() != "") {
				var formData = new FormData();
				formData.append("image", input[0].files[0]);
				$.ajax({
				  url: "<?php echo Yii::app()->createUrl('shopproduct/uploadimagechild'); ?>",
				  type: "POST", // Phương thức gửi dữ liệu
				  data: formData, // Dữ liệu gửi đi
				  contentType: false, // Không thiết lập kiểu nội dung
				  processData: false, // Không xử lý dữ liệu trước khi gửi
				  success: function(response) {
					var thumb_url = '<?php echo ROOT_URL.'data/thumb/'; ?>'+response;
					  input.parent().parent().parent().find('.imgthumb').val(response);
					  var img = '<img src="'+thumb_url+'" class="imgshow">';
					  input.parent().find('.imgshow').remove();
					  input.parent().prepend(img);
				  },
				  error: function(error) {
					//error.statusText
				  }
				});
			}
		});

		
		reBuildForm();
		buildForm(null);
	});
	
	
	function buildForm(f)
	{
		var input1 = $('#phanloai1').val().trim();
		var input2 = $('#phanloai2').val().trim();
		var nhom1 = [];
		var nhom2 = [];
		
		if(input1 != '')
		{
				var lines = input1.split(/\n/);
			for (var i = 0; i < lines.length; i++) {
				if (/\S/.test(lines[i])) {
				  nhom1.push($.trim(lines[i]));
				}
			  }
			
			var hasDuplicate = nhom1.some(function(value, index) {
			  return index !== nhom1.indexOf(value);
			});
			
			if (hasDuplicate) {
				alert('Giá trị phân loại nhóm 1 không được trùng lặp');
			}
		}
		if(input2 != '')
		{
				var lines = input2.split(/\n/);
			for (var i = 0; i < lines.length; i++) {
				if (/\S/.test(lines[i])) {
				  nhom2.push($.trim(lines[i]));
				}
			  }
			var hasDuplicate = nhom2.some(function(value, index) {
			  return index !== nhom2.indexOf(value);
			});
			
			if (hasDuplicate) {
				alert('Giá trị phân loại nhóm 2 không được trùng lặp');
			}
		}
		
		var renderNhom1 = '';
		
		for (var i = 0; i < nhom1.length; i++) {
			var name = nhom1[i];
			var imgG1 = '', imgG1Src = '';
			if(tiers_variation.hasOwnProperty(0))
			{
				var g1 = tiers_variation[0];
				if(g1['images'][name] != '')
					imgG1 = '<?php echo ROOT_URL.'data/thumb/'; ?>'+g1['images'][name];
					imgG1Src = g1['images'][name];
			}
			
			
			renderNhom1 +='<div class="itemline">';
				renderNhom1 +='<div class="col nameimage">';
								renderNhom1 +='<p>'+name+'</p>';
								renderNhom1 +='<input type="hidden" name="vars['+name+']" value="'+name+'" />';
								renderNhom1 +='<input type="hidden" name="group1[image][]" value="'+imgG1Src+'" class="imgthumb" />';
								renderNhom1 +='<div class="taimagebox"><div class="btnupimage">';
								renderNhom1 +='<img src="'+imgG1+'" class="imgshow">';
								renderNhom1 +='<input type="file" name="image" accept="image/*"></div></div>';
				renderNhom1 +='</div>';
				renderNhom1 +='<div class="col ctval">';
				if(nhom2.length)
					{
						var renderNhom2 = '';
						//khi có đủ 2 nhóm phân loại
						for (var j = 0; j < nhom2.length; j++)
						{
							var name2 = nhom2[j];
							var img='', ordering=0, sku='', price = 0, stock= 0;
							
							$.each(model_list, function(index, value) {
								if(value.name == name && value.name_sub == name2){
									img = value.image;
									ordering = value.ordering;
									price = value.price;
									stock = value.stock;
									sku = value.sku;
								}
							});

							
							renderNhom2 +='<div class="itemdetail">';
											renderNhom2 +='<div class="col dtname2"><p>'+name2+'</p>';
												renderNhom2 +='<input type="hidden" name="vars['+name+']['+name2+'][image]" value="'+img+'" />';
												renderNhom2 +='<input type="hidden" name="vars['+name+']['+name2+'][ordering]" value="'+ordering+'" />';
												renderNhom2 +='<input type="hidden" name="vars['+name+']['+name2+'][name]" value="'+name2+'" />';
												renderNhom2 +='<input type="hidden" name="vars['+name+']['+name2+'][name_sub]" value="'+name2+'" />';
											renderNhom2 +='</div>';
											renderNhom2 +='<div class="col dtprice">';
												renderNhom2 +='<input type="number" name="vars['+name+']['+name2+'][price]" value="'+price+'" placeholder="Giá" class="form-control inallprice" />';
											renderNhom2 +='</div>';
											renderNhom2 +='<div class="col dtstock">';
												renderNhom2 +='<input type="number" name="vars['+name+']['+name2+'][stock]" value="'+stock+'" placeholder="Số lượng" class="form-control inallstock" />';
											renderNhom2 +='</div>';
											renderNhom2 +='<div class="col dtsku">';
												renderNhom2 +='<input type="text" name="vars['+name+']['+name2+'][sku]" value="'+sku+'" placeholder="Mã Sku" class="form-control inallsku" />';
											renderNhom2 +='</div>';
							renderNhom2 +='</div>';
						
						}
						renderNhom1 +=renderNhom2;
					}else{
						var img='', ordering=0, sku='', price = 0, stock= 0;
							
							$.each(model_list, function(index, value) {
								if(value.name == name){
									img = value.image;
									ordering = value.ordering;
									price = value.price;
									stock = value.stock;
									sku = value.sku;
								}
							});
						
						var renderNhom2 = '';
						renderNhom2 +='<div class="itemdetail">';
											renderNhom2 +='<div class="col dtname2">';
												renderNhom2 +='<input type="hidden" name="vars['+name+'][image]" value="'+img+'" />';
												renderNhom2 +='<input type="hidden" name="vars['+name+'][ordering]" value="'+ordering+'" />';
												renderNhom2 +='<input type="hidden" name="vars['+name+'][name]" value="'+name+'" />';
												renderNhom2 +='<input type="hidden" name="vars['+name+'][name_sub]" value="" />';
											renderNhom2 +='</div>';
											renderNhom2 +='<div class="col dtprice">';
												renderNhom2 +='<input type="number" name="vars['+name+'][price]" value="'+price+'" placeholder="Giá" class="form-control inallprice" />';
											renderNhom2 +='</div>';
											renderNhom2 +='<div class="col dtstock">';
												renderNhom2 +='<input type="number" name="vars['+name+'][stock]" value="'+stock+'" placeholder="Số lượng" class="form-control inallstock" />';
											renderNhom2 +='</div>';
											renderNhom2 +='<div class="col dtsku">';
												renderNhom2 +='<input type="text" name="vars['+name+'][sku]" value="'+sku+'" placeholder="Mã Sku" class="form-control inallsku" />';
											renderNhom2 +='</div>';
							renderNhom2 +='</div>';
						
						renderNhom1 +=renderNhom2;
					}
				renderNhom1 +='</div>';
			
			
			renderNhom1 +='</div>';
			
		}
		
		$('#bodyrendervars').html(renderNhom1);
		
	}
function checkSubmitProduct(frm)
	{
		var rt = true;
		
		var t = $('#ShopProduct_title').val();
		if(t=="")
		{
			$('#ShopProduct_title').focus();
			alert('Bạn chưa nhập tên sản phẩm');
			rt = false;
		}
		
		if($(".inallprice").length) {
			var invr = true;
			$(".inallprice").each(function() {
					var value = $(this).val().trim();
					if (value == "" || parseInt(value) == 0) {
					  invr = false;
					}
			 });
			if(invr == false)
				{
					rt = invr;
					alert("Bạn chưa nhập giá trong phân loại sản phẩm\n Giá sản phẩm phải lớn hơn 0.");
				}
			
		}
		console.log(rt);
		return rt;
	}
</script>
		</div>
</div>
	<div class="form-actions row-fluid">
   		<div class="span3 visible-desktop"></div>
          <div class="span7 text-center">
			  <button type="submit" class="btn btn-primary btn-lg">Lưu Lại</button>
            
        </div>
    </div>
<?php $this->endWidget(); ?>
</div><!-- form -->
<script id="template-upload" type="text/x-tmpl">
{% for (var i=0, file; file=o.files[i]; i++) { %}
    <li class="template-upload fade">
        <div>
            <span class="preview"></span>
        </div>
        <div>
            <p class="name">{%=file.name%}</p>
            <strong class="error text-danger"></strong>
        </div>
        <div>
            <p class="size">Processing...</p>
            <div class="progress progress-striped progress-success active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><div class="bar progress-bar progress-bar-success" style="width:0%;"></div></div>
        </div>
        <div>
            {% if (!i && !o.options.autoUpload) { %}
                <button class="btn btn-primary start" disabled>
                    <i class="fa fa-upload"></i>
                    <span>Start</span>
                </button>
            {% } %}
            {% if (!i) { %}
                <button class="btn btn-danger cancel">
                    <i class="fa fa-ban-circle"></i>
                    <span>Cancel</span>
                </button>
            {% } %}
        </div>
    </li>
{% } %}
</script>
<script id="template-download" type="text/x-tmpl">
{% for (var i=0, file; file=o.files[i]; i++) { %}
    <li class="template-download fade" id="imageattachid_{%=file.imageid%}">
        <div>
            <span class="preview">
			 <img src="{%=file.image%}" width="64" height="64" />
			</span>
        </div>
        <div>
            <p class="name">
                <span>{%=file.name%}</span>
            </p>
            {% if (file.error) { %}
                <div><span class="label label-danger">Error</span> {%=file.error%}</div>
            {% } %}
			<label><input type="radio" name="ShopProduct[image]" value="{%=file.imagelarge%}" /> Ảnh chính</label>
			<input type="hidden" name="details[]" value="{%=file.imageid%}" />
        </div>
        <div>
            {% if (file.msg) { %}
                <div class="text-info">{%=file.msg%}</div>
            {% } %}
			<a class="btn btn-danger btn-sm" onClick="removefile({%=file.imageid%});">Xóa Ảnh</a>
        </div>
    </li>
{% } %}
</script>
<script type="text/javascript">
	function convertToAZSpaceNumber(str) {
  return str.replace(/[^a-z\s\d]/gi, "");
}
$(function () {
    'use strict';
     $('#fileupload').fileupload({
        url: '<?php echo At::url('shopproduct/upload',array('id'=>$model->id)); ?>',
        dataType: 'json',
        autoUpload: false,
        acceptFileTypes: /(\.|\/)(gif|jpe?g|png)$/i,
        maxFileSize: 8000000,
		paramName: 'file',
        previewMaxWidth: 64,
        previewMaxHeight: 64,
        previewCrop: true,
		sequentialUploads: 1
    }).on('fileuploadadd', function (e, data) {
		data.formData = {title: $('#ShopProduct_title').val()};
				
    }).on('fileuploadprocessalways', function (e, data) {
       
    }).on('fileuploadprogressall', function (e, data) {
        
    }).on('fileuploaddone', function (e, data) {
       $.each(data.result.files, function (index, file) {
			 if(file.imagelarge){
			  var htm = '<a onClick="ckeditorAddHtml(\''+file.imagelarge+'\');"><img src="'+file.image+'" width="60" height="60" /></a>';
			  $('#imageinsert').append(htm);
			 }
		 });
    }).on('fileuploadfail', function (e, data) {
        
    }).prop('disabled', !$.support.fileInput).parent().addClass($.support.fileInput ? undefined : 'disabled');
});
	 function removefile(id){
		 if(confirm("Ảnh này sẽ được xóa khỏi hệ thống và không thể khôi phục lại được")){
			 $.ajax({ url:"<?php echo Yii::app()->createUrl('shopproduct/removeimage'); ?>", 
				type:"POST", 
				dataType:"JSON", 
				data:{id:id}, 
				success: function(data){
				 $('#imageattachid_'+id).remove();
				}
			 });
			 
			 
		 	
		 }
	 }
$(document).ready(function(e) {
	$('.formatprice').simpleMoneyFormat();
});
$(function(){
  var btnUpload=jQuery('#uploadimage');
  var status=jQuery('#status_upload');
  new AjaxUpload(btnUpload, {
	  action: '<?php echo Yii::app()->createUrl('content/upload',array('id'=>($model->id)?$model->id:0));?>',
	  name: 'uploadfile',
	  onSubmit: function(file, ext){
		   if (! (ext && /^(jpg|png|jpeg|gif|)$/.test(ext))){ 
			  // extension is not allowed 
			  status.text('Chỉ được tải ảnh JPG, PNG or GIF (^ _ ^)');
			  alert('Chỉ được upload file ảnh dạng JPG, PNG or GIF');
			  return false;
		  }
		  status.text('Quá trình tải ảnh lên web...');
	  },
	  onComplete: function(file, response){
		 
		  status.text('');
		  ckeditorAddHtml(response);

	  }
  });
});
function ckeditorAddHtml(img){
	CKEDITOR.instances.<?php echo CHtml::activeId($model,'content'); ?>.insertHtml('<p style=\"text-align: center;\"><img src="<?php echo ROOT_URL; ?>data/images/'+img+'" alt="'+convertToAZSpaceNumber($('#ShopProduct_title').val())+'" /></p>');
}

$(function() {

    $("#imagegrid").sortable({
        placeholder: "ui-state-highlight",
        forcePlaceholderSize: true,
        forceHelperSize: true,
        update : function() {
			serial = $("#imagegrid").sortable("serialize", {key:"item[]", attribute: "id"});
            $.ajax({
                url : "<?php echo At::url('shopproduct/sortimage'); ?>",
                type : "POST",
                data : serial,
                success : function(data) {
                    console.log("sorted: "+ serial);
                },
                "error": function(request, status, error) {
                    alert("Lỗi sắp xếp vui lòng thực hiện lại");
                }

            });
			
		},
    }).disableSelection();

});

</script>