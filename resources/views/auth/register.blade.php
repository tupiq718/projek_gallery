<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - Premium Gallery</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { 
            box-sizing: border-box; 
            margin: 0; 
            padding: 0; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
        }

        body { 
            background-color: #050505; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            padding: 40px 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Dekorasi Glow di pojok bawah untuk variasi dari halaman Login */
        body::before {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            background: #0070ff;
            filter: blur(180px);
            border-radius: 50%;
            bottom: -150px;
            left: -150px;
            opacity: 0.12;
            z-index: 0;
        }

        .card { 
            background-color: #111111; 
            padding: 40px; 
            border-radius: 24px; 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7); 
            width: 100%; 
            max-width: 600px; /* Lebih lebar untuk menampung grid */
            border: 1px solid #222222;
            z-index: 1;
        }

        .card h2 { 
            text-align: left; 
            margin-bottom: 8px; 
            color: #ffffff; 
            font-weight: 800;
            font-size: 32px;
            letter-spacing: -1px;
        }

        .card p {
            color: #777777;
            font-size: 14px;
            margin-bottom: 32px;
            font-weight: 500;
        }

        /* Grid System agar form rapi */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr; /* Dua kolom */
            gap: 20px;
        }

        /* Alamat dibuat full width di bawah grid */
        .full-width {
            grid-column: span 2;
        }

        .form-group { margin-bottom: 5px; }

        .form-group label { 
            display: block; 
            margin-bottom: 10px; 
            font-weight: 600; 
            font-size: 12px; 
            color: #aaaaaa;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-group input, .form-group textarea { 
            width: 100%; 
            padding: 14px 18px; 
            background-color: #1a1a1a;
            border: 2px solid #222222; 
            border-radius: 12px; 
            outline: none; 
            font-size: 14px; 
            color: #ffffff;
            transition: all 0.25s ease; 
        }

        .form-group textarea { 
            resize: none;
            min-height: 100px;
        }

        .form-group input:focus, .form-group textarea:focus { 
            border-color: #0070ff; 
            background-color: #111111;
            box-shadow: 0 0 0 4px rgba(0, 112, 255, 0.1);
        }

        .error { 
            color: #ff3b30; 
            font-size: 11px; 
            margin-top: 6px; 
            font-weight: 600;
        }

        .btn { 
            width: 100%; 
            padding: 16px; 
            background-color: #0070ff;
            color: #ffffff; 
            border: none; 
            border-radius: 12px; 
            font-size: 16px; 
            font-weight: 700; 
            cursor: pointer; 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
            margin-top: 20px;
            box-shadow: 0 4px 15px rgba(0, 112, 255, 0.3);
        }

        .btn:hover { 
            background-color: #0060df;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 112, 255, 0.5);
        }

        .link { 
            text-align: center; 
            margin-top: 32px; 
            font-size: 14px; 
            color: #777777;
        }

        .link a { 
            color: #ffffff; 
            text-decoration: none; 
            font-weight: 700;
            border-bottom: 1.5px solid #0070ff;
            padding-bottom: 2px;
        }

        .link a:hover { color: #0070ff; }

        /* Responsive untuk HP agar jadi 1 kolom lagi */
        @media (max-width: 600px) {
            .form-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: span 1; }
            .card { padding: 30px 20px; }
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Join Us.</h2>
        <p>Create your account to start managing your gallery.</p>
        
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label for="Username">Username</label>
                    <input type="text" id="Username" name="Username" value="{{ old('Username') }}" placeholder="taufiq_riz" required autofocus>
                    @error('Username') <div class="error">{{ $message }}</div> @enderror
                </div>
                
                <div class="form-group">
                    <label for="Email">Email</label>
                    <input type="email" id="Email" name="Email" value="{{ old('Email') }}" placeholder="taufiq@dev.com" required>
                    @error('Email') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="Password">Password</label>
                    <input type="password" id="Password" name="Password" placeholder="••••••••" required>
                    @error('Password') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="NamaLengkap">Full Name</label>
                    <input type="text" id="NamaLengkap" name="NamaLengkap" value="{{ old('NamaLengkap') }}" placeholder="Taufiq Rizardo" required>
                    @error('NamaLengkap') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group full-width">
                    <label for="Alamat">Address</label>
                    <textarea id="Alamat" name="Alamat" placeholder="Jl. Raya Wagir" required>{{ old('Alamat') }}</textarea>
                    @error('Alamat') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <button type="submit" class="btn">Create Account</button>
        </form>

        <div class="link">
            Already have an account? <a href="{{ route('login') }}">Sign In</a>
        </div>
    </div>
</body>
</html>