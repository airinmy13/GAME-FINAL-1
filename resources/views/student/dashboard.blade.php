<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - World Languages Games</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to bottom, #87ceeb 0%, #e0f7fa 100%);
            min-height: 100vh;
            padding-bottom: 50px;
        }

        .navbar {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 15px 0;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            color: #1e293b;
        }

        .navbar-text {
            color: #64748b;
            font-weight: 600;
        }

        .btn-logout {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
        }

        .container {
            max-width: 1200px;
            margin-top: 30px;
        }

        .welcome-card {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 25px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
        }

        .welcome-card h1 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .welcome-card p {
            font-size: 1.2rem;
            opacity: 0.95;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border-left: 5px solid;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .stat-card.purple { border-color: #667eea; }
        .stat-card.yellow { border-color: #FFD700; }
        .stat-card.green { border-color: #10b981; }
        .stat-card.blue { border-color: #3b82f6; }

        .stat-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 1rem;
            color: #64748b;
            font-weight: 600;
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .games-table {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        }

        .table thead th {
            border: none;
            padding: 15px;
            font-weight: 700;
            color: #1e293b;
        }

        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            border-color: #f1f5f9;
        }

        .badge {
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .badge-success {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .badge-warning {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .badge-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }

        .btn-play {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .btn-play:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #64748b;
        }

        .empty-state-icon {
            font-size: 5rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .category-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-right: 8px;
            margin-bottom: 8px;
        }

        .category-badge.arab {
            background: #fef3c7;
            color: #92400e;
        }

        .category-badge.inggris {
            background: #dbeafe;
            color: #1e40af;
        }

        .category-badge.lainnya {
            background: #f3e8ff;
            color: #6b21a8;
        }

        /* Weekly Featured Games Section */
        .weekly-games-section {
            background: white;
            border-radius: 25px;
            padding: 35px;
            margin-bottom: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .weekly-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .weekly-title {
            font-size: 1.8rem;
            font-weight: 800;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .weekly-badge {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            padding: 8px 18px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .featured-games-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .featured-game-card {
            background: linear-gradient(135deg, #ffffff, #f8fafc);
            border-radius: 20px;
            padding: 25px;
            border: 3px solid transparent;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .featured-game-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }

        .featured-game-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.3);
            border-color: #667eea;
        }

        .featured-game-card.arab::before {
            background: linear-gradient(90deg, #f59e0b, #d97706);
        }

        .featured-game-card.inggris::before {
            background: linear-gradient(90deg, #3b82f6, #1d4ed8);
        }

        .featured-game-card.hijaiyah::before {
            background: linear-gradient(90deg, #10b981, #059669);
        }

        .game-icon {
            font-size: 3.5rem;
            margin-bottom: 15px;
            display: block;
        }

        .game-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 10px;
        }

        .game-description {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .btn-play-featured {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            width: 100%;
            text-align: center;
        }

        .btn-play-featured:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container-fluid px-4">
            <span class="navbar-brand">
                🌏 World Languages Games
            </span>
            <div class="d-flex align-items-center gap-3">
                <span class="navbar-text">
                    👋 Hai, <strong>{{ Session::get('student_name') }}</strong> (Kelas {{ Session::get('student_grade') }})
                </span>
                <a href="{{ route('home') }}" class="btn btn-outline-primary rounded-pill">
                    🏠 Ke Beranda
                </a>
                <a href="{{ route('student.logout') }}" class="btn-logout">
                    👋 Keluar
                </a>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Welcome Card -->
        <div class="welcome-card">
            <h1>🎉 Hai, {{ Session::get('student_name') }}!</h1>
            <p>Yuk lihat berapa banyak game yang sudah kamu mainkan dan poin yang kamu kumpulkan! 🌟</p>
        </div>

        <!-- Weekly Featured Language Games -->
        <div class="weekly-games-section">
            <div class="weekly-header">
                <h2 class="weekly-title">
                    <span>⭐</span> Pilih Permainan Yang Kamu Inginkan!
                </h2>
                <span class="weekly-badge">
                    <span>🔥</span> Update Seminggu Sekali
                </span>
            </div>
            <p style="color: #64748b; margin-bottom: 25px;">Belajar bahasa sambil bermain yuk 🎮</p>
            
            <div class="featured-games-grid">
                <!-- Petualangan Bahasa Arab -->
                <div class="featured-game-card arab">
                    <div class="game-icon">🌍</div>
                    <h3 class="game-title">Petualangan Bahasa Arab</h3>
                    <p class="game-description">Ayo belajar bahasa Arab dengan cara yang seru dan menyenangkan!</p>
                    <a href="{{ route('games.index') }}" class="btn-play-featured">
                        🎯 Main Sekarang!
                    </a>
                </div>

                <!-- Teka-Teki Silang Seru -->
                <div class="featured-game-card inggris">
                    <div class="game-icon">🧩</div>
                    <h3 class="game-title">Teka-Teki Silang Seru</h3>
                    <p class="game-description">Apa kamu bisa menebak benda apakah itu? Isi teka-teki silang dengan nama-nama benda!</p>
                    <a href="{{ route('games.index') }}" class="btn-play-featured">
                        🎯 Main Sekarang!
                    </a>
                </div>

                <!-- Petualangan Huruf Hijaiyah -->
                <div class="featured-game-card hijaiyah">
                    <div class="game-icon">📖</div>
                    <h3 class="game-title">Petualangan Huruf Hijaiyah</h3>
                    <p class="game-description">Berapa banyak huruf hijaiyah yang kamu hafal? Yuk belajar sambil bermain!</p>
                    <a href="{{ route('games.index') }}" class="btn-play-featured">
                        🎯 Main Sekarang!
                    </a>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card purple">
                <div class="stat-icon">🎮</div>
                <div class="stat-value">{{ $totalGames }}</div>
                <div class="stat-label">Game yang Sudah Dimainkan</div>
            </div>

            <div class="stat-card yellow">
                <div class="stat-icon">🏆</div>
                <div class="stat-value">{{ number_format($totalScore) }}</div>
                <div class="stat-label">Total Poin Kamu</div>
            </div>

            <div class="stat-card green">
                <div class="stat-icon">⭐</div>
                <div class="stat-value">{{ number_format($averageScore, 0) }}</div>
                <div class="stat-label">Rata-rata Poin</div>
            </div>

            <div class="stat-card blue">
                <div class="stat-icon">🎯</div>
                <div class="stat-value">{{ number_format($accuracy, 1) }}%</div>
                <div class="stat-label">Jawaban Benar</div>
            </div>
        </div>

        <!-- Language Games Section -->
        <div class="games-table">
            <h2 class="section-title">
                <span>🌍</span> Game Bahasa yang Pernah Kamu Mainkan
            </h2>
            <p style="color: #64748b; margin-bottom: 20px;">Game bahasa bisa dimainkan oleh semua kelas!</p>

            @if($languageGames->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Game</th>
                                <th>Jenis</th>
                                <th>Kapan Main</th>
                                <th>Soal</th>
                                <th>Benar</th>
                                <th>Poin</th>
                                <th>Main Lagi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($languageGames as $session)
                                <tr>
                                    <td>
                                        <strong>{{ $session->game->title }}</strong>
                                    </td>
                                    <td>
                                        @if($session->game->category)
                                            <span class="category-badge {{ strtolower($session->game->category) }}">
                                                {{ $session->game->category }}
                                            </span>
                                        @else
                                            <span class="category-badge lainnya">Lainnya</span>
                                        @endif
                                    </td>
                                    <td>{{ $session->completed_at ? $session->completed_at->format('d M Y, H:i') : '-' }}</td>
                                    <td>{{ $session->total_questions }}</td>
                                    <td>
                                        <strong class="text-success">{{ $session->correct_answers }}</strong>
                                    </td>
                                    <td>
                                        @php
                                            $percentage = $session->total_questions > 0 
                                                ? ($session->correct_answers / $session->total_questions) * 100 
                                                : 0;
                                        @endphp
                                        @if($percentage >= 80)
                                            <span class="badge badge-success">{{ $session->total_score }} 🌟</span>
                                        @elseif($percentage >= 60)
                                            <span class="badge badge-warning">{{ $session->total_score }}</span>
                                        @else
                                            <span class="badge badge-danger">{{ $session->total_score }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('games.show', $session->game->slug) }}" class="btn-play btn-sm">
                                            🔄 Main Lagi
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">🌍</div>
                    <h3>Kamu Belum Main Game Bahasa Nih!</h3>
                    <p>Ayo main game bahasa seru dan kumpulkan poin sebanyak-banyaknya! 🚀</p>
                    <a href="{{ route('games.index') }}" class="btn-play mt-3">
                        🎯 Yuk Main Sekarang!
                    </a>
                </div>
            @endif
        </div>

        <!-- Custom Games from Teacher Section -->
        <div class="games-table">
            <h2 class="section-title">
                <span>👨‍🏫</span> Game dari Guru untuk Kelas {{ Session::get('student_grade') }}
            </h2>
            <p style="color: #64748b; margin-bottom: 20px;">Game khusus yang dibuat guru untuk kelas kamu!</p>

            @if($customGames->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Game</th>
                                <th>Jenis</th>
                                <th>Kapan Main</th>
                                <th>Soal</th>
                                <th>Benar</th>
                                <th>Poin</th>
                                <th>Main Lagi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customGames as $session)
                                <tr>
                                    <td>
                                        <strong>{{ $session->game->title }}</strong>
                                    </td>
                                    <td>
                                        @if($session->game->category)
                                            <span class="category-badge {{ strtolower($session->game->category) }}">
                                                {{ $session->game->category }}
                                            </span>
                                        @else
                                            <span class="category-badge lainnya">Lainnya</span>
                                        @endif
                                    </td>
                                    <td>{{ $session->completed_at ? $session->completed_at->format('d M Y, H:i') : '-' }}</td>
                                    <td>{{ $session->total_questions }}</td>
                                    <td>
                                        <strong class="text-success">{{ $session->correct_answers }}</strong>
                                    </td>
                                    <td>
                                        @php
                                            $percentage = $session->total_questions > 0 
                                                ? ($session->correct_answers / $session->total_questions) * 100 
                                                : 0;
                                        @endphp
                                        @if($percentage >= 80)
                                            <span class="badge badge-success">{{ $session->total_score }} 🌟</span>
                                        @elseif($percentage >= 60)
                                            <span class="badge badge-warning">{{ $session->total_score }}</span>
                                        @else
                                            <span class="badge badge-danger">{{ $session->total_score }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('games.show', $session->game->slug) }}" class="btn-play btn-sm">
                                            🔄 Main Lagi
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">👨‍🏫</div>
                    <h3>Belum Ada Game dari Guru</h3>
                    <p>Guru belum membuat game khusus untuk kelas kamu. Coba main game bahasa dulu ya! 😊</p>
                    <a href="{{ route('games.index') }}" class="btn-play mt-3">
                        🌍 Main Game Bahasa
                    </a>
                </div>
            @endif
        </div>

        <!-- Games by Category -->
        @if($gamesByCategory->count() > 0)
            <div class="games-table">
                <h2 class="section-title">
                    <span>📂</span> Game Favoritmu
                </h2>
                <div class="row">
                    @foreach($gamesByCategory as $category => $count)
                        <div class="col-md-4 mb-3">
                            <div class="stat-card purple">
                                <div class="stat-icon">
                                    @if($category == 'Bahasa Arab')
                                        📖
                                    @elseif($category == 'Bahasa Inggris')
                                        🌍
                                    @else
                                        🎯
                                    @endif
                                </div>
                                <div class="stat-value">{{ $count }}</div>
                                <div class="stat-label">{{ $category }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
