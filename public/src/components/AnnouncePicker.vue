<template>
    <el-dialog title="公告选择器" :visible.sync="isShowAnnouncePicker" width="800px" @close="cancelChoose" :close-on-click-modal="false">
        <el-row :gutter="10">
        	<el-col :span="24">
	    		<el-table :data="announces" style="width:100%;">
			      <el-table-column prop="id" label="id"	width="60"></el-table-column>
			      <el-table-column prop="title" label="标题"	width="">
              <template slot-scope=scope>{{scope.row.title | cutStr(36,true)}}</template>   
            </el-table-column>
			      <el-table-column label="操作"	width="80">
			      	  <template slot-scope="scope">
                <template v-if="type_=='multi'">
			      	 	<el-button type="primary" size="small" @click="choose(scope.row)" v-if="in2DimensionArray[scope.row.id]">选中</el-button>
			      	 	<el-button type="default" size="small" @click="choose(scope.row)" v-else>选中</el-button>
               </template>
                  <template v-else>
                  <el-button type="primary" size="small" @click="choose(scope.row)" v-if="announceData_&&scope.row.id==announceData_.id">选中</el-button>
                  <el-button type="default" size="small" @click="choose(scope.row)" v-else>选中</el-button>
                </template>
			      	  </template>
			      </el-table-column>
			  	</el-table>
          <el-row class="text-right">
              <el-pagination @current-change="getAnnounce" :current-page="currentPage" background layout="prev,pager,next" :total="total" class="mg-t-20" ></el-pagination>
          </el-row>
        	</el-col>
        </el-row>
        <el-row class="mg-t-20" type="flex" justify="center">
                <el-button type="primary" @click="saveChoose">确定</el-button><el-button type="default" @click="isShowAnnouncePicker=false" class="mg-l-100">取消</el-button>
        </el-row>
    </el-dialog>
</template>
<script type="text/javascript">
  export default {
  name: 'announcePicker',
  props:[
    'announceDatas',
    'announceData',
    'type',
    'comkey'
  ],
  data(){
    return {
    	isShowAnnouncePicker:false,
    	announces:[],
    	cates:[],
    	keyword:'',
    	search:{keyword:''},
      currCateId:0,
      total:0,
      currentPage:1,
      announceDatas_:[],
      announceData_:{},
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
      vm.announces.forEach(item=>{
         if (vm.announceDatas_.length>0&&vm.announceDatas_.findIndex(itema=>{ return item.id==itema.id})!==-1){
            vm.$set(arr,item.id,true);
         }
      })
      return arr; 
    }
  },
  watch:{
  	isShowAnnouncePicker:{
  		handler:function(newVal,oldVal){
  			if (newVal===true){
  				this.getAnnounce();
          if (this.announceDatas){
            this.announceDatas_=JSON.parse(JSON.stringify(this.announceDatas));
          }
          if (this.announceData){
            this.announceData_=JSON.parse(JSON.stringify(this.announceData));
          }
  			}
  		},
  		immediate:true
  	}
  },
  methods:{
    showAnnouncePicker:function(type){
      this.type_=type
      this.isShowAnnouncePicker=true
      this.currentPage=1;
    },
  	choose:function(goods){
  		var vm=this,index;
      if (vm.type_=='single'){
        if (vm.announceData_&&vm.announceData_.id==goods.id){
          vm.announceData_=null
        }else{
          vm.announceData_=Object.assign({},vm.announceData_,goods);
        }
      }else{
        index=vm.announceDatas_.findIndex(item=>{return item.id==goods.id})
        if (index==-1){
          vm.$set(vm.announceDatas_,vm.announceDatas_.length,{id:goods.id,title:goods.title,addtime:goods.addtime})
        }else{
          vm.announceDatas_.splice(index,1)
        }
      }
      //console.log(vm.goodsDatas)
  	},
    saveChoose:function(){
      var vm=this;
      if (vm.type_=='multi'){
        vm.$emit('announcePickerChange',vm.type_,vm.announceDatas_);
      }else{
        vm.$emit('announcePickerChange',vm.type_,vm.announceData_);
      }
    },
    cancelChoose:function(){
      var vm=this;
      vm.isShowAnnouncePicker=false,vm.type_='',vm.announceDatas_=[],vm.announceData_={};
    },
  	getAnnounce:function(page){
  		var vm=this,e=event||window.event,params={}
      if (page)
      params={page}
  		vm.http('post','page.page.getannounces',params).then(res=>{
  			if (res.announces){
  				vm.announces=res.announces
  			}
        vm.total=parseInt(res.total)
        vm.currentPage=params.page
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