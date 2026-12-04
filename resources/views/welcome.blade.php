@extends('layout')
@section('title','ประเมินระบบ001')

@section('content')

@csrf
<h2>ให้คะแนนความพึงพอใจ</h2>
        <form action="{{ route('submit.score') }}" method="POST">
            @csrf
            <!-- Input Range -->
            <div class="mb-3">
                {{-- <label for="score" class="form-label">คะแนนความพึงพอใจ:</label>
                <input 
                    type="range" 
                    id="score" 
                    name="rangeInput" 
                    min="0" 
                    max="10" 
                    step="1"
                    value="5" 
                     list="tickmarks"> --}}
                     {{-- class="form-range" --}}
                    {{-- <datalist id="tickmarks">
                        <option value="0" label="0"></option>
                        <option value="5" label="5"></option>
                        <option value="10" label="10"></option>
                    </datalist> --}}
                    {{-- <span id="rangeValue">5</span> --}}
                {{-- <p>คะแนนที่เลือก: <span id="scoreValue">5</span>คะแนน</p> --}}

                <label for="rangeInput">เลือกค่า:</label>
    <input type="range" id="rangeInput" min="1" max="10" step="1" value="5" list="tickmarks">

    <datalist id="tickmarks">
        <option value="0" label="0"></option>
        <option value="50" label="50"></option>
        <option value="100" label="100"></option>
    </datalist>

    
    คะแนนที่เลือก: <span id="rangeValue">5</span> คะแนน

    <script>
        
        const rangeInput = document.getElementById('rangeInput');
        const rangeValue = document.getElementById('rangeValue');
    
        rangeInput.addEventListener('input', function () {
            rangeValue.textContent = rangeInput.value;
        });
    </script>
            </div>

            <textarea name="message" rows="10" cols="50">
                ข้อเสนอแนะเพิ่มเติม
              </textarea>
              <br>
            <button type="submit" class="btn btn-primary">ส่งคะแนน</button>
        </form>

@endsection

 <!-- JavaScript เพื่อแสดงค่าที่เลือก -->
 

@if (session('success'))
    <div class="alert alert-success mt-3">
        {{ session('success') }}
    </div>
@endif

