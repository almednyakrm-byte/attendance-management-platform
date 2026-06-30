<!-- index.php -->
<?php
session_start();

// Check if user is authenticated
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
    <title>منصة إدارة الحضور والانصراف</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="max-w-7xl mx-auto p-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold text-emerald-600">منصة إدارة الحضور والانصراف</h1>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <?php
            // Fetch stats dynamically via Javascript API calls from the backend files
            ?>
            <div class="glassmorphism-card bg-white p-4 rounded shadow-md">
                <h2 class="text-lg font-bold text-emerald-600 mb-2">إحصائيات</h2>
                <div id="stats-grid" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Stats will be fetched dynamically via Javascript API calls -->
                </div>
            </div>
            <div class="glassmorphism-card bg-white p-4 rounded shadow-md">
                <h2 class="text-lg font-bold text-emerald-600 mb-2">إدارة المدرسة</h2>
                <ul class="list-none mb-0">
                    <li class="mb-2"><a href="#" class="text-emerald-600 hover:text-teal-500">طلاب</a></li>
                    <li class="mb-2"><a href="#" class="text-emerald-600 hover:text-teal-500">معلمين</a></li>
                    <li class="mb-2"><a href="#" class="text-emerald-600 hover:text-teal-500">مدرسين</a></li>
                    <li class="mb-2"><a href="#" class="text-emerald-600 hover:text-teal-500">إدارة المدرسة</a></li>
                </ul>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios@0.21.1/dist/axios.min.js"></script>
    <script>
        // Fetch stats dynamically via Javascript API calls
        axios.get('/api/stats')
            .then(response => {
                const statsGrid = document.getElementById('stats-grid');
                response.data.forEach(stat => {
                    const statCard = document.createElement('div');
                    statCard.classList.add('glassmorphism-card', 'bg-white', 'p-4', 'rounded', 'shadow-md');
                    statCard.innerHTML = `
                        <h2 class="text-lg font-bold text-emerald-600 mb-2">${stat.title}</h2>
                        <p class="text-lg font-bold text-emerald-600 mb-2">${stat.value}</p>
                    `;
                    statsGrid.appendChild(statCard);
                });
            })
            .catch(error => {
                console.error(error);
            });
    </script>
</body>
</html>



// backend/api/stats.php
<?php
// Fetch stats from database or other data source
$stats = [
    ['title' => 'طلاب', 'value' => '1000'],
    ['title' => 'معلمين', 'value' => '50'],
    ['title' => 'مدرسين', 'value' => '20'],
    ['title' => 'إدارة المدرسة', 'value' => '10'],
];

// Return stats as JSON
header('Content-Type: application/json');
echo json_encode($stats);
exit;
?>


This code uses Tailwind CSS for styling and Axios for making API calls to fetch stats dynamically. The stats are displayed in a grid layout with a glassmorphism card design. The logout button redirects to the logout.php page. The stats are fetched from the backend API using Axios.