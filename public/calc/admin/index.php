<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- fave-icon  -->
    <link rel="shortcut icon" href="assets/images/icon/fave-icon.png" type="image/png">

    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@300;400;500;600;700;900&amp;display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/slick.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">

</head>

<body>

    <div class="sign-up-top">

        <div class="sign-up-main">
            
            <div class="sign-up-text">
                <h2>Admin Login </h2>
                
            </div>

            

            

            <div class="sign-up-from">
            <div class="sign-up-from-item">
            <div id="responseMessage"></div>
    <form id="signInForm">
        <div class="sign-up-from-inner">
            <input type="email" class="form-control" id="usernameEmail" name="username" placeholder="Username" required>
        </div>
        <input type="hidden" name="admin" value="1"/>
        <div class="sign-up-from-inner">
            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
            <div class="icon">
                <span>
                    <!-- You can replace this SVG with your desired icon -->
                    <svg width="22" height="20" viewBox="0 0 22 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M2 1L20 19" stroke="#718096" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M9.58445 8.58691C9.20917 8.96193 8.99823 9.47067 8.99805 10.0012C8.99786 10.5317 9.20844 11.0406 9.58345 11.4159C9.95847 11.7912 10.4672 12.0021 10.9977 12.0023C11.5283 12.0025 12.0372 11.7919 12.4125 11.4169" stroke="#718096" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M8.363 3.36506C9.22042 3.11978 10.1082 2.9969 11 3.00006C15 3.00006 18.333 5.33306 21 10.0001C20.222 11.3611 19.388 12.5241 18.497 13.4881M16.357 15.3491C14.726 16.4491 12.942 17.0001 11 17.0001C7 17.0001 3.667 14.6671 1 10.0001C2.369 7.60506 3.913 5.82506 5.632 4.65906" stroke="#718096" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="sign-up-btn">
                <button type="button" class="btn-one" id="submitButton">Sign In</button>
        </div>
    </form>
</div>

<!-- Feedback Messages (Optional) -->


            </div>

        </div>
        <div class="sign-up-main-two">

            <div class="sign-up-main-two-item">
                <div class="sign-up-img">
                    <img src="assets/images/sign-up.svg" alt="img">
                </div>

                <div class="sign-up-main-two-item-text">
                    <h2> Easy and Fast</h2>
                    
                </div>
            </div>


        </div>

    </div>





    <script src="assets/js/jquery-3.6.3.min.js"></script>
    <script src="assets/js/slick.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/custom.js"></script>
    

    <script>
$(document).ready(function() {
    $('#submitButton').click(function(e) {
        // Prevent default form submission
        e.preventDefault();

        // Serialize the form data
        var formData = $('#signInForm').serialize(); // Serializes the form into a query string

        // Send AJAX request using jQuery's $.ajax()
        $.ajax({
            url: 'docs/functions.php', // Your PHP handler URL
            type: 'POST',
            data: formData,  // Send form data
            success: function(response) {
                // On success, display the response data in the responseMessage div
                $('#responseMessage').html(response);
                // window.location.href="career.php";
            },
            error: function(xhr, status, error) {
                // Handle any errors during the request
                $('#responseMessage').html('Error submitting form!');
            }
        });
    });
});

</script>
</body>
</html>