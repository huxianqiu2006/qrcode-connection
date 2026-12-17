<template>
<div class="">
    <el-dialog title="红包选择器" :visible.sync="isShowRedpackPicker" width="800px" @close="cancelChoose" :close-on-click-modal="false">
        <el-row :gutter="10">
        	<el-col :span="24">
        		<el-row>
        			<el-form :inline="true" :model="search" class="demo-form-inline">
              		  <el-form-item class="search-keyword">
              		    <el-input v-model="search.keyword" class="block" size="small" placeholder="红包名称"></el-input>
              		  </el-form-item>
              		  <el-form-item>
              		    <el-button type="primary" size="small" @click="onSearch">搜索</el-button>
              		  </el-form-item>
              </el-form>
        		</el-row>
        		<el-row>
	    		<el-table :data="redpacks" style="width: 100%;">
			      <el-table-column prop="name" label="名称"	width="180">
              <template slot-scope=scope>
				  <template v-if="settings.base.base.ismultisite">
					  <template v-if="scope.row.siteid">[全站通用]</template>
					  <template v-else>[{{siteInfo.sites[siteInfo.sites.findIndex(item=>item.id==scope.row.siteid)]&&siteInfo.sites[siteInfo.sites.findIndex(item=>item.id==scope.row.siteid)].name}}]</template>
				  </template>
                 {{scope.row.name | cutStr(12)}}
              </template>   
            </el-table-column>
			      <el-table-column label="金额" prop="price" width="80">
              <template slot-scope=scope>
                 ￥{{scope.row.price}}
              </template>   
            </el-table-column>
            <el-table-column label="使用条件" width="100">
              <template slot-scope="scope">
                <template v-if="scope.row.leastprice>0">消费满{{scope.row.leastprice}}元</template>
                <template v-else>无门槛</template>
              </template>   
            </el-table-column>
            <el-table-column label="使用范围" width="100">
              <template slot-scope="scope">
                <template v-if="scope.row.rangetype==1">全场通用</template>
                <template v-else>指定商品</template>
              </template>   
            </el-table-column>
            <el-table-column label="有效期" prop="price" width="">
              <template slot-scope="scope">
                <template v-if="scope.row.validitytype==1">{{scope.row.endtime | fmtTime('yyyy-MM-dd hh:mm')}}</template>
                <template v-else>领取后{{scope.row.validityterm}}天</template>
              </template>   
            </el-table-column>
			      <el-table-column label="操作"	width="80">
			      	  <template slot-scope="scope">
                <template v-if="type_=='multi'">
			      	 	<el-button type="primary" size="small" @click="choose(scope.row)" v-if="in2DimensionArray(redpackDatas_,scope.row.id,'id')">选中</el-button>
			      	 	<el-button type="default" size="small" @click="choose(scope.row)" v-else>选中</el-button>
               </template>
                  <template v-else>
                  <el-button type="primary" size="small" @click="choose(scope.row)" v-if="redpackData_&&scope.row.id==redpackData_.id">选中</el-button>
                  <el-button type="default" size="small" @click="choose(scope.row)" v-else>选中</el-button>
                </template>
			      	  </template>
			      </el-table-column>
			  	</el-table>
          <el-row>
              <el-pagination @current-change="getRedpacks" :current-page="currentPage" :page-size="5" background layout="prev,pager,next" :total="total" class="mg-t-20" ></el-pagination>
          </el-row>
			  	</el-row>
        	</el-col>
        </el-row>
        <el-row class="mg-t-20" type="flex" justify="center">
                <el-button type="primary" @click="saveChoose">确定</el-button><el-button type="default" @click="isShowRedpackPicker=false" class="mg-l-100">取消</el-button>
        </el-row>
    </el-dialog>
</div>
</template>
<script type="text/javascript">
  export default {
  name: 'redpackPicker',
  props:[
    'redpackDatas',
    'redpackData',
    'type',
    'comkey',
	'siteid'
  ],
  data(){
    return {
    	isShowRedpackPicker:false,
    	redpacks:[],
    	keyword:'',
    	search:{keyword:''},
      total:0,
      currentPage:1,
      redpackDatas_:[],
      redpackData_:{},
      type_:this.type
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
  	isShowRedpackPicker:{
  		handler:function(newVal,oldVal){
  			if (newVal===true){
  				this.getRedpacks();
          if (this.redpackDatas){
            this.redpackDatas_=JSON.parse(JSON.stringify(this.redpackDatas));
          }
          if (this.redpackData){
            this.redpackData_=JSON.parse(JSON.stringify(this.redpackData));
          }
          console.log(this.redpackDatas_)
  			}
  		},
  		immediate:true
  	}
  },
  methods:{
    showRedpackPicker:function(type){
      this.type_=type
      this.isShowRedpackPicker=true
      this.currentPage=1;
    },
  	choose:function(goods){
  		var vm=this,index;
      if (vm.type_=='single'){
        if (vm.redpackData_&&vm.redpackData_.id==goods.id){
          vm.redpackData_=null
        }else{
          vm.redpackData_=Object.assign({},vm.redpackData_,goods);
        }
      }else{
        index=vm.redpackDatas_.findIndex(item=>{return item.id==goods.id})
        if (index==-1){
          vm.$set(vm.redpackDatas_,vm.redpackDatas_.length,goods)
        }else{
          vm.redpackDatas_.splice(index,1)
        }
      }
      //console.log(vm.goodsDatas)
  	},
    saveChoose:function(){
      var vm=this;
      if (vm.type_=='multi'){
        vm.$emit('redpackPickerChange',vm.type_,vm.redpackDatas_);
      }else{
        vm.$emit('redpackPickerChange',vm.type_,vm.redpackData_);
      }
    },
    cancelChoose:function(){
      var vm=this;
      vm.isShowRedpackPicker=false,vm.type_='',vm.redpackDatas_=[],vm.redpackData_={};
    },
  	getRedpacks:function(id){
  		var vm=this,e=event||window.event,params={}
      params={page:id}
	  if (vm.settings.base.base.ismultisite){
		  params.siteid=vm.siteid
	  }
  		vm.http('post','page.page.getredpackpickerdata',params).then(res=>{
  			if (res.redpacks){
  				vm.redpacks=res.redpacks
  			}
        vm.total=parseInt(res.redpackstotal)
        vm.currentPage=params.page
  		})
  	},
  	onSearch:function(){
  		var vm=this
		if (vm.settings.base.base.ismultisite){
			params.siteid=vm.siteid
		}
  		vm.http('post','page.page.getredpackpickerdata',{title:vm.search.keyword}).then(res=>{
  			if (res.redpacks){
  				vm.redpacks=res.redpacks
  			}
        vm.total=parseInt(res.redpackstotal)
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