<?php  
class Helper
{
	public static function alias($string)
	{
		$string = trim($string);
    	$string = preg_replace("/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/", 'a', $string);
    	$string = preg_replace("/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/", 'e', $string);
    	$string = preg_replace("/(ì|í|ị|ỉ|ĩ)/", 'i', $string);
    	$string = preg_replace("/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/", 'o', $string);
    	$string = preg_replace("/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/", 'u', $string);
    	$string = preg_replace("/(ỳ|ý|ỵ|ỷ|ỹ)/", 'y', $string);
    	$string = preg_replace("/(đ)/", 'd', $string);
    	$string = preg_replace("/(À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ)/", 'A', $string);
    	$string = preg_replace("/(È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ)/", 'E', $string);
    	$string = preg_replace("/(Ì|Í|Ị|Ỉ|Ĩ)/", 'I', $string);
    	$string = preg_replace("/(Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ)/", 'O', $string);
    	$string = preg_replace("/(Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ)/", 'U', $string);
    	$string = preg_replace("/(\'|\")/", '', $string);
    	$string = preg_replace("/(Ỳ|Ý|Ỵ|Ỷ|Ỹ)/", 'Y', $string);
    	$string = preg_replace("/(Đ)/", 'D', $string);
		$string = preg_replace('/[^a-z0-9- ]+/i', '', $string);
		$string = trim($string);
		$string = str_replace(" ", '-', $string);
    	$string = str_replace("----", '-', $string);
    	$string = str_replace("---", '-', $string);
    	$string = str_replace("--", '-', $string);
		return strtolower($string);
	}
	/* 
	
	*/
	public static function filename($string)
	{
		  $string = trim($string);
		  $string = preg_replace("/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/", 'a', $string);
		  $string = preg_replace("/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/", 'e', $string);
		  $string = preg_replace("/(ì|í|ị|ỉ|ĩ)/", 'i', $string);
		  $string = preg_replace("/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/", 'o', $string);
		  $string = preg_replace("/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/", 'u', $string);
		  $string = preg_replace("/(ỳ|ý|ỵ|ỷ|ỹ)/", 'y', $string);
		  $string = preg_replace("/(đ)/", 'd', $string);
		  $string = preg_replace("/(À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ)/", 'A', $string);
		  $string = preg_replace("/(È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ)/", 'E', $string);
		  $string = preg_replace("/(Ì|Í|Ị|Ỉ|Ĩ)/", 'I', $string);
		  $string = preg_replace("/(Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ)/", 'O', $string);
		  $string = preg_replace("/(Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ)/", 'U', $string);
		  $string = preg_replace("/(\'|\")/", '', $string);
		  $string = preg_replace("/(Ỳ|Ý|Ỵ|Ỷ|Ỹ)/", 'Y', $string);
		  $string = preg_replace("/(Đ)/", 'D', $string);
		  $string = preg_replace('/[^a-z0-9- ]+/i', '', $string);
		  $string = str_replace(" ", '-', $string);
		  $string = str_replace("-----", '-', $string);
		  $string = str_replace("----", '-', $string);
		  $string = str_replace("---", '-', $string);
		  $string = str_replace("--", '-', $string);
		  $string = str_replace("-", '_', $string);
		  return strtolower($string);
	}
	//string to id
	public static function string2id($string){
		return self::filename($string);
	}
	/*
	*	take Slug in string
	*
	*/
	public static function toSlug($string, $space = "-") {
			$string = trim($string);
		  $string = preg_replace("/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/", 'a', $string);
		  $string = preg_replace("/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/", 'e', $string);
		  $string = preg_replace("/(ì|í|ị|ỉ|ĩ)/", 'i', $string);
		  $string = preg_replace("/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/", 'o', $string);
		  $string = preg_replace("/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/", 'u', $string);
		  $string = preg_replace("/(ỳ|ý|ỵ|ỷ|ỹ)/", 'y', $string);
		  $string = preg_replace("/(đ)/", 'd', $string);
		  $string = preg_replace("/(À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ)/", 'A', $string);
		  $string = preg_replace("/(È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ)/", 'E', $string);
		  $string = preg_replace("/(Ì|Í|Ị|Ỉ|Ĩ)/", 'I', $string);
		  $string = preg_replace("/(Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ)/", 'O', $string);
		  $string = preg_replace("/(Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ)/", 'U', $string);
		  $string = preg_replace("/(\'|\")/", '', $string);
		  $string = preg_replace("/(Ỳ|Ý|Ỵ|Ỷ|Ỹ)/", 'Y', $string);
		  $string = preg_replace("/(Đ)/", 'D', $string);
		  $string = preg_replace('/[^a-z0-9- ]+/i', '', $string);
		  $string = str_replace(" ", '-', $string);
		  $string = str_replace("-----", '-', $string);
		  $string = str_replace("----", '-', $string);
		  $string = str_replace("---", '-', $string);
		  $string = str_replace("--", '-', $string);
		  $string = str_replace("-", $space, $string);
		  return strtolower($string);
	}
	/**
	*	format_price in shop
	*/
	public static function onFormatPrice($price='',$currency=''){
		$price = (int)$price;
		 $result = '';
            $result .= number_format($price, -3, ',', '.') . ' ' . $currency;
        	return trim($result);
	}
	public static function onFormatPriceUSD($price){
		$arr = explode('.',$price);
		$p1 = number_format($arr[0], -3, '.', ',');
		$price = $p1;
		if(isset($arr[1]))
			$price .='.'.$arr[1];
		return $price;
	}
	/**
	*	get String Number Word
	*/
	public  static function getNumberInString($text) {
            $text = preg_replace('/[^0-9]/', '', $text);
        	return $text;
    }
	/**
	*	Get Number Word in longtext
	*
	**/
	public static function takeShortText($longText,$numWords){
            $ret="";
            if($longText!=""){
                $longText=trim($longText);
                $longText=stripslashes($longText);
                $longText=strip_tags($longText);
                 $arrayText=explode(" ",$longText);
				if(count($arrayText)>$numWords){
                   
                    for($i=0;$i<$numWords;$i++){
                        $ret.=$arrayText[$i]." ";
                    }
                    $longText=trim($ret)."..";
                    return $longText;
                }
                else{
                    return $longText;
                }
            }
     }
	 /*
	 *
	 *	get image from text
	 **/
	 public static function getImage($text)
	 {
		//===============  get image =============
		$regex = '#<\s*img [^\>]*src\s*=\s*(["\'])(.*?)\1#im';
		preg_match ($regex, $text, $matches);
		$images = (count($matches)) ? $matches : array();
		$image = At::root().'/media/none_image.jpg';
		if (count($images))
			$image = trim($images[2]);
		$text =  $image;
		return $text;
	}
	
	/* function state */
	public static function State($code=NULL)
	{
		$ar = array(1=>At::lang('Yes'),0=>At::lang('No'));
		if(isset($code))
		return isset($ar[$code])?$ar[$code]:false;
		else
		return $ar;
	}
	/* function state */
	public static function Published($code=NULL)
	{
		$ar =  array(1=>At::lang('Published'),0=>At::lang('UnPublished'));
		if(isset($code))
		return isset($ar[$code])?$ar[$code]:false;
		else
		return $ar;
	}
	
	/*  get broser action  */
	public static function browserNav()
	{
		return array('_self'=>At::lang('Default'),'_blank'=>At::lang('New window or tab'),'_parent'=>At::lang('Parent window'),'_top'=>At::lang('Full body of the window'));
	}
	
	/* function currency */
	public static function Currency($code=NULL)
	{
		$ar =  array('đ'=>'đ','K'=>'K','USD'=>'USD','VNĐ'=>'VNĐ');
		if(isset($code))
		return isset($ar[$code])?$ar[$code]:false;
		else
		return $ar;
	}
	
	public static function getState($i=false)
	{
		$arr = array(
			0=>'Chưa giao hàng',1=>'Đang giao hàng',2=>'Giao hàng thành công',-1=>'Vào thùng rác');
		if($i===false)
			return $arr;
		return $arr[$i];
	}
	
	
	public static function AddressType($code=NULL)
	{
		$ar =  array('home'=>'Nhà riêng','office'=>'Nơi làm việc');
		if(isset($code))
		return isset($ar[$code])?$ar[$code]:false;
		else
		return $ar;
	}
	public static function PayMent($code=NULL)
	{
		$ar =  array(1=>'Thanh toán khi nhận hàng');
		if(isset($code))
		return isset($ar[$code])?$ar[$code]:false;
		else
		return $ar;
	}
	public static function productStatus($i=false)
	{
		$arr = array(1=>'Đang có hàng',0=>'Hết hàng');
		if($i===false)
			return $arr;
		return $arr[$i];
	}
	public static function colorStatus($code=NULL){
		
		$ar = array('color:red;','color:orange;','color:green;','color:blue;');
		if(isset($code) && isset($ar[$code]))
			return $ar[$code];
		return 'color:black;';
			
		
	}
	
	//Gender of usser
	public static function getGender($code=NULL){
		$ar =  array('male'=>At::lang('Male'),'female'=>At::lang('Female'),'other'=>At::lang('Other'));
		if(isset($code))
		return isset($ar[$code])?$ar[$code]:false;
		else
		return $ar;
	}
	public static function getQueryLink($link,$arg){
			$parts = parse_url($link);	
			parse_str($parts['query'], $query);
			
			if(isset($query[$arg]))
				return $query[$arg];
			return false;
	}
	public static function YouTubeVideoID($url)
	 {
		 preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match);
		 return  $match[1];
	 }
	
	public static function checkLogin($r=false){
		$isGuest = Yii::app()->user->isGuest;
		if($isGuest && $r==false)
		{
			Yii::app()->controller->redirect(array('user/login'));
		}else{
			return $isGuest;
		}
	}
	
	public static function affID()
	{
		$affiliate_id = Yii::app()->session->get('affiliate_id',0);
		if(!$affiliate_id){
			$affiliate_id = isset(Yii::app()->request->cookies['affiliate_id']) ? Yii::app()->request->cookies['affiliate_id']->value : 0;
		}
		
		return (int)$affiliate_id;
	}
	public static function decodeHtmlEnt($str) {
		$ret = html_entity_decode($str, ENT_COMPAT, 'UTF-8');
		$p2 = -1;
		for(;;) {
			$p = strpos($ret, '&#', $p2+1);
			if ($p === FALSE)
				break;
			$p2 = strpos($ret, ';', $p);
			if ($p2 === FALSE)
				break;
				
			if (substr($ret, $p+2, 1) == 'x')
				$char = hexdec(substr($ret, $p+3, $p2-$p-3));
			else
				$char = intval(substr($ret, $p+2, $p2-$p-2));
				
			//echo "$char\n";
			$newchar = iconv(
				'UCS-4', 'UTF-8',
				chr(($char>>24)&0xFF).chr(($char>>16)&0xFF).chr(($char>>8)&0xFF).chr($char&0xFF) 
			);
			//echo "$newchar<$p<$p2<<\n";
			$ret = substr_replace($ret, $newchar, $p, 1+$p2-$p);
			$p2 = $p + strlen($newchar);
		}
		return $ret;
	}	
	
	public static function orderStatus($i=false)
	{
		$arr = array(0=>'Chưa Duyệt',1=>'Đã Duyệt',3=>'Tạm hoãn',7=>'Đã hủy');
		if($i===false)
			return $arr;
		return $arr[$i];
	}
	
	public static function sendTelegram($mesage)
	{
		$apiToken = Yii::app()->config->get('realtelegramtoken');
			$urltele = 'https://api.telegram.org/bot'.$apiToken.'/sendMessage?chat_id='.Yii::app()->config->get('realtelegramchatid').'&text='.urlencode($mesage);
				
			
			$ch = curl_init(); 
			curl_setopt($ch,CURLOPT_URL,$urltele);
			curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_HEADER, false); 
			curl_setopt($ch, CURLOPT_USERAGENT,'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36');
			curl_setopt($ch, CURLOPT_POST, false);
			$output = curl_exec($ch);
			curl_close($ch);
	}
}