<style>
    .glyphicon-arrow-right:before {
        content: "\e092";
        font-family: 'Glyphicons Halflings';
        font-size: 14px;
    }

    .nav-list .menu-toggle.active .glyphicon-arrow-right:before {
        color: #ff0000;
    }

    .d-block {
        display: block !important;
    }

    .color {
        color: #E8B10D !important;
    }

    /* .sidebar{
        position: relative !important;
    } */
</style>

<div class="main-container container">
    <div id="sidebar" class="sidebar sidebar-fixed col-lg-2 visible-lg">

        <ul class="nav nav-list">

            <li class="">
                <a class="menu-toggle" href="#">
                    <i class="glyphicon glyphicon-edit"></i>
                    <span class="menu-text">Page List</span>
                </a>

                <ul class="submenu">
                    <li>
                        <div id="browser">
                            <ul>
                                <li id="documents" class="folder"><ins class="jstree-icon">&nbsp;</ins><a
                                        href=""><ins
                                            style="background:url(/public/media/icons/folder.gif) no-repeat scroll 0 0;"
                                            class="jstree-icon">&nbsp;</ins>Website</a>
                                    <ul>

                                        @foreach ($filesWithParents['root'] as $file)
                                            <li id="document_137" class="default"><a id="137"
                                                    href="{{route('pages.edit',['name' => $file])}}"><ins
                                                        style="background:url(/public/media/icons/image.png) no-repeat scroll 0 0;"
                                                        class="jstree-icon">&nbsp;</ins>{{ $file }}</a></li>
                                        @endforeach
                                    </ul>
                                    {{-- <ul>

                                        <li id="document_137" class="default"><a id="137" href="/admin/content/document/edit/137"><ins style="background:url(/public/media/icons/image.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Private Job cancellation</a></li>
                                        <li id="document_135" class="default"><a id="135" href="/admin/content/document/edit/135"><ins style="background:url(/public/media/icons/image.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Thank You</a></li>
                                        <li id="document_1" class="folder"><ins class="jstree-icon">&nbsp;</ins><a id="1" href="/admin/content/document/edit/1"><ins style="background:url(/public/media/icons/home.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Home</a>
                                            <ul>
                                                <li id="document_138" class="default"><a id="138" href="/admin/content/document/edit/138"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Accountancy</a></li>
                                                <li id="document_19" class="default"><a id="19" href="/admin/content/document/edit/19"><ins style="background:url(/public/media/icons/file.gif) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Optician</a></li>
                                            </ul>
                                        </li>
                                        <li id="document_2" class="default"><a id="2" href="/admin/content/document/edit/2"><ins style="background:url(/public/media/icons/pen-green.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>About Us</a></li>
                                        <li id="document_3" class="default"><a id="3" href="/admin/content/document/edit/3"><ins style="background:url(/public/media/icons/letter-blue.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Contact Us</a></li>
                                        <li id="document_4" class="folder"><ins class="jstree-icon">&nbsp;</ins><a id="4" href="/admin/content/document/edit/4"><ins style="background:url(/public/media/icons/write.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Blog</a>
                                            <ul>
                                                <li id="document_5" class="folder"><ins class="jstree-icon">&nbsp;</ins><a id="5" href="/admin/content/document/edit/5"><ins style="background:url(/public/media/icons/folder.gif) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Recent Posts</a>
                                                    <ul>
                                                        <li id="document_76" class="default"><a id="76" href="/admin/content/document/edit/76"><ins style="background:url(/public/media/icons/file.gif) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>The IT factor</a></li>
                                                        <li id="document_7" class="default"><a id="7" href="/admin/content/document/edit/7"><ins style="background:url(/public/media/icons/file.gif) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Losing more than sight</a></li>
                                                        <li id="document_77" class="default"><a id="77" href="/admin/content/document/edit/77"><ins style="background:url(/public/media/icons/file.gif) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Innovation Game</a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                        <li id="document_23" class="folder"><ins class="jstree-icon">&nbsp;</ins><a id="23" href="/admin/content/document/edit/23"><ins style="background:url(/public/media/icons/write.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Package</a>
                                            <ul>
                                                <li id="document_25" class="default"><a id="25" href="/admin/content/document/edit/25"><ins style="background:url(/public/media/icons/file.gif) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Bronze</a></li>
                                                <li id="document_26" class="default"><a id="26" href="/admin/content/document/edit/26"><ins style="background:url(/public/media/icons/file.gif) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Silver</a></li>
                                                <li id="document_27" class="default"><a id="27" href="/admin/content/document/edit/27"><ins style="background:url(/public/media/icons/file.gif) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Gold</a></li>
                                            </ul>
                                        </li>
                                        <li id="document_37" class="default"><a id="37" href="/admin/content/document/edit/37"><ins style="background:url(/public/media/icons/image.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Benefits</a></li>
                                        <li id="document_87" class="default"><a id="87" href="/admin/content/document/edit/87"><ins style="background:url(/public/media/icons/image.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>How to answer these questions Locum</a></li>
                                        <li id="document_86" class="default"><a id="86" href="/admin/content/document/edit/86"><ins style="background:url(/public/media/icons/image.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>How to answer qus for emp</a></li>
                                        <li id="document_79" class="default"><a id="79" href="/admin/content/document/edit/79"><ins style="background:url(/public/media/icons/image.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Finance Page</a></li>
                                        <li id="document_82" class="default"><a id="82" href="/admin/content/document/edit/82"><ins style="background:url(/public/media/icons/image.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>For Locums</a></li>
                                        <li id="document_83" class="default"><a id="83" href="/admin/content/document/edit/83"><ins style="background:url(/public/media/icons/image.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>For Employers</a></li>
                                        <li id="document_30" class="default"><a id="30" href="/admin/content/document/edit/30"><ins style="background:url(/public/media/icons/image.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Term & Condition</a></li>
                                        <li id="document_29" class="default"><a id="29" href="/admin/content/document/edit/29"><ins style="background:url(/public/media/icons/image.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Privacy Policy</a></li>
                                        <li id="document_11" class="default"><a id="11" href="/admin/content/document/edit/11"><ins style="background:url(/public/media/icons/image.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Job</a></li>
                                        <li id="document_13" class="default"><a id="13" href="/admin/content/document/edit/13"><ins style="background:url(/public/media/icons/image.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Candidates</a></li>
                                        <li id="document_130" class="default"><a id="130" href="/admin/content/document/edit/130"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Bank Details</a></li>
                                        <li id="document_126" class="default"><a id="126" href="/admin/content/document/edit/126"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Weekly report</a></li>
                                        <li id="document_129" class="default"><a id="129" href="/admin/content/document/edit/129"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Maps</a></li>
                                        <li id="document_123" class="default"><a id="123" href="/admin/content/document/edit/123"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>How to use the finance module freelancer</a></li>
                                        <li id="document_124" class="default"><a id="124" href="/admin/content/document/edit/124"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>How to use job bookings Employer</a></li>
                                        <li id="document_122" class="default"><a id="122" href="/admin/content/document/edit/122"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>How to use job bookings freelancer</a></li>
                                        <li id="document_125" class="default"><a id="125" href="/admin/content/document/edit/125"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>How to use the finance module employer</a></li>
                                        <li id="document_119" class="default"><a id="119" href="/admin/content/document/edit/119"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Industry news</a></li>
                                        <li id="document_118" class="default"><a id="118" href="/admin/content/document/edit/118"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Request Handler</a></li>
                                        <li id="document_116" class="default"><a id="116" href="/admin/content/document/edit/116"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Feedback Report</a></li>
                                        <li id="document_115" class="default"><a id="115" href="/admin/content/document/edit/115"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Employer Guest Profile</a></li>
                                        <li id="document_114" class="default"><a id="114" href="/admin/content/document/edit/114"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Show Transactions</a></li>
                                        <li id="document_113" class="default"><a id="113" href="/admin/content/document/edit/113"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>onday arrival for sms</a></li>
                                        <li id="document_92" class="default"><a id="92" href="/admin/content/document/edit/92"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Finance Detail</a></li>
                                        <li id="document_93" class="default"><a id="93" href="/admin/content/document/edit/93"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Add Income</a></li>
                                        <li id="document_94" class="default"><a id="94" href="/admin/content/document/edit/94"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Add Expense</a></li>
                                        <li id="document_95" class="default"><a id="95" href="/admin/content/document/edit/95"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Manage Supplier</a></li>
                                        <li id="document_96" class="default"><a id="96" href="/admin/content/document/edit/96"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Cash Movement Report</a></li>
                                        <li id="document_97" class="default"><a id="97" href="/admin/content/document/edit/97"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Open invoices</a></li>
                                        <li id="document_98" class="default"><a id="98" href="/admin/content/document/edit/98"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Income Filter</a></li>
                                        <li id="document_99" class="default"><a id="99" href="/admin/content/document/edit/99"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>All Transaction</a></li>
                                        <li id="document_100" class="default"><a id="100" href="/admin/content/document/edit/100"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Expenses Type Filter</a></li>
                                        <li id="document_101" class="default"><a id="101" href="/admin/content/document/edit/101"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Supplier List</a></li>
                                        <li id="document_102" class="default"><a id="102" href="/admin/content/document/edit/102"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Net Income</a></li>
                                        <li id="document_103" class="default"><a id="103" href="/admin/content/document/edit/103"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Net Expense</a></li>
                                        <li id="document_104" class="default"><a id="104" href="/admin/content/document/edit/104"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Weekly Transaction</a></li>
                                        <li id="document_106" class="default"><a id="106" href="/admin/content/document/edit/106"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Weekly Job</a></li>
                                        <li id="document_105" class="default"><a id="105" href="/admin/content/document/edit/105"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>income by area</a></li>
                                        <li id="document_107" class="default"><a id="107" href="/admin/content/document/edit/107"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>income by supplier</a></li>
                                        <li id="document_108" class="default"><a id="108" href="/admin/content/document/edit/108"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Invoice Page</a></li>
                                        <li id="document_109" class="default"><a id="109" href="/admin/content/document/edit/109"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Manage Emp Finance</a></li>
                                        <li id="document_110" class="default"><a id="110" href="/admin/content/document/edit/110"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Employer Finance</a></li>
                                        <li id="document_111" class="default"><a id="111" href="/admin/content/document/edit/111"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>help</a></li>
                                        <li id="document_112" class="default"><a id="112" href="/admin/content/document/edit/112"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Freelancer reports</a></li>
                                        <li id="document_90" class="default"><a id="90" href="/admin/content/document/edit/90"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Feedback Dispute</a></li>
                                        <li id="document_89" class="default"><a id="89" href="/admin/content/document/edit/89"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Expense Cost Form</a></li>
                                        <li id="document_88" class="default"><a id="88" href="/admin/content/document/edit/88"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Feedback Detail View</a></li>
                                        <li id="document_60" class="default"><a id="60" href="/admin/content/document/edit/60"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Change Password</a></li>
                                        <li id="document_75" class="default"><a id="75" href="/admin/content/document/edit/75"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Sitemap</a></li>
                                        <li id="document_50" class="default"><a id="50" href="/admin/content/document/edit/50"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Single Job page</a></li>
                                        <li id="document_84" class="default"><a id="84" href="/admin/content/document/edit/84"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Block User</a></li>
                                        <li id="document_74" class="default"><a id="74" href="/admin/content/document/edit/74"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Manage block freelancer</a></li>
                                        <li id="document_48" class="default"><a id="48" href="/admin/content/document/edit/48"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Build List</a></li>
                                        <li id="document_49" class="default"><a id="49" href="/admin/content/document/edit/49"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Build List aprroved</a></li>
                                        <li id="document_47" class="default"><a id="47" href="/admin/content/document/edit/47"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Accept Job</a></li>
                                        <li id="document_46" class="default"><a id="46" href="/admin/content/document/edit/46"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Freeze Job</a></li>
                                        <li id="document_33" class="folder"><ins class="jstree-icon">&nbsp;</ins><a id="33" href="/admin/content/document/edit/33"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>User Profile</a>
                                            <ul>
                                                <li id="document_68" class="folder"><ins class="jstree-icon">&nbsp;</ins><a id="68" href="/admin/content/document/edit/68"><ins style="background:url(/public/media/icons/folder.gif) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Employer News</a>
                                                    <ul>
                                                        <li id="document_71" class="default"><a id="71" href="/admin/content/document/edit/71"><ins style="background:url(/public/media/icons/file.gif) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>News3</a></li>
                                                        <li id="document_70" class="default"><a id="70" href="/admin/content/document/edit/70"><ins style="background:url(/public/media/icons/file.gif) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>News2</a></li>
                                                        <li id="document_69" class="default"><a id="69" href="/admin/content/document/edit/69"><ins style="background:url(/public/media/icons/file.gif) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>News1</a></li>
                                                    </ul>
                                                </li>
                                                <li id="document_66" class="folder"><ins class="jstree-icon">&nbsp;</ins><a id="66" href="/admin/content/document/edit/66"><ins style="background:url(/public/media/icons/folder.gif) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Freelancer News</a>
                                                    <ul>
                                                        <li id="document_73" class="default"><a id="73" href="/admin/content/document/edit/73"><ins style="background:url(/public/media/icons/file.gif) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>News3</a></li>
                                                        <li id="document_72" class="default"><a id="72" href="/admin/content/document/edit/72"><ins style="background:url(/public/media/icons/file.gif) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>News2</a></li>
                                                        <li id="document_67" class="default"><a id="67" href="/admin/content/document/edit/67"><ins style="background:url(/public/media/icons/file.gif) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>News1</a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                        <li id="document_31" class="default"><a id="31" href="/admin/content/document/edit/31"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>User Edit</a></li>
                                        <li id="document_59" class="default"><a id="59" href="/admin/content/document/edit/59"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Freelancer private job</a></li>
                                        <li id="document_58" class="default"><a id="58" href="/admin/content/document/edit/58"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Manage Store</a></li>
                                        <li id="document_53" class="default"><a id="53" href="/admin/content/document/edit/53"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>User Question</a></li>
                                        <li id="document_57" class="default"><a id="57" href="/admin/content/document/edit/57"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Guest Profile</a></li>
                                        <li id="document_55" class="default"><a id="55" href="/admin/content/document/edit/55"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Upgrade Package</a></li>
                                        <li id="document_56" class="default"><a id="56" href="/admin/content/document/edit/56"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Resend email verification</a></li>
                                        <li id="document_32" class="default"><a id="32" href="/admin/content/document/edit/32"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Login Form</a></li>
                                        <li id="document_15" class="default"><a id="15" href="/admin/content/document/edit/15"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Register</a></li>
                                        <li id="document_54" class="default"><a id="54" href="/admin/content/document/edit/54"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Feedback</a></li>
                                        <li id="document_16" class="default"><a id="16" href="/admin/content/document/edit/16"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Thank you</a></li>
                                        <li id="document_28" class="default"><a id="28" href="/admin/content/document/edit/28"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Ajax</a></li>
                                        <li id="document_34" class="default"><a id="34" href="/admin/content/document/edit/34"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Forgot password</a></li>
                                        <li id="document_35" class="default"><a id="35" href="/admin/content/document/edit/35"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Paypal Process</a></li>
                                        <li id="document_36" class="default"><a id="36" href="/admin/content/document/edit/36"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Reset password</a></li>
                                        <li id="document_41" class="default"><a id="41" href="/admin/content/document/edit/41"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Report</a></li>
                                        <li id="document_42" class="default"><a id="42" href="/admin/content/document/edit/42"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Email Activate</a></li>
                                        <li id="document_40" class="default"><a id="40" href="/admin/content/document/edit/40"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Paypal cancel </a></li>
                                        <li id="document_43" class="default"><a id="43" href="/admin/content/document/edit/43"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Post a job</a></li>
                                        <li id="document_44" class="default"><a id="44" href="/admin/content/document/edit/44"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>job Search</a></li>
                                        <li id="document_45" class="default"><a id="45" href="/admin/content/document/edit/45"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Job Listing</a></li>
                                        <li id="document_81" class="default"><a id="81" href="/admin/content/document/edit/81"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Cancel job</a></li>
                                        <li id="document_52" class="default"><a id="52" href="/admin/content/document/edit/52"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Attendance</a></li>
                                        <li id="document_80" class="default"><a id="80" href="/admin/content/document/edit/80"><ins style="background:url(/public/media/icons/box.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>test</a></li>
                                        <li id="document_51" class="default"><a id="51" href="/admin/content/document/edit/51"><ins style="background:url(/public/media/icons/trash.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Cron Job</a></li>
                                        <li id="document_127" class="default"><a id="127" href="/admin/content/document/edit/127"><ins style="background:url(/public/media/icons/configuration.png) no-repeat scroll 0 0;" class="jstree-icon">&nbsp;</ins>Mobile App Web Service</a></li>
                                    </ul> --}}
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </li>
            <li class="open">
                <a href="{{ route('admin.page.create') }}">
                    <i class="glyphicon glyphicon-log-in"></i>
                    <span class="menu-text">Create Page</span>
                </a>
            </li>


            <li class="{{ request()->routeIs('blog.index', 'industry.index') ? 'open active' : '' }}">
                <a class="menu-toggle" href="javascript:void(0)">
                    <i class="glyphicon glyphicon-cog"></i>
                    <span class="menu-text">Blog</span>
                    <span class="caret"></span>
                </a>
                <ul class="submenu">

                    <li>
                        <a href="{{ route('blog.index') }}"
                            class="{{ request()->routeIs('blog.index') ? 'active' : '' }}">
                            <i
                                class="glyphicon glyphicon-arrow-right {{ request()->routeIs('blog.index') ? 'd-block color' : '' }}"></i>
                            Blog post
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('industry.index') }}"
                            class="{{ request()->routeIs('industry.index') ? 'active' : '' }}">
                            <i
                                class="glyphicon glyphicon-arrow-right {{ request()->routeIs('industry.index') ? 'd-block color' : '' }}"></i>
                            Industry News </a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</div>
