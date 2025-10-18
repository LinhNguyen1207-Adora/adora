<?php
class widget_products_flashsale extends LightModule
{
	public function init()
	{
		parent::init();
	}
	
	protected function renderContent()
	{
		
		$params=$this->params;
		$limit = $params->get('limit',1);
		$moreurl = $params->get('moreurl','');
		$mylayout = $params->get('mylayout','default');
		$ptype = $params->get('ptype','all');
		
		
		$criteria=new CDbCriteria;
		$criteria->distinct  = true;
		$criteria->compare('state',1);
		$criteria->order = 'modified desc';
		
		if($ptype == 'featured')
		{
			$criteria->compare('featured',1); //sp tieu bieu - flashsale
		}else if($ptype == 'isnew'){
				$criteria->compare('isnew',1); //Sản phẩm mới
		}else if($ptype == 'isseller'){
				$criteria->compare('isseller',1); //Sản phẩm bán chạy
		}else if($ptype == 'issaleof'){
				$criteria->compare('issaleof',1); //Sản phẩm khuyến mãi
		}
		
		
		$criteria->limit = $limit;
			
		$models = ShopProduct::model()->findAll($criteria);
	
	
		$this->render($mylayout,array('models'=>$models,'params'=>$params,'moreurl'=>$moreurl));
	}
}