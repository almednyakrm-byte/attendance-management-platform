**edit_مدرسين.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$existingRecord = json_decode(file_get_contents('../backend/مدرسين.php?id=' . $id), true);

// Check if record exists
if (empty($existingRecord)) {
    echo 'Record not found';
    exit;
}

// Set page title and content
$pageTitle = 'تعديل مدرس';
$pageContent = '
    <div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
        <h1 class="text-3xl font-bold mb-4">' . $pageTitle . '</h1>
        <form id="edit-form" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="name">الاسم</label>
                <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="name" type="text" value="' . $existingRecord['name'] . '">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="email">البريد الإلكتروني</label>
                <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="email" type="email" value="' . $existingRecord['email'] . '">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="phone">رقم الهاتف</label>
                <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="phone" type="tel" value="' . $existingRecord['phone'] . '">
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">تعديل</button>
        </form>
    </div>
';

// Include header and footer
include 'header.php';
echo $pageContent;
include 'footer.php';
?>

<script>
    // Fetch existing record details via GET
    fetch('../backend/مدرسين.php?id=' + <?php echo $id; ?>)
        .then(response => response.json())
        .then(data => {
            document.getElementById('name').value = data.name;
            document.getElementById('email').value = data.email;
            document.getElementById('phone').value = data.phone;
        })
        .catch(error => console.error(error));

    // Handle form submission
    document.getElementById('edit-form').addEventListener('submit', event => {
        event.preventDefault();

        // Get form data
        const formData = new FormData(document.getElementById('edit-form'));

        // Send PUT request to backend
        fetch('../backend/مدرسين.php', {
            method: 'PUT',
            body: formData,
            headers: {
                'X-CSRF-Token': '<?php echo $_SESSION['csrf_token']; ?>'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Redirect to list page
                window.location.href = 'list_مدرسين.php';
            } else {
                console.error(data.error);
            }
        })
        .catch(error => console.error(error));
    });
</script>


**backend/مدرسين.php**

<?php
// Check if id is set
if (!isset($_GET['id'])) {
    echo json_encode(array('error' => 'ID not set'));
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Fetch existing record from database
$record = get_record_from_database($id);

// Output record as JSON
echo json_encode($record);

function get_record_from_database($id) {
    // Replace with your actual database query
    $record = array(
        'id' => $id,
        'name' => 'مدرس',
        'email' => 'example@example.com',
        'phone' => '0123456789'
    );
    return $record;
}
?>


**header.php**

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body>
    <header class="bg-teal-500 text-white p-4">
        <nav class="container mx-auto flex justify-between">
            <a href="#" class="text-lg font-bold">Logo</a>
            <ul class="flex items-center space-x-4">
                <li><a href="#" class="text-gray-200 hover:text-white">Home</a></li>
                <li><a href="#" class="text-gray-200 hover:text-white">About</a></li>
                <li><a href="#" class="text-gray-200 hover:text-white">Contact</a></li>
            </ul>
        </nav>
    </header>
    <?php echo $pageContent; ?>
</body>
</html>


**footer.php**

<footer class="bg-gray-200 text-gray-600 p-4">
    <div class="container mx-auto text-center">
        &copy; 2023 Example
    </div>
</footer>


Note: This code assumes you have a `get_record_from_database` function in your backend that fetches the existing record from the database based on the provided ID. You should replace this function with your actual database query.