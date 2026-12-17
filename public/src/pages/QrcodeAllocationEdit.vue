<template>
<div class="container-main-box-body has-form">
<el-form ref="qrcode_allocation" label-width="220px" :model="qrcode_allocation" :rules="rules">
	<el-form-item label="选择账号" prop="aid" >
		   {{account.name}}
	</el-form-item>
	<el-form-item label="选择账号" prop="act_id" >
		   {{activity.title}}
	</el-form-item>
	<el-form-item label="起始二维码编号" prop="start_number" >
		<el-input name="start_number" :disabled="true"  v-model.number="qrcode_allocation.start_number" size="small" placeholder="二维码起始编号"></el-input>
	</el-form-item>
	<el-form-item label="二维码数量" prop="number" >
		<el-input name="number" v-model.number="qrcode_allocation.number" size="small" placeholder="二维码数量"></el-input>
	</el-form-item>
	<el-form-item label="结束二维码编号" prop="end_number">
		{{qrcode_allocation.end_number}}
	</el-form-item>
	<el-row class="form-bottom-fixed-box base-box-shadow" type="flex" justify="center" align="middle">
		  <el-button type="primary" @click="submitForm('qrcode_allocation')">保存</el-button>
		  <el-button type="default" @click="cancelForm()" class="mg-l-50">返回</el-button>
	</el-row>
</el-form>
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
import UploadFile from  '../components/UploadFile';
  export default {
      name:'Edit',
      data() {
      var data={
       account:{},
       activity:{},
       last_qrcode_allocation:null,
		   qrcode_allocation:{aid:'',start_number:'',number:'',end_number:''},
		   rules:{
			   name:[{ required: true, message: '请填写该项', trigger: 'blur' }],
			   start_number:[
			   				   { required: true, message: '请填写该项', trigger: 'blur' },
			   				   { type:'number', message: '必须为数字', trigger: 'blur' },
			   				   { validator:vm.validateNumber,minimum:1,maximum:7339040223, message:'二维码数量必须大于0小于7339040224', trigger: 'blur' }
			   ],
			   number:[
				   { required: true, message: '请填写该项', trigger: 'blur' },
				   { type:'number', message: '必须为数字', trigger: 'blur' },
				   { validator:vm.validateNumber,minimum:1,maximum:7339040223, message:'二维码数量必须大于0小于7339040224', trigger: 'blur' }
			   ]
		   }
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
    	},
    	'qrcode_allocation.number':{
    				handler(newVal,oldVal){
    						if (this.qrcode_allocation.number!==undefined&&this.qrcode_allocation.number!==''){
    								if (!isNaN(this.qrcode_allocation.number)&&this.qrcode_allocation.number>0){
			    						this.qrcode_allocation.end_number=this.qrcode_allocation.start_number+this.qrcode_allocation.number-1
		    					  }else{
		    					  	this.qrcode_allocation.end_number=null
		    					  }
    						}
    					  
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
	      vm.http.get('qrcodeallocation/edit',params).then(res=>{
	      	   vm.qrcode_allocation=Object.assign({},vm.qrcode_allocation,res.data.qrcode_allocation);
	      	   vm.account=Object.assign({},vm.account,res.data.account);
	      	   vm.activity=Object.assign({},vm.activity,res.data.activity);
	      	   vm.last_qrcode_allocation=res.data.last_qrcode_allocation;
	      	   vm.qrcode_allocation.start_number=!vm.last_qrcode_allocation?1:vm.last_qrcode_allocation.end_number+1;
	           vm.$nextTick(function(){
	               vm.visibility=1;
	               vm.$store.commit('saveLoading',false)
	           })
	      })
    },
    submitForm(formName) {
        let vm=this,route
        this.$refs[formName].validate((valid) => {
          if (!valid) {
          }else{
          	vm.qrcode_allocation.aid=vm.account.id;
          	vm.qrcode_allocation.act_id=vm.activity.id;
            this.http.post('qrcodeallocation/save',{qrcode_allocation:vm.qrcode_allocation}).then(res=>{
                if (res.errorNo!=0){
                    this.$message({
                    type: 'error',
                    message:res.message
                    })
										return;
                }
								vm.$message({
								  type: 'success',
								  message:res.message,
								  onClose:function(){
									vm.$router.push('/qrcode-allocation?act_id='+vm.$route.query.act_id)
								  }
								})
            })
          }
        });
    }
    //根据传入的值渲染地图及传出经纬度和地名
  },
  beforeRouteLeave :function(to,from,next){
    let vm=this
    vm.$store.commit('saveLoading',true);
    vm.$nextTick(function(){setTimeout(function(){next(true)},300)})
  },
  beforeRouteEnter:function(to,from,next){
    let vm=this,pms,params={};
    next(true)
  },
  components:{UploadFile}
  }
  </script>
<style scoped>
.el-tabs__content{padding:35px 15px 15px 15px !important}
.map{height: 600px;width:100%;}
.qrcode{width:150px;height:150px;}
</style>