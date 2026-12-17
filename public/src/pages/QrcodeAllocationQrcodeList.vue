<template>
<div class="container-main-box-body">
		<el-row type="flex" >
			<el-col :span="24" class="text-right">
				<el-button  type="primary"  size="small" @click="goRoute('/qrcode-allocation/modify?act_id='+$route.query.act_id)">新增库存</el-button>
			</el-col>
		</el-row>
		<div class="el-table el-table--fit el-table--enable-row-hover el-table--enable-row-transition mg-t-20">
			<div class="el-table__header-wrapper">
				<table cellspacing="0" cellpadding="0" border="0" class="el-table__header" style="width: 100%;">
					  <thead class="has-gutter"><tr class="">
					  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="100"><div class="cell">编号</div></th>
					  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="140"><div class="cell">密文</div></th>
					  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="120"><div class="cell">扫码人</div></th>
					  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="160"><div class="cell">扫码时间</div></th>
					  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width=""><div class="cell">查看</div></th>
					  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="160"><div class="cell">创建时间</div></th>
					  <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="100"><div class="cell">操作</div></th>
					  </tr>
					</thead>
				</table>
		    </div>
		    <div class="el-table__body-wrapper is-scrolling-none">
			  <table v-for="(item,index) in qrcodes" cellspacing="0" cellpadding="0" border="0" class="el-table__body el-table__body___expand" style="width:100%;">
		      <tbody>
		        <tr class="el-table__row el-table__row___expand">
				  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="100"><div class="cell">
						{{item.number}}
				  </div></td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="140"><div class="cell">
						{{item.numberEncrypt}}
				  </div></td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="120"><div class="cell">{{item.scanCustomer}}</div></td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="160"><div class="cell">{{item.scanTime}}</div></td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width=""><div class="cell">
				  		<el-button type='text' size="mini"  @click="showQrcode(item.numberEncrypt);">查看</el-button>
				  </div></td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="160"><div class="cell">{{qrcodeAllocation.createdAt | formatDateTime('yyyy-MM-dd hh:mm:ss')}}</div></td>
				  <td rowspan="1" colspan="1" class="el-table_1_column_2  " width="100">
					  <div class="cell">
				  		<el-button type='text' size="mini"  @click="resetQrcode(item.number);">重用</el-button>
					  </div>
				  </td>
				</tr>
				</tbody>
				</table>
			</div>		  
		</div>
		<el-row type="flex"  align="middle">
		  <el-col :span="2">
			<el-pagination @current-change="search" :page-size="pagesize" :current-page.sync="currentPage" background layout="prev,pager,next" :total="total" class="mg-t-20"></el-pagination>
		  </el-col>
		</el-row>
	<el-dialog ref="dialog" title="弹层" class="el-dialog__show-qrcode" :visible.sync="isShowQrcode" width="800px" :close-on-click-modal="false">
	    
	    <el-row class="mg-t-20" type="flex" justify="center">
	    	<div id="qrcodeImage" class="qrcode_image"></div>
	    </el-row>
	    <el-row slot="footer" class="mg-t-20" type="flex" justify="center">
	      		<el-button type="primary" @click="isShowQrcode=false">确定</el-button>
	    </el-row>
	</el-dialog>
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
.qrcode_image{width: 100px;height: 100px}
</style>
<script>
var timeOuter;
import Clipboard  from 'clipboard'
import QRCode from 'qrcodejs2';
  export default {
      name:'Edit',
      data() {
      var data={
		   		account:{},
          total:0,
          qrcodeAllocations:[],
          search:{},
          page:'',
          currentPage:1,
		  		pagesize:this.$store.state.config.pagesize,
		  		isShowQrcode:false,
		  		qrcodeUrl:'',
		  		qrcodes:[]
      }
      return data;
  },
  computed:{
    config:function(){return this.$store.state.config},
    siteInfo:function(){return this.$store.state.siteInfo},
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
  	createQrcode($str) {
    },
  	resetQrcode:function(){
  		 let vm=this;
  		 vm.http.get('qrcode-allocation/reset-qrcode',{id}).then(res=>{
  		 		vm.loadData();
  		 });
  	},
  	showQrcode:function(numberEncrypt){
  		 let vm=this;
  		 vm.isShowQrcode=true;
  		 vm.$nextTick(function(){
  		 	  document.getElementById("qrcodeImage").innerHTML=''
  		 	  new QRCode("qrcodeImage", {
					  text: vm.siteInfo.scheme+'://'+vm.config.host+'/'+numberEncrypt,  // 二维码内容
					  width: 100,                   // 宽度
					  height: 100,                  // 高度
					  colorDark: "#000000",         // 前景色
					  colorLight: "#ffffff",        // 背景色
					  correctLevel: QRCode.CorrectLevel.H  // 容错级别
					})
  		 })
  	},
    pagination:function(page){
    	 delete this.$route.query.page
    	 this.routeTo(this.$route.path+'?'+Object.keys(this.$route.query).map((key)=>{return `${key}=${this.$route.query[key]}`;}).join('&')+'&page='+page)
    },
    loadData:function(){
    	  let vm=this;
	      vm.http.get('qrcode-allocation/qrcode-list',vm.$route.query).then(res=>{
	      		 vm.qrcodeAllocation=res.data.qrcodeAllocation;
	      	   vm.qrcodes=res.data.qrcodes;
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
	searchDistribute:function(page){
		let vm=this
		let params={page,type:vm.type,account_id:vm.$route.query.account_id};
		vm.http.get('account/distribute/index',params).then(res=>{
			   if (res.errorNo!=0){
				  this.$message({
					type: 'error',
					message:res.message
				  })
				  return;
			   }
			   vm.accounts=res.data.accounts
			   vm.distributes=res.data.distributes
			   vm.total=parseInt(res.data.total)
			   vm.pageSize=res.data.pageSize;
			})
	},
    deleteDistribute:function(element){
        let vm=this,params={},id=element.id,index=vm.distributes.findIndex(item=>item.id==id)
		params={id:id}
        vm.http.post('account/distribute/delete',params).then(res=>{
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
			   vm.distributes.splice(index,1)
            })
    },
	changeType:function(type){
		let vm=this
		let params={type:type.name,account_id:vm.$route.query.account_id};
		this.http.get('account/distribute/index',params).then(res=>{
		   vm.distributes=res.data.distributes
		   vm.account=res.data.account
		   vm.type=res.data.type
		   vm.pageSize=res.data.pageSize
		   vm.total=res.data.total
		   vm.currentPage=1;
		})
	},
    cancelForm:function(){
      this.$router.go(-1)
    },
    submitForm(formName) {
        let vm=this,params;
        this.$refs[formName].validate((valid) => {
          if (valid) {
			params={Setting:{key:formName,value:vm[formName]}}
            this.http.post('setting/save',params).then(res=>{
                if (res.errorNo!=0){
                    this.$message({
                    type: 'error',
                    message:res.message
                    })
					return;
                }
				vm.$store.state.setting[formName]=res.data[formName];
				vm.$store.commit('saveSetting',vm.$store.state.setting);
				vm.$message({
					  type: 'success',
					  message:res.message,
					  duration:1000,
				})
            })
          }
        });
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