<template>
	<el-container class="wrapper">
		<el-row type="flex" class="body">
			<el-col span="12" offset="6">
				<el-row class="main" type="flex" gutter="0" justify="center" align="center" style="background-size: contain;background-repeat: no-repeat;" :style="{backgroundImage:'url('+config.imagesUrl+'login-bg.png)'}">
					<el-col :span="16" class="text-center"></el-col>
					<el-col :span="8" class="text-center">
					  <el-form :model="LoginForm" :rules="rules" ref="LoginForm" label-width="100px" class="form">
						  <h3 class="form-name">用户登录</h3>
						  <el-form-item label-width="0" prop="userName">
							<el-input v-model="LoginForm.username" placeholder="请输入用户名" prefix-icon="el-icon-user"></el-input>
						  </el-form-item>
						  <el-form-item label-width="0" prop="password">
							<el-input v-model="LoginForm.password" type="password" placeholder="请输入密码" prefix-icon="el-icon-lock"></el-input>
						  </el-form-item>
						  <el-form-item label-width="0"  prop="captcha">
							<el-row type="flex" justify="start" align="middle">
									<el-input v-model="LoginForm.captcha"  placeholder="请输入验证码" prefix-icon="el-icon-lock"></el-input>
									<el-image :src="captchaUrl" class="captcha" fit="fill" @click="refreshCaptcha" :style="{visibility:captchaUrl?'visible':'hidden'}"></el-image>
							</el-row>
						  </el-form-item>
						  <el-form-item label-width="0">
							  <el-checkbox v-model="LoginForm.remember" :true-label="1" :false-label="0">保持{{config.rememberLoginStatusDay}}天登录状态</el-checkbox>
						  </el-form-item>
						  <el-row class="mg-t-50">
							<el-button type="primary" size="small" class="button-login"  @click="submitForm('LoginForm')">登录</el-button>
						  </el-row>
					  </el-form>
					</el-col>
				</el-row>
			</el-col>
		</el-row>
	<el-footer><Footer></Footer></el-footer>
	<el-dialog title="出错啦" center :visible.sync="$root.errorDialogVisible">
		   <el-form label-width="100px" class="form" style="height:600px;overflow-x: scroll;overflow-x: hidden;">
			   <el-form-item :label="index" v-for="(item,index) in $root.errorData">
				   <template v-if="Array.isArray(item)"><el-row v-for="(value,key) in item"><el-col>{{value}}</el-col></el-row></template>
				   <div v-else>{{item}}</div>
			   </el-form-item>
		   </el-form>
		   <el-row>
			   <el-col :span="24" align="center">
					<el-button type="primary" @click="$root.errorDialogVisible=false;$router.go(-1)">返回</el-button>
			   </el-col>
		   </el-row>
	</el-dialog>
	</el-container>
</template>
<script type="text/javascript">
import Footer from  '../components/Footer'
  export default {
  name: 'login',
  data(){
    return {
      LoginForm:{
		  username:'',
		  password:'',
		  captcha:'',
		  remember:0
	  },
      rules: {
          username: [
            { required: true, message: '请输入用户名', trigger: 'blur' },
			{ min: 4,  message: '长度至少4个字符', trigger: 'blur' },
          ],
          password: [
            { required: true, message: '请输入密码', trigger: 'blur' },
			{ min: 6,  message: '长度至少6个字符', trigger: 'blur' }
          ],
          captcha: [
            { required: true, message: '请输入验证码', trigger: 'blur' },
			{ min: 4,  message: '长度至少4个字符', trigger: 'blur' }
          ]
      },
	  captchaUrl:'',
    }
  },
  computed:{
    config:function(){return this.$store.state.config},
    setting:function(){return this.$store.state.setting},
    user:function(){return this.$store.state.user},
  },
  watch:{
  },
  methods:{
  },
  mounted(){
  },
  updated(){
    let vm=this
    vm.$('.page-loader').fadeOut(500)
  },
  methods:{
		refreshCaptcha:function(){
			let vm=this,result;
			vm.http.get('site/captcha',{refresh:Math.random()}).then(res=>{
				vm.captchaUrl=res.data.captcha.img
			})
		},
	  submitForm:function(formName){
			let vm=this;
			vm.$refs[formName].validate((valid) => {
				if (!valid){
					return;
				}
				vm.http.post('site/login',vm.LoginForm).then(res=>{
					if (res.errorNo!=0){
						vm.$message({type:'error',message:res.message});
						vm.refreshCaptcha();
						return;
					}

					vm.$store.commit('saveUser',res.data.user)
					vm.$message({
						type:'success',
						message:res.message,
						onClose:function(){
							vm.$router.push('/user');
						}
					});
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
		vm.http.get('site/checklogin').then(res=>{
			if (res.errorCode=='logined'){
				vm.$message({
					type:'success',
					message:res.message,
					onClose:function(){
						vm.$router.push({path:'/account'})
					}
				});
				return;
			}
			vm.refreshCaptcha();
		})
	})
  },
  components:{Footer},
}
</script>
<style scoped>
.wrapper{display: flex;align-items: center;justify-content: center;height: 100%;width: 100%;}
.login{margin: auto;}
.button-login{width: 100%;}
.captcha{width: 140px;height: 35px;margin-left: 20px;}
.main{width: 100%;margin: 0 20%;display: flex;align-items: center;padding:20px 40px 40px 40px}
.form-name{margin-bottom:20px}
.body{flex:1 1 auto;width: 100%;align-items: center;}
</style>