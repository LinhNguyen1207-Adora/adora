<?php 
class ohsnap extends CWidget
{
    private static $included = false;

    public function run()
    {
        if (self::$included) return;
        self::$included = true;
		$assetsPath = dirname(__FILE__).'/assets';
     //   $assetsPath = $this->getViewPath(true) . '/assets';
        $assetsUrl = Yii::app()->assetManager->publish($assetsPath, false, -1, YII_DEBUG);
        Yii::app()->clientScript
            ->registerCoreScript('jquery')
            ->registerCssFile($assetsUrl . '/ohsnap.css')
            ->registerScriptFile($assetsUrl . '/ohsnap.min.js');
		Yii::app()->clientScript->registerScript('ohsnap', "
		if($('#ohsnap').length == 0){
			$('body').prepend('<div id=\"ohsnap\"></div>');
		}
		",CClientScript::POS_READY);
    }
}