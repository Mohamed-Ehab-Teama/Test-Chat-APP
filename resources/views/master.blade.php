<!DOCTYPE html>
<!-- saved from url=(0056)https://dreamschat.dreamstechnologies.com/html/template/ -->
<html lang="en">



@include('partials.head')



<body cz-shortcut-listen="true" style="" class="">

    <!-- Main Wrapper -->
    <div class="main-wrapper" style="visibility: visible;">
	
        <!-- content -->
        <div class="content main_content">

            <!-- Left Sidebar Menu -->
            @include('partials.left-sidebar')
            <!-- /Left Sidebar Menu -->
		
            <!-- sidebar group -->
            @include('partials.sidebar')
            <!-- /Sidebar group -->

            @yield('content')

        </div> 
        <!-- /Content -->

        <!-- Add Contact -->
        @include('modals.add-contact')
        <!-- /Add Contact -->

        <!-- Add Call -->
        @include('modals.add-call')
        <!-- /Add Call -->

        <!-- Edit Contact -->
        @include('modals.edit-contact')
        <!-- /Edit Contact -->

        <!-- Contact Detail -->
        @include('modals.contact-detail')
        <!-- /Contact Detail -->

        <!-- Invite -->
        @include('modals.invite-modal')
        <!-- /Invite -->     

        <!-- New Chat -->
        @include('modals.new-chat')
        <!-- /New Chat -->  
        
        <!-- Delete Chat -->
        @include('modals.delete-chat')
        <!-- /Delete Chat -->
            
        <!-- Voice Call -->
        <div class="modal fade" id="voice_call">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header justify-content-center border-0">
                        <span class="model-icon bg-primary d-flex justify-content-center align-items-center rounded-circle me-2">
                            <i class="ti ti-phone-call"></i>
                        </span>
                        <h4 class="modal-title">Audio Calling...</h4>
                    </div>
                    <div class="modal-body pb-0">
                        <div class="card bg-light mb-0">
                            <div class="card-body d-flex justify-content-center">
                                <div>
                                    <span class="avatar avatar-xxl">
                                        <img src="{{ asset('assets') }}/avatar-06.webp" class="rounded-circle" alt="user">
                                    </span>
                                    <h6 class="fs-14">Edward Lietz</h6>
                                </div>
                            </div>
                        </div>
                    </div>  
                    <div class="modal-footer justify-content-center border-0">
                        <a href="javascript:void(0);" class="voice-icon btn btn-success rounded-circle d-flex justify-content-center align-items-center me-2" data-bs-toggle="modal" data-bs-target="#voice_attend">
                            <i class="ti ti-phone fs-20"></i>
                        </a>
                        <a href="javascript:void(0);" class="voice-icon btn btn-danger rounded-circle d-flex justify-content-center align-items-center" data-bs-dismiss="modal" aria-label="close">
                            <i class="ti ti-phone-off fs-20"></i>
                        </a>
                    </div>     
                </div>
            </div>
        </div>
        <!-- /Voice Call -->

        <!-- Voice Call attend -->
        <div class="modal fade" id="voice_attend" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header d-flex border-0 pb-0">
                        <div class="card bg-transparent-dark flex-fill border mb-3">
                            <div class="card-body d-flex justify-content-between p-3 flex-wrap row-gap-3">
                                <div class="d-flex align-items-center">
                                    <span class="avatar avatar-lg online me-2">
                                        <img src="{{ asset('assets') }}/avatar-06.webp" class="rounded-circle" alt="user">
                                    </span>
                                    <div>
                                        <h6>Edward Lietz</h6>
                                        <span>+22-555-345-11</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center">
                                    <span class="badge border border-primary  text-primary badge-sm me-2">
                                        <i class="ti ti-point-filled"></i>
                                        01:15:25
                                    </span>
                                    <a href="javascript:void(0);" class="user-add bg-primary rounded d-flex justify-content-center align-items-center text-white" data-bs-toggle="modal" data-bs-target="#voice_group">
                                        <i class="ti ti-user-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body border-0 pt-0">
                        <div class="card audio-crd bg-transparent-dark border">
                            <div class="modal-bgimg">
                                <span class="modal-bg1">
                                    <img src="{{ asset('assets') }}/bg-02.png" class="img-fluid" alt="bg">
                                </span>
                                <span class="modal-bg2">
                                    <img src="{{ asset('assets') }}/bg-03.png" class="img-fluid" alt="bg">
                                </span>
                            </div>
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-center align-items-center pt-5">
                                    <span class="avatar avatar-xxxl bg-soft-primary rounded-circle p-2">
                                        <img src="{{ asset('assets') }}/avatar-06.webp" class="rounded-circle" alt="user">
                                    </span>
                                    
                                </div>
                                <div class="d-flex align-items-end justify-content-end">
                                    <span class="call-span border border-2 border-primary d-flex justify-content-center align-items-center rounded">
                                        <span class="avatar avatar-xl bg-soft-primary rounded-circle p-2">
                                            <img src="{{ asset('assets') }}/avatar-17.webp" class="rounded-circle" alt="user">
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>  
                    <div class="modal-footer justify-content-center border-0 pt-0">
                        <div class="call-controll-block d-flex align-items-center justify-content-center rounded-pill">
                            <a href="javascript:void(0);" class="call-controll mute-bt d-flex align-items-center justify-content-center">
                                <i class="ti ti-microphone"></i>
                            </a>
                            <a href="javascript:void(0);" class="call-controll d-flex align-items-center justify-content-center">
                                <i class="ti ti-volume"></i>
                            </a>
                            <a href="javascript:void(0);" data-bs-dismiss="modal" class="call-controll call-decline d-flex align-items-center justify-content-center">
                                <i class="ti ti-phone"></i>
                            </a>
                            <a href="javascript:void(0);" class="call-controll d-flex align-items-center justify-content-center">
                                <i class="ti ti-maximize"></i>
                            </a>
                            <a href="javascript:void(0);" class="call-controll d-flex align-items-center justify-content-center">
                                <i class="ti ti-dots"></i>
                            </a>
                        </div>
                    </div>     
                </div>
            </div>
        </div>
        <!-- /Voice Call attend -->

        <!-- Voice Call group -->
        <div class="modal fade" id="voice_group" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header d-flex border-0 pb-0">
                        <div class="card bg-transparent-dark flex-fill border mb-3">
                            <div class="card-body d-flex justify-content-between p-3">
                                <div class="row justify-content-between flex-fill row-gap-3">
                                    <div class="col-lg-5">
                                        <div class="d-flex justify-content-between align-items-center flex-wrap row-gap-2">
                                            <h3>Weekly Report Call</h3>
                                            
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="d-flex justify-content-start align-items-center">
                                            <span class="badge border border-primary  text-primary badge-sm me-3">
                                                <i class="ti ti-point-filled"></i>
                                                01:15:25
                                            </span>
                                            <a href="javascript:void(0);" data-bs-toggle="modal" class="badge badge-danger badge-sm">Leave</a>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="d-flex">
                                                <span class="user-add bg-primary d-flex justify-content-center align-items-center rounded-circle me-2">
                                                    6
                                                </span>
                                                <a href="javascript:void(0);" class="user-add bg-primary rounded d-flex justify-content-center align-items-center text-white">
                                                    <i class="ti ti-user-plus"></i>
                                                </a>
                                            </div>
                                            <div class="row justify-content-center">
                                                <div class="layout-tab d-flex justify-content-center ">
                                                    <div class="nav nav-pills inner-tab " id="pills-tab2" role="tablist">
                                                        <div class="nav-item me-0" role="presentation">
                                                            <a href="https://dreamschat.dreamstechnologies.com/html/template/#" class="nav-link bg-white text-gray p-0 fs-16 me-2" id="pills-single1-tab" data-bs-toggle="pill" data-bs-target="#pills-single1" role="tab" aria-controls="pills-single1" aria-selected="false" tabindex="-1">
                                                                <i class="ti ti-square"></i>
                                                            </a>
                                                        </div>
                                                        <div class="nav-item" role="presentation">
                                                            <a href="https://dreamschat.dreamstechnologies.com/html/template/#" class="nav-link active bg-white text-gray p-0 fs-16" id="pills-group1-tab" data-bs-toggle="pill" data-bs-target="#pills-group1" role="tab" aria-controls="pills-group1" aria-selected="true" tabindex="-1">
                                                                <i class="ti ti-layout-grid"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body border-0 pt-0">
                        <div class="tab-content dashboard-tab">
                            <div class="tab-pane fade" id="pills-single1" role="tabpanel" aria-labelledby="pills-single1-tab">
                                <div class="card audio-crd bg-transparent-dark border">
                                    <div class="modal-bgimg">
                                        <span class="modal-bg1">
                                            <img src="{{ asset('assets') }}/bg-02.png" class="img-fluid" alt="bg">
                                        </span>
                                        <span class="modal-bg2">
                                            <img src="{{ asset('assets') }}/bg-03.png" class="img-fluid" alt="bg">
                                        </span>
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="single-img d-flex justify-content-center align-items-center">
                                            <span class=" avatar avatar-xxxl bg-soft-primary rounded-circle p-2">
                                                <img src="{{ asset('assets') }}/avatar-06.webp" class="rounded-circle" alt="user">
                                            </span>
                                        </div>
                                        <div class="d-flex align-items-end justify-content-end">
                                            <span class="call-span border border-2 border-primary d-flex justify-content-center align-items-center rounded">
                                                <span class="avatar avatar-xxl bg-soft-primary rounded-circle p-2">
                                                    <img src="{{ asset('assets') }}/avatar-17.webp" class="rounded-circle" alt="user">
                                                </span>
                                            </span>
                                        </div>
                                    </div>
                                            
                                </div>

                            </div>  
                            <div class="tab-pane fade active show" id="pills-group1" role="tabpanel" aria-labelledby="pills-group1-tab">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="card audio-crd bg-transparent-dark border border-primary pt-4">
                                            <div class="modal-bgimg">
                                                <span class="modal-bg1">
                                                    <img src="{{ asset('assets') }}/bg-02.png" class="img-fluid" alt="bg">
                                                </span>
                                                <span class="modal-bg2">
                                                    <img src="{{ asset('assets') }}/bg-03.png" class="img-fluid" alt="bg">
                                                </span>
                                            </div>
                                            <div class="card-body ">
                                                <div class="d-flex justify-content-center align-items-center">
                                                    <span class="avatar avatar-xxxl bg-soft-primary rounded-circle p-2">
                                                        <img src="{{ asset('assets') }}/avatar-06.webp" class="rounded-circle" alt="user">
                                                    </span>
                                                </div>
                                                <div class="d-flex align-items-end justify-content-end">
                                                    <span class="badge badge-info">Edwin</span>
                                                </div>
                                            </div>  
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card audio-crd bg-transparent-dark border pt-4">
                                            <div class="modal-bgimg">
                                                <span class="modal-bg1">
                                                    <img src="{{ asset('assets') }}/bg-02.png" class="img-fluid" alt="bg">
                                                </span>
                                                <span class="modal-bg2">
                                                    <img src="{{ asset('assets') }}/bg-03.png" class="img-fluid" alt="bg">
                                                </span>
                                            </div>
                                            <div class="card-body ">
                                                <div class="d-flex justify-content-center align-items-center">
                                                    <span class="avatar avatar-xxxl bg-soft-primary rounded-circle p-2">
                                                        <img src="{{ asset('assets') }}/avatar-01.webp" class="rounded-circle" alt="user">
                                                    </span>
                                                </div>
                                                <div class="d-flex align-items-end justify-content-end">
                                                    <span class="badge badge-info">Edwin</span>
                                                </div>
                                            </div>  
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card audio-crd bg-transparent-dark border pt-4">
                                            <div class="modal-bgimg">
                                                <span class="modal-bg1">
                                                    <img src="{{ asset('assets') }}/bg-02.png" class="img-fluid" alt="bg">
                                                </span>
                                                <span class="modal-bg2">
                                                    <img src="{{ asset('assets') }}/bg-03.png" class="img-fluid" alt="bg">
                                                </span>
                                            </div>
                                            <div class="card-body ">
                                                <div class="d-flex justify-content-center align-items-center">
                                                    <span class="avatar avatar-xxxl bg-soft-primary rounded-circle p-2">
                                                        <img src="{{ asset('assets') }}/avatar-02.webp" class="rounded-circle" alt="user">
                                                    </span>
                                                </div>
                                                <div class="d-flex align-items-end justify-content-end">
                                                    <span class="badge badge-info">Edwin</span>
                                                </div>
                                            </div>  
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card audio-crd bg-transparent-dark border pt-4">
                                            <div class="modal-bgimg">
                                                <span class="modal-bg1">
                                                    <img src="{{ asset('assets') }}/bg-02.png" class="img-fluid" alt="bg">
                                                </span>
                                                <span class="modal-bg2">
                                                    <img src="{{ asset('assets') }}/bg-03.png" class="img-fluid" alt="bg">
                                                </span>
                                            </div>
                                            <div class="card-body ">
                                                <div class="d-flex justify-content-center align-items-center">
                                                    <span class="avatar avatar-xxxl bg-soft-primary rounded-circle p-2">
                                                        <img src="{{ asset('assets') }}/avatar-03.webp" class="rounded-circle" alt="user">
                                                    </span>
                                                </div>
                                                <div class="d-flex align-items-end justify-content-end">
                                                    <span class="badge badge-info">Edwin</span>
                                                </div>
                                            </div>  
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card audio-crd bg-transparent-dark border pt-4">
                                            <div class="modal-bgimg">
                                                <span class="modal-bg1">
                                                    <img src="{{ asset('assets') }}/bg-02.png" class="img-fluid" alt="bg">
                                                </span>
                                                <span class="modal-bg2">
                                                    <img src="{{ asset('assets') }}/bg-03.png" class="img-fluid" alt="bg">
                                                </span>
                                            </div>
                                            <div class="card-body">
                                                <div class="d-flex justify-content-center align-items-center">
                                                    <span class="avatar avatar-xxxl bg-soft-primary rounded-circle p-2">
                                                        <img src="{{ asset('assets') }}/avatar-05.webp" class="rounded-circle" alt="user">
                                                    </span>
                                                </div>
                                                <div class="d-flex align-items-end justify-content-end">
                                                    <span class="badge badge-info">Edwin</span>
                                                </div>
                                            </div>  
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>   
                    </div>
                    <div class="modal-footer justify-content-center border-0 pt-0">
                        <div class="call-controll-block d-flex align-items-center justify-content-center rounded-pill">
                            <a href="javascript:void(0);" class="call-controll mute-bt d-flex align-items-center justify-content-center">
                                <i class="ti ti-microphone"></i>
                            </a>
                            <a href="javascript:void(0);" class="call-controll d-flex align-items-center justify-content-center">
                                <i class="ti ti-volume"></i>
                            </a>
                            <a href="javascript:void(0);" data-bs-dismiss="modal" class="call-controll call-decline d-flex align-items-center justify-content-center">
                                <i class="ti ti-phone"></i>
                            </a>
                            <a href="javascript:void(0);" class="call-controll d-flex align-items-center justify-content-center">
                                <i class="ti ti-maximize"></i>
                            </a>
                            <a href="javascript:void(0);" class="call-controll d-flex align-items-center justify-content-center">
                                <i class="ti ti-dots"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Voice Call group -->

        <!-- Video Call -->
        <div class="modal fade" id="video-call">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header justify-content-center border-0">
                        <span class="model-icon bg-primary d-flex justify-content-center align-items-center rounded-circle me-2">
                            <i class="ti ti-video"></i>
                        </span>
                        <h4 class="modal-title">Video Calling...</h4>
                    </div>
                    <div class="modal-body pb-0">
                        <div class="card bg-light mb-0">
                            <div class="card-body d-flex justify-content-center">
                                <div>
                                    <span class="avatar avatar-xxl">
                                        <img src="{{ asset('assets') }}/avatar-06.webp" class="rounded-circle" alt="user">
                                    </span>
                                    <h6 class="fs-14">Edward Lietz</h6>
                                </div>
                            </div>
                        </div>
                    </div>  
                    <div class="modal-footer justify-content-center border-0">
                        <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#start-video-call" class="voice-icon btn btn-success rounded-circle d-flex justify-content-center align-items-center me-2">
                            <i class="ti ti-phone fs-20"></i>
                        </a>
                        <a href="javascript:void(0);" class="voice-icon btn btn-danger rounded-circle d-flex justify-content-center align-items-center" data-bs-dismiss="modal" aria-label="close">
                            <i class="ti ti-phone-off fs-20"></i>
                        </a>
                    </div>     
                </div>
            </div>
        </div>
        <!-- /Video Call -->
                     
        <div class="modal video-call-popup fade" id="start-video-call" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header d-flex border-0 pb-0">
                        <div class="card bg-transparent-dark flex-fill border">
                            <div class="card-body d-flex justify-content-between">
                                <div class="d-flex align-items-center">
                                    <span class="avatar avatar-lg online me-2">
                                        <img src="{{ asset('assets') }}/avatar-05.webp" class="rounded-circle" alt="user">
                                    </span>
                                    <div>
                                        <h6>Federico Wells</h6>
                                        <span>+22-555-345-11</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center">
                                    <span class="badge border border-primary  text-primary badge-sm me-2">
                                        <i class="ti ti-point-filled"></i>
                                        01:15:25
                                    </span>
                                    <a href="javascript:void(0);" class="user-add bg-primary rounded d-flex justify-content-center align-items-center text-white" data-bs-toggle="modal" data-bs-target="#video_group">
                                        <i class="ti ti-user-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body border-0 pt-0">
                        <div class="video-call-view br-8 overflow-hidden position-relative">
                            <img src="{{ asset('assets') }}/video-member-01.webp" alt="user-image">
                            <div class="mini-video-view active br-8 overflow-hidden position-absolute">
                                <img src="{{ asset('assets') }}/user-image.webp" alt="">
                                <div class="bg-soft-primary mx-auto default-profile rounded-circle align-items-center justify-content-center">
                                    <span class="avatar  avatar-lg rounded-circle bg-primary ">RG</span>
                                </div>
                            </div>
                        </div>
                    </div>  
                    <div class="modal-footer justify-content-center border-0 pt-0">
                        <div class="call-controll-block d-flex align-items-center justify-content-center rounded-pill">
                            <a href="javascript:void(0);" class="call-controll mute-bt d-flex align-items-center justify-content-center">
                                <i class="ti ti-microphone"></i>
                            </a>
                            <a href="javascript:void(0);" class="call-controll d-flex align-items-center justify-content-center">
                                <i class="ti ti-volume"></i>
                            </a>
                            <a href="javascript:void(0);" class="call-controll mute-video d-flex align-items-center justify-content-center">
                                <i class="ti ti-video"></i>
                            </a>
                            <a href="javascript:void(0);" data-bs-dismiss="modal" class="call-controll call-decline d-flex align-items-center justify-content-center">
                                <i class="ti ti-phone"></i>
                            </a>
                            <a href="javascript:void(0);" class="call-controll d-flex align-items-center justify-content-center">
                                <i class="ti ti-mood-smile"></i>
                            </a>
                            <a href="javascript:void(0);" class="call-controll d-flex align-items-center justify-content-center">
                                <i class="ti ti-maximize"></i>
                            </a>
                            <a href="javascript:void(0);" class="call-controll d-flex align-items-center justify-content-center">
                                <i class="ti ti-dots"></i>
                            </a>
                        </div>
                    </div>     
                </div>
            </div>
        </div>                    

        <!-- Video Call group -->
        <div class="modal fade" id="video_group" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">
                    <div class="modal-header d-flex border-0 pb-0">
                        <div class="card bg-transparent-dark flex-fill border mb-3">
                            <div class="card-body d-flex justify-content-between p-3">
                                <div class="row justify-content-between flex-fill row-gap-3">
                                    <div class="col-lg-5 col-sm-12">
                                        <div class="d-flex justify-content-between align-items-center row-gap-2">
                                            <h3>Weekly Report Call</h3>
                                            
                                        </div>
                                    </div>
                                    <div class="col-lg-5 col-sm-12">
                                        <div class="d-flex justify-content-start align-items-center">
                                            <span class="badge border border-primary  text-primary badge-sm me-3">
                                                <i class="ti ti-point-filled"></i>
                                                01:15:25
                                            </span>
                                            <a href="javascript:void(0);" data-bs-toggle="modal" class="badge badge-danger badge-sm">Leave</a>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-sm-12">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="d-flex">
                                                <span class="user-add bg-primary d-flex justify-content-center align-items-center rounded-circle me-2">
                                                    6
                                                </span>
                                                <a href="javascript:void(0);" class="user-add bg-primary rounded d-flex justify-content-center align-items-center text-white">
                                                    <i class="ti ti-user-plus"></i>
                                                </a>
                                            </div>
                                            <div class="row justify-content-center">
                                                <div class="layout-tab d-flex justify-content-center ">
                                                    <div class="nav nav-pills inner-tab " id="pills-tab3" role="tablist">
                                                        <div class="nav-item me-0" role="presentation">
                                                            <a href="https://dreamschat.dreamstechnologies.com/html/template/#" class="nav-link bg-white text-gray p-0 fs-16 me-2" id="pills-single2-tab" data-bs-toggle="pill" data-bs-target="#pills-single2" role="tab" aria-controls="pills-single2" aria-selected="false" tabindex="-1">
                                                                <i class="ti ti-square"></i>
                                                            </a>
                                                        </div>
                                                        <div class="nav-item" role="presentation">
                                                            <a href="https://dreamschat.dreamstechnologies.com/html/template/#" class="nav-link active bg-white text-gray p-0 fs-16" id="pills-group2-tab" data-bs-toggle="pill" data-bs-target="#pills-group2" role="tab" aria-controls="pills-group2" aria-selected="true" tabindex="-1">
                                                                <i class="ti ti-layout-grid"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body border-0 pt-0">
                        <div class="tab-content dashboard-tab">
                            <div class="tab-pane fade" id="pills-single2" role="tabpanel" aria-labelledby="pills-single2-tab">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="video-call-view br-8 overflow-hidden position-relative">
                                            <img src="{{ asset('assets') }}/video-member-01.webp" alt="user-image">
                                            <div class="mini-video-view active br-8 overflow-hidden position-absolute">
                                                <img src="{{ asset('assets') }}/user-image.webp" alt="">
                                                <div class="bg-soft-primary mx-auto default-profile rounded-circle align-items-center justify-content-center">
                                                    <span class="avatar  avatar-lg rounded-circle bg-primary ">RG</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>  
                            <div class="tab-pane fade active show" id="pills-group2" role="tabpanel" aria-labelledby="pills-group2-tab">
                                <div class="row row-gap-4">
                                    <div class="col-md-6 d-flex">
                                        <div class="video-call-view br-8 overflow-hidden flex-fill">
                                            <img src="{{ asset('assets') }}/video-member-02.webp" alt="user-image">
                                        </div>
                                    </div>
                                    <div class="col-md-6 d-flex">
                                        <div class="video-call-view br-8 overflow-hidden flex-fill">
                                            <img src="{{ asset('assets') }}/video-member-03.webp" alt="user-image">
                                        </div>
                                    </div>
                                    <div class="col-md-4 d-flex">
                                        <div class="video-call-view br-8 overflow-hidden flex-fill">
                                            <img src="{{ asset('assets') }}/video-member-05.webp" alt="user-image">
                                        </div>
                                    </div>
                                    <div class="col-md-4 d-flex">
                                        <div class="video-call-view br-8 overflow-hidden flex-fill">
                                            <img src="{{ asset('assets') }}/video-member-04.webp" alt="user-image">
                                        </div>
                                    </div>
                                    <div class="col-md-4 d-flex">
                                        <div class="video-call-view br-8 overflow-hidden default-mode d-flex align-items-center  flex-fill">
                                            <div class="bg-soft-primary mx-auto default-profile rounded-circle d-flex align-items-center justify-content-center">
                                                <span class="avatar  avatar-lg rounded-circle bg-primary ">RG</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="modal-footer justify-content-center border-0">
                            <div class="call-controll-block d-flex align-items-center justify-content-center rounded-pill">
                                <a href="javascript:void(0);" class="call-controll mute-bt d-flex align-items-center justify-content-center">
                                    <i class="ti ti-microphone"></i>
                                </a>
                                <a href="javascript:void(0);" class="call-controll d-flex align-items-center justify-content-center">
                                    <i class="ti ti-volume"></i>
                                </a>
                                <a href="javascript:void(0);" class="call-controll mute-video d-flex align-items-center justify-content-center">
                                    <i class="ti ti-video"></i>
                                </a>
                                <a href="javascript:void(0);" data-bs-dismiss="modal" class="call-controll call-decline d-flex align-items-center justify-content-center">
                                    <i class="ti ti-phone"></i>
                                </a>
                                <a href="javascript:void(0);" class="call-controll d-flex align-items-center justify-content-center">
                                    <i class="ti ti-mood-smile"></i>
                                </a>
                                <a href="javascript:void(0);" class="call-controll d-flex align-items-center justify-content-center">
                                    <i class="ti ti-maximize"></i>
                                </a>
                                <a href="javascript:void(0);" class="call-controll d-flex align-items-center justify-content-center">
                                    <i class="ti ti-dots"></i>
                                </a>
                            </div>
                        </div>     
                    </div>
                </div>
            </div>
        </div>
        <!-- /Video Call group -->

        <!-- Block User -->
        <div class="modal fade" id="block-user">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Block User</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="https://dreamschat.dreamstechnologies.com/html/template/index.html">
                            <div class="block-wrap text-center mb-3">
                                <span class="user-icon mb-3 mx-auto bg-transparent-info">
                                    <i class="ti ti-user-off text-info"></i>
                                </span>
                                <p class="text-grya-9">Blocked contacts will no longer be able to call you or send you messages.</p>
                            </div>
                            <div class="row g-3">       
                                <div class="col-6">                  
                                    <a href="https://dreamschat.dreamstechnologies.com/html/template/#" class="btn btn-outline-primary w-100" data-bs-dismiss="modal" aria-label="Close">Cancel</a>
                                </div>     
                                <div class="col-6">      
                                    <button type="submit" class="btn btn-primary w-100">Block</button>
                                </div> 
                            </div>
                        </form>
                    </div>       
                </div>
            </div>
        </div>
        <!-- /Block User -->

        <!-- New Group -->
        <div class="modal fade" id="new-group">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">New Group</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="https://dreamschat.dreamstechnologies.com/html/template/index.html">
                            <div class="d-flex justify-content-center align-items-center">
                                <label for="avatar-upload" class="set-pro avatar avatar-xxl rounded-circle mb-3 p-1">
                                    <span class="avatar avatar-xl bg-transparent-dark rounded-circle"></span>
                                    <span class="add avatar avatar-sm d-flex justify-content-center align-items-center">
                                        <i class="ti ti-plus rounded-circle d-flex justify-content-center align-items-center"></i>
                                    </span>
                                </label>
                                <input type="file" id="avatar-upload" style="display: none;" accept="image/*">
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <label class="form-label">Group Name</label>
                                    <div class="input-icon mb-3 position-relative">                                           
                                        <input type="text" value="" class="form-control" placeholder="First Name">
                                        <span class="icon-addon">
                                            <i class="ti ti-users-group"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <label class="form-label">About</label>
                                    <div class="input-icon mb-3 position-relative">
                                        <input type="text" value="" class="form-control" placeholder="Last Name">
                                        <span class="icon-addon">
                                            <i class="ti ti-info-octagon"></i>
                                        </span>
                                    </div>
                                </div>
                                <label class="form-label">Group Type</label>
                                <div class="d-flex">
                                    
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="radio" name="mute" id="mute1">
                                        <label class="form-check-label" for="mute1">Public</label>
                                    </div>
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="radio" name="mute" id="mute2">
                                        <label class="form-check-label" for="mute2">Private</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-3">       
                                <div class="col-6">                  
                                    <a href="https://dreamschat.dreamstechnologies.com/html/template/#" class="btn btn-outline-primary w-100" data-bs-dismiss="modal" aria-label="Close">Cancel</a>
                                </div>     
                                <div class="col-6">      
                                    <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#add-group">Next</button>
                                </div> 
                            </div>
                        </form>
                    </div>       
                </div>
            </div>
        </div>
        <!-- /New Group --> 

        <!-- Add Group -->
        <div class="modal fade" id="add-group">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Add Members</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="https://dreamschat.dreamstechnologies.com/html/template/index.html">
                            <div class="search-wrap contact-search mb-3">
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Search">
                                    <a href="javascript:void(0);" class="input-group-text"><i class="ti ti-search"></i></a>
                                </div>
                            </div>
                            <h6 class="mb-3 fw-medium fs-16">Contacts</h6>
                            <div class="contact-scroll contact-select mb-3">
                                <div class="contact-user d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-lg">
                                            <img src="{{ asset('assets') }}/avatar-01.webp" class="rounded-circle" alt="image">
                                        </div>
                                        <div class="ms-2">
                                            <h6>Aaryian Jose</h6>
                                            <p>App Developer</p>
                                        </div>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="contact">
                                    </div>                                       
                                </div>
                                <div class="contact-user d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-lg">
                                            <img src="{{ asset('assets') }}/avatar-02.webp" class="rounded-circle" alt="image">
                                        </div>
                                        <div class="ms-2">
                                            <h6>Sarika Jain</h6>
                                            <p>UI/UX Designer</p>
                                        </div>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="contact">
                                    </div>                                       
                                </div>
                                <div class="contact-user d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-lg">
                                            <img src="{{ asset('assets') }}/avatar-03.webp" class="rounded-circle" alt="image">
                                        </div>
                                        <div class="ms-2">
                                            <h6>Clyde Smith</h6>
                                            <p>Web Developer</p>
                                        </div>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="contact">
                                    </div>                                       
                                </div>
                                <div class="contact-user d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-lg">
                                            <img src="{{ asset('assets') }}/avatar-04.webp" class="rounded-circle" alt="image">
                                        </div>
                                        <div class="ms-2">
                                            <h6>Carla Jenkins</h6>
                                            <p>Business Analyst</p>
                                        </div>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="contact">
                                    </div>                                       
                                </div>
                            </div>
                            <div class="row g-3">       
                                <div class="col-6">                  
                                    <a href="https://dreamschat.dreamstechnologies.com/html/template/#" class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#new-group">Previous</a>
                                </div>     
                                <div class="col-6">      
                                    <button type="submit" class="btn btn-primary w-100">Start Group</button>
                                </div> 
                            </div>
                        </form>
                    </div>       
                </div>
            </div>
        </div>
        <!-- /Add group -->  

        <!-- Mute User -->
        <div class="modal fade" id="mute-user">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Muted User</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="modal-body">        
                        <form action="https://dreamschat.dreamstechnologies.com/html/template/index.html">
                            <div class="link-item mb-3">
                                <input type="text" class="form-control border-0" placeholder="Search For Muted Users ">
                                <span class="input-group-text"><i class="ti ti-search"></i></span>
                            </div>
                            <h6 class="mb-3 fs-16">Muted User</h6>
                            <div class="mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <span class="avatar avatar-lg me-2">
                                                    <img src="{{ asset('assets') }}/avatar-01.webp" class="rounded-circle" alt="">
                                                </span>
                                                <div>
                                                    <h6>Aaryian Jose</h6>
                                                    <span class="fs-14">App Developer</span>
                                                </div>
                                            </div>
                                            <a href="javascript:void(0);" class="btn btn-outline-primary">Unmute</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <span class="avatar avatar-lg me-2">
                                                    <img src="{{ asset('assets') }}/avatar-02.webp" class="rounded-circle" alt="">
                                                </span>
                                                <div>
                                                    <h6>Sarika Jain</h6>
                                                    <span class="fs-14">UI/UX Designer</span>
                                                </div>
                                            </div>
                                            <a href="javascript:void(0);" class="btn btn-outline-primary">Unmute</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <span class="avatar avatar-lg me-2">
                                                    <img src="{{ asset('assets') }}/avatar-03.webp" class="rounded-circle" alt="">
                                                </span>
                                                <div>
                                                    <h6>Clyde Smith</h6>
                                                    <span class="fs-14">Web Developer</span>
                                                </div>
                                            </div>
                                            <a href="javascript:void(0);" class="btn btn-outline-primary">Unmute</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <span class="avatar avatar-lg me-2">
                                                    <img src="{{ asset('assets') }}/avatar-04.webp" class="rounded-circle" alt="">
                                                </span>
                                                <div>
                                                    <h6>Carla Jenkins</h6>
                                                    <span class="fs-14">Business Analyst</span>
                                                </div>
                                            </div>
                                            <a href="javascript:void(0);" class="btn btn-outline-primary">Unmute</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>       
                </div>
            </div>
        </div>
        <!-- /Mute User -->            

        <!-- Delete  Account -->
        <div class="modal fade" id="delete-account">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Delete Account</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="https://dreamschat.dreamstechnologies.com/html/template/index.html">
                            <div class="block-wrap mb-3">
                                <h6 class="fs-16">Are you sure you want to delete your account? </h6>
                                <p class="text-grya-9">
                                    This action is irreversible and all your data will be permanently deleted.
                                </p>
                            </div>
                            <div class="mb-3">
                                <ul>
                                    <li class="d-flex align-items-center fs-16 mb-2">
                                        <i class="ti ti-arrow-badge-right me-2 fs-20 text-primary"></i>
                                        Delete your account info and profile photo
                                    </li>
                                    <li class="d-flex align-items-center fs-16 mb-2">
                                        <i class="ti ti-arrow-badge-right me-2 fs-20 text-primary"></i>
                                        Delete you from all dreamschat groups   
                                    </li>
                                    <li class="d-flex fs-16 mb-2">
                                        <i class="ti ti-arrow-badge-right me-2 fs-20 text-primary"></i>
                                        Delete your message history on this phone and your icloud backup
                                    </li>
                                </ul>
                            </div>
                            <div class="d-flex mb-3"> 
                                <div>
                                    <input type="checkbox" class="me-2">
                                </div>
                                <div>
                                    <p class="text-grya-9">
                                        I understand that deleting my account is irreversible and all my data will be permanently deleted.
                                    </p>
                                </div>
                            </div>
                            <div class="row g-3">       
                                <div class="col-6">                  
                                    <a href="https://dreamschat.dreamstechnologies.com/html/template/#" class="btn btn-outline-primary w-100" data-bs-dismiss="modal" aria-label="Close">Cancel</a>
                                </div>     
                                <div class="col-6">      
                                    <button type="submit" class="btn btn-primary w-100">Delete</button>
                                </div> 
                            </div>
                        </form>
                    </div>       
                </div>
            </div>
        </div>
        <!-- /Delete Account -->

        <!-- Logout -->
        <div class="modal fade" id="acc-logout">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Logout</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="https://dreamschat.dreamstechnologies.com/html/template/index.html">
                            <div class="block-wrap text-center mb-3">
                                <span class="user-icon mb-3 mx-auto bg-transparent-danger">
                                    <i class="ti ti-logout text-danger"></i>
                                </span>
                                <p class="text-grya-9">Are you sure you want to logout? </p>
                            </div>
                            <div class="row g-3">       
                                <div class="col-6">                  
                                    <a href="https://dreamschat.dreamstechnologies.com/html/template/#" class="btn btn-outline-primary w-100" data-bs-dismiss="modal" aria-label="Close">Cancel</a>
                                </div>     
                                <div class="col-6">      
                                    <button type="submit" class="btn btn-primary w-100">Logout</button>
                                </div> 
                            </div>
                        </form>
                    </div>       
                </div>
            </div>
        </div>
        <!-- /Logout -->
		
    </div>
    <!-- /Main Wrapper -->
	
	
	@include('partials.scripts')

</body>
</html>