<template>
<div class="upload-box">
	<template v-if="type=='image'">
		<template v-if="multi">
			  <div class="source" v-bind:class="{'source__mini':size=='mini','source__micro':size=='micro','source__thumb':size=='thumb'}">
			      <vuedraggable v-model="thumb" style="display: inline-block;" handle=".mover" @end="dragEnd">
			        <ul class="el-upload-list el-upload-list--picture-card mover" :key="index" v-for="(item,index) in thumb">
			    				<div class="el-upload-list--picture-card-delete"  @click.stop="deleteThumb(index)">
			    				  <img :src="g.images_url+'close.png'">
			    				</div>
			    				<li tabindex="0" class="is-success" v-bind:class="{'el-upload-list__item__mini':size=='mini','el-upload-list__item__micro':size=='micro','el-upload-list__item':size=='normal','el-upload-list__item__thumb':size=='thumb'}"><img :src="config.attachments+item" alt="" class="el-upload-list__item-thumbnail"></li>
			        </ul>
			        <div tabindex="0" class="el-upload el-upload--picture-card" v-bind:class="{'el-upload--picture-card__mini':size=='mini','el-upload-list__item__micro':size=='micro','el-upload--picture-card':size=='normal','el-upload--picture-card__thumb':size=='thumb'}" data-type='thumb' @click="uploadThumb($event)" ><i class="el-icon-plus"></i></div>
			      </vuedraggable>
			  </div>
		</template>
		<template v-else>
				<ul class="el-upload-list el-upload-list--picture-card"  @click="uploadThumb($event)" v-if="thumb">
				  <div class="el-upload-list--picture-card-delete" @click.stop="deleteThumb">
				      <img :src="config.imagesUrl+'close.png'">
				  </div>
				  <li tabindex="0" class="is-success" v-bind:class="{'el-upload-list__item__mini':size=='mini','el-upload-list__item__micro':size=='micro','el-upload-list__item':size=='normal','el-upload-list__item__thumb':size=='thumb'}"><img :src="config.attachments+thumb" alt="" class="el-upload-list__item-thumbnail"/></li>
				</ul>
				<template v-else>
					<div tabindex="0" class="el-upload" v-bind:class="{'el-upload--picture-card__mini':size=='mini','el-upload-list__item__micro':size=='micro','el-upload--picture-card':size=='normal','el-upload--picture-card__thumb':size=='thumb'}" data-type="poststyle2" @click="uploadThumb($event)"><i class="el-icon-plus"></i></div>
				</template>
		</template>
	</template>
	<template v-if="type=='voice'">
		<ul class="el-upload-list el-upload-list--picture-card" >
			<div class="el-upload-list--picture-card-delete" v-if="thumb" @click.stop="deleteThumb">
				<img :src="siteInfo.image+'close.png'">
			</div>
			<div tabindex="0" class="el-upload" v-bind:class="{'el-upload--picture-card__mini':size=='mini','el-upload-list__item__micro':size=='micro','el-upload--picture-card':size=='normal','el-upload--picture-card__thumb':size=='thumb'}" @click="!thumb?uploadThumb($event):audioPlay()">
				<i class="el-icon-plus" v-if="!thumb"></i>
				<template v-else>
					<i v-bind:class="{'el-icon-video-pause':playing,'el-icon-video-play':!playing}"></i>
				</template>
			</div>
			<audio id="audio" controls v-if="thumb" style="display: none;">
			  <source :src="siteInfo.storageUrl+thumb" type="audio/mpeg">
			</audio>
		</ul>
	</template>
	<template v-if="type=='video'">
		<ul class="el-upload-list el-upload-list--picture-card" >
			<div class="el-upload-list--picture-card-delete" v-if="thumb" @click.stop="deleteThumb">
				<img :src="siteInfo.image+'close.png'">
			</div>
			<div tabindex="0" class="el-upload" v-bind:class="{'el-upload--picture-card__mini':size=='mini','el-upload-list__item__micro':size=='micro','el-upload--picture-card':size=='normal','el-upload--picture-card__thumb':size=='thumb'}"  @click="!thumb?uploadThumb($event):videoPlay()">
				<i class="el-icon-plus" v-if="!thumb"></i>
				<template v-else>
					<img :src="siteInfo.image+'video-play.png'" style="width:28px;height:28px;position:absolute;left:0px;top:0px;right:0;bottom:0;margin: auto;z-index: 1;" v-if="!playing">
					<video id="video1" width="146" height="146" style="border-radius: 0.8em;display: block;position: absolute;left: 0;top: 0;">
					   <source :src="siteInfo.storageUrl+thumb" type="video/mp4">
					</video>
				</template>
			</div>
		</ul>
	</template>
	<template v-if="type=='other'">
		<template v-if="multi">
			
		</template>
		<template v-else>
			
		</template>
	</template>
</div>
</template>
<script type="text/javascript">
  import vuedraggable from 'vuedraggable';
  export default {
  name: 'UploadThumb',
  props:{
	playing:false,
    thumb:[String, Array],
    multi:{
      type:Boolean,
      default:false
    },
    size:{type:String,default:'normal'},
    type:{type:String,default:'image'},
    formName:{default:''},
    index:{default:''},
	attribute:{type:String,default:''}
  },
  data(){
    return {
      currThumbIndex:-1,
      isPreviewMultiImage:false,
      isPreviewImage:false
    }
  },
  computed:{
    config:function(){return this.$store.state.config},
    user:function(){return this.$store.state.user},
    g:function(){return this.$store.state.g},
	fileType:function(){return this.$store.state.config.fileType},
  },
  watch:{

  },
  created:function(to,from,next){

  },
  methods:{
	  audioPlay:function(){
		  var vm=this;
		  if (vm.playing){
			  document.getElementById('audio').pause(),vm.playing=false;
		  }else{
			  document.getElementById('audio').play(),vm.playing=true;
		  }
		  
	  },
	  videoPlay:function(){
	  		  var vm=this;
	  		  if (vm.playing){
	  			  document.getElementById('video1').pause(),vm.playing=false;
	  		  }else{
	  			  document.getElementById('video1').play(),vm.playing=true;
	  		  }
	  		  
	  },
      hasHttp:function(val){
        return /^http.+$/.test(val)
      },
      uploadThumb:function(e) {
          var vm=this
				  if (vm.type=='image'){
					  util.image("", function(url){
						  if (vm.multi){
							  url=url.map(function(url){
							      return url.attachment
							  })
							  vm.thumb=vm.thumb.concat(url)
							  vm.$emit('updateThumb',vm.thumb)
						  }else{
							  vm.thumb=url.attachment
							  vm.$emit('updateThumb',vm.thumb,vm.formName,vm.index,vm.attribute)
						  }
					  }, {"multiple":vm.multi,"direct":false,"fileSizeLimit":5120000});
				  }
				  if (vm.type=='voice'){
					  util.audio("", function(url){
									vm.thumb=url.attachment
									vm.$emit('updateThumb',vm.thumb,vm.index,vm.key)
					  }, {"multiple":false,"direct":false,"fileSizeLimit":5120000});
				  }
				  if (vm.type=='video'){
					  util.audio("", function(url){
									vm.thumb=url.attachment
									vm.$emit('updateThumb',vm.thumb,vm.index,vm.key)
									document.getElementById('video').addEventListener('play',function(){vm.playing=true})
									document.getElementById('video').addEventListener('pause',function(){vm.playing=false})
					 },{"multiple":false,"direct":false,"type":"video","fileSizeLimit":5120000}); 
				  }
				  if (vm.type=='other'){
					  
				  }
      },
      deleteThumb:function(index){
          var vm=this;
		  if (vm.type=='image'){
			  if (vm.multi){
				  vm.thumb.splice(index,1);
				  vm.$emit('updateThumb',vm.thumb)
			  }else{
				  vm.thumb=''
				  vm.$emit('updateThumb',vm.thumb,vm.formName,vm.index,vm.attribute)
			  }
		  }
		  if (vm.type=='voice'){
				  vm.thumb=''
				  vm.$emit('updateThumb',vm.thumb,vm.index,vm.attributeChain)
		  }
          if (vm.type=='video'){
          		vm.thumb=''
          		vm.$emit('updateThumb',vm.thumb,vm.index,vm.attributeChain)	  
          }
		  if (vm.type=='other'){
		  			  
		  }
      },
      dragEnd:function(){
        var vm=this
        vm.$emit('updateThumb',vm.thumb)
      },
      previewMultiImage:function(e){
          var vm=this,index=e.currentTarget.dataset.index
          vm.currThumbIndex=index
          vm.isPreviewMultiImage=true;
      },
      deleteImage:function(e){
        let vm=this
        vm.thumb='';
        vm.$emit('updateThumb',vm.thumb,vm.index,vm.type)
      }
  },
  components:{vuedraggable}
}
</script>
<style scoped>
.upload-box:not(:first-child){margin-left: 10px;}
.video-btn{position: absolute;left: 0;top: 0;right: 0;bottom: 0;margin: auto;width: 28px;height: 28px;}
</style>