<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">    
     <link rel="shortcut icon" href="images/logo.png"/>
    <title>Al Liwan Suites</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://kit.fontawesome.com/3346d2d35b.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="scss/animate.css">
    <!-- Bootstrap core CSS -->    
   <link href="scss/style.css" rel="stylesheet">    
   <!-- slider -->    
   <script src="slider/owl.carousel.min.js"></script>
   <link rel="stylesheet" href="slider/owl.carousel.min.css">	 
    <!-- Light Box -->  
   <script src="lightBox/build.js"></script>
   <link rel="stylesheet" href="lightBox/simpleLightbox.min.css">
   <script src="lightBox/simpleLightbox.min.js"></script>
  </head>
  <body>	
    
    <header>
      <div class="cus_container">
        <div class="row">
         <div class="col">
       <a class="logo" href="index.html"><img src="images/logo.png" class="img-fluid" alt=""/></a>
        </div>
     <div class="col-md-6">
       <nav id="mySidenav" class="sidenav">
           <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
           <ul>
            <li class="nav-item">
              <a class="nav-link hvr-underline-from-center" href="index.html">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link hvr-underline-from-center" href="suites.html">Suites</a>
            </li>
            <li class="nav-item">
              <a class="nav-link hvr-underline-from-center" href="dining.html">Dining</a>
            </li>
            <li class="nav-item">
              <a class="nav-link hvr-underline-from-center" href="food-and-beverages.html">F&b Services</a>
            </li> 	
            <li class="nav-item">
             <a class="nav-link hvr-underline-from-center" href="locations.html">Locations </a>
           </li> 
           <li class="nav-item active">
             <a class="nav-link hvr-underline-from-center" href="contact.html">Contact</a>
           </li> 
          </ul>
         
       </nav> 
     </div>         
       <span class="burger" onclick="openNav()"></span>  

       <div class="h_hotels col"> 
        <div class="dropdown">
            <button class="btn dropdown-toggle" type="button" data-toggle="dropdown"><span>Alliwan Suites Rawdat Al Khail</span><br>Doha, Qatar
            <span class="caret"></span></button>
            <ul class="dropdown-menu">
              <li><a href="http://alliwansuites.com.qa/"><span>Alliwan Suites</span>Doha, Qatar</a></li>
            </ul>
          </div>
     </div> 
     <div class="lang col"> 
       <a class="actve" href="#">ENG</a> &nbsp; &nbsp; <a href="#">AR</a>       
     </div> 
     </div>
     </div>
     </header>


<section class="sucPg">
    <div class="wid">

    <?php     

if(isset($_POST['submit'])) {   

//$to = "info@alliwansuites.com.qa";

//$to = "akhilauratech@gmail.com,	akhil@auratechnologies.in";
$to = "info@alliwansuites.com.qa,	ahmed.khalifa@alliwansuites.com.qa";

	  

$subject = "Enquiry from Website alliwansuites.com.qa";

$message = "<p><strong>You have an enquiry from website alliwansuites.com.qa</strong></p>

<table style='border: 1px solid #d7dae2; width: 450px; padding: 20px;background: #e9ebef;'>

<tr><td style='Color:#34495e;font-size:16px;'><b>Name</b></td><td style='Color:#989898;font-size:16px;'>".$_POST['name']."</td></tr>

<tr><td style='Color:#34495e;font-size:16px;'><b>Email</b></td><td style='Color:#989898;font-size:16px;'>".$_POST['email']."</td></tr>

<tr><td style='Color:#34495e;font-size:16px;'><b>Subject</b></td style='Color:#989898;font-size:16px;'><td>".$_POST['subject']."</td></tr>

<tr><td style='Color:#34495e;font-size:16px;'><b>Message</b></td style='Color:#989898;font-size:16px;'><td>".$_POST['message']."</td></tr>

</table>";

 

// Always set content-type when sending HTML email 



$headers = "MIME-Version: 1.0" . "\r\n";



$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";



// More headers

$headers .= 'From: <no-reply@alliwansuites.com.qa>' . "\r\n";

 

$send_email = mail($to, $subject, $message, $headers); 

?>
      <?php echo ($send_email) ? '<div class="tt">Success</div>
        <div class="crApbx">
            <div class="tlS">Thank you!</div>
            <p>Your message has been successfully sent. We will contact you very soon!</p>       
        </div>' : '<div class="tlSfail">Failed, Please try again</div>'; ?>
				
				<?php 
}

else 

{

	header('Location: http://alliwansuites.com.qa/');

}

?>
   </div>
</section>

<section class="cus_container h_news_letter wow zoomIn">
  <div class="row">
    <div class="col-md-3">
      <h4>Sign up <br>
          for Newsletter</h4>
    </div>
    <div class="col-md-4">  
      <div class="form-group">        
        <input type="email" class="form-control" placeholder="NAME">
      </div>
    </div>
    <div class="col-md-4">  
      <div class="form-group">        
        <input type="email" class="form-control" placeholder="EMAIL">
      </div>
    </div>
  
    <div class="col-md-1">
      <button type="submit"></button>
    </div>
  </div>
</section>
<footer>
<div class="row">
  <div class="col-md-5 f_map">
     <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d14432.124719852503!2d51.514801988641246!3d25.26953654106388!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e45c506d6028657%3A0xc2020a9b15cce309!2sAl%20Liwan%20Suites%20Rawdat%20Al%20Khail!5e0!3m2!1sen!2sro!4v1597740790604!5m2!1sen!2sro" width="90%" height="300" frameborder="0" style="border:0;" allowfullscreen=""></iframe>
  </div>
  <div class="col-md-7">
    <div class="row">
        <div class="col-md-4">
          <h4>Address</h4>
          <p>930 Abu al Qasim Al Shabi St. <br> Al Muntazah<br>
            Doha Qatar</p>
        </div>
        <div class="col-md-4">
          <h4>Phone</h4>
          <ul class="telphone">
            <li>Tel : <a href="tel:+974 40322111">+974 40322111</a></li>
            <li>Fax : +974 40322100</li>
          </ul>
        </div>
        <div class="col-md-4"><h4>Email</h4>
        <p>
        Main Contact : <b>Ahmed Khalifa</b>
        <a href="mailto:ahmed.khalifa@alliwansuites.com.qa">ahmed.khalifa@alliwansuites.com.qa</a></p>
        <ul class="social">
          <li>Social</li>
          <li><a class="fb" target="_blank" href="https://www.facebook.com/Al-Liwan-Suites-Rawdat-Al-Khail-104403351242531/"></a></li>
          <li><a class="ldin"  target="_blank" href="https://www.instagram.com/alliwanrawdat/"></a></li>
        </ul>
      </div>
    </div>
    <div class="row">
            <ul class="f_quick_links">
        <li><a href="suites.html">Suites </a></li>
        <li><a href="dining.html">Dining</a></li>
        <li><a href="food-and-beverages.html">F&b Services</a></li>
        <li><a href="locations.html">Locations</a></li>
        <li><a href="contact.html">Contact</a></li>
      </ul>
    </div>
    <div class="row">
      <div class="col-md-8"><p>Copyright © 2020 Al Liwan Suites. All Rights Reserved.</p></div>
      <div class="col-md-4"><p class="aura_l">Powered By &nbsp;<a href="http://auraqatar.com/" target="_blank"> <img src="images/logo_aura.png"></a> </p></div>
    </div>

  </div>
</div>
</footer>
<!-- WhatsApp -->
<div class="wtsap">
  <a href="https://api.whatsapp.com/send?phone=+97430766090" target="_blank">
      <img src="images/whatsapp.png" alt="whatsapp">
  </a>
</div>


<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script>
  $('.take_awy_glry a').simpleLightbox();
</script>

<script src="js/wow.min.js"></script>
 <script>
  new WOW().init();
</script>
<script src="js/custom.js"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<!--form validation-->

<script src="https://cdn.jsdelivr.net/jquery.validation/1.15.1/jquery.validate.min.js"></script> 

<script>
 
// form validation
$(function() {	
    $("form[name='enquery-form']").validate({ 
  rules: {
      name: "required",

      phone: "required",


      email: {

        required: true,

        email: true    

      },
    },
    messages: {    

      name: "Please enter your name",

      phone: "Please enter your phone number",	
      
      email: "Please enter a valid email address"

    },

       submitHandler: function(form) {
        $("form[name='enquery-form']").attr('action', 'contact-email.php');
        form.submit();
        return false; 
    }
  });
});

</script>


</body>
</html>
