<div class="shoppingcart">
<div class="row">

	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

        <div id="cart_checkout_view">

        <?php $this->renderPartial('_cart_checkout'); ?>

        </div>

    </div>

</div>

<?php $form=$this->beginWidget('CActiveForm', array(

						'id'=>'shop-order-ShopOrder-form',

						'htmlOptions'=>array('class'=>'form-horizontal'),

						'enableAjaxValidation'=>false,

					)); ?>

<div class="row">

   <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

   		<div class="bx-info-customer">

        	<div class="_header">

            	<h2><i class="fa fa-angle-double-right"></i> <?php echo At::lang('Details for Delivery','ShopProduct'); ?></h2>

            </div>

            <div class="_content">

            	

					

						<?php echo $form->errorSummary($model,null,null,array('class'=>'alert alert-danger')); ?>

					

						<div class="form-group">

							<?php echo $form->labelEx($model,'fullname',array('class'=>'col-lg-4 col-md-4 control-label')); ?>

							<div class="col-md-6">

								<?php echo $form->textField($model,'fullname',array('class'=>'form-control')); ?>

								<?php echo $form->error($model,'fullname'); ?>

							</div>

						</div>

					

						<div class="form-group">

							<?php echo $form->labelEx($model,'email',array('class'=>'col-lg-4 col-md-4 control-label')); ?>

							<div class="col-md-6">

								<?php echo $form->textField($model,'email',array('class'=>'form-control')); ?>

								<?php echo $form->error($model,'email'); ?>

							</div>

						</div>

					

						<div class="form-group">

							<?php echo $form->labelEx($model,'phone',array('class'=>'col-lg-4 col-md-4 control-label')); ?>

							<div class="col-md-6">

								<?php echo $form->textField($model,'phone',array('class'=>'form-control')); ?>

								<?php echo $form->error($model,'phone'); ?>

							</div>

						</div>

					

						<div class="form-group">

							<?php echo $form->labelEx($model,'province',array('class'=>'col-lg-4 col-md-4 control-label')); ?>

                            <div class="col-lg-6">

                            <?php echo $form->dropdownList($model,'province',Address::provinces(),array('class'=>'form-control','onchange'=>'$.fn.changeProvinceRegister(this.value);')); ?>

                            <?php echo $form->error($model,'province'); ?>

                            </div>

                        </div>

                        <div class="form-group">

                            <?php echo $form->labelEx($model,'district',array('class'=>'col-lg-4 col-md-4 control-label')); ?>

                            <div class="col-lg-6">

                            <?php echo $form->dropdownList($model,'district',Address::getDistricts($model->province),array('class'=>'form-control','empty'=>At::lang('[-- Select district --]'),'onchange'=>'$.fn.changeDistrictRegister(this.value);')); ?>

                            <?php echo $form->error($model,'district'); ?>

                            </div>

                        </div>

                        <div class="form-group">

                            <?php echo $form->labelEx($model,'ward',array('class'=>'col-lg-4 col-md-4 control-label')); ?>

                            <div class="col-lg-6">

                            <?php echo $form->dropdownList($model,'ward',Address::getChildrens($model->district),array('class'=>'form-control','empty'=>At::lang('[-- Select ward --]'))); ?>

                            <?php echo $form->error($model,'ward'); ?>

                            </div>

                        </div>
                        <div class="form-group">

                            <?php echo $form->labelEx($model,'address_num',array('class'=>'col-lg-4 col-md-4 control-label')); ?>

                            <div class="col-lg-6">

                            <?php echo $form->textField($model,'address_num',array('class'=>'form-control','placeholder'=>At::lang('Số nhà','User'))); ?>

                            <?php echo $form->error($model,'address_num'); ?>

                            </div>

                        </div>
                        <div class="form-group">

                            <?php echo $form->labelEx($model,'address',array('class'=>'col-lg-4 col-md-4 control-label')); ?>

                            <div class="col-lg-6">

                            <?php echo $form->textField($model,'address',array('class'=>'form-control','placeholder'=>At::lang('Address home','User'))); ?>

                            <?php echo $form->error($model,'address'); ?>

                            </div>

                        </div>

					

						<div class="form-group">

							<?php //echo $form->labelEx($model,'addresstype',array('class'=>'col-lg-4 col-md-4 control-label')); ?>
                            <label class="col-lg-4 col-md-4 control-label"></label>

							<div class="col-md-6">

								<?php echo $form->radioButtonList($model,'addresstype',Helper::AddressType(),array('separator'=>'<span class="spacer30">&nbsp;</span>','class'=>'')); ?>

								<?php echo $form->error($model,'addresstype'); ?>

							</div>

						</div>

					

						<div class="form-group">

							<?php echo $form->labelEx($model,'note',array('class'=>'col-lg-4 col-md-4 control-label')); ?>

							<div class="col-md-6">

								<?php echo $form->textArea($model,'note',array('class'=>'form-control','placeholder'=>'Nhập ghi chú khác')); ?>

								<?php echo $form->error($model,'note'); ?>

							</div>

						</div>



					

            </div>

        </div>

        

   </div>

   <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

   		<div class="bx-info-customer">

        	<div class="_header">

            	<h2><i class="fa fa-angle-double-right"></i> <?php echo At::lang('Payment Option','ShopOrder'); ?></h2>

            </div>

            <div class="_content">

            <?php if(empty($model->method_id)){

				if(count($methods)>0){

					$model->method_id = $methods[0]->id;

				}

			}?>

                     <?php foreach($methods as $method): ?>

                     	<div class="method_item <?php if($model->method_id == $method->id): ?>selected<?php endif; ?>">

                              <div class="method_title">

                                  <i class="fa fa-check"></i> <h4><?php echo $method->title; ?></h4>

                              </div>

                              <div class="method_content">

                                 <?php echo $method->content; ?>

                              </div>

                             <input type="radio" name="ShopOrder[method_id]" class="rdmethod"  value="<?php echo $method->id; ?>" <?php if($model->method_id == $method->id): ?>checked<?php endif; ?> style="display:none;">

                        </div>

                     <?php endforeach; ?>

            </div>

        </div>
   </div>

   <div class="col-xs-12 text-center">

   			<a class="btn btn-info  btn-back" href="<?php echo Yii::app()->homeUrl;  ?>"><i class="fa fa-angle-double-left"></i> Mua sản phẩm khác</a> 

            <button type="submit" class="btn btn-warning  btn-continute">ĐẶT HÀNG NHANH <i class="fa fa-angle-double-right"></i></button>

   </div>

</div>

<?php $this->endWidget(); ?>
<div class="clearfix"></div>
<script>

$(document).ready(function(e) {

    $('.method_title').bind('click',function(e){

		$(".rdmethod:radio").attr("checked", false);

		var parent = $(this).parent();

		$('.method_item').removeClass('selected');

		parent.addClass('selected');

		parent.find(".rdmethod:radio").attr("checked", true);

	});

});

</script>

<?php 



Yii::app()->clientScript->registerScript('jsregisteruser','



$.fn.changeProvinceRegister = function($id){

	$.ajax({

		url:"'.Yii::app()->createUrl('address/loaddistrict').'",

		type:"GET",

		dataType:"json",

		data:{ajax:1,id:$id},

		success:function(data){

			$("#ShopOrder_district").html(data).focus();

			$("#ShopOrder_ward").html("<option>----------</option>");

		}

		

	});

};

$.fn.changeDistrictRegister = function($id){

	$.ajax({

		url:"'.Yii::app()->createUrl('address/loadward').'",

		type:"GET",

		dataType:"json",

		data:{ajax:1,id:$id},

		success:function(data){

			$("#ShopOrder_ward").html(data).focus();

		}

		

	});

};





',CClientScript::POS_LOAD);

?>
</div>