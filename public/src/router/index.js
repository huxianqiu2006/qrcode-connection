import Vue from 'vue'
import store from '../store/'
import Router  from 'vue-router'
import Frame from '../pages/Frame.vue'
import Login from '../pages/Login.vue'
import Register from '../pages/Register.vue'
import Error from '../pages/Error.vue'
import Index from '../pages/Index.vue'
import User from '../pages/User.vue'
import UserModify from '../pages/user/Modify.vue'
import UserQrcodeAllocation from '../pages/user/Allocation.vue'
import Account from '../pages/Account.vue'
import AccountEdit from '../pages/AccountEdit.vue'
import AccountDashboard from '../pages/AccountDashboard.vue'
import AccountCustomer from '../pages/AccountCustomer.vue'
import AccountVerifFile from '../pages/AccountVerifFile.vue'
import AccountSetting from '../pages/AccountSetting.vue'
import Activity from '../pages/Activity.vue'
import ActivityEdit from '../pages/ActivityEdit.vue'
import QrcodeAllocation from '../pages/QrcodeAllocation.vue'
import QrcodeAllocationEdit from '../pages/QrcodeAllocationEdit.vue'
import QrcodeAllocationQrcodeList from '../pages/QrcodeAllocationQrcodeList.vue'
import MiniProgram from '../pages/MiniProgram.vue'
import PlatformDashboard from '../pages/platform/Dashboard.vue'
import PlatformQrcodeAllocation from '../pages/platform/QrcodeAllocation.vue'
import PlatformQrcodeAllocationModify from '../pages/platform/QrcodeAllocationModify.vue'
import Setting from '../pages/Setting.vue'
const originalPush = Router.prototype.push
Router.prototype.push = function push(location){
  return originalPush.call(this, location).catch(err => err)
}
Vue.use(Router)
export default new Router({
  mode:'hash',
  routes:[
    {path:'/login',component:Login,meta:{}},
    {path:'/register',component:Register,meta:{}},
    {path:'/error',component:Error,meta:{}},
    {path:'/',component:Frame,meta:{},children:[
	    {path:'/platform/dashboard',component:PlatformDashboard,meta:{realPath:'/platform',breadCrumb:[{name:'平台',path:'/platform'},{name:'数据统揽',path:''}]}},
		  {path:'/platform/qrcodeallocation',component:PlatformQrcodeAllocation,meta:{realPath:'/platform',breadCrumb:[{name:'平台',path:'/platform'},{name:'用户分发',path:''}]}},
		  {path:'/platform/qrcodeallocation/modify',component:PlatformQrcodeAllocationModify,meta:{realPath:'/platform',breadCrumb:[{name:'平台',path:'/platform'},{name:'用户分发',path:'/platform/qrcodeallocation'},{name:'修改',path:''}]}},
		  {path:'/account',component:Account,meta:{realPath:'/account',breadCrumb:[{name:'公众号',path:'/account'}]}},
			{path:'/account/edit',component:AccountEdit,meta:{realPath:'/account',breadCrumb:[{name:'公众号',path:'/account'},{name:'编辑',path:''}]}},
		  {path:'/account/dashboard',component:AccountDashboard,meta:{realPath:'/account/index',breadCrumb:[{name:'公众号',path:'/account/dashboard'},{name:'数据统揽',path:''}]}},
			{path:'/activity',component:Activity,meta:{realPath:'/account',breadCrumb:[{name:'公众号',path:'/account/dashboard'},{name:'活动',path:''}]}},
			{path:'/activity/edit',component:ActivityEdit,meta:{realPath:'/account/activity',breadCrumb:[{name:'公众号',path:'/account/dashboard'},{name:'活动',path:'/account/activity'},{name:'编辑',path:''}]}},
			{path:'/qrcode-allocation',component:QrcodeAllocation,meta:{realPath:'/account/',breadCrumb:[{name:'公众号',path:'/account/qrcode-allocation'},{name:'码段',path:''}]}},
			{path:'/qrcode-allocation/edit',component:QrcodeAllocationEdit,meta:{realPath:'/account/',breadCrumb:[{name:'公众号',path:'/account/qrcode-allocation'},{name:'码段',path:''}]}},
			{path:'/qrcode-allocation/qrcode-list',component:QrcodeAllocationQrcodeList,meta:{realPath:'/account/',breadCrumb:[{name:'公众号',path:'/account/qrcode-allocation'},{name:'码段',path:''}]}},
			{path:'/account/customer',component:AccountCustomer,meta:{realPath:'/account/customer/',breadCrumb:[{name:'公众号',path:'/account/dashboard'},{name:'用户',path:''}]}},
  		{path:'/account/verif-file',component:AccountVerifFile,meta:{realPath:'/account/verif-file',breadCrumb:[{name:'公众号',path:'/account/dashboard'},{name:'验证文件',path:''}]}},
  		{path:'/account/setting',component:AccountSetting,meta:{realPath:'/account/setting',breadCrumb:[{name:'公众号',path:'/account/dashboard'},{name:'设置',path:''}]}},
		  {path:'/user',component:User,meta:{realPath:'/user',breadCrumb:[{name:'用户管理',path:''}]}},
		  {path:'/user/modify',component:UserModify,meta:{realPath:'/user/modify',breadCrumb:[{name:'用户管理',path:'/user'},{name:'修改',path:''}]}},
		  {path:'/user/qrcodeallocation',component:UserQrcodeAllocation,meta:{realPath:'/user/qrcodeallcation',breadCrumb:[{name:'用户管理',path:'/user'},{name:'修改',path:''}]}},
		  {path:'/setting',component:Setting,meta:{realPath:'/platform',breadCrumb:[{name:'设置',path:''}]}},
			{path:'/miniprogram',component:MiniProgram,meta:{realPath:'/miniprogram',breadCrumb:[{name:'小程序',path:''}]}},
  		]
		},
  ]
})