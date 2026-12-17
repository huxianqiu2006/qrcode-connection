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
		<el-button  type="primary"  size="small" @click="goRoute('/user/modify')">新增管理员</el-button>
	</el-col>
</el-row>
<div class="el-table el-table--fit el-table--enable-row-hover el-table--enable-row-transition mg-t-20">
	<div class="el-table__header-wrapper">
	<table cellspacing="0" cellpadding="0" border="0" class="el-table__header" style="width: 100%;">
		  <thead class="has-gutter"><tr class="">
		  <th colspan="1" rowspan="1" class="el-table_1_column_2 is-leaf" width="100"><div class="cell">id</div></th>
		  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="150"><div class="cell">用户名</div></th>
		  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="150"><div class="cell">角色</div></th>
		  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="150"><div class="cell">上级代理商</div></th>
		  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="100"><div class="cell">公众号数</div></th>
		  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="120"><div class="cell">下级用户数</div></th>
		  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="150"><div class="cell">码段</div></th>
		  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="160"><div class="cell">最后登录</div></th>
		  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width=""><div class="cell">登录次数</div></th>
		  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="180"><div class="cell">创建时间</div></th>
		  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="140"><div class="cell">操作</div></th>
		  </tr>
		</thead>
	</table>
    </div>
    <div class="el-table__body-wrapper is-scrolling-none">
    	<table v-for="(item,index) in users" cellspacing="0" cellpadding="0" border="0" class="el-table__body el-table__body___expand" style="width:100%;">
      <tbody>
        <tr class="el-table__row el-table__row___expand">
          <td rowspan="1" colspan="1" class="el-table_1_column_2" width="100"><div class="cell">{{item.id}}</div></td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2" width="150"><div class="cell">{{item.user_name}}</div></td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2" width="150"><div class="cell">{{config.roles.find(value=>value.level==item.role_level).cnName}}</div></td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2" width="150"><div class="cell" v-if="item.role_level==config.userManageRoleLevel">{{item.agent_name}}</div></td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2" width="100"><div class="cell" v-if="item.role_level==config.userManageRoleLevel||   item.role_level==config.userAgentRoleLevel">
				  	<el-link  @click="routeTo(`/account?userId=`+item.id)" type="primary" :underline="false">{{item.count_account}}</el-link>
				  </div></td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2" width="120"><div class="cell" v-if="item.role_level==config.userAgentRoleLevel">
					  	<el-link  @click="routeTo(`/user?agentId=`+item.id)" type="primary" :underline="false">{{item.count_account_manage}}</el-link>
					  </div>
					</td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2" width="150"><div class="cell">
				  	<el-link  @click="routeTo(`/user/qrcodeallocation?userId=`+item.id)" type="primary" :underline="false">{{item.count_qrcode_user_allocation}}</el-link>
				  </div></td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2" width="160"><div class="cell" v-if="item.last_login_time">{{item.last_login_time | formatDateTime('yyyy-MM-dd hh:mm:ss')}}</div></td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2" width=""><div class="cell">{{item.login_times}}</div></td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2" width="180"><div class="cell">{{item.created_at | formatDateTime('yyyy-MM-dd hh:mm:ss')}}</div></td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2" width="140"><div class="cell">
		  			<div>
			  				  <el-link  @click="routeTo(`/user/modify?id=`+item.id)" type="primary" :underline="false">编辑</el-link>
			  				  <template>
				  					  <el-popover  class="link-wrapper" placement="left-start" width="160" v-model="popovers['disableUser'][item.id]" v-if="item.is_disable==1">
				  							 <p>确定启用？</p>
				  							 <div style="text-align: center; margin: 0">
				  							   <el-button size="mini" type="primary"  @click="disableUser(item.id)">确定</el-button>
				  							   <el-button size="mini" name="disable"  @click="closePopover('disableUser',item.id)">取消</el-button>
				  							 </div>
				  							 <el-link slot="reference" type="danger" :underline="false">禁用</el-link>
				  					  </el-popover>
				  					  <el-popover  class="link-wrapper" placement="left-start" width="160" v-model="popovers['disableUser'][item.id]" v-else>
				  							 <p>确定禁用？</p>
				  							 <div style="text-align: center; margin: 0">
				  							   <el-button size="mini" type="primary"  @click="disableUser(item.id)">确定</el-button>
				  							   <el-button size="mini"  name="disable" @click="closePopover('disableUser',item.id)">取消</el-button>
				  							 </div>
				  							 <el-link slot="reference" type="primary" :underline="false">启用</el-link>
				  					  </el-popover>
				  					  <el-popover class="link-wrapper" placement="left-start" width="160" v-model="popovers['deleteUser'][item.id]">
					  						 <p>确定删除？</p>
					  						 <div style="text-align: center; margin: 0">
					  						   <el-button size="mini" type="primary" @click="deleteUser(item.id)">确定</el-button>
					  						   <el-button size="mini" name="delete" @click="closePopover('deleteUser',item.id)">取消</el-button>
					  						 </div>
					  						 <el-link slot="reference" type="primary" :underline="false">删除</el-link>
					  				  </el-popover>
			  				  </template>
			  		</div>
			  		<div>
			  				  <el-link  type="primary" :underline="false" :id="item.id" @click="showUserAccount()">可管理公众号</el-link>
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
<account ref="account" :currentUserId="currentUserId" :currentUser="currentUser" v-on:updateUserAccountsCount="updateUserAccountsCount" ></account>
</div>
</template>
<script>
	import Account from './components/Account'
  export default {
      data() {
      	let vm=this;
        return {
		  		accounts:[],
          total:0,
          users:[],
		  		pageSize:10,
          currentPage:1,
		  		roles:{},
          page:'',
          total:0,
		  		permissions:{'users':{}},
          currentUserId:0,
          currentUser:{},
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
  	updateUserAccountsCount:function(obj){
  		let vm=this;
  		vm.http.get('user/user-accounts-count',{userId:obj.userId}).then(res=>{
  			 vm.users[vm.users.findIndex(item=>item.id==obj.userId)].count_account=res.data.countAccount
  		})
  	},
  	showUserAccount:function(){
  		let vm=this;
  		vm.currentUserId=event.currentTarget.id;
  		vm.http.get('user/read',{userId:vm.currentUserId}).then(res=>{
  			 vm.currentUser=res.data.user
  			 vm.$nextTick(function(){
  			 		vm.$refs['account'].show();
  			 })
  		})
  	},
		disableUser:function(id){
		    let vm=this,params={id},index=vm.users.findIndex(item=>item.id==id);
		    	  vm.http.post('user/disable',params).then(res=>{
				   	vm.closePopover('disableUser',id);
				   	vm.$message({
						 type: 'success',
						 message:res.message
					   })
	           if (res.errorNo!=0){
				  			return;
	           }
				   	 vm.$set(this.users[index],'is_disable',res.data.is_disable);
		    })
		},
    deleteUser:function(id){
        let vm=this,params={id},index=vm.users.findIndex(item=>item.id==id);
        vm.http.post('user/delete',params).then(res=>{
			  vm.closePopover('deleteUser',id);
					   this.$message({
							 type: 'success',
							 message:res.message
					   })
	           if (res.errorNo!=0){
			  				return;
	           }
			   		 this.users.splice(index,1)
        })
    },
    pagination:function(page){
    	 delete this.$route.query.page
    	 this.routeTo(this.$route.path+'?'+Object.keys(this.$route.query).map((key) =>{return `${key}=${this.$route.query[key]}`;}).join('&')+'&page='+page)
    },
    loadData:function(){
    	 let vm=this;
    	 let params=vm.$route.query;
	     vm.http.get('user/index',params).then(res=>{
		   		 vm.accounts=res.data.accounts
           vm.users=res.data.users
           vm.total=parseInt(res.data.total)
		   		 vm.permissions=Object.assign({},vm.permissions,res.data.permissions);
           vm.$nextTick(function(){
               vm.visibility=1;
               vm.$store.commit('saveLoading',false)
           })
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
  },
  'components':{Account}
}
</script>
<style scoped="">
.goods-thumb{width: 60px;height:37.5px ;display: block;}
</style>