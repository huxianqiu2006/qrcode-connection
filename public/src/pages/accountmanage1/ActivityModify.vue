<template>
<div class="container-main-box-body has-form">
<el-form ref="data" label-width="220px" :model="data" :rules="rules">
<el-form-item label="名称" prop="title" >
    <el-input name="title" v-model="data.title" size="small" placeholder="名称"></el-input>
</el-form-item>
<el-form-item label="起止时间" prop="timerange">
	  <el-date-picker v-model="data.timerange" type="datetimerange" value-format="yyyy-MM-dd HH:mm:ss" range-separator="至" start-placeholder="开始日期" end-placeholder="结束日期" size="small">
	  </el-date-picker>
</el-form-item><!-- 
<el-form-item label="产品" prop="product_id">
		<el-select v-model="data.product_id"  size="small" placeholder="请选择">
		  <el-option v-for="(item,index) in config.products" :label="item.name" :value="item.id">
		  </el-option>
		</el-select>
</el-form-item> -->
<el-form-item label="活动类型" prop="type">
	<el-radio-group v-model="data.type">
	  <el-radio v-for="(item,index) in config.activityTypes" :label="item.id">{{item.name}}</el-radio>
	</el-radio-group>
</el-form-item>
<el-form-item label="活动状态" prop="is_stop">
		  <el-radio-group v-model="data.is_stop">
		    <el-radio :label="0">进行中</el-radio>
		    <el-radio :label="1">停止</el-radio>
		  </el-radio-group>
</el-form-item>
<el-form-item label="强制关注" prop="force_subscribe">
		  <el-switch
		      v-model="data.force_subscribe"
		      :active-value="1"
		      :inactive-value="0">
		    </el-switch>
</el-form-item>
<el-form-item label="强制获取用户信息" prop="force_customer_contact">
	  		  <el-switch
	  		      v-model="data.force_customer_contact"
	  		      :active-value="1"
	  		      :inactive-value="0">
	  		    </el-switch>
</el-form-item>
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
import UploadFile from  '../../components/UploadFile';
  export default {
      name:'Edit',
      data() {
      var data={
		   accounts:[],
		   data:{timerange:[]},
		   rules:{
			   name:[{ required: true, message: '请填写该项', trigger: 'blur' }],/* 
			   qrcode_number:[
				   { required: true, message: '请填写该项', trigger: 'blur' },
				   { type:'number', message: '必须为数字', trigger: 'blur' },
				   { validator:vm.validateNumber,minimum:1,maximum:7339040223, message:'二维码数量必须大于0小于7339040224', trigger: 'blur' }
			   ], */
			   timerange:[{ required: true, message: '请填写该项', trigger: 'blur' }],
			   is_stop:[{ required: true, message: '请填写该项', trigger: 'blur' }],
			   type:[{ required: true, message: '请填写该项', trigger: 'blur' }],
			   force_subscribe:[{ required: true, message: '请填写该项', trigger: 'blur' }],
			   force_customer_contact:[{ required: true, message: '请填写该项', trigger: 'blur' }],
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
  },
  methods:{
    submitForm(formName) {
        let vm=this,route
        this.$refs[formName].validate((valid) => {
          if (!valid) {
          }else{
			[vm.data.start_time,vm.data.end_time]=vm.data.timerange;
            this.http.post('activity/insert',{Activity:vm.data}).then(res=>{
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
						vm.$router.push('/activity')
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
    let vm=this,pms,params;
    next(function(vm){
		  params={id:vm.$route.query.id};
		  vm.http.get('activity/modify',params).then(res=>{
			  if (res.errorNo!=0){
				   vm.$message({
					   type: 'error',
					   message:res.message,
				   })
				   return
			  }
			  vm.data=Object.assign({},vm.data,res.data.activity)
			  if (vm.user.role_level==vm.config.userRoleAdminLevel){
				  vm.accounts=res.data.accounts;
			  }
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