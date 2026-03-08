<?php

require_once __DIR__ . '/vendor/autoload.php'; // Load Composer's autoloader to be used in Google API Client Library and PHPMailer

use PHPMailer\PHPMailer\PHPMailer;

session_start();
if(!isset($_SESSION['email']) || $_SESSION['email'] != 'support@holidaypermit.com' ){
die(header("location:./admin-logout"));
}

?>


<?php 

function escape($string){
   return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="../email_assets/"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=3.0, shrink-to-fit=no, user-scalable=yes">
    <meta name="handheldfriendly" content="yes">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Message user</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="../email_assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="../email_assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../email_assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="../email_assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../email_assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <link rel="stylesheet" href="../email_assets/vendor/libs/apex-charts/apex-charts.css" />

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="../email_assets/vendor/js/helpers.js"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="../email_assets/js/config.js"></script>

    <style>
    .dark-mode {
      background: #000;
      filter: invert(1) hue-rotate(180deg)
    }
    </style>

  </head>

  <body>
      
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->

        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
            <a href="admindashboard" class="app-brand-link">              
              <span class="app-brand-text demo menu-text fw-bolder ms-2" style="color:#FD7E14">HP  admin</span>
            </a>
            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
              <i class="bx bx-chevron-left bx-sm align-middle"></i>
            </a>
          </div>

          <div class="menu-inner-shadow"></div>

          <ul class="menu-inner py-1">
            <!-- Dashboard -->
            <li class="menu-item active">
              <a href="admindashboard.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-power-off me-2"></i>
                <div data-i18n="Analytics">Logout</div>
              </a>
            </li>
          </ul>
        </aside>
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->

          <nav
            class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
            id="layout-navbar"
          >
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
              <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                <i class="bx bx-menu bx-sm"></i>
              </a>
            </div>

            <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
              <!-- Search -->
              <div class="navbar-nav align-items-center">
                <div class="nav-item d-flex align-items-center">
                  <i class="bx bx-search fs-4 lh-0"></i>
                  <input
                    type="text"
                    class="form-control border-0 shadow-none"
                    placeholder="Search..."
                    aria-label="Search..."
                  />
                </div>
              </div>
              <!-- /Search -->

              <ul class="navbar-nav flex-row align-items-center ms-auto">
                <!-- Place this tag where you want the button to render. -->
                <li class="nav-item lh-1 me-3">
                  <a href="account-settings.php"
                    data-icon="octicon-star" 
                    data-size="large"
                    data-show-count="true"
                    aria-label="Star themeselection/Sahmax-html-admin-template-free on GitHub">
                    <span class="" style="text-transform:capitalize">Welcome Admin</span></a>
                </li>

                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                  <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                      <img src="images/logo.png" alt class="w-px-40 rounded-circle" />
                    </div>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                      <a class="dropdown-item" href="#">
                        <div class="d-flex">
                          <div class="flex-shrink-0 me-3">
                            <div class="avatar avatar-online">
                             <img src="images/hero_1.jpg" alt class="w-px-40 rounded-circle" />
                            </div>
                          </div>
                          <div class="flex-grow-1">
                            <span class="fw-semibold d-block" style="text-transform:capitalize">HP  admin</span>
                             <small class="text-muted">Admin Account</small><br>
                             <small class="text-muted" style="font-size:12px";>Connected</small>
                          </div>
                        </div>
                      </a>
                    </li>
                    <li>
                      <div class="dropdown-divider"></div>
                    </li>
                    <li>
                      <a class="dropdown-item" href="../logout.php">
                        <i class="bx bx-power-off me-2"></i>
                        <span class="align-middle">Log Out</span>
                      </a>
                    </li>
                  </ul>
                </li>
                <!--/ User -->
              </ul>
            </div>
          </nav>

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Account Update /</span> Client</h4>

              <div class="row">
                <div class="col-md-12">
                  <ul class="nav nav-pills flex-column flex-md-row mb-3">
                    <li class="nav-item">
                      <a class="nav-link" href="javascript:void(0);"><i class="bx bx-cog me-1"></i> Account</a>
                    </li>
                    <li class="nav-item">
                      <?php echo"<a class='nav-link active' href='admin-message-user'><i class='bx bx-message'></i>Message User</a>"; ?>
                    </li>
                  </ul>
                    
                    
                        <?php 
                        
                        if(isset($_GET['uid'])){
                            $uid = $_GET['uid'];
                        }
                        
                        if(isset($_POST['submit'])){
                        
                            $subject = $_POST['subject'];
                            $salutation = $_POST['salutation'] ?? ''; // New field for customer name
                            $messagebodyone = $_POST['messagebodyone'];
                            $messagebodytwo = $_POST['messagebodytwo'];
                            $messagebodythree = $_POST['messagebodythree'];
                            $useremail = $_POST['useremail'];
                            $template_type = $_POST['template_type'] ?? 'vacation'; // New field to choose template type
                        
                            $error = false;
                            if(!isset($subject) || trim($subject) == '') {
                                echo"<div class='alert alert-danger'>You cannot send an empty subject</div>";
                                $error = true;			
                            }
                            if(!isset($messagebodyone) || trim($messagebodyone) == '') {
                                echo"<div class='alert alert-danger'>You cannot send an empty first paragraph</div>";  
                                $error = true;			
                            }
                            if(!isset($useremail) || trim($useremail) == '') {
                                echo"<div class='alert alert-danger'>No target client</div>";  
                                $error = true;			
                            }
                        
                            if(!$error){
                                
                                // Create a new PHPMailer instance
                                $mail = new PHPMailer(true);
                            
                                // Server settings
                                $mail->isSMTP(); // Set mailer to use SMTP
                                $mail->Host = 'smtp.hostinger.com'; // Specify main SMTP server
                                $mail->SMTPAuth = true; // Enable SMTP authentication
                                $mail->Username = 'support@holidaypermit.com'; // SMTP username (your email address)
                                $mail->Password = 'Alabastar08160$'; // SMTP password (replace with an environment variable if possible)
                                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Enable SSL encryption
                                $mail->Port = 465;
                            
                                // Email Headers
                                $mail->setFrom('support@holidaypermit.com', 'Holiday Permit');
                                $mail->addReplyTo('support@holidaypermit.com', 'Holiday Permit');
                                $mail->addAddress($useremail); // Recipient email
                            
                                // Choose template based on template_type
                                if($template_type == 'vacation') {
                                    // New Family Vacation Template
                                    $emailContent = "<!DOCTYPE html>
                                    <html lang='en'>
                                    
                                    <head>
                                        <meta charset='UTF-8'>
                                        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                                        <title>$subject</title>
                                        <!--[if mso]>
                                        <noscript>
                                            <xml>
                                                <o:OfficeDocumentSettings>
                                                    <o:PixelsPerInch>96</o:PixelsPerInch>
                                                </o:OfficeDocumentSettings>
                                            </xml>
                                        </noscript>
                                        <![endif]-->
                                        <style type='text/css'>
                                            @media only screen and (max-width: 600px) {
                                                .email-container {
                                                    width: 100% !important;
                                                    max-width: 100% !important;
                                                }
                                    
                                                .content-padding {
                                                    padding: 20px !important;
                                                }
                                    
                                                .header-padding {
                                                    padding: 20px !important;
                                                }
                                    
                                                .footer-padding {
                                                    padding: 20px !important;
                                                }
                                    
                                                .feature-cell {
                                                    width: 100% !important;
                                                    display: block !important;
                                                    padding: 10px !important;
                                                }
                                    
                                                .feature-box {
                                                    margin-bottom: 10px !important;
                                                }
                                    
                                                .cta-button {
                                                    padding: 12px 25px !important;
                                                    font-size: 14px !important;
                                                }
                                    
                                                .main-title {
                                                    font-size: 22px !important;
                                                }
                                    
                                                .header-title {
                                                    font-size: 24px !important;
                                                }
                                    
                                                .special-offer {
                                                    padding: 20px !important;
                                                }
                                            }
                                    
                                            @media only screen and (max-width: 480px) {
                                                .content-padding {
                                                    padding: 15px !important;
                                                }
                                    
                                                .header-padding {
                                                    padding: 15px !important;
                                                }
                                    
                                                .footer-padding {
                                                    padding: 15px !important;
                                                }
                                    
                                                .main-title {
                                                    font-size: 20px !important;
                                                }
                                    
                                                .header-title {
                                                    font-size: 22px !important;
                                                }
                                    
                                                .feature-title {
                                                    font-size: 16px !important;
                                                }
                                    
                                                .special-offer {
                                                    padding: 15px !important;
                                                }
                                    
                                                .special-offer h3 {
                                                    font-size: 18px !important;
                                                }
                                    
                                                .special-offer p {
                                                    font-size: 14px !important;
                                                }
                                            }
                                        </style>
                                    </head>
                                    
                                    <body style='margin: 0; padding: 0; font-family: Arial, Helvetica, sans-serif; background-color: #f4f4f4;'>
                                        <!-- Email Container -->
                                        <table role='presentation' cellspacing='0' cellpadding='0' border='0' width='100%'
                                            style='background-color: #f4f4f4;'>
                                            <tr>
                                                <td align='center' style='padding: 20px 0;'>
                                                    <!-- Main Email Table -->
                                                    <table role='presentation' cellspacing='0' cellpadding='0' border='0' width='100%'
                                                        class='email-container'
                                                        style='background-color: #ffffff; max-width: 600px; margin: 0 auto; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);'>
                                    
                                                        <!-- Header -->
                                                        <tr>
                                                            <td style='padding: 0;'>
                                                                <table role='presentation' cellspacing='0' cellpadding='0' border='0' width='100%'>
                                                                    <tr>
                                                                        <td class='header-padding'
                                                                            style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px 40px; text-align: center; border-radius: 8px 8px 0 0;'>
                                                                            <h1 class='header-title'
                                                                                style='margin: 0; color: #ffffff; font-size: 28px; font-weight: bold; line-height: 1.2;'>
                                                                                🌴 Holiday Permit
                                                                            </h1>
                                                                            <p style='margin: 10px 0 0 0; color: #ffffff; font-size: 16px; opacity: 0.9;'>
                                                                                Creating Unforgettable Family Memories
                                                                            </p>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                    
                                                        <!-- Hero Section -->
                                                        <tr>
                                                            <td style='padding: 0;'>
                                                                <img src='https://holidaypermit.com/email_assets/images/vacation.jpg'
                                                                    alt='Happy family on tropical beach vacation'
                                                                    style='width: 100%; height: auto; max-height: 250px; object-fit: cover; display: block; border: 0;'>
                                                            </td>
                                                        </tr>
                                    
                                                        <!-- Main Content -->
                                                        <tr>
                                                            <td class='content-padding' style='padding: 40px;'>
                                                                <h2 class='main-title'
                                                                    style='margin: 0 0 20px 0; color: #333333; font-size: 24px; font-weight: bold; text-align: center;'>
                                                                    $subject ✈️
                                                                </h2>
                                    
                                                                <p
                                                                    style='margin: 0 0 20px 0; color: #555555; font-size: 16px; line-height: 1.6; text-align: center;'>
                                                                    $salutation
                                                                </p>
                                    
                                                                <p style='margin: 0 0 25px 0; color: #555555; font-size: 16px; line-height: 1.6;'>
                                                                    $messagebodyone
                                                                </p>
                                    
                                                                <p style='margin: 0 0 25px 0; color: #555555; font-size: 16px; line-height: 1.6;'>
                                                                    $messagebodytwo
                                                                </p>
                                    
                                                                <p style='margin: 0 0 25px 0; color: #555555; font-size: 16px; line-height: 1.6;'>
                                                                    $messagebodythree
                                                                </p>
                                    
                                                                <!-- Features Grid -->
                                                                <table role='presentation' cellspacing='0' cellpadding='0' border='0' width='100%'
                                                                    style='margin: 30px 0;'>
                                                                    <tr>
                                                                        <td class='feature-cell' width='50%' style='padding: 15px; vertical-align: top;'>
                                                                            <div class='feature-box'
                                                                                style='text-align: center; padding: 20px; background-color: #f8f9ff; border-radius: 8px; margin-bottom: 15px;'>
                                                                                <h3 class='feature-title'
                                                                                    style='margin: 0 0 10px 0; color: #667eea; font-size: 18px;'>🏖️ Beach
                                                                                    Paradise</h3>
                                                                                <p style='margin: 0; color: #666666; font-size: 14px; line-height: 1.5;'>
                                                                                    Crystal clear waters and pristine sandy beaches perfect for family fun
                                                                                </p>
                                                                            </div>
                                                                        </td>
                                                                        <td class='feature-cell' width='50%' style='padding: 15px; vertical-align: top;'>
                                                                            <div class='feature-box'
                                                                                style='text-align: center; padding: 20px; background-color: #f8f9ff; border-radius: 8px; margin-bottom: 15px;'>
                                                                                <h3 class='feature-title'
                                                                                    style='margin: 0 0 10px 0; color: #667eea; font-size: 18px;'>🎢
                                                                                    Adventure Parks</h3>
                                                                                <p style='margin: 0; color: #666666; font-size: 14px; line-height: 1.5;'>
                                                                                    Thrilling attractions and entertainment for all ages and interests
                                                                                </p>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class='feature-cell' width='50%' style='padding: 15px; vertical-align: top;'>
                                                                            <div class='feature-box'
                                                                                style='text-align: center; padding: 20px; background-color: #f8f9ff; border-radius: 8px;'>
                                                                                <h3 class='feature-title'
                                                                                    style='margin: 0 0 10px 0; color: #667eea; font-size: 18px;'>🍽️ Family
                                                                                    Dining</h3>
                                                                                <p style='margin: 0; color: #666666; font-size: 14px; line-height: 1.5;'>
                                                                                    Kid-friendly restaurants with cuisines everyone will love
                                                                                </p>
                                                                            </div>
                                                                        </td>
                                                                        <td class='feature-cell' width='50%' style='padding: 15px; vertical-align: top;'>
                                                                            <div class='feature-box'
                                                                                style='text-align: center; padding: 20px; background-color: #f8f9ff; border-radius: 8px;'>
                                                                                <h3 class='feature-title'
                                                                                    style='margin: 0 0 10px 0; color: #667eea; font-size: 18px;'>🏨 Comfort
                                                                                    Stay</h3>
                                                                                <p style='margin: 0; color: #666666; font-size: 14px; line-height: 1.5;'>
                                                                                    Spacious family suites with all the amenities you need
                                                                                </p>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                    
                                                                <!-- Special Offer -->
                                                                <div class='special-offer'
                                                                    style='background: linear-gradient(135deg, #ff9a56 0%, #ffad56 100%); padding: 25px; border-radius: 8px; text-align: center; margin: 30px 0;'>
                                                                    <h3 style='margin: 0 0 15px 0; color: #ffffff; font-size: 20px; font-weight: bold;'>
                                                                        🎉 Special Family Package Deal!
                                                                    </h3>
                                                                    <p style='margin: 0 0 15px 0; color: #ffffff; font-size: 16px; line-height: 1.4;'>
                                                                        Book now and save up to <strong>30% OFF</strong> on your family vacation
                                                                    </p>
                                                                    <p style='margin: 0; color: #ffffff; font-size: 14px; opacity: 0.9;'>
                                                                        Limited time offer
                                                                    </p>
                                                                </div>
                                    
                                                                <!-- CTA Button -->
                                                                <div style='text-align: center; margin: 35px 0;'>
                                                                    <a href='https://www.holidaypermit.com/book-now.php' class='cta-button'
                                                                        style='display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #ffffff; text-decoration: none; padding: 15px 40px; border-radius: 50px; font-weight: bold; font-size: 16px; text-align: center; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);'>
                                                                        Book Your Adventure Now! 🎫
                                                                    </a>
                                                                </div>
                                    
                                                                <!-- Testimonial -->
                                                                <div
                                                                    style='background-color: #f8f9fa; padding: 20px; border-radius: 8px; border-left: 4px solid #667eea; margin: 30px 0;'>
                                                                    <p
                                                                        style='margin: 0 0 15px 0; color: #555555; font-size: 15px; line-height: 1.6; font-style: italic;'>
                                                                        \"Our family had the most amazing time! The kids are still talking about it weeks
                                                                        later. Everything was perfectly organized and stress-free.\"
                                                                    </p>
                                                                    <p style='margin: 0; color: #667eea; font-size: 14px; font-weight: bold;'>
                                                                        ⭐⭐⭐⭐⭐ - The Johnson Family
                                                                    </p>
                                                                </div>
                                    
                                                                <p style='margin: 20px 0 0 0; color: #555555; font-size: 16px; line-height: 1.6;'>
                                                                    Questions? Our friendly family travel experts are here to help you plan the perfect
                                                                    getaway. Simply reply to this email.
                                                                </p>
                                                            </td>
                                                        </tr>
                                    
                                                        <!-- Footer -->
                                                        <tr>
                                                            <td class='footer-padding'
                                                                style='background-color: #2c3e50; padding: 30px 40px; text-align: center; border-radius: 0 0 8px 8px;'>
                                                                <p style='margin: 0 0 15px 0; color: #ffffff; font-size: 16px; font-weight: bold;'>
                                                                    Holiday Permit
                                                                </p>
                                                                <p style='margin: 0 0 15px 0; color: #bdc3c7; font-size: 14px; line-height: 1.4;'>
                                                                    📧 Support@holidaypermit.com
                                                                </p>
                                    
                                                                <p style='margin: 15px 0 0 0; color: #95a5a6; font-size: 12px; line-height: 1.4;'>
                                                                    You received this email because you subscribed to Holiday Permit newsletters.<br>
                                                                    <a href='https://www.holidaypermit.com/unsubscribe.php'
                                                                        style='color: #95a5a6; text-decoration: underline;'>Unsubscribe</a>
                                                                </p>
                                                            </td>
                                                        </tr>
                                                    </table>
                                    
                                                    <!-- Anti-spam text -->
                                                    <div style='display: none; max-height: 0; overflow: hidden; opacity: 0;'>
                                                        Family vacation packages tropical beach resort adventure parks kids activities summer holidays
                                                        travel deals booking paradise destinations family-friendly accommodations
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </body>
                                    
                                    </html>";
                                    
                                } else {
                                    // Original Template (fallback)
                                    $emailContent = "<!DOCTYPE html>
                                    <html lang='en'>
                                    
                                    <head>
                                        <meta charset='utf-8'>
                                        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                                        <title>$subject</title>
                                        <style>
                                            @import url('https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap');
                                    
                                            body {
                                                background-color: #F4F6F8;
                                                margin: 0;
                                                padding: 0;
                                                font-family: 'Lato', Helvetica, Arial, sans-serif;
                                            }
                                    
                                            .email-container {
                                                max-width: 600px;
                                                margin: 10px auto;
                                                background: #ffffff;
                                                border-radius: 8px;
                                                padding: 0;
                                                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                                                text-align: center;
                                                border-top: 5px solid #6E66C7;
                                                border-bottom: 1px solid #ddd;
                                            }
                                    
                                            .email-container h1,
                                            h2 {
                                                color: #6E66C7;
                                                text-align: center;
                                                font-size: 22px;
                                            }
                                    
                                            .email-container .button {
                                                background-color: #6E66C7;
                                                color: white;
                                                padding: 13px 30px;
                                                border-radius: 6px;
                                                border: none;
                                                font-size: 14px;
                                                font-weight: 600;
                                                margin-bottom: 20px;
                                                cursor: pointer;
                                            }
                                    
                                            .email-container .button:hover {
                                                background-color: #574db8;
                                            }
                                    
                                            p {
                                                color: #555;
                                                text-align: center;
                                                font-size: 15px;
                                                line-height: 1.6;
                                            }
                                    
                                            .footer-container {
                                                max-width: 600px;
                                                background: #6E66C7;
                                                margin: 0 auto;
                                                padding: 15px;
                                                text-align: center;
                                                border-radius: 0 0 8px 8px;
                                            }
                                    
                                            .footer-container p {
                                                font-size: 13px;
                                                color: #f4f6f8;
                                                margin: 5px 0;
                                            }
                                    
                                            .footer-container a {
                                                color: #ffffff;
                                                font-weight: bold;
                                                text-decoration: none;
                                            }
                                        </style>
                                    </head>
                                    
                                    <body>
                                    
                                        <div class='email-container'>
                                            <h1>$subject</h1>
                                            <p>$salutation</p>
                                            <p>$messagebodyone</p>
                                            <p>$messagebodytwo</p>
                                            <p>$messagebodythree</p>
                                    
                                            <h2>Discover the World with Holiday Permit</h2>
                                            <p>At <strong>Holiday Permit</strong>, we make every trip unforgettable. From flights and hotel bookings to
                                                personalized holiday packages, we ensure your travel experience is seamless and stress-free.</p>
                                            <a href='https://holidaypermit.com/book-now.php'><button class='button'>PLAN YOUR TRIP</button></a>
                                    
                                            <h2>Need Assistance?</h2>
                                            <p>Our team is always ready to help you plan your next adventure. Don’t hesitate to reach out—we’ll guide you
                                                every step of the way.</p>
                                        </div>
                                    
                                        <div class='footer-container'>
                                            <p>Contact us at <a href='mailto:support@holidaypermit.com'>support@holidaypermit.com</a></p>
                                            <p>&copy; Holiday Permit. All Rights Reserved.</p>
                                        </div>
                                    
                                    </body>
                                    
                                    </html>";
                                }
                                
                                // Assign the HTML content to PHPMailer
                                $mail->Body = $emailContent;
                                $mail->isHTML(true); // Set email format to HTML
                                $mail->Subject = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
                                $mail->AltBody = strip_tags($emailContent); // Fallback text version
                        
                                // Attempt to send the email
                                if ($mail->send()) {
                                    echo"<p style='color:green'>Mail has been sent to $useremail</p>";
                                } else {
                                    echo"<p style='color:red'>Failed to send email to $useremail</p>";
                                }
                            }
                                
                        }
                        
                        ?>                    
                    <div class="card mb-4">
                    <hr class="my-0" />
                    <h5 class="card-header" style="text-transform:capitalize">Send Message</h5>
                    <div class="card-body">
                      <form id="formAccountSettings" method="POST" action="" onsubmit="return true">
                        <div class="row">

                          <div class="mb-3 col-md-6">
                            <label for="state" class="form-label">Subject</label>
                            <textarea id="subject" name="subject" rows="4" cols="50" class="form-control" placeholder="Subject" /></textarea>
                          </div>
                        <div class="mb-3 col-md-6">
                            <label for="state" class="form-label">Salutation</label>
                            <textarea id="message" name="salutation" rows="4" cols="50" class="form-control" placeholder="Message Salutation" /></textarea>
                        </div>
                          <div class="mb-3 col-md-6">
                            <label for="state" class="form-label">Message Body (paragraph 1)</label>
                            <textarea id="message" name="messagebodyone" rows="4" cols="50" class="form-control" placeholder="Message Body" /></textarea>
                        </div>
                          <div class="mb-3 col-md-6">
                            <label for="state" class="form-label">Message Body (paragraph 2 - Bold Text)</label>
                            <textarea id="message" name="messagebodytwo" rows="4" cols="50" class="form-control" placeholder="Message Body" /></textarea>
                        </div>
                          <div class="mb-3 col-md-6">
                            <label for="state" class="form-label">Message Body (paragraph 3)</label>
                            <textarea id="message" name="messagebodythree" rows="4" cols="50" class="form-control" placeholder="Message Body" /></textarea>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="state" class="form-label">Select Email Template</label>
                        <select name="template_type" class="form-control">
                            <option value="vacation">Family Vacation Template</option>
                            <option value="original">Vacation Template</option>
                        </select>
                        </div>
                          <div class="mb-3 col-md-6">
                            <label for="state" class="form-label">Email</label>
                            <textarea id="useremail" name="useremail" rows="1" cols="20" class="form-control" placeholder="Email" /></textarea>
                        </div>
                        <div class="mt-2">
                          <button type="submit" name="submit" class="btn btn-primary me-2">Send Email</button>
                          <button type="reset" class="btn btn-outline-secondary">Clear form</button>
                        </div>
                      </form>
                      </div>
                      </div>
                    </div>
                    <!-- /Account -->
                  </div>
              
                </div>
              </div>
            </div>
            
            <!-- / Content -->

            
            <!-- JS script to turn on dark mode -->
            <script>

            // On page load set the theme.
            (function() {
            let onpageLoad = localStorage.getItem("theme") || "";
            let element = document.body;
            element.classList.add(onpageLoad);
            document.getElementById("theme").textContent =
            localStorage.getItem("theme") || "light";
            })();

            function themeToggle() {
            let element = document.body;
            element.classList.toggle("dark-mode");

            let theme = localStorage.getItem("theme");
            if (theme && theme === "dark-mode") {
            localStorage.setItem("theme", "");
            } else {
            localStorage.setItem("theme", "dark-mode");
            }

            document.getElementById("theme").textContent = localStorage.getItem("theme");
            }

            </script>

             <!-- Footer -->
                <footer class="footer bg-light">
                  <div
                    class="container-fluid d-flex flex-md-row flex-column justify-content-between align-items-md-center gap-1 container-p-x py-3"
                  >
                    <div>
                      <a
                        href="javascript:void(0)"
                        class="footer-text fw-bolder"
                        >Holidaypermit</a>
                      &copy;<script>document.write(new Date().getFullYear());</script> All Rights Reserved. 
                    </div>
                    <div>
                      <div class="form-check form-control-sm footer-link me-3">
                        <div class="buy-now" onclick="themeToggle()">
                        <label class="form-check-label" for="customCheck2"><i class="bx bx-moon me-2"></i>Dark Mode</label>
                        </div>
                      </div>   
                      
                      <div class="dropdown dropup footer-link me-3">
                        <button
                          type="button"
                          class="btn btn-sm btn-outline-secondary dropdown-toggle"
                          data-bs-toggle="dropdown"
                          aria-haspopup="true"
                          aria-expanded="false"
                        >
                          Naira (&#8358;)
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                          <a class="dropdown-item" href="javascript:void(0);">Default Currency</a>
                        </div>
                      </div>
                      <a href="logout" class="btn btn-sm btn-outline-danger"
                        ><i class="bx bx-log-out-circle"></i> Logout</a
                      >
                    </div>
                  </div>
                </footer>
              <!--/ Footer -->

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    <!-- build:js email_assets/vendor/js/core.js -->
    <script src="../email_assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../email_assets/vendor/libs/popper/popper.js"></script>
    <script src="../email_assets/vendor/js/bootstrap.js"></script>
    <script src="../email_assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="../email_assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->

    <!-- Main JS -->
    <script src="../email_assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="../email_assets/js/pages-account-settings-account.js"></script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>