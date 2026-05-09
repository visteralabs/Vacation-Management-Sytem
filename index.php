 <!-- login failed error -->

 <?php

  if (isset($_SESSION['errorMessage'])) {
    header('Location:index.php');
    echo $_SESSION['errorMessage'];
    unset($_SESSION['errorMessage']);
  }
  ?>

 <?php include "links.php" ?>
 <?php include "header.php" ?>

 <!--------------------------------- Index_____Secction --------------------------->

 <div class="banner-wrapper banner-bg1 jarallax" data-jarallax="{&quot;speed&quot;: 0.3}">
   <div class="d-table">
     <div class="d-table-cell">
       <div class="container">
         <div class="banner-wrapper-content">
           <h1>Most People Infected With The COVID-19</h1>
           <p>Be Clean & Keep Clean, Maintain Social Distance, Avoid All Kinds of Crowds including Social Gathering, Protect Yourself and Others, Save Humankind!</p>
           <div class="btn-box">
             <a href="about.php" class="default-btn"><i class="flaticon-open-book"></i> Learn More</a>
           </div>
         </div>
       </div>
     </div>
   </div>
 </div>


 <section class="outbreak-area ptb-100">
   <div class="container">
     <div class="section-title">
       <span class="sub-title">Statistics</span>
       <h2>COVID-19 Statistics</h2>
     </div>
     <div class="outbreak-content">
       <div class="outbreak-box-list">
         <div class="row">
           <div class="col-lg-3 col-sm-6 col-md-6">
             <div class="single-outbreak-box">
               <div class="icon">
                 <img src="assets/img/icon5.png" alt="icon">
               </div>
               <h3 class="odometer" data-count="196">00</h3>
               <p>Total Country</p>
             </div>
           </div>
           <div class="col-lg-3 col-sm-6 col-md-6">
             <div class="single-outbreak-box">
               <div class="icon">
                 <img src="assets/img/icon6.png" alt="icon">
               </div>
               <h3 class="odometer" data-count="375498">00</h3>
               <p>Confirmed Cases</p>
             </div>
           </div>
           <div class="col-lg-3 col-sm-6 col-md-6">
             <div class="single-outbreak-box">
               <div class="icon">
                 <img src="assets/img/icon7.png" alt="icon">
               </div>
               <h3 class="odometer" data-count="16362">00</h3>
               <p>Deaths</p>
             </div>
           </div>
           <div class="col-lg-3 col-sm-6 col-md-6">
             <div class="single-outbreak-box">
               <div class="icon">
                 <img src="assets/img/icon8.png" alt="icon">
               </div>
               <h3 class="odometer" data-count="109102">00</h3>
               <p>Recovered</p>
             </div>
           </div>
         </div>
       </div>
       <img src="assets/img/banner-map.png" alt="image">
     </div>
   </div>
 </section>



 <section class="how-to-spread-area bg-white-color pb-100">
   <div class="container">
     <div class="section-title">
       <span class="sub-title">Spreads Virus</span>
       <h2>How Covid-19 Spreads</h2>
     </div>
     <div class="overview-box">
       <div class="overview-image">
         <div class="image">
           <img src="assets/img/spread-virus/img4.jpg" class="main-image" alt="image">
           <div class="shape">
             <img src="assets/img/circle-shape.png" alt="image">
             <img src="assets/img/circle-shape2.png" alt="image">
           </div>
         </div>
       </div>
       <div class="overview-content">
         <div class="content">
           <div class="icon">
             <img src="assets/img/icon2.png" alt="image">
           </div>
           <h3>Close Contact With An Infected Person</h3>
           <p>Close contact with an infected person refers to the interaction or proximity you have with someone who is carrying an infectious disease, putting you at risk of contracting the illness. In the context of contagious diseases, especially those spread via respiratory droplets, close contact typically includes:</p>

         </div>
       </div>
     </div>
     <div class="overview-box">
       <div class="overview-content">
         <div class="content">
           <div class="icon">
             <img src="assets/img/icon3.png" alt="image">
           </div>
           <h3>Droplets Spread When Infected Person Coughs or Sneezes</h3>
           <p>Droplets spread when an infected person coughs, sneezes, talks, or even breathes heavily. These droplets are tiny particles that can carry viruses, bacteria, or other infectious agents. They are typically released into the air and can travel short distances, usually up to 6 feet (2 meters). When these droplets land on the mouth, nose, or eyes of people nearby, or are inhaled, they can transmit the infection.</p>
         
          </div>
       </div>
       <div class="overview-image">
         <div class="image">
           <img src="assets/img/spread-virus/img5.jpg" class="main-image" alt="image">
           <div class="shape">
             <img src="assets/img/circle-shape.png" alt="image">
             <img src="assets/img/circle-shape2.png" alt="image">
           </div>
         </div>
       </div>
     </div>
     <div class="overview-box">
       <div class="overview-image">
         <div class="image">
           <img src="assets/img/spread-virus/img6.jpg" class="main-image" alt="image">
           <div class="shape">
             <img src="assets/img/circle-shape.png" alt="image">
             <img src="assets/img/circle-shape2.png" alt="image">
           </div>
         </div>
       </div>
       <div class="overview-content">
         <div class="content">
           <div class="icon">
             <img src="assets/img/icon4.png" alt="image">
           </div>
           <h3>Contact With Contaminated Surfaces or Objects</h3>
           <p>Contact with contaminated surfaces or objects, also known as fomite transmission, occurs when infectious agents like viruses or bacteria are left on surfaces after an infected person touches them, sneezes, or coughs nearby. These surfaces can include door handles, countertops, mobile devices, or other frequently touched items.</p>

          </div>
       </div>
     </div>
   </div>
   <div class="spread-shape1"><img src="assets/img/spread-shape1.png" alt="image"></div>
   <div class="spread-shape2"><img src="assets/img/spread-shape2.png" alt="image"></div>
 </section>


 <section class="symptoms-area pt-100">
   <div class="container">
     <div class="row align-items-center">
       <div class="col-lg-6 col-md-12">
         <div class="symptoms-image">
           <img src="assets/img/symptoms-img.png" alt="image">
         </div>
       </div>
       <div class="col-lg-6 col-md-12">
         <div class="symptoms-content">
           <span class="sub-title">Symptoms</span>
           <h2>Coronavirus Symptoms</h2>
           <p>Coronavirus symptoms can vary from mild to severe and typically appear 2 to 14 days after exposure. Common symptoms include:</p>
           <ul>
             <li><span><i class="flaticon-tick"></i> Cough</span></li>
             <li><span><i class="flaticon-tick"></i> Fever</span></li>
             <li><span><i class="flaticon-tick"></i> Tiredness</span></li>
             <li><span><i class="flaticon-tick"></i> Headache</span></li>
             <li><span><i class="flaticon-tick"></i> Breath Shortness</span></li>
             <li><span><i class="flaticon-tick"></i> Muscle Pain</span></li>
           </ul>
         </div>
       </div>
     </div>
   </div>
 </section>


 <section class="how-to-protect-area ptb-100">
   <div class="container">
     <div class="section-title">
       <span class="sub-title">Prevention</span>
       <h2>How to Protect Yourself</h2>
     </div>
   </div>
   <div class="container-fluid">
     <div class="row align-items-center">
       <div class="col-lg-5 col-md-12">
         <div class="how-to-protect-content-list">
           <div class="content">
             <div class="text">
               <div class="icon">
                 <i class="flaticon-hand-wash"></i>
               </div>
               <h3>Wash your hands</h3>
               <p>Washing your hands is one of the most effective ways to prevent the spread of germs and infections, including the coronavirus. Proper handwashing involves:</p>
             </div>
           </div>
           <div class="content">
             <div class="text">
               <div class="icon">
                 <i class="flaticon-people"></i>
               </div>
               <h3>Avoid Close Contact</h3>
               <p>Avoiding close contact is crucial in preventing the spread of infectious diseases like the coronavirus. Here are some key practices:

</p>
             </div>
           </div>
           <div class="content">
             <div class="text">
               <div class="icon">
                 <i class="flaticon-home-plan"></i>
               </div>
               <h3>Stay at Home</h3>
               <p>Staying at home is an important measure to reduce the risk of spreading or contracting infectious diseases, including the coronavirus. Key points to follow include:</p>
             </div>
           </div>
           <div class="content">
             <div class="text">
               <div class="icon">
                 <i class="flaticon-face-detection"></i>
               </div>
               <h3>Don’t Touch Your Face</h3>
               <p>Avoiding touching your face is a key practice in preventing the spread of infections. Here’s why and how to manage this:</p>
             </div>
           </div>
           <div class="content">
             <div class="text">
               <div class="icon">
                 <i class="flaticon-mask"></i>
               </div>
               <h3>Wear a Face Mask</h3>
               <p>Wearing a face mask is an effective measure to reduce the spread of respiratory infections, including the coronavirus. Here’s how to properly use a face mask:</p>
             </div>
           </div>
           <div class="content">
             <div class="text">
               <div class="icon">
                 <i class="flaticon-network"></i>
               </div>
               <h3>Avoid Crowded Places</h3>
               <p>Avoiding crowded places is crucial for reducing the risk of spreading or contracting infections. Here’s how to effectively manage this:</p>
             </div>
           </div>
         </div>
       </div>
       <div class="col-lg-7 col-md-12">
         <div class="how-to-protect-img">
           <img src="assets/img/how-to-protect/img.png" alt="image">
         </div>
       </div>
     </div>
   </div>
 </section>


 <section class="cta-area pb-100">
   <div class="container">
     <div class="cta-inner-area">
       <div class="row align-items-center">
         <div class="col-lg-8 col-md-12">
           <div class="row align-items-center">
             <div class="col-lg-5 col-md-5">
               <img src="assets/img/man.png" alt="image">
             </div>
             <div class="col-lg-7 col-md-7">
               <h3>We Operate 24h a day - Every Day!</h3>
               <p>Call us if you have any problems.</p>
             </div>
           </div>
         </div>
         <div class="col-lg-4 col-md-12">
           <div class="cta-btn">
             <a href="tel:+44587154756">
               <i class="flaticon-call"></i>
               <span>Emergency Contact</span>
               +44 587 154756
             </a>
           </div>
         </div>
       </div>
     </div>
   </div>
 </section>


 <?php include "footer.php" ?>