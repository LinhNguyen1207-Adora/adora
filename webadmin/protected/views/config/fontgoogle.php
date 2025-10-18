<?php
/* @var $this ConfigController */

$this->breadcrumbs=array(
	'Chatbox',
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
              <fieldset>
              	<legend>Nhập Google Fonts</legend>
                <div class="form-group">
                    <label class="col-sm-3 control-label" >Đường dẫn đến file fonts</label>
                    <div class="col-sm-7">
                        <input type="text" name="Configs[fontfilepath]" class="form-control" value="<?php  echo Yii::app()->config->get('fontfilepath'); ?>" placeholder="https://fonts.googleapis.com/css?family=Roboto" />
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 control-label" >Specify in CSS</label>
                    <div class="col-sm-7">
                        <input type="text" name="Configs[fontgooglecss]" class="form-control" value="<?php  echo Yii::app()->config->get('fontgooglecss'); ?>" placeholder="font-family: 'Roboto', sans-serif;" />
                    </div>
                </div>
                
                
              </fieldset>
               
              <?php echo CHtml::endForm(); ?>
              </div>
            </div>
        </div>
        <!-- /BOX -->
    </div>
</div>
<!-- /EXPORT TABLES -->