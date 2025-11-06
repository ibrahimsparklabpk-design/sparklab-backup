<!DOCTYPE html>
<html>
<head>
    <title>@yield('main-title')</title>
    <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <meta content="Al-Fateem is the best academy of Web Developement" name="description" />
    <meta content="Ayaz Ahmed Mast" name="author" />
    <!-- NEED TO WORK ON -->

    <link href="{{ asset('/') }}admin/assets/plugins/pace/pace-theme-flash.css" rel="stylesheet" type="text/css" media="screen"/>
    <link href="{{ asset('/') }}admin/assets/plugins/boostrapv3/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('/') }}admin/assets/plugins/boostrapv3/css/bootstrap-theme.min.css" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('/') }}admin/assets/plugins/font-awesome/css/font-awesome.css" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('/') }}admin/assets/css/style.css" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('/') }}admin/assets/css/responsive.css" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('/') }}admin/assets/css/custom-icon-set.css" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('/') }}admin/assets/plugins/bootstrap-tag/bootstrap-tagsinput.css" rel="stylesheet" type="text/css" />
    <link  href="{{ asset('/') }}admin/assets/plugins/bootstrap-datepicker/css/datepicker.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('/') }}admin/assets/css/dropzone.css">
    
    <!-- BEGIN CORE JS FRAMEWORK--> 
    <script src="{{ asset('/') }}admin/assets/plugins/jquery-1.8.3.min.js" type="text/javascript"></script> 
    <script src="{{ asset('/') }}admin/assets/plugins/jquery-ui/jquery-ui-1.10.1.custom.min.js" type="text/javascript"></script> 
    <script src="{{ asset('/') }}admin/assets/plugins/boostrapv3/js/bootstrap.min.js" type="text/javascript"></script> 
    <script src="{{ asset('/') }}admin/assets/plugins/breakpoints.js" type="text/javascript"></script> 
    <script src="{{ asset('/') }}admin/assets/plugins/jquery-unveil/jquery.unveil.min.js" type="text/javascript"></script> 
    <script src="{{ asset('/') }}admin/assets/plugins/jquery-block-ui/jqueryblockui.js" type="text/javascript"></script> 
    <!-- END CORE JS FRAMEWORK --> 
    <!-- BEGIN PAGE LEVEL JS -->    
    <script src="{{ asset('/') }}admin/assets/plugins/jquery-slider/jquery.sidr.min.js" type="text/javascript"></script>    
    <script src="{{ asset('/') }}admin/assets/plugins/jquery-slimscroll/jquery.slimscroll.min.js" type="text/javascript"></script> 
    <script src="{{ asset('/') }}admin/assets/plugins/pace/pace.min.js" type="text/javascript"></script>  
    <script src="{{ asset('/') }}admin/assets/plugins/bootstrap-tag/bootstrap-tagsinput.min.js" type="text/javascript"></script>
    <script src="{{ asset('/') }}admin/assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js" type="text/javascript"></script>
    <script src="{{ asset('/') }}admin/assets/js/jquery.stringToSlug.min.js" type="text/javascript"></script>

    <!-- END PAGE LEVEL PLUGINS -->     
    
    <!-- BEGIN CORE TEMPLATE JS --> 
    <script src="{{ asset('/') }}admin/assets/js/core.js" type="text/javascript"></script> 
    <script src="{{ asset('/') }}admin/assets/js/demo.js" type="text/javascript"></script>
     <script src="{{ asset('/') }}admin/assets/js/my_script.js"></script>
    <!-- END CORE TEMPLATE JS --> 

    <!--Begin cdn links -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
     <!--End cdn links -->

</head>
<body class="">
<!-- BEGIN HEADER -->
<div class="header navbar navbar-inverse"> 
    <!-- BEGIN TOP NAVIGATION BAR -->
    <div class="navbar-inner">
        <!-- BEGIN NAVIGATION HEADER -->
        <div class="header-seperation"> 
            <!-- BEGIN MOBILE HEADER -->
            <ul class="nav pull-left notifcation-center" id="main-menu-toggle-wrapper" style="display:none">    
                <li class="dropdown">
                    <a id="main-menu-toggle" href="#main-menu" class="">
                        <div class="iconset top-menu-toggle-white"></div>
                    </a>
                </li>        
            </ul>
            <!-- END MOBILE HEADER -->
            <!-- BEGIN LOGO --> 
            <h4 style=" text-align: center; justify-content: center; margin-top: 2rem; font-size: 2rem; line-height: 31px;"><strong style="color:white">SparkLab Dashboard</strong></h4>
            <!-- END LOGO --> 
            </div>
        <!-- END NAVIGATION HEADER -->
        <!-- BEGIN CONTENT HEADER -->
        <div class="header-quick-nav"> 
            <!-- BEGIN HEADER LEFT SIDE SECTION -->
            <!-- END HEADER LEFT SIDE SECTION -->
            <!-- BEGIN HEADER RIGHT SIDE SECTION -->
            <div class="pull-right"> 
                <div class="chat-toggler">  
                    <!-- BEGIN NOTIFICATION CENTER -->
                    <a href="#">
                        <div class="user-details" style="margin-left: 5rem;"> 
                            <div class="username">
            
                                <span class="bold">{{ auth()->user()->fullname }}</span>
                            </div>                      
                        </div> 
                        &nbsp; &nbsp; &nbsp; &nbsp; 
                    </a>    
                    
                    <!-- END NOTIFICATION CENTER -->
                    <!-- BEGIN PROFILE PICTURE -->
                    <div class="profile-pic" style="margin-left: -25px;"> 
                        <img src="{{ asset('admin/user_image/' .  auth()->user()->user_image ) }}" alt="" data-src="{{ asset('/') }}admin/assets/img/image-5.jpg" data-src-retina="{{ asset('/') }}admin/assets/img/image-5.jpg" width="35" height="35" />
                    </div>  
                    <!-- END PROFILE PICTURE -->                
                </div>
                <!-- BEGIN HEADER NAV BUTTONS -->
                <ul class="nav quick-section">
                    <!-- BEGIN SETTINGS -->
                    <li class="quicklinks"> 
                        <a data-toggle="dropdown" class="dropdown-toggle pull-right" href="#" id="user-options">
                            <div class="iconset top-settings-dark"></div>   
                        </a>
                       <ul class="dropdown-menu pull-right" role="menu" aria-labelledby="user-options">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-link" style="color: #000; text-decoration: none;">
                                    <i class="fa fa-power-off"></i>&nbsp;&nbsp;Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                    </li>
                    <!-- END SETTINGS -->
                </ul>
                <!-- END HEADER NAV BUTTONS -->
            </div>
            <!-- END HEADER RIGHT SIDE SECTION -->
        </div> 
        <!-- END CONTENT HEADER --> 
    </div>
    <!-- END TOP NAVIGATION BAR --> 
</div>
<!-- END HEADER -->
<!-- BEGIN CONTENT -->
<div class="page-container row-fluid">
    <!-- BEGIN SIDEBAR -->
    <!-- BEGIN MENU -->
    @include("admin.layout.sidebar")

    </div>
    <!-- END MENU -->
    <!-- BEGIN SIDEBAR FOOTER WIDGET -->
    <div class="footer-widget">     
       <a href="http://www.alfateemacademy.com" target="_blank"> Spark Lab PVT  <small>&reg;</small> </a>
    </div>
    <!-- END SIDEBAR FOOTER WIDGET -->
    <!-- END SIDEBAR --> 
        <!-- BEGIN PlACE PAGE CONTENT HERE -->
        <div class="page-content">
            
            @yield("main-content")

        </div>
        <!-- END PLACE PAGE CONTENT HERE -->
    </div>
</div>
     <!-- END PAGE CONTAINER -->
</div>
<!-- END CONTENT --> 

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>





<!--bar chat script-->
@if(isset($blogs) && isset($events) && isset($users))
<script>
var ctx = document.getElementById('statsChart').getContext('2d');
var gradient = ctx.createLinearGradient(0, 0, 0, 400);
gradient.addColorStop(0, '#002266');
gradient.addColorStop(1, '#000436');

var statsChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Blogs','Events','Users'],
        datasets: [{
            label: 'Total Count',
            data: [{{ $blogs }}, {{ $events }}, {{ $users }}],
            backgroundColor: [gradient, gradient, gradient]
        }]
    },
    options: {
        responsive:true,
        scales:{
            y:{beginAtZero:true, ticks:{color:'#fff'}},
            x:{ticks:{color:'#fff'}}
        },
        plugins:{
            legend:{display:true, labels:{color:'#fff'}}
        }
    }
});
</script>
@endif


<!--summer not script-->
<script>
    $(document).ready(function() {
        $('#blogDescription').summernote({
            placeholder: 'Enter blog content here...',
            tabsize: 2,
            height: 300,
            toolbar: [
              ['style', ['bold', 'italic', 'underline', 'clear']],
              ['font', ['strikethrough', 'superscript', 'subscript']],
              ['para', ['ul', 'ol', 'paragraph']],
              ['insert', ['link', 'picture', 'video']],
              ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
    });

     $(document).ready(function() {
        $('#metaDescription').summernote({
            placeholder: 'Enter blog content here...',
            tabsize: 2,
            height: 300,
            toolbar: [
              ['style', ['bold', 'italic', 'underline', 'clear']],
              ['font', ['strikethrough', 'superscript', 'subscript']],
              ['para', ['ul', 'ol', 'paragraph']],
              ['insert', ['link', 'picture', 'video']],
              ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
    });
</script>


<!-- image show-->
<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('preview');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };

        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
        preview.src = "#";
    }
}
</script>

<!--edit image show-->
<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('preview');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };

        reader.readAsDataURL(input.files[0]);
    }
}
</script>


<!--bulk images show-->
<script>
document.getElementById('bulkImages').addEventListener('change', function(event) {
    let preview = document.getElementById('previewImages');
    preview.innerHTML = ""; // purani images clear kar do

    for (let i = 0; i < event.target.files.length; i++) {
        let file = event.target.files[i];

        if (file.type.startsWith("image/")) {
            let reader = new FileReader();

            reader.onload = function(e) {
                let img = document.createElement("img");
                img.src = e.target.result;
                img.classList.add("img-thumbnail", "m-2");
                img.style.width = "120px";
                img.style.height = "120px";
                img.style.objectFit = "cover";

                preview.appendChild(img);
            };

            reader.readAsDataURL(file);
        }
    }
});
</script>

<!--bulk edit images show-->
<script>
function previewBulkImages(event) {
    let previewContainer = document.getElementById('bulk_preview');

    // Nayi images preview ke liye purana preview clear karo (optional, agar purani images ke saath append karna hai to ye line hatao)
    previewContainer.innerHTML = '';

    // Purani images already blade me dikh rahi hongi, sirf nayi add karenge
    let files = event.target.files;

    for (let i = 0; i < files.length; i++) {
        let file = files[i];
        if (file.type.startsWith("image/")) {
            let reader = new FileReader();
            reader.onload = function(e) {
                let img = document.createElement("img");
                img.src = e.target.result;
                img.style.maxWidth = "120px";
                img.style.margin = "5px";
                img.style.border = "1px solid #ddd";
                img.style.borderRadius = "6px";
                previewContainer.appendChild(img);
            };
            reader.readAsDataURL(file);
        }
    }
}

// Event listener (input field)
document.getElementById('bulkImages').addEventListener('change', previewBulkImages);
</script>

<!--slug-->
<script>
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');

    titleInput.addEventListener('input', function() {
        let slug = this.value
            .toLowerCase()             // lowercase
            .trim()                    // remove spaces at ends
            .replace(/[^a-z0-9\s-]/g, '') // remove special chars
            .replace(/\s+/g, '-')     // replace spaces with -
            .replace(/-+/g, '-');     // remove multiple dashes
        slugInput.value = slug;
    });
</script>

<!--event slug-->
<script>
    const eventTitleInput = document.getElementById('event_title');
    const eventSlugInput = document.getElementById('event_slug');

    function generateSlug(text) {
        return text
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '') // remove special chars
            .replace(/\s+/g, '-')         // replace spaces with -
            .replace(/-+/g, '-');         // remove multiple dashes
    }

    // Auto-generate slug when typing
    eventTitleInput.addEventListener('input', function() {
        eventSlugInput.value = generateSlug(this.value);
    });

    // Set slug on page load (for edit form)
    eventSlugInput.value = generateSlug(eventTitleInput.value);
</script>


</body>
</html>

