<template>
<div class="">
<el-dialog title="志愿者选择器" :visible.sync="isShowCommisionerPicker" @close="onCloseCommisionerPicker()" width="700px" :close-on-click-modal="false">
  <el-form ref="searchCommisioner" :model="searchCommisioner">
    <div class="dialog-body">
      <el-form-item  prop="nickname" :rules="{required:true,message:'请填写此项',trigger:'blur'}">
          <el-input size="small" class="" v-model="searchCommisioner.nickname" placeholder="请输入要搜索用户的昵称">
               <el-button slot="append" icon="el-icon-search" @click="submitForm('searchCommisioner')"></el-button>
          </el-input>
      </el-form-item>
      <div class="commisioners">
      <div class="commisioner" v-for="(item,index) in commisioners">
          <div class="commisioner-avatar">
            <img :src="item.avatar" >
          </div>
          <div class="commisioner-nickname">
             {{item.name}}
          </div>
          <div class="commisioner-uid">
             id {{item.id}}
          </div> 
          <div class="commisioner-operator">
                <template v-if="type_=='multi'">
                <el-button type="primary" size="small" @click="choose(item)" v-if="in2DimensionArray(commisionerData_,item.id,'id')">选中</el-button>
                <el-button type="default" size="small" @click="choose(item)" v-else>选中</el-button>
                </template>
                <template v-else>
                  <el-button type="primary" size="small" @click="choose(item)" v-if="commisionerData_&&item.id==commisionerData_.id">选中</el-button>
                  <el-button type="default" size="small" @click="choose(item)" v-else>选中</el-button>
                </template>
          </div>
      </div>
      </div>
    </div>
  </el-form>
    <div slot="footer" class="dialog-footer text-center">
          <el-button @click="completeChoose()" type="primary" size="mini">确定</el-button>
          <el-button @click="isShowCommisionerPicker=false" size="mini" class="mg-l-50">取消</el-button>
    </div>
</el-dialog>
</div>
</template>
<script type="text/javascript">
  export default {
  name: 'commisionerPicker',
  props:{noUid:Number,type:{type:String,default:'single'},noWeixinOpenid:String,managers:{type:Array,default:[]}},
  data(){
    return {
      searchCommisioner:{nickname:''},
      isShowCommisionerPicker:false,
      commisioners:[],
      keyword:'',
      search:{keyword:''},
      total:0,
      currentPage:1,
      commisionerDataIndex:-1,
      commisionerData_:null,
    }
  },
	  computed:{
	    siteInfo:function(){return this.$store.state.siteInfo},
	    config:function(){return this.$store.state.config},
	    setting:function(){return this.$store.state.setting},
	    type_:function(){return this.type},
  },
  watch:{
	  'isShowCommisionerPicker':{
		  handler:function(nVal,oVal){
			  console.log(nVal,oVal)
			  if (nVal){
				  this.commisionerData_=JSON.parse(JSON.stringify(this.managers))
			  }
		  },
		  immediate:true
	  }
  },
  methods:{
    showCommisionerPicker:function(){
      this.isShowCommisionerPicker=true
      this.currentPage=1;
    },
  	choose:function(commisioner){
  		var vm=this,index;
      if (vm.type_=='single'){
        if (vm.commisionerData_&&vm.commisionerData_.id==commisioner.id){
          vm.commisionerData_=null
        }else{
          vm.commisionerData_={id:commisioner.id,name:commisioner.name};
        }
      }else{
		  
        index=vm.commisionerData_.findIndex(item=>{return item.id==commisioner.id})
        if (index==-1){
          vm.$set(vm.commisionerData_,vm.commisionerData_.length,{id:commisioner.id,name:commisioner.name})
        }else{
          vm.commisionerData_.splice(index,1)
        }
      }
  	},
    onCloseCommisionerPicker:function(){
      var vm=this
      this.isShowCommisionerPicker=false,vm.type_='',vm.commisionerData_=[],vm.commisioners=[];
    },
    completeChoose:function(){
      var vm=this;
      //console.log(vm.type_,vm.groupGoodsDatas_)
        if (vm.type=='commisioner'&&JSON.stringify(vm.commisionerData_)===null){
            this.$confirm('没有选择用户的情况下将会清空该团队的管理员，确认清空吗?', '提示', {
              confirmButtonText: '确定',
              cancelButtonText: '取消',
              type: 'warning',
              center: true
            }).then(() => {
			   this.isShowCommisionerPicker=false
              vm.$emit('commisionerPickerChange',vm.type_,vm.commisionerData_);
            }).catch(() => {});
        }else{
			   this.isShowCommisionerPicker=false
            vm.$emit('commisionerPickerChange',vm.type_,vm.commisionerData_);
        }
    },
  	getCommisioners:function(){
  		var vm=this,e=event||window.event,params={}
  		vm.http('post','/volunteer/search',params).then(res=>{
  			if (res.volunteers){
  				vm.commisioners=res.volunteers
  			}
        vm.currentPage=params.page
  		})
  	},
  	submitForm:function(formName){
  	  var vm=this,params={}
      this.$refs[formName].validate((valid) => {
        if (!valid) {
        }else{
          params.name=vm.searchCommisioner.nickname
          vm.http.post('/volunteer/search',params).then(res=>{
              if (res.volunteers){
                vm.commisioners=res.volunteers
              }
          })
        }
      });
  	}
  },
  mounted:function(){
  },
  components:{}
} 
</script>
<style scoped>
.test{}
.dialog-body{height:400px;overflow-y: scroll;overflow-x: hidden;}
.el-form--inline .el-form-item {
    display: inline-block;
    margin-right: 10px;
    vertical-align: top;
    width: auto 
}
.demo-form .demo-form-inline>* {
    margin-right: 10px;
}
.commisioners{margin-top: 22px;}
.commisioner{display: flex;align-items: center;}
.commisioner:nth-child(n+2){margin-top: 10px;}
.commisioner-avatar{flex:0 0 30px;width:30px;height:30px;}
.commisioner-avatar img{width: 30px;height: 30px;display: block;}
.commisioner-nickname{flex:0 0 auto;padding-left: 10px;}
.commisioner-uid{flex:0 0 auto;padding-left: 10px;}
.commisioner-operator{flex:1 1 auto;text-align: right;}
</style>