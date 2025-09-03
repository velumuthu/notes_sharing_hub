<?php
session_start();
if(!isset($_SESSION['SuperAdmin']) && $_SESSION['SuperAdmin'] != 'true') {
    echo "<script>window.location.replace('../Login.php?user_type=Super Admin');</script>";
    exit();
} else {
    include_once('../connection.php');

    if(isset($_GET['material_delete_id'])) {
        $id = $_GET['material_delete_id'];
        $query = "select * from study_material where id='$id'";
        $row = mysqli_query($connection, $query);
        while($result = mysqli_fetch_array($row)) {
            $file = $result['6'];
        }
        $query = "delete from study_material where id='$id'";
        if(mysqli_query($connection, $query)) {
            $data = $file;
            $dir = "../uploaded_files/material";
            $dirHandle = opendir($dir);
            while ($file = readdir($dirHandle)) {
                if($file == $data) {
                    if(unlink($dir.'/'.$file)) {
                        echo "<script>alert('Material has been deleted successfully.')</script>";
                        echo "<script>window.location.replace('../?ViewUploadedMaterial');</script>";
                    } else {
                        echo "<script>alert('Something went wrong, Please Try Again.')</script>"; 
                    }
                }
            }
            closedir($dirHandle);
        }
    }
    if(isset($_GET['paper_delete_id'])) {
        $id = $_GET['paper_delete_id'];
        $query = "select * from exam_papers where id='$id'";
        $row = mysqli_query($connection, $query);
        while($result = mysqli_fetch_array($row)) {
            $file = $result['6'];
        }
        $query = "delete from exam_papers where id='$id'";
        if(mysqli_query($connection, $query)) {
            $data = $file;
            $dir = "../uploaded_files/papers";
            $dirHandle = opendir($dir);
            while ($file = readdir($dirHandle)) {
                if($file == $data) {
                    if(unlink($dir.'/'.$file)) {
                        echo "<script>alert('Paper has been deleted successfully.')</script>";
                        echo "<script>window.location.replace('../?ViewUploadedPapers');</script>";
                    } else {
                        echo "<script>alert('Something went wrong, Please Try Again.')</script>"; 
                    }
                }
            }
            closedir($dirHandle);
        }
    }

    if(isset($_GET['notification_delete_id'])) {
        $id = $_GET['notification_delete_id'];
        $query = "select * from notification where id='$id'";
        $row = mysqli_query($connection, $query);
        while($result = mysqli_fetch_array($row)) {
            $file = $result['2'];
        }
        $query = "delete from notification where id='$id'";
        if(mysqli_query($connection, $query)) {
            $data = $file;
            $dir = "../uploaded_files/notifications";
            $dirHandle = opendir($dir);
            while ($file = readdir($dirHandle)) {
                if($file == $data) {
                    if(unlink($dir.'/'.$file)) {
                        echo "<script>alert('Notification has been deleted successfully.')</script>";
                        echo "<script>window.location.replace('../?ViewNotifications');</script>";
                    } else {
                        echo "<script>alert('Something went wrong, Please Try Again.')</script>"; 
                    }
                }
            }
            closedir($dirHandle);
        }
    }
    
    if(isset($_GET['user_upload_delete_id'])) {
        $id = $_GET['user_upload_delete_id'];
        $query = "select * from user_upload where id='$id'";
        $row = mysqli_query($connection, $query);
        while($result = mysqli_fetch_array($row)) {
            $file = $result['file_path'];
        }
        $query = "delete from user_upload where id='$id'";
        if(mysqli_query($connection, $query)) {
            $data = $file;
            $dir = "../uploaded_files/user_uploads";
            $dirHandle = opendir($dir);
            while ($file = readdir($dirHandle)) {
                if($file == $data) {
                    if(unlink($dir.'/'.$file)) {
                        echo "<script>alert('User upload has been deleted successfully.')</script>";
                        echo "<script>window.location.replace('../?ViewUserUploads');</script>";
                    } else {
                        echo "<script>alert('Something went wrong, Please Try Again.')</script>"; 
                    }
                }
            }
            closedir($dirHandle);
        }
    }
}
?>