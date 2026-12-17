<template>
<div class="container-main-box-body" :style="{visibility:(visibility?'':'hidden')}">
<el-row type="flex">
	<el-col :span="24" class="text-right"><!-- v-if="permissions.modify" -->
		<el-button   type="primary"  size="small" @click="goRoute('/platform/qrcodeuserallocation/modify')">新增库存1</el-button>
	</el-col>
</el-row>
<div class="el-table el-table--fit el-table--enable-row-hover el-table--enable-row-transition mg-t-20">
<div class="el-table__header-wrapper">
<table cellspacing="0" cellpadding="0" border="0" class="el-table__header" style="width: 100%;">
      <thead class="has-gutter"><tr class="">
      <th colspan="1" rowspan="1" class="el-table_1_column_2 is-leaf" width="80"><div class="cell">id</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="140"><div class="cell">用户名</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="300"><div class="cell">名称</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="200"><div class="cell">起始编号</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="200"><div class="cell">结束编号</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="200"><div class="cell">数量</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width=""><div class="cell">备注</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="160"><div class="cell">创建时间</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="140"><div class="cell">操作</div></th>
	  </tr>
    </thead>
</table>
    </div>
    <div class="el-table__body-wrapper is-scrolling-none"><table v-for="(item,index) in qrcodeUserAllocations" cellspacing="0" cellpadding="0" border="0" class="el-table__body el-table__body___expand" style="width:100%;">
      <tbody>
        <tr class="el-table__row el-table__row___expand">
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="80"><div class="cell">{{item.id}}</div></td>
      <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="140"><div class="cell">{{item.userName}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="300"><div class="cell">{{item.name}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="200"><div class="cell">
				{{item.startNumber}}
		  </div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="200"><div class="cell">{{item.endNumber}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="200"><div class="cell">{{item.number}}</div></td>

      <td rowspan="1" colspan="1" class="el-table_1_column_2  " width=""><div class="cell">{{item.remark}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="160"><div class="cell">{{item.createdAt | formatDateTime('yyyy-MM-dd hh:mm:ss')}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="140">
			  <div class="cell">
				  <router-link   :to="{path:`/platform/qrcodeuserallocation/modify?id=`+item.id}" class="link-wrapper link-primary link-primary___small">修改</router-link>
				  <el-popover v-if="!item.isDelete" class="link-wrapper" placement="left-start" width="160" v-model="popovers['delete'][item.id]">
					<p>确定删除？</p>
					<div style="text-align: center; margin: 0">
					   <el-button size="mini" type="primary" name="delete" :id="item.id" @click="deleteStorage($event.currentTarget)">确定</el-button>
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
  <el-pagination @current-change="searchStorage" :page-size="pageSize" :current-page.sync="currentPage" background layout="prev,pager,next" :total="total" class="mg-t-20"></el-pagination>
  </el-col>
</el-row>
</div>
</template>
<script>
  export default {
      data() {
        return {
          total:0,
          qrcodeUserAllocations:[],
          searchForm:{},
          page:'',
          currentPage:1,
    		  pageSize:null,
    		  permissions:{'storages':{}},
        }
      },
  watch:{
  },
  computed:{
    config:function(){return this.$store.state.config},
    setting:function(){return this.$store.state.setting},
    user:function(){return this.$store.state.user},
  },
  methods:{
	searchStorage:function(page){
        let vm=this,params={}
		    params.page=page
        vm.http.get('platform/qrcodeuserallocation/index',params).then(res=>{
               if (res.errorNo!=0){
                  this.$message({
                    type: 'error',
                    message:res.message
                  })
				          return;
               }
      			   vm.storages=res.data.storages
      		     vm.total=parseInt(res.data.total)
      			   vm.pageSize=res.data.pageSize;
      			   vm.permissions=res.data.permissions;
            })
    },
    deleteStorage:function(element){
        let vm=this,params={},id=element.id,index=vm.storages.findIndex(item=>item.id==id)
		    params={id:id}
        vm.http.post('platform/qrcodeuserallocation/delete',params).then(res=>{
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
			   vm.storages.splice(index,1)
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
      vm.http.get('platform/qrcodeuserallocation/index',params).then(res=>{
           vm.qrcodeUserAllocations=res.data.qrcodeUserAllocations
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