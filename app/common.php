<?php
// 应用公共文件

/**
 * 发送 cURL 请求，并支持读取、发送和保存 Cookie。
 *
 * options:
 * - method: 请求方法，默认 GET
 * - data: 请求体；数组或字符串
 * - headers: HTTP 请求头数组
 * - cookies: 要随请求发送的 Cookie 键值对
 * - cookie_file: Cookie 文件路径，用于跨请求保存和复用 Cookie
 * - timeout: 总超时时间（秒），默认 30
 * - connect_timeout: 连接超时时间（秒），默认 10
 *
 * @return array{body:string,status:int,cookies:array<string,string>}
 */
function curl_request(string $url, array $options = []): array
{
    if (!function_exists('curl_init')) {
        throw new RuntimeException('PHP cURL 扩展未启用');
    }

    $method = strtoupper((string) ($options['method'] ?? 'GET'));
    $headers = $options['headers'] ?? [];
    $cookies = $options['cookies'] ?? [];
    $cookieFile = $options['cookie_file'] ?? '';

    if (!is_array($headers) || !is_array($cookies)) {
        throw new InvalidArgumentException('headers 和 cookies 必须是数组');
    }

    if (!is_string($cookieFile)) {
        throw new InvalidArgumentException('cookie_file 必须是字符串');
    }

    $curlOptions = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_CONNECTTIMEOUT => (int) ($options['connect_timeout'] ?? 10),
        CURLOPT_TIMEOUT => (int) ($options['timeout'] ?? 30),
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_COOKIEFILE => $cookieFile !== '' ? $cookieFile : '',
    ];

    if ($cookieFile !== '') {
        $curlOptions[CURLOPT_COOKIEJAR] = $cookieFile;
    }

    if ($cookies !== []) {
        $cookiePairs = [];
        foreach ($cookies as $name => $value) {
            $name = (string) $name;
            $value = (string) $value;
            if ($name === '' || preg_match('/[=;,\s]/', $name) || preg_match('/[;\r\n]/', $value)) {
                throw new InvalidArgumentException('Cookie 名称或值包含无效字符');
            }
            $cookiePairs[] = $name . '=' . $value;
        }
        $curlOptions[CURLOPT_COOKIE] = implode('; ', $cookiePairs);
    }

    if (array_key_exists('data', $options)) {
        $curlOptions[CURLOPT_POSTFIELDS] = $options['data'];
    }

    $handle = curl_init($url);
    if ($handle === false) {
        throw new RuntimeException('无法初始化 cURL');
    }

    try {
        if (!curl_setopt_array($handle, $curlOptions)) {
            throw new RuntimeException('设置 cURL 选项失败');
        }

        $body = curl_exec($handle);
        if ($body === false) {
            throw new RuntimeException('cURL 请求失败：' . curl_error($handle));
        }

        $responseCookies = [];
        $cookieList = curl_getinfo($handle, CURLINFO_COOKIELIST);
        if (is_array($cookieList)) {
            foreach ($cookieList as $cookieLine) {
                $parts = explode("\t", $cookieLine);
                if (count($parts) >= 7) {
                    $responseCookies[$parts[5]] = $parts[6];
                }
            }
        }

        return [
            'body' => $body,
            'status' => (int) curl_getinfo($handle, CURLINFO_HTTP_CODE),
            'cookies' => $responseCookies,
        ];
    } finally {
        curl_close($handle);
    }
}

function response_data($error_no='',$error_code='',$data=[],$message=''){
    if (is_array($error_no)&&array_key_exists('error_no',$error_no)&&array_key_exists('error_code',$error_no)){
        return array_transform_Key($error_no);
    }
    return json(array_transform_Key(compact('error_no','error_code','data','message')));
}

 //驼峰命名转下划线命名
	function camelcase_to_underscore($str='')
	{
		if (!preg_match("/^[a-z]+([A-Z][a-z]+)+$/",$str)){
			return $str;
		}
		return preg_replace_callback("/[A-Z][a-z]+/",function($m){
			
			return '_'.strtolower($m[0]);
		},$str);
	}

//下划线命名到驼峰命名
	function underscore_to_camelcase($str='')
	{
		if (!preg_match("/^[a-z]+(_[a-z]+)+$/",$str)){
			return $str;
		}
		return preg_replace_callback("/_[a-z]+/",function($m){
				return ucfirst(substr($m[0],1));
		},$str);
	}
//转变表单数据键名
function array_transform_Key($arr=[],$to='camelcase')
{
    if (!is_array($arr)){
        return [];
    }
    $function=$to=='camelcase'?'underscore_to_camelcase':'camelcase_to_underscore';
    $transfrom_arr=[];
    foreach ($arr as $key=>$value){
        $transfrom_key=$function($key);
        if (is_array($value)){
            $value=array_transform_Key($value,$to);
        }
        $transfrom_arr[$transfrom_key]=$value;
    }
    return $transfrom_arr;
}

function get_browser_name() {
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
    
    if (stripos($ua, 'Chrome') !== false) return 'chrome';
    if (stripos($ua, 'Firefox') !== false) return 'firefox';
    if (stripos($ua, 'Safari') !== false) return 'safari';
    if (stripos($ua, 'MSIE') !== false || stripos($ua, 'trident') !== false) return 'ie';
    if (stripos($ua, 'Opera') !== false || stripos($ua, 'opr') !== false) return 'opera';
    if (stripos($ua, 'MicroMessenger') !== false) return 'micromessenger';
    
    return 'other';
}


function get_device() {
    $agent = strtolower($_SERVER['HTTP_USER_AGENT']);
    
    if (strpos($agent, 'iphone') !== false || strpos($agent, 'ipad') !== false || strpos($agent, 'ipod') !== false) {
        return 'ios';
    }
    
    if (strpos($agent, 'android') !== false) {
        return 'android';
    }
    
    return 'other';
}

function get_ip() {
	static $ip = '';
	if (isset($_SERVER['REMOTE_ADDR'])) {
		$ip = $_SERVER['REMOTE_ADDR'];
	}
	if (isset($_SERVER['HTTP_CDN_SRC_IP'])) {
		$ip = $_SERVER['HTTP_CDN_SRC_IP'];
	} elseif (isset($_SERVER['HTTP_CLIENT_IP'])) {
		$ip = $_SERVER['HTTP_CLIENT_IP'];
	} elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR']) && preg_match_all('#\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}#s', $_SERVER['HTTP_X_FORWARDED_FOR'], $matches)) {
		foreach ($matches[0] as $xip) {
			if (!preg_match('#^(10|172\.16|192\.168)\.#', $xip)) {
				$ip = $xip;
				break;
			}
		}
	}
	if (preg_match('/^([0-9]{1,3}\.){3}[0-9]{1,3}$/', $ip)) {
		return $ip;
	} else {
		return '127.0.0.1';
	}
}