<div class="header-search-box form-search"> 
	<div class="box-form-search"> 
		<?php echo CHtml::beginForm(array('shopproduct/search'),'get',array('autocomplete'=>"off")); ?>
		<div class="searchbox">
			<input type="text" name="q" value="<?php echo Yii::app()->request->getQuery('q'); ?>" class="form-control input-keyword input_search" placeholder="Bạn cần tìm ?"> 
			<button type="submit" class="search-submit-btn btnsearch"><i class="fa fa-search"></i> <span class="txt">Tìm</span></button> 
		</div>
			
		<?php echo CHtml::endForm(); ?>

	</div>  
</div>