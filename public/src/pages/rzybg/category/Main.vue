<template>
<div class="container-main-box-body" :style="{visibility:(visibility?'':'hidden')}">
<el-row type="flex" justify="end">
	<el-col :span="24" class="text-right">
		<el-button type="primary" size="small"  @click.native="goRoute('/rzybg/category/edit')">添加栏目</el-button>
	</el-col>
</el-row>
<div class="el-table el-table--fit el-table--enable-row-hover el-table--enable-row-transition">
<div class="el-table__header-wrapper">
<table cellspacing="0" cellpadding="0" border="0" class="el-table__header" style="width: 100%;">
      <thead class="has-gutter"><tr class="">
      <th colspan="1" rowspan="1" class="el-table_1_column_2 is-leaf" width="60"><div class="cell">id</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="160"><div class="cell">栏目名称</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="60"><div class="cell">排序</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width=""><div class="cell">子栏目</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="100"><div class="cell">操作</div></th>
	  </tr>
    </thead>
</table>
    </div>
    <div class="el-table__body-wrapper is-scrolling-none"><table v-for="(item,index) in categorys" cellspacing="0" cellpadding="0" border="0" class="el-table__body el-table__body___expand" style="width:100%;">
      <tbody>
        <template  >
        <tr class="el-table__row el-table__row___expand">
        <td rowspan="1" colspan="1" class="el-table_1_column_1" width="60">
		  <div class="cell">{{item.id}}
          </div>
        </td>
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="160">
			  <div class="cell">
			  <span v-if="item.parentId==0">
				    <span v-if="item.child>0">[-]</span>
					<span v-else></span>
			  </span>
			  <span v-else>
			  	  <span>&nbsp;&nbsp;&nbsp;</span>
			  </span>
			  {{item.name}}
			  </div>
		  </td>
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="60">
				<div class="cell">{{item.sort}}</div>
		  </td>
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="">
				<div class="cell">{{item.child}}</div>
		  </td>
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="100">
		  <div class="cell">
				  <router-link :to="{path:`/rzybg/category/edit?id=`+item.id}" class="link-wrapper link-primary link-primary___small">修改</router-link>  
				  <el-popover class="link-wrapper" placement="left-start" width="160" v-model="isDeletePopoversShow[index]">
					  <p>确定删除分类吗？</p>
					  <div style="text-align:center;margin:0">
					   <el-button size="mini"  @click="closeDeletePopover(index)">取消</el-button>
					   <el-button size="mini" type="danger" @click="deleteCategory(item.id,index)">确定</el-button>
					  </div>
					  <el-button slot="reference" type="text" size="small">删除</el-button>
				  </el-popover>
		  </div></td>
        </tr>
        </template>
      </tbody>
    </table>
  </div>
  </div>
  <el-pagination @current-change="searchCategory" :page-size="pageSize" :current-page.sync="currentPage" background layout="prev,pager,next" :total="total" ></el-pagination>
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
         categorys:[],
		 teams:[],
		 total:0,
		 searchForm:{name:'',},
		 checks:[],
		 isIndeterminate:0,
		 batOp:'',
		 batOps:{'delete':'删除','check':'审核','uncheck':'不审核'},
		 pageSize:0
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
	deleteCategory:function(id,index){
		let vm=this,param={},e=event||window.event;
		vm.http.post('category/delete',{id}).then(res=>{
		   if (res.errNo!=0){
		      vm.$message({
		        type: 'error',
		        message:res.message
		      })
		   }else{
			  vm.http.get('category').then(res=>{
			  	 vm.categorys=res.categorys
			  	 vm.total=res.total
			  }) 
			}
			vm.$set(vm.isDeletePopoversShow,index,false)
		})
	},
    searchCategory:function(page){
      let vm=this,params={},e=event||window.event
      params.page=page
      vm.http.post('category',params).then(res=>{
		 vm.categorys=res.categorys
		 vm.total=res.total
		 vm.currentPage=params.page;
      })
    },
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
    vm.http.get('category').then(res=>{
		 vm.categorys=res.categorys
		 vm.total=res.total
		 vm.pageSize=res.pageSize
         vm.$nextTick(function(){
           vm.visibility=1;
           vm.$store.commit('saveLoading',false)
           vm.clipboard = new Clipboard('.route');
           vm.clipboard.on('success', e => {
              this.$message.success("复制成功");
           })
           vm.clipboard.on('error', e => {
              this.$message.warning("该浏览器不支持自动复制");
              vm.clipboard.destroy()
           })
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
.container-main-box-body:after{content: ' ';display:block;height:55px;}
.object-thumb{width: 60px;height:37.5px ;display: block;}
</style>
