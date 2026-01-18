<?php 

session_start();

require 'config.php';



if (!isset($_POST['pass'])) {
    header('location:auth.php');
}

if (!isset($_SESSION['csrf'])) {
    header('location:auth.php');
}
elseif ($_SESSION['csrf'] != $_POST['csrf']) {
    header('location:auth.php');
}


if ($_POST['pass']!="Devansh@0001") {
    header('location:auth.php');
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>submit a package</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    background-color: #f0f2f5;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
}

form {
    background-color: #ffffff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 600px;
    box-sizing: border-box;
}

h1 {
    text-align: center;
    color: #333;
    margin-bottom: 25px;
}

input[type="text"],
input[type="number"],
button {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
    font-size: 16px;
    transition: border-color 0.3s;
}

input[type="text"]:focus,
input[type="number"]:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
}

button {
    background-color: #007bff;
    color: white;
    font-weight: bold;
    cursor: pointer;
    border: none;
    transition: background-color 0.3s, transform 0.2s;
}

button:hover {
    background-color: #0056b3;
    transform: translateY(-2px);
}

button:active {
    transform: translateY(0);
}

br {
    display: block;
    margin-bottom: 5px;
}
    </style>
</head>
<body>
    <form action="submit_package.php" method="post">
        <input type="text" name="package_id" id="" Placeholder="package_id" required>
        <input type="text" name="app_icon_link" id="" Placeholder="App Project Icon Link" required>
        <input type="text" name="project_name" id="" Placeholder="App Project Name" required>
        <input type="text" name="about_app" id="" Placeholder="about" required>
        <input type="number" name="updates_included" Placeholder="Updates Included" required>
        <input type="number" name="avg_revenue" id="" Placeholder="Average Revenue with 1000 DAU" required>
        <input type="number" name="price" id="" Placeholder="Price (in Integers)" required>
        <br><br>
        <input type="text" name="image_1" id="" Placeholder="App UI image link 1" required>
        <input type="text" name="image_2" id="" Placeholder="App UI image link 2" required>
        <input type="text" name="image_3" id="" Placeholder="App UI image link 3" required>
        <input type="text" name="image_4" id="" Placeholder="App UI image link 4" required>
        <br><br>
        <input type="text" name="sa_app_1" id="" Placeholder="Similar App 1 Name" required>
        <input type="number" name="sa_app_downloads_1" id="" Placeholder="Similar App 1 downloads" required>
        <input type="text" name="sa_app_link_1" id="" Placeholder="Similar App 1 Link" required>
        <br>
        <input type="text" name="sa_app_2" id="" Placeholder="Similar App 2 Name" required>
        <input type="number" name="sa_app_downloads_2" id="" Placeholder="Similar App 2 downloads" required>
        <input type="text" name="sa_app_link_2" id="" Placeholder="Similar App 2 Link" required>
        <br><br>
        <input type="text" name="target_age_groups" id="" Placeholder="Target Age Groups" required>
        <input type="text" name="target_genders" id="" Placeholder="Target genders" required>
        <input type="text" name="target_locations" id="" Placeholder="Target Locations" required>
        <input type="text" name="target_interests" id="" Placeholder="Target Interests" required>
        <br><br><br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>