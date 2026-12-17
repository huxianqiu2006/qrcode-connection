<template>
<div class="container-main-box-body" :style="{visibility:(visibility?'':'hidden')}">
<el-form label-width="160px">
<el-form-item label="小程序版本">
		{{version}}<el-button class="mg-l-20" type="primary"  size="mini" @click="uploadMiniProgram('miniProgram')">上传小程序包</el-button>
</el-form-item>
<el-form-item label=" " label-width="160px">
	<el-row type="flex">
		<el-col :span="24">
			<el-row type="flex" v-for="(item,index) in logs">
				<el-col :span="24">{{item.username}}于{{item.createTime | fmtTime('yyyy-MM-dd hh:mm:ss')}}上传了{{item.version}}版本</el-col>
			</el-row>
		</el-col>
	</el-row>
</el-form-item>
</el-form>
</div>
</template>
<script type="text/javascript">
import UploadFile from  '../components/UploadFile'
  export default {
  components:{UploadFile},
  name: 'index',
  data(){
    var arrEmpty=function(rule, value, callback){
        if (Object.prototype.toString.call(value)!='[object Array]'){
           callback(new Error('数据格式不对'));
        }else if(value.length==0){
           callback(new Error('请填写此项'));
        }else{
           callback();
        }
    }
    return {
	  version:'',
	  isShowUpdateInfo:0,
	  stepName:'',
	  file:'',
	  page:1,
	  currFile:'',
	  total:0,
	  position:0,
	  start:0,
	  currVersion:'',
	  miniProgram:{appid:'',privateKey:''},
	  logs:[]
    }
  },
  computed:{
    siteInfo:function(){return this.$store.state.siteInfo},
    setting:function(){return this.$store.state.setting},
    config:function(){return this.$store.state.config},
  },
  watch:{},
  created:function(to,from,next){
  },
  mounted:function(){
  },
  methods:{
	closeUpdateInfo:function(){
		this.isShowUpdateInfo=0
		this.total=0;
		this.position=0
		this.currFile='',
		this.start=0,
		this.stepName='',
		clearTimeout(this.timeOut),
		this.timeOut=0
	},
	showUpdateInfo:function(){
		this.isShowUpdateInfo=1
		this.createUpdateFileList();
	},
	createUpdateFileList:function(){
		let vm=this,param={};
		param.version=vm.latestVersion
		vm.stepName='正在对比文件';
		vm.http('post','miniprogram.createupdatefilelist',param).then(res=>{
			if (res.errno!=0){
				vm.$message.error(res.message)
				vm.isShowUpdateInfo=0;
				return;
			}
			if (res.errcode=='download complete'){
				vm.upgradeDataBase();
				return;
			}
			vm.total=res.total
			if (res.start){
				vm.start=res.start
			}
			vm.download();
		})
	},
	download:function(){
		let vm=this,param={};
		vm.stepName='正在更新文件';
		param.start=vm.start;
		param.version=vm.latestVersion
		vm.http('post','miniprogram.download',param).then(res=>{
		   if (res.errno!=0){
			   if (res.errcode=='download fail'){
				   vm.downloadFail=1;
				   vm.$message.error(res.message)
				   vm.isShowUpdateInfo=0;
				   clearTimeout(vm.timeOut)
				   return;
			   }else{
				   vm.$message.error(res.message)
				   vm.isShowUpdateInfo=0;
				   clearTimeout(vm.timeOut)
				   return;
			   }
		   }
		   if (res.errcode=='continue download'){
		   		vm.start=res.start;
			    vm.download();
		   }
		   if (res.errcode=='download complete'){
			    clearTimeout(vm.timeOut)
			    vm.upgradeDataBase();
		   }
		})
		if (!vm.timeOut){
			vm.timeOut=setTimeout(function(){
				vm.getCurrFile()
			},1000)
		}
	},
	getCurrFile:function(){
		let vm=this,param={};
		param.version=vm.latestVersion;
		vm.http('post','miniprogram.getcurrfile',param).then(res=>{
		   vm.currFile=res.currFile;
		   vm.position=res.position
		})
		vm.timeOut=setTimeout(function(){
			vm.getCurrFile()
		},1000)
	},
	upgradeDataBase:function(){
		let vm=this,param={};
		vm.stepName='正在更新数据库';
		param.version=vm.latestVersion;
		vm.http('post','miniprogram.updatedatabase',param).then(res=>{
		   vm.stepName='更新成功';
		   vm.$message({
		     type: 'success',
		     message: res.message
		   }); 
		   vm.isShowUpdateInfo=0;
		   vm.http('post','miniprogram.main').then(res=>{
				vm.latestVersion=res.latestVersion;
				vm.currVersion=res.currVersion
		   })
		})
	},
	uploadMiniProgram:function(formName){
		let vm=this,param={};
		vm.$confirm('上传大约需要2分钟时间，是否确定上传?', '提示', {
		  confirmButtonText: '确定',
		  cancelButtonText: '取消',
		  type: 'warning'
		}).then(res=>{
			param.appId=vm.miniProgram.appId,param.privateKey=vm.miniProgram.privateKey,param.version=vm.version,param.appRootUrl=vm.siteInfo.appRootUrl;
			vm.fullLoading = this.$loading({
			  lock: true,
			  text: '正在上传小程序',
			  background:'rgba(0,0,0,0.1)'
			});
			vm.http.post('https://update.lekehongbao.cn:3001/api/upload_miniprogram',param).then(res=>{
				res=eval('('+res+')');
			   vm.fullLoading.close();
			   if (res.errno!=0){
				   vm.$message.error(res.message)
				   return;
			   }
			   param={};
			   param.version=vm.version;
			   vm.$message({
				   type:'success',
				   message:res.message,
			   })
			   vm.http.post('miniprogram/savelog',param).then(res=>{
				  if (res.errNo!=0){
					  vm.$message.error(res.message)
					  return;
				  }
				  vm.http.post('miniprogram').then(res=>{
					vm.version=res.version;
					vm.logs=res.logs;
					vm.miniProgram=Object.assign({},vm.miniProgram,vm.setting)
				  })
			   })
			})
		})
	}
  },
  beforeRouteLeave :function(to,from,next){
    let vm=this
    vm.$store.commit('saveLoading',true);
    vm.$nextTick(function(){setTimeout(function(){next(true)},300)})
  },
  beforeRouteEnter:function(to,from,next){
	let vm=this
    next(function(vm){
		vm.http.post('miniprogram').then(res=>{
			vm.version=res.version;
			vm.logs=res.logs;
			vm.miniProgram=Object.assign({},vm.miniProgram,vm.setting)
			vm.$nextTick(function(){
			  vm.visibility=1;
			  vm.$store.commit('saveLoading',false)
			})
		})
    })
  }
}
</script>
<style scoped>
.el-form-item__top /deep/ .el-form-item__label{vertical-align:top;}
</style>