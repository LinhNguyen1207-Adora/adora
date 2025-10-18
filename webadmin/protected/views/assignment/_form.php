<div class="form">

<?php $form=$this->beginWidget('CActiveForm'); ?>

    <div class="form-group">
        <?php echo $form->dropDownList($model, 'itemname', $itemnameSelectOptions,array('class'=>'form-control')); ?>
		<?php echo $form->error($model, 'itemname'); ?>
	</div>
     <div class="form-group">
    <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> <?php echo At::lang('Assign','permission'); ?></button>
    </div>
    

<?php $this->endWidget(); ?>

</div>