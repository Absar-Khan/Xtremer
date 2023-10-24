<div id="sidebar" class="sidebar sidebar-fixed col-lg-2 visible-lg">
   

    <ul class="nav nav-list">

        @cando('user/list')
        <li class="open active">
            <a class="menu-toggle" href="#">
                <i class="glyphicon glyphicon-user"></i>
                <span class="menu-text">Users</span>
                <span class="caret"></span>
            </a>
            <ul class="submenu">
                <li>
                    <a href="{{route('admin.users.index')}}">
                        <i class="glyphicon glyphicon-arrow-right"></i>
                        List </a>
                </li>
                @cando('user/create')
                <li>
                    <a href="{{route('admin.users.create')}}">
                        <i class="glyphicon glyphicon-arrow-right"></i>
                        Create </a>
                </li>
                @endcando
            </ul>
        </li>

        @endcando

        <li>
            <a class="menu-toggle" href="#">
                <i class="glyphicon glyphicon-tower"></i>
                <span class="menu-text">Roles</span>
                <span class="caret"></span>
            </a>
            <ul class="submenu">
                <li>
                    <a href="{{route('admin.roles.index')}}">
                        <i class="glyphicon glyphicon-arrow-right"></i>
                        List </a>
                </li>
                <li>
                    <a href="{{route('admin.roles.create')}}">
                        <i class="glyphicon glyphicon-arrow-right"></i>
                        Create </a>
                </li>
            </ul>
        </li>

        <li>
            <a class="menu-toggle" href="#">
                <i class="glyphicon glyphicon-gbp"></i>
                <span class="menu-text">Package</span>
                <span class="caret"></span>
            </a>
            <ul class="submenu">
                <li>
                    <a href="{{route('admin.package.index')}}">
                        <i class="glyphicon glyphicon-arrow-right"></i>
                        List </a>
                </li>
                <li>
                    <a href="{{route('admin.package.create')}}">
                        <i class="glyphicon glyphicon-arrow-right"></i>
                        Create </a>
                </li>
            </ul>
        </li>

        <li>
            <a class="menu-toggle" href="#">
                <i class="glyphicon glyphicon-flash"></i>
                <span class="menu-text">Package Resources</span>
                <span class="caret"></span>
            </a>
            <ul class="submenu">
                <li>
                    <a href="{{route('admin.pkgresource.index')}}">
                        <i class="glyphicon glyphicon-arrow-right"></i>
                        List </a>
                </li>
                <li>
                    <a href="{{route('admin.pkgresource.create')}}">
                        <i class="glyphicon glyphicon-arrow-right"></i>
                        Create </a>
                </li>
            </ul>
        </li>

        <li>
            <a class="menu-toggle" href="#">
                <i class="glyphicon glyphicon-book"></i>
                <span class="menu-text">Category</span>
                <span class="caret"></span>
            </a>
            <ul class="submenu">
                <li>
                    <a href="{{route('admin.category.index')}}">
                        <i class="glyphicon glyphicon-arrow-right"></i>
                        List </a>
                </li>
                <li>
                    <a href="{{route('admin.category.create')}}">
                        <i class="glyphicon glyphicon-arrow-right"></i>
                        Create </a>
                </li>
            </ul>
        </li>

        <li>
            <a class="menu-toggle" href="#">
                <i class="glyphicon glyphicon-question-sign"></i>
                <span class="menu-text">Question</span>
                <span class="caret"></span>
            </a>
            <ul class="submenu">
                <li>

                    <a href="{{route('admin.question.index')}}">

                    <a href="{{route('viewQuestionindex')}}">

                        <i class="glyphicon glyphicon-arrow-right"></i>
                        List </a>
                </li>
                <li>

                    <a href="{{route('admin.question.create')}}">

                        <i class="glyphicon glyphicon-arrow-right"></i>
                        Create </a>
                </li>
            </ul>
        </li>

        <li>
            <a class="menu-toggle" href="#">
                <i class="glyphicon glyphicon-bookmark"></i>
                <span class="menu-text">Payment</span>
                <span class="caret"></span>
            </a>
            <ul class="submenu">
                <li>
                    <a href="{{route('payment.History')}}">
                        <i class="glyphicon glyphicon-arrow-right"></i>
                        History </a>
                </li>
            </ul>
        </li>

        <li>
            <a class="menu-toggle" href="#">
                <i class="glyphicon glyphicon-question-sign"></i>
                <span class="menu-text">Feedback Question</span>
                <span class="caret"></span>
            </a>
            <ul class="submenu">
                <li>
                    <a href="{{route('admin.feedback.index')}}">
                        <i class="glyphicon glyphicon-arrow-right"></i>
                        List </a>
                </li>
                <li>
                    <a href="{{route('admin.feedback.create')}}">
                        <i class="glyphicon glyphicon-arrow-right"></i>
                        Create </a>
                </li>
            </ul>
        </li>

        <li>
            <a class="menu-toggle" href="#">
                <i class="glyphicon glyphicon-star-empty"></i>
                <span class="menu-text">Feedback Management</span>
                <span class="caret"></span>
            </a>
            <ul class="submenu">
                <li>
                    <a href="/admin/config/user/feedback/user-feedback">
                        <i class="glyphicon glyphicon-arrow-right"></i>
                        User Feedback </a>
                </li>
                <li>
                    <a href="/admin/config/user/feedback/dispute-feedback">
                        <i class="glyphicon glyphicon-arrow-right"></i>
                        Dispute Feedback </a>
                </li>
            </ul>
        </li>

        <li>
            <a class="menu-toggle" href="#">
                <i class="glyphicon glyphicon-gbp"></i>
                <span class="menu-text">Finance </span>
                <span class="caret"></span>
            </a>
            <ul class="submenu">
                <li>
                    <a href="/admin/config/user/finance">
                        <i class="glyphicon glyphicon-arrow-right"></i>
                        Records </a>
                </li>
                <li>
                    <a href="/admin/config/user/finance/tax">
                        <i class="glyphicon glyphicon-arrow-right"></i>
                        Tax Setting </a>
                </li>
                <li>
                    <a href="/admin/config/user/finance/ni-tax">
                        <i class="glyphicon glyphicon-arrow-right"></i>
                        NI Tax Setting </a>
                </li>
            </ul>
        </li>
    </ul>

  
</div>
