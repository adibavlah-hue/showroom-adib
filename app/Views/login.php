<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Login - Honda Showroom</title>
    <style>
        body { 
            background: url('https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?q=80&w=2000') no-repeat center center fixed; 
            background-size: cover; height: 100vh; display: flex; align-items: center; 
        }
        .login-card { background: rgba(255, 255, 255, 0.95); border-radius: 25px; backdrop-filter: blur(10px); }
        .btn-danger { background-color: #e60012; border: none; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card login-card shadow-lg p-4 border-0">
                <div class="card-body text-center">
                    <h3 class="fw-bold mb-4">SHOWROOM <span class="text-danger">LOGIN</span></h3>
                    <form action="/auth/login" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3 text-start">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control rounded-pill" required>
                        </div>
                        <div class="mb-3 text-start">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control rounded-pill" required>
                        </div>
                        <button type="submit" class="btn btn-danger w-100 rounded-pill mt-3 py-2 fw-bold">MASUK</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>