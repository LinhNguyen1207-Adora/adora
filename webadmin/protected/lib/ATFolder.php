<?php
class ATFolder
{
	static function create($path,$chmod=0777){
		if(!is_dir($path)){
       		mkdir($path);
        	@chmod($path,$chmod);
			if(!is_dir($path))
				return false;
			else
				return true;
		}
		return true;
	}
	//find dirs
	static function findDir($path){
		if(is_dir($path)){
			$results = scandir($path);
			return array_diff($results, array('..', '.'));
		}
		return false;
	}
}