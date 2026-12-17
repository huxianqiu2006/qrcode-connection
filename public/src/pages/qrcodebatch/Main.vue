<template>
<div class="container-main-box-body" :style="{visibility:(visibility?'':'hidden')}">
<el-row type="flex">
	<el-col :span="20">
		<el-form ref="searchForm" :inline="true" :model="searchForm">
			<el-form-item label="选择账号" prop="account_id" v-if="user.role_level<=1">
				<el-select v-model="searchForm.account_id"   size="small" placeholder="请选择" @change="getActivity($event.currentTarget)">
				  <el-option v-for="(item,index) in accounts" :label="item.name" :value="item.id"></el-option>
				</el-select>
			</el-form-item>
			<el-form-item label="选择活动" prop="activity_id">
				<el-select v-model="searchForm.activity_id"  size="small" placeholder="请选择">
				  <el-option v-for="(item,index) in activitys" :label="item.title" :value="item.id"></el-option>
				</el-select>
			</el-form-item>
			<el-form-item>
				<el-button type="primary"  size="small" @click="submitForm('search','searchForm')">搜索</el-button>
				<el-button  size="small" @click="submitForm('reset','searchForm')">重置</el-button>
			</el-form-item>
		</el-form>
	</el-col>
	<el-col :span="4" class="text-right">
		<el-button   type="primary"  size="small" @click="goRoute('/qrcodebatch/modify')">新增批次</el-button>
	</el-col>
</el-row>
<div class="el-table el-table--fit el-table--enable-row-hover el-table--enable-row-transition mg-t-20">
<div class="el-table__header-wrapper">
<table cellspacing="0" cellpadding="0" border="0" class="el-table__header" style="width: 100%;">
      <thead class="has-gutter"><tr class="">
      <th colspan="1" rowspan="1" class="el-table_1_column_2 is-leaf" width="100"><div class="cell">id</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="200"><div class="cell">活动</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="100"><div class="cell">起始编号</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="100"><div class="cell">结束编号</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="100"><div class="cell">数量</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="120"><div class="cell">已使用</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="120"><div class="cell">库存类型</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width=""><div class="cell">创建时间</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="140"><div class="cell">操作</div></th>
	  </tr>
    </thead>
</table>
    </div>
    <div class="el-table__body-wrapper is-scrolling-none"><table v-for="(item,index) in qrcodes" cellspacing="0" cellpadding="0" border="0" class="el-table__body el-table__body___expand" style="width:100%;">
      <tbody>
        <tr class="el-table__row el-table__row___expand">
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="100"><div class="cell">{{item.id}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="200"><div class="cell">{{item.activity_name}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="100"><div class="cell">
				{{item.start_number}}
		  </div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="100"><div class="cell">{{item.end_number}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="100"><div class="cell">{{item.number}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="120"><div class="cell">{{item.used_number}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="120"><div class="cell">{{config.qrcodeDistributeTypes.find(value=>value.value==item.type).name}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width=""><div class="cell">{{item.created_at | formatDateTime('yyyy-MM-dd hh:mm:ss')}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="140">
			  <div class="cell">
				  <el-popover v-if="!item.is_delete" class="link-wrapper" placement="left-start" width="160" v-model="popovers['delete'][item.id]">
					<p>如果批次所属活动正在进行中，删除批次会导致批次二维码无法扫描，确定删除？</p>
					<div style="text-align: center; margin: 0">
					   <el-button size="mini" type="primary" name="delete" :id="item.id" @click="deleteQrcode($event.currentTarget)">确定</el-button>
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
  <el-pagination @current-change="(val)=>submitForm(val,'')" :page-size="pageSize" :current-page.sync="currentPage" background layout="prev,pager,next" :total="total" class="mg-t-20"></el-pagination>
  </el-col>
</el-row>
</div>
</template>
<script>
  export default {
      data() {
        return {
          total:0,
		  accounts:[],
		  account:{},
		  activity:{},
		  activitys:[],
          qrcodes:[],
          page:'',
          currentPage:1,
		  pageSize:null,
		  permissions:{'qrcodes':{}},
		  params:{},
		  query:{},
          searchForm:{account_id:'',activity_id:''},/* 
		  rules:{
			   account_id:[{ required: true, message: '请填写该项', trigger: 'blur' }],
			   activity_id:[{ required: true, message: '请填写该项', trigger: 'blur' }],
		  } */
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
	getActivity:function(){
		let vm=this;
		if (vm.user.role_level==1){
			if (vm.searchForm.account_id){
				vm.http.get('qrcodebatch/activity',{account_id:vm.searchForm.account_id}).then(res=>{
					vm.activitys=res.data.activitys
				})
			}
		}
	},
	submitForm:function(params,formName){
        let vm=this,data={}
		if (params=='search'){
			vm.params=vm.func.clone(vm.searchForm);
		}else if (params=='reset'){
			vm.searchForm=vm.func.convertDataType(vm.$route.query);
			vm.params=vm.func.clone(vm.$route.query);
		}else if (vm.func.type(params)=='number'){
			vm.params=vm.func.clone(vm.searchForm);
			vm.params.page=params;
		}
		vm.http.get('qrcodebatch/index',vm.params).then(res=>{
			   vm.accounts=res.data.accounts;
			   vm.activitys=res.data.activitys
			   vm.qrcodes=res.data.qrcodes
			   vm.total=parseInt(res.data.total)
			   vm.pageSize=res.data.pageSize;
			   vm.permissions=res.data.permissions;
			   if (vm.user.role_level==3){
				   vm.searchForm.account_id=vm.user.account_id
			   }
			   if (vm.user.role_level==1){
				   if (vm.$route.query.activity_id){
					  vm.searchForm.account_id=vm.activitys.find(item=>item.id==vm.$route.query.activity_id).account_id
				   }
			   }
		})
    },
    deleteQrcode:function(element){
        let vm=this,params={},id=element.id,index=vm.qrcodes.findIndex(item=>item.id==id)
		params={id:id}
        vm.http.post('qrcodebatch/delete',params).then(res=>{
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
			   vm.qrcodes.splice(index,1)
            })
    }
  },
  beforeRouteLeave:function(to,from,next){
    let vm=this
    vm.$store.commit('saveLoading',true);
    vm.$nextTick(function(){setTimeout(function(){next(true)},300)})
  },
  beforeRouteEnter:function(to,from,next){
    let vm=this;
    next(function(vm){
      vm.http.get('qrcodebatch/index',vm.$route.query).then(res=>{
		   vm.activitys=res.data.activitys
		   vm.qrcodes=res.data.qrcodes
           vm.total=parseInt(res.data.total)
		   vm.pageSize=res.data.pageSize;
		   vm.permissions=res.data.permissions;
		   vm.searchForm=vm.func.convertDataType(vm.$route.query);
		   if (vm.user.role_level==1){
			   vm.accounts=res.data.accounts;
			   if (vm.$route.query.activity_id){
				  vm.activity=res.data.activity
				  vm.account=res.data.account
				  vm.searchForm.account_id=vm.account.id
			   }
		   }else{
			   vm.account=res.data.account
			   if (vm.$route.query.activity_id){
				  vm.activity=res.data.activity
			   }
		   }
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