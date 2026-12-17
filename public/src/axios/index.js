import Vue from 'vue';
import axios from 'axios'; // 引入axios
import qs from 'qs'; //
import router from '../router/'
import store from '../store/';
import func from '../static/js/function';

 //
if (process.env.NODE_ENV == 'development') {    
    axios.defaults.headers.post['Access-Control-Allow-Origin'] = 'http://thinkphp-6.test:88';
}
axios.defaults.baseURL = process.env.API_HOST;
axios.defaults.withCredentials=true;
axios.defaults.timeout = 10000;
axios.defaults.headers.post['Content-Type'] = 'application/x-www-form-urlencoded;charset=UTF-8';
axios.defaults.headers.post["Access-Control-Allow-Headers"] = "Content-Type"
axios.defaults.headers.post["Access-Control-Allow-Methods"] = "GET,DELETE,PUT,POST,OPTIONS"
axios.defaults.headers.post["X-Requested-With"] = "XMLHttpRequest"
axios.defaults.timeout = 300000;
// 先导入vuex,因为我们要使用到里面的状态对象
// vuex的路径根据自己的路径去写
// 请求拦截器const service = 
axios.defaults.headers.post['Cache-Control'] ='no-cache'
let prePostUrl,prePostDataStr,prePostTime,postTime,requestConfig,strRes;
axios.interceptors.request.use((config) => {
    //在发送请求之前做某件事
	//requestConfig=JSON.parse(JSON.stringify(config))
    if(config.method  === 'post'){
		postTime=(new Date).getTime()
		if (prePostUrl&&config.url==prePostUrl&&prePostDataStr==qs.stringify(config.data)&&(postTime-prePostTime<1000)){
			window.vm.$message({type:'error',message:'请勿短时间内重复提交'})
			return Promise.reject({errorNo:1,message:'请求被拦截'});;
		}
		store.commit('saveToken','');
        if (config.data&&!config.data.noformat){
            if (axios.defaults.headers.post['Content-Type']!='multipart/form-data'){
				for(var k in config.data){
					if (Object.prototype.toString.call(config.data[k])=='[object Object]'){
						for(var kk in config.data[k]){
							if (!config.data[k][kk]){
								//delete config.data[k][kk];
							}
						}
					}
					if (!config.data[k]){
						//delete config.data[k];
					}
				}
            }
        }
		if (config.data instanceof FormData){
			config.data.append('_csrf-backend',store.state.token);
		}else{
			if (Object.prototype.toString.call(config.data)=='[object Object]'){
				config.data['_csrf-backend']=store.state.token;
			}else{
				config.data={'_csrf-backend':store.state.token}
			}
		}
    }
    return config;
},(error) =>{
    return Promise.reject(error);
});
let cancel;
//返回状态判断(添加响应拦截器)
axios.interceptors.response.use((res) =>{
    if (res.data.errorNo==2&&res.data.errorCode=='no login'){
        window.vm.$message({
            type: 'error',
            message:res.data.message,
            duration:1000,
            onClose:function(){
				router.push({path:'/login'})
            }
        })
		cancel=1;
		return res;
    }
	store.commit('saveToken',res.data.token);
	if (res.data.errorNo==3&&res.data.errorCode=='no permission'){
	    window.vm.$message({
	        type: 'error',
	        message:res.data.message,
	        duration:1000,
	        onClose:function(){
				router.go(-1)
	        }
	    })
		cancel=1
		return res;
	}
	cancel=0;
	return res;
}, (error) => {
	if (error.response.data.hasOwnProperty('code')){
		window.vm.errorData=error.response.data;
		window.vm.errorDialogVisible=true;
	}
    return Promise.reject(error);
});
let http={
    post:function(route,params,contentType){
        var url="";
		if (route.indexOf('http')==-1){
			url='index.php?r='+route
			if (process.env.NODE_ENV=='development'){
				url=(window.location.protocol+'//'+window.location.host+'/').replace(':88','')+'index.php?s='+route
			}
		}else{
			url=route
		}
        if (contentType){
            axios.defaults.headers.post['Content-Type'] = contentType
        }
        console.log(axios.defaults.headers)
        return new Promise((resolve,reject) => {
            axios.post(url, params).then(response=> {
				    if (cancel){
						console.log('cancel',response)
						return;
					}
                    const resp=response.data;
                    // if (resp.hasOwnProperty('errorNo')&&resp.errorNo!=0){
                    // 	window.vm.$message({
				    //         type: 'error',
				    //         message:resp.message,
				    //         duration:2000,
				    //     })
				    //     reject(resp)
				    //     return;
                    // }
                    resolve(resp)
                    axios.defaults.headers.post['Content-Type'] = 'application/x-www-form-urlencoded;charset=UTF-8';
                }).catch(response=>reject(response))
        })
    },
    get:function(route,params,contentType){
        var url="";
		if (route.indexOf('http')==-1){
			url='index.php?r='+route
			if (process.env.NODE_ENV=='development'){
				url=(window.location.protocol+'//'+window.location.host+'/').replace(':88','')+'index.php?s='+route
			}
		}else{
			url=route
		}
		if (params){
			for(var v in params){
				if (params[v]){
					url += '&'+v+'='+params[v];
				}
			}
		}
        return new Promise((resolve, reject) => {
            axios.get(url).then(response => {
					if (cancel){
						console.log('cancel',response)
						return;
					}
                    const resp=response.data;
                    // if (resp.hasOwnProperty('errorNo')&&resp.errorNo!=0){
                    // 	window.vm.$message({
				    //         type: 'error',
				    //         message:resp.message,
				    //         duration:2000,
				    //     })
				    //     reject(resp)
				    //     return ;
                    // }
                    resolve(resp)
                }).catch(response=>reject(response))
        })
    }
}
export default http