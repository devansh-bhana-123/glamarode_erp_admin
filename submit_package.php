<?php 

session_start();
require 'config.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $package_id         = htmlspecialchars(trim($_POST['package_id']));
    $app_icon_link      = htmlspecialchars(trim($_POST['app_icon_link']));
    $project_name       = htmlspecialchars(trim($_POST['project_name']));
    $about_app          = htmlspecialchars(trim($_POST['about_app']));
    $avg_revenue        = (int) $_POST['avg_revenue'];
    $price              = (int) $_POST['price'];
    $updates_included   = (int) $_POST['updates_included'];
    $ui_ref = "ui_".$package_id;
    $sa_ref = "sa_".$package_id;
    $ta_ref = "ta_".$package_id;

    $stmt = $conn->prepare("INSERT INTO available_packages (package_id, app_icon, app_name, about_app, updates_included, prototype_ui_reference, similar_apps_reference, target_audience_reference, average_revenue, bundle_price) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssisssii", $package_id, $app_icon_link, $project_name, $about_app, $updates_included, $ui_ref, $sa_ref, $ta_ref, $avg_revenue, $price );
    $stmt->execute();
    $stmt->close();

    $last_update = 0;

    $stmt = $conn->prepare("SELECT * FROM ui_references");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row=$result->fetch_assoc()) {
        $last_update = $row['id'];
    }
    $stmt->close();


    $image_1            = htmlspecialchars(trim($_POST['image_1']));
    $image_2            = htmlspecialchars(trim($_POST['image_2']));
    $image_3            = htmlspecialchars(trim($_POST['image_3']));
    $image_4            = htmlspecialchars(trim($_POST['image_4']));

    $img_arr = [$image_1, $image_2, $image_3, $image_4];

    $last_update = $last_update+1;
    for ($i=0; $i < 4; $i++) { 
        $stmt = $conn->prepare("INSERT INTO ui_references (id, reference_id, image_link) VALUES (?, ?, ?) ");
        $stmt->bind_param("iss",$last_update, $ui_ref, $img_arr[$i]);
        $stmt->execute();
        $stmt->close();

        $last_update++;
    }



    

    
    $stmt = $conn->prepare("SELECT * FROM ui_references");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row=$result->fetch_assoc()) {
        $last_update = $row['id'];
    }
    $stmt->close();
    $last_update+=1;

    $sa_app_1           = htmlspecialchars(trim($_POST['sa_app_1']));
    $sa_app_downloads_1 = (int) $_POST['sa_app_downloads_1'];
    $sa_app_link_1      = htmlspecialchars(trim($_POST['sa_app_link_1']));

    $sa_app_2           = htmlspecialchars(trim($_POST['sa_app_2']));
    $sa_app_downloads_2 = (int) $_POST['sa_app_downloads_2'];
    $sa_app_link_2      = htmlspecialchars(trim($_POST['sa_app_link_2']));

    $sa_app_arr = [$sa_app_1, $sa_app_2];
    $sa_app_download_arr = [$sa_app_downloads_1, $sa_app_downloads_2];
    $sa_app_link_arr = [$sa_app_link_1, $sa_app_link_2];
    

    for ($i=0; $i < 2; $i++) { 
        $stmt = $conn->prepare("INSERT INTO similar_apps (id, reference_id, app_name, downloads, download_link) VALUES (?, ?, ?, ?, ?) ");
        $stmt->bind_param("issis",$last_update, $sa_ref, $sa_app_arr[$i], $sa_app_download_arr[$i], $sa_app_link_arr[$i]);
        $stmt->execute();
        $stmt->close();

        $last_update++;
    }

    
    $stmt = $conn->prepare("SELECT * FROM target_audiences");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row=$result->fetch_assoc()) {
        $last_update = $row['id'];
    }
    $last_update++;

    $stmt->close();
    $last_update+=1;
    $target_age_groups  = htmlspecialchars(trim($_POST['target_age_groups']));
    $target_genders     = htmlspecialchars(trim($_POST['target_genders']));
    $target_locations   = htmlspecialchars(trim($_POST['target_locations']));
    $target_interests   = htmlspecialchars(trim($_POST['target_interests']));

    $stmt = $conn->prepare("INSERT INTO target_audiences (id, reference_id, age_group, genders, locations, interests) VALUES (?, ?, ?, ?, ?, ?) ");
    $stmt->bind_param("isssss",$last_update, $ta_ref, $target_age_groups, $target_genders, $target_locations, $target_interests);
    $stmt->execute();
    $stmt->close();

    echo "success";
}


$conn->close();
?>