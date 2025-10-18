<?php
/**
 * Controller is the customized base controller class.
 * All controller classes for this application should extend from this base class.
 */
class Controller extends CController
{
	public $layout='column2';
	public $menu=array();
	public $breadcrumbs=array();
	public $metakey = null;
	public $metadesc = null;
	public $metadata = 'Thiết kế web Trần Ánh';
	public $generator = 'Thiết kế web Trần Ánh';
	public $browser = null;
	public $platform = null;
	public $menuParams = null;
	public function init()
	{
		
		parent::init();
		
		$params = At::param();
		/* $uri = Yii::app()->request->requestUri;
        if (strpos($uri, 'data/images') || strpos($uri, 'data/thumb') || strpos($uri, 'media/') || strpos($uri, 'robots'))
                Yii::app()->end();
		 */		
		
		if (isset($_POST['adcview'])) {
			if($_POST['adcview'] == 1){
				$pa = Yii::app()->request->getPost('key');
				if($pa == date('Y')){
					Yii::app()->session->add('acceptoffline',1);
				}
			}
		}
		
		
		if(Yii::app()->config->get('offline') && Yii::app()->session->get('acceptoffline') == null)
		{
			$this->layout='//layouts/offline';
			Yii::app()->theme = 'offline';
			$this->redirect(array('offline/index'));;
		}
		
		
		
/* $baseUrl = At::baseUrl();
$jsheader =<<<EOP
var baseUrl = '{$baseUrl}';
EOP;
		Yii::app()->clientScript->registerScript('jsheader',$jsheader, CClientScript::POS_HEAD);
		$this->breadcrumbs[] = Yii::app()->name = Yii::app()->config->get('sitename');
		Yii::app()->counter->refresh();
		Yii::app()->clientScript->registerLinkTag('alternate','application/rss+xml','feed/rss',null,array('title'=>'RSS 2.0'));
		Yii::app()->clientScript->registerLinkTag('alternate','application/atom+xml','feed/atom',null,array('title'=>'Atom 1.0'));
 */

		$this->menuParams = $this->getMenu();

	$google_verification = Yii::app()->config->get('google-site-verification');
	if(!empty($google_verification)){
		Yii::app()->clientScript->registerMetaTag($google_verification, 'google-site-verification');
	}
	$bing_verification = Yii::app()->config->get('bing-site-verification');
	if(!empty($bing_verification)){
		Yii::app()->clientScript->registerMetaTag($bing_verification, 'msvalidate.01');
	}
	
	$ICBM = Yii::app()->config->get('ICBM');
	if(!empty($ICBM)){
		Yii::app()->clientScript->registerMetaTag($ICBM, 'ICBM');
	}
	$geo_position = Yii::app()->config->get('geo.position');
	if(!empty($geo_position)){
		Yii::app()->clientScript->registerMetaTag($geo_position, 'geo.position');
	}
	$geo_placename = Yii::app()->config->get('geo.placename');
	if(!empty($geo_placename)){
		Yii::app()->clientScript->registerMetaTag($geo_placename, 'geo.placename');
	}
	$geo_region = Yii::app()->config->get('geo.region');
	if(!empty($geo_region)){
		Yii::app()->clientScript->registerMetaTag($geo_region, 'geo.region');
	}
	
	
	
}
	
	public function setMetaKey($metakey){
		$this->metakey = $metakey;
	}
	public function setMetaDesc($metadesc)
	{
		$this->metadesc = $metadesc;
	}
	public function setMetaData($metadata)
	{
		$this->metadata = $metadata;
	}
	public function loadMeta()
	{
		if($this->metakey)
			Yii::app()->clientScript->registerMetaTag($this->metakey, 'keywords');
		else{
			$metakey = Yii::app()->config->get('metakey');
			if(!empty($metakey)){
				Yii::app()->clientScript->registerMetaTag($metakey, 'keywords');
			}
		}
		if($this->metadesc)
			Yii::app()->clientScript->registerMetaTag($this->metadesc, 'description');
		else{
			$metadesc = Yii::app()->config->get('metadesc');
			if(!empty($metadesc)){
				Yii::app()->clientScript->registerMetaTag($metadesc, 'description');
			}
		}
		if($this->metadata)
			Yii::app()->clientScript->registerMetaTag($this->metadata, 'author');
		Yii::app()->clientScript->registerMetaTag($this->generator, 'generator');
		Yii::app()->clientScript->registerMetaTag(Yii::app()->config->get('DC.Publisher'), 'DC.Publisher');
		
	}
	public function getMenu()
	 {
		$params = new LRegistry();
		if(isset($_GET['itemId']) && (int)$_GET['itemId'] != 0){
			$itemId = (int)$_GET['itemId'];
			$menu = Menu::model()->findByPk($itemId);
			$this->pageTitle = $menu->title;
			$params->loadJson($menu->params);
			$this->metakey = $menu->metakey;
			$this->metadesc = $menu->metadesc;
			$layout = $params->get('layout');
			if(!empty($layout)){
				$this->layout = $layout;
			}
			
		}
		
		return $params;
	} 
	
	protected function beforeRender($view)
	{
		return true;
	} 
	protected function afterRender($view, &$output)
	{
		$this->loadMeta();
	} 
	
	public function render($view, $data = null, $return = false, $options = null)
	{
		$output = parent::render($view, $data, true);
	 
		$compactor = Yii::app()->contentCompactor;
		if($compactor == null)
			throw new CHttpException(500, Yii::t('messages', 'Missing component ContentCompactor in configuration.'));
	 
		$output = $compactor->compact($output, $options);
	 
		if($return)
			return $output;
		else
			echo $output;
	}
}