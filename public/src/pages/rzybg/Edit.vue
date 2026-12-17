 <template>
<div class="container-main-box-body" :style="{visibility:(visibility?'':'hidden')}">
<el-form ref="rzybg" label-width="160px" :model="rzybg" :rules="rules">
  <el-form-item label="分类" prop="categoryId">
	  <el-select v-model="rzybg.categoryId" size="small" placeholder="请选择分类">
		  <el-option v-for="(item,index) in categorys" :disabled="item.parentId==0" :label="(item.parentId==0?(item.child>0?'[-]':''):'\xa0\xa0\xa0')+item.name" :value="item.id">
			  
		  </el-option>
	  </el-select>
  </el-form-item>
  <el-form-item label="名称" prop="name">
  	  <el-input v-model="rzybg.name" size="small" placeholder="名称"></el-input>
  </el-form-item>
  <el-form-item label="原图" prop="originalImage">
	  <UploadFile :multi="false" :thumb="rzybg.originalImage" v-on:updateThumb="updateThumb"></UploadFile>
  </el-form-item>
  <el-form-item label="排序" prop="sort">
  	  <el-input  v-model.number="rzybg.sort" size="small" placeholder="排序"></el-input>
	  <div class="control-prompt">数字越大越靠前</div>
  </el-form-item>
	<el-row class="form-bottom-fixed-box base-box-shadow" type="flex" justify="center" align="middle">
		  <el-button type="primary" @click="submitForm('rzybg')">立即创建</el-button>
		  <el-button type="default" @click="$router.go(-1)" class="mg-l-50">返回</el-button>
	</el-row>
</el-form>
</div>
</template>
<style scoped>
.map{height: 500px;width:100%;margin-top: 22px;}
.lottery-setting-group-header{border-bottom: 1px solid #ddd;font-weight: bolder;padding-left: 8px;margin-bottom: 16px;}
.illustrate{height: 300px;}
.lottery{display: flex;}
.lottery-setting-wrapper{flex:1 1 auto;padding-left:16px;}
.lottery-t{height:667px;flex:0 0 375px;background:#ebebeb;background-repeat: no-repeat;background-size: 100% 100%;}
.lottery-setting{}
.goods-thumb{width: 80px;height: 80px;display: block;}
.goods-tag{width: 9%;text-align: center;}
.goods-tag:not(:nth-child(10n+1)){margin-left:1.11%;}
.goods-tag:nth-child(n+9){margin-top:20px;}
.container-main-box-body:after{content: ' ';display:block;height:55px;}
.el-tabs__content{padding:35px 15px 15px 15px !important}
.diyform-item-item{margin-right:20px;position: relative;}
.diyform-item-item--close{position: absolute;right:-10px;top:-10px;width: 20px;height: 20px;}
.diyform-item:nth-child(1){padding:  0 0 20px 0;border-bottom: dashed 1px #ddd;}
.diyform-item:nth-child(n+2){padding: 20px 0;border-bottom: dashed 1px #ddd;}
.diyform-item{padding:20px 0;}
.child-mg-l-0 /deep/ .el-form-item__content{margin-left: 0 !important};
.el-tabs__content{padding:35px 15px 15px 15px !important}
.map{height: 600px;width:100%;}
.poster-img{width: 200px;height:357px;}
.poster{width:375px; height: 667px; position: relative;    background-color: #fff; background-repeat: no-repeat;background-size: 100% 100%;   border: 1px solid #E4E7ED;    box-sizing: content-box;}
.poster-panel{display:flex;}
.poster-settings{padding-left: 20px;width: calc(100% - 375px);}
.qrcode{width: 100%;height: 100%;display: block;}
.avatar1{width: 100%;height: 100%;display: block;border-radius: 50%;}
.poster-background{width: 375px;display: block;}
.poster__style1{width:375px; height: 560px;}
</style>
<script type="text/javascript">
	import Vue from 'vue';
	import UploadFile from  '../../components/UploadFile'
	export default {
		  components:{UploadFile},
	      name:'Edit',
	      data() {
	        return {
				rzybg:{
					categoryId:'',
					name:'',
					originalImage:'',
					sort:0
				},
				categorys:[],
				rules:{
					categoryId:[
					  {required: true, message: '请填写该项', trigger: 'blur' }
					],
					name:[
					  {required: true, message: '请填写该项', trigger: 'blur' }
					],
					originalImage:[
					  {required: true, message: '请填写该项', trigger: 'blur' }
					],
					sort:[
					  {required: true, message: '请填写该项', trigger: 'blur' },
					  {type:'number', message: '请输入数字', trigger: 'blur' },
					],
				}
			}
	  },
	  computed:{
	    siteInfo:function(){return this.$store.state.siteInfo},
	    config:function(){return this.$store.state.config},
	    setting:function(){return this.$store.state.setting},
	  },
	  methods:{
	  updateThumb:function(thumb){
	    this.$set(this.rzybg,'originalImage',thumb)
	  },
	  submitForm:function(formName){
			let vm=this
			this.$refs[formName].validate((valid) => {
			  if (!valid) {
				this.$message({
					  type: 'error',
					  message:'请检查表单是否填写完成'
				});
			  }else{
				this.http.post('/rzybg/save',vm.rzybg).then(res=>{
					if (res.errNo!=0){
					  this.$message({
					  type: 'error',
					  message:res.message
					  })
					}else{
						this.$message({
						type: 'success',
						message:res.message,
						duration:1000,
						onClose:function(){
							vm.$router.push('/rzybg');
						}
						})
					}
				})
			  }
			});
	  },
	  },
	  beforeRouteLeave :function(to,from,next){
	    let vm=this
	    vm.$store.commit('saveLoading',true);
	    vm.$nextTick(function(){setTimeout(function(){next(true)},300)})
	  },
	  beforeRouteEnter:function(to,from,next){
	    let vm=this
	    next(function(vm){
			let id=vm.$route.query.id;
			vm.http.post('/rzybg/edit',{id}).then(res=>{
				 vm.rzybg=Object.assign({},vm.rzybg,res.rzybg);
				 vm.categorys=Object.assign({},vm.categorys,res.categorys);
				 vm.$nextTick(function(){
				   vm.visibility=1;
				   vm.$store.commit('saveLoading',false)
				 })
			})  
	    })
	  }
	  }
</script>