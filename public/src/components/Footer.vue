<template>
<div class="footer">
	<div class="footer-body">
	<el-row type="flex" justify="center" align="middle"><el-col :span="24"></el-col></el-row>
	<el-row type="flex" justify="center" align="middle"><el-col :span="24"><span></span><span class="mg-l-10"><span></span><span class="mg-l-10">版权所有</span></span></el-col></el-row>
	</div>
</div>
</template>
<script type="text/javascript">
export default {
name: 'header',
data(){
  return {
    currYear:new Date().getFullYear()
  }
},
computed:{
  config:function(){return this.$store.state.config},
  siteInfo:function(){return this.$store.state.siteInfo},
  setting:function(){return this.$store.state.setting},
},
watch:{},
methods:{
	year:function(){
		return new Date().getFullYear();
	}
},
}
</script>
<style scoped>
.footer{text-align: center;padding:15px;background:#fff;line-height:1.8;height:60px;display: flex;align-items: center;justify-content: center;}
.footer-body{}
.footer:after{content: ' ';display:block;height:55px;}
.copyright{color:#909399;display: flex;justify-content: center;}
.link:link{color: #409EFF;text-decoration: none;}
.link:visited{color: #409EFF;text-decoration: none;}
.link:hover{color: #409EFF;text-decoration: none;}
.link:active{color: #409EFF;text-decoration: none;}
.link:nth-child(n+2){margin-left: 20px;}
.we7{}
.fieldvalue{color:;}
.technicalsupport{color:#909399;display: flex;justify-content:center}
</style>