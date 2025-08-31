<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WS101_Paraan, Dino Joshua S._CASE STUDY 1</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0; 
            font-family: "Roboto", sans-serif;
            background-color: #f4f4f4;
        }
        .resume {
            max-width: 800px;
            margin: 30px auto;
            border: 2px solid #fff;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        .header {
            display: flex;
            align-items: stretch;
            background-color: #0d5195;
            color: white;
            padding: 0 20px;
            height: 250px;
            margin-top: 16px;
        }
        .header img {
            height: 100%;
            width: auto;
            object-fit: cover;
            margin-right: 20px;
        }
        .info {
            margin-top: 10px;
            margin-left: -10px;
        }
        .info h1 {
            margin-top: 10px;
            font-size: 35px;
            font-weight: 400;
        }
        .info h3 {
            margin-top: -20px;
            margin: 5px -1 25px 0;
            font-size: 16px;
            font-weight: 400;
        }
        .details {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-top: 50px;
        }
        .column {
            font-size: 12px;
            line-height: 2.0;
        }
        .column p {
            margin: 3px 0;
        }
        .content {
            margin-top: -5px;
            margin-bottom: 15px;
            margin-left: 60px;
            margin-right: 60px;
            text-align: justify;
        }
        .label {
            font-weight: 600;
            margin-right: 6px;
        }
        .section-title {
            color: #0d5195;
            font-size: 20px;
            font-weight: 550;
            margin-top: 25px;
            margin-bottom: 5px;
        }
        .section-line {
            border-top: 2px solid #ABB2B9; 
            width: 113%;                
            margin-left: -45px;          
        }
        .education-item, .experience-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
        }
        .education-item .year, .experience-item .year {
            width: 30%;
            font-weight: 600;
        }
        .education-item .school, .experience-item .role {
            width: 65%;
        }
        .skills ul {
            list-style-type: disc;
            padding-left: 20px;
            margin-top: 10px;
        }
        .skills ul li {
            margin-bottom: 6px;
            margin-left: 230px;
        }
    </style>
</head>
<body>
    <?php
        
        $applicant_name = "Dino Joshua S. Paraan";
        $position = "Mobile and Web Developer";
        $profile_pic = "My Profile pic.jpg";

        $personal_info = [
            "Phone" => "09508806967",
            "Email" => "dparaan_21ur0247@psu.edu.ph",
            "LinkedIn" => "linkedin.com/in/dino-joshua-paraan",
            "GitLab" => "N/A",
            "Address" => "Zone 4, Baritao, Manaoag, Pangasinan",
            "Date of Birth" => "28 October 2002",
            "Gender" => "Male",
            "Nationality" => "Filipino"
        ];

        
        $education = [
            ["year" => "2009 - 2012", "school" => "Baritao Elementary School"],
            ["year" => "2012 - 2015", "school" => "Manaoag Central School SpEd Center"],
            ["year" => "2013 - 2016", "school" => "Manaoag National High School"],
            ["year" => "2017 - 2019", "school" => "Manaoag Senior High School - STEM Strand"],
            ["year" => "2021 - Present", "school" => "<strong>Bachelor of Science in Information Technology</strong><br>Pangasinan State University"]
        ];

        
        $experience = [
            ["year" => "2021 - Present", "role" => "<i>N/A</i>"]
        ];

        
        $skills = ["Flutter", "HTML"];

       
        $description = "Aspiring mobile and web developer currently learning to build responsive, efficient, and user-friendly applications. Developing skills in designing seamless user interfaces and exploring back-end systems, with a growing commitment to creating practical solutions that bring value across different platforms.";
    ?>

    <div class="resume">
        <div class="header">
            <img src="<?php echo $profile_pic; ?>" alt="Profile Photo">
            <div class="info">
                <h1><?php echo $applicant_name; ?></h1>
                <h3><?php echo $position; ?></h3>
                <div class="details">
                    <div class="column">
                        <?php
                            echo "<p><span class='label'>Phone:</span> {$personal_info['Phone']}</p>";
                            echo "<p><span class='label'>Email:</span> {$personal_info['Email']}</p>";
                            echo "<p><span class='label'>LinkedIn:</span> {$personal_info['LinkedIn']}</p>";
                            echo "<p><span class='label'>GitLab:</span> {$personal_info['GitLab']}</p>";
                        ?>
                    </div>
                    <div class="column">
                        <?php
                            echo "<p><span class='label'>Address:</span> {$personal_info['Address']}</p>";
                            echo "<p><span class='label'>Date of Birth:</span> {$personal_info['Date of Birth']}</p>";
                            echo "<p><span class='label'>Gender:</span> {$personal_info['Gender']}</p>";
                            echo "<p><span class='label'>Nationality:</span> {$personal_info['Nationality']}</p>";
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="content">
            <p><?php echo $description; ?></p>

           
            <h2 class="section-title">Education</h2>
            <hr class="section-line">
            <?php
                foreach ($education as $edu) {
                    echo "<div class='education-item'>";
                        echo "<div class='year'>{$edu['year']}</div>";
                        echo "<div class='school'>{$edu['school']}</div>";
                    echo "</div>";
                }
            ?>

            
            <h2 class="section-title">Experience</h2>
            <hr class="section-line">
            <?php
                foreach ($experience as $exp) {
                    echo "<div class='experience-item'>";
                        echo "<div class='year'>{$exp['year']}</div>";
                        echo "<div class='role'>{$exp['role']}</div>";
                    echo "</div>";
                }
            ?>
   
            <h2 class="section-title">Skills</h2>
            <hr class="section-line">
            <div class="skills">
                <ul>
                    <?php
                        foreach ($skills as $skill) {
                            echo "<li>$skill</li>";
                        }
                    ?>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
