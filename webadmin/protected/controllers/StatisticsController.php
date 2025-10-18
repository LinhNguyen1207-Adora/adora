<?php

class StatisticsController extends Controller
{
	/**
	 * @return array action filters
	 */
	public function filters()
	{
		return array(
			'accessControl',
			'rights',
		);
	}
	
	public function actionOverview()
	{
		$this->pageTitle = At::lang('Overview');
		$day			 =	date('d');
		$month			 =	date('n');
		$year			 =	date('Y');
		
		$months = array();
		for($m=1; $m<=$month;$m++){
			
			$date_of_month = cal_days_in_month(CAL_GREGORIAN, $m, $year);
			
			$arr = array(
				'month'=>$m,
				'first_date'=>1,
				'last_date'=>$date_of_month,
				'sec_first_date'=>mktime(0,0,0,$m,1,$year),
				'sec_last_date'=>mktime(23,59,59,$m,$date_of_month,$year),
			);
			$sql = " SELECT count(*) as visit FROM {{visit_counter}} WHERE time BETWEEN ".$arr['sec_first_date']." AND ".$arr['sec_last_date'];
			$count = Yii::app()->db->createCommand($sql)->queryScalar();
			$arr['visit'] = $count;
			
			$months[$m] = $arr;
		}
		
		$month_visits = array();
		foreach($months as $mv){
			$month_visits[] = array($mv['month'],$mv['visit']);
		}
		
		//count visit in monthly
		$date_of_month = cal_days_in_month(CAL_GREGORIAN, $month, $year);
		$monthlys = array();
		for($d=1;$d<=$day;$d++){
			$arr = array(
				'day'=>$d,
				'sec_first_day'=>mktime(0,0,0,$month,$d,$year),
				'sec_last_day'=>mktime(23,59,59,$month,$d,$year),
			);
			$sql = " SELECT count(*) as visit FROM {{visit_counter}} WHERE time BETWEEN ".$arr['sec_first_day']." AND ".$arr['sec_last_day'];
			$count = Yii::app()->db->createCommand($sql)->queryScalar();
			$arr['visit'] = $count;
			
			$monthlys[$d] = $arr;
		}
		
		$monthly_visits = array();
		foreach($monthlys as $mv){
			$monthly_visits[] = array($mv['day'],$mv['visit']);
		}

		$this->render('overview',array(
			'months'=>$months,
			'month_visits'=>$month_visits,
			'monthlys'=>$monthlys,
			'monthly_visits'=>$monthly_visits,
		));
	}
	public function actionAudiencestats()
	{
		$this->pageTitle = At::lang('Audience stats');
		
		$sql = " SELECT browser, count(*) as countor FROM {{visit_counter}}  GROUP BY browser";
		$browsers = Yii::app()->db->createCommand($sql)->queryAll();
		
		$pie_browsers = array();
		foreach($browsers as $key=>$browser){
			$pie_browsers[$key] = array('label'=>$browser['browser'],'data'=>$browser['countor']);
		}
		
		$sql = " SELECT count(*) as allvisit, sum(isrobot) as robot, sum(ismobile) as mobile, sum(istablet) as tablet, sum(isfacebook) as facebook, sum(isaol) as aol FROM {{visit_counter}} WHERE 1";
		$sum_all = Yii::app()->db->createCommand($sql)->queryRow();
		
		$devices = array();
		if(is_array($sum_all)){
			$devices[0] = array('label'=>At::lang('Mobile'),'data'=>$sum_all['mobile']);
			$devices[1] = array('label'=>At::lang('Tablet'),'data'=>$sum_all['tablet']);
			$devices[2] = array('label'=>At::lang('Desktop'),'data'=>($sum_all['allvisit'] - $sum_all['tablet'] - $sum_all['mobile']));
		}
		
		$socials = array();
		if(is_array($sum_all)){
			$socials[0] = array('label'=>At::lang('Facebook'),'data'=>$sum_all['facebook']);
			$socials[1] = array('label'=>At::lang('Google'),'data'=>$sum_all['robot']);
			$socials[2] = array('label'=>At::lang('Aol'),'data'=>$sum_all['aol']);
		}
		
		$this->render('audiencestats',array(
			'pie_browsers'=>$pie_browsers,
			'devices'=>$devices,
			'socials'=>$socials,
		));
	}


	//all traffic source
	public function actionAlltrafficsource()
	{
		$this->pageTitle = 'Nguồn truy cập';
		
		$day			 =	date('d');
		$month			 =	date('n');
		$year			 =	date('Y');
		$daystart		 =	mktime(0,0,0,$month,$day,$year);
		$monthstart		 =  mktime(0,0,0,$month,1,$year);
		
		// weekstart
		$weekday		 =	date('w');
		
		$weekday--;
		if ($weekday < 0)	$weekday = 7;
		$weekday		 =	$weekday * 24*60*60;
		$weekstart		 =	$daystart - $weekday;

		$yesterdaystart	 =	$daystart - (24*60*60);
		$now			 =	time();
		
		
		$time_first_day 	= mktime(0,0,0,$month,$day,$year);
		$time_last_day		= mktime(23,59,59,$month,$day,$year);
		
		$sql = " SELECT *, count(link) as traficcount FROM {{tool_trafficsources}} WHERE created BETWEEN ".$time_first_day ." AND ".$time_last_day.' GROUP BY link ORDER BY traficcount DESC';
		$all_indays = Yii::app()->db->createCommand($sql)->queryAll();
		
		$sql = " SELECT *, count(link) as traficcount FROM {{tool_trafficsources}} WHERE created >= ".$weekstart.' GROUP BY link ORDER BY traficcount DESC';
		$all_inweeks = Yii::app()->db->createCommand($sql)->queryAll();
		
		
		
		$this->render('alltrafficsource',array(
			'all_indays'=>$all_indays,
			'all_inweeks'=>$all_inweeks,
		));
	}
	
	// all traffic source
	public function actionAlltrafficsourceadmin()
	{
		$this->pageTitle = At::lang('All traffic source');
		
		$model=new ToolTrafficsources('search');
	//	$model->unsetAttributes();  // clear any default values
	//	if(isset($_GET['Content']))
	//		$model->attributes=$_GET['Content'];


		$this->render('alltrafficsourceadmin',array(
			'model'=>$model,
		));
	}
	
	//linktrafficsource
	public function linktrafficsource($data,$row)
	{
		$html = '<a class="itemlisttraffic" href="'.$data->link.'" target="_blank" rel="nofollow">'.$data->link.'</a>';
		return $html;
	}

	//all key word search
	public function actionKeywordsearchs()
	{
		$this->pageTitle = 'Từ khóa tìm kiếm';
		
		$model=new ToolKeysearch('search');
	//	$model->unsetAttributes();  // clear any default values
	//	if(isset($_GET['ToolKeysearch']))
	//		$model->attributes=$_GET['ToolKeysearch'];


		$this->render('keywordsearchs',array(
			'model'=>$model,
		));
	}
}