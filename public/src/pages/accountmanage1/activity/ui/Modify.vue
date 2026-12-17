<template>
<div class="container-main-box-body has-form">
<el-form ref="data" label-width="220px" :model="data" :rules="rules">
	<el-form-item label="选择账号" prop="account_id" >
		<el-select v-model="data.account_id"  size="small" placeholder="请选择">
		  <el-option v-for="(item,index) in accounts" :label="item.name" :value="item.id">
		  </el-option>
		</el-select>
	</el-form-item>
	<el-form-item label="起始二维码编号" prop="start_number" >
		<el-input name="start_number" v-model.number="data.start_number" :disabled="true" size="small" placeholder="二维码起始编号"></el-input>
	</el-form-item>
	<el-form-item label="二维码数量" prop="number" >
		<el-input name="number" v-model.number="data.number" size="small" placeholder="二维码数量"></el-input>
	</el-form-item>
	<el-form-item label="结束二维码编号" prop="end_number" >
		{{data.end_number}}
	</el-form-item>
	<el-alert v-if="result.errNo!=0"
	    :title="result.message"
	    type="error">
	  </el-alert>
	<el-row class="form-bottom-fixed-box base-box-shadow" type="flex" justify="center" align="middle">
		  <el-button type="primary" @click="submitForm('data')">保存</el-button>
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
import UploadFile from  '../../../components/UploadFile';
  export default {
      name:'Edit',
      data() {
      var data={
		   result:{},
		   data:{},
		   accounts:[],
		   distributes:[],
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
    user:function(){return this.$store.state.user},
    g:function(){return this.$store.state.g},
  },
  watch:{
	  'data.number':{
	  		  handler:function(newVal,oldVal){
	  			  if (oldVal!==undefined&&newVal!==undefined){
	  				  if (newVal!=oldVal){
	  					 this.data.end_number=newVal+this.data.start_number-1
	  				  }
	  			  }
	  		  },
	  		  immediate:true,
	  }
  },
  methods:{
    submitForm(formName) {
        let vm=this,route
        this.$refs[formName].validate((valid) => {
          if (!valid) {
          }else{
            this.http.post('console/distribute/insert',{Distribute:vm.data}).then(res=>{
                if (res.errNo!=0){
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
						vm.$router.push('/console/distribute')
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
    next(function(vm){
	  if (vm.$route.query.id){
		  params.id=vm.$route.query.id;
	  }
	  vm.http.get('console/distribute/modify',params).then(res=>{
		  vm.result=res;
		  if (res.errNo!=0){
			   return;
		  }
		  vm.$set(vm.data,'start_number',res.start_number);
		  vm.accounts=Object.assign([],vm.accounts,res.accounts);
		  vm.$nextTick(function(){
			$('.container-main-box-body').css({'visibility':'visible'});
			vm.$store.commit('saveLoading',false)
		  })
	  })
    })
  },
  components:{UploadFile}
  }
  </script>
<style scoped>
.el-tabs__content{padding:35px 15px 15px 15px !important}
.map{height: 600px;width:100%;}
.qrcode{width:150px;height:150px;}
</style>