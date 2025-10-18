<?php
/* @var $this ConfigController */

$this->breadcrumbs=array(
	'Logo và Màu sắc',
);
?>
<style>
.setchangecolor{padding-left:25px; padding-right:25px;}
</style>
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
              <div class="form-group">
                    <label class="col-sm-3 control-label" >Chọn logo kích thước nhỏ hơn 480px</label>
                    <div class="col-sm-7">
                        <div class="col-xs-6">
                       <input type="file" name="imglogo" accept="image/*"/> 
                       </div>
                       <div class="col-xs-6">
                       	<img src="<?php echo ROOT_URL.Yii::app()->config->get('mainlogo'); ?>" alt="logo" style="max-width:150px; max-height:150px;" />
                       </div>
                    </div>
                </div>
             <div class="form-group">
                <label class="col-sm-3 control-label">Màu nền thanh Toolbar</label>
                <div class="col-sm-5">
                	<div class="input-group">
                      <div class="setchangecolor input-group-addon" style="background-color:#<?php echo Yii::app()->config->get('bgtoolbarcolor'); ?>">&nbsp; &nbsp;</div>
                	<?php 
					$this->widget('application.extensions.colorpicker.EColorPicker', 
						  array(
							'name' => 'Configs[bgtoolbarcolor]',
							'fade' => false,
							'slide' => false,
							'curtain' => true,
							'value'=>Yii::app()->config->get('bgtoolbarcolor'),
							'htmlOptions'=>array('class'=>'changecolor form-control','placeholder'=>'Màu nền thanh toolbar đầu trang','autocomplete'=>false)
						   )
					 );
					 ?>
                     </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Màu nền trang web</label>
                <div class="col-sm-5">
                	<div class="input-group">
                      <div class="setchangecolor input-group-addon" style="background-color:#<?php echo Yii::app()->config->get('bgcolordefault'); ?>">&nbsp; &nbsp;</div>
                	<?php 
					$this->widget('application.extensions.colorpicker.EColorPicker', 
						  array(
							'name' => 'Configs[bgcolordefault]',
							'fade' => false,
							'slide' => false,
							'curtain' => true,
							'value'=>Yii::app()->config->get('bgcolordefault'),
							'htmlOptions'=>array('class'=>'changecolor form-control','placeholder'=>'Màu nền','autocomplete'=>false)
						   )
					 );
					 ?>
                     </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Màu chữ mặc định</label>
                <div class="col-sm-5">
                	<div class="input-group">
                      <div class="setchangecolor input-group-addon" style="background-color:#<?php echo Yii::app()->config->get('textcolordefault'); ?>">&nbsp; &nbsp;</div>
                	<?php 
					$this->widget('application.extensions.colorpicker.EColorPicker', 
						  array(
							'name' => 'Configs[textcolordefault]',
							'fade' => false,
							'slide' => false,
							'curtain' => true,
							'value'=>Yii::app()->config->get('textcolordefault'),
							'htmlOptions'=>array('class'=>'changecolor form-control','placeholder'=>'Màu chữ mặc định','autocomplete'=>false)
						   )
					 );
					 ?>
                     </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Tông màu chủ đạo Menu</label>
                <div class="col-sm-5">
                	<div class="input-group">
                      <div class="setchangecolor input-group-addon" style="background-color:#<?php echo Yii::app()->config->get('maincolordefault'); ?>">&nbsp; &nbsp;</div>
                	<?php 
					$this->widget('application.extensions.colorpicker.EColorPicker', 
						  array(
							'name' => 'Configs[maincolordefault]',
							'fade' => false,
							'slide' => false,
							'curtain' => true,
							'value'=>Yii::app()->config->get('maincolordefault'),
							'htmlOptions'=>array('class'=>'changecolor form-control','placeholder'=>'Tông màu chủ đạo','autocomplete'=>'false')
						   )
					 );
					 ?>
                     </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Màu tiêu đề trang</label>
                <div class="col-sm-5">
                	<div class="input-group">
                      <div class="setchangecolor input-group-addon" style="background-color:#<?php echo Yii::app()->config->get('colorpagetitle'); ?>">&nbsp; &nbsp;</div>
                	<?php 
					$this->widget('application.extensions.colorpicker.EColorPicker', 
						  array(
							'name' => 'Configs[colorpagetitle]',
							'fade' => false,
							'slide' => false,
							'curtain' => true,
							'value'=>Yii::app()->config->get('colorpagetitle'),
							'htmlOptions'=>array('class'=>'changecolor form-control','placeholder'=>'Màu tiêu đề của mỗi trang','autocomplete'=>false)
						   )
					 );
					 ?>
                     </div>
                </div>
            </div>
           
            <div class="form-group">
                <label class="col-sm-3 control-label">Màu nền trên chân trang</label>
                <div class="col-sm-5">
                	<div class="input-group">
                      <div class="setchangecolor input-group-addon" style="background-color:#<?php echo Yii::app()->config->get('bgsubfootercolor'); ?>">&nbsp; &nbsp;</div>
                	<?php 
					$this->widget('application.extensions.colorpicker.EColorPicker', 
						  array(
							'name' => 'Configs[bgsubfootercolor]',
							'fade' => false,
							'slide' => false,
							'curtain' => true,
							'value'=>Yii::app()->config->get('bgsubfootercolor'),
							'htmlOptions'=>array('class'=>'changecolor form-control','placeholder'=>'Màu nền trên chân trang','autocomplete'=>false)
						   )
					 );
					 ?>
                     </div>
                </div>
            </div>
             <div class="form-group">
                <label class="col-sm-3 control-label">Màu nền chân trang</label>
                <div class="col-sm-5">
                	<div class="input-group">
                      <div class="setchangecolor input-group-addon" style="background-color:#<?php echo Yii::app()->config->get('bgfootercolor'); ?>">&nbsp; &nbsp;</div>
                	<?php 
					$this->widget('application.extensions.colorpicker.EColorPicker', 
						  array(
							'name' => 'Configs[bgfootercolor]',
							'fade' => false,
							'slide' => false,
							'curtain' => true,
							'value'=>Yii::app()->config->get('bgfootercolor'),
							'htmlOptions'=>array('class'=>'changecolor form-control','placeholder'=>'Màu nền chân trang','autocomplete'=>false)
						   )
					 );
					 ?>
                     </div>
                </div>
            </div>
             <div class="form-group">
                    <label class="col-sm-3 control-label">Nhập mã CSS mở rộng</label>
                    <div class="col-sm-7">
                       <textarea rows="10" readonly onDblClick="$('#mycssdedied').removeAttr('readonly');"  id="mycssdedied" class="form-control" name="Configs[cssmodified]"  placeholder="Nhập mã css mở rộng khác: p{color:#f00;}"><?php  echo Yii::app()->config->get('cssmodified'); ?></textarea>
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
<script>
$(document).ready(function(e) {
    $('.changecolor').on('change focus blur',function(i,e){
		var color = $(this).val();
		$(this).parent().find('.setchangecolor').css('background-color','#'+color);
	});
});
</script>