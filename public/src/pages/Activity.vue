<template>
<div class="container-main-box-body">
<el-tabs v-model="type" type="border-card" @tab-click="changeType">
	<el-tab-pane>
		<el-row type="flex">
			<el-col :span="24" class="text-right">
				<el-button  type="primary"  size="small" @click="goRoute('/activity/modify')">新增库存</el-button>
			</el-col>
		</el-row>
		<div class="el-table el-table--fit el-table--enable-row-hover el-table--enable-row-transition mg-t-20">
			<div class="el-table__header-wrapper">
				<table cellspacing="0" cellpadding="0" border="0" class="el-table__header" style="width: 100%;">
					  <thead class="has-gutter"><tr class="">
					  <th colspan="1" rowspan="1" class="el-table_1_column_2 is-leaf" width="100"><div class="cell">id</div></th>
					  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="200"><div class="cell">活动名称</div></th>
					  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="100"><div class="cell">开始时间</div></th>
					  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="100"><div class="cell">结束时间</div></th>
					  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="100"><div class="cell">参与人数</div></th>
					  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="100"><div class="cell">扫码个数</div></th>
					  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width=""><div class="cell">创建时间</div></th>
					  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="140"><div class="cell">操作</div></th>
					  </tr>
					</thead>
				</table>
		    </div>
		    <div class="el-table__body-wrapper is-scrolling-none">
			  <table v-for="(item,key) in activitys" cellspacing="0" cellpadding="0" border="0" class="el-table__body el-table__body___expand" style="width:100%;">
		      <tbody>
		        <tr class="el-table__row el-table__row___expand">
		          <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="100"><div class="cell">{{item.id}}</div></td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="200"><div class="cell">{{item.title}}</div></td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="100"><div class="cell">{{item.start_time}}</div></td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="100"><div class="cell">{{item.end_time}}</div></td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="100"><div class="cell">{{item.count_customer}}</div></td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="100"><div class="cell">{{item.count_qrcode_scan}}</div></td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width=""><div class="cell">{{item.created_at | formatDateTime('yyyy-MM-dd hh:mm:ss')}}</div></td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="140">
					  <div class="cell">
				  		<el-button type='text' size="mini"  @click="goRoute(`/qrcode-allocation?act_id=`+item.id)">码段</el-button>
						  <el-popover v-if="!item.is_delete" class="link-wrapper" placement="left-start" width="160" v-model="popovers['delete_'+key][item.id]">
							<p>确定删除？</p>
							<div style="text-align: center; margin: 0">
							   <el-button size="mini" type="primary" :name="'delete_'+key" :id="item.id" @click="deleteDistribute($event.currentTarget)">确定</el-button>
							   <el-button size="mini" :name="'delete_'+key" :id="item.id"  @click="closePopover($event.currentTarget)">取消</el-button>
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
			<el-pagination @current-change="searchActivity" :page-size="pageSize" :current-page.sync="currentPage" background layout="prev,pager,next" :total="total" class="mg-t-20"></el-pagination>
		  </el-col>
		</el-row>
	</el-tab-pane>
</el-tabs>
</div>
</template>
<style type="text/css">
.el-checkbox{margin-top: -3px;}
.menu-rootmenu{border-bottom: 1px solid #eee;margin-bottom: 13px;padding-bottom: 13px;}
.menu-rootmenu-name{height:40px;line-height: 40px;}
.menu-rootmenu-name:before{display:inline-block;content:' ';width:3px;height: 12px;border-radius:3px;background:#3054eb;position: relative;top:1px;margin-right:5px;}
.menu-sonmenu.haschildren{display: flex;}
.menu-sonmenu.haschildren .menu-sonmenu-name{display: flex;align-items: center;}
.menu-sonmenu.haschildren .menu-sonmenu-name img{width:12px;height:12px;display: inline-block;vertical-align: middle;margin-left: 5px;}
.menu-sonmenu-name{color: #888;}
.menu-sunmenu{margin-left:20px;}
.menu-sunmenu-name{color:#888;font-size: 14px;}
.menu-permission{margin-left:10px;}
.menu-permission--label:not:first-child{margin-left: 5px;}
</style>
<script>
var timeOuter;
import CommisionerPicker from '../components/CommisionerPicker';
import Clipboard  from 'clipboard'
  export default {
      name:'Edit',
      data() {
      var data={
		   		account:{},
          total:0,
          activitys:[],
          searchForm:{},
          page:'',
          currentPage:1,
		  		pageSize:null,
      }
      return data;
  },
  computed:{
    config:function(){return this.$store.state.config},
    setting:function(){return this.$store.state.setting},
    user:function(){return this.$store.state.user},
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
  methods:{
    pagination:function(page){
    	 delete this.$route.query.page
    	 this.routeTo(this.$route.path+'?'+Object.keys(this.$route.query).map((key)=>{return `${key}=${this.$route.query[key]}`;}).join('&')+'&page='+page)
    },
    loadData:function(){
    	  let vm=this;
    	  let params=vm.$route.query;
	      vm.http.get('activity/index',params).then(res=>{
	      	   vm.activitys=res.data.activitys.data;
	      	   vm.currentPage=res.data.current_page;
	      	   vm.total=res.data.total;
	           vm.$nextTick(function(){
	               vm.visibility=1;
	               vm.$store.commit('saveLoading',false)
	           })
	      })
    },
    resetForm(formName) {
        this.$refs[formName].resetFields();
    },
    //根据传入的值渲染地图及传出经纬度和地名
  },
  beforeRouteLeave :function(to,from,next){
    let vm=this
    vm.$store.commit('saveLoading',true);
    vm.$nextTick(function(){setTimeout(function(){next(true)},300)})
  },
  beforeRouteEnter:function(to,from,next){
    let vm=this
    next(true)
  }
  }
</script>
<style scoped>
.el-tabs__content{padding:35px 15px 15px 15px !important}
.map{height: 600px;width:100%;}
.qrcode{width:150px;height:150px;}
</style>