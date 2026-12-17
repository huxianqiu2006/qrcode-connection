<template>
<div class="container-main-box-body">
<el-tabs v-model="type" type="border-card">
	<el-tab-pane label="站点设置" name="site">
		  <el-form ref="site" label-width="180px" :model="site" :rules="siteRules">
			<el-form-item label="调试模式" prop="isDevelopment">
				<el-switch name="isDevelopment" :active-value="1" :inactive-value="0" v-model="site.isDevelopment"></el-switch>
			</el-form-item>
			<el-form-item label="允许上传文件类型" prop="allowFileTypes">
				<el-input name="allowFileTypes" v-model="site.allowFileTypes" size="small" placeholder="请填写"></el-input>
				<div class="el-form-item-prompt" type="info">每个格式采用“,”隔开</div>
			</el-form-item>
			<el-form-item label="最大上传文件" prop="maxFileSize">
				<el-input name="maxFileSize" v-model="site.maxFileSize" size="small" placeholder="请填写">
					<template slot="append">MB</template>
				</el-input>
			</el-form-item>
			<el-form-item label-width="0" style="text-align: center;">
				  <el-button type="primary" @click="submitForm('site')">保存</el-button>
				  <el-button type="default" @click="cancelForm()" class="mg-l-50">返回</el-button>
			</el-form-item>
		  </el-form>
	</el-tab-pane>
	<el-tab-pane label="版权设置" name="copyright">
		<el-form ref="copyright" label-width="180px" :model="copyright" :rules="copyrightRules">
			<el-form-item label="公司名称" prop="companyName">
				<el-input name="companyName" v-model="copyright.companyName" size="small" placeholder="请填写">
				</el-input>
			</el-form-item>
			<el-form-item label="成立时间" prop="startTime">
					<el-select v-model="copyright.startTime"  size="small" placeholder="请选择">
					  <el-option v-for="(item,index) in config.companyYears" :label="item.name" :value="item.value">
					  </el-option>
					</el-select>
			</el-form-item>
			<el-form-item label="联系电话" prop="mobile">
				<el-input name="mobile" v-model="copyright.mobile" size="small" placeholder="请填写">
				</el-input>
			</el-form-item>
			<el-form-item label-width="0" style="text-align: center;">
				  <el-button type="primary" @click="submitForm('copyright')">保存</el-button>
				  <el-button type="default" @click="cancelForm()" class="mg-l-50">返回</el-button>
			</el-form-item>
		</el-form>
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
		   site:{isDevelopment:'',allowFileTypes:'',maxFileSize:''},
		   copyright:{},
		   type:'site',
		   siteRules: {
			  isDevelopment: [
				{ required: true, message: '请填写此项', trigger: 'blur' },
			  ],
			  allowFileTypes: [
			  				{ required: true, message: '请填写此项', trigger: 'blur' },
			  ],
			  maxFileSize: [
			  				{ required: true, message: '请填写此项', trigger: 'blur' },
			  ],
		   },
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
    next(function(vm){
		vm.http.get('setting/modify').then(res=>{
		   if (res.errorNo!=0){
			   vm.$message({
				   type: 'error',
				   message:res.message,
			   })
			   return
		   }
		   if (res.data.setting){
			   for(var k in res.data.setting){
				   vm[res.data.setting[k]['key']]=res.data.setting[k]['value']
			   }
		   }
		   vm.$nextTick(function(){
			   $('.container-main-box-body').css({'visibility':'visible'});
			   vm.$store.commit('saveLoading',false)
		   })
	   })
    })
  }
  }
</script>
<style scoped>
.el-tabs__content{padding:35px 15px 15px 15px !important}
.map{height: 600px;width:100%;}
.qrcode{width:150px;height:150px;}
</style>