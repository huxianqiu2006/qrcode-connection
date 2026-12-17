<template>
<div class="app">
  <el-container>
  <Menu></Menu>
  <el-container class="container-right">
      <el-header height="86px">
          <Header></Header>
      </el-header>
      <el-main class="container-main"  v-loading="loading">
      	<div class="container-main-box">
					<router-view></router-view>
      	</div>
      </el-main>
      <el-footer><Footer></Footer></el-footer>
  </el-container>
  </el-container>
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
</div>
</template>
<script>
import Menu from  '../../components/AccountMenu'
import Header from  '../../components/AccountHeader'
import Footer from  '../../components/Footer'
export default {
data(){
  return{
	rootroute:null,
	value: '',
	switchv:true,
	activeName: 'second',
  }
},
computed:{
    config:function(){return this.$store.state.config},
    params:function(){return this.$store.state.modules.accountManage.params},
    setting:function(){return this.$store.state.setting},
    user:function(){return this.$store.state.user},
}
,
  name: 'main',
  methods: {},
  components:{Menu,Header,Footer},
  created(){
  },
  updated(){
  },
  beforeRouteLeave:function(to,from,next){
    let vm=this
    vm.$store.commit('saveLoading',true);
    vm.$nextTick(function(){setTimeout(function(){next(true)},300)})
  },
  beforeRouteEnter:function(to,from,next){
    let vm=this
    next(function(vm){
      vm.http.get('accountmanage/index',{ac_id:vm.$route.query.ac_id}).then(res=>{
           vm.$store.commit('saveAccount',res.data.account)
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
.el-container{height: 100%;}
.el-header{position:relative;height:86px;font-size:14px;border-bottom:1px solid #eee;display: flex;align-items: center;justify-content:flex-end;}
.el-header:after{position: absolute;bottom:0px;border-bottom:1px solid #eee;content:' ';display: block;}
.container-main{background:#f4f4f4;padding:15px;box-sizing: border-box;}
.container-main-box{background: #fff;width:100%;height: 100%;overflow: hidden;overflow-y: scroll;position: relative;}
/deep/ .container-main-box-body{background:#fff;padding: 15px; min-height: 100%;height: auto;}
/deep/ .container-main-box-body.has-form{padding-bottom:95px;}
.container-right{position: relative;}
.container-main.pd-0{padding: 0}
.el-footer{padding:0 15px}
</style>
