<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa - World Languages Games</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            background: white;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 100%;
            overflow: hidden;
        }

        .login-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            padding: 40px 30px;
            text-align: center;
            color: white;
        }

        .login-header h1 {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .login-header p {
            font-size: 1.1rem;
            opacity: 0.95;
        }

        .login-icon {
            font-size: 4rem;
            margin-bottom: 15px;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .login-body {
            padding: 40px 35px;
        }

        .form-label {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
            font-size: 1rem;
        }

        .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 15px;
            padding: 14px 18px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .btn-login {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 15px;
            padding: 16px 32px;
            font-size: 1.1rem;
            font-weight: 700;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .btn-back {
            display: inline-block;
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            margin-top: 20px;
            text-align: center;
            width: 100%;
            padding: 10px;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            color: #764ba2;
        }

        .alert {
            border-radius: 15px;
            padding: 15px 20px;
            margin-bottom: 20px;
            border: none;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
        }

        .input-icon {
            font-size: 1.5rem;
            margin-right: 10px;
        }

        .grade-select {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 10px;
        }

        .grade-option {
            padding: 12px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            background: white;
        }

        .grade-option:hover {
            border-color: #667eea;
            background: #f0f4ff;
        }

        .grade-option.active {
            border-color: #667eea;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        #kelas {
            display: none;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="login-icon">🎮</div>
            <h1>Login Siswa</h1>
            <p>Masuk untuk bermain dan belajar!</p>
        </div>

        <div class="login-body">
            @if(session('error'))
                <div class="alert alert-danger">
                    <strong>⚠️ Oops!</strong> {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    <strong>✅ Berhasil!</strong> {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('student.login.post') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label for="nama_anak" class="form-label">
                        <span class="input-icon">👤</span> Nama Lengkap
                    </label>
                    <input 
                        type="text" 
                        class="form-control @error('nama_anak') is-invalid @enderror" 
                        id="nama_anak" 
                        name="nama_anak" 
                        placeholder="Masukkan nama lengkap kamu"
                        value="{{ old('nama_anak') }}"
                        required
                        autofocus
                    >
                    @error('nama_anak')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        <span class="input-icon">🎓</span> Pilih Kelas
                    </label>
                    <div class="grade-select">
                        <div class="grade-option" onclick="selectGrade('1')">Kelas 1</div>
                        <div class="grade-option" onclick="selectGrade('2')">Kelas 2</div>
                        <div class="grade-option" onclick="selectGrade('3')">Kelas 3</div>
                        <div class="grade-option" onclick="selectGrade('4')">Kelas 4</div>
                        <div class="grade-option" onclick="selectGrade('5')">Kelas 5</div>
                        <div class="grade-option" onclick="selectGrade('6')">Kelas 6</div>
                    </div>
                    <input type="hidden" name="kelas" id="kelas" required>
                    @error('kelas')
                        <div class="text-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn-login">
                    🚀 Masuk Sekarang
                </button>
            </form>

            <a href="{{ route('home') }}" class="btn-back">
                ← Kembali ke Beranda
            </a>
        </div>
    </div>

    <script>
        function selectGrade(grade) {
            // Remove active class from all options
            document.querySelectorAll('.grade-option').forEach(option => {
                option.classList.remove('active');
            });
            
            // Add active class to selected option
            event.target.classList.add('active');
            
            // Set hidden input value
            document.getElementById('kelas').value = grade;
        }

        // Set old value if exists
        @if(old('kelas'))
            selectGrade('{{ old('kelas') }}');
        @endif
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
