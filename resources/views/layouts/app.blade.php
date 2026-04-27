<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile | Nocturnal Edition</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    
    <style>
        :root {
            --bg-deep: #0b0e14;
            --card-dark: #161b22;
            --neon-teal: #00f2ff;
            --neon-purple: #bc13fe;
            --text-ghost: #8b949e;
            --pure-white: #ffffff;
            --border-muted: #30363d;
        }

        /* 1. GLOBAL TEXT VISIBILITY */
        body { 
            background-color: var(--bg-deep); 
            color: var(--pure-white) !important; 
            font-family: 'Segoe UI', Roboto, sans-serif;
        }

        /* Force any potential dark text from Bootstrap to Pure White */
        h1, h2, h3, h4, h5, p, span, div, td, th {
            color: var(--pure-white);
        }

        .text-ghost { color: var(--text-ghost) !important; }

        /* 2. FORM & INPUT VISIBILITY FIXES */
        .form-label { 
            color: var(--pure-white) !important; 
            font-weight: 600; 
            margin-bottom: 0.5rem;
        }

        .form-control {
            background-color: #0d1117 !important;
            border: 1px solid var(--border-muted) !important;
            color: var(--pure-white) !important; /* Fixes "typing in black" issue */
            padding: 0.75rem 1rem;
        }

        .form-control::placeholder {
            color: var(--text-ghost) !important;
            opacity: 0.6;
        }

        .form-control:focus {
            background-color: #0d1117 !important;
            border-color: var(--neon-teal) !important;
            color: #ffffff !important;
            box-shadow: 0 0 10px rgba(0, 242, 255, 0.2);
        }

        /* 3. CARD & COMPONENT STYLING */
        .navbar { 
            background-color: var(--card-dark); 
            border-bottom: 1px solid var(--border-muted); 
        }

        .card { 
            background-color: var(--card-dark); 
            border: 1px solid var(--border-muted); 
            border-radius: 16px;
        }

        /* 4. TABLE STYLING */
        /* Strip Bootstrap's default row coloring */
        .table > :not(caption) > * > * {
            background-color: transparent !important;
            color: var(--pure-white) !important;
            border-bottom: 1px solid #21262d !important; /* Subtle dark border */
        }

        /* Force row borders to show up in dark mode */
        .table tr {
            border-color: var(--border-muted) !important;
        }

        /* Hover effect: Subtle highlight so you know which row you're on */
        .table-hover tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.05) !important;
        }

        /* Ensure the header text is actually black since the background is light */
        .table-light-header th {
            color: #1a1a1a !important;
            background-color: #f0f6fc !important;
            border: none !important;
        }

        .qr-container {
            background: #ffffff; /* Must stay white for QR scanning */
            padding: 10px;
            border-radius: 12px;
            display: inline-block;
            box-shadow: 0 0 20px rgba(0, 242, 255, 0.15);
        }

        /* 5. CUSTOM NEON BUTTONS */
        .btn-neon {
            background: linear-gradient(45deg, var(--neon-teal), var(--neon-purple));
            color: #000000 !important;
            border: none;
            font-weight: 700;
            border-radius: 10px;
            transition: 0.3s;
        }
        
        .btn-neon:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(188, 19, 254, 0.4);
            color: #000000 !important;
        }

        .btn-outline-neon {
            border: 1px solid var(--neon-teal);
            color: var(--neon-teal) !important;
            background: transparent;
            border-radius: 8px;
        }

        .btn-outline-neon:hover {
            background: var(--neon-teal);
            color: #000000 !important;
        }

        /* Input Group Fix (Search Icons) */
        .input-group-text {
            background-color: #0d1117 !important;
            border: 1px solid var(--border-muted) !important;
            color: var(--neon-teal) !important;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark mb-5 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('students.index') }}">
                <span style="color: var(--neon-purple);">🌘</span> STUDENT_MANAGEMENT
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-info border-0 shadow-sm text-center bg-dark" style="border-left: 5px solid var(--neon-teal) !important; color: var(--neon-teal);">
                ✨ {{ session('success') }} ✨
            </div>
        @endif

        @yield('content')
    </div>

</body>
</html>