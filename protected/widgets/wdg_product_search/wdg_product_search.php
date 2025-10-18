<?php
class wdg_product_search extends LightModule
{
	public function init()
	{
		parent::init();
	}
	
	protected function renderContent()
	{
		
	//	$width = 	$this->params->get('width',0);
	//	$height = 	$this->params->get('height',0);
		$hotline = 	$this->params->get('hotline',0);
		

		$this->render('default',array(
			'hotline'=>$hotline
		));
	}
	

}