<template>
	<el-col :gutter="20">
    <el-col :span="9">
      <el-row type="flex" align="center" justify="start">
        <el-breadcrumb separator="/" v-if="routePath!='/index'">
        <template v-for="(item,index) in $route.meta.breadCrumb">
          <el-breadcrumb-item v-if="item.path" :to="{path:item.path}">{{item.name}}</el-breadcrumb-item>
          <el-breadcrumb-item v-else>{{item.name}}</el-breadcrumb-item>
        </template>
        </el-breadcrumb>
        <div v-else class="welcome"><span class="welcome-prompting">{{timeName()}}</span><span class="welcome-content">欢迎使用<span class="welcome-platformname"></span></span></div>
      </el-row>
    </el-col>
		<!-- 
		<el-col :span="2">
		  <el-row type="flex" align="center" justify="end">
				<el-dropdown @command="userCommand">
				  <span class="el-dropdown-link">
					{{state.siteSettings.user.username}}<i class="el-icon-arrow-down el-icon--right"></i>
				  </span>
				  <el-dropdown-menu slot="dropdown">
					<el-dropdown-item command="redirectindex">首页</el-dropdown-item>
					<el-dropdown-item command="updatecache">更新缓存</el-dropdown-item>
					<el-dropdown-item command="logout" divided>退出</el-dropdown-item>
				  </el-dropdown-menu>
				</el-dropdown>
		  </el-row>
			</el-col> -->
		<el-col :span="15" >
			  <el-row type="flex" align="center" justify="end">
					<el-dropdown @visible-change="switchUserOpen" @command="switchUser" trigger="click"  class="mg-r-40">
						  <span class="el-dropdown-link">
							<i class="el-icon-user"></i><span class="mg-l-5"></span>{{user.user_name}}<span  class="icon-wrapper"><i v-if="!switchUserShow" class="el-icon-arrow-right"></i><i v-else class="el-icon-arrow-down"></i></span>
						  </span>
						<el-dropdown-menu slot="dropdown">
							  <el-dropdown-item  command="edituser">修改密码</el-dropdown-item>
							  <el-dropdown-item  command="logout">退出登录</el-dropdown-item>
						</el-dropdown-menu>
					</el-dropdown><!-- 
					<el-dropdown @visible-change="switchOpen" @command="switchAccount" trigger="click"  class="mg-r-20">
					  <span class="el-dropdown-link">
						<span  class="icon-wrapper"><i v-if="!switchAccountShow" class="el-icon-arrow-right"></i><i v-else class="el-icon-arrow-down"></i></span>
					  </span>
					  <el-dropdown-menu slot="dropdown">
						  <el-dropdown-item  command="switchaccount">切换小程序</el-dropdown-item>
						  <el-dropdown-item  command="editaccount">编辑小程序</el-dropdown-item>
						  <el-dropdown-item  command="setting">商城设置</el-dropdown-item>
						  <el-dropdown-item  command="updatecache">更新缓存</el-dropdown-item>
						  <el-dropdown-item  command="update">更新数据库</el-dropdown-item>
						  <el-dropdown-item  command="backtowe7">返回微擎系统</el-dropdown-item>
					  </el-dropdown-menu>
					</el-dropdown> -->
			</el-row>
		</el-col>
	</el-col>
</template>
<script type="text/javascript">
  export default {
  name: 'header',
  data(){
    return {
		switchAccountShow:0,
		switchUserShow:0,
		switchSiteSHow:0
	}
  },
  computed:{
    config:function(){return this.$store.state.config},
    setting:function(){return this.$store.state.setting},
	user:function(){return this.$store.state.user}
  },
  watch:{},
  methods:{
    timeName:function(){
      var hour=new Date().getHours()
      if (hour>=0&&hour<6){
          return "夜深了，请注意休息"
      }else if (hour>=6&&hour<12){
          return "早上好"
      }else if (hour>=12&&hour<18){
          return "下午好"
      }else if (hour>=18&&hour<24){
          return "晚上好"
      }
    },
	switchSiteOpen:function(isShow){
	  this.switchSiteShow=isShow
	},
	switchUser:function(cmd){
	  let vm=this
	  if (cmd=='logout'){
        vm.http.post('user/logout').then(res=>{
		  vm.$store.commit('saveUser',null);
		  vm.$message({
				message: res.message,
				type: 'success',
				onClose:function(){
				   vm.$router.push('/login');
				}
		  });
        })
	  }
	  if (cmd=='edituser'){
		  vm.$router.push('/user/edit?uid='+vm.user.uid);
	  }
	},
	switchUserOpen:function(isShow){
		this.switchUserShow=isShow
	},
	switchOpen:function(isShow){
		this.switchAccountShow=isShow
	}
  }
}
</script>
<style scoped>
  .el-icon-arrow-down {
    font-size: 12px;
  }.welcome{font-weight: bolder;}
  .welcome-content{font-size: 16px;color: #000;padding-left: 10px}
  .welcome-prompting{font-size: 16px;color:#ffa500 }
  .welcome-platformname{padding-left: 10px}
  .icon-wrapper{width:16px;margin-left:5px;display: inline-block;}
</style>