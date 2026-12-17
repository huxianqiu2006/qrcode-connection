<template>
<div class="container-main-box-body" :style="{visibility:(visibility?'':'hidden')}">
<el-row type="flex">
	<el-col :span="24" class="text-right"><!-- v-if="permissions.modify" -->
		<el-button   type="primary"  size="small" @click="goRoute('/accountmanage/activity/modify')">创建活动</el-button>
	</el-col>
</el-row>
<div class="el-table el-table--fit el-table--enable-row-hover el-table--enable-row-transition mg-t-20">
<div class="el-table__header-wrapper">
<table cellspacing="0" cellpadding="0" border="0" class="el-table__header" style="width: 100%;">
      <thead class="has-gutter"><tr class="">
      <th colspan="1" rowspan="1" class="el-table_1_column_2 is-leaf" width="100"><div class="cell">id</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="180"><div class="cell">账号</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="260"><div class="cell">标题</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="260"><div class="cell">起止时间</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="140"><div class="cell">类型</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="120"><div class="cell">产品</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="120"><div class="cell">二维码数量</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="80"><div class="cell">状态</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width=""><div class="cell">创建时间</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="160"><div class="cell">操作</div></th>
	  </tr>
    </thead>
</table>
    </div>
    <div class="el-table__body-wrapper is-scrolling-none"><table v-for="(item,index) in activitys" cellspacing="0" cellpadding="0" border="0" class="el-table__body el-table__body___expand" style="width:100%;">
      <tbody>
        <tr class="el-table__row el-table__row___expand">
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="100"><div class="cell">{{item.id}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="180"><div class="cell">{{item.account_name}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="260"><div class="cell">{{item.title}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="260"><div class="cell">
				<div class="text-primary">{{item.start_time | formatDateTime('yyyy-MM-dd hh:mm:ss')}}</div>
				<div class="mg-t-10 text-primary">{{item.end_time | formatDateTime('yyyy-MM-dd hh:mm:ss')}}</div>
		  </div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="140"><div class="cell">{{config.activityTypes.find(val=>val.id==item.type).name}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="120"><div class="cell">{{item.product_id}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="120"><div class="cell">{{item.qrcode_number}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="80"><div class="cell">
			<el-tag v-if="item.is_stop==0" type="primary" size="small">进行</el-tag>
			<el-tag v-else type="danger" size="small">停止</el-tag>
		  </div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="">
			  <div class="cell">
					{{item.created_at | formatDateTime('yyyy-MM-dd hh:mm:ss')}}
			  </div>
		  </td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="160">
		  <div class="cell">
			  <div>
				  <router-link   :to="{path:`/activity/modify?id=`+item.id}" class="link-wrapper link-primary link-primary___small">修改</router-link>
				  <router-link   :to="{path:`/activity/ui?id=`+item.id}" class="link-wrapper link-primary link-primary___small">前台界面</router-link>
				  <template >
					  <el-popover v-if="!item.is_stop" class="link-wrapper" placement="left-start" width="160" v-model="popovers['stop'][item.id]">
						<p>确定停用？</p>
						<div style="text-align: center; margin: 0">
						   <el-button size="mini" type="primary" name="stop" :id="item.id" @click="stopActivity($event.currentTarget)">确定</el-button>
						   <el-button size="mini" name="stop" :id="item.id"  @click="closePopover($event.currentTarget)">取消</el-button>
						</div>
						<el-button slot="reference" type="text" class="mg-l-10">停用</el-button>
					  </el-popover>
					  <el-popover v-else class="link-wrapper" placement="left-start" width="160" v-model="popovers['stop'][item.id]">
						<p>确定启用？</p>
						<div style="text-align: center; margin: 0">
						   <el-button size="mini" type="primary" name="stop" :id="item.id" @click="stopActivity($event.currentTarget)">确定</el-button>
						   <el-button size="mini" name="stop" :id="item.id"  @click="closePopover($event.currentTarget)">取消</el-button>
						</div>
						<el-button slot="reference" type="text" class="mg-l-10">启用</el-button>
					  </el-popover>
				  </template>
			  </div>
			  <div>
				  <router-link   :to="{path:`/accountmanage/activityqrcode?ac_id=`+item.id}" class="link-wrapper link-primary link-primary___small">码段</router-link>
				  <router-link   :to="{path:`/accountmanage/winningprize?ac_id=`+item.id}" class="link-wrapper link-primary link-primary___small">中奖</router-link>
			  </div>
		   </div>
		  </td>
		</tr>
		</tbody>
		</table>
	</div>		  
		  </div>
<el-row type="flex"  align="middle">
  <el-col :span="2">
  <el-pagination @current-change="searchActivity" :page-size="pageSize" :current-page.sync="currentPage" background layout="prev,pager,next" :total="total" class="mg-t-20"></el-pagination>
  </el-col>
</el-row>
</div>
</template>
<script>
  export default {
      data() {
        return {
          total:0,
          activitys:[],
          searchForm:{},
          page:'',
          currentPage:1,
          disablePopovers:[],
		  pageSize:null,
		  permissions:{'activitys':{}},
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
	switchActivity:function(id){
		let params={id:id}
		vm.http.post('accountmanage/activity/switch',params).then(res=>{
		   if (res.errorNo!=0){
			  this.$message({
				type: 'error',
				message:res.message
			  })
			  return;
		   }
		   this.$message({
					type: 'success',
					message:res.message,
					duration:2000,
					onClose:function(){
						vm.$router.push({path:'/data_analysis'})
					}
		   })
		})
	},
	searchActivity:function(page){
        let vm=this,params={}
		params.page=page
        vm.http.get('accountmanage/activity/index',params).then(res=>{
               if (res.errorNo!=0){
                  this.$message({
                    type: 'error',
                    message:res.message
                  })
				  return;
               }
			   vm.activitys=res.data.activitys
		       vm.total=parseInt(res.data.total)
			   vm.pageSize=res.data.pageSize;
			   vm.permissions=res.data.permissions;
            })
    },
    stopActivity:function(element){
        let vm=this,params={},id=element.id,index=vm.activitys.findIndex(item=>item.id==id)
		params={id:id}
        vm.http.post('accountmanage/activity/stop',params).then(res=>{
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
			   vm.$set(vm.activitys[index],'is_stop',res.data.is_stop)
            })
    }
  },
  mounted:function(){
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
      vm.http.get('accountmanage/activity',params).then(res=>{
           vm.activitys=res.data.activitys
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