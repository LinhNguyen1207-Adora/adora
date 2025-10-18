<?php
class tagcloud extends LightModule
{
	public $path = '';
	public function init()
	{
		parent::init();
	}
	
	protected function renderContent()
	{
		$tags_content=TagContent::model()->findTagWeights($this->params->get('maxtag',20));

		$this->render('default',array('tags_content'=>$tags_content,'params'=>$this->params));
	}
}