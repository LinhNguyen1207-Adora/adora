<?php
class ShoporderController extends Controller
{
	//public $layout='//layouts/column2';
	/**
	 * @return array action filters
	 */
	public function filters()
	{
		return array(
			'accessControl',
			'postOnly + delete',
            'rights',
		);
	}
	/**
	 * Creates a new model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 */
	public function actionCreate()
	{
    	$this->pageTitle = 'Create ShopOrder';
        
		$model=new ShopOrder;
		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);
		if(isset($_POST['ShopOrder']))
		{
			$model->attributes=$_POST['ShopOrder'];
			if($model->save())
			{	
            	$this->redirect(array('admin'));
            }
		}
		$this->render('create',array(
			'model'=>$model,
		));
	}
	/**
	 * Updates a particular model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param integer $id the ID of the model to be updated
	 */
	public function actionUpdate($id)
	{
    	$this->pageTitle = 'Update ShopOrder #'.$id;
		$model=$this->loadModel($id);
		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);
		if(isset($_POST['ShopOrder']))
		{
			$model->attributes=$_POST['ShopOrder'];
			if($model->save())
			{
            	$this->redirect(array('admin'));
            }
		}
		$this->render('update',array(
			'model'=>$model,
		));
	}
	/**
	 * Deletes a particular model.
	 * If deletion is successful, the browser will be redirected to the 'admin' page.
	 * @param integer $id the ID of the model to be deleted
	 */
	public function actionDelete($id)
	{
		$model = $this->loadModel($id);
		ShopOrderDetail::model()->deleteAll(array('condition'=>' order_id = '.$model->id));
		$model->delete();
		// if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
		if(!isset($_GET['ajax']))
			$this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
	}
    
    //Delete all POST
    
	public function actionDeleteAll()
	{
		$cid = (array)Yii::app()->request->getPost('cid');
		$criteria=new CDbCriteria;
		$criteria->addInCondition('id',$cid);
		ShopOrder::model()->deleteAll($criteria);
		
		$criteria_detail=new CDbCriteria;
		$criteria_detail->addInCondition('order_id',$cid);
		ShopOrderDetail::model()->deleteAll($criteria_detail);
		
		$this->redirect(array('admin'));
	}
    
	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
    	$this->pageTitle = 'Danh sách đơn hàng';
    
		$model=new ShopOrder('search');
	//	$model->unsetAttributes();  // clear any default values
		if(isset($_GET['ShopOrder']))
			$model->attributes=$_GET['ShopOrder'];
		$this->render('admin',array(
			'model'=>$model,
		));
	}
	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 * @param integer $id the ID of the model to be loaded
	 * @return ShopOrder the loaded model
	 * @throws CHttpException
	 */
	public function loadModel($id)
	{
		$model=ShopOrder::model()->findByPk($id);
		if($model===null)
			throw new CHttpException(404,'The requested page does not exist.');
		return $model;
	}
	/**
	 * Performs the AJAX validation.
	 * @param ShopOrder $model the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='shop-order-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
    
    //function apply ShopOrder    
	public function actionApply($id){
    	$this->pageTitle = At::lang('Apply ShopOrder');
		$model=$this->loadModel($id);
		if(isset($_POST['ShopOrder']))
		{
			$model->attributes=$_POST['ShopOrder'];
		//	$model->params = CJSON::encode(Yii::app()->request->getPost('params'));	
			if($model->save())
			{
				Yii::app()->user->setFlash('success',At::lang('Apply ShopOrder success: :item','ShopOrder',array(':item'=>$model->title)));
            	$this->redirect(array('update','id'=>$model->id));
            }
		}
	}
    
    //copy new ShopOrder    
	public function actionCopy()
	{
		$cid = (array)Yii::app()->request->getPost('cid');
		if(count($cid)==1){
			$id = $cid[0];
			$model = ShopOrder::model()->findByPk($id);
			
			$count = ShopOrder::model()->count();
			
			$atts = $model->attributes;
			unset($atts['id']);
			$new = new ShopOrder;
			$new->attributes = $atts;
			$new->title = $model->title .' - Copy '.$count;
			$new->isNewRecord  = true;
			if($new->save())
				Yii::app()->user->setFlash('success',At::lang(':name : copy success.','ShopOrder', array(':name'=>$new->title))); 
				else
				Yii::app()->user->setFlash('error',At::lang('Error copy ShopOrder.','ShopOrder'));
			
		}else{
			Yii::app()->user->setFlash('error',At::lang('Error copy ShopOrder.','ShopOrder'));
		}
		$this->redirect(array('admin'));
	}
    
    //get state
	 public function getState($data,$row)
	 {
		 $id='set_ct_state_'.$data->id;
		 $ajax['dataType'] = 'json';
		 $ajax['type'] = 'get';
		 $ajax['url'] = $this->createUrl('setstate');
		 $ajax['data']=array('state'=>$data->state,'id'=>$data->id);
		 $ajax['success']='js:function(data){if(data.error==0){var elem = $(\'#'.$id.'\');if(data.state == 1){Trananh.setStateContent(elem,data.state,data.title);}else{Trananh.setStateContent(elem,data.state,data.title);}$.gritter.add({title:data.msg,text:data.html});}else{alert(\''.At::lang('Error!. You do not have permission access.').'\');}}';
		 $html = '';
		 if($data->state == 1)
			 $html = '<a id="'.$id.'" onClick="'.CHtml::ajax($ajax).'" class="text-success tip cur" title="'.At::lang('ON').'"><i class="fa fa-circle fa-1x"></i></a>';
		else
			$html = '<a id="'.$id.'" onClick="'.CHtml::ajax($ajax).'" class="text-danger tip cur" title="'.At::lang('OFF').'"><i class="fa fa-circle-o fa-1x"></i></a>';
			
		 return $html;
	 }
	 //set state width ajax
	 public function actionSetstate(){
		 $arr = array('error'=>1,'title'=>'','state'=>0,'msg'=>'','html'=>'');
		 $state = Yii::app()->request->getQuery('state');
		 $id = Yii::app()->request->getQuery('id');
		 $model = ShopOrder::model()->findByPk($id);
		 if($model->state == 0)
		 {
		 	$model->state = 1;
			$arr['state'] = 1;
			$arr['title'] = At::lang('ON');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('ShopOrder published success: <span class="text-success">{title}</span>','Content',array('{title}'=>$model->title));
		 }
		else
		{
			$model->state = 0;
			$arr['state'] = 0;
			$arr['title'] = At::lang('OFF');
			$arr['msg']= At::lang('Success');
			$arr['html']= At::lang('ShopOrder Unpublished: <span class="text-danger">{title}</span>','Content',array('{title}'=>$model->title));
		}
		if($model->save()){
			$arr['error'] = 0;
		}
		echo CJSON::encode($arr);
		Yii::app()->end();
	 }
     //get article ordering
	 public function getOrdering($data,$row){
		 $html = '';
		 $html .='<input type="text" class="form-control text-center" onChange="Trananh.setOrdering(this.value,\''.$this->createUrl('setordering',array('id'=>$data->id)).'\');" value="'.$data->ordering.'" style="width:50px;" />';
		 return $html;
	 }
     //set ordering
	public function actionSetordering($id)
	{
		$val= Yii::app()->request->getQuery('val');
		$model = ShopOrder::model()->findByPk($id);
		if($model){
			$model->ordering = $val;
		}
		if($model->save())
			echo CJSON::encode(array('error'=>0,'msg'=>'Set ordering ok: '.$model->ordering));
		else
			echo CJSON::encode(array('error'=>1,'msg'=>'Set ordering error: '.$model->ordering));
			
		Yii::app()->end();
	}
	
	//customer order
	public function customerOrder($data,$row)
	{
		$html = '';
		$html .='<div>';
		$html .=CHtml::link('Mã:'.$data->id,array("view","id"=>$data->id));
		$html .='</div>';
		$html .='<div style="white-space: nowrap;">';
		$html .='<strong>'.$data->fullname.'</strong>';
		$html .='</div>';
		$html .='<div>';
		$html .=$data->email;
		$html .='</div>';
		//$html .='<div>';
		//$html .='ĐT: '.$data->phone;
		//$html .='</div>';
		
		$html .='<div style="color: #ff6a00;">';
		$html .='Số lượng: '.$data->total_qty;
		$html .='</div>';
		
		$html .='<div style="color: #0037ff; white-space: nowrap;">';
		$html .='TT: <strong>'.Helper::onFormatPrice($data->total_price+$data->shipping_price,"đ").'</strong>';
		$html .='</div>';
		return $html;
	}
	
	public function loadAddressNumber($data,$row)
	{
		$html = '';
		$html .='<textarea onChange="Trananh.setOrdering(this.value,\''.$this->createUrl('shoporder/setnumberaddress',array('id'=>$data->id)).'\');" style="width:90px;" >'.$data->address_num.'</textarea>';
		return $html;
	}
	
	public function actionsetnumberaddress($id)
	{
		$val= Yii::app()->request->getQuery('val');
		$model = ShopOrder::model()->findByPk($id);
		$model->address_num = trim($val);
		$model->save();
		$arr['msg'] =  'Đã cập nhật số nhà: '.$model->address_num;
		echo CJSON::encode($arr);
		Yii::app()->end();
		
	}
	//customer address
	public function customerAddress($data,$row)
	{
		$ids = array();
		if($data->province)
			$ids[$data->province]= $data->province;
		if($data->district)
			$ids[$data->district]= $data->district;
		if($data->ward)
			$ids[$data->ward]= $data->ward;
		$criteria = new CDbCriteria; 
		$criteria->addInCondition('id',$ids);
		$address = Address::model()->findAll($criteria);
		$list = CHtml::listData($address,'id','name');
		
		$html = '';
		$html .='<div>';
		if(!empty($data->address_num))
			$html .=$data->address_num.', ';
		
		$html .=$data->address;
		if(isset($list[$data->ward]))
			$html .=', '.$list[$data->ward];
		if(isset($list[$data->district]))
			$html .=', '.$list[$data->district];
		if(isset($list[$data->province]))
			$html .=', '.$list[$data->province];
		$html .='</div>';
		
	/*	if($data->addresstype == 'home'){
			$html .='<div class="text-danger">';
			$html .=Helper::AddressType($data->addresstype);
			$html .='</div>';
		}else{
			$html .='<div class="text-info">';
			$html .=Helper::AddressType($data->addresstype);
			$html .='</div>';
		}
		*/
		
		return $html;
	}
	//view order detail
	public function orderDetail($data,$row){
		$html = '';
		$html .='<div>';
		$html .='<a href="'.$this->createUrl('view',array('id'=>$data->id)).'" class="btn btn-info btn-xs"><i class="fa fa-arrow-right"></i> Chi tiết</a>';
		$html .='</div><br />';
		$html .='<div>';
		$html .='<a href="'.$this->createUrl('print',array('id'=>$data->id)).'" class="btn btn-warning btn-xs" target="_blank"><i class="fa fa-print"></i> In ĐH</a>';
		$html .='</div>';
		return $html;
	}
	
	//view 
	public function actionView($id)
	{
		$model = ShopOrder::model()->findByPk($id);
		
		$this->pageTitle = 'ĐH: '.$model->title;
		
		
		if(isset($_POST['detail'])){
			$post_update = Yii::app()->request->getPost('detail');
			$total_qty = 0;
			$total_all_price = 0;
			
			foreach($post_update as $key=>$value){
				$item = ShopOrderDetail::model()->findByPk($key);
				$item->qty = $value;
				$item->total_price = $item->price*$value;
				$item->save();
				
				$total_qty +=$item->qty;
				$total_all_price += $item->total_price;
			}
			
			$model->total_qty = $total_qty;
			$model->total_price = $total_all_price;
			$model->save();
			
			Yii::app()->user->setFlash('success','Đã cập nhật số lượng đơn hàng');
		
		}
		
		if(isset($_POST['ShopOrder']))
		{
			$model->attributes=$_POST['ShopOrder'];
			if($model->save())
			{
				Yii::app()->user->setFlash('success','Đã cập nhật thông tin khách hàng');
          //  	$this->redirect(array('view','id'=>$id));
            }
		}
		
		$details = ShopOrderDetail::model()->findAll(array('condition'=>' order_id = '.$model->id));
		
		if(isset($_POST['save2sendemail']))
		{
			$order_id = $model->id;
			$total_price = 0;
			$total_qty = 0;
			$detail_html = '';
			foreach($details as $detail){
				
				$detail_html .='<tr>';
				$detail_html .='<td>';
				$detail_html .= '';
				$detail_html .='</td>';
				$detail_html .='<td>';
				$detail_html .= '<a href="'.$detail->link.'">'.$detail->title.'</a>';
				$detail_html .='</td>';
				$detail_html .='<td>';
				$detail_html .= Helper::onFormatPrice($detail->price,'đ');
				$detail_html .='</td>';
				$detail_html .='<td style="text-align:center;">';
				$detail_html .= $detail->qty;
				$detail_html .='</td>';
				$detail_html .='</tr>';
				
				$total_price += $detail->price * $detail->qty;
				$total_qty += $detail->qty;
			}
			
			$box = '<div style="border-left: 10px solid #8CC63F;padding: 10px;">';
				$message = 'Thông tin đặt hàng';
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
				$message .='<td colspan="5" style="text-align:left;">';
				$message .= 'Phí vận chuyển: '.Helper::onFormatPrice($model->shipping_price,'đ');
				$message .='</td>';
				$message .='</tr>';
				$message .='<tr style="background: #dedede;">';
				$message .='<td colspan="5" style="text-align:left;font-weight: bold;">';
				$message .= 'Tổng thanh toán: '.Helper::onFormatPrice($total_price + $model->shipping_price,'đ');
				$message .='</td>';
				$message .='</tr>';
				$message .='</tfoot>';
				$message .='</table>';	
				$message .='<strong>Ghi chú: </strong><br />'.$model->note;
				$box .=$message;
				$box .='<h3>Thông tin đặt hàng tại website: <a href="'.At::root().'">'.At::root().'</a></h3>';
				$box .='</div>';
			
			Yii::import('ext.phpmailer.*');
			Yii::import('ext.phpmailer.JPhpMailer');
			$subject = 'Thichlambanh.com xác nhận đơn hàng và vận chuyển '.$model->title;
			
			if(!empty($model->email)){
				$mail=new JPhpMailer;
				$mail->Subject=$subject;
				$mail->SetFrom('oder.thichlambanh.com@gmail.com','Thichlambanh.com');
				$mail->addReplyTo('oder.thichlambanh.com@gmail.com');
				$mail->MsgHTML($box);
				$mail->AddAddress($model->email);
				if($mail->Send()){
					Yii::app()->user->setFlash('info','Đã gửi email đến khách hàng');
				}
				else
				{
					Yii::app()->user->setFlash('error','Gửi email đến khách hàng không thành công');
				}
			}
			
			
		}
		
		$this->render('view',array(
			'model'=>$model,
			'details'=>$details,
		));
	}
	
	//print
	public function actionPrint($id)
	{
		$this->layout = 'component';
		
		$model = ShopOrder::model()->findByPk($id);
		$this->pageTitle = 'ĐH: '.$model->title;
		
		$details = ShopOrderDetail::model()->findAll(array('condition'=>' order_id = '.$model->id));
		
		$this->render('print',array(
			'model'=>$model,
			'details'=>$details,
		));
	}
	
	public function getProvinceName($data,$row)
	{
		$model = Address::model()->findByPk($data->province);
		if($model)
				return $model->name;
		return '';
	}
	public function getDistrictName($data,$row)
	{
		$model = Address::model()->findByPk($data->district);
		if($model)
				return $model->name;
		return '';
	}
	
	
	public function actionexportcustomer()
	{
		
		$criteria=new CDbCriteria;
		$criteria->group = 'phone';
		
		$models = ShopOrder::model()->findAll($criteria);

		$data = array();

		$data[1] = array('Họ Tên','Điện Thoại','Email');

		foreach($models as $model){

			$data[] = array($model->fullname,$model->phone,$model->email);

		}



		

		Yii::import('application.extensions.phpexcel.JPhpExcel');

		$xls = new JPhpExcel('UTF-8', false, 'Danh sach khach hang');

		$xls->addArray($data);

		$xls->generateXML('Danh-sach-khach-hang-'.date('dmYHis'));
	}
	
	public function orderStatsus($data,$row)
	{
		$html = '';
		$html .=CHtml::dropdownList('ostatus',$data->state,Helper::orderStatus(),array('id'=>'oidstate_'.$data->id,'class'=>'form-control clsostatus','state'=>$data->state,'onchange'=>'setChangeOStatus('.$data->id.',this.value)'));
		
		return $html;
	}
	
	public function actionChangestatus()
	{
		$id = Yii::app()->request->getQuery('id');
		$num = Yii::app()->request->getQuery('num',0);
		$model = ShopOrder::model()->findByPk($id);
		$arr['error'] =1;
		$arr['msg'] = '';
		if($model)
		{
			$model->state = $num;
			if($model->save())
			{
				$arr['error'] =0;
				$arr['msg'] = 'Đã cập nhật trạng thái thành công';
			}else{
				$arr['error'] =1;
				$arr['msg'] = 'Lỗi cập nhật trạng thái đơn hàng';
			}
		}
		echo CJSON::encode($arr);
		Yii::app()->end();
	}
	
	public function modifiedUser($data,$row)
	{
		$html = '';
		$user = User::model()->findByPk($data->modified_by);
		if($user)
		{
			$html = $user->name;
		}
		return $html;
	}
}
