**list_طلاب.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلاب</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .emerald-600 { color: #008E73; }
        .teal-500 { color: #0097A7; }
    </style>
</head>
<body class="bg-gray-100">
    <header class="bg-white shadow-md p-4">
        <nav class="flex justify-between items-center">
            <a href="index.php" class="text-lg font-bold">Home</a>
            <div class="flex items-center">
                <p class="mr-4">Welcome, <?= $_SESSION['username'] ?></p>
                <a href="logout.php" class="text-red-600 hover:text-red-800">Logout</a>
            </div>
        </nav>
    </header>
    <main class="max-w-7xl mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">طلاب</h1>
        <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_طلاب.php'">Add New Item</button>
        <div class="flex justify-between items-center mb-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-600" placeholder="Search...">
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">Search</button>
        </div>
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr>
                    <th class="border border-gray-300 px-4 py-2">ID</th>
                    <th class="border border-gray-300 px-4 py-2">Name</th>
                    <th class="border border-gray-300 px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody id="records">
                <?php
                // Fetch records from backend
                $response = file_get_contents('../backend/طلاب.php');
                $records = json_decode($response, true);
                foreach ($records as $record) {
                    ?>
                    <tr>
                        <td class="border border-gray-300 px-4 py-2"><?= $record['id'] ?></td>
                        <td class="border border-gray-300 px-4 py-2"><?= $record['name'] ?></td>
                        <td class="border border-gray-300 px-4 py-2">
                            <a href="edit_طلاب.php?id=<?= $record['id'] ?>" class="text-blue-600 hover:text-blue-800">Edit</a>
                            <button class="text-red-600 hover:text-red-800" onclick="deleteRecord(<?= $record['id'] ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </main>
    <script>
        function searchRecords() {
            const searchInput = document.getElementById('search');
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetch('../backend/طلاب.php?search=' + searchQuery)
                    .then(response => response.json())
                    .then(records => {
                        const recordsElement = document.getElementById('records');
                        recordsElement.innerHTML = '';
                        records.forEach(record => {
                            const recordElement = document.createElement('tr');
                            recordElement.innerHTML = `
                                <td class="border border-gray-300 px-4 py-2">${record.id}</td>
                                <td class="border border-gray-300 px-4 py-2">${record.name}</td>
                                <td class="border border-gray-300 px-4 py-2">
                                    <a href="edit_طلاب.php?id=${record.id}" class="text-blue-600 hover:text-blue-800">Edit</a>
                                    <button class="text-red-600 hover:text-red-800" onclick="deleteRecord(${record.id})">Delete</button>
                                </td>
                            `;
                            recordsElement.appendChild(recordElement);
                        });
                    });
            } else {
                fetch('../backend/طلاب.php')
                    .then(response => response.json())
                    .then(records => {
                        const recordsElement = document.getElementById('records');
                        recordsElement.innerHTML = '';
                        records.forEach(record => {
                            const recordElement = document.createElement('tr');
                            recordElement.innerHTML = `
                                <td class="border border-gray-300 px-4 py-2">${record.id}</td>
                                <td class="border border-gray-300 px-4 py-2">${record.name}</td>
                                <td class="border border-gray-300 px-4 py-2">
                                    <a href="edit_طلاب.php?id=${record.id}" class="text-blue-600 hover:text-blue-800">Edit</a>
                                    <button class="text-red-600 hover:text-red-800" onclick="deleteRecord(${record.id})">Delete</button>
                                </td>
                            `;
                            recordsElement.appendChild(recordElement);
                        });
                    });
            }
        }

        function deleteRecord(id) {
            if (confirm('Are you sure you want to delete this record?')) {
                fetch('../backend/طلاب.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Record deleted successfully!');
                        searchRecords();
                    } else {
                        alert('Error deleting record!');
                    }
                })
                .catch(error => console.error(error));
            }
        }
    </script>
</body>
</html>

**backend/طلاب.php**

<?php
// Fetch records from database
$records = array(
    array('id' => 1, 'name' => 'John Doe'),
    array('id' => 2, 'name' => 'Jane Doe'),
    array('id' => 3, 'name' => 'Bob Smith')
);

if (isset($_GET['search'])) {
    $searchQuery = $_GET['search'];
    $records = array_filter($records, function($record) use ($searchQuery) {
        return strpos($record['name'], $searchQuery) !== false;
    });
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $records = array_filter($records, function($record) use ($id) {
        return $record['id'] !== $id;
    });
}

header('Content-Type: application/json');
echo json_encode($records);