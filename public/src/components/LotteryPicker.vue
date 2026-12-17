<template>
<div class="">
    <el-dialog title="抽奖活动选择器" :visible.sync="isShowLotteryPicker" width="800px" @close="cancelChoose" :close-on-click-modal="false">
        <el-row :gutter="10">
        	<el-col :span="24">
        		<el-row>
        			<el-form :inline="true" :model="search" class="demo-form-inline">
              		  <el-form-item class="search-keyword">
              		    <el-input v-model="search.keyword" class="block" size="small" placeholder="商品标题"></el-input>
              		  </el-form-item>
              		  <el-form-item>
              		    <el-button type="primary" size="small" @click="onSearch">搜索</el-button>
              		  </el-form-item>
              </el-form>
        		</el-row>
        		<el-row>
	    		<el-table :data="lotterys" style="width: 100%;">
			      <el-table-column prop="id" label="id"	width="60"></el-table-column>
			      <el-table-column label="缩略图" width="80">
			      	<template slot-scope="scope">
			      	 <el-image :src="siteInfo.attachurl+scope.row.thumb" class="goods-thumb"></el-image>
			      	</template>
			      </el-table-column>
			      <el-table-column prop="title" label="标题"	width="300">
              <template slot-scope=scope>
                 {{scope.row.title | cutStr(36,true)}}
              </template>   
            </el-table-column>
			      <el-table-column label="奖品价值" prop="awardprice" width="">
					  <template slot-scope="scope">￥{{scope.row.awardprice}}</template>
				  </el-table-column>
			      <el-table-column label="操作"	width="80">
			      	  <template slot-scope="scope">
				  <template v-if="type_=='multi'">
						<el-button type="primary" size="small" @click="choose(scope.row)" v-if="in2DimensionArray[scope.row.id]">选中</el-button>
						<el-button type="default" size="small" @click="choose(scope.row)" v-else>选中</el-button>
				  </template>
                  <template v-else>
					  <el-button type="primary" size="small" @click="choose(scope.row)" v-if="lotteryData_&&scope.row.id==lotteryData_.id">选中</el-button>
					  <el-button type="default" size="small" @click="choose(scope.row)" v-else>选中</el-button>
                  </template>
			      	  </template>
			      </el-table-column>
			  	</el-table>
          <el-row>
              <el-pagination @current-change="getLotterys" :current-page="currentPage" background layout="prev,pager,next" :total="total" class="mg-t-20" ></el-pagination>
          </el-row>
			  	</el-row>
        	</el-col>
        </el-row>
        <el-row class="mg-t-20" type="flex" justify="center">
                <el-button type="primary" @click="saveChoose">确定</el-button><el-button type="default" @click="isShowLotteryPicker=false" class="mg-l-100">取消</el-button>
        </el-row>
    </el-dialog>
</div>
</template>
<script type="text/javascript">
  export default {
  name: 'lotteryPicker',
  props:[
    'lotteryDatas',
    'lotteryData',
    'type',
    'comkey',
	'siteid'
  ],
  data(){
    return {
    	isShowLotteryPicker:false,
    	lotterys:[],
    	keyword:'',
    	search:{keyword:''},
      total:0,
      currentPage:1,
      lotteryDatas_:[],
      lotteryData_:{},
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
      vm.lotterys.forEach(item=>{
         if (vm.lotteryDatas_.length>0&&vm.lotteryDatas_.findIndex(itema=>{ return item.id==itema.id})!==-1){
            vm.$set(arr,item.id,true);
         }
      })
      console.log(vm.lotteryDatas_,arr)
      return arr; 
    }
  },
  watch:{
  	isShowLotteryPicker:{
  		handler:function(newVal,oldVal){
  			if (newVal===true){
  				this.getLotterys();
          if (this.lotteryDatas){
            this.lotteryDatas_=JSON.parse(JSON.stringify(this.lotteryDatas));
          }
          if (this.lotteryData){
            this.lotteryData_=JSON.parse(JSON.stringify(this.lotteryData));
          }
  			}
  		},
  		immediate:true
  	}
  },
  methods:{
    showLotteryPicker:function(type){
      this.type_=type
      this.isShowLotteryPicker=true
      this.currentPage=1;
    },
  	choose:function(lottery){
  	  var vm=this,index;
      if (vm.type_=='single'){
        if (vm.lotteryData_&&vm.lotteryData_.id==lottery.id){
          vm.lotteryData_=null
        }else{
          vm.lotteryData_=Object.assign({},vm.lotteryData_,lottery);
        }
      }else{
        index=vm.lotteryDatas_.findIndex(item=>{return item.id==lottery.id})
        if (index==-1){
          let {click,virtualclick}=lottery
          vm.$set(vm.lotteryDatas_,vm.lotteryDatas_.length,lottery)
        }else{
          vm.lotteryDatas_.splice(index,1)
        }
      }
      //console.log(vm.goodsDatas)
  	},
    saveChoose:function(){
      var vm=this;
      //console.log(vm.type_,vm.groupGoodsDatas_)
      if (vm.type_=='multi'){
        vm.$emit('lotteryPickerChange',vm.type_,vm.lotteryDatas_);
      }else{
        vm.$emit('lotteryPickerChange',vm.type_,vm.lotteryData_);
      }
    },
    cancelChoose:function(){
      var vm=this;
      vm.isShowLotteryPicker=false,vm.type_='',vm.lotteryDatas_=[],vm.lotteryData_={};
    },
  	getLotterys:function(id){
  	  var vm=this,e=event||window.event,params={}
	  if (vm.siteid){
		 params.siteid=vm.siteid;
	  }
      if (e.currentTarget.dataset.name=='cateid'){
           params=Object.assign({},params,{cateid:id,page:1})
           vm.currCateId=id
      }else{
		  params=Object.assign({},params,{page:id,cateid:vm.currCateId})
      }
  	  vm.http('post','page.page.getlotterypickerdata',params).then(res=>{
  			if (res.lotterys){
  				vm.lotterys=res.lotterys
  			}
        vm.total=parseInt(res.lotterytotal)
        vm.currentPage=params.page
  		})
  	},
  	onSearch:function(){
  		var vm=this
		if (vm.siteid){
		   params.siteid=vm.siteid;
		}
  		vm.http('post','page.page.getlotterypickerdata',{title:vm.search.keyword}).then(res=>{
  			if (res.lotterys){
  				vm.lotterys=res.lotterys
  			}
        vm.total=parseInt(res.lotterytotal)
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