<template>
<div class="">
    <el-dialog title="拼团商品选择器" :visible.sync="isShowGroupGoodsPicker" width="900px" @close="cancelChoose" :close-on-click-modal="false">
        <el-row :gutter="10">
        	<el-col :span="24">
        		<el-row>
        			<el-form :inline="true" :model="search" class="demo-form-inline">
              		  <el-form-item class="search-keyword">
              		    <el-input v-model="search.keyword" class="block" size="small" placeholder="商品标题"></el-input>
              		  </el-form-item>
                    <el-form-item class="search-goodsattrs mg-b-0">
                      <el-checkbox-group size="small" @change="onSearch" v-model="search.dataAttrs">
                         <el-checkbox-button key="hascommisionprice" label="hascommisionprice" :disabled="!canChooseAttr" v-if="settings.commision.base.enable">含佣金</el-checkbox-button>
                      </el-checkbox-group>
                    </el-form-item>
              		  <el-form-item>
              		    <el-button type="primary" size="small" @click="onSearch">搜索</el-button>
              		  </el-form-item>
              </el-form>
        		</el-row>
        		<el-row>
	    		<el-table :data="groupGoodss" style="width: 100%;">
			      <el-table-column prop="id" label="id"	width="60"></el-table-column>
			      <el-table-column label="缩略图" width="80">
			      	<template slot-scope="scope">
			      	 <el-image :src="siteInfo.attachurl+scope.row.thumb" class="goods-thumb" ></el-image>
			      	</template>
			      </el-table-column>
			      <el-table-column prop="title" label="标题"	width="">
              <template slot-scope=scope>
                 {{scope.row.title | cutStr(36,true)}}
              </template>   
            </el-table-column>
			<el-table-column label="佣金" width="100" v-if="settings.commision.base.enable">
			     <template slot-scope="scope">
			       <span class="text-red" v-if="scope.row.iscommision">￥{{scope.row.minskudepth0amount}}</span>
			     </template>
			</el-table-column>
			<el-table-column label="价格" width="100">
                 <template slot-scope="scope">
                   <span class="text-red">￥{{scope.row.skus[0].groupprice}}</span>
                 </template>
            </el-table-column>
			<el-table-column label="销量" width="60">
			     <template slot-scope="scope">
			       {{scope.row.sold+scope.row.virtualsell}}
			     </template>
			</el-table-column>
			      <el-table-column label="操作"	width="80">
			      	  <template slot-scope="scope">
					<template v-if="type_=='multi'">
							<el-button type="primary" size="small" @click="choose(scope.row)" v-if="in2DimensionArray[scope.row.id]">选中</el-button>
							<el-button type="default" size="small" @click="choose(scope.row)" v-else>选中</el-button>
				   </template>
					  <template v-else>
					  <el-button type="primary" size="small" @click="choose(scope.row)" v-if="groupGoodsData_&&scope.row.id==groupGoodsData_.id">选中</el-button>
					  <el-button type="default" size="small" @click="choose(scope.row)" v-else>选中</el-button>
					</template>
			      	  </template>
			      </el-table-column>
			  	</el-table>
          <el-row>
              <el-pagination @current-change="getGroupGoods" :current-page="currentPage" background layout="prev,pager,next" :total="total" class="mg-t-20" ></el-pagination>
          </el-row>
			  	</el-row>
        	</el-col>
        </el-row>
        <el-row class="mg-t-20" type="flex" justify="center">
                <el-button type="primary" @click="saveChoose">确定</el-button><el-button type="default" @click="isShowGroupGoodsPicker=false" class="mg-l-100">取消</el-button>
        </el-row>
    </el-dialog>
</div>
</template>
<script type="text/javascript">
  export default {
  name: 'groupGoodsPicker',
  props:{
    'groupGoodsDatas':{type:Array,default:[]},
    'groupGoodsData':{type:Array,default:[]},
	'dataAttrs':{type:Array,default:[]},
	'canChooseAttr':{type:Number,default:0},
    'type':{type:String,default:'multi'},
	'siteid':{type:String,default:''}
  },
  data(){
    return {
    	isShowGroupGoodsPicker:false,
    	groupGoodss:[],
    	keyword:'',
    	search:{keyword:''},
      total:0,
      currentPage:1,
      groupGoodsDatas_:[],
      groupGoodsData_:{},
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
      vm.groupGoodss.forEach(item=>{
         if (vm.groupGoodsDatas_.length>0&&vm.groupGoodsDatas_.findIndex(itema=>{ return item.id==itema.id})!==-1){
            vm.$set(arr,item.id,true);
         }
      })
      return arr; 
    }
  },
  watch:{
  	isShowGroupGoodsPicker:{
  		handler:function(newVal,oldVal){
  			if (newVal===true){
          if (this.groupGoodsDatas){
            this.groupGoodsDatas_=JSON.parse(JSON.stringify(this.groupGoodsDatas));
          }
          if (this.groupGoodsData){
            this.groupGoodsData_=JSON.parse(JSON.stringify(this.groupGoodsData));
          }
          this.search.dataAttrs=JSON.parse(JSON.stringify(this.dataAttrs));
  				 this.onSearch();
  			}
  		},
  		immediate:true
  	}
  },
  methods:{
    showGroupGoodsPicker:function(type){
      this.type_=type
      this.isShowGroupGoodsPicker=true
      this.currentPage=1;
    },
  	choose:function(goods){
  		var vm=this,index;
      if (vm.type_=='single'){
        if (vm.groupGoodsData_&&vm.groupGoodsData_.id==goods.id){
          vm.groupGoodsData_=null
        }else{
          vm.groupGoodsData_=Object.assign({},vm.groupGoodsData_,goods);
        }
      }else{
        index=vm.groupGoodsDatas_.findIndex(item=>{return item.id==goods.id})
        if (index==-1){
          vm.$set(vm.groupGoodsDatas_,vm.groupGoodsDatas_.length,goods)
        }else{
          vm.groupGoodsDatas_.splice(index,1)
        }
      }
      //console.log(vm.goodsDatas)
  	},
    saveChoose:function(){
      var vm=this;
      //console.log(vm.type_,vm.groupGoodsDatas_)
      if (vm.type_=='multi'){
        vm.$emit('groupGoodsPickerChange',vm.type_,vm.groupGoodsDatas_);
      }else{
        vm.$emit('groupGoodsPickerChange',vm.type_,vm.groupGoodsData_);
      }
    },
    cancelChoose:function(){
      var vm=this;
      vm.isShowGroupGoodsPicker=false,vm.type_='',vm.groupGoodsDatas_=[],vm.groupGoodsData_={};
    },
  	getGroupGoods:function(id){
  		var vm=this,e=event||window.event,params={}
	  if (vm.siteid){
		 params.siteid=vm.siteid;
	  }
      params=Object.assign({},params,{page:id,cateid:vm.currCateId});
  		vm.http('post','page.page.getgroupgoodspickerdata',params).then(res=>{
  			if (res.groupgoodss){
  				vm.groupGoodss=res.groupgoodss
  			}
        vm.total=parseInt(res.groupgoodstotal)
        vm.currentPage=params.page
  		})
  	},
  	onSearch:function(){
  		var vm=this,params={}
      if (typeof type=='string'){
           let attrIndex=vm.search.dataAttrs.findIndex(item=>item==e.currentTarget.dataset.attr)
           if (attrIndex!=-1){
              vm.search.attrs.splice(attrIndex,1);
           }else{
              vm.search.attrs.push(e.currentTarget.dataset.attr)
           }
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
  		vm.http('post','page.page.getgroupgoodspickerdata',params).then(res=>{
  			if (res.groupgoodss){
  				vm.groupGoodss=res.groupgoodss
  			}
			vm.total=parseInt(res.groupgoodstotal)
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
</style>