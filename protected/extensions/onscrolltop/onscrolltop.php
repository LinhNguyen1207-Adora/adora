<?php



/**

 * @author Trần Ánh

 * @copyright Copyright &copy; 2015

 * @license BSD

 */



/**

 * OnScrollTop widget.

 *

 */

class onscrolltop extends CWidget

{

    private static $included = false;



    public function run()

    {

        if (self::$included) return;

        self::$included = true;

        $assetsPath = $this->getViewPath(true) . '/assets';

        $assetsUrl = Yii::app()->assetManager->publish($assetsPath, false, -1, YII_DEBUG);

        Yii::app()->clientScript

            ->registerCoreScript('jquery')

			->registerCss('regitonscrolltopcss','.scrollToTop{width: 38px;height: 39px;text-align: center;text-decoration: none;position: fixed;bottom: 10px;right: 10px;display: none;background: url("'.$assetsUrl.'/arrow_up.png")no-repeat;text-indent: -9999em;}.scrollToTop:hover{text-decoration:none;')

            ->registerScript('regitscrolltopjs','

			if($(".scrollToTop").length==0){$(\'<a href="#" class="scrollToTop">Scroll To Top</a>\').appendTo("body");}

			$(window).scroll(function(){100<$(this).scrollTop()?$(".scrollToTop").fadeIn():$(".scrollToTop").fadeOut()});$(".scrollToTop").click(function(){$("html, body").animate({scrollTop:0},800);return!1});',CClientScript::POS_READY);

    }

}

