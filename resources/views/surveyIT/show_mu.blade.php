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
            height: 100vh;
            /* ให้หน้าจอสูงเต็มพื้นที่ */
            justify-content: center;
            /* จัดกึ่งกลางแนวนอน */
            align-items: center;
            /* จัดกึ่งกลางแนวตั้ง */
            /* background-color: #f4f4f9; */

            /* display: flex; */
            justify-content: center;
            align-items: center;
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

        select {
            width: 250px; /* กำหนดความกว้างที่ 250px */
            padding: 8px; /* เพิ่ม padding เพื่อให้ดูสบายตามากขึ้น */
            font-size: 16px; /* ขนาดตัวอักษร */
            border-radius: 5px; /* มุมมน */
            border: 1px solid #ccc; /* กำหนดเส้นขอบ */
        }

    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-warning">
        <div class="container-fluid">
            <img src="{{ asset('images/logosc.png') }}" alt="Logo" width="40" height="40"
                class="d-inline-block align-text-top">
            &nbsp;<a class="navbar-brand" href="#">IT Satisfaction Faculty of Science</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
                aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">

            </div>
        </div>
    </nav>

    <form method="post" action="{{ route('surveyits.update', $survey->id) }}">
        @method('PATCH')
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

            {{-- <h2>รหัสโปรแกรมที่ประเมิน</h2> --}}
            {{-- <input type="text" id="id" name="id" value="{{ $survey->id }}"> --}}
            <input type="hidden" id="id_apps" name="id_apps" value="{{ $survey->id_apps }}">

            <p class="result" id="result">คะแนนที่เลือก: 10 คะแนน</p>

            <table class="table custom-table text-center">
                {{-- <table class="table table-bordered"> --}}
                    <colgroup>
                        <col style="width: 50%;"> <!-- คอลัมน์ที่ 1 -->
                        <col style="width: 50%;"> <!-- คอลัมน์ที่ 2 -->
                    </colgroup>
                <thead class="table-light">
                    <tr>
                        <th  colspan="2">ข้อมูลทั่วไปของผู้ตอบแบบสอบถาม
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-end">
                            ข้อมูลทั่วไป :
                        </td>
                        <td class="text-start">
                            <label>
                                <input type="radio" name="typepeple" value="1" checked> บุคลากรประเภทวิชาการ
                            </label>
                            <br>
                            <label>
                                <input type="radio" name="typepeple" value="2"> บุคลากรประเภทสนับสนุน
                            </label>
                            <br>
                            <label>
                                <input type="radio" name="typepeple" value="3"> นักศึกษานระดับปริญญาตรี
                            </label>
                            <br>
                            <label>
                                <input type="radio" name="typepeple" value="4"> นักศึกษาระดับปริญญาโท
                            </label>
                            <br>
                            <label>
                                <input type="radio" name="typepeple" value="5"> นักศึกษาระดับปริญญาเอก
                            </label>
                            <br>
                            <label>
                                <input type="radio" name="typepeple" value="6"> บุคคลทั่วไป
                            </label>

                        </td>
                    </tr>
                    <tr>
                        <td class="text-end">
                            สาขาวิชา :
                        </td>
                        <td class="text-start">
                            <div class="form-group">
                                {{-- <select class="form-select" id="department" name="department">    --}}
                                    <select id="departmentid" name="departmentid">
                                        <option value="10">กองบริหารงาน คณะวิทยาศาสตร์</option>
                                    <option value="1">สาขาวิชาคณิตศาสตร์</option>
                                    <option value="2">สาขาวิชาเคมี</option>
                                    <option value="3">สาขาวิชาจุลชีววิทยา</option>
                                    <option value="4">สาขาวิชาชีวเคมี</option>
                                    <option value="5">สาขาวิชาชีววิทยา</option>
                                    <option value="6">สาขาวิชาฟิสิกส์</option>
                                    <option value="7">สาขาวิชาวิทยาศาสตร์สิ่งแวดล้อม</option>
                                    <option value="8">สาขาวิชาสถิติ</option>
                                    <option value="9">สาขาวิชาวิทยาศาสตร์บูรณาการ</option>
                                    <option value="0">อื่นๆ</option>
                                </select>
                            </div>
                           </td>
                    </tr>


                </tbody>
            </table>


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
        const defaultRating = 10; // ค่า Default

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
            star.addEventListener('click', function() {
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
