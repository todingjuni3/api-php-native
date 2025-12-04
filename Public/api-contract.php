<?php
// File: public/api_contract.php

$contracts = [
  [
    'Endpoint' => '/api/v1/health',
    'Method' => 'GET',
    'Auth' => 'Tidak perlu',
    'Deskripsi' => 'Mengecek apakah API aktif.',
    'Request' => '-',
    'Response' => '200 OK: { "status":"ok", "time":"2025-10-29T09:00:00+08:00" }'
  ],
  [
    'Endpoint' => '/api/v1/version',
    'Method' => 'GET',
    'Auth' => 'Tidak perlu',
    'Deskripsi' => 'Menampilkan versi API yang digunakan.',
    'Request' => '-',
    'Response' => '200 OK: { "version":"1.0.0" }'
  ],
  [
    'Endpoint' => '/api/v1/auth/login',
    'Method' => 'POST',
    'Auth' => 'Tidak perlu',
    'Deskripsi' => 'Login dengan email & password untuk mendapatkan JWT token.',
    'Request' => '{ "email":"admin@example.com", "password":"semuelyp" }',
    'Response' => '200 OK: { "token":"<JWT_TOKEN>" }'
  ],
  [
    'Endpoint' => '/api/v1/users',
    'Method' => 'GET',
    'Auth' => 'Bearer token',
    'Deskripsi' => 'Menampilkan semua user dengan pagination.',
    'Request' => 'Query: ?page=1&per_page=10',
    'Response' => '200 OK: { "data":[{...}], "meta":{...} }'
  ],
  [
    'Endpoint' => '/api/v1/users/{id}',
    'Method' => 'GET',
    'Auth' => 'Bearer token',
    'Deskripsi' => 'Menampilkan detail user berdasarkan ID.',
    'Request' => '-',
    'Response' => '200 OK: { "id":1, "name":"Admin", ... }'
  ],
  [
    'Endpoint' => '/api/v1/users',
    'Method' => 'POST',
    'Auth' => 'Bearer token (admin)',
    'Deskripsi' => 'Membuat user baru.',
    'Request' => '{ "name":"Andre", "email":"andre@example.com", "password":"123456", "role":"user" }',
    'Response' => '201 Created: { "id":5, "name":"Andre", ... }'
  ],
  [
    'Endpoint' => '/api/v1/users/{id}',
    'Method' => 'PUT',
    'Auth' => 'Bearer token (admin)',
    'Deskripsi' => 'Mengubah data user.',
    'Request' => '{ "name":"Andre Z", "email":"andre@example.com", "role":"admin" }',
    'Response' => '200 OK: { "id":5, "name":"Andre Z", ... }'
  ],
  [
    'Endpoint' => '/api/v1/users/{id}',
    'Method' => 'DELETE',
    'Auth' => 'Bearer token (admin)',
    'Deskripsi' => 'Menghapus user berdasarkan ID.',
    'Request' => '-',
    'Response' => '200 OK: { "deleted":true }'
  ],
  [
    'Endpoint' => '/api/v1/upload',
    'Method' => 'POST',
    'Auth' => 'Bearer token',
    'Deskripsi' => 'Upload file (pdf/jpg/png) maksimal 2MB.',
    'Request' => 'form-data: file=<upload>',
    'Response' => '201 Created: { "path":"/uploads/xxxx.png" }'
  ],
  [
    'Endpoint' => 'Semua endpoint',
    'Method' => 'ANY',
    'Auth' => 'Semua user',
    'Deskripsi' => 'Rate limit: maks 100 request / 60 detik / token atau IP.',
    'Request' => '-',
    'Response' => '429 Too Many Requests'
  ],
];

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kontrak API v1 - PHP Native</title>
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: #f7f9fc;
      margin: 40px;
      color: #222;
    }
    h1 {
      text-align: center;
      color: #2a4d8f;
      margin-bottom: 30px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      background: white;
    }
    th, td {
      padding: 12px 15px;
      border: 1px solid #ccc;
      vertical-align: top;
    }
    th {
      background: #2a4d8f;
      color: white;
      text-align: left;
    }
    tr:nth-child(even) {
      background: #f0f4ff;
    }
    code {
      background: #eef;
      padding: 2px 4px;
      border-radius: 4px;
      font-family: monospace;
    }
    .footer {
      text-align: center;
      margin-top: 40px;
      color: #555;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <h1>📘 Kontrak API v1 – PHP Native</h1>
  <table>
    <thead>
      <tr>
        <th>Endpoint</th>
        <th>Method</th>
        <th>Auth</th>
        <th>Deskripsi</th>
        <th>Request</th>
        <th>Response</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($contracts as $c): ?>
      <tr>
        <td><code><?= htmlspecialchars($c['Endpoint']) ?></code></td>
        <td><?= htmlspecialchars($c['Method']) ?></td>
        <td><?= htmlspecialchars($c['Auth']) ?></td>
        <td><?= htmlspecialchars($c['Deskripsi']) ?></td>
        <td><pre><?= htmlspecialchars($c['Request']) ?></pre></td>
        <td><pre><?= htmlspecialchars($c['Response']) ?></pre></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="footer">
    Versi API: v1.0.0 | Dibuat oleh Praktikum Pemrograman Jaringan © <?= date('Y') ?>
  </div>
</body>
</html>
