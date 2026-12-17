<?php
// 安装文件
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING );
require '../app/common.php';
if (file_exists('./installed')){
	header('location:http://192.168.10.8:90/api/#/setting/main');
	exit;
}
$action=$_GET['action']?$_GET['action']:'display';
$username=$_POST['username']?$_POST['username']:'';
$password=$_POST['password']?$_POST['password']:'';
$database=$_POST['database']?$_POST['database']:'';



if ($action=='install'){
	 if (!$username){
			$data=array('errno'=>-1,'errcode'=>'connect error','message'=>'请填写用户名');
			exit(json_encode($data));
	 }
	 if (!$password){
			$data=array('errno'=>-1,'errcode'=>'connect error','message'=>'请填写密码');
			exit(json_encode($data));
	 }
	 if (!$database){
			$data=array('errno'=>-1,'errcode'=>'connect error','message'=>'请填写数据库');
			exit(json_encode($data));
	 }
	  $link=new mysqli('localhost',$username,$password,'jywst_product');

	 if ($link->connect_errno){
		  $data=array('errno'=>-1,'errcode'=>'connect error','message'=>'链接失败'.$link->connect_error);
			exit(json_encode($data));
	 };
	 mysqli_query($link,"create table if not exists jp_category (
			 `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
			 `name` varchar(20)  NOT NULL default '',
			 `parent_id` int(10)  NOT NULL default '0',
			 `parent_path` varchar(20)  NOT NULL default '',
			 `child` int(10)  NOT NULL default '0',
			 `create_time` int(10) unsigned NOT NULL default '0',
			 `update_time` int(10) unsigned NOT NULL default '0',
			 PRIMARY KEY (`id`)
		) ENGINE=MyISAM DEFAULT CHARSET=utf8");

	 mysqli_query($link,"create table if not exists jp_rzybg (
			 `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
			 `name` varchar(20)  NOT NULL default '',
			 `thumb` varchar(100)  NOT NULL default '',
			 `create_time` int(10) unsigned NOT NULL default '0',
			 `update_time` int(10) unsigned NOT NULL default '0',
			 PRIMARY KEY (`id`)
		) ENGINE=MyISAM DEFAULT CHARSET=utf8");

	 mysqli_query($link,"create table if not exists jp_attachment (
			 `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
			 `group_id` int(10)  NOT NULL default '0',
			 `filename` varchar(200)  NOT NULL default '',
			 `attachment` varchar(200)  NOT NULL default '',
			 `type` varchar(20)  NOT NULL default '',
			 `create_time` int(10) unsigned NOT NULL default '0',
			 `update_time` int(10) unsigned NOT NULL default '0',
			 PRIMARY KEY (`id`)
		) ENGINE=MyISAM DEFAULT CHARSET=utf8");

	 mysqli_query($link,"create table if not exists jp_attachment_group (
			 `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
			 `name` varchar(200)  NOT NULL default '',
			 `type` varchar(20)  NOT NULL default '',
			 `create_time` int(10) unsigned NOT NULL default '0',
			 `update_time` int(10) unsigned NOT NULL default '0',
			 PRIMARY KEY (`id`)
	 ) ENGINE=MyISAM DEFAULT CHARSET=utf8");

	 mysqli_query($link,"create table if not exists jp_product_query_log(
			 `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
			 `ip` varchar(20)  NOT NULL default '',
			 `security_code` varchar(30)  NOT NULL default '',
			 `openid` varchar(50)  NOT NULL default '',
			 `create_time` int(10) unsigned NOT NULL default '0',
			 `update_time` int(10) unsigned NOT NULL default '0',
			 PRIMARY KEY (`id`)
	 ) ENGINE=MyISAM DEFAULT CHARSET=utf8");

	mysqli_query($link,"create table if not exists jp_user(
			 `uid` int(10) unsigned NOT NULL AUTO_INCREMENT,
			 `username` varchar(50)  NOT NULL default '',
			 `password` varchar(100)  NOT NULL default '',
			 `salt` varchar(100)  NOT NULL default '',
			 `is_delete` tinyint(1)  NOT NULL default '0',
			 `last_login_time` int(10)  NOT NULL default '0',
			 `login_times` int(10)  NOT NULL default '0',
			 `create_time` int(10)  NOT NULL default '0',
			 `update_time` int(10)  NOT NULL default '0',
			 `last_login_ip` varchar(30)  NOT NULL default '',
			 PRIMARY KEY (`uid`)
	 ) ENGINE=MyISAM DEFAULT CHARSET=utf8");

	mysqli_query($link,"create table if not exists jp_user_login_log(
			 `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
			 `uid` int(10) unsigned NOT NULL default '0',
			 `ip` varchar(50)  NOT NULL default '',
			 `city` varchar(50)  NOT NULL default '',
			 `create_time` int(10)  NOT NULL default '0',
			 PRIMARY KEY (`id`)
	 ) ENGINE=MyISAM DEFAULT CHARSET=utf8");

	 $result=mysqli_query($link,"SHOW COLUMNS FROM jp_rzybg");
	 $fieldExists=false;
	while($row = mysqli_fetch_array($result, MYSQLI_ASSOC))
		{
		  if ($row['Field']=='delete_time'){
			 $fieldExists=true;
		  }
		}
	if (!$fieldExists){
		mysqli_query($link,"alter table jp_rzybg add delete_time int(10) not null default '0'");
	}
	 $result=mysqli_query($link,"SHOW COLUMNS FROM jp_category");
	 $fieldExists=false;
	while($row = mysqli_fetch_array($result, MYSQLI_ASSOC))
		{
		  if ($row['Field']=='delete_time'){
			 $fieldExists=true;
		  }
		}
	if (!$fieldExists){
		mysqli_query($link,"alter table jp_category add delete_time int(10) not null default '0'");
	}

	 $result=mysqli_query($link,"SHOW COLUMNS FROM jp_rzybg");
	 $fieldExists=false;
	while($row = mysqli_fetch_array($result, MYSQLI_ASSOC))
		{
		  if ($row['Field']=='category_id'){
			 $fieldExists=true;
		  }
		}
	if (!$fieldExists){
		mysqli_query($link,"alter table jp_rzybg add category_id int(10) not null default '0'");
	}	

	mysqli_query($link,"create table if not exists jp_setting(
			 `setting`  mediumtext NOT NULL
	 ) ENGINE=MyISAM DEFAULT CHARSET=utf8");


	 $result=mysqli_query($link,"SHOW COLUMNS FROM jp_setting");
	 $fieldExists=false;
	while($row = mysqli_fetch_array($result, MYSQLI_ASSOC))
		{
		  if ($row['Field']=='update_time'){
			 $fieldExists=true;
		  }
		}
	if (!$fieldExists){
		mysqli_query($link,"alter table jp_setting add update_time int(10) not null default '0'");
	}	

	 $result=mysqli_query($link,"SHOW COLUMNS FROM jp_setting");
	 $fieldExists=false;
	while($row = mysqli_fetch_array($result, MYSQLI_ASSOC))
		{
		  if ($row['Field']=='create_time'){
			 $fieldExists=true;
		  }
		}
	if (!$fieldExists){
		mysqli_query($link,"alter table jp_setting add create_time int(10) not null default '0'");
	}	

		$result=mysqli_query($link,"SHOW COLUMNS FROM jp_setting");
		$fieldExists=false;
		while($row = mysqli_fetch_array($result, MYSQLI_ASSOC))
			{
			  if ($row['Field']=='id'){
				 $fieldExists=true;
			  }
			}
		if (!$fieldExists){
			mysqli_query($link,"alter table jp_setting add id int(10) unsigned not null AUTO_INCREMENT PRIMARY KEY");
		}

		$result=mysqli_query($link,"SHOW COLUMNS FROM jp_category");
		$fieldExists=false;
		while($row = mysqli_fetch_array($result, MYSQLI_ASSOC))
			{
			  if ($row['Field']=='sort'){
				 $fieldExists=true;
			  }
			}
		if (!$fieldExists){
			mysqli_query($link,"alter table jp_category add sort int(10) unsigned not null default '0'");
		}

		$result=mysqli_query($link,"SHOW COLUMNS FROM jp_rzybg");
		$fieldExists=false;
		while($row = mysqli_fetch_array($result, MYSQLI_ASSOC))
			{
			  if ($row['Field']=='sort'){
				 $fieldExists=true;
			  }
			}
		if (!$fieldExists){
			mysqli_query($link,"alter table jp_rzybg add sort int(10) unsigned not null default '0'");
		}

		$result=mysqli_query($link,"SHOW COLUMNS FROM jp_rzybg");
		$fieldExists=false;
		while($row = mysqli_fetch_array($result, MYSQLI_ASSOC))
			{
			  if ($row['Field']=='hits'){
				 $fieldExists=true;
			  }
			}
		if (!$fieldExists){
			mysqli_query($link,"alter table jp_rzybg add `hits` int(10) unsigned not null default '0'");
		}

		mysqli_query($link,"create table if not exists jp_fans(
			 `fid` int(10) unsigned NOT NULL AUTO_INCREMENT,
			 `openid` varchar(50) NOT NULL default '',
			 `unionid` varchar(50) NOT NULL default '',
			 `nickname` varchar(50) NOT NULL default '',
			 `avatar` varchar(200) NOT NULL default '',
			 `sex` tinyint(1) NOT NULL default '0',
			 `province` varchar(50) NOT NULL default '',
			 `city` varchar(50) NOT NULL default '',
			 `district` varchar(50) NOT NULL default '',
			 `last_visit_time` varchar(10) NOT NULL default '0',
			 `update_time` int(10)  NOT NULL default '0',
			 `create_time` int(10)  NOT NULL default '0',
			 PRIMARY KEY (`fid`)
	 	) ENGINE=MyISAM DEFAULT CHARSET=utf8");

		$result=mysqli_query($link,"SHOW COLUMNS FROM jp_fans");
		$fieldExists=false;
		while($row = mysqli_fetch_array($result, MYSQLI_ASSOC))
			{
			  if ($row['Field']=='mobile'){
				 $fieldExists=true;
			  }
			}
		if (!$fieldExists){
			mysqli_query($link,"alter table jp_fans add `mobile` varchar(20) not null default ''");
		}

		$result=mysqli_query($link,"SHOW COLUMNS FROM jp_product_query_log");
		$fieldExists=false;
		while($row = mysqli_fetch_array($result, MYSQLI_ASSOC))
			{
			  if ($row['Field']=='mobile'){
				 $fieldExists=true;
			  }
			}
		if (!$fieldExists){
			mysqli_query($link,"alter table jp_product_query_log add `mobile` varchar(20) not null default ''");
		}

		$install="installed time ".time()."\r\ninstalled ip ".$_SERVER['HTTP_CLIENT_IP']."\r\ninstalled user_agent ".$_SERVER['HTTP_USER_AGENT']."\r\ninstalled software ".$_SERVER['SERVER_SOFTWARE'];
		file_put_contents('./installed', $install);
		 $data=array('errno'=>0,'errcode'=>'instal success','message'=>'安装成功');
		exit(json_encode($data));
}
?>
<!-- 引入样式 -->
<link rel="stylesheet" href="./reset.css">
<link rel="stylesheet" href="https://unpkg.com/element-ui/lib/theme-chalk/index.css">
<style type="text/css">
.page{width:100%;height: 100%}
.page-title{font-size: 20px;}
.header{line-height: 300px}
.main{height: calc(100vh - 380px);}
.btn-wrapper{display: flex;justify-content:space-evenly}
.footer-inner{height: 80px}
</style>
<script src="./static/web/js/vue.js"></script>
<script src="https://unpkg.com/element-ui/lib/index.js"></script>
<script src="https://unpkg.com/axios/dist/axios.min.js"></script>
<script type="text/javascript">
axios.defaults.headers.post['Content-Type'] = 'application/x-www-form-urlencoded;charset=UTF-8';
axios.defaults.headers.post["Access-Control-Allow-Headers"] = "Content-Type"
axios.defaults.headers.post["Access-Control-Allow-Methods"] = "GET,DELETE,PUT,POST"
axios.defaults.headers.post["X-Requested-With"] = "XMLHttpRequest"
</script>
<!-- 引入组件库 -->
<?php
// 安装文件

?>
<div id="app" class="page">
<el-container direction="vertical">
<el-header class="header" height="300px">
	<el-row type="flex" justify="center" align="middle" class="page-title">
	  一物一码营销系统
	</el-row>
</el-header>
<el-main class="main">
	<el-row type="flex">
	  <el-col :span="8" :offset="8">
			<el-form ref="form" :model="form" label-width="160px" :rules="rules">
				  <el-form-item prop="database" label="数据库名称">
					 <el-input v-model="form.database"></el-input>
				  </el-form-item>
				  <el-form-item prop="username" label="数据库用户名">
					 <el-input v-model="form.username"></el-input>
				  </el-form-item>
				  <el-form-item prop="password" label="数据库用户密码">
					 <el-input v-model="form.password"></el-input>
				  </el-form-item>
				  <el-form-item label-width="0px">
					<el-row type="flex" justify="space-evenly" class="btn-wrapper">
						 <el-button type="primary" @click="submitForm('form')">立即创建</el-button>
						 <el-button>取消</el-button>
					</el-row>
				  </el-form-item>
			</el-form>
	  </el-col>
	</el-row>
</el-main>
<el-footer  height="80px">
	<el-row type="flex" justify="center" class="footer-inner" align="middle">集智科技 copyright 2018-2023</el-row>
</el-footer>
</el-container>
</div>
<script type="text/javascript">
	 new Vue({
		el: '#app',
		data: function() {
		  return { visible: false,aa:1 ,
				form: {
					 database: '',
					 username: '',
					 password: '',
				  },
					 rules:{
							 database:[{ required: true, message: '请填写此项', trigger: 'blur' }],
							 username:[{ required: true, message: '请填写此项', trigger: 'blur' }],
							 password:[{ required: true, message: '请填写此项', trigger: 'blur' }],
						}
			}
		},
		methods:{
			submitForm:function(formName){
				let vm=this
				this.$refs[formName].validate((valid) => {
						if (valid){
							  let data=vm.form;
								axios.post('/install.php?action=install',data)
									  .then(function (response) {
										 if (response.data.errno!=0){
												 vm.$message.error(response.data.message);
										 }

									  })
									  .catch(function (error) {
										 console.log(error);
									  });
						}
				})
			}
		}
	 })
</script>