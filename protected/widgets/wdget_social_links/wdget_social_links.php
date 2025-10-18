<?php
class wdget_social_links extends LightModule
{
	public function init()
	{
		parent::init();
	}
	
	protected function renderContent()
	{
		$params = $this->params;
		$facebook       = $params->get('facebook');
		$twitter       = $params->get('twitter');
		$linkedin       = $params->get('linkedin');
		$youtube       = $params->get('youtube');
		$email       = $params->get('email');
	
		$this->render('default',array(
			'facebook'=>$facebook,
			'twitter'=>$twitter,
			'linkedin'=>$linkedin,
			'youtube'=>$youtube,
			'email'=>$email,
		));
	}
}