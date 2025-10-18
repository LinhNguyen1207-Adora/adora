<?php
class wdg_product_shoppingcart extends LightModule
{
	public function init()
	{
		parent::init();
		
	}
	
	protected function renderContent()
	{
		$this->render('default');
	}
}