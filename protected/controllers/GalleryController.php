<?php

class GalleryController extends Controller
{
	public $layout = '//layouts/gallery';
	public function actionIndex()
	{
		$params = $this->menuParams;
		if($params->get('pagetitle')){
			$this->pageTitle = CHtml::encode($params->get('pagetitle'));
		}
		
		
		$folder = $params->get('folder','slider');
		$image_folder = ROOT_PATH.DS.'data'.DS.trim($folder);
	
		$files = CFileHelper::findFiles($image_folder,array('fileTypes' => array('jpg','png','gif','jpeg'), 'level'=> 0));
		$this->render('index',array(
			'files'=>$files,
			'showpagetitle'=>$params->get('showpagetitle',0),
			'pageheading'=>$params->get('pageheading',$this->pageTitle),
			'pageclass'=>$params->get('pageclass','content-blog'),
			));
	}

}