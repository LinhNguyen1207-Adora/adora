<?php
class wdg_content_grid extends LightModule
{
	public function init()
	{
		parent::init();
	}
	
	protected function renderContent()
	{
		$catid = (int)$this->params->get('catid',0);
		$wordcount = 	$this->params->get('wordcount',10);
		$width_thumb = 	$this->params->get('width_thumb','100px');
		$height_thumb = 	$this->params->get('height_thumb','100px');
		$numcolumn = 	$this->params->get('numcolumn','col-xs-12');
		
		$datas = Content::model()->findAll(array('condition'=>'catid = '.$catid.' AND state = 1','order'=>'id desc','limit'=>$this->params->get('limit',10)));
		$this->render('default',array('datas'=>$datas,'wordcount'=>$wordcount,'width_thumb'=>$width_thumb,'height_thumb'=>$height_thumb,'numcolumn'=>$numcolumn));
	}
}