<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SPMB Bakti Nusantara 666') }}</title>

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Google Maps -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBFw0Qbyq9zTFTd-tUY6dZWTgaQzuU17R8"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Poppins', 'Figtree', sans-serif;
            color: #2c3e50;
            background-color: #f8fafb;
            line-height: 1.7;
            font-weight: 400;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }

        html {
            scroll-behavior: smooth;
        }

        /* ============= KEYFRAMES ANIMATIONS ============= */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(60px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        /* ============= GRADIENT TEXT EFFECTS ============= */
        .gradient-text {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 50%, #fbbf24 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .gradient-text-blue {
            background: linear-gradient(135deg, #e8f1f8 0%, #fbbf24 50%, #f59e0b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: drop-shadow(0 2px 3px rgba(0, 0, 0, 0.1));
        }

        .gradient-text-primary {
            background: linear-gradient(90deg, #fbbf24 0%, #f59e0b 25%, #fbbf24 50%, #f59e0b 75%, #fbbf24 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradientFlow 3s ease infinite;
        }

        @keyframes gradientFlow {
            0% { background-position: 0% center; }
            100% { background-position: 200% center; }
        }

        @keyframes titleGradientFlow {
            0% {
                background-position: 0% center;
            }
            50% {
                background-position: 100% center;
            }
            100% {
                background-position: 0% center;
            }
        }

        /* ============= FLOATING ELEMENTS ANIMATIONS ============= */
        @keyframes float-1 {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        @keyframes float-2 {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-30px) rotate(-180deg); }
        }

        @keyframes float-3 {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-25px) rotate(90deg); }
        }

        @keyframes float-4 {
            0%, 100% { transform: translateX(0px) rotate(0deg); }
            50% { transform: translateX(30px) rotate(-90deg); }
        }

        @keyframes float-5 {
            0%, 100% { transform: translateX(0px) rotate(0deg); }
            50% { transform: translateX(-25px) rotate(180deg); }
        }

        @keyframes pulse-glow {
            0%, 100% { opacity: 0.4; filter: blur(0px); }
            50% { opacity: 0.8; filter: blur(2px); }
        }

        @keyframes shimmer {
            0%, 100% { opacity: 0.2; }
            50% { opacity: 0.6; }
        }

        @keyframes float-blob-1 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(20px, -20px) scale(1.1); }
            50% { transform: translate(-10px, 30px) scale(0.9); }
            75% { transform: translate(-30px, -10px) scale(1.05); }
        }

        @keyframes float-blob-2 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(-25px, 15px) scale(0.95); }
            50% { transform: translate(15px, -25px) scale(1.1); }
            75% { transform: translate(25px, 20px) scale(0.98); }
        }

        /* ============= ANIMATION CLASSES ============= */
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
        }

        .animate-fade-in-down {
            animation: fadeInDown 0.6s ease-out forwards;
            opacity: 0;
        }

        .animate-fade-in-left {
            animation: fadeInLeft 0.6s ease-out forwards;
            opacity: 0;
        }

        .animate-fade-in-right {
            animation: fadeInRight 0.6s ease-out forwards;
            opacity: 0;
        }

        .animate-slide-in-up {
            animation: slideInUp 0.8s ease-out forwards;
            opacity: 0;
        }

        .animate-zoom-in {
            animation: zoomIn 0.6s ease-out forwards;
            opacity: 0;
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        /* Stagger animations */
        .stagger-1 { animation-delay: 0.1s; }
        .stagger-2 { animation-delay: 0.2s; }
        .stagger-3 { animation-delay: 0.3s; }
        .stagger-4 { animation-delay: 0.4s; }
        .stagger-5 { animation-delay: 0.5s; }
        .stagger-6 { animation-delay: 0.6s; }

        /* ============= COLOR PALETTE ============= */
        :root {
            --primary-dark: #0a1a2f;
            --primary-blue: #1e5a96;
            --secondary-blue: #3b7bc3;
            --light-blue: #e8f1f8;
            --accent-blue: #0d47a1;
            --neutral-light: #f5f7fa;
            --neutral-dark: #2c3e50;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
        }

        /* ============= HEADER/NAVBAR ============= */
        header.navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-blue) 100%);
            padding: 1rem 0;
            z-index: 1000;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            animation: slideDown 0.6s ease-out;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        header.navbar .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header.navbar .logo-section {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: white;
        }

        header.navbar .logo-section img {
            width: 40px;
            height: 40px;
            border-radius: 8px;
        }

        header.navbar .logo-text {
            display: flex;
            flex-direction: column;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: -0.4px;
        }

        header.navbar .logo-text .subtitle {
            font-size: 0.7rem;
            opacity: 0.8;
            font-weight: 500;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        header.navbar nav.desktop-menu {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        header.navbar nav.desktop-menu a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
            position: relative;
            font-size: 0.95rem;
            letter-spacing: 0.2px;
        }

        header.navbar nav.desktop-menu a:hover {
            color: #fbbf24;
        }

        header.navbar nav.desktop-menu a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background-color: #fbbf24;
            transition: width 0.3s ease;
        }

        header.navbar nav.desktop-menu a:hover::after {
            width: 100%;
        }

        header.navbar .auth-buttons {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        header.navbar .btn-login {
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        header.navbar .btn-login:hover {
            color: #fbbf24;
        }

        header.navbar .btn-register {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #1a202c;
            padding: 0.625rem 1.5rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(251, 191, 36, 0.3);
        }

        header.navbar .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(251, 191, 36, 0.4);
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            z-index: 1001;
        }

        /* ============= HERO SECTION ============= */
        section.hero {
            margin-top: 64px;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-blue) 50%, var(--secondary-blue) 100%);
            color: white;
            padding: 4rem 2rem;
            position: relative;
            overflow: hidden;
        }

        section.hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255,255,255,0.05) 1px, transparent 1px);
            background-size: 50px 50px;
            opacity: 0.5;
        }

        section.hero::after {
            content: '';
            position: absolute;
            bottom: -50%;
            left: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255,255,255,0.05) 1px, transparent 1px);
            background-size: 50px 50px;
            opacity: 0.5;
        }

        /* Floating Elements Container */
        .hero-floating-elements {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 100%;
            overflow: visible;
            z-index: 5;
            pointer-events: none;
            display: block;
        }

        .floating-element {
            position: absolute;
            opacity: 0.75;
            will-change: transform;
        }

        .floating-shape-1 {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, rgba(251, 191, 36, 0.4), rgba(243, 160, 39, 0.3));
            border-radius: 50%;
            top: 5%;
            left: 5%;
            animation: float-1 8s ease-in-out infinite;
            box-shadow: 0 0 50px rgba(251, 191, 36, 0.5), inset 0 0 30px rgba(251, 191, 36, 0.2);
        }

        .floating-shape-2 {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, rgba(30, 90, 150, 0.4), rgba(59, 123, 195, 0.3));
            clip-path: polygon(50% 0%, 100% 38%, 82% 100%, 18% 100%, 0% 38%);
            top: 12%;
            right: 8%;
            animation: float-2 10s ease-in-out infinite;
            box-shadow: 0 0 50px rgba(30, 90, 150, 0.5), inset 0 0 25px rgba(30, 90, 150, 0.2);
        }

        .floating-shape-3 {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, rgba(13, 71, 161, 0.4), rgba(30, 90, 150, 0.3));
            bottom: 18%;
            left: 10%;
            animation: float-3 7s ease-in-out infinite;
            transform: rotate(45deg);
            box-shadow: 0 0 45px rgba(13, 71, 161, 0.5), inset 0 0 20px rgba(13, 71, 161, 0.2);
        }

        .floating-shape-4 {
            width: 85px;
            height: 85px;
            background: linear-gradient(135deg, rgba(59, 123, 195, 0.4), rgba(251, 191, 36, 0.2));
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            top: 28%;
            right: 5%;
            animation: float-4 9s ease-in-out infinite;
            box-shadow: 0 0 45px rgba(59, 123, 195, 0.45), inset 0 0 25px rgba(59, 123, 195, 0.2);
        }

        .floating-shape-5 {
            width: 65px;
            height: 65px;
            background: linear-gradient(135deg, rgba(251, 191, 36, 0.4), rgba(30, 90, 150, 0.25));
            border-radius: 50%;
            bottom: 20%;
            right: 12%;
            animation: float-5 11s ease-in-out infinite;
            box-shadow: 0 0 50px rgba(251, 191, 36, 0.5), inset 0 0 25px rgba(251, 191, 36, 0.2);
        }

        .floating-glow {
            position: absolute;
            width: 120px;
            height: 120px;
            background: radial-gradient(circle, rgba(251, 191, 36, 0.25) 0%, transparent 70%);
            border-radius: 50%;
            filter: blur(80px);
            animation: pulse-glow 6s ease-in-out infinite;
            opacity: 1;
        }

        .glow-1 {
            top: 15%;
            right: 12%;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(251, 191, 36, 0.3) 0%, transparent 70%);
            animation: float-blob-1 15s ease-in-out infinite;
        }

        .glow-2 {
            bottom: 0%;
            left: 5%;
            width: 180px;
            height: 180px;
            background: radial-gradient(circle, rgba(30, 90, 150, 0.25) 0%, transparent 70%);
            animation: float-blob-2 18s ease-in-out infinite;
        }

        section.hero .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
            position: relative;
            z-index: 10;
        }

        section.hero .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.8s ease-out 0.2s both;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 25%, #fbbf24 50%, #f3a027 75%, #fbbf24 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.15));
            letter-spacing: -1px;
        }

        section.hero .hero-content p {
            font-size: 1.1rem;
            opacity: 0.95;
            margin-bottom: 2rem;
            line-height: 1.8;
            animation: fadeInUp 0.8s ease-out 0.4s both;
            font-weight: 300;
            letter-spacing: 0.3px;
        }

        section.hero .hero-cta {
            display: flex;
            gap: 1.5rem;
            flex-wrap: wrap;
            margin-bottom: 2rem;
            animation: fadeInUp 0.8s ease-out 0.6s both;
        }

        section.hero .btn-primary,
        section.hero .btn-secondary {
            padding: 0.875rem 2rem;
            border: none;
            border-radius: 6px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-size: 1rem;
            text-align: center;
        }

        section.hero .btn-primary {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #1a202c;
            box-shadow: 0 4px 15px rgba(251, 191, 36, 0.3);
        }

        section.hero .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(251, 191, 36, 0.4);
        }

        section.hero .btn-secondary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid white;
            backdrop-filter: blur(10px);
        }

        section.hero .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-3px);
        }

        section.hero .hero-meta {
            font-size: 0.95rem;
            opacity: 0.9;
            animation: fadeInUp 0.8s ease-out 0.8s both;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        section.hero .hero-image {
            position: relative;
            height: 400px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            animation: fadeInRight 0.8s ease-out 0.3s both;
        }

        section.hero .hero-image img,
        section.hero .hero-image video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        section.hero .hero-image::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(10, 26, 47, 0.3) 0%, transparent 100%);
        }

        /* ============= SECTIONS ============= */
        section {
            padding: 4rem 2rem;
            position: relative;
        }

        section.white-bg {
            background-color: white;
        }

        section.light-bg {
            background-color: var(--light-blue);
        }

        section.blue-bg {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: white;
        }

        section .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        section .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            text-align: center;
            animation: fadeInDown 0.8s ease-out forwards;
            opacity: 0;
            letter-spacing: -0.5px;
            color: #0a1a2f;
        }

        section .section-title-gradient {
            background: linear-gradient(90deg, #1e5a96 0%, #3b7bc3 50%, #0d47a1 100%);
            background-size: 300% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: titleGradientFlow 5s ease-in-out infinite, fadeInDown 0.8s ease-out forwards;
        }

        section .section-subtitle {
            font-size: 1.1rem;
            text-align: center;
            margin-bottom: 3rem;
            opacity: 0.75;
            animation: fadeInUp 0.8s ease-out 0.2s both;
            font-weight: 400;
            letter-spacing: 0.2px;
            color: #4a5568;
        }

        /* ============= TAHAPAN SECTION ============= */
        .tahapan-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .tahapan-card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border: 2px solid transparent;
            animation: slideInUp 0.6s ease-out forwards;
            opacity: 0;
        }

        .tahapan-card.stagger-1 { animation-delay: 0.1s; }
        .tahapan-card.stagger-2 { animation-delay: 0.2s; }
        .tahapan-card.stagger-3 { animation-delay: 0.3s; }
        .tahapan-card.stagger-4 { animation-delay: 0.4s; }

        .tahapan-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(30, 90, 150, 0.15);
            border-color: var(--primary-blue);
        }

        .tahapan-card .step-number {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: white;
            border-radius: 50%;
            font-size: 1.5rem;
            font-weight: 800;
            margin: 0 auto 1rem;
        }

        .tahapan-card h3 {
            font-size: 1.25rem;
            margin-bottom: 0.75rem;
            color: var(--primary-dark);
            font-weight: 700;
            letter-spacing: -0.3px;
        }

        .tahapan-card p {
            font-size: 0.95rem;
            color: #666;
            line-height: 1.7;
            font-weight: 400;
        }

        /* ============= PROGRAM SECTION ============= */
        .program-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .program-card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            cursor: pointer;
            border-left: 4px solid var(--primary-blue);
            animation: slideInUp 0.6s ease-out forwards;
            opacity: 0;
        }

        .program-card.stagger-1 { animation-delay: 0.1s; }
        .program-card.stagger-2 { animation-delay: 0.2s; }
        .program-card.stagger-3 { animation-delay: 0.3s; }
        .program-card.stagger-4 { animation-delay: 0.4s; }
        .program-card.stagger-5 { animation-delay: 0.5s; }
        .program-card.stagger-6 { animation-delay: 0.6s; }

        .program-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 24px rgba(30, 90, 150, 0.2);
        }

        .program-card .icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 1rem;
            padding: 0;
            overflow: hidden;
            flex-shrink: 0;
        }

        .program-card .icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            padding: 6px;
            background: inherit;
        }

        .program-card .icon i {
            font-size: 1.5rem;
        }

        .program-card h3 {
            font-size: 1.25rem;
            margin-bottom: 0.75rem;
            color: var(--primary-dark);
            font-weight: 700;
            letter-spacing: -0.3px;
        }

        .program-card p {
            font-size: 0.95rem;
            color: #666;
            margin-bottom: 1rem;
            line-height: 1.7;
            font-weight: 400;
        }

        .program-card .quota {
            font-size: 0.85rem;
            color: var(--primary-blue);
            font-weight: 600;
            margin-bottom: 1rem;
            letter-spacing: 0.2px;
        }

        .program-card .learn-more {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            letter-spacing: 0.2px;
        }

        .program-card .learn-more:hover {
            color: var(--secondary-blue);
            transform: translateX(4px);
        }

        /* ============= STATS SECTION ============= */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 12px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            animation: zoomIn 0.6s ease-out forwards;
            opacity: 0;
        }

        .stat-card.stagger-1 { animation-delay: 0.1s; }
        .stat-card.stagger-2 { animation-delay: 0.2s; }
        .stat-card.stagger-3 { animation-delay: 0.3s; }
        .stat-card.stagger-4 { animation-delay: 0.4s; }

        .stat-card:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-5px);
        }

        .stat-card .number {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }

        .stat-card .label {
            font-size: 0.95rem;
            opacity: 0.9;
            font-weight: 500;
            letter-spacing: 0.2px;
        }

        /* ============= INFO SECTION ============= */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .info-card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            animation: slideInUp 0.6s ease-out forwards;
            opacity: 0;
        }

        .info-card.stagger-1 { animation-delay: 0.1s; }
        .info-card.stagger-2 { animation-delay: 0.2s; }
        .info-card.stagger-3 { animation-delay: 0.3s; }

        .info-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }

        .info-card h3 {
            font-size: 1.25rem;
            margin-bottom: 1rem;
            color: var(--primary-dark);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 700;
            letter-spacing: -0.3px;
        }

        .info-card .icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .info-card p {
            color: #666;
            line-height: 1.7;
            font-weight: 400;
            font-size: 0.95rem;
        }

        /* ============= MAP SECTION ============= */
        .map-container {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            height: 450px;
            margin-bottom: 3rem;
        }

        .map-container #mainMap {
            width: 100%;
            height: 100%;
        }

        /* ============= FOOTER ============= */
        footer {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-blue) 100%);
            color: white;
            padding: 4rem 2rem 2rem;
            margin-top: 2rem;
        }

        footer .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        footer .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        footer .footer-section h3 {
            font-size: 1.125rem;
            margin-bottom: 1rem;
            font-weight: 700;
            letter-spacing: -0.3px;
        }

        footer .footer-section p,
        footer .footer-section a,
        footer .footer-section li {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-size: 0.95rem;
            line-height: 1.8;
            transition: color 0.3s ease;
            font-weight: 400;
            letter-spacing: 0.2px;
        }

        footer .footer-section a:hover,
        footer .footer-section li a:hover {
            color: #fbbf24;
        }

        footer .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        footer .social-links a {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        footer .social-links a:hover {
            background: #fbbf24;
            color: var(--primary-dark);
            transform: translateY(-3px);
        }

        footer .footer-bottom {
            text-align: center;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
            font-weight: 400;
            letter-spacing: 0.3px;
        }

        /* ============= RESPONSIVE ============= */
        /* ============= MODAL POP-UP STYLING ============= */
        .program-modal {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 2000;
        }

        .program-modal.active {
            opacity: 1;
            visibility: visible;
        }

        .program-modal .modal-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(3px);
            cursor: pointer;
        }

        .program-modal .modal-container {
            position: relative;
            background: white;
            border-radius: 16px;
            max-width: 700px;
            width: 90%;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: modalSlideIn 0.4s ease-out;
        }

        @keyframes modalSlideIn {
            from {
                transform: translateY(40px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .program-modal .modal-close {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            background: none;
            border: none;
            font-size: 2rem;
            color: #999;
            cursor: pointer;
            transition: all 0.2s ease;
            z-index: 10;
        }

        .program-modal .modal-close:hover {
            color: #1e5a96;
            transform: rotate(90deg);
        }

        .program-modal .modal-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: white;
            padding: 2rem;
            text-align: center;
            border-radius: 16px 16px 0 0;
        }

        .program-modal .modal-icon {
            display: flex;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .program-modal .modal-header h2 {
            font-size: 1.75rem;
            margin: 0;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .program-modal .modal-body {
            padding: 2rem;
            max-height: calc(85vh - 280px);
            overflow-y: auto;
            font-size: 0.95rem;
            line-height: 1.7;
        }

        .program-modal .modal-body strong {
            font-weight: 700;
            letter-spacing: -0.2px;
            color: #1e5a96;
        }

        .program-modal .modal-body p {
            color: #555;
            margin-bottom: 1rem;
            font-weight: 400;
        }

        .program-modal .modal-body li {
            color: #555;
            margin-bottom: 0.5rem;
            font-weight: 400;
        }

        .program-modal .modal-body::-webkit-scrollbar {
            width: 6px;
        }

        .program-modal .modal-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .program-modal .modal-body::-webkit-scrollbar-thumb {
            background: #1e5a96;
            border-radius: 10px;
        }

        .program-modal .modal-body::-webkit-scrollbar-thumb:hover {
            background: #0a1a2f;
        }

        .program-modal .modal-footer {
            padding: 1.5rem 2rem;
            border-top: 1px solid #eee;
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            background: #f8fafb;
            border-radius: 0 0 16px 16px;
        }

        .program-modal .modal-btn-primary,
        .program-modal .modal-btn-secondary {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            letter-spacing: 0.2px;
        }

        .program-modal .modal-btn-primary {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #1a202c;
            box-shadow: 0 4px 12px rgba(251, 191, 36, 0.3);
        }

        .program-modal .modal-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(251, 191, 36, 0.4);
        }

        .program-modal .modal-btn-secondary {
            background: #e0e7ff;
            color: #1e5a96;
        }

        .program-modal .modal-btn-secondary:hover {
            background: #c7d2f0;
            transform: translateY(-2px);
        }

        /* ============= RESPONSIVE ============= */
        @media (max-width: 768px) {
            header.navbar .container {
                padding: 0 1rem;
            }

            header.navbar .logo-text {
                font-size: 0.9rem;
                letter-spacing: -0.3px;
            }

            header.navbar nav.desktop-menu {
                display: none;
            }

            header.navbar .auth-buttons {
                display: none;
            }

            .mobile-menu-btn {
                display: block;
            }

            section.hero .container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            section.hero .hero-content h1 {
                font-size: 2.5rem;
                letter-spacing: -0.5px;
            }

            section.hero .hero-content p {
                font-size: 1rem;
                letter-spacing: 0.2px;
            }

            section.hero .hero-image {
                height: 300px;
            }

            section .section-title {
                font-size: 2rem;
                letter-spacing: -0.4px;
            }

            section .section-subtitle {
                font-size: 1rem;
            }

            section {
                padding: 3rem 1rem;
            }

            .tahapan-grid,
            .program-grid,
            .stats-grid,
            .info-grid {
                grid-template-columns: 1fr;
            }

            /* Modal responsive tablet */
            .program-modal .modal-container {
                width: 95%;
                max-height: 90vh;
            }

            .program-modal .modal-header {
                padding: 1.5rem;
            }

            .program-modal .modal-header h2 {
                font-size: 1.5rem;
                letter-spacing: -0.3px;
            }

            .program-modal .modal-body {
                padding: 1.5rem;
                max-height: calc(90vh - 280px);
                font-size: 0.9rem;
            }

            .program-modal .modal-footer {
                padding: 1rem 1.5rem;
                flex-wrap: wrap;
            }

            .program-modal .modal-btn-primary,
            .program-modal .modal-btn-secondary {
                flex: 1;
                min-width: 120px;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 480px) {
            section.hero .hero-content h1 {
                font-size: 2rem;
                letter-spacing: -0.3px;
            }

            section .section-title {
                font-size: 1.75rem;
                letter-spacing: -0.3px;
            }

            section .section-subtitle {
                font-size: 0.95rem;
                letter-spacing: 0.1px;
            }

            section.hero .hero-cta {
                flex-direction: column;
            }

            section.hero .btn-primary,
            section.hero .btn-secondary {
                width: 100%;
                font-size: 0.95rem;
            }

            /* Modal responsive mobile */
            .program-modal .modal-container {
                width: 100%;
                height: 100%;
                max-height: 100vh;
                border-radius: 0;
                overflow-y: auto;
            }

            .program-modal .modal-close {
                top: 1rem;
                right: 1rem;
                font-size: 1.75rem;
            }

            .program-modal .modal-header {
                padding: 1rem;
                border-radius: 0;
            }

            .program-modal .modal-header h2 {
                font-size: 1.25rem;
                letter-spacing: -0.2px;
            }

            .program-modal .modal-body {
                padding: 1rem;
                max-height: calc(100vh - 200px);
                font-size: 0.85rem;
            }

            .program-modal .modal-body p {
                font-size: 0.85rem;
            }

            .program-modal .modal-body strong {
                font-size: 0.9rem;
            }

            .program-modal .modal-body ul {
                font-size: 0.85rem;
            }

            .program-modal .modal-body li {
                margin-bottom: 0.4rem;
                font-size: 0.85rem;
            }

            .program-modal .modal-body span[style*="padding"] {
                font-size: 0.75rem !important;
                padding: 0.4rem 0.75rem !important;
            }

            .program-modal .modal-footer {
                padding: 1rem;
                border-radius: 0;
                flex-direction: column;
                gap: 0.75rem;
                background: #f8fafb;
            }

            .program-modal .modal-btn-primary,
            .program-modal .modal-btn-secondary {
                width: 100%;
                justify-content: center;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="navbar">
        <div class="container">
            <a href="/" class="logo-section">
                <img src="{{ asset('assets/img/logo-website/logo.png') }}" alt="Logo">
                <div class="logo-text">
                    SMK Bakti Nusantara 666
                    <span class="subtitle">SPMB Online</span>
                </div>
            </a>

            <nav class="desktop-menu">
                <a href="#tahapan">Tahapan</a>
                <a href="#program">Jurusan</a>
                <a href="#info">Informasi</a>
                <a href="#lokasi">Lokasi</a>
            </nav>

            <div class="auth-buttons">
                @guest
                    <a href="{{ route('login') }}" class="btn-login">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-register">Daftar</a>
                @else
                    <a href="{{ Auth::user()->role == 'pendaftar' ? route('pendaftar.dashboard') : route('admin.dashboard') }}" class="btn-register">Dashboard</a>
                @endguest
            </div>

            <button class="mobile-menu-btn" onclick="toggleMobileMenu()">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <!-- Floating Animated Elements -->
        <div class="hero-floating-elements">
            <div class="floating-element floating-shape-1"></div>
            <div class="floating-element floating-shape-2"></div>
            <div class="floating-element floating-shape-3"></div>
            <div class="floating-element floating-shape-4"></div>
            <div class="floating-element floating-shape-5"></div>
            <div class="floating-glow glow-1"></div>
            <div class="floating-glow glow-2"></div>
        </div>

        <div class="container">
            <div class="hero-content">
                <h1>Sistem Penerimaan Murid Baru SMK Bakti Nusantara 666</h1>
                <p>Proses pendaftaran online yang cepat, aman, dan transparan. Bergabunglah dengan ribuan siswa berprestasi kami.</p>
                <div class="hero-cta">
                    <a href="{{ route('register') }}" class="btn-primary">
                        <i class="fas fa-arrow-right"></i> Daftar Sekarang
                    </a>
                    <a href="#tahapan" class="btn-secondary">
                        <i class="fas fa-play-circle"></i> Pelajari Lebih Lanjut
                    </a>
                </div>
                <div class="hero-meta">
                    <strong>Periode Pendaftaran:</strong> 01 Juli 2025 - 31 Agustus 2025
                </div>
            </div>

            <div class="hero-image">
                @if(file_exists(public_path('assets/video/background-web.mp4')))
                    <video autoplay muted loop playsinline>
                        <source src="{{ asset('assets/video/background-web.mp4') }}" type="video/mp4">
                    </video>
                @elseif(file_exists(public_path('assets/img/bangunan-bn.png')))
                    <img src="{{ asset('assets/img/bangunan-bn.png') }}" alt="School Building">
                @else
                    <div style="width: 100%; height: 100%; background: rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; color: white;">
                        <i class="fas fa-building" style="font-size: 4rem; opacity: 0.5;"></i>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Tahapan Pendaftaran -->
    <section class="white-bg" id="tahapan">
        <div class="container">
            <h2 class="section-title section-title-gradient">Tahapan Pendaftaran</h2>
            <p class="section-subtitle">Ikuti 4 langkah mudah untuk menyelesaikan proses pendaftaran</p>

            <div class="tahapan-grid">
                <div class="tahapan-card">
                    <div class="step-number">1</div>
                    <h3>Registrasi Akun</h3>
                    <p>Buat akun baru dengan mengisi data pribadi Anda secara lengkap dan akurat.</p>
                </div>
                <div class="tahapan-card">
                    <div class="step-number">2</div>
                    <h3>Unggah Berkas</h3>
                    <p>Upload semua dokumen yang diperlukan sesuai dengan persyaratan yang telah ditentukan.</p>
                </div>
                <div class="tahapan-card">
                    <div class="step-number">3</div>
                    <h3>Pembayaran</h3>
                    <p>Lakukan pembayaran biaya pendaftaran melalui berbagai channel pembayaran yang tersedia.</p>
                </div>
                <div class="tahapan-card">
                    <div class="step-number">4</div>
                    <h3>Pengumuman Hasil</h3>
                    <p>Cek hasil seleksi Anda secara online melalui dashboard portal pendaftaran.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Program Keahlian -->
    <section class="light-bg" id="program">
        <div class="container">
            <h2 class="section-title section-title-gradient">Program Keahlian Tersedia</h2>
            <p class="section-subtitle">Pilih jurusan yang sesuai dengan minat dan bakat Anda</p>

            <div class="program-grid">
                <div class="program-card">
                    <div class="icon"><img src="{{ asset('assets/img/logo-jurusan/dkv-logo.jpeg') }}" alt="Desain Komunikasi Visual"></div>
                    <h3>Desain Komunikasi Visual</h3>
                    <p>Mempelajari desain grafis, branding, dan komunikasi visual modern untuk media digital.</p>
                    <div class="quota"><i class="fas fa-users"></i> Kuota: 36 siswa</div>
                    <a href="#" class="learn-more" onclick="openModal('dkv'); return false;">Pelajari lebih lanjut →</a>
                </div>

                <div class="program-card">
                    <div class="icon"><img src="{{ asset('assets/img/logo-jurusan/pplg-logo.jpeg') }}" alt="Rekayasa Perangkat Lunak"></div>
                    <h3>Rekayasa Perangkat Lunak</h3>
                    <p>Mengembangkan aplikasi web, mobile, dan desktop dengan teknologi terkini.</p>
                    <div class="quota"><i class="fas fa-users"></i> Kuota: 36 siswa</div>
                    <a href="#" class="learn-more" onclick="openModal('pplg'); return false;">Pelajari lebih lanjut →</a>
                </div>

                <div class="program-card">
                    <div class="icon"><img src="{{ asset('assets/img/logo-jurusan/anm-logo.jpeg') }}" alt="Animasi 2D dan 3D"></div>
                    <h3>Animasi 2D dan 3D</h3>
                    <p>Membuat animasi, motion graphics, dan efek visual untuk industri kreatif dan media.</p>
                    <div class="quota"><i class="fas fa-users"></i> Kuota: 36 siswa</div>
                    <a href="#" class="learn-more" onclick="openModal('anm'); return false;">Pelajari lebih lanjut →</a>
                </div>

                <div class="program-card">
                    <div class="icon"><img src="{{ asset('assets/img/logo-jurusan/akt-logo.jpeg') }}" alt="Akuntansi & Keuangan"></div>
                    <h3>Akuntansi & Keuangan</h3>
                    <p>Mengelola keuangan, pembukuan, dan administrasi keuangan lembaga dengan profesional.</p>
                    <div class="quota"><i class="fas fa-users"></i> Kuota: 36 siswa</div>
                    <a href="#" class="learn-more" onclick="openModal('akt'); return false;">Pelajari lebih lanjut →</a>
                </div>

                <div class="program-card">
                    <div class="icon"><img src="{{ asset('assets/img/logo-jurusan/bdp-logo.jpeg') }}" alt="Bisnis Daring & Pemasaran"></div>
                    <h3>Bisnis Daring & Pemasaran</h3>
                    <p>Strategi pemasaran digital, e-commerce, dan manajemen bisnis online terkini.</p>
                    <div class="quota"><i class="fas fa-users"></i> Kuota: 36 siswa</div>
                    <a href="#" class="learn-more" onclick="openModal('bdp'); return false;">Pelajari lebih lanjut →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistik -->
    <section class="blue-bg">
        <div class="container">
            <h2 class="section-title">Pencapaian Kami</h2>
            <p class="section-subtitle">Ribuan siswa telah mempercayakan pendidikan mereka kepada kami</p>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="number">98<span style="font-size: 1.5rem;">%</span></div>
                    <div class="label">Alumni Berprestasi</div>
                </div>
                <div class="stat-card">
                    <div class="number">95<span style="font-size: 1.5rem;">%</span></div>
                    <div class="label">Lulusan Terserap Kerja</div>
                </div>
                <div class="stat-card">
                    <div class="number">6</div>
                    <div class="label">Program Keahlian</div>
                </div>
                <div class="stat-card">
                    <div class="number">1500<span style="font-size: 1.5rem;">+</span></div>
                    <div class="label">Siswa Aktif</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Informasi Penting -->
    <section class="white-bg" id="info">
        <div class="container">
            <h2 class="section-title section-title-gradient">Informasi Penting</h2>
            <p class="section-subtitle">Hal-hal yang perlu Anda ketahui sebelum mendaftar</p>

            <div class="info-grid">
                <div class="info-card">
                    <h3>
                        <div class="icon"><i class="fas fa-file-check"></i></div>
                        Persyaratan Pendaftaran
                    </h3>
                    <p>Siapkan dokumen pribadi, ijazah atau NISN, akta kelahiran, kartu keluarga, serta pas foto ukuran 3x4 dan 4x6.</p>
                </div>

                <div class="info-card">
                    <h3>
                        <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
                        Biaya Pendaftaran
                    </h3>
                    <p>Biaya pendaftaran sebesar Rp 150.000, dapat dibayarkan melalui transfer bank atau payment gateway resmi.</p>
                </div>

                <div class="info-card">
                    <h3>
                        <div class="icon"><i class="fas fa-headset"></i></div>
                        Dukungan Pelanggan
                    </h3>
                    <p>Tim kami siap membantu Anda 24/7 melalui live chat, email, atau telepon untuk menjawab semua pertanyaan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Lokasi -->
    <section class="light-bg" id="lokasi">
        <div class="container">
            <h2 class="section-title section-title-gradient">Lokasi SMK Bakti Nusantara 666</h2>
            <p class="section-subtitle">Kunjungi kantor kami atau akses melalui portal online</p>

            <div class="map-container">
                <div id="mainMap"></div>
            </div>

            <div class="info-grid">
                <div class="info-card">
                    <h3>
                        <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
                        Alamat
                    </h3>
                    <p>Jl. Raya Percobaan No. 65, Cileunyi Kulon, Kec. Cileunyi, Kabupaten Bandung, Jawa Barat 40622</p>
                </div>

                <div class="info-card">
                    <h3>
                        <div class="icon"><i class="fas fa-phone"></i></div>
                        Kontak Telepon
                    </h3>
                    <p>Tel: (022) 1234 5678<br>WhatsApp: 0812-3456-7890<br>Email: info@smkbn666.sch.id</p>
                </div>

                <div class="info-card">
                    <h3>
                        <div class="icon"><i class="fas fa-clock"></i></div>
                        Jam Layanan
                    </h3>
                    <p>Senin - Jumat: 08:00 - 16:00 WIB<br>Sabtu: 08:00 - 12:00 WIB<br>Minggu: Tutup</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h3>SMK Bakti Nusantara 666</h3>
                    <p>Institusi pendidikan kejuruan yang berkomitmen menghasilkan lulusan berkualitas, berkarakter, dan siap menghadapi dunia kerja modern.</p>
                    <div class="social-links">
                        <a href="https://instagram.com/smkbaktinusantara666" target="_blank" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://facebook.com/smkbaktinusantara666" target="_blank" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://youtube.com/@baknustv9545" target="_blank" title="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="https://twitter.com/smkbaktinusantara666" target="_blank" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>

                <div class="footer-section">
                    <h3>Navigasi Cepat</h3>
                    <ul>
                        <li><a href="#tahapan">Tahapan Pendaftaran</a></li>
                        <li><a href="#program">Program Keahlian</a></li>
                        <li><a href="#info">Informasi Penting</a></li>
                        <li><a href="#lokasi">Lokasi & Kontak</a></li>
                        <li><a href="{{ route('login') }}">Portal Masuk</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3>Program Keahlian</h3>
                    <ul>
                        <li>Desain Komunikasi Visual</li>
                        <li>Rekayasa Perangkat Lunak</li>
                        <li>Animasi 2D dan 3D</li>
                        <li>Akuntansi & Keuangan</li>
                        <li>Bisnis Daring & Pemasaran</li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3>Hubungi Kami</h3>
                    <p><strong>Email:</strong><br>info@smkbn666.sch.id<br>admin@smkbn666.sch.id</p>
                    <p><strong>Telepon:</strong><br>(022) 1234 5678<br>WhatsApp: 0812-3456-7890</p>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} SMK Bakti Nusantara 666. Semua hak dilindungi. | Dikembangkan oleh Fijan Fauzi (Rexca)</p>
            </div>
        </div>
    </footer>

    <!-- Modal Pop-up untuk Detail Program -->
    <div id="programModal" class="program-modal">
        <div class="modal-overlay"></div>
        <div class="modal-container">
            <button class="modal-close" onclick="closeModal()">&times;</button>
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-icon"></div>
                    <h2 id="modalTitle">Program Keahlian</h2>
                </div>
                <div class="modal-body" id="modalBody">
                    <p>Loading...</p>
                </div>
                <div class="modal-footer">
                    <a href="{{ route('register') }}" class="modal-btn-primary">
                        <i class="fas fa-arrow-right"></i> Daftar Sekarang
                    </a>
                    <button class="modal-btn-secondary" onclick="closeModal()">
                        <i class="fas fa-times"></i> Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Program Details Data
        const programDetails = {
            dkv: {
                title: 'Desain Komunikasi Visual',
                icon: '{{ asset("assets/img/logo-jurusan/dkv-logo.jpeg") }}',
                description: 'Program Desain Komunikasi Visual mempersiapkan siswa untuk menjadi desainer grafis profesional yang mampu menciptakan karya visual yang menarik dan efektif untuk berbagai media.',
                overview: [
                    'Menguasai software desain grafis terkini (Adobe Creative Suite, Figma, etc)',
                    'Memahami prinsip-prinsip desain, tipografi, dan teori warna',
                    'Membuat desain untuk branding, advertising, dan media marketing',
                    'Mengembangkan portofolio desain berkualitas tinggi'
                ],
                skills: [
                    'Adobe Photoshop & Illustrator',
                    'UI/UX Design',
                    'Branding & Corporate Identity',
                    'Motion Graphics & Animation'
                ],
                career: 'Graphic Designer, UI/UX Designer, Marketing Creative, Brand Designer, Freelance Designer',
                quota: 36
            },
            pplg: {
                title: 'Rekayasa Perangkat Lunak',
                icon: '{{ asset("assets/img/logo-jurusan/pplg-logo.jpeg") }}',
                description: 'Program Rekayasa Perangkat Lunak mengajarkan pengembangan aplikasi modern dengan fokus pada web development, mobile development, dan best practices dalam software engineering.',
                overview: [
                    'Menguasai pemrograman web (HTML, CSS, JavaScript, PHP, Python)',
                    'Mengembangkan aplikasi mobile untuk iOS dan Android',
                    'Memahami database design dan management',
                    'Menerapkan metodologi agile dan clean code'
                ],
                skills: [
                    'Web Development (Frontend & Backend)',
                    'Mobile App Development',
                    'Database Management',
                    'API Development & Integration'
                ],
                career: 'Web Developer, Mobile Developer, Backend Developer, Full Stack Developer, Software Engineer',
                quota: 36
            },
            anm: {
                title: 'Animasi 2D dan 3D',
                icon: '{{ asset("assets/img/logo-jurusan/anm-logo.jpeg") }}',
                description: 'Program Animasi 2D dan 3D mempersiapkan siswa untuk berkarir di industri kreatif dan entertainment dengan fokus pada pembuatan animasi, motion graphics, dan visual effects.',
                overview: [
                    'Menguasai software animasi profesional (Adobe Animate, Blender, Cinema 4D)',
                    'Membuat animasi 2D dan 3D berkualitas broadcast',
                    'Mengembangkan motion graphics untuk video marketing',
                    'Membuat visual effects untuk film, iklan, dan game'
                ],
                skills: [
                    'Character Animation',
                    'Motion Graphics Design',
                    '3D Modeling & Rendering',
                    'Visual Effects Creation'
                ],
                career: 'Animator, Motion Graphics Designer, VFX Artist, 3D Artist, Game Artist, Content Creator',
                quota: 36
            },
            akt: {
                title: 'Akuntansi & Keuangan',
                icon: '{{ asset("assets/img/logo-jurusan/akt-logo.jpeg") }}',
                description: 'Program Akuntansi & Keuangan mempersiapkan siswa untuk mengelola keuangan dan administrasi akuntansi profesional sesuai standar nasional dan internasional.',
                overview: [
                    'Memahami prinsip akuntansi dan standar PSAK/IFRS',
                    'Menguasai software akuntansi modern (MYOB, Accurate, SAP)',
                    'Mengelola laporan keuangan dan analisis finansial',
                    'Memahami perpajakan, audit, dan compliance'
                ],
                skills: [
                    'Financial Accounting',
                    'Management Accounting',
                    'Tax & Compliance',
                    'Financial Analysis & Reporting'
                ],
                career: 'Accountant, Bookkeeper, Financial Analyst, Tax Specialist, Auditor, Finance Manager',
                quota: 36
            },
            bdp: {
                title: 'Bisnis Daring & Pemasaran',
                icon: '{{ asset("assets/img/logo-jurusan/bdp-logo.jpeg") }}',
                description: 'Program Bisnis Daring & Pemasaran mengajarkan strategi pemasaran digital dan e-commerce untuk mengembangkan bisnis online yang sukses dan menguntungkan.',
                overview: [
                    'Menguasai digital marketing strategy dan tools',
                    'Mengelola platform e-commerce dan online store',
                    'Membuat content marketing dan social media management',
                    'Menganalisis data dan metrics untuk optimization'
                ],
                skills: [
                    'Social Media Marketing',
                    'E-Commerce Management',
                    'Digital Marketing Strategy',
                    'Content Creation & SEO'
                ],
                career: 'Digital Marketer, E-Commerce Manager, Content Creator, Social Media Manager, Marketing Analyst, Entrepreneur',
                quota: 36
            }
        };

        // Open Modal Function
        function openModal(programKey) {
            const program = programDetails[programKey];
            if (!program) return;

            const modal = document.getElementById('programModal');
            const modalTitle = document.getElementById('modalTitle');
            const modalIcon = document.querySelector('.modal-icon');
            const modalBody = document.getElementById('modalBody');

            modalTitle.textContent = program.title;
            modalIcon.innerHTML = `<img src="${program.icon}" alt="${program.title}" style="width: 60px; height: 60px; object-fit: contain;">`;

            let overviewHTML = '<strong>Kompetensi yang Dipelajari:</strong><ul style="margin: 0.5rem 0; padding-left: 1.5rem;">';
            program.overview.forEach(item => {
                overviewHTML += `<li style="margin-bottom: 0.5rem;">${item}</li>`;
            });
            overviewHTML += '</ul>';

            let skillsHTML = '<strong>Keahlian Utama:</strong><div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin: 0.5rem 0;">';
            program.skills.forEach(skill => {
                skillsHTML += `<span style="background: linear-gradient(135deg, #e8f1f8 0%, #d0e5f7 100%); color: #1e5a96; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.85rem; font-weight: 500;">${skill}</span>`;
            });
            skillsHTML += '</div>';

            modalBody.innerHTML = `
                <p style="line-height: 1.8; margin-bottom: 1rem; color: #555;">${program.description}</p>
                <div style="margin-bottom: 1rem;">${overviewHTML}</div>
                <div style="margin-bottom: 1rem;">${skillsHTML}</div>
                <div style="background: #f0f8ff; padding: 1rem; border-radius: 8px; border-left: 4px solid #1e5a96;">
                    <strong style="color: #1e5a96;">Prospek Karir:</strong>
                    <p style="margin: 0.5rem 0 0 0; color: #555;">${program.career}</p>
                </div>
                <div style="background: #fef3e2; padding: 1rem; border-radius: 8px; margin-top: 1rem; border-left: 4px solid #f59e0b;">
                    <strong style="color: #f59e0b;">Kuota Penerimaan:</strong>
                    <p style="margin: 0.5rem 0 0 0; color: #555;"><i class="fas fa-users"></i> ${program.quota} siswa</p>
                </div>
            `;

            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        // Close Modal Function
        function closeModal() {
            const modal = document.getElementById('programModal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Close modal ketika klik overlay
        document.addEventListener('DOMContentLoaded', () => {
            const modalOverlay = document.querySelector('.modal-overlay');
            if (modalOverlay) {
                modalOverlay.addEventListener('click', closeModal);
            }

            // Close modal dengan ESC key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeModal();
                }
            });
        });

        // ============= HERO PARALLAX & INTERACTIVE EFFECTS =============
        document.addEventListener('DOMContentLoaded', () => {
            const heroSection = document.querySelector('section.hero');
            const floatingElements = document.querySelectorAll('.floating-element');
            const floatingGlows = document.querySelectorAll('.floating-glow');

            // Mouse parallax effect untuk floating elements
            if (heroSection) {
                heroSection.addEventListener('mousemove', (e) => {
                    const rect = heroSection.getBoundingClientRect();
                    const x = (e.clientX - rect.left) / rect.width;
                    const y = (e.clientY - rect.top) / rect.height;

                    floatingElements.forEach((element, index) => {
                        const speed = (index + 1) * 10;
                        const moveX = (x - 0.5) * speed;
                        const moveY = (y - 0.5) * speed;
                        element.style.transform = `translate(calc(-50% + ${moveX}px), calc(-50% + ${moveY}px))`;
                    });

                    floatingGlows.forEach((glow, index) => {
                        const speed = (index + 1) * 15;
                        const moveX = (x - 0.5) * speed;
                        const moveY = (y - 0.5) * speed;
                        glow.style.transform = `translate(${moveX}px, ${moveY}px)`;
                    });
                });

                // Reset position ketika mouse leave
                heroSection.addEventListener('mouseleave', () => {
                    floatingElements.forEach((element) => {
                        element.style.transform = '';
                    });
                    floatingGlows.forEach((glow) => {
                        glow.style.transform = '';
                    });
                });
            }
        });

        // Intersection Observer untuk scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    
                    // Add stagger class berdasarkan index
                    if (element.classList.contains('tahapan-card')) {
                        element.classList.add('stagger-' + (index % 4 + 1));
                    } else if (element.classList.contains('program-card')) {
                        element.classList.add('stagger-' + (index % 6 + 1));
                    } else if (element.classList.contains('stat-card')) {
                        element.classList.add('stagger-' + (index % 4 + 1));
                    } else if (element.classList.contains('info-card')) {
                        element.classList.add('stagger-' + (index % 3 + 1));
                    }
                    
                    // Add visible class untuk trigger animasi
                    element.classList.add('visible');
                    
                    // Optional: stop observing setelah animasi trigger
                    observer.unobserve(element);
                }
            });
        }, observerOptions);

        // Observe semua card elements
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.tahapan-card, .program-card, .stat-card, .info-card, section .section-title, section .section-subtitle').forEach(element => {
                observer.observe(element);
            });
        });

        function toggleMobileMenu() {
            console.log('Mobile menu toggled');
        }

        // Initialize Google Map
        function initMap() {
            if (typeof google === 'undefined') return;

            const schoolLocation = { lat: -6.941335027791342, lng: 107.74030256519555 };
            const map = new google.maps.Map(document.getElementById('mainMap'), {
                center: schoolLocation,
                zoom: 13,
                mapTypeControl: true,
                streetViewControl: false,
                fullscreenControl: false,
                zoomControl: true,
                disableDefaultUI: false
            });

            const marker = new google.maps.Marker({
                position: schoolLocation,
                map: map,
                title: 'SMK Bakti Nusantara 666',
                icon: {
                    path: google.maps.SymbolPath.CIRCLE,
                    scale: 12,
                    fillColor: '#1e5a96',
                    fillOpacity: 1,
                    strokeColor: '#ffffff',
                    strokeWeight: 2
                }
            });

            const infoWindow = new google.maps.InfoWindow({
                content: '<div style="padding: 8px; color: #1a202c;"><b>SMK Bakti Nusantara 666</b><br>Jl. Raya Percobaan No.65, Cileunyi Kulon<br>Bandung, Jawa Barat</div>'
            });

            marker.addListener('click', () => {
                infoWindow.open(map, marker);
            });
        }

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href !== '#') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth' });
                    }
                }
            });
        });

        // Initialize map when page loads
        window.addEventListener('load', initMap);
    </script>
</body>
</html>
