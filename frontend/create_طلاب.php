**create_طلاب.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12">
    <div class="bg-white rounded-lg shadow-md p-4">
        <h2 class="text-lg font-bold text-emerald-600 mb-4">إضافة طالب جديد</h2>
        <form id="create-student-form">
            <div class="mb-4">
                <label for="name" class="block text-sm font-bold text-gray-700 mb-2">اسم الطالب</label>
                <input type="text" id="name" name="name" class="block w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-emerald-600 focus:border-emerald-600" required>
            </div>
            <div class="mb-4">
                <label for="email" class="block text-sm font-bold text-gray-700 mb-2">بريد الإلكتروني</label>
                <input type="email" id="email" name="email" class="block w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-emerald-600 focus:border-emerald-600" required>
            </div>
            <div class="mb-4">
                <label for="phone" class="block text-sm font-bold text-gray-700 mb-2">رقم الهاتف</label>
                <input type="tel" id="phone" name="phone" class="block w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-emerald-600 focus:border-emerald-600" required>
            </div>
            <div class="mb-4">
                <label for="address" class="block text-sm font-bold text-gray-700 mb-2">العنوان</label>
                <textarea id="address" name="address" class="block w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-emerald-600 focus:border-emerald-600" required></textarea>
            </div>
            <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">إضافة</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-student-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/طلاب.php',
                data: formData,
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_طلاب.php';
                    } else {
                        alert('Error adding student');
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**header.php**

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلاب</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>
    <header class="bg-white shadow-md p-4">
        <nav class="container mx-auto flex justify-between items-center">
            <a href="#" class="text-lg font-bold text-emerald-600">طلاب</a>
            <ul class="flex items-center space-x-4">
                <li><a href="#" class="text-gray-700 hover:text-emerald-600">الصفحة الرئيسية</a></li>
                <li><a href="#" class="text-gray-700 hover:text-emerald-600">الصفحة الثانية</a></li>
                <li>
                    <a href="#" class="text-gray-700 hover:text-emerald-600">
                        <i class="fas fa-user"></i>
                        <?php echo $_SESSION['username']; ?>
                    </a>
                </li>
                <li><a href="logout.php" class="text-gray-700 hover:text-emerald-600">تسجيل الخروج</a></li>
            </ul>
        </nav>
    </header>


**footer.php**

<footer class="bg-white shadow-md p-4">
    <div class="container mx-auto text-center">
        <p class="text-sm text-gray-700">&copy; 2023 جميع الحقوق محفوظة</p>
    </div>
</footer>


Note: Make sure to replace `../backend/طلاب.php` with the actual URL of your backend script that handles the form submission. Also, make sure to include the necessary JavaScript libraries (e.g. jQuery) and CSS files in your project.