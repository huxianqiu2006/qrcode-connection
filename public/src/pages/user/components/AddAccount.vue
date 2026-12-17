<template>
    <el-dialog :close-on-click-modal="false" width="30%" title="添加公众号" :visible.sync="addAccountPreviewVisible" append-to-body>
      <el-form ref="searchUserChooseAccountForm" :inline="true" label-width="220px" :model="searchUserChooseAccountForm" >
        <el-row type="flex"  align="middle">
            <el-form-item prop="keyword" >
              <el-input size="small" v-model="searchUserChooseAccountForm.keyword"></el-input>
            </el-form-item>
            <el-form-item>
              <el-button size="small" type="primary" @click="searchUserChooseAccount('searchUserChooseAccountForm')">搜索</el-button>
              <el-button size="small"  @click="searchUserChooseAccountForm.keyword='';searchUserChooseAccount('searchUserChooseAccountForm')">所有</el-button>
            </el-form-item>
        </el-row>
      </el-form> 
      <div class="el-table el-table--fit el-table--enable-row-hover el-table--enable-row-transition mg-t-20">
        <div class="el-table__header-wrapper">
        <table cellspacing="0" cellpadding="0" border="0" class="el-table__header" style="width: 100%;">
            <thead class="has-gutter"><tr class="">
            <th colspan="1" rowspan="1" class="el-table_1_column_2 is-leaf" width="80"><div class="cell">id</div></th>
            <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width=""><div class="cell">名称</div></th>
            <th colspan="1" rowspan="1" class="el-table_1_column_4 is-leaf" width="100"><div class="cell">操作</div></th>
            </tr>
          </thead>
        </table>
          </div>
          <div class="el-table__body-wrapper is-scrolling-none"><table v-for="(item,index) in chooseAccounts" cellspacing="0" cellpadding="0" border="0" class="el-table__body el-table__body___expand" style="width:100%;">
            <tbody>
              <tr class="el-table__row el-table__row___expand">
                <td rowspan="1" colspan="1" class="el-table_1_column_2" width="80"><div class="cell">{{item.id}}</div></td>
                <td rowspan="1" colspan="1" class="el-table_1_column_2" width=""><div class="cell">{{item.name}}</div></td>
                <td rowspan="1" colspan="1" class="el-table_1_column_2" width="100"><div class="cell">
                  <div>
                        <el-popover class="link-wrapper" placement="left-start" width="160" v-model="popovers['addUserAccount'][item.id]">
                           <p>确定添加？</p>
                           <div style="text-align: center; margin: 0">
                             <el-button size="mini" type="primary" name="delete" :id="item.id"  @click="saveUserAccount(item.id)" >确定</el-button>
                             <el-button size="mini" :id="item.id"  @click="closePopover('addUserAccount',item.id)">取消</el-button>
                           </div>
                           <el-link  slot="reference" type="primary" :underline="false">添加</el-link>
                        </el-popover>
                  </div>
              </div>
            </td>
          </tr>
          </tbody>
          </table>
        </div>     
        <el-row type="flex"  align="middle">
          <el-col :span="2">
            <el-pagination @current-change="searchUserChooseAccount()" :page-size="pageSize" :current-page.sync="currentPage" background layout="prev,pager,next" :total="total" class="mg-t-20"></el-pagination>
          </el-col>
        </el-row> 
        </div>
    </el-dialog>
</template>
<style scoped="">
</style>
<script type="text/javascript">
  export default {
  name: 'videoUnavailable',
  props:{
    goods:{
      type: null,
      default:function(){return null}
    },
    com:{
      type: Object,
      default:function(){return {}}
    },
    currentUserId:0,
    currentUser:{}
  },
  data(){
    return {
        currTimeStamp:parseInt(new Date().getTime().toString().substr(0,10)),
        title:'',
        addAccountPreviewVisible:false,
        pageSize:10||vm.$store.state.config.params.pageSize,
        currentPage:1,
        chooseAccounts:[],
        searchUserChooseAccountForm:{keyword:''},
        total:0
    }
  },
  computed:{
    config:function(){return this.$store.state.config},
    setting:function(){return this.$store.state.setting},
    user:function(){return this.$store.state.user},
  },
  watch:{
    'addAccountPreviewVisible':{
          handler(newVal,oldVal){
           let vm=this
           if (!newVal){
              vm.chooseAccounts=[];
           }
          },
          immediate:true
    }
  },
  mounted:function(){
  },
  methods:{
        show:function(){
           let vm=this;
           vm.addAccountPreviewVisible=true
           vm.$nextTick(function(){
              vm.http.get('user/list-not-belong-account',{userId:vm.currentUserId,pageSize:vm.pageSize}).then(res=>{
                vm.chooseAccounts=res.data.accounts
                vm.total=res.data.total
                vm.currentPage=1;
              })
           })
        },
        saveUserAccount:function(accountId){
           let vm=this,params={};
           vm.closePopover('addUserAccount',accountId);
           vm.http.post('user/add-account',{userId:vm.currentUserId,accountId}).then(res=>{
              if (res.errorNo==0){
                 params.pageSize=this.pageSize
                 params.userId=this.currentUserId
                 params.page=vm.currentPage
                 if (vm.searchUserChooseAccountForm.keyword){
                    params.keyword=vm.searchUserChooseAccountForm.keyword
                 }
                 vm.http.get('user/list-not-belong-account',params).then(res=>{
                    if (res.data.accounts.length==0){
                        if (vm.currentPage>1){
                            vm.currentPage--;
                            params.page=vm.currentPage;
                        }
                        vm.http.get('user/list-not-belong-account',params).then(res=>{
                           vm.chooseAccounts=res.data.accounts
                           vm.total=res.data.total
                           vm.$emit('updateUserAccounts',{userId:vm.currentUserId});
                        })
                    }else{
                        vm.chooseAccounts=res.data.accounts
                        vm.total=res.data.total
                        vm.$emit('updateUserAccounts',{userId:vm.currentUserId});
                    }
                 })
              }
           })
        },
        searchUserChooseAccount:function(formName){
          let params={},vm=this;
          params.pageSize=this.pageSize
          params.userId=this.currentUserId
          if (vm.searchUserChooseAccountForm.keyword){
             params.keyword=vm.searchUserChooseAccountForm.keyword
             vm.currentPage=1
             params.page=vm.currentPage
          }else{
             params.page=vm.currentPage
          }
          vm.http.get('user/list-not-belong-account',params).then(res=>{
            vm.chooseAccounts=res.data.accounts
            vm.total=res.data.total
          })
        },
  },
  components:{}
}
</script>