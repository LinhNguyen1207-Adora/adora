<?php
class mainmenu extends LightModule
{
	
	protected function renderContent()
	{
		$menuid  = $this->params->get('menutype','main-menu');
		$menu = Menu::getItems($menuid);
		$this->render($this->params->get('layout','default'),array('menu'=>$menu,'params'=>$this->params));
	}
}