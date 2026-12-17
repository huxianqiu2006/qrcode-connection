<template>
	<el-container class="login-wrapper">
		<el-row class="login" type="flex" justify="center" align="center">
			<el-col :span="24" class="text-center">
			<h3>注册用户</h3>
			  <el-form :model="user" :rules="rules" ref="user" label-width="100px" class="form">
				  <el-form-item label-width="0" prop="userName">
					<el-input v-model="user.userName" placeholder="请输入用户名" prefix-icon="el-icon-user"></el-input>
				  </el-form-item>
				  <el-form-item label-width="0" prop="password">
					<el-input v-model="user.password" type="password" placeholder="请输入密码" prefix-icon="el-icon-lock"></el-input>
				  </el-form-item>
				  <el-form-item label-width="0" prop="confirmPassword">
					<el-input v-model="user.confirmPassword" type="password" placeholder="请输入确认密码" prefix-icon="el-icon-lock"></el-input>
				  </el-form-item>
				  <el-row class="mg-t-50">
					<el-button type="primary" size="small" class="button-login"  @click="submitForm('user')">登录</el-button>
				  </el-row>
			  </el-form>
			</el-col>
		</el-row>
	<el-footer><Footer></Footer></el-footer>
	</el-container>
</template>
<script type="text/javascript">
import Footer from  '../components/Footer'
  export default {
  name: 'login',
  data(){
	let vm=this;
    return {
      user:{
		  userName:'',
		  password:'',
		  confirmPassword:'',
	  },
      rules: {
          userName: [
            { required: true, message: '请输入用户名', trigger: 'blur' },
			{ min: 4,  message: '长度至少4个字符', trigger: 'blur' },
          ],
          password: [
            { required: true, message: '请输入密码', trigger: 'blur' },
			{ min: 6,  message: '长度至少6个字符', trigger: 'blur' }
          ],
		  confirmPassword: [
            { required: true, message: '请输入确认密码', trigger: 'blur' },
			{ min: 6,  message: '长度至少6个字符', trigger: 'blur' },
			{ validator(rule, value, callback) {
				if (value!==vm.user.password){
					callback(new Error('确认密码和密码不一致'));
				}else{
					callback();
				}
			}, trigger: 'blur' }
          ]
      },
    }
  },
  computed:{
	    siteInfo:function(){return this.$store.state.siteInfo},
	    setting:function(){return this.$store.state.setting},
	    config:function(){return this.$store.state.config},
  },
  watch:{
  },
  methods:{
  },
  created(){
    let vm=this
    vm.$('.page-loader').fadeOut(500)
  },
  updated(){
    let vm=this
    vm.$('.page-loader').fadeOut(500)
  },
  beforeRouteUpdate(to, from, next){
    let vm=this
    vm.$('.page-loader').show()
    next(true)
  },
  methods:{
    submitForm:function(formName){
		let vm=this;
		vm.$refs[formName].validate((valid) => {
			if (!valid){
				return;
			}
			delete vm.user.confirmPassword
			vm.http.post('user/register',{User:vm.user}).then(res=>{
				if (res.errorNo!=0){
					vm.$message({type:'error',message:res.message});
				}else{
					vm.$message({
						type:'success',
						message:res.message,
						onClose:function(){
							vm.$router.push('/user');
						}
					});
				}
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
    next(function(vm){})
  },
  components:{Footer},
}
</script>
<style scoped>
.login-wrapper{width: 100%;height: 100%; text-align: center;}
.login{margin: auto;}
.form{margin-top: 50px;}
.button-login{width: 100%;}
</style>