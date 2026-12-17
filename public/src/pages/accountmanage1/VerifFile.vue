<template>
<div class="container-main-box-body has-form">
  <el-form ref="data" label-width="220px" :model="data" :rules="rules">
	<el-form-item label="验证文件文件上传" prop="avatar">
		<el-upload class="upload-demo" :multiple="false"
		  :on-success="upLoadSuccess"
		  name="UploadForm[file]"
		  :http-request="upload"
		  :file-list="fileList"
		  :show-file-list="false"
		  >
		  <el-button size="small" type="primary">点击上传</el-button>
		  <el-link :underline="false" type="info" class="file-list" v-for="(item,index) in fileList">{{item.name}}</el-link>
		  <div slot="tip" class="el-upload__tip">此文件在公众平台后台"设置与开发 > 账号设置 > 功能设置"里设置"业务域名、JS接口安全域名、网页授权域名"时必须要从公众平台下载后在此上传</div>
		</el-upload>
	</el-form-item>
  </el-form>
</div>
</template>
<script>
import UploadFile from  '../../components/UploadFile';
  export default {
      name:'Edit',
      data() {
      var data={
		   data:{mp_verif_file:''},
		   commisionerData:{},
		   rules:{
			   mp_verif_file:[{ required: true, message: '请填写该项', trigger: 'blur' }],
		   },
		   fileList:[],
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
	  upload:function(file){
		  let vm=this;
		  const formData = new FormData(); // 创建FormData对象
		  formData.append('UploadForm[file]', file.file); // 将文件添加到FormData对象中
		  vm.http.post('account/uploadmpveriffile',formData,'multipart/form-data').then(res=>{
			  if (res.errorNo!=0){
				  vm.$message({
					  type:'error',
					  message:res.message
				  })
				  return;
			  }
			  vm.$message({
					  type:'success',
					  message:res.message
			  })
			  vm.fileList.splice(0,1,{'name':res.data.original_name,'url':res.data.original_name})
		  })
	  },
    //根据传入的值渲染地图及传出经纬度和地名
  },
  beforeRouteLeave :function(to,from,next){
    let vm=this
    vm.$store.commit('saveLoading',true);
    vm.$nextTick(function(){setTimeout(function(){next(true)},300)})
  },
  beforeRouteEnter:function(to,from,next){
    let vm=this,params={}
    next(function(vm){
		   vm.$nextTick(function(){
			   $('.container-main-box-body').css({'visibility':'visible'});
			   vm.$store.commit('saveLoading',false)
		   })
	})
  },
  components:{UploadFile}
  }
  </script>
<style scoped>
.file-list{margin-left: 10px;}
</style>