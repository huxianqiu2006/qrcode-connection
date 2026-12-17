import Vue from 'vue'
import router from './router/'
import store from './store/'
import menu from './menu'
import axios from './axios/'
let http=axios
import vuex from 'vuex'
import $ from 'jquery'
import index from './index.vue'
import ElementUI from 'element-ui';
import func from './static/js/function';
import assert from 'assert';
import installObj from './components/index.js';
import VueCookies from 'vue-cookies';
import './static/css/common.css';
import './static/css/element-ui.css';
import clipboard  from 'clipboard'
import VueCoreVideoPlayer from 'vue-core-video-player'
Vue.use(VueCoreVideoPlayer,{lang:'zh-CN'})
Vue.use(VueCookies);
Vue.use(ElementUI);
Vue.use(installObj);
Vue.prototype.http = http;
Vue.prototype.$=$;
Vue.prototype.menu=menu
Vue.prototype.func=func
Vue.prototype.clipboard=clipboard
Vue.filter('cutName', function(nickName='') {
      var res,middle;
      if (nickName==''){
        return ''
      }
      if (nickName.length==1){
        return nickName[1]
      }
      if (nickName.length==2){
        return nickName[1]+'*'
      }
      res=nickName[0]+'*'+nickName[nickName.length-1];
      return res;
})
Vue.filter('cutStr', function(str,length,hasDot=false) {
    if (length<=0){
        return '';
    }
    if (!str){
        return '';
    }
    str=str.toString();
    var len=0,res='',unicode;
    length=length*2;
    for(var i=0;i<str.length;i++){
        unicode=str.charCodeAt(i)
        if (unicode>=127){
            if (hasDot){
                if (len+2+3>length){
                    break;
                }
            }else{
                if (len+2>length){
                    break;
                }
            }
            res+=str[i]
            len+=2
        }else{
            if (hasDot){
                if (len+1+3>length){
                    break;
                }
            }else{
                if (len+1>length){
                    break;
                }
            }
            res+=str[i]
            len+=1
        }
    }
    if (hasDot){
        res+='...';
    }
    return res;
})
Vue.filter('getPlusOrMinusValue',function(input){
        var reg=/^\$price(\+|\-)(([0-9]|\.)+)$/,res;
        res=reg.exec(input)
        if (!res)return 0;
        return parseFloat(res[1]+res[2])
})
Vue.filter('timeLength', function (input) {
    input=parseInt(input);
    var timeStamp,timeLength;
    timeStamp=parseInt(new Date().getTime().toString().substr(0,10));
    if (timeStamp-input<60){
        timeLength="刚刚"
    }else{
        timeLength=(timeStamp-input)%60+'分钟前';
    }
    return timeLength
})
Vue.filter('inArray', function (input,arr) {
    if (Object.prototype.toString.call(input)!='[object Array]'){
        return false;
    }
    return arr.findIndex(item=>{ return input==item})!==-1
})
Vue.filter('findNameById', function (input,arr) {
    const index=arr.findIndex(item=>{return input==item.id})
    if (index==-1){return -1}
    return arr[index].name
})
Vue.filter('formatDateTime', function (input,format) {
        input=new Date(parseInt(input+'000'))
        var o = {
                    "M+" : input.getMonth()+1, //month
                    "d+" : input.getDate(), //day
                    "h+" : input.getHours(), //hour
                    "m+" : input.getMinutes(), //minute
                    "s+" : input.getSeconds(), //second
                    "q+" : Math.floor((input.getMonth()+3)/3), //quarter
                    "S" : input.getMilliseconds() //millisecond
        }
        if(/(y+)/.test(format)) format=format.replace(RegExp.$1,(input.getFullYear()+"").substr(4- RegExp.$1.length));
        for(var k in o)if(new RegExp("("+ k +")").test(format))
        format = format.replace(RegExp.$1,
        RegExp.$1.length==1? o[k] :
        ("00"+ o[k]).substr((""+ o[k]).length));
        return format;
})
Vue.filter('parseFloat', function (float) {
    return parseFloat(float);
})
Vue.filter('toFixed', function (value,length=2) {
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
})
Vue.filter('round', function (value,length=2) {
       if (value===undefined){
          return;
       }
       var multiple = Math.pow(10,length);
       var num = Math.round(value *multiple);
       return num/multiple; 
})
Vue.filter('bankerToFixed', function (value,length=2) {
       var carry = 0; //存放进位标志
       var num,multiple; //num为原浮点数放大multiple倍后的数，multiple为10的length次方
       var str = value + ''; //将调用该方法的数字转为字符串
       var dot = str.indexOf("."); //找到小数点的位置
       if(str.slice(dot+length+1,dot+length+2)>=5) carry=1; //找到要进行舍入的数的位置，手动判断是否大于等于5，满足条件进位标志置为1
       multiple = Math.pow(10,length); //设置浮点数要扩大的倍数
       num = Math.floor(value * multiple) + carry; //去掉舍入位后的所有数，然后加上我们的手动进位数
       var result = num/multiple + ''; //将进位后的整数再缩小为原浮点数
       /*
       * 处理进位后无小数
       */
       dot = result.indexOf(".");
       if(dot < 0){
         result += '.';
         dot = result.indexOf(".");
       }
       /*
       * 处理多次进位
       */
       var len = result.length - (dot+1);
       if(len < length){
         for(var i = 0; i < length - len; i++){
           result += 0;
         }
       }
       return result;
})
Vue.filter('formatCode', function (str) {
		var result='';
		for(var i=0;i<str.toString().length;i=i+4){
			result+=' '+str.slice(i,i+4);
		}
		return result.trim();
})
Vue.mixin({
  data(){
    return {
      visibility:0,
	  popovers:{'disable':[],'delete':[],'delete_0':[],'delete_1':[],'delete_2':[],'delete2':[],'deleteAccount':[],'deleteUser':[],'disableUser':[],'deleteUserAccount':[],'addUserAccount':[],'delete_qrcode_allocation':[]},
	  searchForm:{keyword:''}
    }
  },
  filters:{
  },
  methods: {
	validateNumber:function(rule, value, callback){
			let vm=this
			if (!value){
				callback(new Error(rule.message));
			}else if(value<rule.minimum||value>rule.maxmum){
				callback(new Error(rule.message));
			}else{
				callback();
			}
	},
    cancelForm:function(){
      window.history.go(-1)
    },
	closePopover:function(name,id){
		this.$set(this.popovers[name],id,false);
	},
	routeTo:function(route){
		this.$router.push(route)
	},
	updateThumb:function(thumb,formName,index,attribute){
		this.$set(this[formName],attribute,thumb);
	},
	showSendTestNotice:function(index,type){
	  let vm=this,params={},e=event||window.event,template=vm.templates[index]
	  vm.currIndex=index;
	  vm.$refs['sendTestNotice'].show(type,template)
	},
	  importOfficialTemplate:function(type){
	     var vm=this,platform;
		 this.$confirm('确认导入官方的模版吗?', '提示', {
		           confirmButtonText: '确定',
		           cancelButtonText: '取消',
		         }).then(() => {
		            var param={};
		            param={type}
		            vm.http('post','importofficialtemplate',param).then(res=>{
						if (res.errno!=0){
							vm.$message.error(res.message)
						}else{
							vm.$message.success(res.message)
							if (type=='subscribe'||type=='template'){
								vm.http('post','setting.'+type+'notice.main').then(res=>{
									 vm.templates=Object.assign([],vm.templates,res.templates)
									 vm.total=parseInt(res.total)
								})
							}else{
								if (vm.settings.base.sms.platform==1){
									platform='tencent'
								}else{
									platform='alibaba'
								}
								vm.http('post','setting.sms.template.'+platform+'.main').then(res=>{
									 vm.templates=Object.assign([],vm.templates,res.templates)
									 vm.total=parseInt(res.total)
								})
							}
						}
		            })
		         })
	  },
	  cutStr:function(str,length,hasDot=false) {
		if (length<=0){
			return '';
		}
		if (!str){
			return '';
		}
		str=str.toString();
		var len=0,res='',unicode;
		length=length*2;
		for(var i=0;i<str.length;i++){
			unicode=str.charCodeAt(i)
			if (unicode>=127){
				if (hasDot){
					if (len+2+3>length){
						break;
					}
				}else{
					if (len+2>length){
						break;
					}
				}
				res+=str[i]
				len+=2
			}else{
				if (hasDot){
					if (len+1+3>length){
						break;
					}
				}else{
					if (len+1>length){
						break;
					}
				}
				res+=str[i]
				len+=1
			}
		}
		if (hasDot){
			res+='...';
		}
		return res;
	},
    notEmpty:function(rule, value, callback){
		console.log(value)
        if(JSON.stringify(value)=='{}'){
           callback(new Error('不能为空'));
        }else if(JSON.stringify(value)=='[]'){
           callback(new Error('不能为空'));
        }else if(value==='0'){
           callback(new Error('不能为空'));
        }else if(value===''){
           callback(new Error('不能为空'));
        }else if(value===undefined){
           callback(new Error('不能为空'));
        }else if(value===null){
           callback(new Error('不能为空'));
        }else{
           callback()
        }
    },
	arrObjValidator:function(rule, value, callback){
	   var vm=this;
       if (JSON.stringify(value)=='{}'||JSON.stringify(value)=='[]'){
		   callback(new Error('请选择图标'));
		   return;
	   }
	   for(var k in value){
		   if (value[k].tabName=='userdefine'&&value[k].routeFunction=='route'){
			   if (!value[k].thumb||!value[k].title||!value[k].route){
				   callback(new Error('请完善组件数据第'+(parseInt(k)+1)+'行'));return;
			   }
		   }else if (value[k].tabName=='userdefine'&&value[k].routeFunction=='mobile'){
			   if (!value[k].thumb||!value[k].title||!value[k].mobile){
				   callback(new Error('请完善组件数据第'+(parseInt(k)+1)+'行'));return;
			   }
		   }else if (value[k].tabName=='userdefine'&&value[k].routeFunction=='miniprogram'){
			   if (!value[k].thumb||!value[k].title||!value[k].appId||!value[k].route){
				   callback(new Error('请完善组件数据第'+(parseInt(k)+1)+'行'));return;
			   }
		   }else if (value[k].tabName=='mallpages'){
			   if (value[k].isChild){
				   if (!value[k].thumb||!value[k].child.title||!value[k].child.route){
					   callback(new Error('请完善组件数据第'+(parseInt(k)+1)+'行'));return;
				   }
			   }else{
				   if (!value[k].thumb||!value[k].title||!value[k].route){
				   	   callback(new Error('请完善组件数据第'+(parseInt(k)+1)+'行'))
					   return;
				   }
			   }
		   }else{
			   if (!value[k].thumb||!value[k].title||!value[k].route){
			   		callback(new Error('请完善组件数据第'+(parseInt(k)+1)+'行'))
					return;
			   }
		   }
	   }
	    callback()
    },
	iconType:function(rule, value, callback){
	   var vm=this;
       if (value=='choose'){
		   if (!vm.com.iconChoose){
			   callback(new Error('请选择图标'))
		   }else{
			   callback()
		   }
	   }
	   if (value=='upload'){
		   if (!vm.com.iconUpload){
			   callback(new Error('请上传图标'))
		   }else{
			   callback()
		   }
	   }
    },
	checkMethodPermission(method=''){
		let vm=this;
		if (!method){
			return false;
		}
		if (vm.$store.state.siteInfo.user.type==0){
			return true;
		}
		if (method.indexOf('/')==-1){
			let realPath;
			if (vm.$route.meta.realPath.indexOf('/')===0){
				realPath=vm.$route.meta.realPath.substr(1)
			}else{
				realPath=vm.$route.meta.realPath
			}
			let pos=realPath.lastIndexOf('/');
			let parentPath;
			parentPath=realPath.substr(0,pos).replaceAll('/','.');
			let path=parentPath+'.'+method;
			return vm.func.methodInRolePermission(path,vm.$store.state.siteInfo.user.role.permission);
		}else{
			if (method.substr(0,1)=='/'){
				method=method.substr(1);
			}
			method=method.replaceAll('/','.')
			console.log(method,vm.$store.state.siteInfo.user.role.permission)
			return vm.func.methodInRolePermission(method,vm.$store.state.siteInfo.user.role.permission);
		}
	},
    commisionRateNum:function(rule, value, callback){
      if (value<0||value>100) {
        callback(new Error('请填写0-100以内的数字'))
      } else {
        callback()
      }
    },
    moreThenZero:function(rule, value, callback){
        if (!value){
           callback(new Error('请输入数据'));
        }else if(value<=0){
           callback(new Error('请输入大于0数字'));
        }else{
           callback();
        }
    },
    exportJsonToExcel:function(tName,tHeader,filterVal,jsonData){
      require.ensure([], (require) => {
        const { export_json_to_excel } = require('./excel/Export2Excel');
        const data = this.formatJson(filterVal, jsonData);
        export_json_to_excel(tHeader, data, tName);
      })
    },
    formatJson(filterVal, jsonData) {
      return jsonData.map(v => filterVal.map(j => v[j]))
    },
    bigThenZero:function(rule,value,callback){
        if(value<=0){callback(new Error('请填写大于0的数字'))}else{callback();}
    },
    isJsonEqual:function (input,json) {
      return JSON.stringify(input)==JSON.stringify(json)
    },
    goRoute:function(path){
      this.$router.push({path})
    },
    timeStamp:function(){
      return parseInt(new Date().getTime().toString().substr(0,10));
    },
    isAttachment:function(val){
      return /(topic\/\d{8}?\/)|(images\/global\/)/.test(val)
    },
    isStaticImg:function(val){
      return /.+\..+/.test(val)
    },
    hasHttp:function(url){
      return /^http.+$/g.test(url)
    },
    arrEmpty:function(rule, value, callback){
        if (Object.prototype.toString.call(value)!='[object Array]'){
           callback(new Error('数据格式不对'));
        }else if(value.length==0){
           callback(new Error('请至少填写一项'));
        }else{
           if (value.findIndex(item=>{return !!item})===-1){
               callback(new Error('不能为空'));
           }else{
               callback()
           }
        }
    },
    in2DimensionArray:function(arr,value,key){
        return arr.findIndex(item=>{
			console.log(key,item[key])
            return item[key]==value
        })!==-1
    },
    searchData:function(route,formName){
    	let vm=this
    	if (window.event.currentTarget.name=='search'){
    		 if (!vm[formName].keyword){
	    		 return;
	    	 }
	    	 console.log(route)
	    	 this.routeTo(route+'?keyword='+vm[formName].keyword)
    	}
    	if (window.event.currentTarget.name=='all'){
    		 vm[formName].keyword=''
	    	 this.routeTo(route)
    	}
    },
  },
  computed:{
      routePath(){
        return this.$route.path
      },
      routePaths(){
        var routePaths
        routePaths=this.$route.path.toString().split('/')
        routePaths.shift()
        return routePaths
      },
  }
})
Date.prototype.format = function(fmt)
{ 
　　var o = {
　　　　"M+" : this.getMonth()+1, //月份
　　　　"d+" : this.getDate(), //日
　　　　"h+" : this.getHours()%12 == 0 ? 12 : this.getHours()%12, //小时
　　　　"H+" : this.getHours(), //小时
　　　　"m+" : this.getMinutes(), //分
　　　　"s+" : this.getSeconds(), //秒
　　　　"q+" : Math.floor((this.getMonth()+3)/3), //季度
　　　　"S" : this.getMilliseconds() //毫秒
　　};
　　if(/(y+)/.test(fmt))
　　　　fmt=fmt.replace(RegExp.$1, (this.getFullYear()+"").substr(4 - RegExp.$1.length));
　　for(var k in o)
　　　　if(new RegExp("("+ k +")").test(fmt))
　　fmt = fmt.replace(RegExp.$1, (RegExp.$1.length==1) ? (o[k]) : (("00"+ o[k]).substr((""+ o[k]).length)));
　　return fmt;
}
// 创建一个标志位来跟踪上一个历史记录长度
router.beforeEach( (to, from, next) => {
	(async function(){
		var pms;
		if (to.path=='/error'){
			next(true);
		}
		if (!store.state.config){
				await http.get('site/init').then(res=>{
					store.commit('saveConfig',res.data.config);
					if (res.data.setting){
						store.commit('saveSetting',res.data.setting);
					}
					if  (res.data.siteInfo){
						store.commit('saveSiteInfo',res.data.siteInfo);
					}
					if  (res.data.user){
						store.commit('saveUser',res.data.user);
					}
				}).catch(error=>{
					console.log(error)
					router.push({path:'/error',query:{'response':btoa(unescape(encodeURIComponent(JSON.stringify(error.response.data))))}})
				})
		}
		/*if (to.path.toString().indexOf('/',1)==-1){
			let route=store.state.config.menu.find(item=>item.key==to.path.toString().substring(1));
			if (!route.isPage){
				router.push({path:to.path+'/'+route.children[0].key});
			};
		}*/
		next(true);
	})()
})
router.afterEach(()=>{
	store.commit('saveHistoryLength',window.history.length);
	if (store.state.historyLength!=window.history.length){
		store.commit('savePopState',false);
	}
})
window.addEventListener('popstate', () => {
   store.commit('savePopState',true);
});
//console.log(Vue.prototype.http)
window.vm=new Vue({
	data(){
		return {
        env:process.env.NODE_ENV,
		errorData:null,
		errorDialogVisible:false
		}
    },
	  computed:{
		config:function(){return store.state.config},
		modulesConfig:function(){return store.state.modulesConfig},
		setting:function(){return store.state.setting},
		user:function(){return store.state.user},
	  },
	router,
	store,
	created:function(){
	},
	methods:{},
    render: h => h(index)
}).$mount('#app')