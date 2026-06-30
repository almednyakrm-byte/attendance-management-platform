**list_مدرسين.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مدرسين</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            background-color: #4ade80;
            color: #fff;
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        .header a {
            color: #fff;
            text-decoration: none;
        }
        .header a:hover {
            color: #ccc;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .table th {
            background-color: #f0f0f0;
        }
        .table tr:hover {
            background-color: #f9f9f9;
        }
        .search-bar {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .search-bar input[type="search"] {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
        }
        .search-bar input[type="search"]:focus {
            outline: none;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="index.php">الرئيسية</a>
            <span class="text-lg font-bold">مدرسين</span>
            <a href="logout.php">تسجيل الخروج</a>
            <span class="text-lg font-bold">مرحباً <?php echo $_SESSION['username']; ?></span>
        </div>
        <div class="mt-4">
            <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_مدرسين.php'">إضافة جديد</button>
            <div class="mt-4">
                <input type="search" class="search-bar" id="search-input" placeholder="بحث...">
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
            </div>
            <table class="table mt-4">
                <thead>
                    <tr>
                        <th>اسم المدرس</th>
                        <th>البريد الإلكتروني</th>
                        <th>التعديل</th>
                        <th>حذف</th>
                    </tr>
                </thead>
                <tbody id="records-table">
                    <!-- Records will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Fetch API to load records
        async function loadRecords() {
            try {
                const response = await fetch('../backend/مدرسين.php', { method: 'GET' });
                const data = await response.json();
                const recordsTable = document.getElementById('records-table');
                recordsTable.innerHTML = '';
                data.forEach(record => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${record.name}</td>
                        <td>${record.email}</td>
                        <td><a href="edit_مدرسين.php?id=${record.id}" class="text-blue-500 hover:text-blue-700">تعديل</a></td>
                        <td><button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button></td>
                    `;
                    recordsTable.appendChild(row);
                });
            } catch (error) {
                console.error(error);
            }
        }

        // Search records
        function searchRecords() {
            const searchInput = document.getElementById('search-input').value;
            const recordsTable = document.getElementById('records-table');
            recordsTable.innerHTML = '';
            fetch('../backend/مدرسين.php', { method: 'GET' })
                .then(response => response.json())
                .then(data => {
                    data.forEach(record => {
                        if (record.name.includes(searchInput) || record.email.includes(searchInput)) {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${record.name}</td>
                                <td>${record.email}</td>
                                <td><a href="edit_مدرسين.php?id=${record.id}" class="text-blue-500 hover:text-blue-700">تعديل</a></td>
                                <td><button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button></td>
                            `;
                            recordsTable.appendChild(row);
                        }
                    });
                })
                .catch(error => console.error(error));
        }

        // Delete record
        async function deleteRecord(id) {
            if (confirm('هل تريد حذف هذا السجل؟')) {
                try {
                    const response = await fetch('../backend/مدرسين.php', { method: 'DELETE', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
                    if (response.ok) {
                        loadRecords();
                    } else {
                        alert('حدث خطأ أثناء حذف السجل');
                    }
                } catch (error) {
                    console.error(error);
                }
            }
        }

        // Load records on page load
        loadRecords();
    </script>
</body>
</html>

This code uses the Fetch API to load records from the backend and delete records using AJAX requests. It also includes a search bar that filters records in real-time. The UI is built using Tailwind CSS.