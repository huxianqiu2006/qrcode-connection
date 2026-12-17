<template>
<div class="">
<el-dialog title="测试消息" :visible.sync="isShowParamChoose" @close="closeChoose()" width="700px" :close-on-click-modal="false">
    <div class="dialog-body">
        <el-form ref="paramChoose" :model="paramChoose">
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='goods'&&(template.categorydepth1=='newordernoticemember'||template.categorydepth1=='newordernoticemerchantuserboss')">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+'：'+item.goodstitles" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='goods'&&template.categorydepth1=='orderabnormalacceptnoticemember'">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+'：'+item.goodstitles" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='goods'&&template.categorydepth1=='commisionordernoticecommisioner'">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+'：'+item.goodstitles" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='goods'&&template.categorydepth1=='orderverifnoticemerchantuser'">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+'：'+item.goodstitles" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='goods'&&template.categorydepth1=='orderabnormalresultnoticemember'">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+'：'+item.goodstitle" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='goods'&&template.categorydepth1=='ticketorderabnormalacceptnoticemember'">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+'：'+item.goodstitle" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='goods'&&template.categorydepth1=='newordernoticemerchantuser'">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+'：'+item.goodstitles" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='goods'&&(template.categorydepth1=='orderabnormalnoticemerchantuser'||template.categorydepth1=='orderabnormalnoticemerchantuserboss')">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+'：'+item.goodstitle" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='goods'&&template.categorydepth1=='newordernoticeuser'">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+'：'+item.goodstitles" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='goods'&&template.categorydepth1=='orderabnormalnoticeuser'">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+'：'+item.goodstitle" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择核销记录',trigger:'blur'}]" v-if="template.categorydepth0=='goods'&&template.categorydepth1=='orderverifnoticemember'">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择核销记录">
				<el-option v-for="(item,index) in data" :label="item.id+'：'+cutStr(item.goodstitle,10)+item.encodecodes" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择售后记录',trigger:'blur'}]" v-if="template.categorydepth0=='goods'&&template.categorydepth1=='orderabnormalresultnoticemerchantuserboss'">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择售后记录">
				<el-option v-for="(item,index) in data" :label="item.id+'：'+item.goodstitle" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择退款记录',trigger:'blur'}]"  v-if="template.categorydepth0=='goods'&&template.categorydepth1=='orderrefundresultnoticemember'">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择退款记录">
				<el-option v-for="(item,index) in data" :label="item.id+'：'+item.ordersn" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择退款记录',trigger:'blur'}]" v-if="template.categorydepth0=='goods'&&template.categorydepth1=='orderrefundresultnoticemerchantuserboss'">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择退款记录">
				<el-option v-for="(item,index) in data" :label="item.id+'：'+item.ordersn" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择退款记录',trigger:'blur'}]"  v-if="template.categorydepth0=='goods'&&template.categorydepth1=='ticketorderrefundresultnoticemember'">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择退款记录">
				<el-option v-for="(item,index) in data" :label="item.id+'：'+item.ordersn" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择退款记录',trigger:'blur'}]" v-if="template.categorydepth0=='goods'&&template.categorydepth1=='ticketorderrefundresultnoticemerchantuserboss'">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择退款记录">
				<el-option v-for="(item,index) in data" :label="item.id+'：'+item.ordersn" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择提交票务平台记录',trigger:'blur'}]" v-if="template.categorydepth0=='goods'&&template.categorydepth1=='orderabnormalticketplatformacceptnoticemember'">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择提交票务平台记录">
				<el-option v-for="(item,index) in data" :label="item.id+'：'+cutStr(item.goodstitle,20)" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='groupgoods'&&(template.categorydepth1=='newordernoticemember'||template.categorydepth1=='newordernoticemerchantuserboss'||template.categorydepth1=='newordernoticeuser'||template.categorydepth1=='newordernoticemerchantuser')">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+'：'+item.groupgoodstitle" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='groupgoods'&&(template.categorydepth1=='commisionordernoticecommisioner')">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+'：'+item.groupgoodstitle" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='groupgoods'&&(template.categorydepth1=='orderverifnoticemember'||template.categorydepth1=='orderverifnoticemerchantuser')">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+'：'+item.goodstitle" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='groupgoods'&&(template.categorydepth1=='orderabnormalnoticemerchantuserboss'||template.categorydepth1=='orderabnormalnoticeuser'||template.categorydepth1=='orderabnormalresultnoticemember'||template.categorydepth1=='orderabnormalresultnoticemerchantuserboss')">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+'：'+item.ordersn" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='groupgoods'&&(template.categorydepth1=='orderrefundresultnoticemember'||template.categorydepth1=='orderrefundresultnoticemerchantuserboss')">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+'：'+item.ordersn" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='groupgoods'&&(template.categorydepth1=='groupcompletenoticemember')">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+'-'+item.orderid+'：'+item.nickname" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='lottery'&&(template.categorydepth1=='joinactivitynoticemember')">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+':'+item.title" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='lottery'&&(template.categorydepth1=='awardednoticemember')">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+':'+item.title" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='lottery'&&(template.categorydepth1=='awardednoticemerchantuserboss')">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+':'+item.title" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='lottery'&&(template.categorydepth1=='orderverifnoticemember')">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+':'+item.encodeverifcode" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='lottery'&&(template.categorydepth1=='orderverifnoticemerchantuser')">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+':'+item.encodeverifcode" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='card'&&(template.categorydepth1=='newcardordernoticemember')">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+':'+item.cardtitle" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='card'&&(template.categorydepth1=='commisionordernoticecommisioner')">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+':'+item.cardtitle" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
				<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='commision'&&(template.categorydepth1=='commisionerapplychecknoticemember')">
				  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
					<el-option v-for="(item,index) in data" :label="item.id+':'+item.nickname" :value="item.id"></el-option>
				  </el-select>
				</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='commision'&&(template.categorydepth1=='commisionercashoutnoticemember')">
			  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
				<el-option v-for="(item,index) in data" :label="item.id+':'+item.nickname+'提现'+item.amount" :value="item.id"></el-option>
			  </el-select>
			</el-form-item>
			<el-form-item prop="id" :rules="[{required:true,message:'请选择订单',trigger:'blur'}]" v-if="template.categorydepth0=='user'&&(template.categorydepth1=='merchantuserbosscashoutcheckednotice')">
				  <el-select v-model="paramChoose.id" size="small" placeholder="请选择订单">
					<el-option v-for="(item,index) in data" :label="item.id+':'+item.nickname+'提现'+item.amount" :value="item.id"></el-option>
				  </el-select>
			</el-form-item>
			<div class="control-prompt" v-if="type=='template'">已关注关联的认证服务号并且同意授权了个人信息才能被搜索到</div>
			<div class="control-prompt" v-if="type=='subscribe'">已经同意授权或填写了个人信息才能被搜索到,如提示：user refuse请<span class="link-primary" data-page="/packages/developassistant/collectsubscribe"  @click="getQrcode">点此</span>扫码订阅消息后再试</div>
			<!-- 
			<template v-if="type=='sms'">
				<el-form-item prop="mobile" :rules="[{required:true,message:'请输入手机号码',trigger:'blur'}]">
				  <el-input size="small" class="" v-model="paramChoose.mobile" placeholder="请输入手机号码"></el-input>
				</el-form-item>
			</template>
			<template v-if="type=='subscribe'||type=='template'">
				<el-form-item  prop="nickname" :rules="[{required:true,message:'请输入要搜索用户的昵称',trigger:'blur'}]">
				  <el-input size="small" class="" v-model="paramChoose.nickname" placeholder="请输入要搜索用户的昵称">
					 <el-button slot="append" icon="el-icon-search" @click="doSearchMember('paramChoose')"></el-button>
				  </el-input>
				  <div class="control-prompt" v-if="type=='template'">已关注关联的认证服务号并且同意授权了个人信息才能被搜索到</div>
				  <div class="control-prompt" v-if="type=='subscribe'">已经同意授权或填写了个人信息才能被搜索到,如提示：user refuse请<span class="link-primary" data-page="/packages/developassistant/collectsubscribe"  @click="getQrcode">点此</span>扫码订阅消息后再试</div>
				</el-form-item>
				<el-form-item prop="uid" :rules="[{required:true,message:'请选择用户',trigger:'blur'}]">
				  <div class="commisioners">
				  <div class="commisioner" v-for="(item,index) in members">
					<div class="commisioner-avatar">
					<img :src="item.avatar" >
					</div>
					<div class="commisioner-nickname">
					 {{item.nickname}}
					</div>
					<div class="commisioner-uid">
					 {{item.uid}}
					</div> 
					<div class="commisioner-operator">
						<el-button type="primary" size="small" @click="choose(item)" v-if="item.uid==paramChoose.uid">选中</el-button>
						<el-button type="default" size="small" @click="choose(item)" v-else>选中</el-button>
					</div>
				  </div>
				  </div>
				</el-form-item>
			</template> -->
        </el-form>
    </div>
      <div slot="footer" class="dialog-footer text-center">
          <el-button @click="isShowParamChoose=false" size="mini">取消</el-button>
          <el-button @click="sendSubscribeNotice('paramChoose')" type="primary" size="mini"  class="mg-l-50">发送</el-button>
      </div>
</el-dialog>
<el-dialog width="240px" :visible.sync="isShowWxappQrcode">
	<div class="dialog-body__img">
		<img :src="wxappQrcode" width="200" height="200"/>
	</div>
</el-dialog>
</div>
</template>
<script type="text/javascript">
  export default {
  name: 'sendTestNotice',
  props:{},
  data(){
    return {
      paramChoose:{templateid:'',id:'',table:''},
      members:[],
	  isShowParamChoose:false,
      total:0,
      currentPage:1,
      data:[],
	  type:'',
	  template:{},
	  table:'',
	  isShowWxappQrcode:0,
	  wxappQrcode:'',
	  templateType:''
    }
  },
  computed:{
    siteInfo:function(){return this.$store.state.siteInfo},
    account:function(){return this.$store.state.account},
    siteSettings:function(){return this.$store.state.siteSettings},
    settings:function(){return this.$store.state.settings},
    accounts:function(){return this.$store.state.accounts},
  },
  watch:{  
    isShowParamChoose:{
      handler:function(newVal,oldVal){
        if (newVal){
			  var {categorydepth0,categorydepth1,categorydepth2}=this.template;
			  this.templateType='default';
			  this.http('post','getnoticetestrecord',{categorydepth0,categorydepth1,categorydepth2,type:this.templateType}).then(res=>{
				   this.data=res.data
			  })
        }
      },
      immediate:true
    }
  },
  methods:{
	getData:function(templateType){
		var {categorydepth0,categorydepth1,categorydepth2}=this.template;
		this.http('post','getnoticetestrecord',{categorydepth0,categorydepth1,categorydepth2,type:templateType}).then(res=>{
			this.data=res.data
		})
		
	},
	getQrcode:function(){
		var vm=this,e=event||window.event
		vm.http('post','common.getwxappqrcode',{page:e.currentTarget.dataset.page}).then(res=>{
			if (res.errno&&res.errno!=0){
				vm.$message.error(res.message)
				return
			}
			vm.wxappQrcode=res
			vm.isShowWxappQrcode=1;
		})
	},
    choose:function(member){
       var vm=this;
	   vm.$set(vm.paramChoose,'uid',member.uid)
	   vm.$set(vm.paramChoose,'openid',member.openid)
	   vm.$set(vm.paramChoose,'weixinopenid',member.weixinopenid)
    },
    closeChoose:function(){
        var vm=this
        vm.paramChoose={}
        vm.members=[]
        vm.data=[],
        vm.currIndex=-1
    },
    doSearchMember:function(formName){
      var vm=this,params={}
      this.$refs[formName].validateField('nickname', error => {
      // 2种情况：emailError ='请输入邮箱'或者emailError =''（所以返回值为空时，验证通过。返回值非空时，验证失败）
              if (!error) {
				if (vm.type=='subscribe'){
					params.nickname=vm.paramChoose.nickname
					this.http('post','page.page.getmember',params).then(res=>{
					  if (res.members){
					      vm.members=res.members
					  }
					})
				}
				if (vm.type=='template'){
					params.nickname=vm.paramChoose.nickname
					this.http('post','page.page.getweixinmember',params).then(res=>{
					  if (res.members){
					      vm.members=res.members
					  }
					})
				}
              } else {
                return false;
              }
      });
    },
    sendSubscribeNotice:function(formName){
      var vm=this,param={},url;
	  console.log(vm.type,formName)
	  console.log(vm.type)
	  if (vm.type=='sms'){
		  vm.$refs[formName].validateField('id', error => {
		  // 2种情况：emailError ='请输入邮箱'或者emailError =''（所以返回值为空时，验证通过。返回值非空时，验证失败）
		            if (!error) {
							  param={template:vm.template}
							  param.id=vm.paramChoose.id
								if (vm.settings.base.sms.platform==1){
								  url='setting.sms.template.tencent.send'
								}else{
								  url='setting.sms.template.alibaba.send'
								}
							this.http('post',url,param).then(res=>{
								if (res.errno!=0){
									vm.$message.error(res.message)
								}else{
									vm.$message.success(res.message)
								}
							})
		            }
		          })
	  }
	  if (vm.type=='subscribe'){
		  vm.$refs[formName].validateField('id', error => {
		  // 2种情况：emailError ='请输入邮箱'或者emailError =''（所以返回值为空时，验证通过。返回值非空时，验证失败）
		     //console.log(error,1111111111111111111111111)
		    if (!error) {
			  param={template:vm.template}
			  param.id=vm.paramChoose.id
			  param.type=vm.templateType
		  	  let url='setting.subscribenotice.send'
		  	  this.http('post',url,param).then(res=>{
				  if (res.errno!=0){
					 vm.$message.error(res.message)
				  }else{
					 vm.$message.success(res.message)
				  }
			  })
			}			  
		  })
	  }
	  if (vm.type=='template'){
	  					vm.$refs[formName].validateField('id', error => {
	  					// 2种情况：emailError ='请输入邮箱'或者emailError =''（所以返回值为空时，验证通过。返回值非空时，验证失败）
						console.log(error)
	  					  if (!error) {
							  param={template:vm.template}
							  if (vm.template.categorydepth0=='goods'||vm.template.categorydepth0=='groupgoods'||vm.template.categorydepth0=='lottery'||vm.template.categorydepth0=='card'||vm.template.categorydepth0=='commision'||vm.template.categorydepth0=='user'){
								  param.id=vm.paramChoose.id
							  }
							  if (this.templateType){
								  param.type=this.templateType
							  }
	  						  let url='setting.templatenotice.send'
	  						  this.http('post',url,param).then(res=>{
								  if (res.errno!=0){
									 vm.$message.error(res.message)
								  }else{
									 vm.$message.success(res.message)
								  }
							  })
	  					  }			  
	  					})
	  }
    },
    show:function(type,template){
		//console.log(type,templateid,table)
      this.isShowParamChoose=true
      this.currentPage=1;
	  this.type=type,this.template=template
    }
  },
  mounted:function(){
  },
  components:{}
} 
</script>
<style scoped>
.test{}
.dialog-body{height:100px;overflow-y: scroll;overflow-x: hidden;}
.el-form--inline .el-form-item {
    display: inline-block;
    margin-right: 10px;
    vertical-align: top;
    width: auto 
}
.demo-form .demo-form-inline>* {
    margin-right: 10px;
}
.commisioner{display: flex;align-items: center;}
.commisioner:nth-child(n+2){margin-top: 10px;}
.commisioner-avatar{flex:0 0 30px;width:30px;height:30px;}
.commisioner-avatar img{width: 30px;height: 30px;display: block;}
.commisioner-nickname{flex:0 0 auto;padding-left: 10px;}
.commisioner-uid{flex:0 0 auto;padding-left: 10px;}
.commisioner-operator{flex:1 1 auto;text-align: right;}
</style>