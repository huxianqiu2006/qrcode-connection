<template>
<div class="">
<ul class="el-upload-list el-upload-list--picture-card el-upload-list__item__micro"  @click="isComponentIconPickerShow=true;iconChooseIndex=-1" v-if="tempIcon">
  <li tabindex="0" class="is-success"><img :src="siteInfo.webimagesurl+tempIcon" class="el-upload-list__item-thumbnail"/></li>
</ul>
<div tabindex="0" class="el-upload el-upload--picture-card__micro" @click="isComponentIconPickerShow=true;iconChooseIndex=-1" v-else><i class="el-icon-plus"></i></div>
<div class="com-set-sub-icon-picker-close" @click="deleteComponentIcon" v-if="tempIcon">
  <img :src="siteInfo.webimagesurl+'close.png'">
</div>
<el-dialog title="组件icon" :visible.sync="isComponentIconPickerShow" width="800px">
      <ul class="com-component-icon-picker-body">
        <li class="com-component-icon-picker-icon" v-bind:class="{'active':iconChooseIndex==index}" v-for="(item,index) in componentIcons" :data-index="index" @click="chooseComponentIcon">
          <img :src="siteInfo.webimagesurl+item">
        </li>
      </ul>
        <el-row class="mg-t-50" type="flex" justify="center">
                <el-button type="primary" @click="saveComponentIcon">确定</el-button><el-button type="default" @click="isComponentIconPickerShow=false" class="mg-l-100">取消</el-button>
        </el-row>
</el-dialog>
</div>
</template>
<script type="text/javascript">
  export default {
  name: 'goodsPicker',
  props:[
     'icon',
     'type',
     'index'
  ],
  data(){
    return {
      tempIcon:'',
      isComponentIconPickerShow:false,
      componentIcons:['index.png','index-hl.png','merchant.png','merchant-hl.png','card.png','card-hl.png','comment.png','comment-hl.png','mc.png','mc-hl.png'],
      iconChooseIndex:-1,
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
    icon:{
      handler:function(newVal,oldVal){
        this.tempIcon=newVal
      },
      immediate:true
    }
  },
  methods:{
    isChoose:function(val){
      return /^component-icon.+$/.test(val)
    },
    deleteComponentIcon:function(){
      var vm=this,e=event||window.event
      vm.iconChooseIndex=-1
      vm.tempIcon=''
      vm.$emit('updateIcon','',vm.index,vm.type)
    },
    saveComponentIcon:function(){
      var vm=this,e=event||window.event
      if (vm.iconChooseIndex!==-1){
        vm.isComponentIconPickerShow=false
        vm.tempIcon=vm.componentIcons[vm.iconChooseIndex]
        vm.$emit('updateIcon',vm.componentIcons[vm.iconChooseIndex],vm.index,vm.type)
      }
    },
    chooseComponentIcon:function(){
      var vm=this,e=event||window.event
      vm.iconChooseIndex=e.currentTarget.dataset.index
    },
  },
  mounted:function(){
  },
  components:{}
}
</script>
<style scoped>
.com-set-sub-icon-picker-close{position: absolute;width: 12px;height: 12px;right:-6px;z-index: 1;border-radius: 50%;top: -6px;}
.com-set-sub-icon-picker-close img{width: 12px;height: 12px;display: block;}
.com-set{flex: 0 0 546px;height: 100%;background: #fff;height: 100%;position: relative;}

.com-component-icon-picker-body{display: flex;align-items: center;margin: 0;padding: 0}
.com-component-icon-picker-icon{flex:0 0 6%;width: 10%;height: auto;display: block;border-radius: 5px;}
.com-component-icon-picker-icon img{width: 100%;height: auto}
.com-component-icon-picker-icon:not(:first-child){margin-left: 4.4444%}
.com-component-icon-picker-icon.active{background: #EBEEF5;}
.goods-prices{}
.goods-priceunit{font-size: 12px;color: #FF0101;}
.goods-originalprice{
  font-size: 12px;
    padding-left: 5px;
    color: #7C7C8A;
    text-decoration: line-through;
}
.goods-price{font-size: 14px;color: #FF0101;}
</style>