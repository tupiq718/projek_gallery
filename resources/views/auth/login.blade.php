<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Premium Gallery</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { 
            box-sizing: border-box; 
            margin: 0; 
            padding: 0; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
        }

        body { 
            background-color: #050505; /* Hitam pekat */
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            overflow: hidden;
            position: relative;
        }

        /* Dekorasi Background agar tidak monoton (Efek Glow) */
        body::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            background: #0070ff;
            filter: blur(150px);
            border-radius: 50%;
            top: -100px;
            right: -100px;
            opacity: 0.15;
        }

        .card { 
            background-color: #111111; /* Card hitam sedikit terang */
            padding: 48px; 
            border-radius: 24px; 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); 
            width: 100%; 
            max-width: 420px; 
            border: 1px solid #222222; /* Border gelap tipis */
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

        .form-group { margin-bottom: 24px; }

        .form-group label { 
            display: block; 
            margin-bottom: 10px; 
            font-weight: 600; 
            font-size: 13px; 
            color: #eeeeee; /* Kontras tinggi */
        }

        .form-group input { 
            width: 100%; 
            padding: 14px 18px; 
            background-color: #1a1a1a;
            border: 2px solid #222222; 
            border-radius: 12px; 
            outline: none; 
            font-size: 15px; 
            color: #ffffff;
            transition: all 0.25s ease; 
        }

        .form-group input:focus { 
            border-color: #0070ff; /* Biru Elektrik */
            background-color: #111111;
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
            transition: all 0.3s ease; 
            margin-top: 8px;
            box-shadow: 0 4px 15px rgba(0, 112, 255, 0.3);
        }

        .btn:hover { 
            background-color: #0060df;
            box-shadow: 0 8px 25px rgba(0, 112, 255, 0.5);
            transform: translateY(-2px);
        }

        .alert { 
            padding: 14px; 
            margin-bottom: 24px; 
            border-radius: 12px; 
            font-size: 14px; 
            font-weight: 600;
        }
        .alert-danger { background: rgba(255, 59, 48, 0.1); color: #ff3b30; border: 1px solid rgba(255, 59, 48, 0.2); }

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

        .link a:hover { 
            color: #0070ff;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Sign In.</h2>
        <p>Access your professional gallery dashboard.</p>
        
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="Username">Username</label>
                <input type="text" id="Username" name="Username" placeholder="taufiq" required autofocus>
            </div>
            <div class="form-group">
                <label for="Password">Password</label>
                <input type="password" id="Password" name="Password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn">Continue</button>
        </form>
        
        <div class="link">
            New user? <a href="{{ route('register') }}">Create Account</a>
        </div>
    </div>
</body>
</html>