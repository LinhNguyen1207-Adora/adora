<?php
class ToolSEO extends CComponent
{

	private $tbl_tool_trafficsources		= '{{tool_trafficsources}}';
	private $records			= 10000000;


	public function __construct()
	{
	}

	
	public function init()
	{
	}

    public function refresh()
    {
		
		$current_time = time();
		
	
		
		$query			 =	"SELECT MAX(id) FROM $this->tbl_tool_trafficsources ";
		$command = Yii::app()->db->createCommand($query);
		$all_traffic = $command->queryScalar();
		
		if ($all_traffic !== NULL) {
			$all_traffic += 1;
		} else {
			$all_traffic = 1;
		}
		
		// Delete old records
		$temp=$all_traffic-$this->records;
		if ($temp>0){
			$query		 =  "DELETE FROM $this->tbl_tool_trafficsources WHERE id<'$temp'";
			$command = Yii::app()->db->createCommand($query);
			$command->execute();
		}
		
		//get all parram
		$browser = Yii::app()->browser->getBrowser();
		$platform = Yii::app()->browser->getPlatform();
	//	$isrobot = (Yii::app()->browser->isRobot()==true)?1:0;
		$ismobile = (Yii::app()->browser->isMobile()==true)?1:0;
		$istablet = (Yii::app()->browser->isTablet()==true)?1:0;
	//	$isfacebook  = (Yii::app()->browser->isFacebook()==true)?1:0;
	

		if(isset($_SERVER['HTTP_REFERER'])){
			
			$refer = strip_tags($_SERVER['HTTP_REFERER']);
			$ip				 =	$_SERVER['REMOTE_ADDR'];
			$pos = strpos($refer,ROOT_URL);
			if($pos === false){
				
				$query = "INSERT INTO $this->tbl_tool_trafficsources (id, link, mobile, tablet, browser,ip, created) VALUES ('','$refer',$ismobile,'$istablet','$browser','$ip',$current_time)";
			$command = Yii::app()->db->createCommand($query);
			$command->execute();
				
			}
	
		}
   	}

	
}


?>
