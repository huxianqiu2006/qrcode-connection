<template>
  <el-dialog :close-on-click-modal="false" title="可管理公众号" :visible.sync="manageAccountPreviewVisible">
    <add-account ref="addAccount" :currentUser="currentUser" :currentUserId="currentUserId" v-on:updateUserAccounts="updateUserAccounts" ></add-account>
  <el-row type="flex"  align="middle">
    <el-col :offset="22" :span="2">
        <el-button size="small" type="primary" @click="showUserChooseAccount()">添加</el-button>
    </el-col>
  </el-row> 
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
    <div class="el-table__body-wrapper is-s``crolling-none"><table v-for="(item,index) in userAccounts" cellspacing="0" cellpadding="0" border="0" class="el-table__body el-table__body___expand" style="width:100%;">
      <tbody>
        <tr class="el-table__row el-table__row___expand">
          <td rowspan="1" colspan="1" class="el-table_1_column_2" width="80"><div class="cell">{{item.id}}</div></td>
          <td rowspan="1" colspan="1" class="el-table_1_column_2" width=""><div class="cell">{{item.name}}</div></td>
          <td rowspan="1" colspan="1" class="el-table_1_column_2" width="100"><div class="cell">
            <div>
              <el-popover v-if="currentUser.role_level>config.userAdminRoleLevel" class="link-wrapper" placement="left-start" width="160" v-model="popovers['deleteUserAccount'][item.id]">
                 <p>确定删除？</p>
                 <div style="text-align: center; margin: 0">
                   <el-button size="mini" type="primary" name="delete" :id="item.id"  @click="deleteUserAccount(item.id)" >确定</el-button>
                   <el-button size="mini"  @click="closePopover('deleteUserAccount',item.id)">取消</el-button>
                 </div>
                 <el-link slot="reference" type="primary" :underline="false">删除</el-link>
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
      <el-pagination @current-change="searchUserAccount" :page-size="pageSize" :current-page.sync="currentPage" background layout="prev,pager,next" :total="total" class="mg-t-20"></el-pagination>
    </el-col>
  </el-row> 
  </div>
  </el-dialog>
</template>
<style scoped="">
</style>
<script type="text/javascript">
  import AddAccount from './AddAccount'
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
        manageAccountPreviewVisible:false,
        addAccountPreviewVisible:false,
        user_accounts:[],
        pageSize:10||vm.$store.state.config.params.pageSize,
        currentPage:1,
        chooseAccounts:[],
        searchAccountUserForm:{keyword:''},
        total:0
    }
  },
  computed:{
    config:function(){return this.$store.state.config},
    setting:function(){return this.$store.state.setting},
    user:function(){return this.$store.state.user},
  },
  watch:{
    'manageAccountPreviewVisible':{
          handler(newVal,oldVal){
             let vm=this
             if (!newVal){
                vm.user_accounts=[]
                vm.$emit('clearCurrentUserId');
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
           vm.manageAccountPreviewVisible=true
           vm.$nextTick(function(){
              vm.http.get('user/list-account',{userId:vm.currentUserId,pageSize:vm.pageSize}).then(res=>{
                vm.userAccounts=res.data.accounts
                vm.total=res.data.total
              })
           })
        },
        deleteUserAccount:function(accountId){
           let vm=this;
           vm.closePopover('deleteUserAccount',accountId);
           vm.http.get('user/delete-account',{userId:vm.currentUserId,accountId,pageSize:vm.pageSize}).then(res=>{
              if (res.errorNo==0){
                vm.http.get('user/list-account',{userId:vm.currentUserId,pageSize:vm.pageSize,page:vm.currentPage}).then(res=>{
                    if (res.data.accounts.length==0){
                       if (vm.currentPage>1){
                           vm.currentPage--;
                       }
                       vm.http.get('user/list-account',{userId:vm.currentUserId,pageSize:vm.pageSize,page:vm.currentPage}).then(res=>{
                          vm.userAccounts=res.data.accounts
                          vm.total=res.data.total
                          vm.$emit('updateUserAccountsCount',{userId:vm.currentUserId});
                       })
                    }else{
                      vm.userAccounts=res.data.accounts
                      vm.total=res.data.total
                      vm.$emit('updateUserAccountsCount',{userId:vm.currentUserId});
                    }
                })
              }
           })
        },
        showUserChooseAccount:function(){
           this.$refs['addAccount'].show();
        },
        updateUserAccounts:function(){
          let vm=this;
          vm.currentPage=1
          vm.http.get('user/list-account',{userId:vm.currentUserId,pageSize:vm.pageSize,page:vm.currentPage}).then(res=>{
              vm.userAccounts=res.data.accounts
              vm.total=res.data.total
              vm.$emit('updateUserAccountsCount',{userId:vm.currentUserId});
          })
        },
        searchUserAccount:function(){
            let vm=this;
            vm.http.get('user/list-account',{userId:vm.currentUserId,pageSize:vm.pageSize,page:vm.currentPage}).then(res=>{
              vm.userAccounts=res.data.accounts
              vm.total=res.data.total
            })
        }
  },
  components:{AddAccount}
}
</script>