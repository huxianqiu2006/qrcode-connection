import Vue from 'vue'
import Vuex from 'vuex'
import cons from '../constants'
Vue.use(Vuex)
export default new Vuex.Store({
	state:{
		config:null,
		siteInfo:null,
		setting:null,
		user:null,
		token:null,
		popState:false,
		historyLength:0,
		account:null,
		modulesConfig:{}
	},
	mutations:{
		saveModulesConfig(state,data){
			for(var k in data){
				Vue.set(state.modulesConfig,k,data[k])
			}
		},
		saveConfig(state,config){
			state.config=config
		},
		saveSiteInfo(state,siteInfo){
			state.siteInfo=siteInfo
		},
		saveAccount(state,account){
			state.account=account
		},
		saveSetting(state,setting){
			state.setting=setting
		},
		saveUser(state,user){
			state.user=user
		},
		saveToken(state,token){
			state.token=token
		},
		saveHistoryLength(state,historyLength){
			state.historyLength=historyLength
		},
		savePopState(state,popState){
			state.popState=popState
		},
	}
})