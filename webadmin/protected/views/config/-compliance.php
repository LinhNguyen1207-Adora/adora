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
                <label class="col-sm-3 control-label" >Favicon</label>
                <div class="col-sm-7">
                   
                   <?php if(file_exists( ROOT_PATH.DS.'favicon.ico')): ?>
                   <img src="<?php echo ROOT_URL; ?>/favicon.ico" class="tip" title="favicon.ico" style="width:16px; height:16px;">
                   <?php else: ?>
                   <a class="label label-danger"><i class="fa fa-times"></i></a> <span class="text-danger">Not found favicon.ico</span>
                   <?php endif; ?>
                   &nbsp; &nbsp; | &nbsp; &nbsp;
                   <?php if(file_exists( ROOT_PATH.DS.'apple-touch-icon.png')): ?>
                   <img src="<?php echo ROOT_URL; ?>/apple-touch-icon.png" class="tip" title="apple-touch-icon.png">
                   <?php else: ?>
                   <span class="btn btn-xs btn-danger tip" title="Error!. not found apple-touch-icon.png"><i class="fa fa-times"></i> apple-touch-icon.png</span>
                   <?php endif; ?>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label" >iPad mini, iPhone, iPod Touch, Android</label>
                <div class="col-sm-7">
                    <?php if(file_exists( ROOT_PATH.DS.'media'.DS.'favicon'.DS.'apple-touch-icon-precomposed.png')): ?>
                   <img src="<?php echo ROOT_URL; ?>/media/favicon/apple-touch-icon-precomposed.png" class="tip" title="apple-touch-icon-precomposed.png">
                   <?php else: ?>
                   <span class="btn btn-xs btn-danger tip" title="Error!. not found apple-touch-icon-precomposed.png"><i class="fa fa-times"></i> apple-touch-icon-precomposed.png</span>
                   <?php endif; ?>
                   <?php if(file_exists( ROOT_PATH.DS.'media'.DS.'favicon'.DS.'apple-touch-icon.png')): ?>
                   <img src="<?php echo ROOT_URL; ?>/media/favicon/apple-touch-icon.png" class="tip" title="apple-touch-icon.png">
                   <?php else: ?>
                   <span class="btn btn-xs btn-danger tip" title="Error!. not found apple-touch-icon.png"><i class="fa fa-times"></i> apple-touch-icon.png</span>
                   <?php endif; ?>
                   <?php if(file_exists( ROOT_PATH.DS.'media'.DS.'favicon'.DS.'apple-touch-icon-57x57.png')): ?>
                   <img src="<?php echo ROOT_URL; ?>/media/favicon/apple-touch-icon-57x57.png" class="tip" title="apple-touch-icon-57x57.png">
                   <?php else: ?>
                   <span class="btn btn-xs btn-danger tip" title="Error!. not found apple-touch-icon-57x57.png"><i class="fa fa-times"></i> apple-touch-icon-57x57.png</span>
                   <?php endif; ?>
                    <?php if(file_exists( ROOT_PATH.DS.'media'.DS.'favicon'.DS.'apple-touch-icon-57x57-precomposed.png')): ?>
                   <img src="<?php echo ROOT_URL; ?>/media/favicon/apple-touch-icon-57x57-precomposed.png" class="tip" title="apple-touch-icon-57x57-precomposed.png">
                   <?php else: ?>
                   <span class="btn btn-xs btn-danger tip" title="Error!. not found apple-touch-icon-57x57-precomposed.png"><i class="fa fa-times"></i> apple-touch-icon-57x57-precomposed.png</span>
                   <?php endif; ?>
                    <?php if(file_exists( ROOT_PATH.DS.'media'.DS.'favicon'.DS.'apple-touch-icon-72x72-precomposed.png')): ?>
                   <img src="<?php echo ROOT_URL; ?>/media/favicon/apple-touch-icon-72x72-precomposed.png" class="tip" title="apple-touch-icon-72x72-precomposed.png">
                   <?php else: ?>
                   <span class="btn btn-xs btn-danger tip" title="Error!. not found apple-touch-icon-72x72-precomposed.png"><i class="fa fa-times"></i> apple-touch-icon-72x72-precomposed.png</span>
                   <?php endif; ?>
                    <?php if(file_exists( ROOT_PATH.DS.'media'.DS.'favicon'.DS.'apple-touch-icon-76x76-precomposed.png')): ?>
                   <img src="<?php echo ROOT_URL; ?>/media/favicon/apple-touch-icon-76x76-precomposed.png" class="tip" title="apple-touch-icon-76x76-precomposed.png">
                   <?php else: ?>
                   <span class="btn btn-xs btn-danger tip" title="Error!. not found apple-touch-icon-76x76-precomposed.png"><i class="fa fa-times"></i> apple-touch-icon-76x76-precomposed.png</span>
                   <?php endif; ?>
                   <?php if(file_exists( ROOT_PATH.DS.'media'.DS.'favicon'.DS.'apple-touch-icon-114x114-precomposed.png')): ?>
                   <img src="<?php echo ROOT_URL; ?>/media/favicon/apple-touch-icon-114x114-precomposed.png" class="tip" title="apple-touch-icon-114x114-precomposed.png">
                   <?php else: ?>
                   <span class="btn btn-xs btn-danger tip" title="Error!. not found apple-touch-icon-114x114-precomposed.png"><i class="fa fa-times"></i> apple-touch-icon-114x114-precomposed.png</span>
                   <?php endif; ?>
                   <?php if(file_exists( ROOT_PATH.DS.'media'.DS.'favicon'.DS.'apple-touch-icon-120x120-precomposed.png')): ?>
                   <img src="<?php echo ROOT_URL; ?>/media/favicon/apple-touch-icon-120x120-precomposed.png" class="tip" title="apple-touch-icon-120x120-precomposed.png">
                   <?php else: ?>
                   <span class="btn btn-xs btn-danger tip" title="Error!. not found apple-touch-icon-120x120-precomposed.png"><i class="fa fa-times"></i> apple-touch-icon-120x120-precomposed.png</span>
                   <?php endif; ?>
                   <?php if(file_exists( ROOT_PATH.DS.'media'.DS.'favicon'.DS.'apple-touch-icon-144x144-precomposed.png')): ?>
                   <img src="<?php echo ROOT_URL; ?>/media/favicon/apple-touch-icon-144x144-precomposed.png" class="tip" title="apple-touch-icon-144x144-precomposed.png">
                   <?php else: ?>
                   <span class="btn btn-xs btn-danger tip" title="Error!. not found apple-touch-icon-144x144-precomposed.png"><i class="fa fa-times"></i> apple-touch-icon-144x144-precomposed.png</span>
                   <?php endif; ?>
                   <?php if(file_exists( ROOT_PATH.DS.'media'.DS.'favicon'.DS.'apple-touch-icon-152x152-precomposed.png')): ?>
                   <img src="<?php echo ROOT_URL; ?>/media/favicon/apple-touch-icon-152x152-precomposed.png" class="tip" title="apple-touch-icon-152x152-precomposed.png">
                   <?php else: ?>
                   <span class="btn btn-xs btn-danger tip" title="Error!. not found apple-touch-icon-152x152-precomposed.png"><i class="fa fa-times"></i> apple-touch-icon-152x152-precomposed.png</span>
                   <?php endif; ?>
                  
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