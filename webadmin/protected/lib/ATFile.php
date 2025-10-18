<?php
class ATFile
{
	//get Extension
	static function getExtension($filename){
		$ext = substr(strrchr($filename, '.'), 1);
		return $ext;
	}
	
	//get File name
	public static function getFileName($path){
		$ext = self::getExtension($path);
		$file = basename($path, ".".$ext);	
		return $file;
	}
	
}