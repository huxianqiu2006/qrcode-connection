<template>
<div class="container-main-box-body" :style="{visibility:(visibility?'':'hidden')}">
<el-row type="flex">
	<el-col :span="24" class="text-right"><!-- v-if="permissions.modify" -->
		<el-button   type="primary"  size="small" @click="goRoute('/console/distribute/modify')">新增分发</el-button>
	</el-col>
</el-row>
<div class="el-table el-table--fit el-table--enable-row-hover el-table--enable-row-transition mg-t-20">
<div class="el-table__header-wrapper">
<table cellspacing="0" cellpadding="0" border="0" class="el-table__header" style="width: 100%;">
      <thead class="has-gutter"><tr class="">
      <th colspan="1" rowspan="1" class="el-table_1_column_2 is-leaf" width="100"><div class="cell">id</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="200"><div class="cell">账号</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="100"><div class="cell">起始编号</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="100"><div class="cell">结束编号</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="100"><div class="cell">数量</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="120"><div class="cell">已分发数量</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width=""><div class="cell">创建时间</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="140"><div class="cell">操作</div></th>
	  </tr>
    </thead>
</table>
    </div>
    <div class="el-table__body-wrapper is-scrolling-none"><table v-for="(item,index) in distributes" cellspacing="0" cellpadding="0" border="0" class="el-table__body el-table__body___expand" style="width:100%;">
      <tbody>
        <tr class="el-table__row el-table__row___expand">
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="100"><div class="cell">{{item.id}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="200"><div class="cell">{{accounts.find(val=>val.id==item.account_id).name}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="100"><div class="cell">
				{{item.start_number}}
		  </div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="100"><div class="cell">{{item.end_number}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="100"><div class="cell">{{item.number}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="120"><div class="cell">{{item.qrcode_number}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width=""><div class="cell">{{item.created_at | formatDateTime('yyyy-MM-dd hh:mm:ss')}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="140">
			  <div class="cell">
				  <el-popover v-if="!item.is_delete" class="link-wrapper" placement="left-start" width="160" v-model="popovers['delete'][item.id]">
					<p>确定删除？</p>
					<div style="text-align: center; margin: 0">
					   <el-button size="mini" type="primary" name="delete" :id="item.id" @click="deleteDistribute($event.currentTarget)">确定</el-button>
					   <el-button size="mini" name="delete" :id="item.id"  @click="closePopover($event.currentTarget)">取消</el-button>
					</div>
					<el-button slot="reference" type="text" class="mg-l-10">删除</el-button>
				  </el-popover>
			   </div>
		  </td>
		</tr>
		</tbody>
		</table>
	</div>		  
		  </div>
<el-row type="flex"  align="middle">
  <el-col :span="2">
  <el-pagination @current-change="searchDistribute" :page-size="pageSize" :current-page.sync="currentPage" background layout="prev,pager,next" :total="total" class="mg-t-20"></el-pagination>
  </el-col>
</el-row>
</div>
</template>
<script>
  export default {
      data() {
        return {
          total:0,
          distributes:[],
          searchForm:{},
          page:'',
          currentPage:1,
		  pageSize:null,
		  permissions:{'distributes':{}},
        }
      },
  watch:{
  },
  computed:{
    config:function(){return this.$store.state.config},
    user:function(){return this.$store.state.user},
    g:function(){return this.$store.state.g},
  },
  methods:{
	searchDistribute:function(page){
        let vm=this,params={}
		params.page=page
        vm.http.get('console/distribute/index',params).then(res=>{
               if (res.errNo!=0){
                  this.$message({
                    type: 'error',
                    message:res.message
                  })
				  return;
               }
			   vm.accounts=res.accounts
			   vm.distributes=res.distributes
		       vm.total=parseInt(res.total)
			   vm.pageSize=res.pageSize;
			   vm.permissions=res.permissions;
            })
    },
    deleteDistribute:function(element){
        let vm=this,params={},id=element.id,index=vm.distributes.findIndex(item=>item.id==id)
		params={id:id}
        vm.http.post('console/distribute/delete',params).then(res=>{
			   this.closePopover(element)
               if (res.errNo!=0){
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
			   vm.distributes.splice(index,1)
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
      vm.http.get('console/distribute/index',params).then(res=>{
        console.log(VueCookies.get('ac_id'))
		   vm.accounts=res.accounts
           vm.distributes=res.distributes
           vm.total=parseInt(res.total)
		   vm.pageSize=res.pageSize;
		   vm.permissions=res.permissions;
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