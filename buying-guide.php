<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buying Guide - Toyota</title>
    <?php  
    require('inc/links.php');
    ?>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f5f5f5;
        }

        .header {
            background: white;
            padding: 1rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .header img {
            height: 40px;
        }

        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 2rem;
        }

        .accordion {
            margin-bottom: 2rem;
        }

        .accordion-item {
            background: white;
            border-radius: 8px;
            margin-bottom: 1rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .accordion-header {
            padding: 1rem;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #333;
            font-weight: bold;
        }

        .accordion-header:hover {
            background-color: #f8f8f8;
        }

        .accordion-content {
            padding: 0 1rem;
            max-height: 0;
            overflow: hidden;
            transition: 0.3s ease;
        }

        .accordion-content.active {
            padding: 1rem;
            max-height: 500px;
        }

        .arrow {
            transition: transform 0.3s;
        }

        .arrow.active {
            transform: rotate(180deg);
        }

        footer {
            text-align: center;
            padding: 2rem;
            background: white;
            margin-top: 2rem;
        }

        .social-links {
            margin: 1rem 0;
        }

        .social-links a {
            margin: 0 0.5rem;
            color: #333;
            text-decoration: none;
            font-size: 1.5rem;
        }

        .social-links a:hover {
            color: #0078D7;
        }

        .copyright {
            font-size: 0.875rem;
            color: #666;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<?php  
    require('inc/header.php');
?>

    <div class="container">
        <h1>Buying Guide</h1>

        <div class="accordion">
            <div class="accordion-item">
                <div class="accordion-header">
                    Go to the Signup
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <p>Create account and Log in. Go to vehicle site then choose what type of car you want to purchase</p>
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header">
                    Choose Your Vehicle
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <p>Browse the vehicle site and select the type of car you wish to purchase.</p>
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header">
                    Fill Out the Registration Form
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <p>Click "Buy" to proceed to the application form. Fill out the application form accurately, providing all required information. Once you've completed the form, submit it.</p>
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header">
                    Wait for an Email Confirmation
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <p>Check your email for a confirmation email. If you don't receive it, follow up via email or track your application status in your transaction history. Once approved, you'll be automatically scheduled for the date you applied.</p>
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header">
                    Review the Email and Onsite Registration Schedule
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <p>Check your email for a confirmation email. If you don't receive it, follow up via email or track your application status in your transaction history. Once approved, you'll be automatically scheduled for the date you applied.</p>
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header">
                    Onsite Registration Submission
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <p>Once you receive an email confirmation, you can proceed with the onsite registration submission. The requirements for the onsite application are outlined in the "REQUIREMENTS" section. Visit your local Toyota dealer at the scheduled time with all required documents to complete the onsite registration process.</p>
                </div>
            </div>

            <div class="accordion-item">
                <div class="accordion-header">
                    Requirements
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <p>Valid Driver's License</p>
                    <p>Proof of Car Insurance (if available)</p>
                    <p>Proof of Residency</p>
                    <br>
                    <h6><strong>Documents Needed for Buyers Financing a Car:</strong></h6>
                    <p>Pre-Approval Letter</p>
                    <p>Proof of Income</p>
                    <p>Credit Report</p>
                    <br>
                    <h6><strong>Documents Needed for Buyers Paying in Full:</strong></h6>
                    <p>Proof of Funds</p>
                    <p>Cash</p>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="social-links">
            <a href="https://www.facebook.com/TOYOTA.Global" target="_blank"><i class="fab fa-facebook-f"></i></a>
            <a href="https://www.twitter.com/TOYOTA_Global" target="_blank"><i class="fab fa-twitter"></i></a>
            <a href="https://www.instagram.com/toyota/?hl=en" target="_blank"><i class="fab fa-instagram"></i></a>
        </div>
<?php 
    require('inc/footer.php');
?>
    </footer>

    <script>
        document.querySelectorAll('.accordion-header').forEach(button => {
            button.addEventListener('click', () => {
                const content = button.nextElementSibling;
                const arrow = button.querySelector('.arrow');
                
                // Close all other accordion items
                document.querySelectorAll('.accordion-content').forEach(item => {
                    if (item !== content) {
                        item.classList.remove('active');
                    }
                });
                
                document.querySelectorAll('.arrow').forEach(arr => {
                    if (arr !== arrow) {
                        arr.classList.remove('active');
                    }
                });
                
                // Toggle current accordion item
                content.classList.toggle('active');
                arrow.classList.toggle('active');
            });
        });
    </script>
</body>
</html>
