<?php
class wdget_hotline_single extends LightModule
{
	public function init()
	{
		parent::init();
	}
	
	protected function renderContent()
	{
		$params = $this->params;
		$phonenumber       = $params->get('phonenumber','0889633886');
		$left       = $params->get('left',10);
		$bottom       = $params->get('bottom',10);
	
		$this->render('default',array('phonenumber'=>$phonenumber,'left'=>$left, 'bottom'=>$bottom));
	}
}