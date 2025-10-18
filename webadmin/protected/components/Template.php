<?php
/* 
** class Template
*/
class Template
{
	static function themeLayout(){
		$themes = ROOT_PATH.DS.'themes';
		$dir_theme = ATFolder::findDir($themes);
		$cur_themes = array_diff($dir_theme,array('classic','offline'));
		$dir_layout = 'views'.DS.'layouts';
		$layouts = array();
		$layouts[''] = At::lang('Default Layout');
		foreach($cur_themes as $folder){
			if(is_dir($themes.DS.$folder.DS.$dir_layout)){
				$dir = $themes.DS.$folder.DS.$dir_layout;
				$files = CFileHelper::findFiles($dir,array('fileTypes' => array('php'), 'level'=> 0));
				foreach($files as $file){
					$name = str_replace($dir,'',$file);
					$name = substr($name, 0, strrpos($name, '.'));
					$name = trim($name,DS);
					if($name!='main')
						$layouts[$folder][$name] = $name;
				}
				
				
			}
		}
		return $layouts;
	}
}