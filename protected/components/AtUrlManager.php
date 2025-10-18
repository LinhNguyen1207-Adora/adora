<?php
class AtUrlManager extends CUrlManager
{
	/**
	 * Initializes the application component.
	 */
	public function init()
	{
		parent::init();
		
	}

	/**
	 * Processes the URL rules.
	 */
	protected function processRules()
	{
		$criteria=new CDbCriteria;
		$criteria->compare('published',1);
		$criteria->compare('level','>=3');
		$menus = Menu::model()->cache(1000)->findAll($criteria);
		
		foreach($menus as $menu)
		{
			if($menu->home == 1 && !empty($menu->ctrl) && !empty($menu->act)){
				$this->rules['/'] = array($menu->ctrl.'/'.$menu->act,'defaultParams' => array( 'itemId'=>$menu->id));	
			}elseif(!empty($menu->ctrl) && !empty($menu->act)){
				$this->rules[$menu->alias] = array($menu->ctrl.'/'.$menu->act,'defaultParams' => array( 'itemId'=>$menu->id));
			}
		}

		//rule tags
/* 		$this->rules['tag/<tag:.*?>']  = array('content/index');
		$this->rules['<id:\d+>/<alias:.*?>']  = array('content/view'); */
		
		$this->rules['<controller:\w+>/<action:\w+>']  = '<controller>/<action>';
		parent::processRules();
	
	}
	
	/**
     * Constructs a URL.
     * @param string $route the controller and the action (e.g. article/read)
     * @param array $params list of GET parameters (name=>value). Both the name and value will be URL-encoded.
     * If the name is '#', the corresponding value will be treated as an anchor
     * and will be appended at the end of the URL.
     * @param string $ampersand the token separating name-value pairs in the URL. Defaults to '&'.
     * @return string the constructed URL
     */
   /*  public function createUrl($route,$params=array(),$ampersand='&') {
   
      	if (!isset($params['itemId'])) {
            $params['itemId'] = (int)(isset($_GET['itemId'])?$_GET['itemId']:0);
        }
        return parent::createUrl($route,$params,$ampersand);
    } */
	
	
}
