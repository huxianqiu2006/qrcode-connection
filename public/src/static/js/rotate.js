import jQuery from 'jquery';
(function ($) {
  $.fn.extend({rotate1:function(){
			let this_=this;
			var ctx = new (window.AudioContext || window.webkitAudioContext)();
			var buffer;
			var sourceNode;
			var startedAt;
			var pausedAt;
			var paused;
			var dontPlay;
			this.load=function(url) {
			    var request = new XMLHttpRequest();
			    request.open('GET', url, true);
			    request.responseType = 'arraybuffer';
			    request.onload = function() {
			        ctx.decodeAudioData(request.response, onBufferLoad, onBufferError);
			    };
			    request.send();
			};
			this.play=function() {
				if (!dontPlay){
			    sourceNode = ctx.createBufferSource();
			    sourceNode.connect(ctx.destination);
			    sourceNode.buffer = buffer;
			  	if(!sourceNode.loop){
			    	sourceNode.loop = true;
			    }
			    paused = false;

			    if (pausedAt) {
			        startedAt = Date.now() - pausedAt;
			        sourceNode.start(0, pausedAt / 1000);
			    }
			    else {
			        startedAt = Date.now();
			        sourceNode.start(0);
			    }
				}else{
					dontPlay=false;
				}
			};
			this.stop=function() {
				if(/iphone|ipod|ipad/i.test(navigator.appVersion)){
					let audio=$(this_).find('#audio_')[0]
					if (!audio.paused){
						audio.pause()
					}
				}else{
					if (sourceNode){
					    sourceNode.stop(0);
					    pausedAt = Date.now() - startedAt;
					    paused = true;
					}else{
						dontPlay=true
					}
				}
			};

			let onBufferLoad=function(b) {
				    buffer = b;
				    this_.play();
			};

			let onBufferError=function(e) {
			    console.log('onBufferError', e);
			};
           if(/iphone|ipod|ipad/i.test(navigator.appVersion)){
              let handler=function(){
                      let audio=$(this_).find('#audio_')[0]
                      if (audio.paused){
		                  $(this_).removeClass('audiopaused').addClass('audioanimation')
		                  audio.play();
		              }else{
		                  $(this_).addClass('audiopaused').removeClass('audioanimation')
				          audio.pause();
		              }
                      document.body.removeEventListener('touchstart',handler,false)
              }
              document.body.addEventListener('touchstart',handler,false)
              $(this).on('touchstart',function(){
  		        	let audio=$(this).find('#audio_')[0]
	                if (audio.paused){
	                  $(this).removeClass('audiopaused').addClass('audioanimation')
	                  audio.play();
	                }else{
	                  $(this).addClass('audiopaused').removeClass('audioanimation')
			          audio.pause();
	                }
	                document.body.removeEventListener('touchstart',handler,false)
  		      })
           }else{
           	  this.load($(this).find('#audio_').attr("src"));
           	  console.log($(this).find('#audio_').attr("src"))
			  $(this).on('touchstart',function(){
	                if ($(this).hasClass('audioanimation')){
	                  $(this).removeClass('audioanimation').addClass('audiopaused')
	                  this_.stop();
	                }else{
	                  $(this).addClass('audioanimation').removeClass('audiopaused')
			          this_.play();
	                }
  		      })
  		      $(this).addClass('audioanimation')
           }
           return this;
                //alert(audio.paused)
  }})
})(jQuery);
export default jQuery