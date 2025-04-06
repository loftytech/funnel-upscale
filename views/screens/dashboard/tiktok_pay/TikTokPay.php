{{style: screens/dashboard/tiktok_pay/styles.scss}}
<div class="dashboard">
    <div class="user-info">
        <div class="welcome">
            <h4>TikTok Pay</h4>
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

    <div class="form">
        <div class="info">
            <p>Please fill this form with the correct details!</p>
        </div>
        <form action="">
            <div class="input-sec">
                <label for="">Tiktok handle:</label>
                <input class="tiktok-handle" type="text" placeholder="Enter name" />
            </div>

            <div class="input-sec">
                <label for="">Tiktok link:</label>
                <input class="tiktok-link" type="text" placeholder="Enter link" />
            </div>

            <div class="input-sec">
                <label for="">Full Name:</label>
                <input class="tiktok-full-name" type="text" placeholder="Enter name" />
            </div>

            <button class="submit-btn">Submit</button>
        </form>
    </div>
</div>



<script>
    const submit_btn = document.querySelector(".submit-btn")
    const tiktok_handle = document.querySelector(".tiktok-handle")
    const tiktok_link = document.querySelector(".tiktok-link")
    const tiktok_fullname = document.querySelector(".tiktok-full-name")

    submit_btn.addEventListener('click', async (e) => {
        e.preventDefault()

        try {
            submit_btn.classList.add("btn-loader");

            const res = await useFetch({
                path: '/v1/tiktok-pay/submit',
                method: 'POST',
                data: {
                    handle: tiktok_handle.value,
                    name: tiktok_fullname.value,
                    link: tiktok_link.value
                }
            })

            submit_btn.classList.remove("btn-loader");
            if (res.status_code == 200) {
                Message.success("Request submitted successfully")
            } else {
                Message.error(res.message)
            }

        } catch (err) {
            submit_btn.classList.remove("btn-loader");
            Message.error(err.message ?? "An error occurred")
        }
    })
</script>