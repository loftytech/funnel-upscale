{{style: screens/dashboard/profile/styles.scss}}
<div class="profile-dashboard">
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
                <b>Rank:</b>
                <span><?php echo $data?->user?->rank ?? ""; ?></span>
            </div>
            <div class="img-content">
                <img src="/assets/img/badge-img.png" alt="">
            </div>
        </div>
    </div>
    <!-- Main Section -->
    <div class="main-section">
        <div class="profile-info">
            <div class="profile-image-wrapper"> 
                <img src="/assets/img/profile-icon.png" alt="">
            </div>

            <h3><?php echo $data->user->first_name . " " .$data->user->last_name; ?></h3>
            <h4>User ID: 122635394</h4>
        </div>

        <!-- Settings section -->
        <div class="settings-sec">
            <ul class="menu-wrapper">
                <li class="open-change-password">
                    <span>Change Password</span>
                    <i class="fa-solid fa-angle-right"></i>
                </li>
                <li class="open-set-pin">
                    <span>Change PIN</span>
                    <i class="fa-solid fa-angle-right"></i>
                </li>
                <?php if (!$data->bankAccount) { ?>
                    <li class="open-add-bank">
                        <span>Add Withdrawal Account</span>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>
                <?php } ?>
                <li class="open-set-theme">
                    <span>Theme</span>
                    <i class="fa-solid fa-angle-right"></i>
                </li>
            </ul>


            <div class="account-wrapper">
                <?php if (!$data->bankAccount) { ?>
                    <div class="primary-account account-box">
                        <p>You do not have a primary account yet. This account is needed to process withdrawals.</p>
                        <a class="add-primary-account" href="#">Add account</a>
                    </div>
                <?php } else { ?>
                    <ul class="acct-info">
                        <h2>Primary Account</h2>
                        <li>
                            <span>Account Name: </span>
                            <h3><?php echo $data->bankAccount?->first_name . " " . $data->bankAccount?->last_name ?></h3>
                        </li>
                        <li>
                            <span>Bank Name: </span>
                            <select disabled name="bank_tag" id="">
                                <?php foreach ($data->primary_bank_list as $bank) { ?>
                                    <option <?php if ($bank["bank_code"] == $data->bankAccount->bank_code) { echo "selected"; } ?> value="<?php echo $bank["bank_code"]; ?>"><?php echo $bank["bank_name"]; ?></option>
                                <?php }?>
                            </select>
                        </li>
                    </ul>
                <?php } ?>

                <?php if (!$data->secondaryBankAccount) { ?>
                    <div class="secondary-account account-box">
                        <p>You do not have a secnodary account yet. This account is a backup when we can't process withdrawals on your primary account</p>
                        <a class="add-secondary-account" href="#">Add account</a>
                    </div>
                <?php } else { ?>
                    <ul class="acct-info">
                        <h2>Secondary Account</h2>
                        <li>
                            <span>Account Name: </span>
                            <h3><?php echo $data->secondaryBankAccount?->first_name . " " . $data->secondaryBankAccount?->last_name ?></h3>
                        </li>
                        <li>
                            <span>Bank Name: </span>
                            <select disabled name="bank_tag" id="">
                                <?php foreach ($data->bank_list as $bank) { ?>
                                    <option <?php if ($bank["bank_code"] == $data->secondaryBankAccount->bank_code) { echo "selected"; } ?> value="<?php echo $bank["bank_code"]; ?>"><?php echo $bank["bank_name"]; ?></option>
                                <?php }?>
                            </select>
                        </li>
                    </ul>
                <?php } ?>
            </div>
        </div>
    </div>

    <div class="form-modal add-bank-modal">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-response validate-acct-response"></div>
            <div class="form-section">
                <input class="account-number" type="text" placeholder="Account Number" />
                <select class="bank-tag" name="bank_tag" id="">
                    <option value="none">Select bank</option>
                    <?php foreach ($data->primary_bank_list as $bank) { ?>
                        <option value="<?php echo $bank["bank_code"]; ?>"><?php echo $bank["bank_name"]; ?></option>
                    <?php }?>
                </select>

                <div class="form-footer">
                    <button class="validate-account-btn add-bank-btn" type="submit">Validate Account</button>
                </div>
            </div>
            <div class="form-loader acct-validate-loader"></div>
        </form>
    </div>

    <div class="form-modal add-secondary-bank-modal">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-response validate-secondary-acct-response"></div>
            <div class="form-section">
                <input class="secondary-account-number" type="text" placeholder="Account Number" />
                <select class="secondary-bank-tag" name="bank_tag" id="">
                    <option value="none">Select bank</option>
                    <?php foreach ($data->bank_list as $bank) { ?>
                        <option value="<?php echo $bank["bank_code"]; ?>"><?php echo $bank["bank_name"]; ?></option>
                    <?php }?>
                </select>

                <div class="form-footer">
                    <button class="validate-secondary-account-btn add-bank-btn" type="submit">Validate Account</button>
                </div>
            </div>
            <div class="form-loader acct-validate-secondary-loader"></div>
        </form>
    </div>

    <div class="confirm-bank-modal form-modal">
        <form action="">
			<div class="form-response confirm-bank-response"></div>
            <h4>Please confirm your details</h4>
            <p class="resolved-details">John Doe Sam</p>
            <div class="action">
                <button class="cancel-bank-btn">Cancel</button>
                <button class="confirm-bank-btn">Confirm</button>
            </div>
			<div class="form-loader confirm-bank-loader"></div>
        </form>
    </div>

    <div class="form-modal change-password-modal">
        <form action="">
            <div class="form-response change-password-response"></div>
            <h4>Change Password</h4>
            <input type="password" class="current-password" placeholder="Enter current password">
            <input type="password" class="new-password" placeholder="Enter new password">
            <input type="password" class="confirm-password" placeholder="Confirm new password">
            <button class="change-password-btn">Change Password</button>
            <div class="form-loader change-password-loader"></div>
        </form>
    </div>

    <div class="form-modal set-pin-modal">
        <form action="">
            <div class="form-response set-pin-response"></div>
            <h4>Set PIN</h4>
            <input type="password" class="new-pin" placeholder="Enter Pin" inputmode="numeric">
            <button class="set-pin-btn">Set Pin</button>
            <div class="form-loader set-pin-loader"></div>
        </form>
    </div>


    <div class="form-modal set-theme-modal">
        <form action="">
            <li>
                <a class="theme-selector" href="#" mode="light">
                    <i class="fa-solid fa-sun"></i>
                    <span>Light</span>
                    <div class="radio-box"></div>
                </a>
            </li>
            <li>
                <a href="#" mode="dark" class="theme-selector">
                    <i class="fa-solid fa-moon"></i>
                    <span>Dark</span>
                    <div class="radio-box"></div>
                </a>
            </li>
            <li>
                <a href="#" mode="system" class="theme-selector">
                    <i class="fa-solid fa-desktop"></i>
                    <span>System</span>
                    <div class="radio-box"></div>
                </a>
            </li>
        </form>
    </div>
</div>

<?php if (!$data->bankAccount) { ?>
<script>

	{
		let addbankModal = document.querySelector('.add-bank-modal');
		let addBankBtn = document.querySelector('.add-bank-btn');
		let openAddBankModal = document.querySelector('.add-primary-account');

		let validateAcctLoader = document.querySelector('.acct-validate-loader');
		let confirmAcctLoader = document.querySelector('.confirm-bank-loader');

		let confirmBankBtn = document.querySelector('.confirm-bank-btn');
		let cancelBankBtn = document.querySelector('.cancel-bank-btn');
        
		let validateAcctResponse = document.querySelector(".validate-acct-response");
		let confirmAcctResponse = document.querySelector(".confirm-bank-response");

		let confirmBankModal = document.querySelector('.confirm-bank-modal');
		let resolvedDetails = document.querySelector('.resolved-details');

		let accountNumber = document.querySelector('.account-number');
		let bankTag = document.querySelector('.bank-tag');


		let validateAcctBtn = document.querySelector(".validate-account-btn");

        openAddBankModal.addEventListener('click', (e) => {
            e.preventDefault()
            addbankModal.style.display = "flex"
        })

        cancelBankBtn.addEventListener('click', (e) => {
			e.preventDefault();
            confirmBankModal.style.display = "none"
        })

        confirmBankModal.addEventListener('click', (e) => {
            if (e.target == confirmBankModal) {
                confirmBankModal.style.display = "none"
            }
        })

		validateAcctBtn.addEventListener('click', async (e) => {
			e.preventDefault();
			try {
				validateAcctLoader.style.display = "flex";

				const res = await useFetch({
                    path: '/v1/user/bank-account/fetch',
					method: 'POST',
					data: {
                        accountNumber: accountNumber.value,
                        bankTag: bankTag.value
                    }
				})

				validateAcctResponse.innerHTML = res.message;
				validateAcctLoader.style.display = "none";

                if (res.status == 1) {
                    addbankModal.style.display = "none"
                    resolvedDetails.textContent = res.data.accountName
                    confirmBankModal.style.display = "flex"
                }

			} catch (err) {
				validateAcctResponse.innerHTML = "<span class='error'>An error occurred</span>";
				validateAcctLoader.style.display = "none";
			}
		})

        confirmBankBtn.addEventListener('click', async (e) => {
			e.preventDefault();
			try {
				confirmAcctLoader.style.display = "flex";

				const res = await useFetch({
                    path: '/v1/user/bank-account/validate',
					method: 'POST',
					data: {
                        accountNumber: accountNumber.value,
                        bankTag: bankTag.value
                    }
				})

				confirmAcctResponse.innerHTML = res.message;
				confirmAcctLoader.style.display = "none";

                if (res.status == 1) {
                    setTimeout(() => {
						window.location.reload();
					}, 1000);
                }
                

			} catch (err) {
				confirmAcctResponse.innerHTML = "<span class='error'>An error occurred</span>";
				confirmAcctLoader.style.display = "none";
			}
		})
	}
</script>
<?php } ?>



<?php if (!$data->secondaryBankAccount) { ?>
<script>

	{
        const has_primary_acct = <?php echo $data->bankAccount ? "true" : "false" ?>;
		let addSecondarybankModal = document.querySelector('.add-secondary-bank-modal');
		let addBankBtn = document.querySelector('.add-bank-btn');
		let openAddSecondaryBankModal = document.querySelector('.add-secondary-account');

		let validateAcctLoader = document.querySelector('.acct-validate-secondary-loader');
		let confirmAcctLoader = document.querySelector('.confirm-bank-loader');

		let confirmBankBtn = document.querySelector('.confirm-bank-btn');
		let cancelBankBtn = document.querySelector('.cancel-bank-btn');
        
		let validateAcctResponse = document.querySelector(".validate-acct-response");
		let confirmAcctResponse = document.querySelector(".confirm-bank-response");

		let confirmBankModal = document.querySelector('.confirm-bank-modal');
		let resolvedDetails = document.querySelector('.resolved-details');

		let accountNumber = document.querySelector('.secondary-account-number');
		let bankTag = document.querySelector('.secondary-bank-tag');


		let validateAcctBtn = document.querySelector(".validate-secondary-account-btn");

        openAddSecondaryBankModal.addEventListener('click', (e) => {
            e.preventDefault()

            if (!has_primary_acct) {
                Message.error("You must add your primary account first");
            } else {
                addSecondarybankModal.style.display = "flex"
            }
        })

        cancelBankBtn.addEventListener('click', (e) => {
			e.preventDefault();
            confirmBankModal.style.display = "none"
        })

        confirmBankModal.addEventListener('click', (e) => {
            if (e.target == confirmBankModal) {
                confirmBankModal.style.display = "none"
            }
        })

		validateAcctBtn.addEventListener('click', async (e) => {
			e.preventDefault();
			try {
				validateAcctLoader.style.display = "flex";

				const res = await useFetch({
                    path: '/v1/user/bank-account/fetch',
					method: 'POST',
					data: {
                        accountNumber: accountNumber.value,
                        bankTag: bankTag.value
                    }
				})

				validateAcctLoader.style.display = "none";

                if (res.status == 1) {
                    addSecondarybankModal.style.display = "none"
                    resolvedDetails.textContent = res.data.accountName
                    confirmBankModal.style.display = "flex"
                } else {
                    Message.error(res.message);
                }

			} catch (err) {
                Message.error("An error occurred");
				validateAcctLoader.style.display = "none";
			}
		})

        confirmBankBtn.addEventListener('click', async (e) => {
			e.preventDefault();
			try {
				confirmAcctLoader.style.display = "flex";

				const res = await useFetch({
                    path: '/v1/user/bank-account/secondary/validate',
					method: 'POST',
					data: {
                        accountNumber: accountNumber.value,
                        bankTag: bankTag.value
                    }
				})

				confirmAcctResponse.innerHTML = res.message;
				confirmAcctLoader.style.display = "none";

                if (res.status == 1) {
                    setTimeout(() => {
						window.location.reload();
					}, 1000);
                }
                

			} catch (err) {
				confirmAcctResponse.innerHTML = "<span class='error'>An error occurred</span>";
				confirmAcctLoader.style.display = "none";
			}
		})
	}
</script>
<?php } ?>

<script>
    let change_password_modal = document.querySelector('.change-password-modal');
    let set_pin_modal = document.querySelector('.set-pin-modal');
    let set_theme_modal = document.querySelector('.set-theme-modal');
    

    let password_form_loader = document.querySelector('.change-password-loader');
    let pin_form_loader = document.querySelector('.set-pin-loader');

    let change_pass_btn = document.querySelector('.change-password-btn');
    let set_pin_btn = document.querySelector('.set-pin-btn');

    let change_password_response = document.querySelector(".change-password-response");
    let set_pin_response = document.querySelector(".set-pin-response");

    let new_pin = document.querySelector('.new-pin');

    let current_password = document.querySelector('.current-password');
    let new_password = document.querySelector('.new-password');
    let confirm_password = document.querySelector('.confirm-password');
    

    document.querySelector(".open-change-password").addEventListener('click', (e) => {
        change_password_modal.style.display = "flex"
    })
    document.querySelector(".open-set-pin").addEventListener('click', (e) => {
        set_pin_modal.style.display = "flex"
    })
    document.querySelector(".open-set-theme").addEventListener('click', (e) => {
        set_theme_modal.style.display = "flex"
    })

    change_password_modal.addEventListener('click', (e) => {
        if (e.target == change_password_modal) {
            change_password_modal.style.display = "none"
        }
    })

    set_pin_modal.addEventListener('click', (e) => {
        if (e.target == set_pin_modal) {
            set_pin_modal.style.display = "none"
        }
    })

    set_theme_modal.addEventListener('click', (e) => {
        if (e.target == set_theme_modal) {
            set_theme_modal.style.display = "none"
        }
    })

    change_pass_btn.addEventListener('click', async (e) => {
        e.preventDefault();
        try {
            if (new_password.value != confirm_password.value) {
                change_password_response.innerHTML = "<span class='error'>New passwords don't match</span>";
                return;
            }

            password_form_loader.style.display = "flex";

            const res = await useFetch({
                path: '/v1/password/change',
                method: 'POST',
                data: {
                    current_password: current_password.value,
                    new_password: new_password.value
                }
            })

            change_password_response.innerHTML = res.message;
            password_form_loader.style.display = "none";

            if (res.status == 1) {
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            }

        } catch (err) {
            change_password_response.innerHTML = "<span class='error'>An error occurred</span>";
            password_form_loader.style.display = "none";
        }
    })



    set_pin_btn.addEventListener('click', async (e) => {
        e.preventDefault();
        try {
            pin_form_loader.style.display = "flex";

            const res = await useFetch({
                path: '/v1/pin/set',
                method: 'POST',
                data: {
                    new_pin: new_pin.value,
                }
            })

            set_pin_response.innerHTML = res.message;
            pin_form_loader.style.display = "none";

            if (res.status == 1) {
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            }

        } catch (err) {
            set_pin_response.innerHTML = "<span class='error'>An error occurred</span>";
            pin_form_loader.style.display = "none";
        }
    })
</script>



<script>
    {
        const theme_mode = localStorage.getItem('theme_mode')
        const thene_selector_list = document.querySelectorAll(".theme-selector")
        let current_mode = null

        for (let index = 0; index < thene_selector_list.length; index++) {
            const thene_selector = thene_selector_list[index];
            const selector_mode = thene_selector.getAttribute("mode")
            if (theme_mode == selector_mode) {
                current_mode = thene_selector
                thene_selector.classList.add("active")

            }
            
            thene_selector.addEventListener('click', (e) => {
                e.preventDefault()
                const body = document.querySelector("body")

                const selected_mode = thene_selector.getAttribute("mode")

                if (current_mode && current_mode != thene_selector) {
                    current_mode.classList.remove("active")
                }

                thene_selector.classList.add("active")
                current_mode = thene_selector

                if (selected_mode == "dark") {
                    body.classList.add("dark-theme")
                    localStorage.setItem('theme_mode', 'dark')
                    window.matchMedia('(prefers-color-scheme: dark)').removeEventListener('change', () => {
                        
                    })

                    if (body.classList.contains("light-theme")) {
                        body.classList.remove("light-theme")
                    }
                }

                if (selected_mode == "light") {
                    body.classList.add("light-theme")
                    localStorage.setItem('theme_mode', 'light')

                    window.matchMedia('(prefers-color-scheme: dark)').removeEventListener('change', () => {
                        
                    })

                    if (body.classList.contains("dark-theme")) {
                        body.classList.remove("dark-theme")
                    }
                }

                if (selected_mode == "system") {
                    localStorage.setItem('theme_mode', 'system')
                    loadSystemTheme()
                }

            })
        }
    }
</script>