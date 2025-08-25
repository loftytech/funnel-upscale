{{style: /screens/auth/signin/styles.scss}}

<div class="wrapper">
    <div class="form-wrapper">
        <form class="form-container" method="POST" action="<?php echo $data->path; ?>">
            <h2>Welcome Back to Logspalaz</h2>
            <h6>Welcome back! Sign in to continue discovering digital deals, manage your account, and get support when you need it.</h6>
           
            <div class="input-sec">
                <label for="#">Username / Email</label>
                <input name="username" type="text" />
            </div>
            <div class="input-sec">
                <label for="#">Password</label>
                <input name="password" type="password" />
            </div>
            <div class="forgot-pass">
                <a href="/password/forgot">forgot password?</a>
            </div>

            <input type="hidden" name="nocsrf" value="<?php echo $_SESSION['token'] ?? ""; ?>">

            <button class="signin-btn">Sign in</button>

            <a class="meta" href="/signup">
                <span>Don't have an account? </span>
                <span>sign up</span>
            </a>
        </form>
    </div>
</div>


<script>
    const form = document.querySelector('.form-container')
    const submit_btn = document.querySelector('.form-container .signin-btn')

    form.addEventListener('submit', async (e) => {
        e.preventDefault(); // Prevent the form from submitting the traditional way

        const formData = new FormData(form);
        
        try {
            submit_btn.classList.add("btn-loader");

            const res = await useFetch({
                path: '/signin',
                method: 'POST',
                contentType: 'multipart/form-data',
                data: formData
            })

            submit_btn.classList.remove("btn-loader");
            if (res.status_code == 200) {
                // Message.success("Signup success successfully")
                    // const decodedURl = decodeURIComponent(redirectPath)
                window.location.href = "/dashboard"
            } else {
                Message.error(res.message)
            }

        } catch (err) {
            submit_btn.classList.remove("btn-loader");
            Message.error(err.message ?? "An error occurred")
        }
    });
</script>