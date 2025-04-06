{{style: screens/dashboard/skills/styles.scss}}

<?php
    $skills_description = "";
?>
<div class="dashboard">
    <div class="user-info">
        <div class="welcome">
            <h4>Dashboard</h4>
            <p>
                Welcome! <b><?php echo $data->user->username; ?></b>
            </p>

            <div class="online-status">
                <span>Active Now</span>
            </div>
        </div>

        <div class="rank-sec">
            <div class="text-content">
                <img src="/assets/img/profile-img.png" alt="">
            </div>
        </div>
    </div>

    <div class="skills-stats">
        <div class="first-sec">
            <li>
                <div class="info">
                    <h3>Total Skills Completed</h3>
                    <span>0</span>
                </div>
                <img src="/assets/img/skills/skills-completed-img.png" alt="">
            </li>
            <li>
                <div class="info">
                    <h3>Total Skills Cancelled</h3>
                    <span>0</span>
                </div>
                <img src="/assets/img/skills/skills-canceled-img.png" alt="">
            </li>
        </div>
        <div class="second-sec">
            <h3>Total Skills Joined</h3>
            <div class="row">
                <span><?php echo count($data->mySkills); ?></span>
                <img src="/assets/img/skills/skills-joined-img.png" alt="">
            </div>
        </div>
    </div>

    
    <div class="featured-wrapper">
        <ul>
            <?php foreach ($data->skills as $skill) { ?>
                <li class="skill-item" course-tag="<?php echo $skill->tag; ?>" course-title="<?php echo $skill->title; ?>" course-description="<?php echo $skills_description; ?>" course-price="35" course-img="/assets/img/skills/<?php echo $skill->tag; ?>.png">
                    <img src="/assets/img/skills/<?php echo $skill->tag; ?>.png" alt="">
                    <div class="text-content">
                        <h2><?php echo $skill->title; ?></h2>
                        <p><?php //echo $skills_description; ?></p>
                    </div>
                </li>
            <?php } ?>
            
        </ul>
    </div>


    <div class="categories-section">
        <div class="tab-wrapper">
            <a class="active" href="#">My Skills</a>
            <a href="#">Skills Completed</a>
            <a href="#">Skills Cancelled</a>
        </div>

        <div class="games-wraper">
            <ul>
                <?php foreach ($data->mySkills as $skill) { ?>
                    <li>
                        <a href="/dashboard/skills?skill=<?php echo $skill->tag; ?>">
                            <div class="img-content">
                                <img src="/assets/img/skills/<?php echo $skill->tag; ?>.png" alt="">
                            </div>
                            <div class="content">
                                <div class="text-content">
                                    <p><?php echo $skill->title; ?></p>
                                    <span>Progress: 20%</span>
                                </div>

                                <div class="action">
                                    <button>cancel</button>
                                </div>
                            </div>
                        </a>
                    </li>
               <?php } ?>
            </ul>
        </div>
    </div>


    <div class="form-modal course-modal">
        <div class="modal-content form-wrapper" style="height: unset; min-height: unset;">
            <form class="profile-withdrawal" method="POST" action="">
                <img src="/assets/img/skills/data-analysis-img.png" alt="">
                <h2>Data Analysis</h2>
                <p>Advanced Skills/Courses are essential ingredients in ensuring that an individual gets an edge over others in life and Anchor has come in to fill that Gap <br> <br> After Mastering this Course/Skill, You're on your way to becoming independent whist getting back value for your time spent.</p>
                <button class="submit-btn">Enroll For  $40 ACH Cash</button>
            </form>
        </div>
    </div>

    <?php if (isset($_GET['skill'])) { ?>
        <div class="modal-wrapper course-modal form-modal" style="display: <?php if (isset($_GET['skill'])) { echo "flex"; } else {echo "none"; } ?>">
            <div class="modal-content form-wrapper" style="height: unset; min-height: unset;">
                <form class="course-purchase-form" method="POST" action="">
                    <!-- <div class="form-response course-response">
                        <?php if (isset($_GET['course'])) { ?>
                            <span class="error">Not enough points</span>
                        <?php } ?>
                    </div> -->
                    <?php if (!isset($_GET['course'])) { ?>
                    <h5><?php echo $data->skill_title; ?></h5>
                    <p>
                        Congratulations for making it this far and qualifying for this skill set

                        <br /><br /> We are assuring you that with this our hidden video tutorial which can only be accessible to those qualified, you will get back value for your time spent on our website 

                        <br /><br /> Kindly proceed to watching these videos prepared and uploaded just for you to acquire this skill and have 100% knowledge in it 

                        <br /><br /> Congratulations once again 

                        <br /><br /> Also don't forget that you can also join our question and answer class for more information by joining our telegram group link below or in the next page
                    </p>

                    <div class="yt-videos">
                        <!-- <div class="img-wrapper">
                            <img src="" alt="">
                        </div> -->
                        <?php echo $data->skill_content; ?>
                    </div>
                    <a href="<?php echo $data->skill_group; ?>" class="join-course" type="submit" name="join">JOIN GROUP</a>
                    <?php } ?>
                </form>
            </div>
        </div>
    <?php } ?>

    
</div>


<script>
	{
		let skillsItemList = document.querySelectorAll('.skill-item')
		let skillsModal = document.querySelector('.course-modal')
		let joindCourseModal = document.querySelector('.modal-wrapper')

		for (let index = 0; index < skillsItemList.length; index++) {
			const element = skillsItemList[index];

			const courseTitle = element.getAttribute("course-title");
			const courseDescription = `<?php echo $skills_description; ?>`;
			const coursePrice = element.getAttribute("course-price");
			const courseImg = element.getAttribute("course-img");
			const courseTag = element.getAttribute("course-tag");

			element.addEventListener('click', (e) => {
				e.preventDefault();
				skillsModal.querySelector("img").src = courseImg
				skillsModal.querySelector("h2").textContent = courseTitle
				// skillsModal.querySelector(".course-points").textContent = "SM $"+coursePrice
				// skillsModal.querySelector("p").textContent = courseDescription
				skillsModal.querySelector("form").setAttribute("action", "/dashboard/skills/join/"+courseTag)
				skillsModal.style.display = "flex";
			})
		}

		skillsModal.addEventListener('click', (e) => {
			if (e.target == skillsModal) {
				skillsModal.style.display = "none";
			}
		})
        joindCourseModal.addEventListener('click', (e) => {
			if (e.target == joindCourseModal) {
				joindCourseModal.style.display = "none";
			}
		})
	}
</script>

<?php if (isset($_GET['course']) && $_GET['course'] == "error") { ?>
    <script>
        Message.error("Insufficient points")
    </script>
<?php } ?>