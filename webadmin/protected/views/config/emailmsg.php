<?php
/* @var $this ConfigController */
$this->breadcrumbs=array(
	At::lang('Configuration site'),
);
?>
<div class="row">
    <div class="col-md-12">
        <!-- BOX -->
        <div class="box border orange">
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
             <label class="col-sm-2 control-label">Email nhận tin đăng ký</label>
            <div class="col-sm-9">
            <input type="text" name="Configs[receivedreslnews]" class="form-control" value="<?php  echo Yii::app()->config->get('receivedreslnews'); ?>" />
            </div>
        </div>
        <div class="form-group">
             <label class="col-sm-2 control-label">Thông báo đăng ký thành công</label>
            <div class="col-sm-9">
            	<textarea name="Configs[registernewsuccess]" rows="5" class="form-control"><?php  echo Yii::app()->config->get('registernewsuccess'); ?></textarea>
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