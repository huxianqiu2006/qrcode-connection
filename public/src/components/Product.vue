<template>
<el-dialog :title="'修改'+varName" @close="form.value=''" :visible.sync="isShow" width="600px" :close-on-click-modal="false">
  <el-form ref="form"  :model="form" :rules="rules">
    <el-form-item label="" prop="value">
      <el-input v-model="form.value" autocomplete="off"  :placeholder="'请输入'+varName"></el-input>
    </el-form-item>
	<el-form-item label="" prop="thumb">
	  <el-input v-model="form.value" autocomplete="off"  :placeholder="'请输入'+varName"></el-input>
	</el-form-item>
  </el-form>
  <div slot="footer" class="dialog-footer">
    <el-button @click="isShow = false;">取 消</el-button>
    <el-button type="primary" @click="save('form');">确 定</el-button>
  </div>
</el-dialog>
</template>
<script type="text/javascript">
  export default {
  name: 'Dialog',
  props:[],
  data(){
    return {
		form:{value:''},
		isShow:false,
		varName:{},
		rules:{
			value:[
			  {required: true, message: '请填写该项', trigger: 'blur' }
			],
		},
    }
  },
  computed:{
	    siteInfo:function(){return this.$store.state.siteInfo},
	    config:function(){return this.$store.state.config},
	    setting:function(){return this.$store.state.setting},
  },
  watch:{},
  methods:{
	  show:function(varName){
		  if (!varName){
			  this.$message.error('请传入'+varName);
			  return;
		  }
		  this.varName=varName
		  this.isShow=true
	  },
	  save:function(formName){
		 let vm=this;
		 this.$refs[formName].validate((valid) => {
			if (valid){
				vm.isShow=false,vm.$emit('updateValue',vm.varName,vm.form.value);
			} 
		 })
	  }
  },
  mounted:function(){
  },
  components:{}
}
</script>
<style scoped>
.dialog-footer{text-align: center;}
</style>