<div class="shoppingcart">

<div class="row">



<?php echo CHtml::beginForm(); ?>



	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">



        <div id="cart_checkout_view">



        	<div class="carts_checkout">



                <div class="cart_header">



                    <i class="fa fa-shopping-cart"></i> <?php echo At::lang('Cart','ShopProduct'); ?>



                </div>



                <div class="cart_content">



                    <div class="bx_carts">



                        <div class="bx_carts_header">



                            <div class="col_product_image hcol">

                <?php echo At::lang('Image','ShopProduct'); ?>

                </div>



                <div class="col_product_title hcol">

                <?php echo At::lang('Item','ShopProduct'); ?>

                </div>

                <div class="col_product_price hcol hidden-xs">

                <?php echo At::lang('Price','ShopProduct'); ?>

                </div>



                <div class="col_product_qty hcol hidden-xs">

                <?php echo At::lang('Quantity','ShopProduct'); ?>

                </div>



                <div class="col_product_total hcol hidden-xs">

				<?php echo At::lang('Total','ShopProduct'); ?>

                </div>



                            <div class="col_product_action hcol last">



                            </div>



                            <div class="clear clearfix"></div>



                        </div>



                       <div class="bx_cart_content">

<?php $total_price  = 0;
$total_qty = 0; ?>

                            <?php foreach($carts as $order): ?>



                            <div class="cart_item">



                                <div class="col_product_image hcol text-center">



                                   <img src="<?php echo ROOT_URL.'/data/thumb/'.$order->image; ?>" class="_img" />



                                </div>



                                <div class="col_product_title hcol">



                                   <a href="<?php echo $order->link_order; ?>" target="_blank">



                                   <?php echo $order->title; ?>



                                   </a>

                                    <div class="visible-xs">

                                        <div class="qty_m" style="padding:5px 0px;"> 

                                       <strong> <?php echo At::lang('Price','ShopProduct'); ?>:</strong> <?php echo Helper::onFormatPrice($order->price,$order->currency); ?>

                                        </div>

                                        <div class="qty_m" style="padding:5px 0px;"> 

                                       <strong> <?php echo At::lang('Quantity','ShopProduct'); ?>:</strong> <?php echo $order->qty; ?>
<?php  $total_qty = $total_qty + $order->qty; ?>
                                        </div>

                                        <div class="total_price_m">
<?php $total_price = $total_price + ($order->price*$order->qty); ?>
                                                 <?php echo Helper::onFormatPrice($order->price*$order->qty,$order->currency); ?>

                                        </div>

                                   </div>

                                </div>



                                <div class="col_product_price hcol hidden-xs">



                                   <div class="cart_item_price">



                                    <?php echo Helper::onFormatPrice($order->price,$order->currency); ?>



                                   </div>



                                </div>



                                <div class="col_product_qty hcol hidden-xs">



                                   <?php echo $order->qty; ?>



                                </div>



                                <div class="col_product_total hcol hidden-xs">



                                    <div class="cart_item_total_price">



                                    <?php echo Helper::onFormatPrice($order->price*$order->qty,$order->currency); ?>



                                   </div>



                                </div>



                                <div class="col_product_action hcol last">



                                    <a class="text-success"><i class="fa fa-check"></i></a>



                                </div>



                                <div class="clear clearfix"></div>



                            </div>



                            <?php endforeach; ?>
<div class="cart_total_prices">
                	<div class="pull-left">
                    	Tổng sản phẩm: <strong><?php echo $total_qty; ?></strong>
                    </div>
                    <div class="pull-right">
	                	Tổng tiền: <strong><?php echo Helper::onFormatPrice($total_price,'đ');  ?></strong>
                    </div>
                    <div class="clearfix"></div>
                </div>


            



                       </div>



                    </div>



                </div>



    		</div>



        </div>



    </div>



</div>



<div class="row">



   <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">



   		<div class="bx-info-customer">



        	<div class="_header">



            	<h2><i class="fa fa-angle-double-right"></i> <?php echo At::lang('Details for Delivery','ShopProduct'); ?></h2>



            </div>



            <div class="_content form-horizontal">



					



						<div class="form-group">



                            <label class="col-lg-4 col-md-4 col-xs-4 control-label"><?php echo $orderInfo->getAttributeLabel('fullname'); ?></label>



							<div class="col-md-6 col-xs-8">



                                <p class="form-control-static"><?php echo $orderInfo->fullname; ?></p>



							</div>



						</div>



                        <div class="form-group">



                            <label class="col-lg-4 col-md-4 col-xs-4 control-label"><?php echo $orderInfo->getAttributeLabel('email'); ?></label>



							<div class="col-md-6 col-xs-8">



                                <p class="form-control-static"><?php echo $orderInfo->email; ?></p>



							</div>



						</div>



                        <div class="form-group">



                            <label class="col-lg-4 col-md-4 col-xs-4 control-label"><?php echo $orderInfo->getAttributeLabel('phone'); ?></label>



							<div class="col-md-6 col-xs-8">



                                <p class="form-control-static"><?php echo $orderInfo->phone; ?></p>



							</div>



						</div>



                        



                        <div class="form-group">



                            <label class="col-lg-4 col-md-4 col-xs-4 control-label"><?php echo $orderInfo->getAttributeLabel('province'); ?></label>



							<div class="col-md-6 col-xs-8">



                                <p class="form-control-static"><?php if(!empty($orderInfo->province)){



									$province = Address::model()->findByPk($orderInfo->province);



									if($province)



										echo $province->name;



								}?></p>



							</div>



						</div>



                        



                        <div class="form-group">



                            <label class="col-lg-4 col-md-4 col-xs-4 control-label"><?php echo $orderInfo->getAttributeLabel('district'); ?></label>



							<div class="col-md-6 col-xs-8">



                                <p class="form-control-static"><?php if(!empty($orderInfo->district)){



									$district = Address::model()->findByPk($orderInfo->district);



									if($district)



										echo $district->name;



								}?></p>



							</div>



						</div>



                        



                        <div class="form-group">



                            <label class="col-lg-4 col-md-4 col-xs-4 control-label"><?php echo $orderInfo->getAttributeLabel('ward'); ?></label>



							<div class="col-md-6 col-xs-8">



                                <p class="form-control-static"><?php if(!empty($orderInfo->ward)){



									$ward = Address::model()->findByPk($orderInfo->ward);



									if($ward)



										echo $ward->name;



								}?></p>



							</div>



						</div>
                        
                        <div class="form-group">
                            <label class="col-lg-4 col-md-4 col-xs-4 control-label"><?php echo $orderInfo->getAttributeLabel('address_num'); ?></label>
							<div class="col-md-6 col-xs-8">
                                <p class="form-control-static"><?php echo $orderInfo->address_num; ?></p>
							</div>
						</div>
                        <div class="form-group">
                            <label class="col-lg-4 col-md-4 col-xs-4 control-label"><?php echo $orderInfo->getAttributeLabel('address'); ?></label>
							<div class="col-md-6 col-xs-8">
                                <p class="form-control-static"><?php echo $orderInfo->address; ?></p>
							</div>
						</div>



                        <div class="form-group">



                            <label class="col-lg-4 col-md-4 col-xs-4 control-label"><?php echo $orderInfo->getAttributeLabel('addresstype'); ?></label>



							<div class="col-md-6 col-xs-8">



                                <p class="form-control-static"><?php echo Helper::AddressType($orderInfo->addresstype); ?></p>



							</div>



						</div>



                        <div class="form-group">



                            <label class="col-lg-4 col-md-4 col-xs-4 control-label"><?php echo $orderInfo->getAttributeLabel('note'); ?></label>



							<div class="col-md-6 col-xs-8">



                                <p class="form-control-static"><?php echo $orderInfo->note; ?></p>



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



            <?php 



			$method = ShopMethod::model()->findByPk($orderInfo->method_id);



			 ?>



                <div class="method_item selected ">



                      <div class="method_title">



                          <i class="fa fa-check"></i> <h4><?php echo $method->title; ?></h4>



                      </div>



                      <div class="method_content">



                         <?php echo $method->content; ?>



                      </div>



                </div>



            </div>



        </div>



   </div>



   <div class="col-xs-12 text-center">



   			<a class="btn btn-info btn-back" href="<?php echo Yii::app()->createUrl('shoporder/checkout'); ?>"><i class="fa fa-angle-double-left"></i> <?php echo At::lang('Update Information','ShopOrder'); ?></a> 



            <button type="submit" name="Confirm" value="<?php echo $orderInfo->title; ?>" class="btn btn-warning  btn-continute">Hoàn tất đặt hàng <i class="fa fa-angle-double-right"></i></button>



   </div>



<?php echo CHtml::endForm(); ?>



</div>

</div>