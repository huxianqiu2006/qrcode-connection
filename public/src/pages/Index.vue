<template>
<div class="container-main-box-body" :style="{visibility:(visibility?'':'hidden')}">
<el-form :inline="true" label-width="80px" :model="searchForm" class="demo-form-inline search-form">
<el-row>
<el-col :span="22">
<el-form-item label="商品名称" prop="title">
    <el-input v-model="searchForm.title" size="small" placeholder="商品名称"></el-input>
</el-form-item>
<el-form-item label="商品ID" prop="title">
    <el-input v-model="searchForm.goodsid" size="small" placeholder="商品ID"></el-input>
</el-form-item>
<el-form-item label="到货方式" prop="title">
  <el-select v-model="searchForm.veriftype" size="small"  placeholder="请选择">
  	<el-option  :key="0" label="所有方式" value=""></el-option>
    <el-option v-for="(item,index) in verifTypes" :key="index+1" :label="item.title" :value="item.id"></el-option>
  </el-select>
</el-form-item>
<el-form-item label="票务平台" prop="title">
  <el-select v-model="searchForm.ticket_platform" size="small"  placeholder="请选择">
  	<el-option  :key="0" label="所有平台" value=""></el-option>
    <el-option v-for="(item,index) in ticketPlatforms" :key="index+1" :label="item.name" :value="item.id"></el-option>
  </el-select>
</el-form-item>
</el-col>
</el-row>
<el-row>
<el-col :span="24">
<el-form-item label-width="80px" label=" ">
	<el-button size="small" type="primary" data-name="search" @click.native="searchGoods">搜索商品</el-button> 
  <el-button size="small" type="default" data-name="all" @click.native="searchGoods">全部商品</el-button>
</el-form-item>
</el-col>
</el-row>
<el-row>
<el-col :span="24">
	<el-form-item label-width="80px" label=" ">
	<el-button type="primary" size="small"  @click.native="goRoute('/activity/edit')">新增商品</el-button>
	</el-form-item>
</el-col>
</el-row>
</el-form>
<div class="el-table el-table--fit el-table--enable-row-hover el-table--enable-row-transition">
<div class="el-table__header-wrapper">
<table cellspacing="0" cellpadding="0" border="0" class="el-table__header" style="width: 100%;">
      <thead class="has-gutter"><tr class="">
      <th colspan="1" rowspan="1" class="el-table_1_column_1 is-leaf" width="40">
		  <div class="cell">
			<el-checkbox :indeterminate="isIndeterminate" :true-label="1" :false-label="0" :value="0" v-model="isCheckAll" @change="checkAllChange"></el-checkbox>
		  </div>
	  </th>
      <th colspan="1" rowspan="1" class="el-table_1_column_2 is-leaf" width="60"><div class="cell">id</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="140"><div class="cell">活动商家</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="200"><div class="cell">活动</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="160"><div class="cell">起止日期</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="120"><div class="cell">强制获取定位</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="120"><div class="cell">收集用户资料</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="80"><div class="cell">活动状态</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="200"><div class="cell">销售地区</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width=""><div class="cell">添加时间</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="100"><div class="cell">操作</div></th>
	  </tr>
    </thead>
</table>
    </div>
    <div class="el-table__body-wrapper is-scrolling-none"><table v-for="(item,index) in activitys" cellspacing="0" cellpadding="0" border="0" class="el-table__body el-table__body___expand" style="width:100%;">
      <tbody>
        <template  >
        <tr class="el-table__row el-table__row___expand">
        <td rowspan="1" colspan="1" class="el-table_1_column_1" width="40"><div class="cell">
            <el-checkbox v-model="checks[index]" :true-label="item.id" :false-label="0" :value="item.id" @change="checkChange"></el-checkbox>
          </div>
        </td>
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="60"><div class="cell">{{item.id}}</div></td>
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="140"><div class="cell">{{item.merchantId}}</div></td>
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="200"><div class="cell">{{item.name}}</div></td>
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="160"><div class="cell">
																	<div>{{item.startTime | fmtTime('yyyy-MM-dd hh:mm:ss')}}</div>
																	<div>{{item.endTime | fmtTime('yyyy-MM-dd hh:mm:ss')}}</div>
																	</div>
		  </td>
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="120"><div class="cell">{{item.forceGetLocation}}</div></td>
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="120"><div class="cell">{{item.forceConsumerInfo}}</div></td>
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="80"><div class="cell">{{item.enable}}</div></td>
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="200"><div class="cell">{{item.province}}-{{item.city}}-{{item.district}}</div></td>
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width=""><div class="cell">{{item.createTime | fmtTime('yyyy-MM-dd hh:mm:ss')}}</div></td>
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="100"><div class="cell">
			<router-link :to="{path:'/activity/edit?id='+item.id}" class="operator-link">编辑</router-link>
				<el-popover class="operator" placement="left-start" width="160" v-model="isDeletePopoversShow[index]">
					 <p>确定删除？</p>
					 <div style="text-align: center; margin: 0">
					   <div class="deletecomponent-btn-cancel" :data-index="index" @click="closeDeletePopover(index)">取消</div>
					   <div class="deletecomponent-btn-delete" :data-index="index" @click="deleteActivity(item.id)">确定</div>
					 </div>
					 <el-button slot="reference" type="text" size="small" class="mg-l-10">删除</el-button>
				 </el-popover>
			
		  </div></td>
        </tr>
        </template>
      </tbody>
    </table>
  </div>
  </div>
  <el-dialog title="小程序码" :visible.sync="isShowGoodsQrcode" width="200px">
      <el-row type="flex" justify="center" align="middle">
        <el-image   style="width: 120px; height: 120px"      :src="siteInfo.attachurl+qrcode"      fit="fill"></el-image>
      </el-row>
  </el-dialog>
<el-dialog title="推荐商品" :visible.sync="isShowRecommend" width="700px">
    <el-form label-width="120px">
      <el-row type="flex" justify="start" align="middle">
         <el-form-item label="推荐时段">
           <template>
           <el-date-picker format="yyyy-MM-dd HH:mm" v-model="recommendTimeRange" type="datetimerange" range-separator="至" start-placeholder="开始日期" end-placeholder="结束日期" size="small"></el-date-picker>
           </template>
         </el-form-item>
      </el-row>
      <el-row type="flex" justify="center" align="middle" class="mg-t-20">
          <el-col class="text-center">
              <el-button @click="doBatOp" type="primary" size="small">确定</el-button>
              <el-button @click="isShowRecommend=false" size="small" class="mg-l-50">取消</el-button>
          </el-col>
      </el-row>
    </el-form>
</el-dialog>
  </div>
  </template>
  <script>
import Clipboard  from 'clipboard'
 import Vue from 'vue';
  export default {
      data() {
        return {
			isDeletePopoversShow:[],
         activitys:[],
		 searchForm:{},
		 checks:[]
        }
  },
  computed:{
    siteInfo:function(){return this.$store.state.siteInfo},
    account:function(){return this.$store.state.account},
    siteSettings:function(){return this.$store.state.siteSettings},
    settings:function(){return this.$store.state.settings},
    accounts:function(){return this.$store.state.accounts}
  },
  methods:{
    calcTicketPrice:function(goods){
      if (goods.skus.length>1){
        if (goods.skus[0].ticket_pricerule==1){
           return goods.skus[0].ticket_retail_price_low+'起';
        }else{
           return goods.skus[0].ticket_retail_price_low+Vue.filter('getPlusOrMinusValue')(goods.skus[0].ticket_priceexpression)+'起';
        }
      }else if (goods.skus[0].ticket_ismultiprice==1){
        if (goods.skus[0].ticket_pricerule==1){
           return goods.skus[0].ticket_retail_price_low+'起';
        }else{
           return goods.skus[0].ticket_retail_price_low+Vue.filter('getPlusOrMinusValue')(goods.skus[0].ticket_priceexpression)+'起';
        }
      }else{
        if (goods.skus[0].ticket_pricerule==1){
           return goods.skus[0].ticket_retail_price_low;
        }else{
           return goods.skus[0].ticket_retail_price_low+Vue.filter('getPlusOrMinusValue')(goods.skus[0].ticket_priceexpression)+'起';
        }
      }
    },
  	closeDeletePopover:function(index){
      this.$set(this.isDeletePopoversShow,index,false)
    },
  	checkChange:function(){
  	  var vm=this,length=0;
  	  vm.checks.forEach(item=>{
  	  	  if (item>0){
  	  	  	 length++;
  	  	  }
  	  })
  	  vm.isCheckAll=length==vm.goodss.length?1:0;
  	  vm.isIndeterminate = length > 0 && length < vm.goodss.length?true:false;
  	},
  	checkAllChange:function(value){
  	  var vm=this;
  	  if (value==1){
  	  	 vm.checkAll()
  	  }else{
	       vm.unCheckAll()
  	  }
  	},
    doBatOp:function(){
      var vm=this;
      if (!vm.batOp){
        vm.$message.error('请选择处理方式')
        return;
      }
      if (vm.checks.findIndex(item=>{return item>0})===-1){
        vm.$message.error('请至少选择一个商品')
        return;
      }
      vm.checks=vm.checks.filter(item=>item);
      if (vm.batOp=='enable'){
        vm.http('post','goods.goods.changeenable',{id:vm.checks,op:vm.batOp}).then(res=>{
           res.list.forEach((item,index)=>{
               vm.goodss[vm.goodss.findIndex(value=>value.id==item.id)].enable=item.enable
           })
           vm.checks=vm.checks.map(item=>0);
           vm.$message.success(res.message)
        })
      }
      if (vm.batOp=='disable'){
        vm.http('post','goods.goods.changeenable',{id:vm.checks,op:vm.batOp}).then(res=>{
           res.list.forEach((item,index)=>{
               vm.goodss[vm.goodss.findIndex(value=>value.id==item.id)].enable=item.enable
           })
           vm.checks=vm.checks.map(item=>0);
           vm.$message.success(res.message)
        })
      }
      if (vm.batOp=='delete'){
        vm.http('post','goods.goods.delete',{id:vm.checks}).then(res=>{
           res.list.forEach((item,index)=>{
               vm.goodss.splice(vm.goodss.findIndex(value=>value.id==item.id),1);
           })
           vm.checks=vm.checks.map(item=>0);
           vm.$message.success(res.message)
        })
      }
      vm.isCheckAll=0
    },
    goRoute:function(path){
      this.$router.push({path})
    },
    searchGoods:function(page){
      let vm=this,params={},e=event||window.event
      if (e.currentTarget.dataset.name=='search'){
          params=this.searchForm
          params.page=vm.currentPage=1
      }else if (e.currentTarget.dataset.name=='all'){
          this.searchForm={};
          params=this.searchForm
          params.page=vm.currentPage=1
      }else{
          params=this.searchForm
          params.page=vm.currentPage=page
      }
      vm.$store.commit('saveLoading',true);
      vm.http('post','goods.goods.main',params).then(res=>{
         vm.goodss=res.goodss
         vm.total=parseInt(res.total)
         vm.currentPage=params.page;
         setTimeout(function(){vm.$store.commit('saveLoading',false)},500)
      })
    },
    timeStamp:function(){
      return new Date().getTime().toString().substr(0,10)
    },
    changeEnable:function(index){
      let vm=this,id=vm.goodss[index].id,op
      op=vm.goodss[index].enable==1?'disable':'enable';
      vm.http('post','goods.goods.changeEnable',{id,op}).then(res=>{
        if (res.errno!=0){
          vm.$message.error(res.message)
        }else{
          vm.goodss[vm.goodss.findIndex(item=>item.id==res.id)].enable=res.enable;
        }
      })
    },
    showGoodsQrcode:function(index){
      let vm=this,id=this.goodss[index].id,page='/pages/goods/detail',params={id},ispreview=1,isweappqrcode=1
      vm.http('post','goods.goods.getweappcode',{page,id,ispreview,isweappqrcode}).then(res=>{
         if (res.errno!=0){
            this.$message({
              type: 'error',
              message:res.message
            })
         }else{
            vm.qrcode=res.weappcode_url
            vm.isShowGoodsQrcode=true;
         }
      })
    },
    deleteGoods:function(index){
      let vm=this,id=this.goodss[index].id,params={id}
      this.$set(this.isDeletePopoversShow,index,false)
      vm.http('post','goods.goods.delete',params).then(res=>{
             if (res.errno!=0||res.isdelete==0){
                this.$message({
                  type: 'error',
                  message:res.message
                })
                return;
             }
              vm.goodss.splice(vm.goodss.findIndex(item=>item.id==res.id),1)
              this.$message({
                type: 'success',
                message:res.message
              })
    })
    },
    checkAll:function(){
      let vm=this
      vm.goodss.forEach((item,index)=>{
         vm.$set(vm.checks,index,vm.goodss[index].id)
      })
      vm.isIndeterminate = false;
    },
    unCheckAll:function(){
      let vm=this
      vm.goodss.forEach((item,index)=>{
         vm.$set(vm.checks,index,0)
      })
      vm.isIndeterminate = false;
    },
	deleteActivity:function(id){
		let vm=this;
		vm.http('post','activity/delete',{id}).then(res=>{
		   if (res.errNo!=0){
		      this.$message({
		        type: 'error',
		        message:res.message
		      })
		   }else{
			  var fIndex=vm.activitys.findIndex(item=>item.id==id);
			  vm.activitys.splice(fIndex,1);
		      this.$message({
		        type: 'success',
		        message:res.message
		      })
		   }
		})
	}
  },
  mounted:function(){
    let vm=this;
  },
  beforeRouteLeave :function(to,from,next){
    let vm=this
    vm.$store.commit('saveLoading',true);
    vm.$nextTick(function(){setTimeout(function(){next(true)},300)})
  },
  beforeRouteEnter:function(to,from,next){
    let vm=this
    next(function(vm){
		  vm.visibility=1;
		  vm.$store.commit('saveLoading',false)
    })
  },
  }
</script>
<style scoped="">
.el-table__body{table-layout:auto;}
.goods-sell-info{font-size: 12px}
.form-bottom-fixed-box{padding: 0 15px;z-index: 1;}
.object-thumb{width: 60px;height:37.5px ;display: block;}
</style>
