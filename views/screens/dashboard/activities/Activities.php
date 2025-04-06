{{style: screens/dashboard/activities/styles.scss}}
<div class="dashboard">
    <div class="user-info">
        <div class="welcome">
            <h4>Recent Activities</h4>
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

    <ul class="activities-wrapper">
        <button class="activity-loader">load activities</button>
    </ul>
</div>

<script src="https://cdn.jsdelivr.net/npm/dayjs@1/dayjs.min.js"></script>

<script>
    const submit_btn = document.querySelector(".activity-loader")
    const activity_wrapper = document.querySelector(".activities-wrapper")
    let activities_html_content = ""

    submit_btn.addEventListener('click', async (e) => {
        e.preventDefault()

        try {
            submit_btn.classList.add("btn-loader");

            const res = await useFetch({
                customeUrl: '<?php echo env("EARNINGS_URL") . "/v1/earnings/fetch"; ?>',
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'Authorization': `Bearer <?php echo $_COOKIE['SNID']; ?>` 
                },
            })

            submit_btn.classList.remove("btn-loader");
            if (res.status_code == 200) {
                for (let index = 0; index < res.data.length; index++) {
                    const earning = res.data[index];
                    activities_html_content += `
                        <li class="${earning.type}">
                            <h4>${earning.description}</h4>
                            <span>${dayjs(earning.date_created).format("MMM DD,  YYYY")}</span>
                            <span>${dayjs(earning.date_created).format("h:ma")}</span>
                        </li>
                    `;
                }
                activity_wrapper.innerHTML = activities_html_content
            } else {
                Message.error(res.message)
            }

        } catch (err) {
            submit_btn.classList.remove("btn-loader");
            Message.error(err.message ?? "An error occurred")
        }
    })
</script>

