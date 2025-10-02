<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Login - MoboVet</title>
    <link rel="stylesheet" href="../styling/main.css">
</head>
<body>
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="../index.php">Mobo<span>Vet</span></a>
                </div>
            </div>
        </div>
    </header>

    <section class="section" style="padding-top: 120px;">
        <div class="container">
            <div class="card" style="max-width: 400px; margin: 0 auto;">
                <div class="card-header text-center">
                    <h2>Client Portal Login</h2>
                </div>
                <div class="card-body">
                    <?php if (isset($error)): ?>
                        <div style="background-color: var(--color-danger); color: white; padding: 1rem; border-radius: var(--border-radius-sm); margin-bottom: 1rem;">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="client-portal.php">
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" data-validate="required|email" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" data-validate="required" required>
                        </div>
                        
                        <button type="submit" name="login" class="btn btn-primary" style="width: 100%;">Login</button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <p><small>Demo credentials: demo@mobovet.com / demo123</small></p>
                        <a href="forgot-password.php">Forgot Password?</a> | 
                        <a href="register.php">Create Account</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="../js/main.js"></script>
</body>
</html>