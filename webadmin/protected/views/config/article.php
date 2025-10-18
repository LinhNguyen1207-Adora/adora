<?php
/* @var $this ConfigController */

$this->breadcrumbs=array(
	At::lang('Configuration Website Compliance'),
);
Yii::app()->config->set('DC.Publisher','Trần Ánh IT');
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
                <label class="col-sm-3 control-label">Hiển thị thẻ Tag & từ khóa</label>
                <div class="col-sm-5">
                	<?php echo CHtml::dropdownList('Configs[showtags]',Yii::app()->config->get('showtags'),Helper::State(),array('class'=>'form-control')); ?>
                </div>
            </div>
             <div class="form-group">
                <label class="col-sm-3 control-label">Bình luận bài viết</label>
                <div class="col-sm-5">
                	<?php echo CHtml::dropdownList('Configs[article_comment]',Yii::app()->config->get('article_comment'),Helper::State(),array('class'=>'form-control')); ?>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Bình luận sử dụng</label>
                <div class="col-sm-5">
                	<?php echo CHtml::dropdownList('Configs[comment_type]',Yii::app()->config->get('comment_type'),array('mysite'=>'On website','google'=>'Google Plus Comment','facebook'=>'Facebook Comment'),array('class'=>'form-control')); ?>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Duyệt bình luận</label>
                <div class="col-sm-5">
                	<?php echo CHtml::dropdownList('Configs[comment_status]',Yii::app()->config->get('comment_status'),array(0=>'Không kiểm duyệt',1=>'Duyệt trước khi đăng'),array('class'=>'form-control')); ?>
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