**edit_إدارة-المدرسة.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Fetch existing record details
$url = '../backend/إدارة-المدرسة.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Set form fields
$name = $data['name'];
$address = $data['address'];
$phone = $data['phone'];

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المدرسة</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-md shadow-md">
        <h1 class="text-lg font-bold text-emerald-600 mb-4">تعديل إدارة المدرسة</h1>
        <form id="edit-school-admin-form">
            <div class="mb-4">
                <label for="name" class="block text-sm font-bold text-gray-700">اسم الإدارة</label>
                <input type="text" id="name" name="name" class="block w-full p-2 mt-1 border border-gray-400 rounded-md" value="<?php echo $name; ?>">
            </div>
            <div class="mb-4">
                <label for="address" class="block text-sm font-bold text-gray-700">عنوان الإدارة</label>
                <input type="text" id="address" name="address" class="block w-full p-2 mt-1 border border-gray-400 rounded-md" value="<?php echo $address; ?>">
            </div>
            <div class="mb-4">
                <label for="phone" class="block text-sm font-bold text-gray-700">رقم الهاتف</label>
                <input type="text" id="phone" name="phone" class="block w-full p-2 mt-1 border border-gray-400 rounded-md" value="<?php echo $phone; ?>">
            </div>
            <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">حفظ التغييرات</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-school-admin-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/إدارة-المدرسة.php',
                    data: formData,
                    success: function(response) {
                        if (response === 'success') {
                            window.location.href = 'list_<?= $_SESSION['mod_slug']; ?>.php';
                        } else {
                            alert('Error: ' + response);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/إدارة-المدرسة.php**

<?php
// Check if id is set
if (!isset($_GET['id'])) {
    exit;
}

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get id from URL
$id = $_GET['id'];

// Query to fetch existing record details
$query = "SELECT * FROM إدارة_المدرسة WHERE id = '$id'";
$result = $conn->query($query);

// Check if record exists
if ($result->num_rows > 0) {
    // Fetch record details
    $row = $result->fetch_assoc();
    echo json_encode($row);
} else {
    echo 'Error: Record not found';
}

// Close connection
$conn->close();
?>