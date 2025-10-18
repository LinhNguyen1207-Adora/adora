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
              	<legend>Chatbox Facebook Viral</legend>
                <div class="form-group">
                    <label class="col-sm-3 control-label">Sử dụng Chatbox</label>
                    <div class="col-sm-5">
                        <?php echo CHtml::dropdownList('Configs[fbchatbox]',Yii::app()->config->get('fbchatbox'),Helper::State(),array('class'=>'form-control')); ?>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 control-label" >FB AppId (nếu có)</label>
                    <div class="col-sm-7">
                        <input type="text" name="Configs[fbchatboxappid]" class="form-control" value="<?php  echo Yii::app()->config->get('fbchatboxappid'); ?>" placeholder="123456789" />
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 control-label" >FB Fanpage ID</label>
                    <div class="col-sm-7">
                        <input type="text" name="Configs[fbchatboxpageid]" class="form-control" value="<?php  echo Yii::app()->config->get('fbchatboxpageid'); ?>" placeholder="123456789" />
                        <span class="help-block"><a>Hướng dẫn lấy Page ID</a></span>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 control-label">Màu nền chatbox</label>
                    <div class="col-sm-5">
                        <?php 
                        $this->widget('application.extensions.colorpicker.EColorPicker', 
                              array(
                                'name' => 'Configs[chatboxcolor]',
                                'fade' => false,
                                'slide' => false,
                                'curtain' => true,
                                'value'=>Yii::app()->config->get('chatboxcolor'),
                                'htmlOptions'=>array('class'=>'form-control','placeholder'=>'Màu nền chatbox')
                               )
                         );
                         ?>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 control-label" >Lời chào</label>
                    <div class="col-sm-7">
                        <input type="text" name="Configs[logged_in_greeting]" class="form-control" value="<?php  echo Yii::app()->config->get('logged_in_greeting'); ?>" placeholder="Nhập lời chào" />
                    </div>
                </div>
              </fieldset>
               <fieldset>
              	<legend>Chatbox khác</legend>
                <div class="form-group">
                    <label class="col-sm-3 control-label">Nhập mã JS hoặc Html</label>
                    <div class="col-sm-7">
                       <textarea rows="4" class="form-control" name="Configs[chatboxjsthirt]" placeholder="Nhập mã Javascript hoặc Html của ChatBot khác."><?php  echo Yii::app()->config->get('chatboxjsthirt'); ?></textarea>
                       <span class="help-block">Ví dụ: <a href="https://www.tawk.to/" target="_blank" rel="noreferrer">www.tawk.to</a></span>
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