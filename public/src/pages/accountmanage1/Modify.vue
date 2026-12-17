<template>
<div class="container-main-box-body has-form">
<el-form ref="data" label-width="220px" :model="data" :rules="rules">
<el-form-item label="名称" prop="name" >
    <el-input name="name" v-model="data.name" size="small" placeholder="名称"></el-input>
</el-form-item>
<el-form-item label="公众号类型" prop="level">
	<el-select v-model="data.level"  size="small" placeholder="请选择">
	  <el-option v-for="(item,index) in config.levels" :label="item.name" :value="item.id">
	  </el-option>
	</el-select>
</el-form-item>
<el-form-item label="公众号appId" prop="app_id">
	<el-input name="app_id" v-model="data.app_id" type="text" size="small" placeholder=""></el-input>
</el-form-item>
<el-form-item label="公众号appSecret" prop="app_secret">
	<el-input name="app_secret" v-model="data.app_secret" type="text" size="small" placeholder=""></el-input>
</el-form-item><!-- 
<el-form-item label="公众号接口token" prop="token">
	<el-input name="token" v-model="data.token" type="text" size="small" placeholder=""></el-input>
</el-form-item>
<el-form-item label="公众号接口加密串encoding_aes_key" prop="encoding_aes_key">
	<el-input name="encoding_aes_key" v-model="data.encoding_aes_key" type="text" size="small" placeholder=""></el-input>
</el-form-item> -->
<el-form-item label="公众号原始id" prop="original_id">
	<el-input name="original_id" v-model="data.original_id" type="text" size="small" placeholder=""></el-input>
</el-form-item>
<el-form-item label="公众号头像" prop="avatar">
	<UploadFile :multi="false" :thumb="data.avatar" formName="data" index="" attribute="avatar" v-on:updateThumb="updateThumb"></UploadFile>
</el-form-item>
<el-form-item label="公众号二维码" prop="qrcode">
	<UploadFile :multi="false" :thumb="data.qrcode" formName="data" index="" attribute="qrcode" v-on:updateThumb="updateThumb"></UploadFile>
</el-form-item>
<template v-if="data.id">
	<el-form-item label="服务器地址(URL)">
		<el-row gutter="10">
		<el-col span="12" >{{config.siteUrl}}api.php?id={{data.id}}</el-col>
		<el-col span="1"><el-button size="small" type="primary" class="api_url" :data-clipboard-text="config.siteUrl+'api.php?ac_id='+data.id" @click="copy">复制</el-button></el-col>
		</el-row>
	</el-form-item>
	<el-form-item label="令牌(token)">
		<el-row gutter="10">
			<el-col span="12" ><el-input name="token" v-model="data.token" disabled="disabled" type="text" size="small" placeholder=""></el-input></el-col>
			<el-col span="1"><el-button size="small" type="primary" class="token" :data-clipboard-text="data.token" @click="copy">复制</el-button></el-col>
			<el-col span="1"><el-button size="small" type="primary" data-name="token" @click="generate">生成新的</el-button></el-col>
		</el-row>
	</el-form-item>
	<el-form-item label="接口加密密钥">
		<el-row gutter="10">
			<el-col span="12" ><el-input name="encoding_aes_key" v-model="data.encoding_aes_key" disabled="disabled" type="text" size="small" placeholder=""></el-input></el-col>
			<el-col span="1"><el-button size="small" type="primary" class="encoding_aes_key" :data-clipboard-text="data.encoding_aes_key" @click="copy">复制</el-button></el-col>
			<el-col span="1"><el-button size="small" type="primary" data-name="encoding_aes_key" @click="generate">生成新的</el-button></el-col>
		</el-row>
	</el-form-item>
</template>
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
		   data:{name:'',level:'',app_id:'',app_secret:'',token:'',encoding_aes_key:'',original_id:'',avatar:'',qrcode:''},
		   commisionerData:{},
		   rules:{
			   name:[{ required: true, message: '请填写该项', trigger: 'blur' }],
			   level:[{ required: true, message: '请填写该项', trigger: 'blur' }],
			   app_id:[{ required: true, message: '请填写该项', trigger: 'blur' }],
			   app_secret:[{ required: true, message: '请填写该项', trigger: 'blur' }],/* 
			   token:[{ required: true, message: '请填写该项', trigger: 'blur' }],
			   encoding_aes_key:[{ required: true, message: '请填写该项', trigger: 'blur' }], */
			   original_id:[{ required: true, message: '请填写该项', trigger: 'blur' }],
			   avatar:[{ required: true, message: '请填写该项', trigger: 'blur' }],
			   qrcode:[{ required: true, message: '请填写该项', trigger: 'blur' }],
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
	generate:function(){
		let vm=this,e=window.event,name=e.currentTarget.dataset.name;
		this.http.post('account/generate',{name}).then(res=>{
				vm.$set(vm.data,name,res.data[name])
		})
	},
    submitForm(formName) {
        let vm=this,route
        this.$refs[formName].validate((valid) => {
          if (!valid) {
          }else{
            this.http.post('account/insert',{Account:vm.data}).then(res=>{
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
						vm.$router.push('/account')
					  }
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
	vm.clipboardToken&&vm.clipboardToken.destroy(),vm.clipboardEncodingAesKey&&vm.clipboardEncodingAesKey.destroy(),vm.clipboardApiUrl&&vm.clipboardApiUrl.destroy();
    vm.$nextTick(function(){setTimeout(function(){next(true)},300)})
  },
  beforeRouteEnter:function(to,from,next){
    let vm=this,pms,params;
    next(function(vm){
	  pms=new Promise((reslove,reject)=>{reslove()});
	  if (vm.$route.query.id){
		  params={id:vm.$route.query.id};
		  pms=vm.http.get('account/modify',params)
	  }
	  pms.then(res=>{
		  if (res===undefined)
		  return;
		  if (res.errorNo!=0){
			   vm.$message({
				   type: 'error',
				   message:res.message,
			   })
			   return
		  }
		  vm.data=Object.assign({},vm.data,res.data.account)
		  vm.$nextTick(function(){
				vm.clipboardToken=new vm.clipboard('.token');
				vm.clipboardToken.on('success', e => {
				  vm.$message.success("复制成功");
				})
				vm.clipboardToken.on('error', e => {
				  vm.$message.warning("该浏览器不支持自动复制");
				  vm.clipboardToken.destroy();
				})
				
				vm.clipboardEncodingAesKey=new vm.clipboard('.encoding_aes_key');
				vm.clipboardEncodingAesKey.on('success', e => {
				  vm.$message.success("复制成功");
				})
				vm.clipboardEncodingAesKey.on('error', e => {
				  vm.$message.warning("该浏览器不支持自动复制");
				  vm.clipboardEncodingAesKey.destroy();
				})
				vm.clipboardApiUrl=new vm.clipboard('.api_url');
				vm.clipboardApiUrl.on('success', e => {
				  vm.$message.success("复制成功");
				})
				vm.clipboardApiUrl.on('error', e => {
				  vm.$message.warning("该浏览器不支持自动复制");
				  vm.clipboardApiUrl.destroy();
				})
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