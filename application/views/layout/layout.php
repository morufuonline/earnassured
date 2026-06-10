<?php
$this->load->helper('common');

$class = $this->router->fetch_class(); // for controller
$method = $this->router->fetch_method(); // for method
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <meta charset="utf-8" />
    <title>Dashboard - Earnassured</title>
    <meta name="description" content="overview &amp; stats" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
    <!-- bootstrap & fontawesome -->
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="<?php echo base_url();?>assets/font-awesome/4.5.0/css/font-awesome.min.css" />
    <!-- page specific plugin styles -->
    <!-- text fonts -->
    <link rel="stylesheet"g href="<?php echo base_url();?>assets/css/fonts.googleapis.com.css" />
    <!-- ace styles -->
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/ace.min.css" class="ace-main-stylesheet" id="main-ace-style" />
 <link rel="stylesheet" type="text/css" href="//ajax.aspnetcdn.com/ajax/jquery.dataTables/1.9.0/css/jquery.dataTables.css">
  <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/1.10.15/css/jquery.dataTables.css">
    <!--[if lte IE 9]>
      <link rel="stylesheet" href="assets/css/ace-part2.min.css" class="ace-main-stylesheet" />
    <![endif]-->
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/ace-skins.min.css" />
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/ace-rtl.min.css" />
    <link href="https://www.jqueryscript.net/css/jquerysctipttop.css" rel="stylesheet" type="text/css">
    <!--[if lte IE 9]>
      <link rel="stylesheet" href="assets/css/ace-ie.min.css" />
    <![endif]-->

    <!-- inline styles related to this page -->

    <!-- ace settings handler -->
    <script src="<?php echo base_url();?>assets/js/ace-extra.min.js"></script>

    <link rel="icon" type="image/png" href="<?php echo base_url() ?>images/favicon/favicon.png" sizes="32x32">
    <link rel="icon" type="image/png" href="<?php echo base_url() ?>images/favicon/favicon.png" sizes="16x16">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="msapplication-config" content="<?php echo base_url() ?>images/favicon/browserconfig.xml">
    <meta name="theme-color" content="#ffffff">

    <!-- HTML5shiv and Respond.js for IE8 to support HTML5 elements and media queries -->

    <!--[if lte IE 8]>
    <script src="assets/js/html5shiv.min.js"></script>
    <script src="assets/js/respond.min.js"></script>
    <![endif]-->
    <link rel="stylesheet" href="<?php echo base_url();?>css/custom.css" />
    <!-- CODE INCLUDES -->
    <?php echo $cssincludes ?>
	
	
	 <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
   <style type="text/css">
     .container {
  width: 1000px;
  background: #4FC2E5;
  float: left;
  display: inline-block;
  overflow: hidden;
  box-sizing: border-box;
  height: 40px;
  position: relative;
  cursor: pointer;
}

.marquee-sibling {
  padding: 0;
  background: #3BB0D6;
  width: 20%;
  height: 45px;
  line-height: 42px;
  font-size: 12px;
  font-weight: normal;
  color: #ffffff;
  text-align: center;
  float: left;
  left: 0;
  z-index: 2000;
}
.marquee-sibling:hover{color:#C6487E;}
.marquee,
*[class^="marquee"] {
  display: inline-block;
  white-space: nowrap;
  position: absolute;
}

.marquee { margin-left: 25%; }

.marquee-content-items {
  display: inline-block;
  padding: 0px 66px 0 34px;
  margin: 0;
  height: 45px;
  position: relative;
}

.marquee-content-items li {
  display: inline-block;
  line-height: 40px;
  color: #fff;
}
.marquee-content-items li:hover {
    font-weight: 600;
    color:#C6487E;
	
}
.marquee-content-items li:hover:after {color:#fff;}
.marquee-content-items li:after {
  content: "|";
  margin: 0 1em;
  
}
.breadcrumbs .nav-search {
    height: 30px;
    top: 0;
}
ul.social li a:hover .icon_circle {
    color: #4FC2E5;
    border: 2px solid #4FC2E5;
}
ul.social li a:hover .icon_circle i.fa{color: #4FC2E5;}
a.time:hover {
    text-decoration: none;
    color: #4FC2E5;
}
.ace-nav>li.light-blue{border-left:0px;line-height: 46px;
    height: 46px;}
.ace-nav>li.light-blue>a:hover{background:#333;}
   </style>
  </head>

  <body class="skin-2">
    <div id="navbar" class="navbar navbar-default ace-save-state">
      <div class="navbar-container ace-save-state" id="navbar-container">
        <button type="button" class="navbar-toggle menu-toggler pull-left" id="menu-toggler" data-target="#sidebar">
          <span class="sr-only">Toggle sidebar</span>

          <span class="icon-bar"></span>

          <span class="icon-bar"></span>

          <span class="icon-bar"></span>
        </button>

        <div class="navbar-header pull-left">
          <a class="navbar-brand" href="<?php echo site_url() ?>" title="<?php echo $this->settings->info->site_name ?>">
            <small>
              <img src="<?php echo base_url(); ?>/uploads/logo.png" height="25">
            </small>
          </a>
        </div>
         
         
        <div class="navbar-buttons navbar-header pull-right" role="navigation">
		<a class='time' >
                  <small>server time:</small>
                  <span id="clock">09:03:15</span>
                </a>
  <div id="google_translate_element"></div>
 
 <script type="text/javascript">
function googleTranslateElementInit() {
new google.translate.TranslateElement({pageLanguage: 'en'}, 'google_translate_element');
}
</script>
<style>
.goog-te-banner-frame.skiptranslate {display: none !important;}
body { top: 0px !important; }
.goog-logo-link {
   display:none !important;
}
  .goog-te-gadget{
   color: transparent !important;
}
  .goog-te-gadget .goog-te-combo{
   color: black !important;
}
div#google_translate_element {
    float: left;
}
.goog-te-gadget{height:25px;}
.goog-te-gadget .goog-te-combo {
    margin: 7px 0;
}
</style>

            
				
        <ul class="social">
<li><a href="https://web.facebook.com/groups/134469620427462/">
<div class="icon_circle">
  <i class="fa fa-facebook fa-stack-1x fa-inverse"></i>
  </div>
</a></li>
<li><a href="https://join.skype.com/juIm8eifBpzT">
<div class="icon_circle">
  <i class="fa fa-skype fa-stack-1x fa-inverse"></i>
</div>
</a></li>
<li><a href="https://twitter.com/earn_assured">
<div class="icon_circle">
  <i class="fa fa-twitter fa-stack-1x fa-inverse"></i>
</div>
</a></li>
<!-- <li><a href="#">
<div class="icon_circle">
  <i class="fa fa-instagram fa-stack-1x fa-inverse"></i>
  </div>
</a></li> -->
</ul>
          <ul class="nav ace-nav">
            <?php if($this->user->loggedin) : ?>
            <li class="light-blue vari">
              <?php
              if($this->user->info->ID!='1')
              {
              ?>
                <a data-toggle="dropdown" href="javascript:" class="dropdown-toggle">
                <span class="user-info">Verified</span>
                </a>
              <?php
              }
              ?>
            </li>
            <li class="light-blue dropdown-modal">
              <a data-toggle="dropdown" href="javascript:" class="dropdown-toggle">
                <!-- <img class="nav-user-photo" src="assets/images/avatars/user.jpg" alt="Jason's Photo" /> -->
                <span class="user-info">
                  <small>Welcome,</small>
                  <?php echo $this->user->info->username ?>
                </span>

                <i class="ace-icon fa fa-caret-down"></i>
              </a>

              <ul class="user-menu dropdown-menu-right dropdown-menu dropdown-yellow dropdown-caret dropdown-close">
                <li>
                  <a href="<?php echo site_url("dashboard") ?>">
                    <i class="ace-icon fa fa-cog"></i>
                    Dashboard
                  </a>
                </li>
                <li class="divider"></li>
                <li>
                  <a href="<?php echo site_url("login/logout/" . $this->security->get_csrf_hash()) ?>">
                    <i class="ace-icon fa fa-power-off"></i>
                    Logout
                  </a>
                </li> 
              </ul>
            </li>
            <?php endif;?>
          </ul>
        </div>
      </div><!-- /.navbar-container -->
    </div>

    <div class="main-container ace-save-state" id="main-container">
      <script type="text/javascript">
        try{ace.settings.loadState('main-container')}catch(e){}
      </script>

      <div id="sidebar" class="sidebar responsive ace-save-state">
        <script type="text/javascript">
          try{ace.settings.loadState('sidebar')}catch(e){}
        </script>

        <div class="sidebar-shortcuts" id="sidebar-shortcuts">
          <div class="sidebar-shortcuts-large" id="sidebar-shortcuts-large" style="display: none;">
            <button class="btn btn-success">
              <i class="ace-icon fa fa-signal"></i>
            </button>

            <button class="btn btn-info">
              <i class="ace-icon fa fa-pencil"></i>
            </button>

            <button class="btn btn-warning">
              <i class="ace-icon fa fa-users"></i>
            </button>

            <button class="btn btn-danger">
              <i class="ace-icon fa fa-cogs"></i>
            </button>
          </div>

          <div class="sidebar-shortcuts-mini" id="sidebar-shortcuts-mini">
            <span class="btn btn-success"></span>

            <span class="btn btn-info"></span>

            <span class="btn btn-warning"></span>

            <span class="btn btn-danger"></span>
          </div>
        </div><!-- /.sidebar-shortcuts -->

        
        <ul class="nav nav-list" id="newnav">
          <?php
          if($this->user->loggedin 
              && isset($this->user->info->user_role_id) 
              && ($this->user->info->admin || $this->user->info->admin_settings || $this->user->info->admin_members || $this->user->info->admin_payment)
          ) :
          ?>
            <li class="<?php if(isset($activeLink['admin'])) echo "active open" ?>">
              <a href="<?php echo site_url("dashboard") ?>">
                <i class="menu-icon fa fa-list"></i>
                <span class="menu-text"> <?php echo lang("ctn_157") ?> </span>

                <b class="arrow fa fa-angle-down"></b>
              </a>

              <b class="arrow"></b>

              <ul class="submenu">
                <?php /*if($this->user->info->admin || $this->user->info->admin_settings) : ?>
                  <li class="<?php if(isset($activeLink['admin']['settings'])) echo "active" ?>">
                    <a href="<?php echo site_url("admin/settings") ?>">
                      <i class="menu-icon fa fa-caret-right"></i>
                      <?php echo lang("ctn_158") ?>
                      <b class="arrow"></b>
                    </a>
                  </li>
                  <li class="<?php if(isset($activeLink['admin']['social_settings'])) echo "active" ?>">
                    <a href="<?php echo site_url("admin/social_settings") ?>">
                      <i class="menu-icon fa fa-caret-right"></i>
                      <?php echo lang("ctn_159") ?>
                      <b class="arrow"></b>
                    </a>
                  </li>
                <?php endif; ?>
                <?php if($this->user->info->admin || $this->user->info->admin_members) : ?>
                  <li class="<?php if(isset($activeLink['admin']['members'])) echo "active" ?>">
                    <a href="<?php echo site_url("admin/members") ?>">
                      <i class="menu-icon fa fa-caret-right"></i>
                      <?php echo lang("ctn_160") ?>
                      <b class="arrow"></b>
                    </a>
                  </li>
                <?php endif; ?>
                <?php if($this->user->info->admin) : ?>
                  <li class="<?php if(isset($activeLink['admin']['user_roles'])) echo "active" ?>">
                    <a href="<?php echo site_url("admin/user_roles") ?>">
                      <i class="menu-icon fa fa-caret-right"></i>
                      <?php echo lang("ctn_316") ?>
                      <b class="arrow"></b>
                    </a>
                  </li>
                <?php endif; ?>
                <?php if($this->user->info->admin) : ?>
                  <li class="<?php if(isset($activeLink['admin']['email_templates'])) echo "active" ?>">
                    <a href="<?php echo site_url("admin/email_templates") ?>">
                      <i class="menu-icon fa fa-caret-right"></i>
                      <?php echo lang("ctn_163") ?>
                      <b class="arrow"></b>
                    </a>
                  </li>
                <?php endif; */?>
              </ul>
            </li>
          <?php endif; ?>
          <?php 
          if(!$this->user->info->admin)
          {
          ?>
            <li class="<?php if(isset($activeLink['dashboard']['general'])) echo "active" ?>">
              <a href="<?php echo site_url("dashboard") ?>">
                <i class="menu-icon fa fa-tachometer"></i>
                <span class="menu-text"> <?php echo 'Dashboard';?> </span>
              </a>
              <b class="arrow"></b>
            </li>
          <?php
          }
          ?>
          <?php
          if($this->user->info->username=='admin')
          {
          ?>
            <li class="<?php if(isset($activeTab['referal'])) echo "active open" ?>">
              <a href="#" class="dropdown-toggle">
                <i class="menu-icon fa fa-list"></i>
                <span class="menu-text"> Total Referrals </span>

                <b class="arrow fa fa-angle-down"></b>
              </a>

              <b class="arrow"></b>

              <ul class="submenu">
                <li class="<?php if(isset($activeLink['viewreferal']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/referal/view_referal") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'View Referrals';?>
                    <b class="arrow"></b>
                  </a>
                </li>
          
                <li class="<?php if(isset($activeLink['referalbonus']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/referal/view_referal/referalbonus") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Referral Bonus';?>
                    <b class="arrow"></b>
                  </a>
                </li>
                
               
                
              </ul>
            </li>
            <li class="<?php if(isset($activeTab['request'])) echo "active open";?>">
              <a href="#" class="dropdown-toggle">
                <i class="menu-icon fa fa-question"></i>
                <span class="menu-text"> Help History </span>

                <b class="arrow fa fa-angle-down"></b>
              </a>

              <b class="arrow"></b>

              <ul class="submenu">
                <li class="<?php if(isset($activeLink['makerequest']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/request/request/") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Pending Lend Helps';?>
                    <b class="arrow"></b>
                  </a>
                </li>

                <li class="<?php if(isset($activeLink['paymentrequestconfirmation']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/request/request/payment") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Completed Lend Helps';?>
                    <b class="arrow"></b>
                  </a>
                </li>

                <li class="<?php if(isset($activeLink['expireddate']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/request/request/expireddate") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Unpaired Lend Helps';?>
                    <b class="arrow"></b>
                  </a>
                </li>
				
				<li class="<?php if(isset($activeLink['pairedlendhelps']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/request/request/pairedlendhelp") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Paired Lend Helps';?>
                    <b class="arrow"></b>
                  </a>
                </li>

                <li class="<?php if(isset($activeLink['unpaired']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/request/request/unpairedgethelp") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Unpaired Receive Helps';?>
                    <b class="arrow"></b>
                  </a>
                </li>
                <li class="<?php if(isset($activeLink['unpairedp']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/request/request/unpairedprovidehelp") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Completed Receive Helps';?>
                    <b class="arrow"></b>
                  </a>
                </li>
              </ul>
            </li>              
            <li class="<?php if(isset($activeTab['member'])) echo "active open" ?>">
              <a href="#" class="dropdown-toggle">
                <i class="menu-icon fa fa-users"></i>
                <span class="menu-text"> Members </span>

                <b class="arrow fa fa-angle-down"></b>
              </a>

              <b class="arrow"></b>

              <ul class="submenu">
                <li class="<?php if(isset($activeLink['activemember'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/member/member/") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Active Members';?>
                    <b class="arrow"></b>
                  </a>
                </li>
                <li class="<?php if(isset($activeLink['suspendmember'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/member/member/suspendedmembers") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Suspended Members';?>
                    <b class="arrow"></b>
                  </a>
                </li>
              </ul>
            </li>
            <li class="<?php if(isset($activeTab['setph'])) echo "active open" ?>">
              <a href="#" class="dropdown-toggle">
                <i class="menu-icon fa fa-question-circle"></i>
                <span class="menu-text"> SET PH </span>

                <b class="arrow fa fa-angle-down"></b>
              </a>

              <b class="arrow"></b>

              <ul class="submenu">
                <li class="<?php if(isset($activeLink['registerbonus']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/setph/setph") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Set Registration Bonus(Bitcoin)';?>
                    <b class="arrow"></b>
                  </a>
                </li>
               <li class="<?php if(isset($activeLink['registerbonuslocal2']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/setph/setph/setphlocal2") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Set Registration Bonus(Local)';?>
                    <b class="arrow"></b>
                  </a>
                </li>
                <li class="<?php if(isset($activeLink['registerbonuslocal']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/setph/setph/setphlocal") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Set Registration Bonus(perfect money)';?>
                    <b class="arrow"></b>
                  </a>
                </li>
                <li class="<?php if(isset($activeLink['phprofit']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/setph/setph/profit") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Set PH Profit(Bitcoin)';?>
                    <b class="arrow"></b>
                  </a>
                </li>
                <li class="<?php if(isset($activeLink['referalbonus']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/setph/setph/referalbonus") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Set Referal Bonus';?>
                    <b class="arrow"></b>
                  </a>
                </li>
                <li class="<?php if(isset($activeLink['releasedate']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/setph/setph/releasedays") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Set Release Days';?>
                    <b class="arrow"></b>
                  </a>
                </li>
                 <li class="<?php if(isset($activeLink['matchdays']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/setph/setph/matchdays") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Set Match Days';?>
                    <b class="arrow"></b>
                  </a>
                </li>
               
                <li class="<?php if(isset($activeLink['expiredph']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/setph/setph/expiredph") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Set Expired PH';?>
                    <b class="arrow"></b>
                  </a>
                </li>
                <li class="<?php if(isset($activeLink['minimumph']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/setph/setph/minimumph") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Set Minimum PH Amount';?>
                    <b class="arrow"></b>
                  </a>
                </li>
                <li class="<?php if(isset($activeLink['minimumphplocal']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/setph/setph/minimumphlocal") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Set Minimum PH Amount(Local)';?>
                    <b class="arrow"></b>
                  </a>
                </li>
              </ul>
            </li>
            <li class="<?php if(isset($activeTab['ghgenerator'])) echo "active open" ?>">
              <a href="#" class="dropdown-toggle">
                <i class="menu-icon fa fa-list"></i>
                <span class="menu-text"> GH Generator </span>

                <b class="arrow fa fa-angle-down"></b>
              </a>

              <b class="arrow"></b>

              <ul class="submenu">
                <li class="<?php if(isset($activeLink['ghgenerator']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/ghgenerator") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Create GH Manual';?>
                  </a>
                  <b class="arrow"></b>
                </li>
                <li class="<?php if(isset($activeLink['ghhistory']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/ghgenerator/ghhistory") ?>">
                  <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'GH History';?>
                  </a>
                  <b class="arrow"></b>
                </li>
                 <li class="<?php if(isset($activeLink['ghremainder']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/ghgenerator/ghremainder") ?>">
                  <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'GH Remainder';?>
                  </a>
                  <b class="arrow"></b>
                </li>
              </ul>
            </li>
             <li class="<?php if(isset($activeLink['phproblem']['general'])) echo "active" ?>">
              <a href="<?php echo site_url("admin/ciproblem") ?>">
                <i class="menu-icon fa fa-tachometer"></i>
                <span class="menu-text"> <?php echo 'PH PROBLEM';?> </span>
              </a>
              <b class="arrow"></b>
            </li>
            <li class="<?php if(isset($activeTab['testimony'])) echo "active open" ?>">
              <a href="#" class="dropdown-toggle">
                <i class="menu-icon fa fa-commenting-o"></i>
                <span class="menu-text"> Testimonies </span>

                <b class="arrow fa fa-angle-down"></b>
              </a>

              <b class="arrow"></b>

              <ul class="submenu">
                <li class="<?php if(isset($activeLink['testimony']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/testimony/testimony") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Un-Approved Testimony';?>
                  </a>
                  <b class="arrow"></b>
                </li>
                <li class="<?php if(isset($activeLink['showtestimony']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/testimony/testimony/show") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Approved Testimony';?>
                  </a>
                  <b class="arrow"></b>
                </li>
              </ul>
            </li>
            <li id="news">
              <a href="#" class="dropdown-toggle">
                <i class="menu-icon fa fa-newspaper-o"></i>
                <span class="menu-text"> News </span>

                <b class="arrow fa fa-angle-down"></b>
              </a>

              <b class="arrow"></b>

              <ul class="submenu">
                <li class="<?php if(isset($activeLink['news']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/news/") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Create News';?>
                  </a>
                  <b class="arrow"></b>
                </li>
                <li class="<?php if(isset($activeLink['shownews']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/news/shownews/") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Show News';?>
                  </a>
                  <b class="arrow"></b>
                </li>
              
              </ul>
            </li>
             <li class="<?php if(isset($activeLink['newsletter']['general'])) echo "active" ?>">
              <a href="<?php echo site_url("admin/newsletter") ?>">
                <i class="menu-icon fa fa-tachometer"></i>
                <span class="menu-text"> <?php echo 'NEWS LETTER';?> </span>
              </a>
              <b class="arrow"></b>
            </li>
             <li class="<?php if(isset($activeLink['setreferral']['general'])) echo "active" ?>">
              <a href="<?php echo site_url("admin/setph/setph/setreferral") ?>">
                <i class="menu-icon fa fa-tachometer"></i>
                <span class="menu-text"> <?php echo 'SET REFERRAL';?> </span>
              </a>
              <b class="arrow"></b>
            </li>
            <li class="<?php if(isset($activeLink['donations']['general'])) echo "active" ?>">
              <a href="<?php echo site_url("admin/donations") ?>">
                <i class="menu-icon fa fa-tachometer"></i>
                <span class="menu-text"> <?php echo 'Donations';?> </span>
              </a>
              <b class="arrow"></b>
            </li>
			 <li class="<?php if(isset($activeLink['donationsetting']['general'])) echo "active" ?>">
              <a href="<?php echo site_url("admin/donations/donationsetting") ?>">
                <i class="menu-icon fa fa-tachometer"></i>
                <span class="menu-text"> <?php echo 'Donation setting';?> </span>
              </a>
              <b class="arrow"></b>
            </li>
            <?php
            }
            else
            {
            ?>
            <li class="<?php if(isset($activeTab['view_referal'])) echo "active open" ?>">
              <a href="#" class="dropdown-toggle">
                <i class="menu-icon fa fa-list"></i>
                <span class="menu-text"> My Team </span>
                <b class="arrow fa fa-angle-down"></b>
              </a>

              <b class="arrow"></b>

              <ul class="submenu">
                <li class="<?php if(isset($activeLink['viewreferal']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("referal/view_referal") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'View Team';?>
                  </a>
                  <b class="arrow"></b>
                </li>
                <li class="<?php if(isset($activeLink['referalbonus']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("referal/view_referal/referalbonus") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Team Bonus';?>
                  </a>
                  <b class="arrow"></b>
                </li>
                  <li class="<?php if(isset($activeLink['bannerpromotion']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("referal/view_referal/bannerpromotion") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Banner Promotion';?>
                    <b class="arrow"></b>
                  </a>
                </li>
              </ul>
            </li>
            <!-- <li class="<?php if(isset($activeLink['writetestimony']['general'])) echo "active" ?>">
              <a href="<?php echo site_url("request/request/writetestimony") ?>">
                <i class="menu-icon fa fa-tachometer"></i>
                <span class="menu-text"> <?php echo 'Write Testimony';?> </span>
              </a>
              <b class="arrow"></b>
            </li> -->
          <?php
          }
          ?>
          <?php
          if($this->user->info->ID != '1')
          {
          ?>
            <li class="<?php if(isset($activeTab['account'])) echo "active open" ?>">
              <a href="#" class="dropdown-toggle">
                <i class="menu-icon fa fa-user" aria-hidden="true"></i>
                <span class="menu-text"> My Account </span>

                <b class="arrow fa fa-angle-down"></b>
              </a>

              <b class="arrow"></b>

              <ul class="submenu">
                <li class="<?php if(isset($activeLink['accountdetails']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/account/account/") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Bank Details';?>
                  </a>
                  <b class="arrow"></b>
                </li>
                <li class="<?php if(isset($activeLink['profilemanagement']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/account/account/profilemanagement") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Profile Management';?>
                  </a>
                  <b class="arrow"></b>
                </li>
                <li class="<?php if(isset($activeLink['passwordchanage']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/account/account/passwordchange") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Password Change';?>
                  </a>
                  <b class="arrow"></b>
                </li>
                <!--<li class="<?php if(isset($activeLink['logout']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("admin/login/logout/" . $this->security->get_csrf_hash()) ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Log Out';?>
                  </a>
                  <b class="arrow"></b>
                </li>-->
              </ul>
            </li>

            <li class="<?php if(isset($activeTab['provide'])) echo "active open" ?>">
              <a href="#" class="dropdown-toggle">
                <i class="menu-icon fa fa-question"></i>
                <span class="menu-text"> Lend Help </span>

                <b class="arrow fa fa-angle-down"></b>
              </a>

              <b class="arrow"></b>

              <ul class="submenu">
                <li class="<?php if(isset($activeLink['newdonation']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("provide/provide/") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'New Donation';?>
                  </a>
                  <b class="arrow"></b>
                </li>
                <li class="<?php if(isset($activeLink['makepayment']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("provide/provide/makepayment") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Make Payment';?>
                  </a>
                  <b class="arrow"></b>
                </li>
                <li class="<?php if(isset($activeLink['transactionhistory']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("provide/provide/transactionhistory") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Lend Help History';?>
                  </a>
                  <b class="arrow"></b>
                </li>
                <li class="<?php if(isset($activeLink['allpayment']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("provide/provide/allpayment") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'All Payment';?>
                  </a>
                  <b class="arrow"></b>
                </li>
              </ul>
            </li>
            <li class="<?php if(isset($activeTab['request'])) echo "active open" ?>">
              <a href="#" class="dropdown-toggle">
                <i class="menu-icon fa fa-question-circle" aria-hidden="true"></i>
                <span class="menu-text"> Receive Help </span>

                <b class="arrow fa fa-angle-down"></b>
              </a>

              <b class="arrow"></b>

              <ul class="submenu">
                <li class="<?php if(isset($activeLink['makerequest']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("request/request/") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Request Help';?>
                  </a>
                </li>
                <li class="<?php if(isset($activeLink['paymentrequestconfirmation']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("request/request/payment") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Confirm Payment';?>
                  </a>
                  <b class="arrow"></b>
                </li>
                <li class="<?php if(isset($activeLink['requesthistory']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("request/request/requesthistory") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Request History';?>
                  </a>
                  <b class="arrow"></b>
                </li>
                <li class="<?php if(isset($activeLink['paymentrequesthistory']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("request/request/paymenthistory") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Payment History';?>
                  </a>
                  <b class="arrow"></b>
                </li>
                
              </ul>
            </li>
            <li class="<?php if(isset($activeLink['writetestimony']['general'])) echo "active" ?>">
                  <a href="<?php echo site_url("request/request/writetestimony") ?>">
                    <i class="menu-icon fa fa-caret-right"></i>
                    <?php echo 'Give Testimony';?>
                  </a>
                  <b class="arrow"></b>
                </li>
            <li class="<?php if(isset($activeLink['shownews']['general'])) echo "active" ?>">
              <a href="<?php echo site_url("news") ?>">
                <i class="menu-icon fa fa-caret-right"></i>
                <?php echo 'News';?>
              </a>
              <b class="arrow"></b>
            </li>
            <?php }
            if($this->user->info->ID != '1')
            {
            ?>
            <li class="<?php if(isset($activeLink['donate_admin']['general'])) echo "active" ?>">
              <a href="<?php echo site_url("donate/admin") ?>"><i class="menu-icon fa fa-user"></i>Donate To Admin</a>
              <b class="arrow"></b>
            </li> 
            <li class="<?php if(isset($activeLink['donate_charity']['general'])) echo "active" ?>">
              <a href="<?php echo site_url("donate/charity") ?>"><i class="menu-icon fa fa-money"></i>Donate To Charity</a>
              <b class="arrow"></b>
            </li> 
            <li><a href="<?php echo base_url('contact');?>" target="_blank"><i class="menu-icon fa fa-envelope"></i>Contact Us</a></li> 
            <li><a href="<?php echo site_url("login/logout/" . $this->security->get_csrf_hash()) ?>"><i class="menu-icon fa fa-sign-out"></i>Logout</a></li>
          <?php
          }
          ?>
        </ul>
        <ul class="nav nav-list" style="display: none;">
          <li class="">
            <a href="#" class="dropdown-toggle">
              <i class="menu-icon fa fa-list"></i>
              <span class="menu-text"> Tables </span>

              <b class="arrow fa fa-angle-down"></b>
            </a>

            <b class="arrow"></b>

            <ul class="submenu">
              <li class="">
                <a href="tables.html">
                  <i class="menu-icon fa fa-caret-right"></i>
                  Simple &amp; Dynamic
                </a>

                <b class="arrow"></b>
              </li>

              <li class="">
                <a href="jqgrid.html">
                  <i class="menu-icon fa fa-caret-right"></i>
                  jqGrid plugin
                </a>

                <b class="arrow"></b>
              </li>
            </ul>
          </li>
        </ul><!-- /.nav-list -->

        <div class="sidebar-toggle sidebar-collapse1" id="sidebar-collapse1">
          <i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
        </div>
      </div>

      <div class="main-content">
        <div class="main-content-inner">
          <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
              <li>
                <i class="ace-icon fa fa-home home-icon"></i>
                <a href="#">Home</a>
              </li>
              <li class="active">Dashboard</li>
            </ul><!-- /.breadcrumb -->

            <div class="nav-search" id="nav-search">
              <div class="container">
                <div class="marquee-sibling"> Breaking News </div>
                <div class="marquee">
                  <ul class="marquee-content-items">
                     
                      
                  <?php
                  $new = newsbar();
                  foreach($new->result() as $n){
                      ?>
                       <a href="<?php echo site_url("news/") ?>">
                           <?php
                    echo '<li>'.$n->subject.'</li>';
                    echo '</a>';
                  }
                  ?>
                    <!-- <li>Item 1</li>
                    <li>Item 2</li>
                    <li>Item 3</li>
                    <li>Item 4</li>
                    <li>Item 5</li> -->
                 
                  </ul>
                </div>
              </div>

              <?php /*
              //echo '<pre>';print_r($this->user);echo '</pre>';
              if($this->user->info->user_role == 1)
                echo form_open('admin/news/search', array('class' => 'form-search'));
              else
                echo form_open('news/search', array('class' => 'form-search'));
              ?>
                <span class="input-icon">
                  <input type="text" name="news" placeholder="Search ..." class="nav-search-input" id="nav-search-input" autocomplete="off" required />
                  <i class="ace-icon fa fa-search nav-search-icon"></i>
                </span>
              </form>
              <?php */?>
            </div><!-- /.nav-search -->
          </div>

         <div class="page-content">
            <div class="ace-settings-container" id="ace-settings-container">
              <div class="btn btn-app btn-xs btn-warning ace-settings-btn" id="ace-settings-btn">
                <i class="ace-icon fa fa-cog bigger-130"></i>
              </div>

              <div class="ace-settings-box clearfix" id="ace-settings-box">
                <div class="pull-left width-50">
                  <div class="ace-settings-item">
                    <div class="pull-left">
                      <select id="skin-colorpicker" class="hide">
                        <option data-skin="no-skin" value="#438EB9">#438EB9</option>
                        <option data-skin="skin-1" value="#222A2D">#222A2D</option>
                        <option data-skin="skin-2" value="#C6487E">#C6487E</option>
                        <option data-skin="skin-3" value="#D0D0D0">#D0D0D0</option>
                      </select>
                    </div>
                    <span>&nbsp; Choose Skin</span>
                  </div>

                  <div class="ace-settings-item">
                    <input type="checkbox" class="ace ace-checkbox-2 ace-save-state" id="ace-settings-navbar" autocomplete="off" />
                    <label class="lbl" for="ace-settings-navbar"> Fixed Navbar</label>
                  </div>

                  <div class="ace-settings-item">
                    <input type="checkbox" class="ace ace-checkbox-2 ace-save-state" id="ace-settings-sidebar" autocomplete="off" />
                    <label class="lbl" for="ace-settings-sidebar"> Fixed Sidebar</label>
                  </div>

                  <div class="ace-settings-item">
                    <input type="checkbox" class="ace ace-checkbox-2 ace-save-state" id="ace-settings-breadcrumbs" autocomplete="off" />
                    <label class="lbl" for="ace-settings-breadcrumbs"> Fixed Breadcrumbs</label>
                  </div>

                  <!-- <div class="ace-settings-item">
                    <input type="checkbox" class="ace ace-checkbox-2" id="ace-settings-rtl" autocomplete="off" />
                    <label class="lbl" for="ace-settings-rtl"> Right To Left (rtl)</label>
                  </div>

                  <div class="ace-settings-item">
                    <input type="checkbox" class="ace ace-checkbox-2 ace-save-state" id="ace-settings-add-container" autocomplete="off" />
                    <label class="lbl" for="ace-settings-add-container">
                      Inside
                      <b>.container</b>
                    </label>
                  </div> -->
                </div><!-- /.pull-left -->

                <div class="pull-left width-50">
                  <div class="ace-settings-item">
                    <input type="checkbox" class="ace ace-checkbox-2" id="ace-settings-hover" autocomplete="off" />
                    <label class="lbl" for="ace-settings-hover"> Submenu on Hover</label>
                  </div>

                  <div class="ace-settings-item">
                    <input type="checkbox" class="ace ace-checkbox-2 ace-save-state" id="ace-settings-compact" autocomplete="on" />
                    <label class="lbl" for="ace-settings-compact"> Compact Sidebar</label>
                  </div>

                  <div class="ace-settings-item">
                    <input type="checkbox" class="ace ace-checkbox-2" id="ace-settings-highlight" autocomplete="off" checked />
                    <label class="lbl" for="ace-settings-highlight"> Alt. Active Item</label>
                  </div>
                </div><!-- /.pull-left -->
              </div><!-- /.ace-settings-box -->
            </div>

            <div class="page-header">
              <h1>
                Dashboard
                <small>
                  <i class="ace-icon fa fa-angle-double-right"></i>
                  overview &amp; stats
                </small>
              </h1>
            </div><!-- /.page-header -->

            <div class="row">
              <div class="col-xs-12">
                <!-- PAGE CONTENT BEGINS -->
                
                <?php echo $content ?>
                
                <!-- PAGE CONTENT ENDS -->
              </div><!-- /.col -->
            </div><!-- /.row -->
          </div><!-- /.page-content -->
        </div>
      </div><!-- /.main-content -->

      <div class="footer">
        <div class="footer-inner">
          <div class="footer-content">
            <span class="bigger-120">
              <span class="blue bolder"><?php echo $this->settings->info->site_name ?></span>
              &copy; 2017-2022
            </span>

            &nbsp; &nbsp;
            <span class="action-buttons">
               <a href="https://web.facebook.com/groups/134469620427462/">
                <i class="ace-icon fa fa-facebook-square text-primary bigger-150"></i>
              </a>
              <a href="https://twitter.com/earn_assured">
                <i class="ace-icon fa fa-twitter-square light-blue bigger-150"></i>
              </a>
              <a href="https://join.skype.com/juIm8eifBpzT">
                <i class="ace-icon fa fa-skype fa-2x orange bigger-150"></i>
              </a>
            </span>
          </div>
        </div>
      </div>

      <a href="#" id="btn-scroll-up" class="btn-scroll-up btn btn-sm btn-inverse">
        <i class="ace-icon fa fa-angle-double-up icon-only bigger-110"></i>
      </a>
    </div><!-- /.main-container -->

    <!-- basic scripts -->

    <!--[if !IE]> -->
    <script src="<?php echo base_url();?>assets/js/jquery-2.1.4.min.js"></script>

    <!-- <![endif]-->

    <!--[if IE]>
<script src="assets/js/jquery-1.11.3.min.js"></script>
<![endif]-->
    <script type="text/javascript">
      if('ontouchstart' in document.documentElement) document.write("<script src='assets/js/jquery.mobile.custom.min.js'>"+"<"+"/script>");
    </script>
    <script src="<?php echo base_url();?>assets/js/bootstrap.min.js"></script>

    <!-- page specific plugin scripts -->

    <!--[if lte IE 8]>
      <script src="assets/js/excanvas.min.js"></script>
    <![endif]-->
	<script type="text/javascript" charset="utf8" src="//cdn.datatables.net/1.10.15/js/jquery.dataTables.js"></script>
    <script src="<?php echo base_url();?>assets/js/jquery-ui.custom.min.js"></script>
    <script src="<?php echo base_url();?>assets/js/jquery.ui.touch-punch.min.js"></script>
    <script src="<?php echo base_url();?>assets/js/jquery.easypiechart.min.js"></script>
    <script src="<?php echo base_url();?>assets/js/jquery.sparkline.index.min.js"></script>
    <script src="<?php echo base_url();?>assets/js/jquery.flot.min.js"></script>
    <script src="<?php echo base_url();?>assets/js/jquery.flot.pie.min.js"></script>
    <script src="<?php echo base_url();?>assets/js/jquery.flot.resize.min.js"></script>
    <!-- ace scripts -->
    <script src="<?php echo base_url();?>assets/js/ace-elements.min.js"></script>
    <script src="<?php echo base_url();?>assets/js/ace.min.js"></script>
	<script src="<?php echo base_url();?>js/ser-time.js"></script>
  <script src="<?php echo base_url();?>js/marquee.js"></script>
  <script src="//ajax.googleapis.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js"></script>
   <!-- inline scripts related to this page -->
    <script type="text/javascript">
      var global_base_url = "<?php echo site_url('/') ?>";
      var sideBar = false;
      jQuery(function($) {
        createMarquee();



        $("#ace-settings-compact").trigger('click');
        $('#ace-settings-breadcrumbs').trigger('click');
        setTimeout(function() {
          $('#sidebar').removeClass('menu-min');
        }, 1000)
        /*if($('#sidebar').hasClass('menu-min')){
          $('#sidebar').removeClass('menu-min');
        }*/
        $('.sidebar-toggle').on('click', function(e) {
          e.preventDefault();
          $("#ace-settings-compact").trigger('click');
          //if(sideBar){
            //sideBar = true;
            /*if($('#sidebar').hasClass('compact')){
              $('#sidebar').removeClass('compact');
            }
            else
              $('#sidebar').addClass('compact');*/
            
            if($('#sidebar').hasClass('menu-min')){
              $('#sidebar').removeClass('menu-min');
            }

          //}
          //else{
            /*sideBar = false;
            if(!$('#sidebar').hasClass('compact')){
              $('#sidebar').addClass('compact');
            }*/
          //}
        })
        <?php if($class == 'dashboard'):?>
        $('.easy-pie-chart.percentage').each(function(){
          var $box = $(this).closest('.infobox');
          var barColor = $(this).data('color') || (!$box.hasClass('infobox-dark') ? $box.css('color') : 'rgba(255,255,255,0.95)');
          var trackColor = barColor == 'rgba(255,255,255,0.95)' ? 'rgba(255,255,255,0.25)' : '#E2E2E2';
          var size = parseInt($(this).data('size')) || 50;
          $(this).easyPieChart({
            barColor: barColor,
            trackColor: trackColor,
            scaleColor: false,
            lineCap: 'butt',
            lineWidth: parseInt(size/10),
            animate: ace.vars['old_ie'] ? false : 1000,
            size: size
          });
        })
      
        $('.sparkline').each(function(){
          var $box = $(this).closest('.infobox');
          var barColor = !$box.hasClass('infobox-dark') ? $box.css('color') : '#FFF';
          $(this).sparkline('html',
                   {
                    tagValuesAttribute:'data-values',
                    type: 'bar',
                    barColor: barColor ,
                    chartRangeMin:$(this).data('min') || 0
                   });
        });
      
      
        //flot chart resize plugin, somehow manipulates default browser resize event to optimize it!
        //but sometimes it brings up errors with normal resize event handlers
        $.resize.throttleWindow = false;
      
        var placeholder = $('#piechart-placeholder').css({'width':'90%' , 'min-height':'177px'});
        var data = [
        { label: "social networks",  data: 38.7, color: "#68BC31"},
        { label: "search engines",  data: 24.5, color: "#2091CF"},
        { label: "ad campaigns",  data: 8.2, color: "#AF4E96"},
        { label: "direct traffic",  data: 18.6, color: "#DA5430"},
        { label: "other",  data: 10, color: "#FEE074"}
        ]
        function drawPieChart(placeholder, data, position) {
          $.plot(placeholder, data, {
          series: {
            pie: {
              show: true,
              tilt:0.8,
              highlight: {
                opacity: 0.25
              },
              stroke: {
                color: '#fff',
                width: 2
              },
              startAngle: 2
            }
          },
          legend: {
            show: true,
            position: position || "ne", 
            labelBoxBorderColor: null,
            margin:[-30,15]
          }
          ,
          grid: {
            hoverable: true,
            clickable: true
          }
         })
       }
       //drawPieChart(placeholder, data);
      
       /**
       we saved the drawing function and the data to redraw with different position later when switching to RTL mode dynamically
       so that's not needed actually.
       */
       placeholder.data('chart', data);
       placeholder.data('draw', drawPieChart);
      
      
        //pie chart tooltip example
        var $tooltip = $("<div class='tooltip top in'><div class='tooltip-inner'></div></div>").hide().appendTo('body');
        var previousPoint = null;
      
        placeholder.on('plothover', function (event, pos, item) {
        if(item) {
          if (previousPoint != item.seriesIndex) {
            previousPoint = item.seriesIndex;
            var tip = item.series['label'] + " : " + item.series['percent']+'%';
            $tooltip.show().children(0).text(tip);
          }
          $tooltip.css({top:pos.pageY + 10, left:pos.pageX + 10});
        } else {
          $tooltip.hide();
          previousPoint = null;
        }
        
       });
      
        /////////////////////////////////////
        $(document).one('ajaxloadstart.page', function(e) {
          $tooltip.remove();
        });
      
      
      
      
        var d1 = [];
        for (var i = 0; i < Math.PI * 2; i += 0.5) {
          d1.push([i, Math.sin(i)]);
        }
      
        var d2 = [];
        for (var i = 0; i < Math.PI * 2; i += 0.5) {
          d2.push([i, Math.cos(i)]);
        }
      
        var d3 = [];
        for (var i = 0; i < Math.PI * 2; i += 0.2) {
          d3.push([i, Math.tan(i)]);
        }
        
      
        var sales_charts = $('#sales-charts').css({'width':'100%' , 'height':'220px'});
        $.plot("#sales-charts", [
          //{ label: "Domains", data: d1 },
          { label: "Help Offered", data: d2 },
          /*{ label: "Services", data: d3 }*/
        ], {
          hoverable: true,
          shadowSize: 0,
          series: {
            lines: { show: true },
            points: { show: true }
          },
          xaxis: {
            tickLength: 0
          },
          yaxis: {
            ticks: 10,
            min: -2,
            max: 2,
            tickDecimals: 3
          },
          grid: {
            backgroundColor: { colors: [ "#fff", "#fff" ] },
            borderWidth: 1,
            borderColor:'#555'
          }
        });

        var sales_charts = $('#sales-charts1').css({'width':'100%' , 'height':'220px'});
        $.plot("#sales-charts1", [
          { label: "Help Received", data: d1 },
          /*{ label: "Hosting", data: d2 },
          { label: "Services", data: d3 }*/
        ], {
          hoverable: true,
          shadowSize: 0,
          color:'#f00',
          series: {
            lines: { show: true },
            points: { show: true }
          },
          xaxis: {
            tickLength: 0
          },
          yaxis: {
            ticks: 10,
            min: -2,
            max: 2,
            tickDecimals: 3
          },
          grid: {
            backgroundColor: { colors: [ "#fff", "#fff" ] },
            borderWidth: 1,
            borderColor:'#555'
          }
        });
      <?php endif;?>
      
        $('#recent-box [data-rel="tooltip"]').tooltip({placement: tooltip_placement});
        function tooltip_placement(context, source) {
          var $source = $(source);
          var $parent = $source.closest('.tab-content')
          var off1 = $parent.offset();
          var w1 = $parent.width();
      
          var off2 = $source.offset();
          //var w2 = $source.width();
      
          if( parseInt(off2.left) < parseInt(off1.left) + parseInt(w1 / 2) ) return 'right';
          return 'left';
        }
      
      
        $('.dialogs').ace_scroll({
          size: 300
          });
        $('.comments').ace_scroll({
          size: 290
          });
        
        //Android's default browser somehow is confused when tapping on label which will lead to dragging the task
        //so disable dragging when clicking on label
        var agent = navigator.userAgent.toLowerCase();
        if(ace.vars['touch'] && ace.vars['android']) {
          $('#tasks').on('touchstart', function(e){
          var li = $(e.target).closest('#tasks li');
          if(li.length == 0)return;
          var label = li.find('label.inline').get(0);
          if(label == e.target || $.contains(label, e.target)) e.stopImmediatePropagation() ;
          });
        }
      
        /*$('#tasks').sortable({
          opacity:0.8,
          revert:true,
          forceHelperSize:true,
          placeholder: 'draggable-placeholder',
          forcePlaceholderSize:true,
          tolerance:'pointer',
          stop: function( event, ui ) {
            //just for Chrome!!!! so that dropdowns on items don't appear below other items after being moved
            $(ui.item).css('z-index', 'auto');
          }
          }
        );
        $('#tasks').disableSelection();
        $('#tasks input:checkbox').removeAttr('checked').on('click', function(){
          if(this.checked) $(this).closest('li').addClass('selected');
          else $(this).closest('li').removeClass('selected');
        });*/
      
      
        //show the dropdowns on top or bottom depending on window height and menu position
        $('#task-tab .dropdown-hover').on('mouseenter', function(e) {
          var offset = $(this).offset();
      
          var $w = $(window)
          if (offset.top > $w.scrollTop() + $w.innerHeight() - 100) 
            $(this).addClass('dropup');
          else $(this).removeClass('dropup');
        });
      
      })
    </script>
    <script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/590e440e64f23d19a89b1131/default';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
  </body>
</html>