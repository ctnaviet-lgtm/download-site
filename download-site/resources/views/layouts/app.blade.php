<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FreeDownload - Tải miễn phí')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #6C5CE7;
            --secondary: #00B894;
            --dark: #2D3436;
            --light: #F5F6FA;
            --gray: #95A5A6;
            --white: #FFFFFF;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: var(--light); color: var(--dark); }

        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, var(--primary) 0%, #7B68EE 100%);
            box-shadow: 0 4px 20px rgba(108, 92, 231, 0.15);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 99;
        }
        .navbar-brand {
            font-weight: 900;
            font-size: 1.6rem;
            color: var(--white) !important;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .navbar-brand i { font-size: 1.8rem; }
        .navbar .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
            transition: all 0.3s;
            font-weight: 500;
            margin: 0 10px;
        }
        .navbar .nav-link:hover { color: var(--white) !important; }
        .navbar-toggler { border-color: rgba(255, 255, 255, 0.3); }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, #7B68EE 50%, var(--secondary) 100%);
            color: var(--white);
            padding: 120px 0 80px;
            position: relative;
            overflow: hidden;
            text-align: center;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            filter: blur(40px);
        }
        .hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -5%;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            filter: blur(40px);
        }
        .hero-content { position: relative; z-index: 2; }
        .hero h1 {
            font-size: 3.5rem;
            font-weight: 900;
            margin-bottom: 25px;
            line-height: 1.2;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.15);
        }
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 35px;
            opacity: 0.95;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        .hero .btn-hero {
            background: var(--white);
            color: var(--primary);
            border: none;
            padding: 15px 45px;
            font-weight: 700;
            border-radius: 50px;
            transition: all 0.3s;
            font-size: 1rem;
            display: inline-block;
            margin: 0 10px 10px 0;
        }
        .hero .btn-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        /* Stats */
        .stats-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 25px;
            margin-top: 60px;
        }
        .stat-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 30px 25px;
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            text-align: center;
            transition: all 0.3s;
        }
        .stat-card:hover { background: rgba(255, 255, 255, 0.2); }
        .stat-card h3 { font-size: 2.2rem; font-weight: 900; margin-bottom: 10px; }
        .stat-card p { opacity: 0.9; font-size: 0.95rem; }

        /* Section Title */
        .section-title {
            font-size: 2.8rem;
            font-weight: 900;
            margin-bottom: 50px;
            color: var(--dark);
            text-align: center;
            position: relative;
        }
        .section-title::after {
            content: '';
            display: block;
            width: 100px;
            height: 5px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            margin: 20px auto 0;
            border-radius: 3px;
        }

        /* Category Cards */
        .categories-section { padding: 80px 0; background: var(--white); }
        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 30px;
        }
        .category-card {
            background: var(--white);
            border-radius: 18px;
            padding: 40px 30px;
            text-align: center;
            transition: all 0.3s;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            cursor: pointer;
            border: 2px solid transparent;
        }
        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 45px rgba(108, 92, 231, 0.2);
            border-color: var(--primary);
        }
        .category-card i {
            font-size: 3.5rem;
            color: var(--primary);
            margin-bottom: 20px;
            display: block;
            transition: all 0.3s;
        }
        .category-card:hover i { color: var(--secondary); }
        .category-card h5 { font-weight: 800; color: var(--dark); margin-bottom: 12px; font-size: 1.1rem; }
        .category-card p { color: var(--gray); font-size: 0.9rem; line-height: 1.6; }

        /* Downloads Section */
        .downloads-section { padding: 80px 0; background: var(--light); }
        .downloads-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }
        .download-card {
            background: var(--white);
            border-radius: 18px;
            overflow: hidden;
            transition: all 0.3s;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }
        .download-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.15);
        }
        .download-card-img {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 3.5rem;
            position: relative;
            overflow: hidden;
        }
        .download-card-img::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 20px 20px;
        }
        .download-card-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(0, 0, 0, 0.6);
            color: var(--white);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .download-card-body { padding: 25px; }
        .download-card-title {
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        .download-card-meta {
            font-size: 0.85rem;
            color: var(--gray);
            margin-bottom: 15px;
            display: flex;
            gap: 15px;
        }
        .download-card-rating {
            color: #FFC107;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }
        .download-card-footer {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        .download-card-footer a {
            flex: 1;
            padding: 10px;
            border-radius: 10px;
            text-align: center;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: rgba(255, 255, 255, 0.8);
            padding: 60px 0 20px;
            margin-top: 100px;
        }
        footer h5 { color: var(--white); font-weight: 800; margin-bottom: 25px; }
        footer a { color: rgba(255, 255, 255, 0.7); text-decoration: none; transition: all 0.3s; }
        footer a:hover { color: var(--secondary); }
        footer .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        footer .social-links a {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }
        footer .social-links a:hover { background: var(--secondary); color: var(--white); }
        footer .footer-bottom { border-top: 1px solid rgba(255, 255, 255, 0.1); padding: 25px 0; text-align: center; margin-top: 30px; color: rgba(255, 255, 255, 0.6); }

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 { font-size: 2.2rem; }
            .section-title { font-size: 2rem; }
            .hero p { font-size: 1rem; }
            .downloads-grid { grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-lg">
            <a class="navbar-brand" href="/">
                <i class="fas fa-download"></i>FreeDownload
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link" href="/downloads">Downloads</a></li>
                    <li class="nav-item"><a class="nav-link" href="/blog">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="/admin/login">Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    <footer>
        <div class="container-lg">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-download"></i> FreeDownload</h5>
                    <p>Tải miễn phí game, ứng dụng, phần mềm chất lượng cao.</p>
                    <div class="social-links">
                        <a href="#" title="Facebook"><i class="fab fa-facebook"></i></a>
                        <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-md-2 mb-4">
                    <h5>Danh mục</h5>
                    <ul class="list-unstyled">
                        <li><a href="/downloads">Tất cả</a></li>
                        <li><a href="?category=game">Game</a></li>
                        <li><a href="?category=app">Ứng dụng</a></li>
                        <li><a href="?category=browser">Trình duyệt</a></li>
                    </ul>
                </div>
                <div class="col-md-2 mb-4">
                    <h5>Hỗ trợ</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Liên hệ</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Điều khoản</a></li>
                        <li><a href="#">Riêng tư</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Đăng ký nhận tin</h5>
                    <form class="input-group">
                        <input type="email" class="form-control" placeholder="Email của bạn" style="border-radius: 50px 0 0 50px;">
                        <button class="btn btn-primary" type="button" style="border-radius: 0 50px 50px 0; background: var(--secondary); border: none;">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 FreeDownload. Tất cả quyền được bảo lưu. | Luôn cập nhật game & app mới nhất 🚀</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
