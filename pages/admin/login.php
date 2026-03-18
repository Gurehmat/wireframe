<?php
include '../../config/db.php';
include 'auth.php';

// If already logged in, redirect to home
if (isAdminLoggedIn()) {
    header('Location: /');
    exit;
}

$error = '';
$form_submitted = false;

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_submitted = true;
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username and password are required';
    } else {
        $admin = verifyAdminCredentials($username, $password);
        if ($admin) {
            loginAdmin($admin['id']);
            $redirect = $_GET['redirect'] ?? '/';
            header('Location: ' . $redirect);
            exit;
        } else {
            $error = 'Invalid username or password';
        }
    }
}
?>
<?php include '../../includes/header.php'; ?>

<div class="hero">
    <h1>Admin Login</h1>
    <p>VentureHub Administration Portal</p>
</div>

<div class="container container-main">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Admin Access</h4>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error!</strong> <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username *</label>
                            <input type="text" class="form-control" id="username" name="username" 
                                   value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" 
                                   required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password *</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <button type="submit" class="btn btn-mvcc btn-block w-100">Login</button>
                    </form>
                </div>
            </div>

            <div class="alert alert-info mt-3">
                <strong>Demo Account:</strong><br>
                Username: <code>admin</code><br>
                Password: <code>admin123</code>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
