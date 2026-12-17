var func={}
func.setCookie=function(name,value,days=30)
{
var exp = new Date();
exp.setTime(exp.getTime() + days*24*60*60*1000);
document.cookie = name + "="+ escape (value) + ";expires=" + exp.toGMTString();
}
func.getCookie=function(name)
{
    var arr,reg=new RegExp("(^| )"+name+"=([^;]*)(;|$)");
    if(arr=document.cookie.match(reg))
        return unescape(arr[2]);
    else
        return null;
}
func.clone=function(val){
	 return JSON.parse(JSON.stringify(val));
}
func.extend = (function() {
    var isObjFunc = function(name) {
        var toString = Object.prototype.toString
        return function() {
            return toString.call(arguments[0]) === '[object ' + name + ']'
        } 
    }
    var isObject = isObjFunc('Object'),
        isArray = isObjFunc('Array'),
        isBoolean = isObjFunc('Boolean')
    return function extend() {
        var index = 0,isDeep = false,obj,copy,destination,source,i
        if(isBoolean(arguments[0])) {
            index = 1
            isDeep = arguments[0]
        }
        //console.log(arguments)
        for(i = arguments.length - 1;i>index;i--) {
            destination = arguments[i - 1]
            source = arguments[i];
            if(isObject(source) || isArray(source)) {
                for(var property in source) {
                    obj = source[property]
                    if(isDeep && ( isObject(obj) || isArray(obj) ) ) {
                        copy = isObject(obj) ? {} : []
                        var extended = extend(isDeep,copy,obj)
                        destination[property] = extended 
                    }else {
                        destination[property] = source[property]
                    }
                }
            } else {
                destination = source
            }
        }
        return destination
    }
})()
func.type=function(value){
    switch (Object.prototype.toString.call(value)){
       case '[object String]':
       return 'string';
       break;
       case '[object Object]':
       return 'object';
       break;
       case '[object Array]':
       return 'array';
       break;
       case '[object Number]':
       return 'number';
       break;
       case '[object Function]':
       return 'function';
       break;
       case '[object Date]':
       return 'date';
       break;
       case '[object Undefined]':
       return 'undefined';
       break;
       case '[object Null]':
       return 'null';
       break;
    }
}

func.toFixed=function(value,length=2){
       if (value===undefined){
          return;
       }
       var carry = 0; //存放进位标志
       var num,multiple; //num为原浮点数放大multiple倍后的数，multiple为10的length次方
       var str = value + ''; //将调用该方法的数字转为字符串
       var dot = str.indexOf("."); //找到小数点的位置
         if (dot!=-1){
           if(str.slice(dot+length+1,dot+length+2)>=5) carry=1; //找到要进行舍入的数的位置，手动判断是否大于等于5，满足条件进位标志置为1
           multiple = Math.pow(10,length); //设置浮点数要扩大的倍数
           var val=str.slice(0,dot+length+1);
           num = Math.round(val *multiple) + carry; //去掉舍入位后的所有数，然后加上我们的手动进位数
           var result = num/multiple + ''; //将进位后的整数再缩小为原浮点数
         }else{
           var result=str
         }
       /*
       * 处理进位后无小数
       */
       var resultDot=result.indexOf('.')
       if (length>0){
         if(resultDot < 0){
            result+='.';
            for(var i = 0; i < length; i++){
             result += '0';
            }
         }else{
           var len = result.length - (resultDot+1);
           for(var i = 0; i < length-len; i++){
             result += '0';
           }
         }
       }
       /*
       * 处理多次进位
       */
       return result;
}

func.round=function(value,length=2){
       if (value===undefined){
          return;
       }
       var multiple = Math.pow(10,length);
       var num = Math.round(value *multiple);
       return num/multiple; 
}
func.getDatetime=function(type='yyyy-MM-dd hh:mm:ss'){
  var month,day,hour,minute,second,dateObj=new Date();
  if (type=='yyyy-MM-dd'){
     month=('0'+(dateObj.getMonth()+1)).substr(-2);
     day=('0'+dateObj.getDate()).substr(-2);
     return dateObj.getFullYear()+'-'+month+'-'+day
  }
  if (type=='yyyy-MM-dd hh:mm:ss'){
     month=('0'+(dateObj.getMonth()+1)).substr(-2);
     day=('0'+dateObj.getDate()).substr(-2);
     hour=('0'+dateObj.getHours()).substr(-2);
     minute=('0'+dateObj.getMinutes()).substr(-2);
     second=('0'+dateObj.getSeconds()).substr(-2);
     return dateObj.getFullYear()+'-'+month+'-'+day+' '+hour+'-'+minute+'-'+second
  }
}
func.error=function(errno=-1,message='未定义错误',params={}){
  var result={errno,message}
  if (func.type(params)=='object'){
      for (var k in params){
          result[k]=params[k]
      }
  }
  return result;
}
func.dateAdd=function(date='',day=''){
  if (!date){
    return func.error(-1,'请输入日期');
  }
  let timeStamp=new Date(date).getTime();
  let destTimeStamp=timeStamp+day*3600*24*1000;
  let destDate=new Date(destTimeStamp);
  let destMonth=('0'+(destDate.getMonth()+1)).substr(-2);
  let destDay=('0'+destDate.getDate()).substr(-2);
  return destDate.getFullYear()+'-'+destMonth+'-'+destDay
}
func.fmtTime=function(timetamp='',format='yyyy-MM-dd hh:mm:ss'){
  if(!format){
    format='yyyy-MM-dd hh:mm:ss';
  }
  timetamp = parseInt(timetamp*1000);
  var realDate = new Date(timetamp);
  function timeFormat(num){
    return num<10?'0'+num:num;
  }
  var date=[
    ["M+",timeFormat(realDate.getMonth()+1)],
    ["d+",timeFormat(realDate.getDate())],
    ["h+",timeFormat(realDate.getHours())],
    ["m+",timeFormat(realDate.getMinutes())],
    ["s+",timeFormat(realDate.getSeconds())],
    ["q+",timeFormat(realDate.getMonth()+3)/3],
    ["S+",realDate.getMilliseconds()],
  ];
  var regYear = new RegExp("(y+)","i");
  var reg1 = regYear.exec(format);
  if(reg1){
    format = format.replace(reg1[1],(realDate.getFullYear()+'').slice(4 - reg1[1].length));
  }
  for(var i=0;i<date.length;i++)
  {
    var k =date[i][0];
    var v = date[i][1];
    var reg2 = new RegExp("(" + k + ")").exec(format);
    if(reg2){
      format = format.replace(reg2[1],reg2[1].length==1?v:("00"+v).slice((""+v).length));
    }
  }
  return format;
}
func.mtRand=function(minNum,maxNum){ 
    switch(arguments.length){ 
        case 1: 
            return parseInt(Math.random()*minNum+1,10); 
        break; 
        case 2: 
            return parseInt(Math.random()*(maxNum-minNum+1)+minNum,10); 
        break; 
            default: 
                return 0; 
            break; 
    } 
} 


func.methodInRolePermission=function(path,rolePermission){
  return rolePermission.find(item=>{
    if (path==item.path){
      return true;
    }
    let rightSymbol=item['path'].lastIndexOf('.');
    let prePermissionItem=item['path'].substr(0,rightSymbol);
    let lastPermissionItem=item['path'].substr(rightSymbol+1);
    rightSymbol=path.lastIndexOf('.');
    let prePathItem=path.substr(0,rightSymbol);
    let lastPathItem=path.substr(rightSymbol+1);
    if (prePermissionItem==prePathItem){
      if (lastPermissionItem=='all'){
        return true;
      }
      //console.log(lastPathItem,lastPermissionItem)
      if (lastPathItem=='main'&&['update','delete'].find(item=>item==lastPermissionItem)){
        return true;
      }
      if (lastPathItem!='delete'&&lastPermissionItem=='update'){
        return true;
      }
    }
	let pathItems=path.split('.');let permissionItems=item['path'].split('.');
	if (pathItems.length==5&&permissionItems.length==4){
		if (pathItems[0]+'.'+pathItems[1]+'.'+pathItems[2]==permissionItems[0]+'.'+permissionItems[1]+'.'+permissionItems[2]){
			if (lastPermissionItem=='all'){
				return true;
			}
			if (lastPathItem=='main'&&['update','delete'].find(item=>item==lastPermissionItem)){
			   // echo 2;
				return true;
			}
			  if (lastPathItem!='delete'&&lastPermissionItem=='update'){
				return true;
			  }
		}
	}
    return false;
  });
}

func.hasPermission=function(permission,rolePermission){
  return permission.find(item=>{
    if (item.children){
      return func.hasPermission(item.children,rolePermission)
    }else{
      if (rolePermission[item.path]){
        return item
      }else
        return false;
    }
  });
}

func.findPermission=function(path,permission){
  let find=false;
  for (var k in permission){
    if (path==permission[k].path){
      find=permission[k];
      break;
    }else{
      if (permission[k].children){
        find=func.findPermission(path,permission[k].children)
        if (find){
          break;
        }
      }
    }
  }
  return find;
}
func.menuChildrenInRolePermission=function(permission,rolePermission){
  return permission.find(item=>{
    let realPath
	if (item.realpath.indexOf('/')===0){
		realPath=item.realpath.substr(1).replaceAll('/','.')
	}else{
		realPath=item.realpath.replaceAll('/','.')
	}
    if (rolePermission.find(item1=>{
			if (item1['path']==realPath){
				return true;
			}
			let rightSymbol=item1['path'].lastIndexOf('.');
			let prePermissionItem=item1['path'].substr(0,rightSymbol);
			let lastPermissionItem=item1['path'].substr(rightSymbol+1);
			rightSymbol=realPath.lastIndexOf('.');
			let prePathItem=realPath.substr(0,rightSymbol);
			let lastPathItem=realPath.substr(rightSymbol+1);
			if (prePermissionItem==prePathItem){
				if (lastPermissionItem=='all'){
					return true;
				}
				if (lastPathItem=='main'&&['update','delete'].find(item=>item==lastPermissionItem)){
					return true;
				}
				if (lastPathItem=='detail'&&lastPermissionItem=='main'){
					return true;
				}
				if (lastPathItem!='delete'&&lastPermissionItem=='update'){
					return true;
				}
			}
		})){
      return true
    }
    if (item.sonmenus){
      return func.menuChildrenInRolePermission(item.sonmenus,rolePermission)
    }
    return false;
  });
}
func.hasAllPermission=function(permission,rolePermission){
  let $res=permission.every(item=>{
    if (item.children){
      return func.hasAllPermission(item.children,rolePermission)
    }else{
      if (rolePermission[item.path]){
        return item
      }else
        return false;
    }
  });
  if (permission[0].path=='index.*'){
    console.log(permission,rolePermission,$res)
  }
  return $res;
}
func.clone=function(obj){
	return JSON.parse(JSON.stringify(obj))
}
func.isInteger=function isInteger(obj) {
 return (obj | 0) === obj
}
func.random=function(num){
	if (!func.isInteger(num)||num<1){return false}
	return Math.floor(Math.random()*(Math.pow(10,num)-Math.pow(10,num-1))+Math.pow(10,(num-1))).toString()
}
func.compareVersion=function(v1, v2) {
  v1 = v1.split('.')
  v2 = v2.split('.')
  const len = Math.max(v1.length, v2.length)
  while (v1.length < len) {
    v1.push('0')
  }
  while (v2.length < len) {
    v2.push('0')
  }
  for (let i = 0; i < len; i++) {
    const num1 = parseInt(v1[i])
    const num2 = parseInt(v2[i])
    if (num1 > num2) {
      return 1
    } else if (num1 < num2) {
      return -1
    }
  }
  return 0
}
func.toUnderscore=function ($str){
    return $str.replace(/([A-Z]+)/g, function(s1, s2,offset) {
         if (offset==0){
            return s1.toLowerCase();
         }else{
            return '_'+s1.toLowerCase();
         }
    })
}
func.convertDataType=function($json){
	if (func.type($json)=='object'||func.type($json)=='array'){
		$json=func.clone($json);
		for (var k in $json) {
			if (func.type($json[k])=='object'||func.type($json[k])=='array') {
				$json[k] = func.convertDataType($json[k]);
			} else {
				if (func.type($json[k])=='number'||func.type($json[k])=='string') {
					if ($json[k].toString().length==1||($json[k].toString().substring(0,1)==='-'||$json[k].toString().substring(0,1)>0||$json[k].toString().substring(0,1)==0&&$json[k].toString().substring(1,1)=='.')){
						if (/\.+/.test($json[k])) {
							$json[k] = parseFloat($json[k]);
						} else {
							if ($json[k].toString().length<=10){
								$json[k] = parseInt($json[k]);
							}
						}
					}
				} else if ($json[k] === 'true') {
					$json[k] = true;
				} else if ($json[k] === 'false') {
					$json[k] = false;
				}
			}
		}
	}else{
		if (func.type($json)=='number'||func.type($json)=='string') {
			if ($json.toString().length==1||($json.toString().substring(0,1)==='-'||$json.toString().substring(0,1)>0||$json.toString().substring(0,1)==0&&$json.toString().substring(1,1)=='.')){
				if (/\.+/.test($json)) {
					$json = parseFloat($json);
				} else {
					if ($json.toString().length<=10){
						$json = parseInt($json);
					}
				}
			}
		} else if ($json === 'true') {
			$json = true;
		} else if ($json === 'false') {
			$json = false;
		}
	}
	return $json;
}
func.jsonToFormData=function(jsonObj) {
    const formData = new FormData();
    // 递归处理嵌套对象
    const appendToFormData = (data, parentKey = '') => {
        if (data && typeof data === 'object' && !(data instanceof File)) {
            Object.keys(data).forEach(key => {
                const currentKey = parentKey ? `${parentKey}[${key}]` : key;
                if (data[key] instanceof File) {
                    formData.append(currentKey, data[key]);
                } else if (Array.isArray(data[key])) {
                    data[key].forEach((item, index) => {
                        const arrayKey = `${currentKey}[${index}]`;
                        appendToFormData(item, arrayKey);
                    });
                } else if (typeof data[key] === 'object' && data[key] !== null) {
                    appendToFormData(data[key], currentKey);
                } else {
                    formData.append(currentKey, data[key]);
                }
            });
        } else {
            formData.append(parentKey, data);
        }
    };
    appendToFormData(jsonObj);
    return formData;
}
export default func;
