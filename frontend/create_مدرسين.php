**create_مدرسين.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../backend/db.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    // Check for empty fields
    if (empty($name) || empty($email) || empty($phone) || empty($address)) {
        $error = 'Please fill in all fields';
    } else {
        // Insert data into database
        $sql = "INSERT INTO مدرسين (name, email, phone, address) VALUES ('$name', '$email', '$phone', '$address')";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            // Redirect back to list_{mod_slug}.php
            header('Location: list_مدرسين.php');
            exit;
        } else {
            $error = 'Error inserting data';
        }
    }
}

// Include header
require_once '../backend/header.php';

?>

<!-- Create Teachers form -->
<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-emerald-600 mb-4">Create Teachers</h2>
    <form id="create-teacher-form" method="post">
        <div class="mb-4">
            <label for="name" class="block text-sm font-bold text-gray-700">Name:</label>
            <input type="text" id="name" name="name" class="block w-full px-4 py-2 mt-2 text-gray-700 placeholder-gray-300 focus:outline-none focus:ring focus:border-emerald-600" placeholder="Enter teacher name">
        </div>
        <div class="mb-4">
            <label for="email" class="block text-sm font-bold text-gray-700">Email:</label>
            <input type="email" id="email" name="email" class="block w-full px-4 py-2 mt-2 text-gray-700 placeholder-gray-300 focus:outline-none focus:ring focus:border-emerald-600" placeholder="Enter teacher email">
        </div>
        <div class="mb-4">
            <label for="phone" class="block text-sm font-bold text-gray-700">Phone:</label>
            <input type="tel" id="phone" name="phone" class="block w-full px-4 py-2 mt-2 text-gray-700 placeholder-gray-300 focus:outline-none focus:ring focus:border-emerald-600" placeholder="Enter teacher phone">
        </div>
        <div class="mb-4">
            <label for="address" class="block text-sm font-bold text-gray-700">Address:</label>
            <textarea id="address" name="address" class="block w-full px-4 py-2 mt-2 text-gray-700 placeholder-gray-300 focus:outline-none focus:ring focus:border-emerald-600" placeholder="Enter teacher address"></textarea>
        </div>
        <button type="submit" name="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">Create Teacher</button>
    </form>
    <?php if (isset($error)) : ?>
        <p class="text-red-600 mt-2"><?= $error ?></p>
    <?php endif; ?>
</div>

<!-- Include footer -->
<?php require_once '../backend/footer.php'; ?>

<script>
    $(document).ready(function() {
        $('#create-teacher-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/مدرسين.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_مدرسين.php';
                    } else {
                        alert('Error creating teacher');
                    }
                }
            });
        });
    });
</script>

**Note:** This code assumes you have a `backend/db.php` file that establishes a database connection, and a `backend/header.php` and `backend/footer.php` files that include the necessary HTML for the page header and footer. You will need to modify the code to fit your specific database schema and file structure. Additionally, this code uses the jQuery library for the AJAX request, so make sure to include it in your project.