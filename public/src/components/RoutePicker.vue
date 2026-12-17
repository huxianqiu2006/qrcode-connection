<template>
  <el-dialog class="el-dialog__routepicker" title="链接选择器" :visible.sync="isRoutePickerShow" @close="saveClose" :close-on-click-modal="false">
    <el-form label-width="80px" ref="routeForm" :model="routeObj" :rules="routeRules">
    <el-tabs :stretch="true" v-model="routeObj.tabName" @tab-click="getDatas">
    <el-tab-pane :label="tab.title" :name="tab.id" v-for="(tab,indext) in routes">
       <template v-if="tab.id=='userdefine'">
          <div class="route-picker-formgroup">
            <div class="route-picker-feild-160">
                <el-form-item label-width="0" label="" prop="routeFunction">
                  <el-radio name="routeFunction" label="route"  v-model="routeObj.routeFunction">链接地址</el-radio>
                </el-form-item>
              </div>
              <div class="route-picker-feild-11auto">
                <el-form-item label-width="0" label="" prop="route">
                  <el-input size="small"  v-model="routeObj.route"></el-input>
                </el-form-item>
            </div>
          </div>
          <div class="route-picker-formgroup">
            <div class="route-picker-feild-160">
                <el-form-item label-width="0" label="" prop="routeFunction">
                  <el-radio name="routeFunction" label="mobile"  v-model="routeObj.routeFunction">电话号码</el-radio>
                </el-form-item>
              </div>
              <div class="route-picker-feild-11auto">
                <el-form-item label-width="0" label="" prop="mobile">
                  <el-input size="small"  v-model="routeObj.mobile"></el-input>
                </el-form-item>
            </div>
          </div>
      </template>
      <template v-if="tab.id=='miniprogram'">
          <el-form-item label="APPID" prop="appId">
              <el-input size="small" v-model="routeObj.appId"></el-input>
          </el-form-item>
          <el-form-item label="链接"  prop="route">
            <el-input size="small" v-model="routeObj.route"></el-input>
          </el-form-item>
      </template>
      <template v-if="tab.id=='goods'">
          <div class="route-picker-goods-search">
            <div class="route-picker-goods-search-controlbox">
            <el-input size="small" v-model="goodsTitle">
                <div slot="append" @click="getDatas">搜索</div>
            </el-input>
            </div>
          </div>
          <el-table :data="goodss" style="width: 100%;">
            <el-table-column label="缩略图" width="80">
              <template slot-scope="scope">
               <img :src="siteInfo.attachurl+scope.row.thumb" width="60">
              </template>
            </el-table-column>
            <el-table-column prop="title" label="标题"></el-table-column>
            <el-table-column label="价格" width="120">
              <template slot-scope=scope>
                  <template v-if="scope.row.isticket==1">
                    <span class="route-picker-goods-price">￥{{scope.row.skus[0].ticket_retail_price_low}}</span>
                  </template>
                  <template v-else>
                      <span class="route-picker-goods-price">￥{{scope.row.skus[0].price}}</span><span v-if="scope.row.skus.length>1" class="route-picker-goods-qi">起</span>
                  </template>
              </template>   
            </el-table-column>
            <el-table-column label="操作" width="100">
                <template slot-scope=scope>
                  <el-button type="primary" size="small"  v-if="routeObj.goodsId==scope.row.id" @click="chooseRoute(scope.row)">选中</el-button>
                  <el-button type="default" size="small" v-else @click="chooseRoute(scope.row)">选中</el-button>
                </template>
            </el-table-column>
          </el-table>
          <el-pagination class="mg-t-20" @current-change="getDatas" :page-size="5" :current-page.sync="currentPage" background layout="prev,pager,next" :total="total"></el-pagination>
       </template>
       <template v-if="tab.id=='groupgoods'">
          <el-table :data="groupGoodss" style="width: 100%;">
            <el-table-column label="缩略图" width="80">
              <template slot-scope="scope">
               <img :src="siteInfo.attachurl+scope.row.thumb" width="60">
              </template>
            </el-table-column>
            <el-table-column prop="title" label="标题"></el-table-column>
            <el-table-column label="价格" width="120">
              <template slot-scope=scope>
                  <template>
                      <span class="route-picker-goods-price">￥{{scope.row.skus[0].groupprice}}</span><span v-if="scope.row.skus.length>1" class="route-picker-goods-qi">起</span>
                  </template>
              </template>   
            </el-table-column>
            <el-table-column label="操作" width="100">
                <template slot-scope=scope>
                  <el-button type="primary" size="small" v-if="routeObj.groupGoodsId==scope.row.id" @click="chooseRoute(scope.row)">选中</el-button>
                  <el-button type="default" size="small" v-else @click="chooseRoute(scope.row)">选中</el-button>
                </template>
            </el-table-column>
          </el-table>
          <el-pagination class="mg-t-20" @current-change="getDatas" :page-size="5" :current-page.sync="currentPage" background layout="prev,pager,next" :total="total"></el-pagination>
       </template>
       <template v-if="tab.id=='lottery'">
          <el-table :data="lotterys" style="width: 100%;">
            <el-table-column label="缩略图" width="80">
              <template slot-scope="scope">
               <img :src="siteInfo.attachurl+scope.row.thumb" width="60">
              </template>
            </el-table-column>
            <el-table-column prop="title" label="标题"></el-table-column>
            <el-table-column label="起止时间" width="160">
              <template slot-scope=scope>
                <div>{{scope.row.starttime | fmtTime('yyyy-MM-dd hh:mm:ss')}}</div>
                <div>{{scope.row.endtime | fmtTime('yyyy-MM-dd hh:mm:ss')}}</div>
              </template>   
            </el-table-column>
            <el-table-column label="活动状态" width="110">
              <template slot-scope=scope>
                 <template v-if="timeStamp()<scope.row.starttime">
                  <el-tag type="info" size="small">即将开始</el-tag>
                  </template>
                  <template v-if="timeStamp()>scope.row.starttime">
                  <el-tag type="warning" size="small" v-if="scope.row.isannounce==0&&scope.row.endtime>timeStamp()">进行中</el-tag>
                   <el-tag type="warning" size="small" v-if="scope.row.isannounce==0&&scope.row.endtime<timeStamp()">待开奖</el-tag>
                   <el-tag type="success" size="small" v-if="scope.row.isannounce==1">已开奖</el-tag>
                 </template>
              </template>   
            </el-table-column>
            <el-table-column label="操作" width="100">
                <template slot-scope=scope>
                  <el-button type="primary" size="small" v-if="routeObj.lotteryId==scope.row.id" @click="chooseRoute(scope.row)">选中</el-button>
                  <el-button type="default" size="small" v-else @click="chooseRoute(scope.row)">选中</el-button>
                </template>
            </el-table-column>
          </el-table>
          <el-pagination class="mg-t-20" @current-change="getDatas" :page-size="5" :current-page.sync="currentPage" background layout="prev,pager,next" :total="total"></el-pagination>
       </template>
       <template v-if="tab.id=='live'">
          <el-table :data="lives" style="width: 100%;">
            <el-table-column label="直播间" prop="name">
              <template slot-scope="scope">
                <div class="sp-info">
                  <el-image :src="hasHttp(scope.row.cover_img)?siteInfo.imagedlapi+scope.row.cover_img:siteInfo.webimagesurl+scope.row.cover_img" style="flex:0 0 40px; width:40px; height: 40px;"></el-image>
                  <div class="sp-info--title">{{scope.row.name | cutStr(28,true)}}</div>
                </div>
              </template>
            </el-table-column>
            <el-table-column label="操作" width="100">
                <template slot-scope=scope>
                  <el-button type="primary" size="small" v-if="routeObj.roomid==scope.row.roomid" @click="chooseRoute(scope.row)">选中</el-button>
                  <el-button type="default" size="small" v-else @click="chooseRoute(scope.row)">选中</el-button>
                </template>
            </el-table-column>
          </el-table>
          <el-pagination class="mg-t-20" @current-change="getDatas" :page-size="5" :current-page.sync="currentPage" background layout="prev,pager,next" :total="total"></el-pagination>
       </template>
       <template v-if="tab.children">
          <template v-for="(child,indexc) in tab.children">
            <template v-if="child.children">
              <div class="route-picker-subtypes-title">{{child.title}}</div>
              <div class="route-picker-subtypes">
              <div class="route-picker-subtypes-subtype" v-bind:class="{active:routeObj.route==sub.route||tempRouteObj.route==sub.route,'right-direction':sub.hasOwnProperty('child'),'right-direction__small':sub.hasOwnProperty('child')}"  :data-route="sub"  @click="chooseRoute(sub)" v-for="(sub,indexs) in child.children">
                   <div class="route-picker-subtypes-subtype-titlebox">
                     <div class="route-picker-subtypes-subtype-title">{{sub.title}}</div>
                     <div class="route-picker-subtypes-subtype-childtitle" v-if="routeObj.route==sub.route&&routeObj.child&&routeObj.child.title">{{routeObj.child.title}}</div>
                   </div>
              </div>
              </div>
            </template>
            <template v-else>
              <div class="route-picker-subtypes">
              <div class="route-picker-subtypes-subtype" :data-route="child"  @click="chooseRoute">{{child.name}}</div>
            </div>
            </template>
          </template>
       </template>
    </el-tab-pane>
  </el-tabs>
  </el-form>
    <el-row class="mg-t-20" type="flex" justify="center">
        <el-button type="primary" @click="saveChooseRoute">确定</el-button><el-button type="default" @click="isRoutePickerShow=false" class="mg-l-100">取消</el-button>
    </el-row>
    <el-dialog width="50%" title="子选项" :visible.sync="isChildRoutePickerShow" @close="onChildRoutePickerClose" :append-to-body="true">
        <div class="route-picker-subtypes-subtype-childs">
             <template v-if="tempRouteObj.route=='/pages/goods/list'">
             <div class="route-picker-subtypes-subtype-child" v-for="(item,index) in cates" @click="chooseRouteChild(item)">{{item.name}}</div>
             </template>
             <template v-else-if="tempRouteObj.route=='/pages/goods/special'">
             <div class="route-picker-subtypes-subtype-child" v-for="(item,index) in specials" @click="chooseRouteChild(item)">{{item.name}}</div>
             </template>
			 <template v-else-if="tempRouteObj.route=='/packages/video/index'">
			 <div class="route-picker-subtypes-subtype-child" v-for="(item,index) in cates" @click="chooseRouteChild(item)">{{item.name}}</div>
			 </template>
        </div>
    </el-dialog>
  </el-dialog>
</template>
<script type="text/javascript">
  export default {
  name: 'RoutePicker',
  props:['currDataIndex','currData','comkey','siteid'],
  data(){
    let vm=this
    var routeValidator=function(rule, value, callback){
        if (vm.routeObj.tabName=='userdefine'){
           if (vm.routeObj.routeFunction=='route'){
             if (!value){
                 callback(new Error('不能为空'));
             }else{
                 callback()
             }
           }else{
             callback()
           }
        }else{
           callback();
        }
    }
    var mobileValidator=function(rule, value, callback){
        if (vm.routeObj.tabName=='userdefine'){
           if (vm.routeObj.routeFunction=='mobile'){
             if (!value){
                 callback(new Error('不能为空'));
             }else{
                 callback()
             }
           }else{
             callback()
           }
        }else{
           callback();
        }
    }
    var routeObj=Object.assign({},{tabName:'mallpages',goodsId:'',groupGoodsId:'',cateId:'',specialId:'',title:'',route:'',routeType:'',routeFunction:'',appId:'',isChild:0,child:{}},JSON.parse(JSON.stringify(this.currData)))
    var routeIndex=this.currDataIndex;
    return {
      routes:[{id:'mallpages',title:'商城页面','children':[{id:'mallpages',title:'商城页面',children:[{title:'首页',route:'/pages/default/index',routeType:'switchTab'},{title:'商家列表',route:'/packages/merchant/index',routeType:'navigate'},{title:'商品列表',route:'/pages/goods/list',routeType:'navigate',module:'goods',child:{}},{title:'拼团列表',route:'/packages/groupgoods/index',routeType:'navigate'},{title:'抽奖列表',route:'/packages/lottery/index',routeType:'navigate'},{title:'专题列表',route:'/pages/goods/special',routeType:'navigate',module:'special',child:{}},{title:'会员卡',route:'/pages/card/index',routeType:'switchTab'},{title:'评论首页',route:'/pages/default/comment',routeType:'switchTab'},{title:'个人中心',route:'/pages/mc/index',routeType:'switchTab'},{title:'我的订单',route:'/packages/order/index',routeType:'navigate'},{title:'拼团订单',route:'/packages/groupgoods/order',routeType:'navigate'},{title:'抽奖订单',route:'/packages/lottery/order',routeType:'navigate'},{title:'我的红包',route:'/packages/sale/redpack/index',routeType:'navigate'},{title:'视频列表',route:'/packages/video/index',routeType:'navigate',module:'video',child:{}}]},{id:'commision',title:'分销',children:[{title:'申请分销员',route:'/packages/commision/apply',routeType:'navigate'},{title:'分销首页',route:'/packages/commision/index',routeType:'navigate'},{title:'推广说明',route:'/pages/default/detail?type=commisdetail',routeType:'navigate'}]},{id:'merchant',title:'商家',children:[{title:'商家入驻',route:'/packages/merchant/apply',routeType:'navigate'},{title:'商家登录',route:'/packages/mchmanage/login',routeType:'navigate'}]}]},{id:'goods',title:'商品',children:[],routeType:'navigate'},{id:'groupgoods',title:'拼团',children:[],routeType:'navigate'},{id:'lottery',title:'抽奖',children:[],routeType:'navigate'},{id:'live',title:'直播',children:[],routeType:'navigate'},{id:'plugin',title:'应用',routeType:'navigate','children':[{id:'creditmall',title:'积分商城',children:[{title:'积分商城',route:'/packages/creditmall/index',routeType:'navigate'}]},{id:'sign',title:'签到',children:[{title:'签到',route:'/packages/sign/index',routeType:'navigate'}]}]},{id:'userdefine',title:'自定义页面',routeType:'navigate',routeFunction:'route'},{id:'miniprogram',title:'小程序链接',routeType:'navigate'}],
      isRoutePickerShow:false,
      isChildRoutePickerShow:false,
      currTabName:'mallpages',
      goodss:[],
      redpacks:[],
      specials:[],
      lives:[],
      cates:[],
      routeObj,
      routeIndex,
      goodsTitle:'',
      currentPage:1,
      total:0,
      tempRouteObj:{},
      groupGoodsTotal:0,
      groupGoodss:[],
      lotterys:[],
      routeRules:{
          appId: [
            { required: true, message: '请填写该项', trigger: 'blur' },
          ],
          route: [
            { validator: routeValidator, message: '请填写该项', trigger: 'blur' },
          ],
          mobile: [
            { validator: mobileValidator, message: '请填写该项', trigger: 'blur' },
          ],
          routeFunction: [
            { required: true, message: '请填写该项', trigger: 'blur' },
          ]
      }
    }
  },
  computed:{
    siteInfo:function(){return this.$store.state.siteInfo},
    account:function(){return this.$store.state.account},
    siteSettings:function(){return this.$store.state.siteSettings},
    settings:function(){return this.$store.state.settings},
    accounts:function(){return this.$store.state.accounts}
  },
  watch:{
    currData:{
      handler:function(newVal,oldVal){
          this.routeObj=Object.assign({},{tabName:'mallpages',goodsId:'',groupGoodsId:'',cateId:'',specialId:'',title:'',route:'',routeType:'',routeFunction:'',appId:'',isChild:0},JSON.parse(JSON.stringify(newVal)))
          //console.log(this.routeObj)
      },
      immediate:true,
      deep:true
    }
  },
  methods:{
    onChildRoutePickerClose:function(){
       var vm=this
       vm.tempRouteObj={};
    },
    show:function(isShow=true){
      if (isShow){
        this.routeIndex=this.currDataIndex;
        this.isRoutePickerShow=true
        this.currentTab=0
        this.getDatas();
      }else{
        this.isRoutePickerShow=false
      }
    },
    getDatas:function(data){
      var vm=this,params={};
      vm.routeObj.routeType=vm.routes.find(item=>item.id==vm.routeObj.tabName).routeType
      vm.routeObj.routeFunction=vm.routes.find(item=>item.id==vm.routeObj.tabName).routeFunction
      if (vm.settings.base.base.ismultisite){
           params.siteid=vm.siteid
       }
      if (vm.routeObj.tabName=='goods'){
        if (!isNaN(data)){
           params.page=data;
        }
        if (vm.goodsTitle){
           params.title=vm.goodsTitle
        }
        vm.http('post','page.page.getgoodspickerdata',params).then(res=>{
           vm.goodss=res.goodss
           vm.total=parseInt(res.goodstotal);
        })
      }
      if (vm.routeObj.tabName=='groupgoods'){
        if (!isNaN(data)){
           params.page=data
        }
        vm.http('post','page.page.getgroupgoodspickerdata',params).then(res=>{
           vm.groupGoodss=res.groupgoodss
           vm.total=parseInt(res.groupgoodstotal);
        })
      }
      if (vm.routeObj.tabName=='lottery'){
        if (!isNaN(data)){
           params.page=data
        }
        vm.http('post','page.page.getlotterypickerdata',params).then(res=>{
           vm.lotterys=res.lotterys
           vm.total=parseInt(res.lotterytotal);
        })
      }
      if (vm.routeObj.tabName==='special'){
        if (!isNaN(data)){
           params.page=data
        }
        vm.http('post','page.page.getspecials',params).then(res=>{
           vm.specials=res.specials
           vm.total=parseInt(res.total);
        })
      }
      if (vm.routeObj.tabName==='cate'){
        if (!isNaN(data)){
           params.page=data
        }
        vm.http('post','page.page.getcates',params).then(res=>{
           vm.cates=res.cates
           vm.total=parseInt(res.total);
        })
      }
      if (vm.routeObj.tabName==='live'){
        if (!isNaN(data)){
           params.page=data
        }
        vm.http('post','page.page.getlives',params).then(res=>{
           vm.lives=res.lives
           vm.total=parseInt(res.livestotal);
        })
      }
    },
    chooseRouteChild:function(params){
      var vm=this,child
      if (vm.tempRouteObj.route=='/pages/goods/list'){
          child={child:{title:params.name,route:'/pages/goods/list?cateid='+params.id,routeType:'navigate'},isChild:1}
          vm.routeObj=Object.assign({},vm.tempRouteObj,child);
      }
      if (vm.tempRouteObj.route=='/pages/goods/special'){
          child={child:{title:params.name,route:'/pages/goods/special?specialid='+params.id,routeType:'navigate'},isChild:1}
          vm.routeObj=Object.assign({},vm.tempRouteObj,child);
      }
	  if (vm.tempRouteObj.route=='/packages/video/index'){
	      child={child:{title:params.name,route:'/packages/video/index?cateid='+params.id,routeType:'navigate'},isChild:1}
	      vm.routeObj=Object.assign({},vm.tempRouteObj,child);
	  }
      vm.isChildRoutePickerShow=false
    },
    chooseRoute:function(params){
      var vm=this,e=event||window.event,params2={};
      params.tabName=vm.routeObj.tabName
      if (vm.routeObj.tabName=='goods'){
          vm.routeObj=Object.assign({},{tabName:params.tabName,goodsId:params.id,route:`/pages/goods/detail?id=${params.id}`,routeType:vm.routeObj.routeType,title:params.title})
      }
      if (vm.routeObj.tabName=='groupgoods'){
          vm.routeObj=Object.assign({},{tabName:params.tabName,groupGoodsId:params.id,route:`/packages/groupgoods/detail?id=${params.id}`,routeType:vm.routeObj.routeType,title:params.title})
      }
      if (vm.routeObj.tabName=='lottery'){
          vm.routeObj=Object.assign({},{tabName:params.tabName,lotteryId:params.id,route:`/packages/lottery/detail?id=${params.id}`,routeType:vm.routeObj.routeType,title:params.title})
      }
      if (vm.routeObj.tabName=='cate'){
          vm.routeObj=Object.assign({},{tabName:params.tabName,cateId:params.id,route:`/pages/goods/list?id=${params.id}`,routeType:vm.routeObj.routeType,title:params.name})
      }
      if (vm.routeObj.tabName=='special'){
          vm.routeObj=Object.assign({},{tabName:params.tabName,specialId:params.id,route:`/pages/goods/special?id=${params.id}`,routeType:vm.routeObj.routeType,title:params.name})
      }
      if (vm.routeObj.tabName=="mallpages"){
          if (params.hasOwnProperty('child')){
              vm.tempRouteObj=Object.assign({},params);
              if (params.route=="/pages/goods/list"){
                 if (vm.settings.base.base.ismultisite){
                    params2.siteid=vm.siteid;
                 }
                 vm.http('post','page.page.getroutepickercates',params2).then(res=>{
                 vm.cates=res.cates
                 vm.isChildRoutePickerShow=true
                 })
              }
              if (params.route=="/pages/goods/special"){
                 if (vm.settings.base.base.ismultisite){
                    params2.siteid=vm.siteid;
                 }
                 vm.http('post','page.page.getroutepickerspecials',params2).then(res=>{
                 vm.specials=res.specials
                 vm.isChildRoutePickerShow=true
                 })
              }
			  if (params.route=="/packages/video/index"){
			     if (vm.settings.base.base.ismultisite){
			        params2.siteid=vm.siteid;
			     }
			     vm.http('post','page.page.getroutepickercates',params2).then(res=>{
			     vm.cates=res.cates
			     vm.isChildRoutePickerShow=true
			     })
			  }
          }else{
            vm.routeObj=Object.assign({},params);
          }
      }
      if (vm.routeObj.tabName=="plugin"){
         vm.routeObj=Object.assign({},params);
      }
      if (vm.routeObj.tabName=='live'){
          vm.routeObj=Object.assign({},{tabName:params.tabName,roomid:params.roomid,route:`plugin-private://wx2b03c6e691cd7370/pages/live-player-plugin?room_id=${params.roomid}`,routeType:vm.routeObj.routeType,title:params.name})
      }
      vm.$forceUpdate();
    },
    saveChooseRoute:function(){
      var vm=this
      if (vm.routeObj.tabName=='miniprogram'){
         Promise.all(['appId','route'].map(item => {
            return new Promise((resolve, reject) => {
              this.$refs['routeForm'].validateField(item, result => {
                resolve(result);
              })
            })
        })).then(result => {
            // result返回各个字段的验证信息，如果为空字符串则认为验证通过
            let msg = result.find(res => {
              return res != '';
            });
            if (!msg){
                  vm.routeObj=Object.assign({},vm.routeObj,{child:{},isChild:0})
                  vm.$emit('saveChooseRoute',vm.routeObj);
                  vm.isRoutePickerShow=false
            }else{

            }
        })    
      }else if (vm.routeObj.tabName=='userdefine'){
         Promise.all(['routeFunction','route','mobile'].map(item => {
            return new Promise((resolve, reject) => {
              this.$refs['routeForm'].validateField(item, result => {
                resolve(result);
              })
            })
        })).then(result => {
            // result返回各个字段的验证信息，如果为空字符串则认为验证通过
            let msg = result.find(res => {
              return res != '';
            });
            if (!msg){
                  vm.routeObj=Object.assign({},vm.routeObj,{child:{},isChild:0})
                  vm.$emit('saveChooseRoute',vm.routeObj);
                  vm.isRoutePickerShow=false
            }else{

            }
        })
      }else{
        vm.$emit('saveChooseRoute',vm.routeObj);
        vm.isRoutePickerShow=false
      }
    },
    searchGoods:function(){

    },
    saveClose:function(){
      var vm=this;
      //this.routeObj=Object.assign({},{tabName:'',goodsId:'',cateId:'',specialId:'',title:'',route:'',routeType:'',appid:'',roomid:''})
    }
  },
  components:{
  }
}
</script>
<style scoped>
.route-picker-subtypes-title{font-size: 14px;font-weight: bolder;line-height:50px;}
.route-picker-subtypes{display:flex;align-items: center;flex-wrap: wrap;}
.route-picker-subtypes-subtype{padding:0 10px; border:1px solid #DCDFE6; margin:0 20px 10px 0;box-sizing: border-box;display: flex;align-items: center;flex-wrap: wrap;height:40px;}
.route-picker-subtypes-subtype.active{border: 1px solid #409EFF }
.route-picker-subtypes-subtype-titlebox{text-align: center;}
.route-picker-subtypes-subtype.active .route-picker-subtypes-subtype-title{color: #409EFF}
.route-picker-subtypes-subtype-childtitle{color:#909399;font-size:12px;}
.route-picker-subtypes-subtype.active .route-picker-subtypes-subtype-childtitle{color:#409EFF}
.route-picker-subtypes-subtype-childs{display:flex;align-items: center;}
.route-picker-subtypes-subtype-child{padding:0 10px; border:1px solid #DCDFE6; margin:0 20px 10px 0;box-sizing: border-box;display: flex;align-items: center;flex-wrap: wrap;height:35px;}
/deep/ .el-tabs__content{padding:0 0 0 0!important}
.route-picker-goods-price{color: #f00}
.route-picker-goods-qi{font-size: 12px;padding-left: 5px;}
.route-picker-feild-160{flex: 0 0 160px;}
.route-picker-feild-11auto{flex: 1 1 auto;padding-left: 10px;}
.route-picker-goods-search{
  display: flex;margin-bottom: 20px;
}
.route-picker-goods-search-controlbox{
  display:0 0 300px;
}
.route-picker-special-topimg{width: 100px;height: 62.5px;}
.route-picker-formgroup{display: flex;align-items: center;}
.route-picker-formgroup:not(:first-child){margin-top: 22px}
.route-picker-feildname{display:0 0 100px;padding: 0 12px  0 0;text-align: right;}
.sp-info{display: flex;align-items: center}
.sp-info--title{padding-left: 10px;font-size: 14px}
.el-dialog__routepicker /deep/ .el-tabs__content{height: 509px;overflow-x: hidden; overflow-y: scroll;}
.el-dialog__routepicker /deep/ .el-table__body-wrapper{height:350px;}
</style>