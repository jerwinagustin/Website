<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="d-flex align-items-center justify-content-center vh-100 bg-primary">
  <div class="card shadow-lg p-5 border-0 text-center bg-light" style="max-width: 400px; width: 100%;">
    <div class="mb-4">
      <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
        <i class="bi bi-person-fill fs-2"></i>
      </div>
    </div>
    <h4 class="mb-3 text-dark">Sign Up</h4>
    <form>
      <div class="row mb-3">
        <div class="col">
          <input type="text" class="form-control" id="firstName" placeholder="First Name" required>
        </div>
        <div class="col">
          <input type="text" class="form-control" id="lastName" placeholder="Last Name" required>
        </div>
      </div>
      <div class="mb-3">
        <input type="text" class="form-control" id="username" placeholder="Username" required>
      </div>
      <div class="mb-4">
        <input type="password" class="form-control" id="password" placeholder="Password" required>
      </div>
      <button type="submit" class="btn btn-warning w-100 fw-bold">Create Account</button>
    </form>
  </div>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</body>
</html>