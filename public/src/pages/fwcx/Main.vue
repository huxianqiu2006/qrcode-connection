<template>
<div class="container-main-box-body" :style="{visibility:(visibility?'':'hidden')}">
<el-form :inline="true" label-width="80px" :model="searchForm" class="demo-form-inline search-form">
	<el-row>
		<el-col :span="24">
			<el-form-item label="防伪码" prop="keyword">
				<el-input v-model="searchForm.keyword" size="small" placeholder="名称"></el-input>
			</el-form-item>
			
				<el-form-item label-width="80px" label=" ">
					<el-button size="small" type="primary" data-name="search" @click.native="search('search')">搜索</el-button> 
				    <el-button size="small" type="default" data-name="all" @click.native="search('search','all')">全部</el-button>
				</el-form-item>
		</el-col>
	</el-row>
</el-form>
<div class="el-table el-table--fit el-table--enable-row-hover el-table--enable-row-transition">
<div class="el-table__header-wrapper">
<table cellspacing="0" cellpadding="0" border="0" class="el-table__header" style="width: 100%;">
      <thead class="has-gutter"><tr class="">
      <th colspan="1" rowspan="1" class="el-table_1_column_2 is-leaf" width="60"><div class="cell">id</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="160"><div class="cell">防伪码</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="220"><div class="cell">查询人openid</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="160"><div class="cell">查询人手机</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="150"><div class="cell">查询ip</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="80"><div class="cell">第几次</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width=""><div class="cell">返回信息</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="160"><div class="cell">查询时间</div></th>
	  </tr>
    </thead>
</table>
    </div>
    <div class="el-table__body-wrapper is-scrolling-none"><table v-for="(item,index) in logs" cellspacing="0" cellpadding="0" border="0" class="el-table__body el-table__body___expand" style="width:100%;">
      <tbody>
        <template  >
        <tr class="el-table__row el-table__row___expand">
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="60"><div class="cell">{{item.id}}</div></td>
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="160"><div class="cell">{{item.securityCode | formatCode}}</div></td>
		  <td colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="220"><div class="cell">{{item.openid}}</div></td>
		  <td colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="160"><div class="cell">{{item.mobile}}</div></td>
		  <td colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="150"><div class="cell">{{item.ip}}</div></td>
		  <td colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="80"><div class="cell">
			<el-tag type="success" size="small" v-if="item.sort==1">{{item.sort}}</el-tag>
			<el-tag type="warning" size="small" v-else>{{item.sort==-1?'多次':item.sort}}</el-tag>
		  </div></td>
		  <td colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width=""><div class="cell">{{item.apiMessage}}</div></td>
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="160"><div class="cell">{{item.createTime}}</div></td>
        </tr>
        </template>
      </tbody>
    </table>
  </div>
  </div>
  <el-pagination @current-change="(val)=>search('pagination',val)" :page-size="pageSize" :current-page.sync="currentPage" background layout="prev,pager,next" :total="total"></el-pagination>
  </div>
  </template>
  <script>
import Clipboard  from 'clipboard'
 import Vue from 'vue';
  export default {
      data() {
        return {
		 isDeletePopoversShow:[],
		 isCheckPopoversShow:[],
         logs:[],
		 total:0,
		 searchForm:{keyword:'',},
		 searchFormKeyword:'',
		 currentPage:0,
		 pageSize:0,
		 
        }
  },
  computed:{
	    siteInfo:function(){return this.$store.state.siteInfo},
	    config:function(){return this.$store.state.config},
	    setting:function(){return this.$store.state.setting},
  },
  methods:{
    search:function(from,value){
      let vm=this,params={}
	  if (from=='search'){
		  if (value!='all'){
			  if (!vm.searchForm.keyword){
				  vm.$message.error('请输入要搜索的码')
				  return;
			  }
			  vm.searchForm.keyword=vm.searchForm.keyword.replaceAll(' ','')
			  params.keyword=vm.searchForm.keyword
		  }else{
			  vm.searchForm.keyword=''
		  }
	  }
	  if (from=='pagination'){
		  params.page=value
		  if (vm.searchFormKeyword){
			  params.keyword=vm.searchFormKeyword
		  }
	  }
      vm.http.post('fwcx',params).then(res=>{
         vm.logs=res.logs
         vm.total=parseInt(res.total)
		 if (from=='search'){
			 if (value=='all'){
				 vm.searchFormKeyword=''
			 }else{
				 vm.searchFormKeyword=params.keyword
			 }
		 }
		 vm.currentPage=res.page
		 vm.pageSize=res.pageSize
      })
    },
  },
  mounted:function(){},
  beforeRouteLeave :function(to,from,next){
    let vm=this
    vm.$store.commit('saveLoading',true);
    vm.$nextTick(function(){setTimeout(function(){next(true)},300)})
  },
  beforeRouteEnter:function(to,from,next){
    let vm=this
    next(function(vm){
    vm.http.get('fwcx').then(res=>{
		   vm.logs=res.logs
		   vm.total=parseInt(res.total)
		   vm.currentPage=res.page
		   vm.pageSize=res.pageSize
         vm.$nextTick(function(){
           vm.visibility=1;
           vm.$store.commit('saveLoading',false)
         })
    }) 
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
