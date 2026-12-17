<template>
<div class="container-main-box-body" :style="{visibility:(visibility?'':'hidden')}">
<el-row type="flex" justify="end">
	<el-col :span="22" >
		<template v-for="(item,index) in categorys">
			<template v-if="item.parentId==0">
				<el-row type="flex" class="nav">
					<el-col :span="2" >
						<el-button  :disabled="true" size="small" @click="searchRzybg('nav',item.id)">[-]{{item.name}}</el-button>
					</el-col>
					<template v-for="(item1,index1) in categorys">
						<template v-if="item.id==item1.parentId">
							<el-col :span="2" >
								<el-button size="small" @click="searchRzybg('nav',item1.id)">{{item1.name}}</el-button>
							</el-col>
						</template>
					</template>	
				</el-row>
			</template>
		</template>
		<el-row type="flex" class="nav">
			<el-col :span="22" :offset="2">
				<el-button size="small" @click="searchRzybg('nav',0)">所有</el-button>
			</el-col>
		</el-row>
	</el-col>
	<el-col :span="2" class="text-right">
		<el-button type="primary" size="small"  @click.native="goRoute('/rzybg/edit')">新增认证或报告</el-button>
	</el-col>
</el-row>
<div class="el-table el-table--fit el-table--enable-row-hover el-table--enable-row-transition mg-t-20">
<div class="el-table__header-wrapper">
<table cellspacing="0" cellpadding="0" border="0" class="el-table__header" style="width: 100%;">
      <thead class="has-gutter"><tr class="">
      <th colspan="1" rowspan="1" class="el-table_1_column_2 is-leaf" width="60"><div class="cell">id</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="300"><div class="cell">名称</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="100"><div class="cell">图片</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="150"><div class="cell">排序</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width=""><div class="cell">更新时间</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="100"><div class="cell">操作</div></th>
	  </tr>
    </thead>
</table>
    </div>
    <div class="el-table__body-wrapper is-scrolling-none"><table v-for="(item,index) in rzybgs" cellspacing="0" cellpadding="0" border="0" class="el-table__body el-table__body___expand" style="width:100%;">
      <tbody>
        <template  >
        <tr class="el-table__row el-table__row___expand">
        
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="60"><div class="cell">{{item.id}}</div></td>
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="300"><div class="cell">{{idAsKeyCategorys[idAsKeyCategorys[item.categoryId].parentId].name}}-{{idAsKeyCategorys[item.categoryId].name}}-{{item.name}}</div></td>
		  
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="100">
				<div class="cell">
					<el-image :src="siteInfo.storageUrl+item.thumb" style="width:60px;padding:10px 0"></el-image>
				</div>
		  </td><td colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="150"><div class="cell">{{item.sort}}</div></td>
		  <td colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width=""><div class="cell">{{item.updateTime | fmtTime('yyyy-MM-dd hh:mm:ss')}}</div></td>
		  <td colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="100"><div class="cell">
							<router-link  :to="{path:`/rzybg/edit?id=`+item.id}" class="link-wrapper link-primary link-primary___small">编辑</router-link>
							<el-popover class="link-wrapper" placement="left-start" width="160" v-model="isDeletePopoversShow[index]">
									 <p>确定删除？</p>
									 <div style="text-align: center; margin: 0">
									   <el-button size="mini"  @click="closeDeletePopover(index)">取消</el-button>
									   <el-button size="mini" type="danger" @click="deleteRzybg(item.id,index)">确定</el-button>
									 </div>
									 <el-button slot="reference" type="text" size="small" >删除</el-button>
							</el-popover>
			</div></td>
        </tr>
        </template>
      </tbody>
    </table>
  </div>
  </div>
  <el-pagination @current-change="(val)=>searchRzybg('pagination',val)" :page-size="pageSize" :current-page.sync="currentPage" background layout="prev,pager,next" :total="total"></el-pagination>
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
         rzybgs:[],
		 categorys:[],
		 idAsKeyCategorys:{},
		 total:0,
		 currentPage:0,
		 pageSize:0,
		 currentCategoryId:0
        }
  },
  computed:{
	    siteInfo:function(){return this.$store.state.siteInfo},
	    config:function(){return this.$store.state.config},
	    setting:function(){return this.$store.state.setting},
  },
  methods:{
  	closeDeletePopover:function(index){
      this.$set(this.isDeletePopoversShow,index,false)
    },
    goRoute:function(path){
      this.$router.push({path})
    },
    searchRzybg:function(source,value){
      let vm=this,params={},e=event||window.event
	  if (source=='nav'){
		  params.categoryId=value
	  }else if (source=='pagination'){
		  params.page=value
	  }
      vm.http.post('rzybg',params).then(res=>{
         vm.rzybgs=res.rzybgs
         vm.total=parseInt(res.total)
		 vm.categorys=res.categorys
		 if (source=='nav'){
		 		  vm.currentCategoryId=value
		 }else if (source=='pagination'){
		 		  vm.currentPage=value;
		 }
      })
    },
	deleteRzybg:function(id,index){
		let vm=this,param={},e=event||window.event;
		vm.http.post('rzybg/delete',{id}).then(res=>{
		   if (res.errNo!=0){
		      vm.$message({
		        type: 'error',
		        message:res.message
		      })
		   }else{
			 param.page=vm.currentPage
			  vm.http.post('rzybg',param).then(res=>{
				   vm.rzybgs=res.rzybgs;
				   vm.total=res.total
					vm.categorys=res.categorys
				})
				vm.$message({
				  type: 'success',
				  message:res.message,
				  duration:1000
				})
			}
			vm.isDeletePopoversShow[index]=0;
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
    vm.http.get('rzybg').then(res=>{
		 vm.rzybgs=res.rzybgs
		 vm.total=res.total
		 vm.categorys=res.categorys
		 vm.idAsKeyCategorys=res.idAsKeyCategorys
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
.nav:nth-child(n+2){margin-top: 10px;}
</style>
