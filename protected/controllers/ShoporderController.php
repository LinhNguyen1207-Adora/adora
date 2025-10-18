<?php
class ShoporderController extends Controller
{
	
	
	public function actionOrder()
	{
		
    	$menuParams = $this->menuParams;
		$this->pageTitle = 'Đặt Hàng';
		
		$returnurl = Yii::app()->request->getQuery('returnurl');
		if(!empty($returnurl))
			$returnurl = base64_decode($returnurl);
		
		$id = (int)Yii::app()->request->getPost('id',0);
		$price = Yii::app()->request->getPost('price',0);
		$qty = Yii::app()->request->getPost('qty',1);
		$g1_name = Yii::app()->request->getPost('g1_name'); //Màu Sắc
		$variant_name = Yii::app()->request->getPost('variant_name'); //Đỏ mận Traveler
		$g2_name_sub = Yii::app()->request->getPost('g2_name_sub'); //Size
		$variant_name_sub = Yii::app()->request->getPost('variant_name_sub'); //22 inch
		
		$product = ShopProduct::model()->find('id = :id AND state = 1',array(':id'=>$id));
		
		if(empty($qty) || $qty<1)
			$qty = 1;
		
		$id_cart_item = base64_encode($id.'-'.$variant_name.'-'.$variant_name_sub);
		
		
		$carts = Yii::app()->session->get('lightcart',array());
		if(!isset($carts[$id_cart_item])){
			$order =new Order;
			$order->id = $product->id;
			$order->product_catid = $product->catid;
			$order->title = $product->title;
			$order->alias = $product->alias;
			$order->image = $product->image;
			$order->price = $price;
			$order->price_market = $product->price_market;
			$order->currency = $product->currency;
			if(!empty($variant_name))
				$order->color = $g1_name.": ".$variant_name;
			if(!empty($variant_name_sub))
				$order->size = $g2_name_sub.": ".$variant_name_sub;
			
			$order->qty = $qty;
			$order->link = $product->url;
			$order->link_order = $returnurl;
			$order->keyitem = $id_cart_item;
			
			
			$carts[$id_cart_item] = $order;
			Yii::app()->session->add('lightcart',$carts);
		}else{
			$old_order = $carts[$id_cart_item];
	/* 		if($old_order->qty >= $amount && $amount>0){
				$msg = 'Số lượng sản phẩm<br/>';
				$msg .="<strong>{$product->title} : Bạn chỉ được mua tối đa là {$amount} sản phẩm</strong><br />";
				$msg .='Xin cảm ơn!.';
				Yii::app()->user->setFlash('error',$msg);
				$this->redirect(array('carts'));
			}else{ */
				$new_qty = $old_order->qty + $qty;
			
				$old_order->qty = $new_qty;
				$carts[$id_cart_item] = $old_order;
				
				Yii::app()->session->add('lightcart',$carts);
//			}
		}
	
	
		if(Yii::app()->request->isAjaxRequest){
			$arr['error'] = 0;
			$arr['msg'] = 'Đã thêm sản phẩm: <strong>'.$product->title.'</strong> vào giỏ hàng';
			$arr['html'] = $this->renderPartial('_cartmin',array(),true);
			
			echo CJSON::encode($arr);
			Yii::app()->end();
		}
		$this->redirect(array('carts'));
		/* 	$this->render('carts',array( )); */
	}
	public function actionAjaxqty()
	{
		$arr['error'] = 0;
		$total_qty = 0;
		$carts = Yii::app()->session->get('lightcart',array());
		foreach($carts as $order)
			 $total_qty = $total_qty + $order->qty;
			 
		$arr['total_item'] = $total_qty;
		echo CJSON::encode($arr);
		Yii::app()->end();
	}
	//redirect when empty product
	public function actionNone()
	{
	//	$this->layout = 'component';
		$this->render('none');
	}
	public function actionCarts()
	{
		$this->pageTitle = 'Giỏ hàng';
	//	$this->layout = 'main_blank';
		
		$this->render('carts');
	}
	
	public function actionUpdate()
	{
		$id = (int)Yii::app()->request->getQuery('pid');
		$qty = (int)Yii::app()->request->getQuery('val');
		$tmpl = Yii::app()->request->getQuery('tmpl');
		$keyitem = Yii::app()->request->getQuery('keyitem');
		
		
		$product = ShopProduct::model()->find('id = :id AND state = 1',array(':id'=>$id));
		if(!$product)
		{
			$this->redirect(array('none'));
		}
		$amount = $product->amount;
		$carts = Yii::app()->session->get('lightcart',array());
		if(isset($carts[$keyitem])){
			$old_order = $carts[$keyitem];
			if($qty > $amount && $amount>0){
				$msg = "Số lượng sản phẩm. {$product->title} : Bạn chỉ được mua tối đa là {$amount} sản phẩm. Xin cảm ơn!.";
				echo '<script>alert("'.$msg.'");</script>';
			}elseif($qty <1){
				$msg = "Số lượng sản phẩm. {$product->title} đặt mua ít nhất là 1 SẢN PHẨM. Xin cảm ơn!.";
				echo '<script>alert("'.$msg.'");</script>';
			}else{
				$old_order->qty = $qty;
				$carts[$keyitem] = $old_order;
				Yii::app()->session->add('lightcart',$carts);
			}
			
			
		}
		
		$this->renderPartial($tmpl);
	}
	
	//update change price
	public function actionUpdatechangeprice()
	{
		$id = (int)Yii::app()->request->getQuery('pid');
		$price = (int)Yii::app()->request->getQuery('val');
		$tmpl = Yii::app()->request->getQuery('tmpl');
		
		$product = ShopProduct::model()->find('id = :id AND state = 1',array(':id'=>$id));
		if(!$product)
		{
			$this->redirect(array('none'));
		}
		
		$amount = $product->amount;
		$carts = Yii::app()->session->get('lightcart',array());
		
		if(isset($carts[$id])){
			$old_order = $carts[$product->id];
		/* 	if($qty > $amount && $amount>0){
				$msg = "Số lượng sản phẩm. {$product->title} : Bạn chỉ được mua tối đa là {$amount} sản phẩm. Xin cảm ơn!.";
				echo '<script>alert("'.$msg.'");</script>';
			}elseif($qty <1){
				$msg = "Số lượng sản phẩm. {$product->title} đặt mua ít nhất là 1 SẢN PHẨM. Xin cảm ơn!.";
				echo '<script>alert("'.$msg.'");</script>';
			}else{ */
				
				$old_order->price = $price;
				$carts[$product->id] = $old_order;
				Yii::app()->session->add('lightcart',$carts);
		//	}
			
			
		}
		
		$this->renderPartial($tmpl);
	}
	
	//remove cart
	public function actionRemove()
	{
		$id = (int)Yii::app()->request->getQuery('pid');
		$tmpl = Yii::app()->request->getQuery('tmpl');
		$keyitem = Yii::app()->request->getQuery('keyitem');
		
		$carts = Yii::app()->session->get('lightcart',array());
		if(isset($carts[$keyitem])){
			unset($carts[$keyitem]);
			Yii::app()->session->add('lightcart',$carts);
		}
		$this->renderPartial($tmpl);
	}
	//Checkout
	public function actionCheckout()
	{
	//	$this->layout = 'main_blank';
		$this->pageTitle = 'Thanh toán đơn hàng';
		$model=new ShopOrder;
		
		$carts = Yii::app()->session->get('lightcart',array());
		$orderInfo = Yii::app()->session->get('orderinfo',null);
		
		if(!is_array($carts) || count($carts)==0)
		{
			Yii::app()->user->setFlash('error','Chưa có sản phẩm trong giỏ hàng');
			$this->redirect(Yii::app()->homeUrl);
		}
		
		
		/* if(!isset($orderInfo->address_num)){
			$orderInfo =new ShopOrder;
		}else{
			var_dump($orderInfo);
		} */
		if(empty($orderInfo)){
			if(!Yii::app()->user->isGuest){
				$user = User::model()->findByPk(Yii::app()->user->id);
				$orderInfo = new ShopOrder;
				$orderInfo->fullname = $user->name;
				$orderInfo->email = $user->email;
				$orderInfo->phone = $user->phone;
				$orderInfo->province = $user->provinceid;
				$orderInfo->district = $user->districtid;
				$orderInfo->ward = $user->wardid;
				$orderInfo->address = $user->address;
				$orderInfo->addresstype = $user->addresstype;
			
			}
		}
		
		if(!empty($orderInfo) && is_a($orderInfo,'ShopOrder')){
			//$model = $orderInfo;
			$model->attributes = $orderInfo->attributes;
			$model->isNewRecord  = true;
			$model->id = null;
		}
		if(empty($model->addresstype))
			$model->addresstype = 'home';
		if(isset($_POST['ShopOrder']))
		{
			$model->attributes	=	$_POST['ShopOrder'];
			$model->title 		= mt_rand();
			
			$model->delivery  = date('Y-m-d', strtotime(' + 2 days'));
		
			if($model->validate())
			{
				//Yii::app()->session->add('orderinfo',$model);
				//$this->redirect(array('confirm'));
				
				Yii::app()->session->add('orderinfo',$model);
				//$this->redirect(array('confirm'));
				
				//begin order fast
				$model->state = 0;
				$model->status = 0;
				$model->content = ''; //CJSON::encode($carts);
				//$model->user_id = $model->created_by = Yii::app()->user->id;
				$model->created = $model->modified = date('Y-m-d H:i:s');
				
				$detail_html = '';
			if($model->save()){
				$order_id = $model->id;
				$total_price = 0;
				$total_qty = 0;
				foreach($carts as $item){
					$detail = new 	ShopOrderDetail;
					$detail->order_id = $order_id;
					$detail->product_id = $item->id;
					$detail->product_catid = $item->product_catid;
					$detail->title = $item->title;
					$detail->link = $item->link;
					$detail->image = $item->image;
				//	$detail->link_order = $item->link_order;
					$detail->price = $item->price;
					$detail->price_market = $item->price_market;
					$detail->currency = $item->currency;
					$detail->qty = $item->qty;
					$detail->color = $item->color;
					$detail->size = $item->size;
					$detail->total_price = $item->price*$item->qty;
					$detail_html .='<tr>';
					$detail_html .='<td>';
					$detail_html .= $detail->product_id;
					$detail_html .='</td>';
					$detail_html .='<td>';
					$detail_html .= '<a href="'.$detail->link.'">'.$detail->title.'</a>';
					if(!empty($item->color) || !empty($item->size)){
						$detail_html .= '<p>'.$item->color."".$item->size.'</p>';
					}
					$detail_html .='</td>';
					$detail_html .='<td>';
					$detail_html .= Helper::onFormatPrice($item->price,'đ');
					$detail_html .='</td>';
					$detail_html .='<td style="text-align:center;">';
					$detail_html .= $item->qty;
					$detail_html .='</td>';
					$detail_html .='</tr>';
					
					if($detail->save())
					{
						$total_price += $detail->price * $detail->qty;
						$total_qty += $detail->qty;
					}
				}
				$model->total_price = $total_price;
				$model->total_qty = $total_qty;
		
				$model->update();
				//begin send email
				$subject = Yii::app()->config->get('sitename').' #Đơn Hàng : '.$model->title;
				$box = '<div style="border-left: 10px solid #8CC63F;padding: 10px;">';
				$_header_content = Yii::app()->config->get('thongbaodaudonhang');
				$_header_content = str_replace('{fullname}',$model->fullname,$_header_content);
				$message = $_header_content;
				$message .= '<h3>Thông tin đặt hàng</h3>';
				$message .='<br />';
				$message .='<br /><strong>Họ Tên: </strong>'.$model->fullname;
				$message .='<br /><strong>Email : </strong>'.$model->email;
				$message .='<br /><strong>Điện thoại : </strong>'.$model->phone;
				$message .='<br /><strong>Chi tiết đơn hàng: </strong>';
				$message .='<table border="1" style="border-collapse: collapse;border: 1px solid #ccc;width:100%;" cellpadding="3">';
				$message .='<thead>';
				$message .='<tr>';
				$message .='<th>Mã SP</th>';
				$message .='<th>Tên SP</th>';
				$message .='<th>Giá</th>';
				$message .='<th>Số lượng</th>';
				$message .='</tr>';
				$message .='</thead>';
				$message .='<tbody>';
				$message .= $detail_html;
				$message .='</tbody>';
				$message .='<tfoot>';
				$message .='<tr style="background: #dedede;">';
				$message .='<td colspan="5" style="text-align:left;">';
				$message .= 'Tổng sản phẩm: '.$total_qty;
				$message .='</td>';
				$message .='</tr>';
				$message .='<tr style="background: #dedede;">';
				$message .='<td colspan="5" style="text-align:left;">';
				$message .= 'Tổng tiền: '.Helper::onFormatPrice($total_price,'đ');
				$message .='</td>';
				$message .='</tr>';
				$message .='<tr style="background: #dedede;">';
				$message .='<td colspan="5" style="text-align:left;color:#f00;">';
				$message .= 'Phí vận chuyển: sẽ báo khi xác nhận đơn hàng';
				$message .='</td>';
				$message .='</tr>';
				$message .='</tfoot>';
				$message .='</table>';	
				$message .='<strong>Ghi chú: </strong><br />'.$model->note;
				$message .='<br />';
				$message .=Yii::app()->config->get('thognbaocuoidonhang');
				
				$box .=$message;
				$box .='<h3>Thông tin đặt hàng tại website: <a href="'.At::root().'">'.At::root().'</a></h3>';
				$box .='</div>';
				
				$email_to  = At::cf()->get('emailordersuccess');
				EmailQueue::addNew($email_to,$subject,$box);
						  
				//Send to customer
				if(!empty($model->email)){
					EmailQueue::addNew($model->email,$subject,$box);
				}					  
				//end send email
				$tele_msg = "Thong bao DH moi MDH ".$model->id.', tong sp: '.$total_qty.', tong tien: '.Helper::onFormatPrice($total_price,'');
				Helper::sendTelegram($tele_msg);
				///end
				$this->redirect(array('success'));	
			}
				
				
				//end order fast
			}
		
		}
		$methods = ShopMethod::model()->findAll(array('condition'=>'state = 1','order'=>'ordering asc, id desc'));
		$this->render('checkout',array(
			'model'=>$model,
			'methods'=>$methods,
		));
	}
	
	//Confirm order
	public function actionConfirm()
	{
	//	$this->layout = 'main_blank';
		$this->pageTitle = 'Xác nhận thông tin đơn hàng';		
		$carts = Yii::app()->session->get('lightcart',array());
		$orderInfo = Yii::app()->session->get('orderinfo',null);
		if(!is_array($carts) || count($carts)==0)
		{
			Yii::app()->user->setFlash('error','Chưa có sản phẩm trong giỏ hàng');
			$this->redirect(Yii::app()->homeUrl);
		}
		if(empty($orderInfo) ||  !is_a($orderInfo,'ShopOrder')){
			Yii::app()->user->setFlash('error','Cập nhật thông tin khách hàng');
			$this->redirect(array('checkout'));
		}
		
		if(isset($_POST['Confirm'])){
			
			$model = new ShopOrder;
			$model->title = $orderInfo->title;
			$model->fullname = $orderInfo->fullname;
			$model->email = $orderInfo->email;
			$model->phone = $orderInfo->phone;
			$model->province = $orderInfo->province;
			$model->district = $orderInfo->district;
			$model->ward = $orderInfo->ward;
			$model->address = $orderInfo->address;
			$model->addresstype = $orderInfo->addresstype;
			$model->address_num = $orderInfo->address_num;
			$model->state = 0;
			$model->status = 0;
			$model->content = CJSON::encode($carts);
			$model->note = $orderInfo->note;
			$model->user_id = $model->created_by = Yii::app()->user->id;
			$model->method_id = $orderInfo->method_id;
			$model->created = $model->modified = date('Y-m-d H:i:s');
			$detail_html = '';
			if($model->save()){
				$order_id = $model->id;
				$total_price = 0;
				$total_qty = 0;
				foreach($carts as $item){
					$detail = new 	ShopOrderDetail;
					$detail->order_id = $order_id;
					$detail->product_id = $item->id;
					$detail->title = $item->title;
					$detail->link = $item->link;
					$detail->image = $item->image;
				//	$detail->link_order = $item->link_order;
					$detail->price = $item->price;
					$detail->price_market = $item->price_market;
					$detail->currency = $item->currency;
					$detail->qty = $item->qty;
					$detail->color = $item->colors;
					$detail->size = $item->size;
					$detail->total_price = $item->price*$item->qty;
					$detail_html .='<tr>';
					$detail_html .='<td>';
					$detail_html .= '';
					$detail_html .='</td>';
					$detail_html .='<td>';
					$detail_html .= '<a href="'.$detail->link.'">'.$detail->title.'</a>';
					$detail_html .='</td>';
					$detail_html .='<td>';
					$detail_html .= Helper::onFormatPrice($item->price,'đ');
					$detail_html .='</td>';
					$detail_html .='<td>';
					$detail_html .= $item->qty;
					$detail_html .='</td>';
					$detail_html .='</tr>';
					
					if($detail->save())
					{
						$total_price += $detail->price * $detail->qty;
						$total_qty += $detail->qty;
					}
				}
				
				$model->total_price = $total_price;
				$model->total_qty = $total_qty;
				
				$model->update();
//begin send email
$subject = 'Đơn đặt hàng tại: '.At::root();
$box = '<div style="border-left: 10px solid #8CC63F;padding: 10px;">';
$message = 'Thông tin đặt hàng';
$message .='<br />';
$message .='<br /><strong>Họ Tên: </strong>'.$model->fullname;
$message .='<br /><strong>Email : </strong>'.$model->email;
$message .='<br /><strong>Điện thoại : </strong>'.$model->phone;
$message .='<br /><strong>Chi tiết đơn hàng: </strong>';
$message .='<table border="1" style="border-collapse: collapse;border: 1px solid #ccc;" cellpadding="3">';
$message .='<thead>';
$message .='<tr>';
$message .='<th>Mã SP</th>';
$message .='<th>Tên SP</th>';
$message .='<th>Giá</th>';
$message .='<th>Số lượng</th>';
$message .='</tr>';
$message .='</thead>';
$message .='<tbody>';
$message .= $detail_html;
$message .='</tbody>';
$message .='<tfoot>';
$message .='<tr style="background: #dedede;">';
$message .='<td colspan="5" style="text-align:left;">';
$message .= 'Tổng sản phẩm: '.$total_qty;
$message .='</td>';
$message .='</tr>';
$message .='<tr style="background: #dedede;">';
$message .='<td colspan="5" style="text-align:left;">';
$message .= 'Tổng tiền: '.Helper::onFormatPrice($total_price,'đ');
$message .='</td>';
$message .='</tr>';
$message .='</tfoot>';
$message .='</table>';	
$message .='<strong>Ghi chú: </strong><br />'.$model->note;
$box .=$message;
$box .='<h3>Thông tin đặt hàng tại website: <a href="'.At::root().'">'.At::root().'</a></h3>';
$box .='</div>';
$email_to  = At::cf()->get('emailordersuccess');
Yii::import('ext.phpmailer.JPhpMailer');
				  $mail=new JPhpMailer;
				  $mail->Subject=$subject;
				  if(!empty($model->email))
					  $mail->SetFrom($model->email,$model->fullname);
				  $mail->MsgHTML($box);
				  $mail->AddAddress($email_to);
				   if($mail->Send())
				   {
						  Yii::app()->user->setFlash('success','Đơn hàng của bạn đã được gửi đến quản trị. Cảm ơn bạn đã sử dụng dịch vụ của chúng tôi.');
				   }
					  else
						  Yii::app()->user->setFlash('error','Quá trình gửi email không thành công');
//Send to customer
if(!empty($model->email)){
	$mail=new JPhpMailer;
	$mail->Subject=$subject;
	$mail->SetFrom($email_to);
	$mail->MsgHTML($box);
	$mail->AddAddress($model->email);
	$mail->Send();
}
						  
//end send email
				
				//luu lai thong tin thanh vien
				
				if(!Yii::app()->user->isGuest){
					$user = User::model()->findByPk(Yii::app()->user->id);
					
					$user->name = $model->fullname;
					$user->email = $model->email;
					$user->phone = $model->phone;
					$user->provinceid = $model->province;
					$user->districtid = $model->district;
					$user->wardid = $model->ward;
					$user->address = $model->address;
					$user->addresstype = $model->addresstype;
					$user->save();
				
				}
				
				///end
				$this->redirect(array('success'));	
			}else{
				$this->redirect(array('confirm'));	
			}
			
		}
		
		$this->render('confirm',array(
			'carts'=>$carts,
			'orderInfo'=>$orderInfo,
		));
		
	}
	
	//order success
	public function actionSuccess()
	{
///		$this->layout = 'column1';
	$this->pageTitle  = 'Đặt hàng thành công';
		
		$carts = Yii::app()->session->get('lightcart',array());
		$orderInfo = Yii::app()->session->get('orderinfo',null);
		
		if(!is_array($carts) || count($carts)==0 || empty($orderInfo) ||  !is_a($orderInfo,'ShopOrder'))
		{
			Yii::app()->user->setFlash('error','Chưa có sản phẩm trong giỏ hàng');
			$this->redirect(Yii::app()->homeUrl);
		}
		
		
		Yii::app()->session->add('lightcart',null);
		//Yii::app()->session->add('orderinfo',null);
		
		$this->render('success');
	}
 	public function actionloadqtyajax()
	{
		$arr['error'] = 0;
		
		$carts = Yii::app()->session->get('lightcart');
		$total = 0;
		
		if($carts && !empty($carts) && is_array($carts)){
		
			foreach($carts as $cart){
		
				$total += $cart['qty'];
		
			}
		
		}
		
	$arr['qty'] = $total;
		
		echo CJSON::encode($arr);
		Yii::app()->end();
	}
	
	//order fast
	public function actionOrderfast($id=0)
	{
		
    	$menuParams = $this->menuParams;
		$this->pageTitle = 'Đặt Hàng';
		$returnurl = Yii::app()->request->getQuery('returnurl');
		if(!empty($returnurl))
			$returnurl = base64_decode($returnurl);
		$id = (int)$id;
		$product = ShopProduct::model()->find('id = :id AND state = 1',array(':id'=>$id));
		$ops = Yii::app()->request->getQuery('ops');
		if(!$product)
		{
			$this->redirect(array('none'));
		}
		$amount = $product->amount;
		$qty = (int)Yii::app()->request->getQuery('qty');
		if(empty($qty) || $qty<1)
			$qty = 1;
		$id_cart_item = $id;
		if(!empty($ops)){
			$id_cart_item = $id_cart_item.':'.base64_encode($ops);
		}
		$carts = Yii::app()->session->get('lightcart',array());
		if(!isset($carts[$id_cart_item])){
			$order =new Order;
			$order->id = $product->id;
			$order->product_catid = $product->catid;
			$order->title = $product->title;
			$order->alias = $product->alias;
			$order->image = $product->image;
			$order->price = $product->price;
			$order->price_market = $product->price_market;
			$order->currency = $product->currency;
			$order->qty = $qty;
			$order->link = $product->url;
			$order->link_order = $returnurl;
			$order->keyitem = $id_cart_item;
			if(!empty($ops)){
				$_ops_arr = explode(':',$ops);
				if(is_array($_ops_arr) && count($_ops_arr)>1){
					$order->title = $order->title.' - '.$_ops_arr[0];
					$order->price = Helper::getNumberInString($_ops_arr[1]);
				}
			}
			$carts[$id_cart_item] = $order;
			Yii::app()->session->add('lightcart',$carts);
		}else{
			$old_order = $carts[$id_cart_item];
				$new_qty = $old_order->qty + 1;
				if($new_qty > $amount && $amount>0)
					$new_qty = $amount;
					
				$old_order->qty = $new_qty;
				$carts[$id_cart_item] = $old_order;
				
				Yii::app()->session->add('lightcart',$carts);
//			}
		}
	
	
		if(Yii::app()->request->isAjaxRequest){
			$arr['error'] = 0;
			$arr['msg'] = 'Đã thêm sản phẩm: <strong>'.$product->title.'</strong> vào giỏ hàng';
			
			echo CJSON::encode($arr);
			Yii::app()->end();
		}
		$this->redirect(array('checkoutfast'));
	}
	
	public function actionCheckoutfast()
	{
		$this->pageTitle = 'Thanh toán đơn hàng';
		$model=new ShopOrder;
		$orderInfo = Yii::app()->session->get('orderinfo');
		
		$carts = Yii::app()->session->get('lightcart',array());
		
		if(!is_array($carts) || count($carts)==0)
		{
			Yii::app()->user->setFlash('error','Chưa có sản phẩm trong giỏ hàng');
			$this->redirect(Yii::app()->homeUrl);
		}
		
	
		if(empty($orderInfo)){
			if(!Yii::app()->user->isGuest){
				$user = User::model()->findByPk(Yii::app()->user->id);
				$orderInfo = new ShopOrder;
				$orderInfo->fullname = $user->name;
				$orderInfo->email = $user->email;
				$orderInfo->phone = $user->phone;
				$orderInfo->province = $user->provinceid;
				$orderInfo->district = $user->districtid;
				$orderInfo->ward = $user->wardid;
				$orderInfo->address = $user->address;
				$orderInfo->addresstype = $user->addresstype;
			}
		}
		
		if(!empty($orderInfo) && is_a($orderInfo,'ShopOrder')){
			$model = $orderInfo;
		}
		if(empty($model->addresstype))
			$model->addresstype = 'home';
		if(isset($_POST['ShopOrder']))
		{
			$model->attributes	=	$_POST['ShopOrder'];
			$model->title 		= 'Order#'.mt_rand();
			
			if($model->validate())
			{
				Yii::app()->session->add('orderinfo',$model);
				//$this->redirect(array('confirm'));
				
				//begin order fast
				$model->state = 0;
				$model->status = 0;
				$model->content = CJSON::encode($carts);
				$model->user_id = $model->created_by = Yii::app()->user->id;
				$model->created = $model->modified = date('Y-m-d H:i:s');
				
				$detail_html = '';
			if($model->save()){
				$order_id = $model->id;
				$total_price = 0;
				$total_qty = 0;
				foreach($carts as $item){
					$detail = new 	ShopOrderDetail;
					$detail->order_id = $order_id;
					$detail->product_catid = $item->product_catid;
					$detail->product_id = $item->id;
					$detail->title = $item->title;
					$detail->link = $item->link;
					$detail->image = $item->image;
					$detail->link_order = $item->link_order;
					$detail->price = $item->price;
					$detail->price_market = $item->price_market;
					$detail->currency = $item->currency;
					$detail->qty = $item->qty;
					$detail->color = $item->colors;
					$detail->size = $item->size;
					$detail->total_price = $item->price*$item->qty;
					$detail_html .='<tr>';
					$detail_html .='<td>';
					$detail_html .= '';
					$detail_html .='</td>';
					$detail_html .='<td>';
					$detail_html .= '<a href="'.$detail->link.'">'.$detail->title.'</a>';
					$detail_html .='</td>';
					$detail_html .='<td>';
					$detail_html .= Helper::onFormatPrice($item->price,'đ');
					$detail_html .='</td>';
					$detail_html .='<td>';
					$detail_html .= $item->qty;
					$detail_html .='</td>';
					$detail_html .='</tr>';
					
					if($detail->save())
					{
						$total_price += $detail->price * $detail->qty;
						$total_qty += $detail->qty;
					}
				}
				$model->total_price = $total_price;
				$model->total_qty = $total_qty;
		
				$model->update();
				//begin send email
				$subject = 'Đơn đặt hàng tại: '.At::root();
				$box = '<div style="border-left: 10px solid #8CC63F;padding: 10px;">';
				$message = 'Thông tin đặt hàng';
				$message .='<br />';
				$message .='<br /><strong>Họ Tên: </strong>'.$model->fullname;
				$message .='<br /><strong>Email : </strong>'.$model->email;
				$message .='<br /><strong>Điện thoại : </strong>'.$model->phone;
				$message .='<br /><strong>Chi tiết đơn hàng: </strong>';
				$message .='<table border="1" style="border-collapse: collapse;border: 1px solid #ccc;" cellpadding="3">';
				$message .='<thead>';
				$message .='<tr>';
				$message .='<th>Mã SP</th>';
				$message .='<th>Tên SP</th>';
				$message .='<th>Giá</th>';
				$message .='<th>Số lượng</th>';
				$message .='</tr>';
				$message .='</thead>';
				$message .='<tbody>';
				$message .= $detail_html;
				$message .='</tbody>';
				$message .='<tfoot>';
				$message .='<tr style="background: #dedede;">';
				$message .='<td colspan="5" style="text-align:left;">';
				$message .= 'Tổng sản phẩm: '.$total_qty;
				$message .='</td>';
				$message .='</tr>';
				$message .='<tr style="background: #dedede;">';
				$message .='<td colspan="5" style="text-align:left;">';
				$message .= 'Tổng tiền: '.Helper::onFormatPrice($total_price,'đ');
				$message .='</td>';
				$message .='</tr>';
				$message .='</tfoot>';
				$message .='</table>';	
				$message .='<strong>Ghi chú: </strong><br />'.$model->note;
				$box .=$message;
				$box .='<h3>Thông tin đặt hàng tại website: <a href="'.At::root().'">'.At::root().'</a></h3>';
				$box .='</div>';
				
				$email_to  = At::cf()->get('emailordersuccess');
				
				EmailQueue::addNew($email_to,$subject,$box);
				
				/* 
				Yii::import('ext.phpmailer.JPhpMailer');
				  $mail=new JPhpMailer;
				  $mail->Subject=$subject;
				  if(!empty($model->email))
					  $mail->SetFrom($model->email,$model->fullname);
				  $mail->MsgHTML($box);
				  $mail->AddAddress($email_to);
				   if($mail->Send())
				   {
						  Yii::app()->user->setFlash('success','Đơn hàng của bạn đã được gửi đến quản trị. Cảm ơn bạn đã sử dụng dịch vụ của chúng tôi.');
				   }
					  else
						  Yii::app()->user->setFlash('error','Quá trình gửi email không thành công'); */
				//Send to customer
				if(!empty($model->email)){
					EmailQueue::addNew($model->email,$subject,$box);
					/* $mail=new JPhpMailer;
					$mail->Subject=$subject;
					$mail->SetFrom($email_to);
					$mail->MsgHTML($box);
					$mail->AddAddress($model->email);
					$mail->Send(); */
				}
										  
				//end send email
				
				//luu lai thong tin thanh vien
				
				if(!Yii::app()->user->isGuest){
					$user = User::model()->findByPk(Yii::app()->user->id);
					$user->name = $model->fullname;
					$user->email = $model->email;
					$user->phone = $model->phone;
					$user->provinceid = $model->province;
					$user->districtid = $model->district;
					$user->wardid = $model->ward;
					$user->address = $model->address;
					$user->addresstype = $model->addresstype;
					$user->save();
				
				}
				
				///end
				$this->redirect(array('success'));	
			}
				
				
				//end order fast
			}
		
		}
		$methods = ShopMethod::model()->findAll(array('condition'=>'state = 1','order'=>'ordering asc, id desc'));
		$this->render('checkoutfast',array(
			'model'=>$model,
			'methods'=>$methods,
		));
	}
	
	public function actionManagers()
	{
		$this->pageTitle = 'Kiểm tra đơn hàng';
		$orders = array();
		$phone = Helper::getNumberInString(Yii::app()->request->getPost('ophone'));
		if(!Yii::app()->user->isGuest)
		{
			$uid =  Yii::app()->user->id;
			$user = User::model()->findByPk($uid);
			if($user)
				$phone = $user->phone;
		}
		if($phone){
			//$id = (int)Yii::app()->request->getPost('onumber');
			//$phone = Helper::getNumberInString(Yii::app()->request->getPost('ophone'));
			$criteria=new CDbCriteria;
			//$criteria->compare('id',$id);
			$criteria->compare('phone',$phone);
			$criteria->order = 'id DESC';
			$criteria->limit = 20;
			$orders = ShopOrder::model()->findAll($criteria);
			//print_r($orders );
		}
		if(empty($this->metadesc))
		{
			$this->metadesc = $this->pageTitle;
		}
		$img_share = ROOT_URL.'/'.Yii::app()->config->get('imgdefaultshare');
		$curent_url = ROOT_URL.Yii::app()->request->url;
		
		//FACEBOOK
		Yii::app()->clientScript->registerMetaTag('vi-VN', null, null, array('property'=>"og:locale"));
		Yii::app()->clientScript->registerMetaTag('article', null, null, array('property'=>"og:type"));
		Yii::app()->clientScript->registerMetaTag($this->pageTitle, null, null, array('property'=>"og:title"));
		Yii::app()->clientScript->registerMetaTag($this->metadesc, null, null, array('property'=>"og:description"));
		Yii::app()->clientScript->registerMetaTag($curent_url, null, null, array('property'=>"og:url"));
		Yii::app()->clientScript->registerMetaTag(At::cf()->get('sitename'), null, null, array('property'=>"og:site_name"));
		Yii::app()->clientScript->registerMetaTag($curent_url, null, null, array('property'=>"og:see_also"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"og:image", 'itemprop'=>"thumbnailUrl"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"og:image"));
		
		//TWITTER
		Yii::app()->clientScript->registerMetaTag('summary', null, null, array('property'=>"twitter:card"));
		Yii::app()->clientScript->registerMetaTag(At::cf()->get('sitename'), null, null, array('property'=>"twitter:site"));
		Yii::app()->clientScript->registerMetaTag($this->pageTitle, null, null, array('property'=>"twitter:title"));
		Yii::app()->clientScript->registerMetaTag($this->metadesc, null, null, array('property'=>"twitter:description"));		
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('property'=>"twitter:image:src"));
		Yii::app()->clientScript->registerMetaTag($curent_url, null, null, array('property'=>"twitter:domain"));
		Yii::app()->clientScript->registerMetaTag(strtoupper(Yii::app()->request->serverName), null, null, array('property'=>"twitter:creator"));
		
		//GOOGLE PLUS
		Yii::app()->clientScript->registerMetaTag($this->pageTitle, null, null, array('itemprop'=>"name"));
		Yii::app()->clientScript->registerMetaTag($this->metadesc, null, null, array('itemprop'=>"description"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('itemprop'=>"thumbnailUrl"));
		Yii::app()->clientScript->registerMetaTag($img_share, null, null, array('itemprop'=>"image"));
		
		$this->render('managers',array('orders'=>$orders));
	}
	
	//Cart info
	public function actionCartinfo()
	{
		$carts = Yii::app()->session->get('lightcart',array());
		$arr['qty'] = 0;
		$arr['price'] = 0;
		$arr['price_string'] = 0;
		$total_qty= 0;
		$total_price = 0;
		foreach($carts as $item)
		{
			$total_qty = $total_qty + $item['qty'];
			$total_price = $total_price + ($item['price'] *$item['qty'] );
		}
		//print_r($carts);
		
		$arr['qty'] = $total_qty;
		$arr['price'] = $total_price;
		$arr['price_string'] = Helper::onFormatPrice($total_price,'đ');
		echo CJSON::encode($arr);
	}
}