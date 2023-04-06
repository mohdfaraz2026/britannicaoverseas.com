@extends('front.layouts.main')
@push('seo_meta_tag')
@include('front.layouts.static_page_meta_tag')
@endpush
@section('main-section')
<!-- Content -->
<section class="gray pt-5">
<div class="container-fluid">

<div class="row">

<div class="col-lg-3 col-md-3">
<div class="dashboard-navbar">
<div class="d-user-avater"><img src="{{ url('front/') }}/assets/img/user.jpg" class="img-fluid avater" alt="">
<a href="javascript:void(0)" id="upload"><svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="1" y="1" width="28" height="28" rx="14" fill="#FFE9D3"></rect><path d="M8 19.084V22h2.916l8.601-8.601-2.916-2.916L8 19.083Zm13.773-7.94a.773.773 0 0 0 0-1.097l-1.82-1.82a.774.774 0 0 0-1.097 0l-1.423 1.424 2.916 2.916 1.424-1.423Z" fill="#da0b4e"></path><rect x="1" y="1" width="28" height="28" rx="14" stroke="#fff" stroke-width="2"></rect></svg></a>
<input id="upload-file" type="file"/>
<h4>abdul rafay</h4>
<span>mohdabdulrafay@gmail.com</span>
</div>

<div class="d-navigation">
<ul id="side-menu">
<li><a href="student-profile.html"><i class="ti-user"></i>My Profile</a></li>
<li><a href="applied-colleges.html"><i class="ti-comment-alt"></i>Applied colleges</a></li>
<li><a href="applied-CAF.html"><i class="ti-check-box"></i>Applied CAF</a></li>
<li><a href="pending-application.html"><i class="ti-timer"></i>Pending Application</a></li>
<li class="active"><a href="account-settings.html"><i class="ti-settings"></i>Account settings</a></li>
<li><a href="sign-in.html"><i class="ti-power-off"></i>Log Out</a></li>
</ul>
</div>

</div>
</div>

<div class=" col-lg-9 col-md-9 col-sm-12">

<div class="infoContent mt-0">
<div class="row">
<div class="col-md-12">
<h2>Account Settings</h2>
</div>
</div>

<div class="row justify-content-center">
<div class="col-md-6 mt-3">

<div class="b-all p-4 rounded">

<div>
<span style="font-size:16px">Email Communications</span>
<div class="switch2 float-right">
<input type="checkbox" id="toggleAll1" />
<label for="toggleAll1"></label>
</div>
</div>

<hr>

<div>
<span style="font-size:16px">SMS Communications</span>
<div class="switch2 float-right">
<input type="checkbox" id="toggleAll2" />
<label for="toggleAll2"></label>
</div>
</div>

</div>

<div class="pt-4 pl-2 pb-3 pr-2">

<div class="row align-items-center">
<div class="col-md-7">
Are you show to deactivate your account?
</div>
<div class="col-md-5">
<a href="#" class="btn btn-modern float-right">Deactivate<span><i class="ti-power-off"></i></span></a>
</div>
</div>

</div>

</div>
</div>

</div>

</div>
</div>
</div>
</section>
<!-- Content -->
<script>
jQuery(document).ready(function($) {
$(function() {
$(".scrollTo a").click(function(e) {
var destination = $(this).attr('href');
$(".scrollTo li").removeClass('active');
$(this).parent().addClass('active');

$('html, body').animate({
scrollTop: $(destination).offset().top - 90
}, 500);
});
});
var totalHeight = $('#myHeader').height() + $('.proHead').height();
$(window).scroll(function() {
if ($(this).scrollTop() > totalHeight) {
$('.proHead').addClass('sticky');
} else {
$('.proHead').removeClass('sticky');
}
})
});
</script>

<script>
$(document).on('click', '#close-preview', function(){
$('.image-preview').popover('hide');
// Hover befor close the preview
$('.image-preview').hover(
function () {
   $('.image-preview').popover('show');
},
 function () {
   $('.image-preview').popover('hide');
}
);
});

$(function() {
// Create the close button
var closebtn = $('<button/>', {
type:"button",
text: 'x',
id: 'close-preview',
style: 'font-size: initial;',
});
closebtn.attr("class","close pull-right");
// Set the popover default content
$('.image-preview').popover({
trigger:'manual',
html:true,
title: "<strong>Preview</strong>"+$(closebtn)[0].outerHTML,
content: "There's no image",
placement:'bottom'
});
// Clear event
$('.image-preview-clear').click(function(){
$('.image-preview').attr("data-content","").popover('hide');
$('.image-preview-filename').val("");
$('.image-preview-clear').hide();
$('.image-preview-input input:file').val("");
$(".image-preview-input-title").text("Browse");
});
// Create the preview image
$(".image-preview-input input:file").change(function (){
var img = $('<img/>', {
id: 'dynamic',
width:250,
height:200
});
var file = this.files[0];
var reader = new FileReader();
// Set preview image into the popover data-content
reader.onload = function (e) {
$(".image-preview-input-title").text("Change");
$(".image-preview-clear").show();
$(".image-preview-filename").val(file.name);
img.attr('src', e.target.result);
$(".image-preview").attr("data-content",$(img)[0].outerHTML).popover("show");
}
reader.readAsDataURL(file);
});
});
</script>

<script>
$("#upload").click(function(){
$("#upload-file").trigger('click');
});

</script>
@endsection
