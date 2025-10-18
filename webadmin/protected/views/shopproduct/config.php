<?php
/* @var $this ConfigController */
$this->breadcrumbs=array(
	At::lang('Cấu hình quản lý sản phẩm'),
);
Yii::app()->clientScript->registerScriptFile(BASE_URL.'/ckfinder/ckfinder.js');
?>
<script type="text/javascript">
function SetFileField( field, fileUrl )
{
 document.getElementById( field ).value = fileUrl ;
}
function BrowseServer(field)
{
  CKFinder.popup( '../../', null, null, function(url) {SetFileField(field, url)} ) ;
}
</script>
<div class="row">
    <div class="col-md-12">
        <!-- BOX -->
        <div class="box border blue">
            <div class="box-title">
                <h4><i class="fa fa-cog"></i> <?php echo $this->pageTitle; ?></h4>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="dataTables_header clearfix">
                    <div class="col-md-12">
                        <p class="btn-toolbar ">
                            <a class="btn btn-danger" onClick="Trananh.submitbutton();"><i class="fa fa-save"></i> <?php echo At::lang('Save'); ?></a>
                        </p>
                      </div>
                  </div>
              </div>
              <div class="divide-20"></div>
              <div class="widget-content nopadding">
              <?php echo CHtml::beginForm('','post',array('id'=>'adminForm','name'=>'adminForm','class'=>'form-horizontal row-fluid')); ?>
              
            <div class="form-group">
                <label class="col-sm-3 control-label">Tin nhắn đặt hàng thành công</label>
                <div class="col-sm-5">
                	<?php echo CHtml::textArea('Configs[msgordersuccess]',Yii::app()->config->get('msgordersuccess'),array('class'=>'form-control','rows'=>3)); ?>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Email nhận thông tin đặt hàng</label>
                <div class="col-sm-5">
                	<?php echo CHtml::textField('Configs[emailordersuccess]',Yii::app()->config->get('emailordersuccess'),array('class'=>'form-control')); ?>
                </div>
            </div>
            <hr />
            <div class="form-group">
                <label class="col-sm-3 control-label">Gắn Watermark sản phẩm</label>
                <div class="col-sm-5">
                	<?php 
					$product_watermark[0] = ' -- Không --';
					$product_watermark[1] = ' -- Có --';
					echo CHtml::dropdownList('Configs[product_watermark]',Yii::app()->config->get('product_watermark'),$product_watermark,array('class'=>'form-control')); ?>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Ảnh Watermark</label>
                <div class="col-sm-5">
                	<?php echo CHtml::textField('Configs[watermark_image]',Yii::app()->config->get('watermark_image'),array('id'=>'productimagewatermark','class'=>'form-control')); ?>
                    <a onClick="BrowseServer('productimagewatermark');" class="btn btn-info"><?php echo At::lang('Select image','Content'); ?></a>
                </div>
            </div>
		<hr />
        <div class="form-group">
                <label class="col-sm-3 control-label">Danh sách màu</label>
                <div class="col-sm-5">
                	<?php echo CHtml::textArea('Configs[pcolors]',Yii::app()->config->get('pcolors'),array('class'=>'form-control','rows'=>5)); ?>
                </div>
            </div>
           <hr />
           
          <div class="form-group">
                <label class="col-sm-3 control-label">Thông báo đầu đơn hàng</label>
                <div class="col-sm-5">
                	<?php echo CHtml::textArea('Configs[thongbaodaudonhang]',Yii::app()->config->get('thongbaodaudonhang'),array('class'=>'form-control','rows'=>3)); ?>
                </div>
            </div>
		
        <div class="form-group">
                <label class="col-sm-3 control-label">Thông báo cuối đơn hàng</label>
                <div class="col-sm-5">
                	<?php echo CHtml::textArea('Configs[thognbaocuoidonhang]',Yii::app()->config->get('thognbaocuoidonhang'),array('class'=>'form-control','rows'=>3)); ?>
                </div>
            </div>
          <hr>
				<div class="form-group">
             <label class="col-sm-2 control-label">Telegram Token</label>
            <div class="col-sm-9">
            <input type="text" name="Configs[realtelegramtoken]" class="form-control" value="<?php  echo Yii::app()->config->get('realtelegramtoken'); ?>" />
            </div>
        </div>
				  <div class="form-group">
             <label class="col-sm-2 control-label">Telegram Chat_ID</label>
            <div class="col-sm-9">
            <input type="text" name="Configs[realtelegramchatid]" class="form-control" value="<?php  echo Yii::app()->config->get('realtelegramchatid'); ?>" />
            </div>
        </div>
            
              <?php echo CHtml::endForm(); ?>
              </div>
            </div>
        </div>
        <!-- /BOX -->
    </div>
</div>
<!-- /EXPORT TABLES -->