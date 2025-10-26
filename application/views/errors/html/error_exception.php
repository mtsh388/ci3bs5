<!DOCTYPE html>
<html>

<head>
  <title>Terjadi Kesalahan</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f8f9fa;
      padding: 30px;
    }

    .error-box {
      background: white;
      border: 1px solid #ddd;
      padding: 20px;
      border-radius: 8px;
    }
  </style>
</head>

<body>
  <div class="error-box">
    <h1>Terjadi Kesalahan!</h1>
    <p><?php echo $message; ?></p>
  </div>
</body>

</html>