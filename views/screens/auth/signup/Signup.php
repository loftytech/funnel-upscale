{{style: /screens/auth/signup/styles.scss}}

<div class="wrapper">
    <div class="form-wrapper">
        <form class="form-container" method="POST" action="/signup<?php if (isset($_GET['id'])) {
                echo "?id=".$_GET['id'];
            } ?>">


            <div class="step-1">
                <h2>Profile information</h2>
                <a class="meta" href="/signin">
                    <span>Already have an account? </span>
                    <span>sign in</span>
                </a>
                <ul class="progress">
                    <li></li>
                    <span></span>
                    <li></li>
                </ul>
                <div class="input-sec">
                    <label for="#">First name</label>
                    <input name="first_name" type="text" placeholder="Enter first name" />
                </div>
                <div class="input-sec">
                    <label for="#">Last name</label>
                    <input name="last_name" type="text" placeholder="Enter last name" />
                </div>

                <div class="input-sec">
                    <label for="#">Username</label>
                    <input name="username" type="text" placeholder="Enter your Username" />
                </div>

                <div class="input-sec">
                    <label for="#">Email address</label>
                    <input name="user_email" type="text" placeholder="Enter email address" />
                </div>

                <div class="input-sec">
                    <label for="#">Phone number</label>
                    <input name="user_phone" type="text" placeholder="Phone number" />
                </div>
                <ul class="progress">
                    <li></li>
                    <span></span>
                    <li></li>
                </ul>

                <div class="input-sec">
                    <label for="#">Password</label>
                    <input name="user_password" type="text" placeholder="Password" />
                </div>
                <div class="input-sec">
                    <label for="#">Confirm password</label>
                    <input name="confirm_password" type="text" placeholder="Confirm password" />
                </div>

                <?php if (isset($_GET['id'])) { ?>
                    <div class="input-sec">
                        <label for="#">Referred by</label>
                        <input type="text" name="referrer_username" placeholder="{{ referrer_username }}" readonly>
                    </div>
                <?php } ?>

                <input type="hidden" name="nocsrf" value="<?php echo $_SESSION['token'] ?? ""; ?>">

                <div class="terms">
                    <input name="terms" type="checkbox">
                    <a href="/post/terms-of-service" target="__blank">I Agree to The Terms and Conditions </a>
                </div>

                <div class="actions">
                    <button class="signup-btn">Sign up</button>
                </div>
            </div>
        </form>
    </div>
</div>


<script>
    const form = document.querySelector('.form-container')
    const submit_btn = document.querySelector('.form-container .signup-btn')

    form.addEventListener('submit', async (e) => {
        e.preventDefault(); // Prevent the form from submitting the traditional way

        const formData = new FormData(form);
        
        try {
            submit_btn.classList.add("btn-loader");

            const res = await useFetch({
                path: '/signup<?php if (isset($_GET['id'])) { echo "?id=".$_GET['id']; } ?>',
                method: 'POST',
                contentType: 'multipart/form-data',
                data: formData
            })

            submit_btn.classList.remove("btn-loader");
            if (res.status_code == 200) {
                Message.success("Signup successfully")
            } else {
                Message.error(res.message)
            }

        } catch (err) {
            submit_btn.classList.remove("btn-loader");
            Message.error(err.message ?? "An error occurred")
        }
    });
</script>

<script>
    const continue_btn = document.querySelector(".step-1 button")
    const back_btn = document.querySelector(".step-2 .show-step-1")
    const step1_container = document.querySelector(".step-1")
    const step2_container = document.querySelector(".step-2")

    continue_btn.addEventListener('click', (e) => {
        e.preventDefault()
        step1_container.style.display = "none"
        step2_container.style.display = "block"
    })

    back_btn.addEventListener('click', (e) => {
        e.preventDefault()
        step1_container.style.display = "block"
        step2_container.style.display = "none"
    })
</script>