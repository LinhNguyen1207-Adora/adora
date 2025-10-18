<?php
Yii::import('zii.widgets.CPortlet');
class LightModule extends CPortlet
{
	 /**
	 * @var string the CSS class for the decoration container tag. Defaults to 'module-decoration'.
	 */
	public $decorationCssClass='module-decoration';
	/**
	 * @var string the CSS class for the portlet title tag. Defaults to 'module-title'.
	 */
	public $titleCssClass='module-title';
	/**
	 * @var string the CSS class for the content container tag. Defaults to 'module-content'.
	 */
	public $contentCssClass='module-content';
	public $htmlOptions=array('class'=>'module');
	
	//config module
	public $moduleid = null;
	public $title = null;
	public $content = null;
	public $ordering = null;
	public $position = null;
	public $published = null;
	public $module = null;
	public $showtitle = null;
	public $params = null;
	public $language = null;
	
	
	public function init()
	{
		
		$this->htmlOptions=array('class'=>'module '.$this->params->get('moduleclass_sfx'));
		if(!$this->showtitle){
			$this->htmlOptions['class'] = $this->htmlOptions['class'].' notitle'; 
		}
		parent::init();
	}
	
	protected function renderDecoration()
	{
		
			if($this->showtitle)
			{
				echo "<div class=\"{$this->decorationCssClass}\">\n";
				echo "<div class=\"{$this->titleCssClass}\"><h3><span>{$this->title}</span></h3></div>\n";
				echo "</div>\n";
			}
	}
}