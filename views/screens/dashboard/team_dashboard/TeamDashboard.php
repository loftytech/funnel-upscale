{{style: screens/dashboard/team_dashboard/styles.scss}}
<div class="wrapper">
    <div class="vendor-page">
        <div class="header">
            <div class="sec-1">
                <a class="back" href="/dashboard">
                    <i class="fa-solid fa-arrow-left"></i>
                    <h3>back</h3>
                </a>
            </div>

            <div class="sec-2">
            </div>
        </div>

        <?php if ($data->user->team_id != 0) { ?>
            <div class="team-info">
                <h2>Team</h2>
                <h1><?php echo $data->team->name; ?></h1>
                <h3>Team code: <?php echo $data->team->slug; ?></h3>
            </div>

            <div class="earnings-wrapper">
                <div class="earnings-card">
                    <h5>Team Earnings</h5>
                    <span>$<?php echo round($data->team->earnings / 1000, 2); ?></span>
                </div>
                <div class="earnings-card">
                    <h5>Total Members</h5>
                    <span><?php echo $data->team->members; ?></span>
                </div>
            </div>

            <?php if (count($data->invite_list)) { ?>
                <h4>Pending Invites</h4>
                <ul class="invite-list">
                    <?php foreach ($data->invite_list as $invite) {  ?>
                        <li>
                            <b><?php echo $invite->username; ?></b>
                            <button user="<?php echo $invite->username; ?>" request_id="<?php echo $invite->id; ?>" class="accept-invite">accept</button>
                            <button user="<?php echo $invite->username; ?>" request_id="<?php echo $invite->id; ?>" class="decline-invite">reject</button>
                        </li>
                    <?php } ?>
                </ul>
            <?php } ?>

            <h4>Top Members</h4>
            <div class="table">
                <ul class="table-head">
                    <li>S/N</li>
                    <li>Name</li>
                    <li>Referral Earnings</li>
                    <li>Point Earnings</li>
                </ul>
                <ul class="table-body">
                    <?php foreach ($data->team_members as $key => $team_member) {  ?>
                        <ul class="table-row">
                            <li><?php echo $key +1; ?></li>
                            <li><?php echo $team_member->username; ?></li>
                            <li>$<?php echo round($team_member->referral_balance / 1000, 2); ?></li>
                            <li>$<?php echo round($team_member->points_balance / 1000, 2); ?></li>
                        </ul>
                    <?php } ?>
                </ul>
            </div>

            <div class="table-nav-wrapper">
                <div class="tablenav-pages">
                    <span class="displaying-num">
                        <?php
                            if ($data->num_of_items <= 1) {
                                echo $data->num_of_items. " item ";
                            } else {
                                echo $data->num_of_items. " items ";
                            }
                        ?>
                    </span>
                    <?php if($data->current_page == 1) { ?>
                        <span class="tablenav-pages-navspan" aria-hidden="true">«</span>
                        <span class="tablenav-pages-navspan" aria-hidden="true">‹</span>
                    <?php } else { ?>
                        <a class="first-page" href="/dashboard/team-dashboard?page_number=1">
                            <span aria-hidden="true">«</span>
                        </a>
                        <a class="next-page" href="/dashboard/team-dashboard?page_number=<?php echo $data->current_page-1; ?>">
                            <span aria-hidden="true">‹</span>
                        </a>
                    <?php }?>

                    <span id="table-paging" class="paging-input">
                        <span class="tablenav-paging-text"><?php echo $data->page; ?> of <span class="total-pages"><?php echo $data->number_of_pages; ?></span></span>
                    </span>
                    <?php if($data->current_page == $data->number_of_pages) { ?>
                        <span class="tablenav-pages-navspan" aria-hidden="true">›</span>
                        <span class="tablenav-pages-navspan" aria-hidden="true">»</span>
                    <?php } else { ?>
                        <a class="next-page" href="/dashboard/team-dashboard?page_number=<?php echo $data->current_page+1; ?>">
                            <span aria-hidden="true">›</span>
                        </a>
                        <a class="last-page" href="/dashboard/team-dashboard?page_number=<?php echo $data->number_of_pages; ?>">
                            <span aria-hidden="true">»</span>
                        </a>
                    <?php }?>
                </div>
            </div>
        </div>


        <div class="remove-member-modal form-modal">
            <form action="">
                <div class="form-response remove-member-response"></div>
                <input type="text" class="remove-member-name" placeholder="Enter teamate username">
                <button class="remove-member-btn">Remove Member</button>
                <div class="form-loader remove-member-loader"></div>
            </form>
        </div>
        <?php } else { ?>
            <div class="team-card">
                <h3>Team</h3>
                <p>You do not belong to any team</p>
                <div class="actions">
                    <a class="open-join-team" href="#">Join Team</a>
                    <a class="open-create-team" href="#">Create Team</a>
                </div>
            </div>


            <div class="create-team-modal form-modal">
                <form action="">
                    <div class="form-response create-team-response"></div>
                    <input type="text" class="create-team-name" placeholder="Enter team name">
                    <button class="create-team-btn">Create Team</button>
                    <div class="form-loader create-team-loader"></div>
                </form>
            </div>

            <div class="join-team-modal form-modal">
                <form action="">
                    <div class="form-response join-team-response"></div>
                    <input type="text" class="join-team-name" placeholder="Enter team name">
                    <button class="join-team-btn">Join Team</button>
                    <div class="form-loader join-team-loader"></div>
                </form>
            </div>
        <?php } ?>
</div>




<?php if ($data->user->team_id != 0) { ?>

    <script>
        const accept_btn_list = document.querySelectorAll(".accept-invite")
        const decline_btn_list = document.querySelectorAll(".decline-invite")

        accept_btn_list.forEach(element => {
            element.addEventListener('click', async (e) => {
                e.preventDefault()

                try {
                    element.classList.add("btn-loader");

                    const res = await useFetch({
                        path: '/v1/team/invite/accept',
                        method: 'POST',
                        data: {
                            invite_username: element.getAttribute("user"),
                            request_id: element.getAttribute("request_id"),
                            team_slug: "<?php echo $data->team->slug; ?>"
                        }
                    })

                    element.classList.remove("btn-loader");
                    if (res.status_code == 200) {
                        Message.success("User approved successfully")

                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    } else {
                        Message.error(res.message)
                    }

                } catch (err) {
                    element.classList.remove("btn-loader");
                    Message.error(err.message ?? "An error occurred")
                }
            })
        });

        decline_btn_list.forEach(element => {
            element.addEventListener('click', async (e) => {
                e.preventDefault()

                try {
                    element.classList.add("btn-loader");

                    const res = await useFetch({
                        path: '/v1/team/invite/decline',
                        method: 'POST',
                        data: {
                            invite_username: element.getAttribute("user"),
                            request_id: element.getAttribute("request_id"),
                            team_slug: "<?php echo $data->team->slug; ?>"
                        }
                    })

                    element.classList.remove("btn-loader");
                    if (res.status_code == 200) {
                        Message.success("User declined successfully")

                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    } else {
                        Message.error(res.message)
                    }

                } catch (err) {
                    element.classList.remove("btn-loader");
                    Message.error(err.message ?? "An error occurred")
                }
            })
        });
    </script>
<?php } else { ?>
    <script>
        {
            let form_loader = document.querySelector('.create-team-loader');
            let createTeamBtn = document.querySelector('.create-team-btn');
            let serverResponse = document.querySelector(".create-team-response");
            let createTeamModal = document.querySelector('.create-team-modal');

            document.querySelector(".open-create-team").addEventListener('click', (e) => {
                e.preventDefault()
                createTeamModal.style.display = "flex"
            })

            createTeamModal.addEventListener('click', (e) => {
                if (e.target == createTeamModal) {
                    createTeamModal.style.display = "none"
                }
            })

            createTeamBtn.addEventListener('click', async (e) => {
                e.preventDefault();
                const team_name = document.querySelector('.create-team-name').value;
                console.log("team_name: ", team_name);

                try {
                    form_loader.style.display = "flex";

                    const res = await useFetch({
                        path: '/v1/team/create',
                        method: 'POST',
                        data: {
                            team_name: team_name,
                        }
                    })

                    serverResponse.innerHTML = res.message;
                    form_loader.style.display = "none";

                    if (res.status == 1) {
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    }
                } catch (err) {
                    serverResponse.innerHTML = "<span class='error'>An error occurred</span>";
                    form_loader.style.display = "none";
                }
            })
        }
    </script>

    <script>
        {
            let form_loader = document.querySelector('.join-team-loader');
            let joinTeamBtn = document.querySelector('.join-team-btn');
            var serverResponse = document.querySelector(".join-team-response");
            let joinTeamModal = document.querySelector('.join-team-modal');

            document.querySelector(".open-join-team").addEventListener('click', (e) => {
                e.preventDefault()
                joinTeamModal.style.display = "flex"
            })

            joinTeamModal.addEventListener('click', (e) => {
                if (e.target == joinTeamModal) {
                    joinTeamModal.style.display = "none"
                }
            })

            joinTeamBtn.addEventListener('click', async (e) => {
                e.preventDefault();
                const team_name = document.querySelector('.join-team-name').value;

                try {
                    form_loader.style.display = "flex";

                    const res = await useFetch({
                        path: '/v1/team/join',
                        method: 'POST',
                        data: {
                            team_slug: team_name,
                        }
                    })

                    serverResponse.innerHTML = res.message;
                    form_loader.style.display = "none";

                    if (res.status == 1) {
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    }
                } catch (err) {
                    serverResponse.innerHTML = "<span class='error'>An error occurred</span>";
                    form_loader.style.display = "none";
                }
            })
        }
    </script>
<?php } ?>