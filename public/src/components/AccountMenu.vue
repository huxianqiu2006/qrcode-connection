<template>
<div class="aside">
	  <div class="site-logo">
	    <img class="site-logo__logo" src="../static/images/logo.jpg"/>
	  </div>
	  <div class="menu" style="">
      <div class="account" style="">
           <div>
              <img class="site-logo__logo" :src="config.attachments+account.avatar"/>
           </div>
           <div>{{account.name}}</div>
           <div>{{config.levels.find(item=>item.id==account.level).name}} | {{account.isconnect?'已接入':'未接入'}}</div>
           <router-link :to="'/account/enter/modify?id='+account.id">修改</router-link>
      </div>
      <div class="mainmenu">
        <template v-for="(item,index) in params.menu">
    		<router-link class="mainmenu-item" :class="{'mainmenu-item-active':item.key==routePaths[0]+'/'+routePaths[1]}" :to="'/'+item.key"><span class="mainmenu-item-title">{{item.name}}</span></router-link>
        </template>
      </div>
  </div>
</div>
</template>
<script type="text/javascript">
  export default {
  name: 'menu',
  data(){
    return {
       mainMenuIndex:null,
       sonMenuIndex:null,
       gSonMenuIndex:null,
       sonMenusIndex:null,
       sonMenuOpens:{},
	   menu:{},
    }
  },
  computed:{
    config:function(){return this.$store.state.config},
    params:function(){return this.$store.state.modules.accountManage?this.$store.state.modules.accountManage.params:null},
    account:function(){return this.$store.state.modules.accountManage?this.$store.state.modules.accountManage.account:null},
  },
  created:function(to,from,next){
    let vm=this
    vm.$('.page-loader').fadeOut(500)
  },
  methods:{
	checkMenuInRolePermission:function(menu,rolePermission){
		return true
	},
    mOverMainMenu:function(e){
      let vm=this,index=e.currentTarget.dataset.index
      vm.mainMenuIndex=index 
      vm.sonMenusIndex=index
    },
    mOutMainMenu:function(e){
      let vm=this,index=e.currentTarget.dataset.index
      vm.mainMenuIndex=null;
    },
    mOutMenu:function(e){
      let vm=this,index=e.currentTarget.dataset.index
      if (e.target==e.currentTarget){
        vm.mainMenuIndex=null
        vm.sonMenuIndex=null
        vm.gSonMenuIndex=null
        vm.sonMenusIndex=null
      }
    },
    mOverSonMenu:function(e){
      let vm=this,index=e.currentTarget.dataset.index
      console.log(index)
      index=index.split('-')
      vm.sonMenusIndex=index[0]
      vm.sonMenuIndex=index[1]
    },
    mOutSonMenu:function(e){
      let vm=this,index=e.currentTarget.dataset.index
      vm.sonMenuIndex=null
    },
    openSonMenu:function(e){
      let vm=this,index=e.currentTarget.dataset.index
      if (vm.sonMenuOpens[index]===true){
          vm.$set(vm.sonMenuOpens,index,false)
      }else{
          vm.$set(vm.sonMenuOpens,index,true)
      }
    },
  }
}
</script>
<style scoped>
.account{text-align: center;}
.mainmenu{
  width:246px;
  background: #02254a;z-index: 1;
  flex:1 1 auto;height: 100%;
}
.sonmenu{
  width:126px;
  background: #fff;
  border-right: 1px solid #eee;height: 100%;
}
.sonmenu-title{padding:0px;font-size:14px;height:86px;display: flex;align-items: center;justify-content: center; text-align: center;color:#303133;border-bottom:1px solid #eee;}
.mainmenu-item{display: flex;align-items: center;justify-content: center;}
.mainmenu-item:link{padding:0 0px 0 0;  height: 45px;line-height: 45px;text-align: center;font-size: 14px;color: #fff;text-decoration: none;color:#fff}
.mainmenu-item:visited{padding:0 0px 0 0;  height: 45px;line-height: 45px;text-align: center;font-size: 14px;color: #fff;text-decoration: none;color:#fff}
.mainmenu-item:hover{padding:0 0px 0 0;  height: 45px;line-height: 45px;text-align: center;font-size: 14px;color: #fff;text-decoration: none;color:#303133;background-color:#fff}
.mainmenu-item:active{padding:0 0px 0 0;  height: 45px;line-height: 45px;text-align: center;font-size: 14px;color: #fff;text-decoration: none;color:#303133;background-color:#fff}
.mainmenu-item.mainmenu-item-active{
  background-color:#fff;color:#000
}
.mainmenu-item i{margin-right:5px}
.sonmenu-items{}
.sonmenu-body{position: relative;left: -125px;z-index: 0;animation:move 0.1s linear 1 forwards normal;height: calc(100vh - 86px);overflow: hidden;}
.sonmenu-item{text-align: left;display: flex;align-items: center;justify-content: center;height: 45px;text-decoration: none;color:#303133;}
.sonmenu-item:link{width: 100%;text-decoration: none;color:#303133;}
.sonmenu-item:visited{width: 100%;text-decoration: none;color:#303133;}
.sonmenu-item:hover{width: 100%;text-decoration: none;color:#3054eb;}
.sonmenu-item:active{width: 100%;text-decoration: none;color:#3054eb;}
.sonmenu-item.sonmenu-item-active{color:#3054eb;}
.sonmenu .el-menu-item{width:100%;min-width:100%; padding: 0 20px !important;}
.gsonmenu-title{padding-left:25px;font-size:14px;min-height:45px;display: flex;align-items: center;justify-content: flex-start;color:#303133;position:relative;}
.gsonmenu-title-content{flex:0 0 auto}
.gsonmenu-items{transition: 1}
.gsonmenu-item:link{width: 100%;height: 100%;display: flex;align-items: center;justify-content: center;min-height: 40px;text-align: center;font-size: 14px;text-decoration: none;color:#303133;}
.gsonmenu-item:visited{width: 100%;height: 100%;display: flex;align-items: center;justify-content: center;min-height: 40px;text-align: center;font-size: 14px;text-decoration: none;color:#303133;}
.gsonmenu-item:hover{width: 100%;height: 100%;display: flex;align-items: center;justify-content: center;min-height: 40px;text-align: center;font-size: 14px;text-decoration: none;color:#3054eb;}
.gsonmenu-item:active{width: 100%;height: 100%;display: flex;align-items: center;justify-content: center;min-height: 40px;text-align: center;font-size: 14px;text-decoration: none;color:#3054eb ;}
.gsonmenu-item.gsonmenu-item-active{color:#3054eb;}
.gsonmenu-title-icon-arrow{margin-left:5px;position:relative;transform:rotate(-90deg);}
.is_opened.gsonmenu-title .gsonmenu-title-icon-arrow{transform:rotate(0deg);}
.aside{height: 100%;width: 246px;}
.aside.aside-close{width:120px;}
.site-logo{height:86px;padding-top:10px;width: 100%;text-align: center;border-bottom:1px solid #eee;background: #232F3B;flex:0 0 86px;}
.site-logo__logo{display: block;margin:auto;width: 66px;height: 66px;}
@keyframes move
{
from {left:-125px;}
to {left:0px;}
}
.mainmenu-item-icon{width: 20px;height: 20px;flex:0 0 20px;}
.menu{width: 100%;height: calc(100vh - 86px);}
</style>