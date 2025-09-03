<!---------- notice board and welcome content middle section -->
<main class="container">

    <div class="align-items-center p-3 my-3 rounded shadow-sm">

        <!-- notice board -->
        <div class="row">
            <div class="col-sm-4">
                <!----notice board and content area----->
                <section>
                    <div class="container">
                        <div class="page-header" style="border: 2px solid #dedcdc;border-top: 0;border-bottom:0;color: #A2BFE9">
                            <div class="panel panel-danger" style="max-height:400px;overflow:hidden;">
                                <section style="color: #fff; background-color: #A2BFE9;border-color: #A2BFE9 ;padding:5px;border-radius:5px 5px 0 0">
                                    <h2 class="panel-title" style="text-align:center;font-size:20px;"><b>News & Notifications</b></h2>
                                </section>

                                <marquee behavior="scroll" direction="up" onmouseover="this.stop();" onmouseout="this.start();" scrolldelay="100">
                                    <div class="panel-body" style="min-height:400px;padding:20px;">
                                        <?php

                                        $host = 'localhost';
                                        $username = 'root';
                                        $password = '';
                                        $dbname = 'online_study_material_management_system';
                                        $connection=mysqli_connect($host,$username,$password,$dbname) or die('could not connect to mysql') or die('something went wrong');
        
                                        $query='select * from notification order by id desc';
                                        $row=mysqli_query($connection,$query);
                                        while($result=mysqli_fetch_array($row)){
                                            $title=$result['1'];
                                            $file=$result['2'];
                                            $date=$result['3'];
                                        ?>
                                        <a href="admin_panel/uploaded_files/notifications/<?php echo $file ?>" target="_blank">
                                            <p style="font-weight:bold"><?php echo $title ?><span style="float:right"><?php echo $date ?></span></p>
                                        </a>  
                                        <?php } ?>
                                    </div>
                                </marquee>
                            </div>

                            <section style="color: #fff; background-color: #A2BFE9;border-color: #A2BFE9 ;padding:5px;border-radius:0 0 5px 5px">
                                <a href="index.php?Notification">
                                    <p class="panel-title" style="text-align:center;">Click here for all Notifications</p>
                                </a>
                            </section>
                        </div>
                    </div>
                </section>
            </div>
            <div class="col-sm-8" style="margin-top:20px;text-align: justify;">
                <h3>Welcome To NoteShare Hub</h3>
                <div class="mt-3">
                    <p>
                    The Student Material Sharing System is a structured platform designed with two main roles: Super Admin and Admin. The Super Admin has full control over the system, including managing the Admin, uploading materials, papers, and subjects, and handling user requests for specific notes. When a user requests certain study materials, the request is displayed on the home page for both the Admin and Super Admin, ensuring visibility and efficient response. The Admin primarily focuses on uploading materials and papers, following the guidelines set by the Super Admin. Additionally, the Super Admin has the authority to post important notifications, which are displayed on the home page for all users. This structured approach ensures a seamless workflow for managing educational resources while maintaining centralized control through the Super Admin role. The system is built to enhance accessibility, efficiency, and organization, ensuring that students receive the required study materials promptly
                    </p>
                </div>
            </div>
        </div>

    </div>
</main>
