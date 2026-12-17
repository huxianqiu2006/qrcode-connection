<template>
	<el-container direction="vertical" class="el-container container-right">
	  <el-header style="text-align: center;height: 86px;padding-top:11px">
		  <h3>出错啦</h3>
	  </el-header>
	  <el-main >
		  <el-row>
			  <el-col :offset="6" :span="12">
				  <el-form label-width="100px" class="form">
					  <el-form-item :label="index" v-for="(item,index) in response">
						  <template v-if="Array.isArray(item)">
							  <el-row v-for="(value,key) in item">
								  <el-col>{{value}}</el-col>
							  </el-row>
						  </template>
						  <div v-else>{{item}}</div>
					  </el-form-item>
				  </el-form>
			  </el-col>
		  </el-row>
	  </el-main>
	</el-container>
</template>
<script type="text/javascript">
import Footer from  '../components/Footer'
  export default {
  name: 'login',
  data(){
	let vm=this;
    return {
      response:{}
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
  },
  beforeRouteLeave :function(to,from,next){
    let vm=this
    vm.$store.commit('saveLoading',true);
    vm.$nextTick(function(){setTimeout(function(){next(true)},300)})
  },
  beforeRouteEnter:function(to,from,next){
    let vm=this
    next(function(vm){
		vm.response= JSON.parse(decodeURIComponent(escape(atob(vm.$route.query.response))));
	})
  },
  components:{Footer},
}
</script>
<style scoped>
</style>