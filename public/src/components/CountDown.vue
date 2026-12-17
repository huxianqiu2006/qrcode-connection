<template>
<div class="goods-lefttime" v-if="!goods.isticket&&(currTimeStamp>=goods.starttime)&&((currTimeStamp<goods.endtime)||(currTimeStamp>=goods.endtime))" v-bind:class="{'on-sale':currTimeStamp>=goods.starttime&&currTimeStamp<goods.endtime,'sell-off':currTimeStamp>=goods.endtime}">
   <template v-if="currTimeStamp>=goods.endtime">活动已结束</template>
   <template v-else>
	   <template v-if="com.style==1||com.style==2||com.style==5">
	   	    {{leftDays+'天'}}{{('0'+leftDayHours).substr(-2)}}:{{('0'+leftDayHourMinutes).substr(-2)}}:{{('0'+leftDayHourMinuteSeconds).substr(-2)}}
	   </template>
	   <template v-else>
		    <div>{{leftDays}}天</div>
			<div>{{('0'+leftDayHours).substr(-2)}}时</div>
			<div>{{('0'+leftDayHourMinutes).substr(-2)}}分</div>
			<div>{{('0'+leftDayHourMinuteSeconds).substr(-2)}}秒</div>
	   </template>
   </template>
</div>
</template>
<style scoped="">
.goods-lefttime{position:absolute;right:0;top:0;padding:0 8px;text-align: center;font-size: 12px;line-height:28px;border-radius:0 0.8em 0 0.8em;}
.goods-style3--goods-thumb .goods-lefttime{width:auto;padding:2.4px 4.8px; white-space: normal;word-wrap: break-word;}
.goods-style4--goods-thumb .goods-lefttime{width:auto;padding:3.6px 7.2px; white-space: normal;word-wrap: break-word;}
.goods-style6--goods-thumb .goods-lefttime{width:auto;padding:2.4px 4.8px;white-space: normal;word-wrap: break-word;}
.goods-style3--goods-thumb .goods-lefttime div{line-height: 1.4}
.goods-style4--goods-thumb .goods-lefttime div{line-height: 1.6;}
.goods-style6--goods-thumb .goods-lefttime div{line-height: 1.4;}
.on-sale{background:#FFCF10;color: #000}
.sell-off{background:#f00;color: #fff}
</style>
<script type="text/javascript">
  export default {
  name: 'GoodsLeftTime',
  props:['goods','com'],
  data(){
    return {
        currTimeStamp:0,
        timeOuter:0,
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
     'com':{
        handler:function(newVal,oldVal){
            if (!this.goods.isticket){
                this.setTimeout()
            }
        },  
        deep:true,
        immediate:true
     }
  },
  methods:{},
  mounted:function(){
  },
  methods:{
    setTimeout:function(){
       let vm=this,currTimeStamp=parseInt(new Date().getTime().toString().substr(0,10)),goods=vm.goods,leftSeconds,leftDays,leftDayHours,leftDayHourMinutes,leftDayHourMinuteSeconds,title='',timeOuter,com=vm.com;
       if (currTimeStamp>=goods.starttime&&currTimeStamp<goods.endtime){
            leftSeconds=goods.endtime-currTimeStamp;
            if (leftSeconds<com.hoursToEndStartTimeout*3600){
                leftDays=Math.floor(leftSeconds/(3600*24));
                leftDayHours=Math.floor((leftSeconds-leftDays*3600*24)/3600);
                leftDayHourMinutes=Math.floor((leftSeconds-leftDays*3600*24-leftDayHours*3600)/60);
                leftDayHourMinuteSeconds=leftSeconds-leftDays*3600*24-leftDayHours*3600-leftDayHourMinutes*60;
				vm.leftDays=leftDays,vm.leftDayHours=leftDayHours,vm.leftDayHourMinutes=leftDayHourMinutes,vm.leftDayHourMinuteSeconds=leftDayHourMinuteSeconds
                timeOuter=setTimeout(function(){vm.setTimeout()},1000);
            }
       }
       vm.currTimeStamp=currTimeStamp
    }
  },
  components:{}
}
</script>