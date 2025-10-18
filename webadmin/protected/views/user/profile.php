<?php 
$this->breadcrumbs=array(
	At::lang('Users')=>array('user/admin'),
	$model->name
);

$this->menu=array(
);

?>
<div class="box border">
    <div class="box-title">
        <h4><i class="fa fa-user"></i><span class="hidden-inline-mobile">Hello, <?php echo $model->name; ?></span></h4>
    </div>
    <div class="box-body ">
    	<div class="row form-horizontal">
        	<div class="col-md-3">
            <?php if(!empty( $model->avatar)): ?>
            <?php if(strpos($model->avatar,ROOT_URL) === false && strpos($model->avatar,'http')===0): ?>
            <img src="<?php echo $model->avatar; ?>" />
            <?php else: ?>
            <img src="<?php echo ROOT_URL.$model->avatar; ?>" />
            <?php endif; ?>
            <?php endif; ?>
            </div>
            <div class="col-md-9 form-vertical">
                	<h4><?php echo At::lang('User profile'); ?></h4>
                    <div class="form-group">
                       <label class="col-md-4 control-label"><?php echo At::lang('Name','User'); ?></label> 
                       <div class="col-md-8">
                       <div class="divide-10"></div>
                           <?php echo $model->name; ?>
                       </div>
                    </div>
                    <div class="form-group">
                       <label class="col-md-4 control-label"><?php echo At::lang('Username','User'); ?></label> 
                       <div class="col-md-8">
                       	<div class="divide-10"></div>
                           <?php echo $model->username; ?>
                       </div>
                    </div>
                    <div class="form-group">
                       <label class="col-md-4 control-label"><?php echo At::lang('Email','User'); ?></label> 
                       <div class="col-md-8">
                       	<div class="divide-10"></div>
                           <?php echo $model->email; ?>
                       </div>
                    </div>
                    <div class="form-group">
                       <label class="col-md-4 control-label"><?php echo At::lang('Phone','User'); ?></label> 
                       <div class="col-md-8">
                       	<div class="divide-10"></div>
                           <?php echo $model->phone; ?>
                       </div>
                    </div>
            </div>
        </div>
    </div>
 </div>