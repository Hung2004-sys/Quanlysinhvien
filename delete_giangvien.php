/* ===== Reset cơ bản ===== */
body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    background-color: #ffffff;
    color: #000000;
    font-weight: bold; /* chữ đen đậm */
}

/* ===== Dark mode ===== */
body.dark-mode {
    background-color: #121212;
    color: #000000; /* chữ vẫn đen đậm */
}

/* ===== Header ===== */
.header {
    background: #f0f0f0;
    padding: 15px;
    text-align: center;
    border-bottom: 2px solid #000;
}
body.dark-mode .header {
    background: #1e1e1e;
}

.header h1 {
    margin: 0;
    font-size: 24px;
}

/* ===== User info ===== */
.user-info {
    margin-top: 10px;
}

/* ===== Container chính ===== */
.container {
    padding: 20px;
}

/* ===== Ô tìm kiếm ===== */
.search-box {
    margin-bottom: 15px;
}
.search-box input {
    padding: 6px;
    border: 2px solid #000;
    border-radius: 4px;
    font-weight: bold;
}
.search-box button {
    padding: 6px 12px;
    border: 2px solid #000;
    border-radius: 4px;
    font-weight: bold;
    background: #ddd;
    cursor: pointer;
}
.search-box button:hover {
    background: #bbb;
}

/* ===== Bảng ===== */
table {
    width: 100%;
    border-collapse: collapse;
}
table th, table td {
    border: 2px solid #000;
    padding: 10px;
    text-align: center;
}
table th {
    background: #f5f5f5;
}
body.dark-mode table th {
    background: #333;
}

/* ===== Nút chung ===== */
a, button {
    font-weight: bold;
    text-decoration: none;
    padding: 6px 12px;
    border-radius: 4px;
    border: 2px solid #000;
    display: inline-block;
    margin: 2px;
    cursor: pointer;
    color: #000000; /* chữ đen đậm */
}

/* ===== Nút thêm / lưu (xanh lá) ===== */
.btn-add {
    background-color: #4CAF50; /* xanh lá */
}
body.dark-mode .btn-add {
    background-color: #2e7d32;
}

/* ===== Nút sửa (xanh dương) ===== */
.btn-edit {
    background-color: #2196F3; /* xanh dương */
}
body.dark-mode .btn-edit {
    background-color: #1565c0;
}

/* ===== Nút xóa (đỏ) ===== */
.btn-delete {
    background-color: #f44336; /* đỏ */
}
body.dark-mode .btn-delete {
    background-color: #b71c1c;
}

/* ===== Hover ===== */
a:hover, button:hover {
    opacity: 0.85;
}
