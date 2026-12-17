<template>
<div class="container-main-box-body" :style="{visibility:(visibility?'':'hidden')}">
<el-row type="flex">
  <el-col :span="4" class="text-center">
      红包资金：平台
  </el-col>
  <el-col :span="4" class="text-center">
      红包账户余额：50
  </el-col>
</el-row>
<el-row type="flex">
  <el-col :span="12" class="text-center">
      <div>8</div>
      <div>新关注用户</div>
  </el-col>
  <el-col :span="12" class="text-center">
      <div>20</div>
      <div>新扫码用户</div>
  </el-col>
</el-row>
<el-row type="flex">
  <el-col :span="12" class="text-center">
      <div>8次(8元)</div>
      <div>红包中奖</div>
  </el-col>
  <el-col :span="12" class="text-center">
      <div>10次</div>
      <div>实物中奖</div>
  </el-col>
</el-row>
<el-row type="flex">
  <el-col :span="12" class="text-center">
    扫码地区统计
  </el-col>
  <el-col :span="12" class="text-center">
    扫码性别统计
  </el-col>
</el-row>
</div>
</template>
<script>
  export default {
      data() {
        return {
          total:0,
          accounts:[],
          searchForm:{},
          page:'',
          currentPage:1,
          disablePopovers:[],
          pageSize:null,
          permissions:{'accounts':{}},
        }
      },
  watch:{
  },
  computed:{
    config:function(){return this.$store.state.config},
    setting:function(){return this.$store.state.setting},
    user:function(){return this.$store.state.user},
    account:function(){return this.$store.state.account},
  },
  methods:{
  switchAccount:function(id){
    let params={id:id}
    vm.http.post('account/switch',params).then(res=>{
       if (res.errorNo!=0){
        this.$message({
        type: 'error',
        message:res.message
        })
        return;
       }
       this.$message({
          type: 'success',
          message:res.message,
          duration:2000,
          onClose:function(){
            vm.$router.push({path:'/data_analysis'})
          }
       })
    })
  },
  searchAccount:function(page){
        let vm=this,params={}
    params.page=page
        vm.http.get('account/index',params).then(res=>{
               if (res.errorNo!=0){
                  this.$message({
                    type: 'error',
                    message:res.message
                  })
          return;
               }
         vm.accounts=res.data.accounts
           vm.total=parseInt(res.data.total)
         vm.pageSize=res.data.pageSize;
         vm.permissions=res.data.permissions;
            })
    },
    disableAccount:function(element){
        let vm=this,params={},id=element.id,index=vm.accounts.findIndex(item=>item.id==id)
    params={id:id}
        vm.http.post('account/disable',params).then(res=>{
         this.closePopover(element)
               if (res.errorNo!=0){
                  this.$message({
                    type: 'error',
                    message:res.message
                  })
          return;
               }
         this.$message({
        type: 'success',
        message:res.message
         })
         vm.$set(vm.accounts[index],'is_disable',res.data.is_disable)
            })
    }
  },
  beforeRouteLeave:function(to,from,next){
    let vm=this
    vm.$store.commit('saveLoading',true);
    vm.$nextTick(function(){setTimeout(function(){next(true)},300)})
  },
  beforeRouteEnter:function(to,from,next){
    let vm=this
    next(function(vm){
      let params={};
      vm.http.get('accountmanage/index',params).then(res=>{
           vm.accounts=res.data.accounts
           vm.total=parseInt(res.data.total)
       vm.pageSize=res.data.pageSize;
       vm.permissions=res.data.permissions;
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
.avatar{width: 60px;height:60px;}
.qrcode{width: 100px;height:100px;}
</style>