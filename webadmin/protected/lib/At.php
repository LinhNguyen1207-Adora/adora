<?php

/**
 * Yii shorten helper class file.
 * The collection of Yii shorten functions
 * @author anhtranit@gmail.com
 */

class At 
{
    /**
     * Get the current user
     * @return WebUser
     */
    public static function user() {
        return Yii::app()->user;
    }
    
    /**
     * Get the current request
     * @return CHttpRequest
     */
    public static function request() {
        return Yii::app()->request;
    }
	
    /**
     * Get the current client script
     * @return client script
     */
    public static function cs() {
        return Yii::app()->clientScript;
    }
	//get config
	public static function cf()
	{
		return Yii::app()->config;
	}
    
    /**
     * A shorthand method for getting the AssetManager 
     */
    public static function am() {
        return Yii::app()->getAssetManager();
    }
    
	 /**
     * Get language
	 * @params text get lan
     * @return language
     */
    public static function lang($text,$f='webbase',$param = array()) {
        return Yii::t($f,$text,$param);
    }
    /**
     * A shorthand method for getting value of a param
     * @return mixed
     */
    public static function param() {

        return Yii::app()->params;
    }
    
    /**
     * An extend method for the built-in md5
     * @return string 32 bytes string
     */
    public static function md5($str) {
    	if ($str)
    		$str = md5($str . Yii::app()->params['salt']);
    	return $str;
    }
    

    /**
     * Get website's base url
     * @return string
     */
    public static function baseUrl() {
        return Yii::app()->request->baseUrl;
    }
    
    /**
     * Get website's theme url
     * @return string
     */
    public static function themeUrl() {
        return Yii::app()->theme->baseUrl;
    }
	/*
	* Get folder assets theme
	*/
	public static function themeAssets($direc=false){
		$folder_assets =  Yii::app()->theme->basePath.DS.'assets';
		if (!is_dir($folder_assets)){
			return  Yii::app()->theme->baseUrl;
		}else{
			if($direc==true)
				return Yii::app()->theme->baseUrl.'/assets';
			else
				return Yii::app()->assetManager->publish($folder_assets, false, -1, YII_DEBUG);
		}
}
	
    
	 /**
     * Get website's base url
     * @return string
     */
    public static function basePath() {
        return Yii::app()->basePath;
    }
    /**
     * A shorthand method for creating absolute app urls
     * @param string $route
     * @param array $params
     * @return string 
     */
    public static function url($route, $params = array()) {
        return Yii::app()->createAbsoluteUrl($route, $params);
    }
    
	/**
	* clear readpath url
	**/
	public static function cleanPath($path) {
		$result = array();
		// $pathA = preg_split('/[\/\\\]/', $path);
		$pathA = explode('/', $path);
		if (!$pathA[0])
			$result[] = '';
		foreach ($pathA AS $key => $dir) {
			if ($dir == '..') {
				if (end($result) == '..') {
					$result[] = '..';
				} elseif (!array_pop($result)) {
					$result[] = '..';
				}
			} elseif ($dir && $dir != '.') {
				$result[] = $dir;
			}
		}
		if (!end($pathA)) 
			$result[] = '';
		return implode('/', $result);
	}
	
	/*
	* return array
	*/
	public static function randomArray($input,$count)
	{
		$return = array();
		$rand_keys = array_rand($input, $count);
		for($i=0;$i<$count;$i++){
			$return[] = trim($input[$rand_keys[$i]]);
		}
		return $return;
	}
	
	public static function root()
	{
		return ROOT_URL;
	}
	
	
}