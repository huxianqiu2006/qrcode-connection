<template>
<div class="">
    <el-dialog title="直播间选择器" :visible.sync="isShowLivePicker" width="800px" @close="cancelChoose" :close-on-click-modal="false">
        <el-row :gutter="10">
        	<el-col :span="24">
        		<el-row>
	    		<el-table :data="lives" style="width: 100%;">
			      <el-table-column prop="roomid" label="id"	width="60"></el-table-column>
			      <el-table-column label="直播间" width="200">
              <template slot-scope=scope>
                <div class="room-info">
                  <img :src="hasHttp(scope.row.cover_img)?siteInfo.imagedlapi+scope.row.cover_img:siteInfo.webimagesurl+scope.row.cover_img" class="room-info-img"/>
                  <div class="room-info-name">{{scope.row.name | cutStr(12)}}</div>
               </div>
              </template>   
            </el-table-column>
            <el-table-column label="主播" width="120">
              <template slot-scope="scope">
                {{scope.row.anchor_name}}
              </template>
            </el-table-column>
            <el-table-column label="状态" width="100">
              <template slot-scope="scope">
                <el-tag type="primary" size="small" v-if="scope.row.live_status==101">直播中</el-tag>
                <el-tag type="danger" size="small" v-if="scope.row.live_status==102">未开始</el-tag>
                <el-tag type="info" size="small" v-if="scope.row.live_status==103">已结束</el-tag>
                <el-tag type="info" size="small" v-if="scope.row.live_status==104">禁播</el-tag>
                <el-tag type="info" size="small" v-if="scope.row.live_status==105">暂停</el-tag>
                <el-tag type="info" size="small" v-if="scope.row.live_status==106">异常</el-tag>
                <el-tag type="info" size="small" v-if="scope.row.live_status==107">已过期</el-tag>
              </template>
            </el-table-column>
            <el-table-column label="时间">
              <template slot-scope="scope">
                <div><span class="key-value"><span class="fieldname">开始</span><span class="fieldvalue">{{scope.row.start_time | fmtTime('yyyy-MM-dd hh:mm')}}</span></span></div>
                <div><span class="key-value"><span class="fieldname">结束</span><span class="fieldvalue">{{scope.row.end_time | fmtTime('yyyy-MM-dd hh:mm')}}</span></span></div>
              </template>
            </el-table-column>
			      <el-table-column label="操作"	width="80">
			      	 <template slot-scope="scope">
               <template v-if="type_=='multi'">
			      	 	<el-button type="primary" size="small" @click="choose(scope.row)" v-if="in2DimensionArray[scope.row.roomid]">选中</el-button>
			      	 	<el-button type="default" size="small" @click="choose(scope.row)" v-else>选中</el-button>
               </template>
               <template v-else>
                  <el-button type="primary" size="small" @click="choose(scope.row)" v-if="liveData_&&scope.row.roomid==liveData_.roomid">选中</el-button>
                  <el-button type="default" size="small" @click="choose(scope.row)" v-else>选中</el-button>
                </template>
			      	 </template>
			      </el-table-column>
			  	</el-table>
          <el-row>
              <el-pagination @current-change="getLives" :current-page="currentPage" page-size="5" background layout="prev,pager,next" :total="total" class="mg-t-20" ></el-pagination>
          </el-row>
			  	</el-row>
        	</el-col>
        </el-row>
        <el-row class="mg-t-20" type="flex" justify="center">
                <el-button type="primary" @click="saveChoose">确定</el-button><el-button type="default" @click="isShowLivePicker=false" class="mg-l-100">取消</el-button>
        </el-row>
    </el-dialog>
</div>
</template>
<script type="text/javascript">
  export default {
  name: 'livePicker',
  props:[
    'liveDatas',
    'liveData',
    'type',
    'comkey'
  ],
  data(){
    return {
    	isShowLivePicker:false,
    	lives:[],
      total:0,
      currentPage:1,
      liveDatas_:[],
      liveData_:{},
      type_:this.type
    }
  },
  computed:{
    siteInfo:function(){return this.$store.state.siteInfo},
    account:function(){return this.$store.state.account},
    siteSettings:function(){return this.$store.state.siteSettings},
    settings:function(){return this.$store.state.settings},
    accounts:function(){return this.$store.state.accounts},
    in2DimensionArray:function(){
      var vm=this,arr={};
      vm.lives.forEach(item=>{
         if (vm.liveDatas_.length>0&&vm.liveDatas_.findIndex(itema=>{ return item.roomid==itema.roomid})!==-1){
            vm.$set(arr,item.roomid,true);
         }
      })
      return arr; 
    }
  },
  watch:{
  	isShowLivePicker:{
  		handler:function(newVal,oldVal){
  			if (newVal===true){
  				 this.getLives();
          if (this.liveDatas){
            this.liveDatas_=JSON.parse(JSON.stringify(this.liveDatas));
          }
          if (this.liveData){
            this.liveData_=JSON.parse(JSON.stringify(this.liveData));
          }
  			}
  		},
  		immediate:true
  	}
  },
  methods:{
    showLivePicker:function(type){
      this.type_=type
      this.isShowLivePicker=true
      this.currentPage=1;
    },
  	choose:function(live){
  		var vm=this,index;
      if (vm.type_=='single'){
        if (vm.liveData_&&vm.liveData_.roomid==live.roomid){
          vm.liveData_=null
        }else{
          vm.liveData_=Object.assign({},vm.liveData_,live);
        }
      }else{
        index=vm.liveDatas_.findIndex(item=>{return item.roomid==live.roomid})
        if (index==-1){
          vm.$set(vm.liveDatas_,vm.liveDatas_.length,{roomid:live.roomid,name:live.name,anchor_name:live.anchor_name,cover_img:live.cover_img,start_time:live.start_time,end_time:live.end_time})
        }else{
          vm.liveDatas_.splice(index,1)
        }
        console.log(vm.liveDatas_)
      }
      //console.log(vm.goodsDatas)
  	},
    saveChoose:function(){
      var vm=this;
      if (vm.type_=='multi'){
        vm.$emit('livePickerChange',vm.type_,vm.liveDatas_);
      }else{
        vm.$emit('livePickerChange',vm.type_,vm.liveData_);
      }
    },
    cancelChoose:function(){
      var vm=this;
      vm.isShowLivePicker=false,vm.type_='',vm.liveDatas_=[],vm.liveData_={};
    },
  	getLives:function(id){
  		var vm=this,e=event||window.event,params={}
      params={page:id}
  		vm.http('post','page.page.getlivepickerdata',params).then(res=>{
  			if (res.lives){
  				vm.lives=res.lives
  			}
        vm.total=parseInt(res.total)
        vm.currentPage=params.page
  		})
  	},
  	onSearch:function(){
  		var vm=this
  		vm.http('post','page.page.getlivepickerdata',{title:vm.search.keyword}).then(res=>{
  			if (res.lives){
  				vm.lives=res.lives
  			}
        vm.total=parseInt(res.livestotal)
  		})
  	}
  },
  mounted:function(){
  },
  components:{}
}
</script>
<style scoped>
.el-form--inline .el-form-item {
    display: inline-block;
    margin-right: 10px;
    vertical-align: top;
    width: auto
}
.demo-form .demo-form-inline>* {
    margin-right: 10px;
}
.search-keyword{width:calc(800px - 40px - 20px - 700px*4/24 - 70px) !important;}
.search-keyword.el-form-item>.el-form-item__content{width:auto !important;display: block !important;}
.cate__active{color: #66b1ff}
.room-info{display: flex;align-items: center;}
.room-info-img{width: 50px;height: 50px;flex:0 0 50px;}
.room-info-name{flex:1 1 auto;padding-left: 10px;}
</style>