<template>
<div class="">
    <el-dialog title="视频选择器" :visible.sync="isShowOrderPicker" width="900px" @close="cancelChoose" :close-on-click-modal="false">
        <el-row :gutter="10">
        	<el-col :span="4">
        		<el-row class="mg-b-5 text-left cate"  v-bind:class="{cate__active:search.cateid==0}">
        		    <div  @click="onSearch('cateid')" :data-cateid="0" data-name="cateid">全部</div>
        		</el-row>
        		<el-row v-bind:class="{cate__active:search.cateid==cate.id}" class="mg-b-5 text-left cate" v-for="(cate,index) in cates">
        		    <div  @click="onSearch('cateid')" :data-cateid="cate.id" data-name="cateid">
					<template v-if="settings.base.base.ismultisite&&!siteInfo.site">
						[{{siteInfo.sites[siteInfo.sites.findIndex(item=>item.id==cate.siteid)]&&siteInfo.sites[siteInfo.sites.findIndex(item=>item.id==cate.siteid)].name}}]
					</template>
					{{cate.name}}
					</div>
        		</el-row>
        	</el-col>
        	<el-col :span="20">
        		<el-row>
        			<el-form :inline="true" :model="search" class="demo-form-inline">
              		  <el-form-item class="search-keyword mg-b-0">
              		    <el-input v-model="search.keyword" class="block" size="small" placeholder="商品标题"></el-input>
              		  </el-form-item>
					  <el-form-item class="search-goodsattrs mg-b-0">
					    <el-checkbox-group size="small" @change="onSearch" v-model="search.dataAttrs">
					       <el-checkbox-button key="hascommisionprice" label="hascommisionprice" :disabled="!canChooseAttr">含佣金</el-checkbox-button>
					    </el-checkbox-group>
					  </el-form-item>
              		  <el-form-item class="mg-b-0">
              		    <el-button type="primary" size="small" @click="onSearch('keyword')">搜索</el-button>
              		  </el-form-item>
                    </el-form>
        		</el-row>
        		<el-row>
	    		<el-table :data="videos" style="width: 100%;max-height: 403px;">
			      <el-table-column prop="id" label="id"	width="60"></el-table-column>
			      <el-table-column label="缩略图" width="80">
			      	<template slot-scope="scope">
			      	 <el-image :src="siteInfo.attachurl+scope.row.thumb" width="60"  class="goods-thumb"></el-image>
			      	</template>
			      </el-table-column>
			      <el-table-column prop="title" label="标题" 	width="">
					  <template slot-scope=scope>
						<div class="title-2row">{{scope.row.title}}</div>
					  </template>   
				  </el-table-column>
			      <el-table-column label="播放" 	width="60">
						<span class="text-danger" slot-scope="scope">{{scope.row.playtime}}</span>
				  </el-table-column>
				  <el-table-column prop="minskudepth0amount" label="商品佣金" 	width="80">
					  <span class="text-danger" slot-scope="scope">{{scope.row.minskudepth0amount}}</span>
				  </el-table-column>
				  <el-table-column 	label="商品销量" width="80">
					  <span class="text-danger" slot-scope="scope">
						{{scope.row.sold+scope.row.virtualsell}}
					  </span>   
				  </el-table-column>
			      <el-table-column label="操作"	width="80">
			      	  <template slot-scope="scope">
						<template v-if="type_=='multi'">
								<el-button type="primary" size="small" @click="choose(scope.row)" v-if="in2DimensionArray(videoDatas_,scope.row.id,'id')">选中</el-button>
								<el-button type="default" size="small" @click="choose(scope.row)" v-else>选中</el-button>
					   </template>
						  <template v-else>
						  <el-button type="primary" size="small" @click="choose(scope.row)" v-if="videoData_&&scope.row.id==videoData_.id">选中</el-button>
						  <el-button type="default" size="small" @click="choose(scope.row)" v-else>选中</el-button>
						</template>
			      	  </template>
			      </el-table-column>
			  	</el-table>
				  <el-row>
					  <el-pagination @current-change="onSearch" :current-page="search.page" background layout="prev,pager,next" :page-size="5" :total="total" class="mg-t-20" ></el-pagination>
				  </el-row>
			  	</el-row>
        	</el-col>
        </el-row>
        <el-row class="mg-t-20" type="flex" justify="center">
                <el-button type="primary" @click="saveChoose">确定</el-button><el-button type="default" @click="isShowOrderPicker=false" class="mg-l-100">取消</el-button>
        </el-row>
    </el-dialog>
</div>
</template>
<script type="text/javascript">
  export default {
  name: 'videoPicker',
  props:{
    'videoDatas':{type:Array,default:[]},
    'videoData':{type:Object,default:{}},
    'dataAttrs':{type:Array,default:[]},
    'canChooseAttr':{type:Number,default:0},
    'type':{type:String,default:'multi'},
	'siteid':{type:String,default:''}
  },
  data(){
    return {
    	isShowOrderPicker:false,
    	videos:[],
    	cates:[],
    	keyword:'',
    	search:{keyword:'',cateid:0,page:1},
      currCateId:0,
      total:0,
      currentPage:1,
      videoDatas_:[],
      videoData_:{},
      type_:this.type,
      total:0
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
  	isShowOrderPicker:{
  		handler:function(newVal,oldVal){
  		  if (newVal===true){
			  if (this.videoDatas){
				this.videoDatas_=JSON.parse(JSON.stringify(this.videoDatas));
			  }
			  if (this.videoData){
				this.videoData_=JSON.parse(JSON.stringify(this.videoData));
			  }
			  this.search.dataAttrs=JSON.parse(JSON.stringify(this.dataAttrs));
			  this.onSearch();
  		  }
  		},
  		immediate:true
  	}
  },
  methods:{
    showGoodsPicker:function(type){
      this.type_=type
      this.isShowOrderPicker=true
      this.currentPage=1;
    },
  	choose:function(video){
  	  var vm=this,index;
      if (vm.type_=='single'){
        if (vm.videoData_&&vm.videoData_.id==video.id){
          vm.videoData_=null
        }else{
          vm.videoData_=Object.assign({},vm.videoData_,video);
        }
      }else{
        index=vm.videoDatas_.findIndex(item=>{return item.id==video.id})
        if (index==-1){
          vm.$set(vm.videoDatas_,vm.videoDatas_.length,video)
        }else{
          vm.videoDatas_.splice(index,1)
        }
      }
  	},
    saveChoose:function(){
      var vm=this;
      if (vm.type_=='multi'){
        vm.$emit('videoPickerChange',vm.type_,vm.videoDatas_);
      }else{
        vm.$emit('videoPickerChange',vm.type_,vm.videoData_);
      }
    },
    cancelChoose:function(){
      var vm=this;
      vm.isShowOrderPicker=false,vm.type_='',vm.videoDatas_=[],vm.videoData_={};
    },
  	getGoods:function(){
  		var vm=this,e=event||window.event,params={}
      if (e.currentTarget.dataset.name=='cateid'){
           params={cateid:id,page:1}
           vm.currCateId=e.currentTarget.dataset.id
      }else{
        params={page:id,cateid:vm.currCateId}
      }
	  if (vm.siteid){
		  params.siteid=vm.siteid
	  }
  		vm.http('post','page.page.getvideopickerdata',params).then(res=>{
  			if (res.videos){
  				vm.videos=res.videos
  			}
            vm.total=res.videototal
  			if (res.cates){
  				vm.cates=res.cates
  			}
			vm.currentPage=params.page
  		})
  	},
  	onSearch:function(type){
      var vm=this,e=event||window.event,params={}
      if (type=='cateid'){
           vm.search.cateid=e.currentTarget.dataset.cateid
           vm.search.page=1;
           params=vm.search;
      }else if (typeof type=='string'){
           vm.search.page=1;
           params=vm.search;
      }else if (type=='search'){
        vm.search.page=1;
        params=vm.search;
      }else if (typeof type=='number'){
        vm.search.page=type;
        params=vm.search;
      }else{
        vm.search.page=1;
        params=vm.search;
      }
	  if (vm.siteid){
		  params.siteid=vm.siteid
	  }
  		vm.http('post','page.page.getvideopickerdata',params).then(res=>{
  			if (res.videos){
  				vm.videos=res.videos
  			}
			vm.total=res.videototal
  			if (res.cates){
  				vm.cates=res.cates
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
.el-form--inline .el-form-item {
    display: inline-block;
    margin-right: 10px;
    vertical-align: top;
    width: auto 
}
.demo-form .demo-form-inline>* {
    margin-right: 10px;
}
.search-keyword{width:200px;}
.search-keyword.el-form-item>.el-form-item__content{width:auto !important;display: block !important;}
.search-attrs{width:200px !important;display: inline-block;}
.search-attrs.el-form-item>.el-form-item__content{width:auto !important;display: block !important;}
.cate__active{color: #66b1ff}
.goods-prices{}
.goods-priceunit{font-size: 12px;color: #FF0101;}
.goods-originalprice{
  font-size: 12px;
    padding-left: 5px;
    color: #7C7C8A;
    text-decoration: line-through;
}
.goods-price{font-size: 12px;color: #FF0101;}
.cate{cursor: pointer;}
.el-table__body-wrapper{overflow-y: scroll;}
</style>