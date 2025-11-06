@extends("admin.layout.master")

@section('main-title')
    Dashboard
@endsection

@section('main-content')
<div class="content" style="padding:20px; background-color:#f5f5f5; min-height:100vh;">

    <!-- PAGE TITLE -->
    <div class="page-title" style="margin-bottom:30px;">
        <h2 style="font-size:28px; font-weight:600; color:#333;">Dashboard Overview</h2>
    </div>

    <!-- STAT BOXES -->
    <div class="row" style=" gap:20px;">

        <!-- Blogs -->
        <div class="col-md-6" style="flex:0 0 32%;">
            <div class="card" style="background: linear-gradient(45deg, #002266, #000436);; border-radius:12px; padding:30px 20px; text-align:center; color:#fff; transition: transform 0.3s;">
                <div style="font-size:40px; margin-bottom:15px;">
                    <i class="fa fa-pencil-alt" style="color:#fff;"></i>
                </div>
                <h4 style="font-size:18px; font-weight:500; margin-bottom:10px; color: white">Total Blogs</h4>
                <h2 style="font-size:32px; font-weight:700; color: white">{{ $blogs }}</h2>
            </div>
        </div>

        <!-- Events -->
        <div class="col-md-6" style="flex:0 0 32%;">
            <div class="card" style="background: linear-gradient(45deg, #002266, #000436);; border-radius:12px; padding:30px 20px; text-align:center; color:#fff; transition: transform 0.3s;">
                <div style="font-size:40px; margin-bottom:15px;">
                    <i class="fa fa-calendar-alt" style="color:#fff;"></i>
                </div>
                <h4 style="font-size:18px; font-weight:500; margin-bottom:10px; color: white">Total Events</h4>
                <h2 style="font-size:32px; font-weight:700; color: white">{{ $events }}</h2>
            </div>
        </div>

    </div>

    
    <div class="row" style=" gap:20px;">
        <!-- Users -->
        <div class="col-md-12" style="flex:0 0 32%;">
            <div class="card" style="background: linear-gradient(45deg, #002266, #000436);; border-radius:12px; padding:30px 20px; text-align:center; color:#fff; transition: transform 0.3s; margin-top:2rem ">
                <div style="font-size:40px; margin-bottom:15px;">
                    <i class="fa fa-users" style="color:#fff;"></i>
                </div>
                <h4 style="font-size:18px; font-weight:500; margin-bottom:10px; color: white">Total Users</h4>
                <h2 style="font-size:32px; font-weight:700; color: white">{{ $users }}</h2>
            </div>
        </div>

    </div>

    <br>

    <!-- BAR CHART -->
    <div class="row" style="display:flex; flex-wrap:wrap; gap:20px;">
        <div class="col-md-12" style="flex:0 0 100%;">
            <div class="card" style="background: linear-gradient(45deg, #002266, #000436); border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.1); padding:30px 20px;">
                <h4 style="margin-bottom:20px; font-size:20px; font-weight:500; color: white">Statistics Overview</h4>
                <canvas id="statsChart" style="width:100% !important; height:350px !important; background:white"></canvas>
            </div>
        </div>
    </div>

</div>
@endsection


