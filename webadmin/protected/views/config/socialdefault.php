<?php
/* @var $this ConfigController */

$this->breadcrumbs=array(
	'Logo và Màu sắc',
);
?>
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
              <?php echo CHtml::beginForm('','post',array('enctype'=>"multipart/form-data", 'id'=>'adminForm','name'=>'adminForm','class'=>'form-horizontal row-fluid')); ?>
              <div class="alert alert-warning">
              Ảnh mặc định nên chọn kích thước nhỏ nhất là 480px và không lớn hơn 1280px
              </div>
              <div class="form-group">
                    <label class="col-sm-3 control-label" >Chọn ảnh mặc định khi chia sẻ liên kết web lên mạng xã hội</label>
                    <div class="col-sm-7">
                        <div class="col-xs-6">
                       <input type="file" name="imglogo" accept="image/*"/> 
                       </div>
                       <div class="col-xs-6">
                       	<img src="<?php echo ROOT_URL.Yii::app()->config->get('imgdefaultshare'); ?>" alt="logo" style="max-width:150px; max-height:150px;" />
                       </div>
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