
<?php
use App\Http\Controllers\StaticController;
use App\Models\Menu;
// $data = Menu::with(['submenu'=>function($q){
// $q->orderby('submenu_order','ASC');
// }])->where('status','ACTIVE')->orderby('menu_order','ASC')->get();

$menu = StaticController::fetch_all_menu();

?>
<script defer src="https://use.fontawesome.com/releases/v5.0.6/js/all.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Pangolin&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@700&display=swap" rel="stylesheet">

<link href="//g.alicdn.com/hmod/??wb-alicloud-homepage-products__0-0-78/0.0.18/index-pc.css,wb-alicloud-homepage-trial__0-0-17/0.0.3/index-pc.css,alicloud-homon-nav/0.0.191/index-pc.css" rel="stylesheet">
<header class="navbar navbar-inverse alicloud-header" role="navigation">
   <div class="alicloud-header-top">
      <div class="container">
         <div class="navbar-header">
            <a href="/"  class="navbar-brand"><img alt="VNET Logo" src="{{asset('web/vnet/images/logo.png')}}"  width="100px"></a>
            <ul class="nav navbar-nav pull-right alicloud-nav-right " data-toggle="navBar">
               <li>
                  <a href="callto:+919313001199" class="content">
                    Sales 
                     <br>
                    93 1300 1199
                  </a>
               </li>
               <li >
                  <a href="#" class="content">Support <br> 63 7418 0749</a>
               </li>

               <!-- <li id="search-form" class="header-search">
                  <form class="search-form-content" action="/s" role="search">
                     <input id="search-input" type="search" placeholder="Search" class="search-form-input" name="k" autocomplete="off" title="">
                  </form>
                   
                  </a>
               
               </li> -->
               <li>
                  <div class="search serch-box">
                     <input  class="search-txt" type="text" name="" placeholder="Type to search">
                     
                     <a class="search-btn" href="#" >
                        <i class="fas fa-search"></i>
                     </a>
                    
                
                 
                    </div>
               </li>
         
               <li class="cart dropdown">
                  <a href="#" class="cart-label ">
                     <span >Client Area<i class="mi-caret-down-fill" ></i></span></a>
                  <div class="hover-dropdown-menu">
                     <div class="dropdown-50">
                        <ul>
                           <li><a href="#">Manage Your Services</a></li>
                           <li><a href="#">Deals & Offers</a></li>
                           <li><a href="#">Raise a Support Ticket</a></li>
                           <li><a href="#">Contact Us Page</a></li>
                           <div class="btn-div">
                           <div class="d-flex justify-content-between mb-2">
                           <a href="https://clientarea.vnetindia.com"><button type="button" class="btn btn-green btn-design w-100">Login</button></a>
                            <a href="https://clientareas.vnetindia.com/client/register"><button type="button" class="btn btn-orange btn-design w-100">Register</button></a>
                           </div>
                            <a href="https://clientareas.vnetindia.com/client/forgot-password"><button type="button" class="btn btn-yellow btn-design w-100">Forget Password</button></a>
                           </div>
                     </ul>
                     </div>
                     <div class="dropdown-50">
                        <img src="{{asset('web/home/images/banner-img.png')}}" alt="default-slider" width="230px">
                     </div>
       
               </div>
               </li>
               <li class=" dropdown">
                  <a href="#" target="_self" class="test">
                     24*7 Support <i class="mi-caret-down-fill" ></i>
                     <div class="hover-dropdown-menu hover-dropdown-menu2">
                           <ul>
                              <li><a href="#">Email Support </a>
                                    <div class="box">
                                       <div class="icon">
                                          <div class="image"><i class="fa fa-envelope-o"></i></div>
                                          <div class="info">
                                             <h3 class="title">Email Support</h3>
                                             <p>
                                                <small>Mail us at below email ids, if you are not our register customer. </small>
                                             
                                             </p>
                                             
                                             <div class="more">
                                                <a href="mailto:support@vnetindia.com">Support : support@vnetindia.com</a>
                                                <a href="mailto:billing@vnetindia.com">Billing : billing@vnetindia.com</a>
                                                <a href="mailto:sales@vnetindia.com">Sales: sales@vnetindia.com</a>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                              </li>
                              <li><a href="#">Phone Support</a>
                                 <div class="box">
                                    <div class="icon">
                                       <div class="image"><i class="fa fa-phone"></i>
                                       </div>
                                       <div class="info">
                                          <h3 class="title">Phone Support</h3>
                                          <p>
                                             <small>Call us at below number 24x7, for support keep your ticket number  handy.
                                                </small>
                                          
                                          </p>
                                          
                                          <div class="more">
                                             <a href="callto:+916374180749">Support : +91 6374 180 749</a>
                                             <a href="callto:+916374180749">Billing : +91 93 1311 0099</a>
                                             <a href="mailto:+918056771199">Sales: +91 93 1300  1199</a>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </li>
                              <li><a href="#">Live Chat</a>
                                 <div class="box">
                                    <div class="icon">
                                       <div class="image"><i class="fa fa-comments-o" ></i></div>
                                       <div class="info">
                                          <h3 class="title">Live Chat</h3>
                                          <p>
                                             <small>Chat with our sales/support/billing team. Support are available  24x7.</small>
                                          
                                          </p>
                                          
                                          <div class="more">
                                             <button type="button" class="btn  Live-Chat-btn"> Start Live Chat</button>
                                       
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </li>
                              <li><a href="#">Submit a Ticket</a>
                                 <div class="box">
                                    <div class="icon">
                                       <div class="image"><i class="fa fa-ticket"></i></div>
                                       <div class="info">
                                          <h3 class="title">Submit a Ticket</h3>
                                          <p>
                                             <small>The fastest way to resolve your issue submit ticket from client  area.</small>
                                          
                                          </p>
                                          <div class="more">
                                             <button type="button" class="btn  Live-Chat-btn"> Submit A Ticket</button>
                                       
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </li>
                              <li><a href="#">Whatsapp Support</a>
                                 <div class="box">
                                    <div class="icon">
                                       <div class="image"><i class="fa fa-whatsapp"></i></div>
                                       <div class="info">
                                          <h3 class="title">Whatsapp Support</h3>
                                          <p>
                                             <small>Message us at our whatsapp number, by clicking the button below, we're  happy to help 24x7.</small>
                                          
                                          </p>
                                          
                                          <div class="more">
                                             <button type="button" class="btn  Live-Chat-btn">Click here to Start</button>
                                       
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </li>
                        </ul>
                     </div>
                  </a>
               </li>
  
               <li>
                  <a href="#" class="content">
                     Live Chat
                  </a>
               </li>
            </ul>
         </div>
      </div>
   </div>
   <div class="alicloud-header-navs">
      <div class="container">
         <div data-toggle="navBar">
            <div class="scroll">
               <ul class="nav navbar-nav alicloud-nav-list">
                  <li class="dropdown" >
                     <a href="javascript:;" class="normal-cursor">Why Us<span class="k-iconfont icon-xiajiantou default-status"></span></a>
                          <div class="hover-dropdown-menu hover-dropdown-Why-Us">
                              <ul>
                                 <li><a href="#">About Us </a>
                                  
                                 </li>
                                 <li><a href="#">Legal Info </a>
                                  
                                 </li>
                                 <li><a href="#">Blog</a>
                                   
                                 </li>
                                 <li><a href="#">FAQ</a>
                                
                                 </li>
                                
                           </ul>
                        </div>
                  </li>
                 
                  <li  class="dropdown">
                     <a href="javascript:;">Products<span class="k-iconfont icon-xiajiantou default-status"></span></a>
                        <div class="hover-dropdown-menu hover-dropdown-menu2 hover-dropdown-menu3">
                           <ul> 
                              @foreach($menu as $item)
                              <?php $menu_name = $item->menu_fname.$item->menu_lname?>
                                  <li><a href="#">{{$item->menu_fname}} {{$item->menu_lname}} <i class="fa fa-angle-right"></i></a>
      
                                    <div class="box domain-box ">
                                       <div class="hover-dropdown-menu  hover-sub-dropdown-menu">
                                          <ul>

                                              @foreach ($item->submenu as $row)
                                                <li><a href="{{url(strtolower($row->slug))}}">{{$row->submenu}} </a>                                           
                                                </li>
                                             @endforeach

                                        </ul>
                                        </div>
                                    </div>
                            
                                     
                               </li>
                                @endforeach
                                 
                         </ul>
                         </div>
                 
                  </li>
              
                  
                  <li >
                     <a href="#" > Partners </a>
                  </li>
               
                  <li >
                     <a href="#" > Resellers </a>
                  </li>
                  <li >
                     <a href="#" >  Afiiliate </a>
                  </li>
                  <li >
                     <a href="#" >  Refer & Earn  </a>
                  </li>
                                   
                  <li >
                     <a href="#" > Contact Us </a>
                  </li>
               
               </ul>
            </div>
       
          
         </div>
      </div>
   </div>
</header>

