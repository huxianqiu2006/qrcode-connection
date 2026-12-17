<template>
<div class="goods-unavailable-box">
<tempalte v-if="!goods">
	<count-down :com="com" :goods="{starttime:parseInt(new Date().getTime().toString().substr(0,10))-1800,endtime:parseInt(new Date().getTime().toString().substr(0,10))+1800}" v-if="com.isShowLeftTime&&com.hoursToEndStartTimeout>0"></count-down>
	<div class="goods-sold" v-if="com.isShowSold==1">已售{{com.exampleData.sold+com.exampleData.virtualsell}}</div>
	<div class="goods-commisionprice__abslt" v-if="settings.commision.base.enable&&com.showCommisionPriceType==3">赚{{com.exampleData.minskudepth0amount}}</div>
</tempalte>
<template v-else>
	<template v-if="goods.isticket">
	  <div v-if="goods.endtime<currTimeStamp" class="goods-unavailable">
		  <img :src="siteInfo.webimagesurl+'over.png'" mode="heightFix" class="goods-unavailable-image" />
	  </div>
	  <div v-else-if="goods.stock<goods.sold" class="goods-unavailable">
	      <img :src="siteInfo.webimagesurl+'soldout.png'" mode="heightFix" class="goods-unavailable-image"/>
	  </div>
	  <div class="goods-startimmediate" v-else-if="currTimeStamp<goods.starttime">即将开始</div>
	  <count-down :com="com" :goods="goods" v-if="(currTimeStamp>goods.starttime)&&com.isShowLeftTime&&(goods.endtime-currTimeStamp)<(com.hoursToEndStartTimeout*3600)"></count-down>
	  <div class="goods-sold" v-if="com.isShowSold==1">已售{{goods.sold+goods.virtualsell}}</div>
	  <div class="goods-commisionprice__abslt" v-if="settings.commision.base.enable&&com.showCommisionPriceType==3&&goods.iscommision">赚{{goods.minskudepth0amount}}</div>
	</template>
	<template v-else>
	  <div v-if="goods.verifendtimetype==1&&goods.verifendtime<=currTimeStamp" class="goods-unavailable">
		  <img :src="siteInfo.webimagesurl+'expire.png'" mode="heightFix" class="goods-unavailable-image"/>
	  </div>
	  <div v-else-if="goods.endtime<=currTimeStamp" class="goods-unavailable">
		  <img :src="siteInfo.webimagesurl+'over.png'" mode="heightFix" class="goods-unavailable-image" />
	  </div>
	  <div v-else-if="goods.stock<=goods.sold" class="goods-unavailable">
	      <img :src="siteInfo.webimagesurl+'soldout.png'" mode="heightFix" class="goods-unavailable-image"/>
	  </div>
	  <div class="goods-startimmediate" v-else-if="currTimeStamp<goods.starttime">即将开始</div>
	  <count-down :com="com" :goods="goods" v-if="(currTimeStamp>goods.starttime)&&com.isShowLeftTime&&(goods.endtime-currTimeStamp)<(com.hoursToEndStartTimeout*3600)"></count-down>
		<div class="goods-sold" v-if="com.isShowSold==1">已售{{goods.sold+goods.virtualsell}}</div>
		<div class="goods-commisionprice__abslt" v-if="settings.commision.base.enable&&com.showCommisionPriceType==3&&goods.iscommision">赚{{goods.minskudepth0amount}}</div>
	</template>
</template>
</div>
</template>
<style scoped="">
.goods-unavailable-box{position:absolute;left: 0;right: 0;top: 0;bottom:0;}
.goods-unavailable{position:absolute;left: 0;right: 0;top: 0;bottom:0;background: rgba(0,0,0,0.5);z-index: 1;border-radius: 0.8em;overflow: hidden;}
.goods-unavailable .goods-unavailable-image{height: 100%;display: block;margin: auto !important}
.goods-sold{position:absolute;left: 0;bottom: 0;background: rgba(0,0,0,0.5);color: #fff;padding: 0 8px; line-height: 28px;font-size:12px;border-radius:0 0.8em 0 0.8em;}
.goods-startimmediate{position:absolute;right:0;top:0;padding:0 8px;text-align: center;font-size: 12px;line-height:28px;border-radius: 0.8em;z-index: 1;background: rgba(0,0,0,0.5);color:#fff;width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;}
.goods-style3--goods-thumb .goods-startimmediate{font-size:16px;}
</style>
<script type="text/javascript">
  export default {
  name: 'goodsUnavailable',
  props:{
    goods:{
      type: null,
      default:function(){return null}
    },
    com:{
      type: Object,
      default:function(){return {}}
    }
  },
  data(){
    return {
        currTimeStamp:parseInt(new Date().getTime().toString().substr(0,10)),
        title:''
    }
  },
  computed:{
    siteInfo:function(){return this.$store.state.siteInfo},
    account:function(){return this.$store.state.account},
    siteSettings:function(){return this.$store.state.siteSettings},
    settings:function(){return this.$store.state.settings},
    accounts:function(){return this.$store.state.accounts},
  },
  watch:{
  },
  mounted:function(){
  },
  methods:{
  },
  components:{}
}
</script>