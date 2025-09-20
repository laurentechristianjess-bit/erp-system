<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

</head>
<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .google-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background-color: #fff;
        border: 1px solid #dadce0;
        border-radius: 4px;
        padding: 10px 16px;
        font-size: 14px;
        font-weight: 500;
        color: #3c4043;
        text-decoration: none;
        font-family: 'Roboto', Arial, sans-serif;
        transition: box-shadow 0.2s ease-in-out;
    }

    .google-btn img {
        width: 18px;
        height: 18px;
    }

    .google-btn:hover {
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1),
            0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .custom-alert {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: #f44336;
        color: #fff;
        padding: 10px 15px;
        border-radius: 8px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        font-family: Arial, sans-serif;
        font-size: 14px;
        z-index: 9999;
        opacity: 0;
        transform: translateY(-20px);
        transition: opacity 0.3s ease, transform 0.3s ease;
    }

    .custom-alert.show {
        opacity: 1;
        transform: translateY(0);
    }


    @yield('styles')
</style>

<body>
    <div class="content">
        @yield('content')
    </div>
    <div id="alertBox" class="custom-alert">
        <i class="bi bi-exclamation-triangle"></i>
        <span id="alertMessage"></span>
    </div>



    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/query.min.js') }}"></script>
    <script>
        function showAlert(message) {
            const alertBox = document.getElementById("alertBox");
            alertBox.textContent = message;
            alertBox.classList.add("show");

            // Auto hide after 3 seconds
            setTimeout(() => {
                alertBox.classList.remove("show");
            }, 3000);
        }

        // Disable right-click
        document.addEventListener("contextmenu", function(e) {
            e.preventDefault();
            showAlert("Right click is disabled!");
        });

        // Disable certain key combinations
        document.addEventListener("keydown", function(e) {
            if (e.keyCode == 123) { // F12
                e.preventDefault();
                showAlert("F12 is disabled!");
            }
            if (e.ctrlKey && e.shiftKey && (e.keyCode == 73 || e.keyCode == 74 || e.keyCode == 67)) {
                e.preventDefault();
                showAlert("Inspect is disabled!");
            }
            if (e.ctrlKey && e.keyCode == 85) {
                e.preventDefault();
                showAlert("View Source is disabled!");
            }
            if (e.ctrlKey && e.keyCode == 83) {
                e.preventDefault();
                showAlert("Save Page is disabled!");
            }
        });
    </script>
    @yield('scripts')


</body>

</html>
