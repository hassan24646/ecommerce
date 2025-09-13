<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login Page</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    
</head>

<body class="bg-primary">
    <div class="container py-5">
        <div class="row justify-content-center align-items-center">
            <div class="col-lg-10">
                <div class="card shadow-lg">
                    <div class="row g-0">
                        <!-- Left Image Section -->
                         <div class="col-lg-6 login-image"> 
                            <img src="images/login.png" alt="" class="img-fluid" onclick="redirectToIndex()" > 
                        </div>

                        <!-- Right Form Section -->
                        <div class="col-lg-6">
                            <div class="p-5">
                                <h2 class="text-center text-primary mb-4">Log in</h2>

                                <form action="{{route('auth.login.submit')}}" method="POST"> 
                                    @csrf
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email address</label>
                                        <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="password" class="form-label">Password</label>
                                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                                    </div>
                                    <div class="form-check mb-3">
                                        <input type="checkbox" class="form-check-input" id="rememberMe">
                                        <label class="form-check-label" for="rememberMe">Remember Me</label>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">Login</button>

                                    <div class="mt-3">
                                        <button class="btn btn-danger w-100 mb-2">
                                            <i class="fab fa-google"></i> Login with Google
                                        </button>
                                        <button class="btn btn-primary w-100">
                                            <i class="fab fa-facebook-f"></i> Login with Facebook
                                        </button>
                                    </div>

                                    <div class="text-center mt-3">
                                        <a href="#" class="text-muted small">Forgot Password?</a>
                                    </div>
                                    <div class="text-center mt-2">
                                         <a href="{{route('register')}}" class="text-muted small">Create an Account!</a> 

                                    
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script> 

</body>

</html>