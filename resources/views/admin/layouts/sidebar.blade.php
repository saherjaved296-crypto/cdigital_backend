 <!-- ========== Left Sidebar Start ========== -->
 <div class="left side-menu">
     <button
         type="button"
         class="button-menu-mobile button-menu-mobile-topbar open-left waves-effect">
         <i class="ion-close"></i></button><!-- LOGO -->
     <div class="topbar-left">
         <div class="text-center">
             <!--<a href="index.html" class="logo"><i class="mdi mdi-assistant"></i>Zoter</a>-->
             <a href="/" class="logo text-white fs-2" style="font-size:36px">
                CD ACCOUNT
             </a>
         </div>
     </div>
     <div class="sidebar-inner niceScrollleft">
         <div id="sidebar-menu">
             <ul>
                 <li class="menu-title">Main</li>
                 <li>
                     <a href="{{ route('dashboard') }}" class="waves-effect"><i class="mdi mdi-airplay"></i>
                         <span>Dashboard
                             <span
                                 class="badge badge-pill badge-primary float-right">7</span></span></a>
                 </li>
                 <li class="has_sub">
                     <a
                         href="javascript:void(0);"
                         class="waves-effect"><i class="mdi mdi-layers"></i>
                         <span>Administration </span><span class="float-right"><i
                                 class="mdi mdi-chevron-right"></i></span></a>
                     <ul class="list-unstyled">
                       
                         <li>
                             <a href="{{ route('customer.index') }}">Customer</a>
                         </li>
                         <li>
                             <a href="{{ route('vendor.index') }}">Vendor</a>
                         </li>
                         {{-- <li>
                             <a href="#">Days</a>
                         </li> --}}
                         <li>
                             <a href="{{ route('chart-of-accounts.index') }}">Chart Of Accounts</a>
                         </li>
                         <li>
                             <a href="#">Group Accounts</a>
                         </li>
                         <hr>
                         <li>
                             <a href="{{ route('budget.index') }}">Budget</a>
                         </li>
                         <li>
                             <a href="{{ route('bank-reconcilation.index') }}">Bank Reconcilation Payment</a>
                         </li>
                         <li>
                             <a href="#">Budget Reconcilation Receipt</a>
                         </li>
                         <li>
                             <a href="#">User Transaction Logs</a>
                         </li>
                         {{-- <li>
                             <a href="#">Voucher Deletion Logs</a>
                         </li> --}}

                     </ul>
                 </li>

                 <li class="has_sub">
                     <a
                         href="javascript:void(0);"
                         class="waves-effect"><i class="mdi mdi-layers"></i>
                         <span>Purchases </span><span class="float-right"><i
                                 class="mdi mdi-chevron-right"></i></span></a>
                     <ul class="list-unstyled">
                         <li>
                             <a href="#">Purchase Voucher</a>
                         </li>
                         <li>
                             <a href="#">Vendor Reports</a>
                         </li>
                         <li>
                             <a href="#">Batch Print Vps</a>
                         </li>
                         <li>
                             <a href="#">Payable Ledger Reports</a>
                         </li>
                         <li>
                             <a href="#">Unposted Purchase Voucher</a>
                         </li>
                         <li>
                             <a href="#">Purchase Joirnale</a>
                         </li>



                     </ul>
                 </li>

                 <li class="has_sub">
                     <a
                         href="javascript:void(0);"
                         class="waves-effect"><i class="mdi mdi-layers"></i>
                         <span>Payments </span><span class="float-right"><i
                                 class="mdi mdi-chevron-right"></i></span></a>
                     <ul class="list-unstyled">
                         <li>
                             <a href="#">Other Payment</a>
                         </li>
                         <li>
                             <a href="#">Vendor Payment</a>
                         </li>
                         <li>
                             <a href="#">Vendor Debit Note</a>
                         </li>
                         <li>
                             <a href="#">Refund Payments</a>
                         </li>
                         <li>
                             <a href="#">Tax Payments</a>
                         </li>
                         <li>
                             <a href="#">Bank Transfer VOucher</a>
                         </li>
                         <li>
                             <a href="#">EPF/Load Payment Voucher</a>
                         </li>
                         <li>
                             <a href="#">Salary Incerment Payment</a>
                         </li>
                         <hr>
                         {{-- <li>
                             <a href="#">Payment Reports</a>
                         </li> --}}
                         <li>
                             <a href="#">Tax Payment Journal</a>
                         </li>
                         <li>
                             <a href="#">Payment Journal</a>
                         </li>

                     </ul>
                 </li>

                 <li class="has_sub">
                     <a
                         href="javascript:void(0);"
                         class="waves-effect"><i class="mdi mdi-layers"></i>
                         <span>Sales </span><span class="float-right"><i
                                 class="mdi mdi-chevron-right"></i></span></a>
                     <ul class="list-unstyled">
                         <li>
                             <a href="#">Sale Invoice</a>
                         </li>
                         <li>
                             <a href="#">Credit Note</a>
                         </li>
                         <li>
                             <a href="#">Customer Reports</a>
                         </li>
                         <li>
                             <a href="#">Receivable Ledger Reports</a>
                         </li>
                         <li>
                             <a href="#">Unposted Sales Invoice</a>
                         </li>
                         <li>
                             <a href="#">Sale Journal</a>
                         </li>
                         <li>
                             <a href="#">Credit Note Journal</a>
                         </li>

                     </ul>
                 </li>



                 <li class="has_sub">
                     <a
                         href="javascript:void(0);"
                         class="waves-effect"><i class="mdi mdi-layers"></i>
                         <span>FC </span><span class="float-right"><i
                                 class="mdi mdi-chevron-right"></i></span></a>
                     <ul class="list-unstyled">
                         <li>
                             <a href="#">FC Sale Invoice</a>
                         </li>
                         <li>
                             <a href="#">FC Customer Receipt</a>
                         </li>
                         <li>
                             <a href="#">FC Trial Balance</a>
                         </li>
                         <li>
                             <a href="#">Extensions</a>
                         </li>

                     </ul>
                 </li>



                 <li class="has_sub">
                     <a
                         href="javascript:void(0);"
                         class="waves-effect"><i class="mdi mdi-layers"></i>
                         <span>G.L </span><span class="float-right"><i
                                 class="mdi mdi-chevron-right"></i></span></a>
                     <ul class="list-unstyled">
                         <li>
                             <a href="#">Journal Voucher Chief</a>
                         </li>
                         <li>
                             <a href="#">Journal Voucher</a>
                         </li>
                         <li>
                             <a href="#">JV Recuring Entries</a>
                         </li>
                         <li>
                             <a href="#">Accounts Reports</a>
                         </li>
                         <li>
                             <a href="#">Unposted Journal Voucher</a>
                         </li>
                         <li>
                             <a href="#">Auto JVs Report</a>
                         </li>

                     </ul>
                 </li>



                 <li class="has_sub">
                     <a
                         href="javascript:void(0);"
                         class="waves-effect"><i class="mdi mdi-layers"></i>
                         <span>Petty Cash</span><span class="float-right"><i
                                 class="mdi mdi-chevron-right"></i></span></a>
                     <ul class="list-unstyled">
                         <li>
                             <a href="#">Petty Cash Register</a>
                         </li>
                         <li>
                             <a href="#">Imprest</a>
                         </li>
                         <li>
                             <a href="#">Imprest Reports</a>
                         </li>
                         <li>
                             <a href="#">I.O.U Reports</a>
                         </li>
                         <li>
                             <a href="#">Petty Cash Reports</a>
                         </li>

                     </ul>
                 </li>


                 <li class="has_sub">
                     <a
                         href="javascript:void(0);"
                         class="waves-effect"><i class="mdi mdi-layers"></i>
                         <span>Financial Reports</span><span class="float-right"><i
                                 class="mdi mdi-chevron-right"></i></span></a>
                     <ul class="list-unstyled">
                         <li>
                             <a href="#">FC Sale Invoice</a>
                         </li>
                         <li>
                             <a href="#">FC Customer Receipt</a>
                         </li>
                         <li>
                             <a href="#">FC Trial Balance</a>
                         </li>
                         <li>
                             <a href="#">Extensions</a>
                         </li>
                         <li>
                             <a href="#">Unposted Sales Invoice</a>
                         </li>
                         <li>
                             <a href="#">Sale Journal</a>
                         </li>
                         <li>
                             <a href="#">Credit Note Journal</a>
                         </li>

                     </ul>

                    

                     
                 <li class="has_sub">
                     <a
                         href="javascript:void(0);"
                         class="waves-effect"><i class="mdi mdi-account-key"></i>
                         <span>User & Roles</span><span class="float-right"><i
                                 class="mdi mdi-chevron-right"></i></span></a>
                     <ul class="list-unstyled">
                         <li>
                             <a href="{{ route('users.index') }}">Users</a>
                         </li>
                         <li>
                             <a href="{{ route('role.index') }}">Roles</a>
                         </li>
                         <li>
                             <a href="{{ route('module.index') }}">Permissions</a>
                         </li>
                         <li>
                             <a href="{{ route('company.index') }}">Company</a>
                         </li>
                       
                        
                     </ul>
                 </li>
                 <li class="has_sub">
                     <a
                         href="javascript:void(0);"
                         class="waves-effect"><i class="mdi mdi-settings"></i>
                         <span>Settings</span><span class="float-right"><i
                                 class="mdi mdi-chevron-right"></i></span></a>
                     <ul class="list-unstyled">
                         <li><a href="{{ route('settings.index') }}">General Setting</a></li>
                         <li>
                             <a href="{{ route('type.index') }}">TYPE</a>
                         </li>
                        
                     </ul>
                 </li>

                 
             </ul>
         </div>
         <div class="clearfix"></div>
     </div>
     <!-- end sidebarinner -->
 </div>