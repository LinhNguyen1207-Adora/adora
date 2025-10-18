<div class="user-frm-logout">
<?php echo CHtml::beginForm(Yii::app()->createUrl('user/logout')); ?>
<button type="submit" class="btn btn-danger"><i class="fa fa-power-off"></i> <?php echo At::lang('Sign Out','User'); ?></button>
<?php echo CHtml::endForm(); ?>
</div>