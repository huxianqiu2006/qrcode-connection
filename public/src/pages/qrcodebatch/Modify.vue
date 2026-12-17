<template>
<div class="container-main-box-body has-form">
<el-form ref="data" label-width="220px" :model="data" :rules="rules">
	<el-form-item label="选择账号" prop="account_id" >
		<el-select v-if="user.role_level==config.userRoleAdminLevel" v-model="data.account_id" @change="change('account')" size="small" placeholder="请选择">
		  <el-option v-for="(item,index) in accounts" :label="item.name" :value="item.id"></el-option>
		</el-select>
		<el-select v-else v-model="data.account_id" :disabled="true"  size="small" placeholder="请选择">
		  <el-option :label="account.name" :value="account.id"></el-option>
		</el-select>
	</el-form-item>
	<el-form-item label="选择活动" prop="activity_id" >
		<el-select  v-model="data.activity_id" size="small" placeholder="请选择" @change="change()">
		  <el-option v-for="(item,index) in activitys" :label="item.title" :value="item.id"></el-option>
		</el-select v-else>
	</el-form-item>
	<el-form-item label="库存类型" prop="type">
	     <el-radio-group v-model="data.type" @change="change()">
	       <el-radio :label="item.value" v-for="(item,index) in config.qrcodeDistributeTypes">{{item.name}}</el-radio>
	     </el-radio-group>
	</el-form-item>
	<el-form-item label="起始二维码编号" prop="start_number" >
		<el-input name="start_number" v-model.number="data.start_number" :disabled="true" size="small" placeholder="二维码起始编号"></el-input>
	</el-form-item>
	<el-form-item label="二维码数量" prop="number" >
		<el-input name="number" v-model.number="data.number" size="small" placeholder="二维码数量"></el-input>
	</el-form-item>
	<el-form-item >
		<el-alert v-if="result.errorNo!=0" :title="result.message" type="error"></el-alert>
	</el-form-item>
	<el-row class="form-bottom-fixed-box base-box-shadow" type="flex" justify="center" align="middle">
		  <el-button type="primary" @click="submitForm('data')">保存</el-button>
		  <el-button type="default" @click="cancelForm()" class="mg-l-50">返回</el-button>
	</el-row>
</el-form>
</div>
</template>
<style type="text/css">
.el-checkbox{margin-top: -3px;}
.menu-rootmenu{border-bottom: 1px solid #eee;margin-bottom: 13px;padding-bottom: 13px;}
.menu-rootmenu-name{height:40px;line-height: 40px;}
.menu-rootmenu-name:before{display:inline-block;content:' ';width:3px;height: 12px;border-radius:3px;background:#3054eb;position: relative;top:1px;margin-right:5px;}
.menu-sonmenu.haschildren{display: flex;}
.menu-sonmenu.haschildren .menu-sonmenu-name{display: flex;align-items: center;}
.menu-sonmenu.haschildren .menu-sonmenu-name img{width:12px;height:12px;display: inline-block;vertical-align: middle;margin-left: 5px;}
.menu-sonmenu-name{color: #888;}
.menu-sunmenu{margin-left:20px;}
.menu-sunmenu-name{color:#888;font-size: 14px;}
.menu-permission{margin-left:10px;}
.menu-permission--label:not:first-child{margin-left: 5px;}
</style>
<script>
import UploadFile from  '../../components/UploadFile';
  export default {
      name:'Edit',
      data() {
      var data={
		   result:{},
		   data:{activity_id:'',account_id:'',type:'',start_number:'',number:'',end_number:''},
		   qrcode:[],
		   activitys:[],
		   accounts:[],
		   activity:{},
		   account:{},
		   distribute:{},
		   rules:{
			   name:[{ required: true, message: '请填写该项', trigger: 'blur' }],
			   start_number:[
			   		{ required: true, message: '请填写该项', trigger: 'blur' },
			   		{ type:'number', message: '必须为数字', trigger: 'blur' },
			   		{ validator:vm.validateNumber,minimum:1,maximum:7339040223, message:'二维码数量必须大于0小于7339040224', trigger: 'blur' }
			   ],
			   number:[
				   { required: true, message: '请填写该项', trigger: 'blur' },
				   { type:'number', message: '必须为数字', trigger: 'blur' },
				   { validator:vm.validateNumber,minimum:1,maximum:7339040223, message:'二维码数量必须大于0小于7339040224', trigger: 'blur' }
			   ]
		   }
      }
      return data;
  },
  computed:{
    config:function(){return this.$store.state.config},
    setting:function(){return this.$store.state.setting},
    user:function(){return this.$store.state.user},
  },
  watch:{
	  'data.number':{
	  		  handler:function(newVal,oldVal){
	  			  if (oldVal!==undefined&&newVal!==undefined){
	  				  if (newVal!=oldVal){
	  					 this.data.end_number=newVal+this.data.start_number-1
	  				  }
	  			  }
	  		  },
	  		  immediate:true,
	  }
  },
  methods:{
	change(field){
		let vm=this
		vm.http.get('qrcodebatch/modify',vm.data).then(res=>{
				  vm.result=res;
				  if (res.data.accounts){
					  vm.accounts=res.data.accounts;
				  }
				  if (res.data.account){
				  	  vm.account=res.data.account;
					  vm.data.account_id=vm.account.id;
				  }
				  if (res.data.activitys){
				  	  vm.activitys=res.data.activitys;
				  }
				  if (res.data.activity){
				  	  vm.activity=res.data.activity;
					  vm.data.activity_id=vm.activity.id;
				  }
				  if (res.data.distribute){
				  	  vm.distribute=res.data.distribute;
				  }
				  vm.data.type=res.data.type
				  vm.data.start_number=''
				  if (res.data.qrcode){
					 if (res.data.distribute){
						 vm.data.start_number=res.data.qrcode.end_number+1;
					 }
				  }else{
					 if (res.data.distribute){
						vm.data.start_number=res.data.distribute.start_number;
					 }
				  }
				  if (field=='account'){
					  vm.data.activity_id=''
				  }
				  vm.$nextTick(function(){
					$('.container-main-box-body').css({'visibility':'visible'});
					vm.$store.commit('saveLoading',false)
				  })
		})
	},
    submitForm(formName) {
        let vm=this,route
        this.$refs[formName].validate((valid) => {
          if (!valid) {
          }else{
            this.http.post('qrcodebatch/insert',{QrcodeBatch:vm.data}).then(res=>{
                if (res.errorNo!=0){
                    this.$message({
                    type: 'error',
                    message:res.message
                    })
					return;
                }
				  vm.$message({
					  type: 'success',
					  message:res.message,
					  onClose:function(){
						vm.$router.push('/qrcodebatch')
					  }
				  })
            })
          }
        });
    },
    //根据传入的值渲染地图及传出经纬度和地名
  },
  beforeRouteLeave :function(to,from,next){
    let vm=this
    vm.$store.commit('saveLoading',true);
    vm.$nextTick(function(){setTimeout(function(){next(true)},300)})
  },
  beforeRouteEnter:function(to,from,next){
    let vm=this,pms,params={};
    next(function(vm){
	  vm.http.get('qrcodebatch/modify',params).then(res=>{
		  vm.result=res;
		  if (res.data.accounts){
			  vm.accounts=res.data.accounts;
		  }
		  if (res.data.account){
		  	  vm.account=res.data.account;
			  vm.data.account_id=vm.account.id;
		  }
		  if (res.data.activitys){
		  	  vm.activitys=res.data.activitys;
		  }
		  if (res.data.activity){
		  	  vm.activity=res.data.activity;
			  vm.data.activity_id=vm.activity.id;
		  }
		  if (res.data.distribute){
		  	  vm.distribute=res.data.distribute;
		  }
		  vm.data.type=res.data.type
		  vm.data.start_number=''
		  if (res.data.qrcode){
			 if (res.data.distribute){
				 vm.data.start_number=res.data.qrcode.end_number+1;
			 }
		  }else{
			 if (res.data.distribute){
				vm.data.start_number=res.data.distribute.start_number;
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
.el-tabs__content{padding:35px 15px 15px 15px !important}
.map{height: 600px;width:100%;}
.qrcode{width:150px;height:150px;}
</style>