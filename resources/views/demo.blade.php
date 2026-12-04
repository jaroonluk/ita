<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://fonts.googleapis.com/css2?family=Prompt&display=swap" rel="stylesheet"> 

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

        

  <style>
    body {
      font-family: 'Prompt', sans-serif;
      /* display: flex; */
      min-height: 100vh;
      margin: 0;
      height: 100vh; /* ให้หน้าจอสูงเต็มพื้นที่ */
      justify-content: center; /* จัดกึ่งกลางแนวนอน */
      align-items: center; /* จัดกึ่งกลางแนวตั้ง */
       /* background-color: #f4f4f9; */
    }

    .rating-container {
      text-align: center;
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .stars {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin-bottom: 15px;
    }

    .star {
      font-size: 2rem;
      cursor: pointer;
      color: #ccc;
      transition: color 0.3s;
    }

    .star:hover,
    .star.selected {
      color: #f5b301;
    }

    .result {
      font-size: 1.2rem;
      color: #555;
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

    <form action="{{ route('demo.store') }}" method="POST">
      {{-- <form action="#" method="POST"> --}}
      {{-- <form action="{{ route('demo.update') }}" method="POST"> --}}
      {{-- <form action="{{ route('update', $surveySC->id) }}" method="POST"> --}}

        {{-- <form method="POST" action="{{route('update',$blog->id)}}"> --}}
          

      @csrf
  <div class="rating-container">
    <h2>ระดับความพึงพอใจต่อการใช้งานระบบสารสนเทศ</h2>
    <div class="stars">     
      <span class="star" data-value="01">&#9733;</span>
      <span class="star" data-value="02">&#9733;</span>
      <span class="star" data-value="03">&#9733;</span>
      <span class="star" data-value="04">&#9733;</span>
      <span class="star" data-value="05">&#9733;</span>
      <span class="star" data-value="06">&#9733;</span>
      <span class="star" data-value="07">&#9733;</span>
      <span class="star" data-value="08">&#9733;</span>
      <span class="star" data-value="09">&#9733;</span>
      <span class="star" data-value="10">&#9733;</span>
    </div>


    <input type="hidden" id="rating" name="rating" value="">

    <h2>รหัสโปรแกรมที่ประเมิน</h2>
    <input type="text" id="id" name="id" value="{{$id}}">
    <input type="text" id="url" name="url" value="{{$app_url}}">

    <h2>username</h2>
    <input type="text" id="username" name="username">

    
    {{-- <h2>status</h2> --}}
    <input type="hidden" id="status1" name="status1" value="1">

    <h2>Years</h2>
    <input type="text" id="years" name="years">
    
    {{-- <h2>STARE</h2>
        <input type="text" id="rating" name="rating"> --}}
        {{-- <h2>STARE</h2>
        <input type="text" id="rating" name="rating" value=""> --}}

    <p class="result" id="result">คะแนนที่เลือก: 5 คะแนน</p>

            <label>
              <input type="radio" name="typepeple" value="1" checked> บุคลากรประเภทวิชาการ
          </label>
          <label>
              <input type="radio" name="typepeple" value="2"> บุคลากรประเภทสนับสนุน
          </label>
          <br>
          <label>
              <input type="radio" name="typepeple" value="3"> นักศึกษานระดับปริญญาตรี
          </label>
          
          <label>
              <input type="radio" name="typepeple" value="4"> นักศึกษาระดับบัณฑิตศึกษา
          </label>
          <label>
              <input type="radio" name="typepeple" value="5"> บุคคลทั่วไป
          </label>

<br><br>
    <textarea name="comment" rows="10" cols="50">
        ข้อเสนอแนะเพิ่มเติม
      </textarea>
<br>
      <button type="submit" class="btn btn-primary">ส่งคะแนน</button>

  </div>

    </form>

  {{-- <script>
    const stars = document.querySelectorAll('.star');
    const result = document.getElementById('result');
    const defaultRating = 5; // ค่า Default

    // ตั้งค่าค่า default
    stars.forEach((star, index) => {
      if (index < defaultRating) {
        star.classList.add('selected');
      }
    });

    stars.forEach(star => {
      star.addEventListener('click', () => {
        // Remove selected class from all stars
        stars.forEach(s => s.classList.remove('selected'));

        // Add selected class to the clicked star and previous ones
        star.classList.add('selected');
        const ratingValue = star.getAttribute('data-value');
        for (let i = 0; i < ratingValue; i++) {
          stars[i].classList.add('selected');
        }

        // Display the result
        result.textContent = `คะแนนที่เลือก: ${ratingValue} คะแนน ${ratingValue > 1 ? '' : ''}`;
        


      });
    });
  </script> --}}
  {{-- //////////////////////////////////////////////////////////////// --}}
   <script>
    const stars = document.querySelectorAll('.star');
    const result = document.getElementById('result');
    const defaultRating = 5; // ค่า Default

    // ตั้งค่าค่า default
    stars.forEach((star, index) => {
      if (index < defaultRating) {
        star.classList.add('selected');
      }
    });

    stars.forEach(star => {
      star.addEventListener('click', () => {
        // Remove selected class from all stars
        stars.forEach(s => s.classList.remove('selected'));

        // Add selected class to the clicked star and previous ones
        star.classList.add('selected');
        const ratingValue = star.getAttribute('data-value');
        for (let i = 0; i < ratingValue; i++) {
          stars[i].classList.add('selected');
        }

        // Display the result
        result.textContent = `คะแนนที่เลือก: ${ratingValue} คะแนน ${ratingValue > 1 ? '' : ''}`;

                   // ตั้งค่าให้กับ input hidden
                   star.getElementById('rating').value = value;


      });
    });
  </script>
  {{-- //////////////////////////////////////////////////////////////// --}}
  <style>
    .stars span {
        font-size: 30px;
        cursor: pointer;
        color: gray;
    }
    .stars span.selected {
        color: gold;
    }
</style>

<script>
    document.querySelectorAll('.stars span').forEach(star => {
        star.addEventListener('click', function () {
            // ลบคลาส selected ออกจากดาวทั้งหมด
            document.querySelectorAll('.stars span').forEach(s => s.classList.remove('selected'));

            // เพิ่มคลาส selected จนถึงดาวที่ถูกคลิก
            this.classList.add('selected');
            let value = this.getAttribute('data-value');
            document.querySelectorAll('.stars span').forEach(s => {
                if (s.getAttribute('data-value') <= value) {
                    s.classList.add('selected');
                }
            });

            // ตั้งค่าให้กับ input hidden
            document.getElementById('rating').value = value;
        });
    });
</script>
    
  {{-- //////////////////////////////////////////////////////////////// --}}
</body>
</html>
