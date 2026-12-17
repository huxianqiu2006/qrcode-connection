<template>
<div class="container-main-box-body has-form">
<el-tabs v-model="type" type="border-card">
	<el-tab-pane label="微信支付" name="wechatPay">
		  <el-form ref="wechatPay" label-width="180px" :model="wechatPay" :rules="!setting?wechatPayInsertRules:wechatPayUpdateRules">
		  	<el-form-item label="红包支付方式" prop="type">
			     <el-radio-group v-model="wechatPay.type">
			       <el-radio :label="item.id" v-for="(item,index) in config.wechatPayTypes">{{item.name}}</el-radio>
			     </el-radio-group>
		  	</el-form-item>
			<el-form-item label="商户号" prop="mchId">
				<el-input name="mchId" v-model="wechatPay.mchId" size="small" placeholder="请填写"></el-input>
			</el-form-item>
			<el-form-item label="微信支付api证书序列号" prop="serialNumber">
				<el-input name="serialNumber" v-model="wechatPay.serialNumber" size="small" placeholder="请填写"></el-input>
			</el-form-item>
			<el-form-item label="微信支付apiv2密钥" prop="apiVTwoSecret">
				<el-input name="apiVTwoSecret" v-model="wechatPay.apiVTwoSecret" size="small" placeholder="请填写"></el-input>
				<el-tag v-if="wechatPaySaveStatuss.apiVTwoSecret" type="success" size="small">已保存</el-tag>
			</el-form-item>
			<el-form-item label="微信支付api证书(apiclient_cert)" prop="apiClientCert">
				<el-input name="name" :rows="10" type="textarea" v-model="wechatPay.apiClientCert" size="small" placeholder="请填写"></el-input>
				<el-tag v-if="wechatPaySaveStatuss.apiClientCert" type="success" size="small">已保存</el-tag>
			</el-form-item>
			<el-form-item label="微信支付api私钥(apiclient_key)" prop="apiClientKey">
				<el-input name="name" :rows="10" type="textarea" v-model="wechatPay.apiClientKey" size="small" placeholder="请填写"></el-input>
				<el-tag v-if="wechatPaySaveStatuss.apiClientKey" type="success" size="small">已保存</el-tag>
			</el-form-item>
			<el-form-item label="微信支付apiv3密钥" prop="apiVThreeSecret">
				<el-input name="apiVThreeSecret" v-model="wechatPay.apiVThreeSecret" size="small" placeholder="请填写"></el-input>
				<el-tag v-if="wechatPaySaveStatuss.apiVThreeSecret" type="success" size="small">已保存</el-tag>
			</el-form-item>
			<el-form-item label="微信支付平台证书" prop="platformCert">
				<el-input name="platformCert" :rows="10" type="textarea" v-model="wechatPay.platformCert" size="small" placeholder="请填写"></el-input>
				<el-tag v-if="wechatPaySaveStatuss.platformCert" type="success" size="small">已保存</el-tag>
			</el-form-item>
			<el-form-item label-width="0" style="text-align: center;">
				  <el-button type="primary" @click="submitForm('wechatPay')">保存</el-button>
				  <el-button type="default" @click="cancelForm()" class="mg-l-50">返回</el-button>
			</el-form-item>
		  </el-form>
	</el-tab-pane>
</el-tabs>
</div>
</template>
<script>
import UploadFile from  '../../components/UploadFile';
  export default {
      name:'Edit',
      data() {
	var vm=this;
      var data={
		  setting:null,
		   type:'wechatPay',
		   wechatPay:{},
		   wechatPayInsertRules:{
			   type:[{ required: true, message: '请填写该项', trigger: 'blur' }],
			   mchId:[{ required: true, message: '请填写该项', trigger: 'blur' }],
			   serialNumber:[{ required: true,  message: '请填写该项', trigger: 'blur' }],
			   apiVTwoSecret:[{ required: true,message: '请填写该项', trigger: 'blur' }],
			   apiClientCert:[{ required: true, message: '请填写该项', trigger: 'blur' }],
			   apiClientKey:[{ required: true, message: '请填写该项', trigger: 'blur' }],
		   },
		   wechatPayUpdateRules:{
			   type:[{ required: true, message: '请填写该项', trigger: 'blur' }],
			   mchId:[{ required: true, message: '请填写该项', trigger: 'blur' }],
			   serialNumber:[{ required: true,  message: '请填写该项', trigger: 'blur' }],
		   },
		   wechatPaySaveStatuss:{}
      }
      return data;
  },
  computed:{
    config:function(){return this.$store.state.config},
    setting:function(){return this.$store.state.setting},
    user:function(){return this.$store.state.user},
  },
  watch:{
  },
  methods:{
	  checkSecretField:function(rule, value, callback){
		  if (!this.setting[this.type]){
			  if (!value){
				  callback(new Error(rule.message));
			  }
		  }
		  callback();
	  },
	  submitForm:function(formName){
		  let vm=this,params={},reloadParams={}
		  this.$refs[formName].validate((valid) => {
		  	if (!valid) {
		  		return;
		  	}
			params={type:vm.type,data:vm.wechatPay,account_id:vm.$route.query.id};
		      this.http.post('account/savesetting',params).then(res=>{
		          if (res.errorNo!=0){
		              this.$message({
		              type: 'error',
		              message:res.message
		              })
		  			return;
		          }
		  	      vm.$message({
					  type: 'success',
					  message:res.message
		  	      })
				  reloadParams={id:vm.$route.query.id};
				  vm.http.get('account/setting',reloadParams).then(res=>{
					   if (res.errorNo!=0){
						   vm.$message({
							   type: 'error',
							   message:res.message,
						   })
						   return
					   }
				  if (res.data.setting){
					vm.setting=JSON.parse(JSON.stringify(res.data.setting));
					 for (var k in res.data.setting){
						 vm[k]=res.data.setting[k];
						 vm[k+'SaveStatuss']=res.data.settingSaveStatuss[k];
						 //console.log('wechatPaySaveStatuss'==k+'SaveStatuss')
					 }
				  }
				  })
		      })
		  });
	  }
    //根据传入的值渲染地图及传出经纬度和地名
  },
  beforeRouteLeave :function(to,from,next){
    let vm=this
    vm.$store.commit('saveLoading',true);
    vm.$nextTick(function(){setTimeout(function(){next(true)},300)})
  },
  beforeRouteEnter:function(to,from,next){
    let vm=this,params={}
    next(function(vm){
	   	 params.id=vm.$route.query.id;
	     vm.http.get('account/setting',params).then(res=>{
	   	   if (res.errorNo!=0){
	   		   vm.$message({
	   			   type: 'error',
	   			   message:res.message,
	   		   })
	   		   return
	   	   }
		  if (res.data.setting){
			  vm.setting=JSON.parse(JSON.stringify(res.data.setting));
			 for (var k in res.data.setting){
				 vm[k]=Object.assign({},vm[k],res.data.setting[k]);
				 vm[k+'SaveStatuss']=Object.assign({},vm[k+'SaveStatuss'],res.data.settingSaveStatuss[k]);
				 //console.log('wechatPaySaveStatuss'==k+'SaveStatuss')
			 }
		  }
		   vm.$nextTick(function(){
			   $('.container-main-box-body').css({'visibility':'visible'});
			   vm.$store.commit('saveLoading',false)
		   })
    })
  })
  },
  components:{UploadFile}
  }
  </script>
<style scoped>
.file-list{margin-left: 10px;}
</style>