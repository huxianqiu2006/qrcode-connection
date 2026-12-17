<template>
<div class="container-main-box-body">
<el-form ref="userForm" label-width="180px" :model="userForm" :rules="rules">
<el-form-item label="用户名" prop="userName" >
    <el-input name="user_name" v-model="userForm.user_name" size="small" placeholder="用户名" :disabled="userForm.id"></el-input>
</el-form-item>
<template v-if="!userForm.id">
	<el-form-item label="密码" prop="password" :rules="[{validator:password, trigger: 'blur' }]">
		<el-input name="password" v-model="userForm.password" type="password" size="small" placeholder="密码"></el-input>
	</el-form-item>
	<el-form-item label="重复密码" prop="confirmPassword" :rules="[{validator:confirmPassword,trigger: 'blur'}]">
		<el-input name="confirm_password" v-model="userForm.confirm_password" type="password" size="small" placeholder="重复密码"></el-input>
	</el-form-item>
</template>
<template v-else>
	<el-form-item label="密码" prop="password" :rules="[{validator:editPassword, trigger: 'blur' }]">
		<el-input name="password" v-model="userForm.password" type="password" size="small" placeholder="密码"></el-input>
		<div class="el-form-item-help">填写才会修改密码，不填写不修改密码</div>
	</el-form-item>
	<el-form-item label="重复密码" prop="confirmPassword" :rules="[{validator:editConfirmPassword,trigger: 'blur'}]">
		<el-input name="confirm_password" v-model="userForm.confirm_password" type="password" size="small" placeholder="重复密码"></el-input>
	</el-form-item>
</template>
<el-form-item label="选择角色" prop="roleLevel">
	<el-select v-model="userForm.role_level"  size="small" placeholder="请选择" v-if="userForm.id==user.id">
	  <el-option v-for="(item,index) in config.roles" :label="item.cn_name" :value="item.level" v-if="item.level==user.role_level">
	  </el-option>
	</el-select>
  <el-select v-model="userForm.role_level"  size="small" placeholder="请选择" v-else>
	  <el-option v-for="(item,index) in config.roles" :label="item.cn_name" :value="item.level" v-if="item.level>user.role_level">
	  </el-option>
	</el-select>
</el-form-item>
<el-form-item label="选择代理" prop="agent" v-if="userForm.role_level==config.userManageRoleLevel">
	<template  v-if="user.role_level<config.userManageRoleLevel">
	<el-select v-model="userForm.agent_id"  size="small" placeholder="请选择">
		<el-option label="不选择" :value="0"></el-option>
	  <el-option v-for="(item,index) in agents" :label="item.user_name" :value="item.id">
	  </el-option>
	</el-select>
	</template>
</el-form-item>
<el-row class="form-bottom-fixed-box base-box-shadow" type="flex" justify="center" align="middle">
      <el-button type="primary" @click="submitForm('userForm')">保存</el-button>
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
var timeOuter;
import CommisionerPicker from '../../components/CommisionerPicker';
import Clipboard  from 'clipboard'
  export default {
      name:'Modify',
      data() {
      var data={
			  userForm:{
				  user_name:'',
				  password:'',
				  confirm_password:'',
				  role_level:'',
			  },
			  rules: {
				  user_name: [
					{ required: true, message: '请输入用户名', trigger: 'blur' },
					{ min: 2,  message: '长度至少2个字符', trigger: 'blur' },
				  ],
				  password: [
					{ required: true, message: '请选择账号', trigger: 'blur' },
				  ],
				  role_level: [
					{ required: true, message: '请选择角色', trigger: 'blur' },
				  ],
			  },
			  accounts:[],
			  agents:[]
      }
      return data;
  },
  computed:{
    config:function(){return this.$store.state.config},
    setting:function(){return this.$store.state.setting},
    user:function(){return this.$store.state.user},
  },
  watch:{
	 /* 'userForm.role_level':{
		  handler:function(newVal,oldVal){
			  console.log(newVal,oldVal)
			  if (newVal&&newVal!=oldVal){
				  this.userForm.role_level=this.config.roles.find(item=>item.id==newVal).level
			  }
		  },
		  deep:true,
		  immediate:true
	  }*/
  },
  methods:{
	password:function(rule, value, callback){
		let vm=this
		if (!value){
			callback(new Error('请输入大于等于6位的密码'));
		}else if(value.length<6){
			callback(new Error('请输入大于等于6位的密码'));
		}else{
			callback();			
		}
	},
	confirmPassword:function(rule, value, callback){
		let vm=this
		if (!value){
		  callback(new Error('请输入大于等于6位的确认密码'));
		}else if(value.length<6){
		  callback(new Error('请输入大于等于6位的确认密码'));
		}else if(vm.userForm.password!=vm.userForm.confirm_password){
		  callback(new Error('两次输入的密码不一致'));
		}else{
		  callback();
		}
	},
	editPassword:function(rule, value, callback){
		let vm=this
		if (!value){
			callback();
		}else if(value.length<6){
			callback(new Error('请输入大于等于6位的密码'));
		}else{
			callback();
		}
	},
	editConfirmPassword:function(rule, value, callback){
		let vm=this
		if (!vm.userForm.password){
			if (!value){
				callback();
			}else{
				if(value.length<6){
				  callback(new Error('请输入大于等于6位的确认密码'));
				}else{
				  callback(new Error('两次输入的密码不一致'));
				}
			}
		}else{
			if (!value){
			  callback(new Error('请输入大于等于6位的确认密码'));
			}else if(value.length<6){
			  callback(new Error('请输入大于等于6位的确认密码'));
			}else if(vm.userForm.password!=vm.userForm.confirm_password){
			  callback(new Error('两次输入的密码不一致'));
			}else{
			  callback();
			}
		}
	},/* 
    siteChange:function(siteid){
      let vm=this,params={}
      if (vm.roles[vm.roles.findIndex(item=>item.role_id==vm.userForm.role_id)].level==4){
        params.siteid=siteid
        this.http('post','userForm.userForm.getmerchants',params).then(res=>{
            vm.merchants=res.merchants
            vm.userForm.merchantid='';
        })
      }
    },
    merchantChange:function(merchantid){
      let vm=this,params={}
      if (vm.roles[vm.roles.findIndex(item=>item.role_id==vm.userForm.role_id)].level==4){
        params.merchantid=merchantid
        this.http('post','userForm.userForm.getshops',params).then(res=>{
            vm.shops=res.shops
            vm.userForm.shopid=''
        })
      }
    }, */
    cancelForm:function(){
      this.$router.go(-1)
    },
    submitForm(formName) {
        let vm=this,action;
        this.$refs[formName].validate((valid) => {
			if (!valid) {
				return;
			}
            this.http.post('user/add',{User:vm.userForm}).then(res=>{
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
					vm.$router.push('/user')
				  }
			    })
            })
        });
    },
    resetForm(formName) {
        this.$refs[formName].resetFields();
    },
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
			if (vm.$route.query){
				params=vm.$route.query;
			}
      vm.http.get('user/modify',params).then(res=>{
		   if (res.errorNo!=0){
			   vm.$message({
				   type: 'error',
				   message:res.message,
			   })
			   return
		   }
		  vm.accounts=res.data.accounts;
		  if (res.data.user){
			   vm.userForm=Object.assign({},vm.userForm,res.data.user)
			   vm.userForm.password=''
		  }
		  if (vm.user.role_level<=vm.config.userAgentRoleLevel){
		  	 vm.agents=res.data.agents;
		  }
       vm.$nextTick(function(){
           $('.container-main-box-body').css({'visibility':'visible'});
           vm.$store.commit('saveLoading',false)
       })
      })
    })
  },
  components:{}
  }
  </script>
<style scoped>
.el-tabs__content{padding:35px 15px 15px 15px !important}
.map{height: 600px;width:100%;}
.qrcode{width:150px;height:150px;}
</style>