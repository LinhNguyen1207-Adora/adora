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
                 <label class="col-sm-2 control-label" for="default-sitename"><?php  echo At::lang('Site Name'); ?></label>
                <div class="col-sm-9">
                <input type="text" name="Configs[sitename]" class="form-control" id="default-sitename" value="<?php  echo Yii::app()->config->get('sitename'); ?>" />
                </div>
            </div>
            
            <div class="form-group">
              <label class="col-sm-2 control-label"><?php  echo At::lang('Site Offline'); ?></label>
              <?php  $off=Yii::app()->config->get('offline'); ?>
             <div class="col-sm-9 ">
                <label class="radio list-inline">
                    <?php  echo CHtml::radioButton('Configs[offline]',($off==1)?1:0,array('id'=>'offlineyes','value'=>1)); ?>
                    <?php  echo At::lang('Yes'); ?>
                </label>
                <label class="radio list-inline">
                    <?php  echo CHtml::radioButton('Configs[offline]',($off==0)?1:0,array('id'=>'offlineno','value'=>0)); ?>
                    <?php  echo At::lang('No'); ?>
                </label>
             </div>
          </div>
           <div class="form-group">
          <label class="col-sm-2 control-label" for="default-countdown"><?php  echo At::lang('Publish date'); ?></label>
          <div class="col-sm-3">
              <?php  
			  $this->widget('zii.widgets.jui.CJuiDatePicker', array(
					'name'=>'Configs[countdown]',
					'id'=>'default-countdown',
					'value'=>Yii::app()->config->get('countdown'),
					// additional javascript options for the date picker plugin
					'options'=>array(
						'showAnim'=>'slide',
						'showButtonPanel'=>true,
						'dateFormat' => 'yy-mm-dd', 
					),
					'htmlOptions'=>array(
						'class'=>'form-control',
					),
				));
			   ?>
          </div>
      </div>
           <div class="form-group">
              <label class="col-sm-2 control-label" for="default-msg"><?php  echo At::lang('Offline Message'); ?></label>
              <div class="col-sm-9">
                  <textarea rows="auto" cols="auto" id="default-msg" class="form-control" name="Configs[offlinemsg]"><?php  echo Yii::app()->config->get('offlinemsg'); ?></textarea>
              </div>
          </div>
      		
            <div class="form-group">
                <label class="col-sm-2 control-label" for="default-metadesc"><?php  echo At::lang('Metadesc'); ?></label>
                <div class="col-sm-9">
                   <textarea rows="4"  id="default-metadesc" class="form-control" name="Configs[metadesc]"><?php  echo Yii::app()->config->get('metadesc'); ?></textarea>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-2 control-label" for="default-metakey"><?php  echo At::lang('Metakey'); ?></label>
                <div class="col-sm-9">
                   <textarea  class="form-control" rows="4" id="default-metakey" name="Configs[metakey]"><?php  echo Yii::app()->config->get('metakey'); ?></textarea>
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