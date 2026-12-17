<template>
<div class="container-main-box-body" :style="{visibility:(visibility?'':'hidden')}">
<el-row type="flex">
	<el-col :span="18" class="text-right">
		<el-form ref="searchForm" :inline="true" label-width="220px" :model="searchForm" >
      <el-row type="flex"  align="middle">
          <el-form-item prop="keyword" >
            <el-input size="small" v-model="searchForm.keyword"></el-input>
          </el-form-item>
          <el-form-item>
            <el-button size="small" name="search" type="primary" @click="searchData($route.path,'searchForm')">搜索</el-button>
            <el-button size="small" name="all" @click="searchData($route.path,'searchForm')">所有</el-button>
          </el-form-item>
      </el-row>
    </el-form>
	</el-col>
	<el-col :span="6" class="text-right">
		<el-button  type="primary"  size="small" @click="goRoute('/account/modify')">新增公众号</el-button>
	</el-col>
</el-row>
<div class="el-table el-table--fit el-table--enable-row-hover el-table--enable-row-transition mg-t-20">
<div class="el-table__header-wrapper">
<table cellspacing="0" cellpadding="0" border="0" class="el-table__header" style="width: 100%;">
      <thead class="has-gutter"><tr class="">
      <th colspan="1" rowspan="1" class="el-table_1_column_2 is-leaf" width="100"><div class="cell">Id</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="100"><div class="cell">头像</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="140"><div class="cell">二维码</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="260"><div class="cell">名称</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="260"><div class="cell">AppId</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="140"><div class="cell">原始Id</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="120"><div class="cell">类型</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="100"><div class="cell">活动</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width=""><div class="cell">创建时间</div></th>
      <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="140"><div class="cell">操作</div></th>
	  </tr>
    </thead>
</table>
    </div>
    <div class="el-table__body-wrapper is-scrolling-none"><table v-for="(item,index) in accounts" cellspacing="0" cellpadding="0" border="0" class="el-table__body el-table__body___expand" style="width:100%;">
      <tbody>
        <tr class="el-table__row el-table__row___expand">
          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="100"><div class="cell">{{item.id}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="100"><div class="cell">
			<el-image :src="config.attachments+item.avatar" class="avatar border-redius-10-percent" fit="fill"></el-image>
		  </div>
		  </td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="140"><div class="cell">
		  <el-image :src="config.attachments+item.qrcode" class="qrcode border-redius-10-percent" fit="fill"></el-image>
		  </div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2" width="260"><div class="cell">{{item.name}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2" width="260"><div class="cell">{{item.app_id}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2" width="140"><div class="cell">{{item.original_id}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2" width="120"><div class="cell">{{config.levels.find(val=>val.id==item.level).name}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2" width="100"><div class="cell">
		  	<el-link  @click="routeTo(`/activity?accountId=`+item.id)" type="primary" :underline="false">{{item.count_activity}}</el-link>
		  </div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width=""><div class="cell">{{item.created_at | formatDateTime('yyyy-MM-dd hh:mm:ss')}}</div></td>
		  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="140"><div class="cell">
					  <div>
						  <el-button type='text' size="mini"  @click="goRoute(`/account/modify?accountId=`+item.id)">编辑</el-button>
						  <el-button type='text' size="mini" @click="goRoute(`/account/setting?accountId=`+item.id)" class="link-wrapper link-primary link-primary___small">设置</el-button>
							<el-popover class="link-wrapper" placement="left-start" width="160" v-model="popovers['deleteAccount'][item.id]">
								<p>确定删除？</p>
								<div style="text-align: center; margin: 0">
								   <el-button size="mini" type="primary"  @click="deleteAccount(item.id)">确定</el-button>
								   <el-button size="mini" name="disable"  @click="closePopover('deleteAccount',item.id)">取消</el-button>
								</div>
								<el-button slot="reference"  type="text" size="mini" class="mg-l-10">删除</el-button>
							</el-popover>
						</div>
						<div>
							<el-button type='text' size="mini" @click="goRoute(`/account/index?accountId=`+item.id)" class="link-wrapper link-primary link-primary___small">进入管理</el-button>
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
  <el-pagination @current-change="pagination" :page-size="pageSize" :current-page="currentPage" background layout="prev,pager,next" :total="total" class="mg-t-20"></el-pagination>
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
      searchForm:{keyword:''},
      page:'',
      currentPage:1,
		  pageSize:null,
		  permissions:{'accounts':{}},
    }
  },
  watch:{
  		'$route.query': {
      handler(newQuery, oldQuery) {
        // 这里可以写你的逻辑
        let vm=this;
        if (newQuery.page){
        	 vm.currentPage=newQuery.page
        }else{
        	 vm.currentPage=1
        }
        if (!newQuery.hasOwnProperty('keyword')||newQuery.keyword==''){
        	  vm.searchForm.keyword=''
        }
        vm.loadData();
      },
      // 深度观察监听器
      deep: true,
      immediate:true
    	}
  },
  computed:{
    config:function(){return this.$store.state.config},
    setting:function(){return this.$store.state.setting},
    user:function(){return this.$store.state.user},
  },
  methods:{
	switchAccount:function(id){
		let params={id:id}
		vm.http.post('account/switch',params).then(res=>{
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
    pagination:function(page){
    	 delete this.$route.query.page
    	 this.routeTo(this.$route.path+'?'+Object.keys(this.$route.query).map((key) =>{return `${key}=${this.$route.query[key]}`;}).join('&')+'&page='+page)
    },
    loadData:function(){
    	  let vm=this;
    	  let params=vm.$route.query;
	      vm.http.get('account/index',params).then(res=>{
	           vm.accounts=res.data.accounts
	           vm.total=parseInt(res.data.total)
					   vm.pageSize=res.data.pageSize;
					   vm.permissions=res.data.permissions;
	           vm.$nextTick(function(){
	               vm.visibility=1;
	               vm.$store.commit('saveLoading',false)
	           })
	      })
    },
    deleteAccount:function(id){
        let vm=this,params={},index=vm.accounts.findIndex(item=>item.id==id)
				params={id:id}
        vm.http.post('account/delete',params).then(res=>{
					    this.closePopover('deleteAccount',id)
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
					    this.accounts.splice(index,1)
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
    next()
  }
}
</script>
<style scoped>
.avatar{width: 40px;height:40px;}
.qrcode{width: 70px;height:70px;}
</style>