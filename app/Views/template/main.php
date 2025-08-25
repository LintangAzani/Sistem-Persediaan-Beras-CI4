<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title> Sistem Manajemen Persediaan</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="<?= base_url('assets/css/main.css') ?>">
</head>
<body>
    <?= $this->include('template/sidebar') ?>
    <?= $this->include('template/header') ?>
    <?= $this->renderSection('content') ?>
    <script src="/js/sidebar.js"></script>
</body>
</html>
