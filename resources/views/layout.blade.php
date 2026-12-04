<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt&display=swap" rel="stylesheet">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <style>
             body {
      font-family: 'Prompt', sans-serif;
      background-color: #f4f4f9;
      margin: 0;
      padding: 0;
      color: #333;
    }

            /* สไตล์สำหรับแถบสเกล (slider) */
            input[type="range"] {
                -webkit-appearance: none;
                width: 100%; /* ความกว้างของแถบ */
                height: 10px; /* ความสูงของแถบ */
                border-radius: 5px; /* มุมของแถบ */
                background: #ddd; /* สีพื้นหลังของแถบ */
                outline: none; /* ลบเส้นขอบ */
                cursor: pointer;
                transition: background 0.3s ease; /* การเปลี่ยนสีเมื่อมีการเลื่อน */
            }
            
    
            /* ปรับแต่ง Track (แถบที่เลื่อน) */
            input[type="range"]::-webkit-slider-runnable-track {
                width: 100%;
                height: 10px;
                border-radius: 5px;
                background: linear-gradient(to right, #ff5f6d, #ffc3a0); สีแบบ Gradient
                /* background: linear-gradient(to right, #70eba7, #edf1ab); สีแบบ Gradient */
            }
    
            /* ปรับแต่ง Thumb (ลูกกลิ้งเลื่อน) */
            input[type="range"]::-webkit-slider-thumb {
                -webkit-appearance: none;
                height: 20px;
                width: 20px;
                border-radius: 50%;
                background: #026116; /* สีของลูกกลิ้ง */
                cursor: pointer;
                transition: background 0.3s ease;
            }
    
            input[type="range"]:focus::-webkit-slider-thumb {
                background: #59e688; /* สีของลูกกลิ้งเมื่อมีการเลือก */
            }
    
            /* Firefox: ปรับแต่ง Track */
            input[type="range"]::-moz-range-track {
                width: 100%;
                height: 10px;
                border-radius: 5px;
                /* background: linear-gradient(to right, #ff5f6d, #ffc3a0); */
                background: linear-gradient(to right, #07aff1, #eed5c7);
            }
    
            /* Firefox: ปรับแต่ง Thumb */
            input[type="range"]::-moz-range-thumb {
                height: 20px;
                width: 20px;
                border-radius: 50%;
                background: #07aff1;
                cursor: pointer;
                transition: background 0.3s ease;
            }
    
            input[type="range"]:focus::-moz-range-thumb {
                background: #07aff1;
            }
    
            /* สำหรับแสดงค่า */
            .score-value {
                margin-top: 10px;
                font-size: 18px;
                /* color: #333; */
                color: #333;
            }
        </style>

        
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-warning">
        <div class="container-fluid">
            <img src="{{ asset('images/logosc.png') }}" alt="Logo" width="40" height="40" class="d-inline-block align-text-top">
            &nbsp;<a class="navbar-brand" href="#">IT Satisfaction Faculty of Science</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
                aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">

            </div>
        </div>
    </nav>
    <div class="container py-2">
        @yield('content')
    </div>
</body>
</html>