<?php
/* @var $this ConfigController */
$this->breadcrumbs=array(
	At::lang('Configuration Website Compliance'),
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
              <?php echo CHtml::beginForm('','post',array('id'=>'adminForm','name'=>'adminForm','class'=>'form-horizontal row-fluid')); ?>
              
            <div class="form-group">
                <label class="col-sm-3 control-label">JS Google™ Analytics</label>
                <div class="col-sm-7">
                   <textarea rows="4" class="form-control" name="Configs[Google.Analytics]" placeholder="Code javascript for Google Analytics"><?php  echo Yii::app()->config->get('Google.Analytics'); ?></textarea>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" >Xác minh website Meta HTML</label>
                <div class="col-sm-7">
                    <input type="text" name="Configs[google-site-verification]" class="form-control" value="<?php  echo Yii::app()->config->get('google-site-verification'); ?>" placeholder="Nhập mã xác minh: LD8GY-R1BUPkQugjI1q4dQW3TsWdcRG5x00nyff1ut8" />
                    <span class="help-block"><?php echo CHtml::encode('<meta name="google-site-verification" content="LD8GY-R1BUPkQugjI1q4dQW3TsWdcRG5x00nyff1ut8" />'); ?></span>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" >Mã ICBM</label>
                <div class="col-sm-7">
                    <input type="text" name="Configs[ICBM]" class="form-control" value="<?php  echo Yii::app()->config->get('ICBM'); ?>" placeholder="Nhập mã ICBM" />
                    <span class="help-block">Ex: 10.852509;106.652088</span>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" >Geo Meta Tags Position</label>
                <div class="col-sm-7">
                    <input type="text" name="Configs[geo.position]" class="form-control" value="<?php  echo Yii::app()->config->get('geo.position'); ?>" placeholder="Nhập mã geo.position" />
                    <span class="help-block">Ex: 10.852509;106.652088</span>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" >Geo Meta Tags Placename</label>
                <div class="col-sm-7">
                    <input type="text" name="Configs[geo.placename]" class="form-control" value="<?php  echo Yii::app()->config->get('geo.placename'); ?>" placeholder="Geo.placename" />
                    <span class="help-block">Ex: Viet Nam, Ho Chi Minh, Sai Gon</span>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" >Geo Meta Tags Region</label>
                <div class="col-sm-7">
                    <input type="text" name="Configs[geo.region]" class="form-control" value="<?php  echo Yii::app()->config->get('geo.region'); ?>" placeholder="Geo.region" />
                    <span class="help-block">Ex: VN - Hồ Chí Minh</span>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" >Xác minh Bing Meta</label>
                <div class="col-sm-7">
                    <input type="text" name="Configs[bing-site-verification]" class="form-control" value="<?php  echo Yii::app()->config->get('bing-site-verification'); ?>" placeholder="Nhập mã xác minh: AE6EE105F52FDE2373EC46BA1075CC66" />
                    <span class="help-block"><?php echo CHtml::encode('<meta name="msvalidate.01" content="AE6EE105F52FDE2373EC46BA1075CC66" />'); ?></span>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" >Favico</label>
                <div class="col-sm-7">
                   <?php if(file_exists( ROOT_PATH.DS.'media'.DS.'favicon'.DS.'apple-touch-icon-152x152-precomposed.png')): ?>
                   <img src="<?php echo ROOT_URL; ?>/media/favicon/apple-touch-icon-152x152-precomposed.png" class="tip" title="apple-touch-icon-152x152-precomposed.png">
                   <?php else: ?>
                   <span class="btn btn-xs btn-danger tip" title="Error!. not found apple-touch-icon-152x152-precomposed.png"><i class="fa fa-times"></i> apple-touch-icon-152x152-precomposed.png</span>
                   <?php endif; ?>
                  
                </div>
            </div>
         
              <?php echo CHtml::endForm(); ?>
               <?php echo CHtml::beginForm('','post',array('enctype'=>"multipart/form-data",'name'=>'frmfaceibo','class'=>'form-horizontal row-fluid')); ?>
              <div class="form-group">
                <label class="col-sm-3 control-label" >Tải ảnh favico (255px X 255px)</label>
                <div class="col-sm-7">
                	<div class="col-xs-6">
                   <input type="file" name="favicon" accept="image/*"/> 
                   </div>
                   <div class="col-xs-6">
                   <button type="submit" class="btn btn-danger">Tải Ảnh</button>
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