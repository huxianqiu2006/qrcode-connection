<template>
<div class="error" v-if="isShow">
{{errMsg}}
</div>
</template>
<script type="text/javascript">
export default {
  name: 'PageInitError',
  props:['errMsg','isShow'],
  data(){
    return {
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
  },
  methods:{

  },
  components:{}
}
</script>
<style scoped>
.error{position: absolute;left:0;top: 0;;width:100%;padding:10px 20px;text-align: center;background:#f00;color: #fff;z-index: 1;}
</style>